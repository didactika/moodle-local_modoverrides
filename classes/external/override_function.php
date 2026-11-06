<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

declare(strict_types=1);

namespace local_activityoverrides\external;

use cm_info;
use core_external\external_api;
use core_external\external_multiple_structure;
use core_external\external_single_structure;
use core_external\external_value;
use invalid_parameter_exception;
use local_activityoverrides\local\override_handler\base;
use moodle_exception;

/**
 * Common parts of the web services that create, update and delete overrides.
 *
 * Each override is given by the course, the activity, by course module id or ID number, and the user or the group. The
 * overrides of a call are saved together: if one fails, none is saved.
 *
 * @package    local_activityoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class override_function extends external_api {
    /**
     * Returns the structure of an override in the parameters.
     *
     * @param bool $withsettings Whether the override has settings to save.
     * @return external_single_structure
     */
    protected static function get_override_structure(bool $withsettings): external_single_structure {
        $fields = [
            'courseid' => new external_value(PARAM_INT, 'The course id'),
            'cmid' => new external_value(PARAM_INT, 'The course module id, or 0 to use the ID number', VALUE_DEFAULT, 0),
            'idnumber' => new external_value(PARAM_RAW, 'The activity ID number, if no course module id', VALUE_DEFAULT, ''),
            'userid' => new external_value(PARAM_INT, 'The user id, for a user override', VALUE_DEFAULT, 0),
            'groupid' => new external_value(PARAM_INT, 'The group id, for a group override', VALUE_DEFAULT, 0),
        ];
        if ($withsettings) {
            $fields['settings'] = new external_multiple_structure(
                new external_single_structure([
                    'name' => new external_value(PARAM_ALPHANUMEXT, 'The setting, such as duedate'),
                    'value' => new external_value(PARAM_RAW, 'The value: a timestamp or 0 for no date, a time limit in seconds, ' .
                        'a number of attempts or a quiz password'),
                ]),
                'The settings to override',
            );
        }
        return new external_single_structure($fields);
    }

    /**
     * Returns the description of the result.
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'overrides' => new external_multiple_structure(
                new external_single_structure([
                    'cmid' => new external_value(PARAM_INT, 'The course module id'),
                    'modname' => new external_value(PARAM_PLUGIN, 'The activity module, such as forum'),
                    'id' => new external_value(PARAM_INT, 'The override id, in the overrides table of the activity'),
                ]),
                'The overrides, in the same order as given',
            ),
        ]);
    }

    /**
     * Applies an action to each override, saving all of them or none.
     *
     * @param array $overrides The validated overrides.
     * @param callable $action Called with the handler, the user id, the group id and the settings, returns the override id.
     * @return array The result.
     */
    protected static function process(array $overrides, callable $action): array {
        global $DB;

        $transaction = $DB->start_delegated_transaction();
        $results = [];
        try {
            foreach ($overrides as $index => $override) {
                try {
                    $handler = self::get_handler($override);
                    $settings = self::get_settings($override['settings'] ?? []);
                    $id = $action($handler, $override['userid'] ?: null, $override['groupid'] ?: null, $settings);
                } catch (invalid_parameter_exception $e) {
                    // Tell which override failed and why, as several can be given, also when the debug info is not shown.
                    throw new moodle_exception('wsoverrideerror', 'local_activityoverrides', '', [
                        'index' => $index,
                        'error' => $e->debuginfo,
                    ]);
                }
                $results[] = ['cmid' => $handler->cm->id, 'modname' => $handler->cm->modname, 'id' => $id];
            }
        } catch (\Throwable $e) {
            $transaction->rollback($e);
        }
        $transaction->allow_commit();

        return ['overrides' => $results];
    }

    /**
     * Returns the handler of the activity of an override, checking the current user can manage its overrides.
     *
     * @param array $override The override.
     * @return base
     */
    private static function get_handler(array $override): base {
        $cm = self::get_cm($override['courseid'], $override['cmid'], $override['idnumber']);
        $handler = base::get($cm);
        if (!$handler) {
            throw new invalid_parameter_exception(get_string('wsmodulenotsupported', 'local_activityoverrides', $cm->modname));
        }

        self::validate_context($handler->context);
        require_capability($handler->get_capability(), $handler->context);

        return $handler;
    }

    /**
     * Returns the course module from its id or its ID number in the course.
     *
     * @param int $courseid The course id.
     * @param int $cmid The course module id, or 0.
     * @param string $idnumber The ID number, used if no course module id is given.
     * @return cm_info
     */
    private static function get_cm(int $courseid, int $cmid, string $idnumber): cm_info {
        global $DB;

        if (empty($cmid) === ($idnumber === '')) {
            throw new invalid_parameter_exception(get_string('wscmidoridnumber', 'local_activityoverrides'));
        }

        $modinfo = get_fast_modinfo(get_course($courseid));
        if (empty($cmid)) {
            $cmids = $DB->get_fieldset_select(
                'course_modules',
                'id',
                'course = :courseid AND idnumber = :idnumber',
                ['courseid' => $courseid, 'idnumber' => $idnumber],
            );
            if (count($cmids) !== 1) {
                throw new invalid_parameter_exception(get_string('wsinvalididnumber', 'local_activityoverrides', $idnumber));
            }
            $cmid = (int) reset($cmids);
        }
        return $modinfo->get_cm($cmid);
    }

    /**
     * Returns the settings of an override indexed by name.
     *
     * @param array $settings The settings, each with name and value.
     * @return array The raw values indexed by setting name.
     */
    private static function get_settings(array $settings): array {
        $values = [];
        foreach ($settings as $setting) {
            if (array_key_exists($setting['name'], $values)) {
                throw new invalid_parameter_exception(get_string('wssettingrepeated', 'local_activityoverrides', $setting['name']));
            }
            $values[$setting['name']] = $setting['value'];
        }
        return $values;
    }
}
