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

use core_external\external_function_parameters;
use core_external\external_multiple_structure;
use core_external\external_single_structure;
use core_external\external_value;
use invalid_parameter_exception;
use stdClass;

/**
 * Returns the user and group overrides of an activity, in forums, workshops, quizzes, assignments and lessons.
 *
 * Each override comes with every setting that can be overridden in the activity: its own value where it sets it, or
 * the activity value, marked as inherited, where it does not. Only the overrides of the users and groups the current
 * user can access are returned, as the override pages of the activities list.
 *
 * @package    local_activityoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class get_overrides extends override_function {
    /**
     * Returns the description of the parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'courseid' => new external_value(PARAM_INT, 'The course id'),
            'cmid' => new external_value(PARAM_INT, 'The course module id, or 0 to use the ID number', VALUE_DEFAULT, 0),
            'idnumber' => new external_value(PARAM_RAW, 'The activity ID number, if no course module id', VALUE_DEFAULT, ''),
            'userid' => new external_value(PARAM_INT, 'Only the override of this user, or 0', VALUE_DEFAULT, 0),
            'groupid' => new external_value(PARAM_INT, 'Only the override of this group, or 0', VALUE_DEFAULT, 0),
        ]);
    }

    /**
     * Returns the overrides.
     *
     * @param int $courseid The course id.
     * @param int $cmid The course module id, or 0.
     * @param string $idnumber The activity ID number, if no course module id.
     * @param int $userid Only the override of this user, or 0.
     * @param int $groupid Only the override of this group, or 0.
     * @return array The overrides.
     */
    public static function execute(int $courseid, int $cmid = 0, string $idnumber = '', int $userid = 0, int $groupid = 0): array {
        $params = self::validate_parameters(self::execute_parameters(), [
            'courseid' => $courseid,
            'cmid' => $cmid,
            'idnumber' => $idnumber,
            'userid' => $userid,
            'groupid' => $groupid,
        ]);
        if (!empty($params['userid']) && !empty($params['groupid'])) {
            throw new invalid_parameter_exception(get_string('overridecannotsetbothgroupanduser', 'local_activityoverrides'));
        }

        $handler = self::get_handler($params, false);
        $defaults = $handler->get_defaults();
        // The overrides show their own passwords, as the quiz web service does, but only managers get the activity one.
        $showpassword = has_capability($handler->get_capability(), $handler->context);

        $overrides = array_filter(
            $handler->get_all_overrides(),
            fn(stdClass $override): bool => (empty($params['userid']) || $override->userid == $params['userid'])
                && (empty($params['groupid']) || $override->groupid == $params['groupid'])
                && $handler->can_view($override),
        );

        $results = [];
        foreach ($overrides as $override) {
            $settings = [];
            foreach (array_keys($handler->get_settings()) as $name) {
                $inherited = $override->$name === null;
                $value = $inherited ? $defaults[$name] : $override->$name;
                if ($inherited && $name === 'password' && !$showpassword) {
                    $value = null;
                }
                $settings[] = [
                    'name' => $name,
                    'value' => $value === null ? null : (string) $value,
                    'inherited' => $inherited,
                ];
            }
            $results[] = [
                'cmid' => $handler->cm->id,
                'modname' => $handler->cm->modname,
                'id' => (int) $override->id,
                'userid' => (int) $override->userid,
                'groupid' => (int) $override->groupid,
                'settings' => $settings,
            ];
        }

        return ['overrides' => $results];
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
                    'userid' => new external_value(PARAM_INT, 'The user id, or 0 for a group override'),
                    'groupid' => new external_value(PARAM_INT, 'The group id, or 0 for a user override'),
                    'settings' => new external_multiple_structure(
                        new external_single_structure([
                            'name' => new external_value(PARAM_ALPHANUMEXT, 'The setting, such as duedate'),
                            'value' => new external_value(
                                PARAM_RAW,
                                'The value that applies: the override one, or the activity one if inherited. Null for an ' .
                                    'inherited password when the current user can not manage the overrides',
                                VALUE_REQUIRED,
                                null,
                                NULL_ALLOWED,
                            ),
                            'inherited' => new external_value(PARAM_BOOL, 'Whether the override uses the activity value'),
                        ]),
                        'Every setting that can be overridden in the activity',
                    ),
                ]),
                'The overrides the current user can access, in the order they were created',
            ),
        ]);
    }
}
