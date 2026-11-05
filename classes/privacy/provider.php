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

namespace local_activityoverrides\privacy;

use context;
use context_module;
use core_privacy\local\metadata\collection;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\transform;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;
use local_activityoverrides\local\access_sync;
use local_activityoverrides\local\adapters;
use local_activityoverrides\local\calendar;
use local_activityoverrides\local\override_manager;

/**
 * Privacy provider.
 *
 * @package    local_activityoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class provider implements
    \core_privacy\local\metadata\provider,
    \core_privacy\local\request\core_userlist_provider,
    \core_privacy\local\request\plugin\provider {
    #[\Override]
    public static function get_metadata(collection $collection): collection {
        $collection->add_database_table('local_activityoverrides', [
            'userid' => 'privacy:metadata:local_activityoverrides:userid',
        ], 'privacy:metadata:local_activityoverrides');
        $collection->add_database_table('local_activityoverrides_date', [
            'name' => 'privacy:metadata:local_activityoverrides_date:name',
            'value' => 'privacy:metadata:local_activityoverrides_date:value',
        ], 'privacy:metadata:local_activityoverrides_date');
        $collection->add_subsystem_link('core_role', [], 'privacy:metadata:core_role');
        $collection->add_subsystem_link('core_calendar', [], 'privacy:metadata:core_calendar');

        return $collection;
    }

    #[\Override]
    public static function get_contexts_for_userid(int $userid): contextlist {
        $sql = "SELECT ctx.id
                  FROM {local_activityoverrides} o
                  JOIN {context} ctx ON ctx.instanceid = o.cmid AND ctx.contextlevel = :contextlevel
                 WHERE o.userid = :userid";

        $contextlist = new contextlist();
        $contextlist->add_from_sql($sql, ['contextlevel' => CONTEXT_MODULE, 'userid' => $userid]);

        return $contextlist;
    }

    #[\Override]
    public static function get_users_in_context(userlist $userlist): void {
        $context = $userlist->get_context();
        if (!$context instanceof context_module) {
            return;
        }

        $sql = "SELECT userid
                  FROM {local_activityoverrides}
                 WHERE cmid = :cmid AND userid IS NOT NULL";
        $userlist->add_from_sql('userid', $sql, ['cmid' => $context->instanceid]);
    }

    #[\Override]
    public static function export_user_data(approved_contextlist $contextlist): void {
        global $DB;

        $userid = $contextlist->get_user()->id;
        foreach (self::get_module_contexts($contextlist->get_contexts()) as $context) {
            $override = $DB->get_record(override_manager::TABLE, ['cmid' => $context->instanceid, 'userid' => $userid]);
            $cm = $override ? get_coursemodule_from_id('', $context->instanceid) : null;
            $adapter = $cm ? adapters::get($cm->modname) : null;
            if (!$adapter) {
                continue;
            }

            $settings = $adapter->get_settings();
            override_manager::add_dates([$override->id => $override], array_keys($settings));

            // A date of 0 means no date or no limit, it is not a date.
            $data = [];
            foreach ($settings as $name => $setting) {
                if ($override->$name !== null) {
                    $data[$name] = $override->$name ? transform::datetime($override->$name) : (string) $setting['none'];
                }
            }
            writer::with_context($context)->export_data([get_string('pluginname', 'local_activityoverrides')], (object) $data);
        }
    }

    #[\Override]
    public static function delete_data_for_all_users_in_context(context $context): void {
        global $DB;

        if (!$context instanceof context_module) {
            return;
        }

        $params = ['cmid' => $context->instanceid];
        override_manager::delete_records($DB->get_fieldset_select(
            override_manager::TABLE,
            'id',
            'cmid = :cmid AND userid IS NOT NULL',
            $params
        ));
        self::sync((int) $context->instanceid);
    }

    #[\Override]
    public static function delete_data_for_user(approved_contextlist $contextlist): void {
        global $DB;

        $userid = (int) $contextlist->get_user()->id;
        foreach (self::get_module_contexts($contextlist->get_contexts()) as $context) {
            $params = ['cmid' => $context->instanceid, 'userid' => $userid];
            override_manager::delete_records($DB->get_fieldset(override_manager::TABLE, 'id', $params));
            self::sync((int) $context->instanceid);
        }
    }

    #[\Override]
    public static function delete_data_for_users(approved_userlist $userlist): void {
        global $DB;

        $context = $userlist->get_context();
        if (!$context instanceof context_module || empty($userlist->get_userids())) {
            return;
        }

        [$insql, $params] = $DB->get_in_or_equal($userlist->get_userids(), SQL_PARAMS_NAMED);
        $params['cmid'] = $context->instanceid;
        override_manager::delete_records($DB->get_fieldset_select(
            override_manager::TABLE,
            'id',
            "cmid = :cmid AND userid $insql",
            $params
        ));
        self::sync((int) $context->instanceid);
    }

    /**
     * Applies the overrides of an activity again after deleting some, roles and calendar events.
     *
     * @param int $cmid The course module id.
     */
    private static function sync(int $cmid): void {
        access_sync::sync_cm($cmid);
        calendar::update_events($cmid);
    }

    /**
     * Keeps only the module contexts.
     *
     * @param context[] $contexts The contexts.
     * @return context_module[]
     */
    private static function get_module_contexts(array $contexts): array {
        return array_filter($contexts, fn(context $context): bool => $context instanceof context_module);
    }
}
