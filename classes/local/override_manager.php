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

namespace local_modoverrides\local;

use cm_info;
use coding_exception;
use context_module;
use invalid_parameter_exception;
use lang_string;
use local_modoverrides\event\group_override_created;
use local_modoverrides\event\group_override_deleted;
use local_modoverrides\event\group_override_updated;
use local_modoverrides\event\user_override_created;
use local_modoverrides\event\user_override_deleted;
use local_modoverrides\event\user_override_updated;
use local_modoverrides\local\adapter\base;
use required_capability_exception;
use stdClass;

/**
 * Manager class for activity overrides, modelled on the quiz override manager.
 *
 * Each override is a row of the overrides table for a user or a group, and its dates are rows of the dates table, one
 * per date it sets. A date it does not set is inherited from the activity.
 *
 * @package    local_modoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class override_manager {
    /** @var string The overrides table. */
    public const TABLE = 'local_modoverrides';

    /** @var string The table of the dates of the overrides. */
    public const DATES_TABLE = 'local_modoverrides_date';

    /** @var context_module The activity context. */
    public readonly context_module $context;

    /** @var base The adapter of the activity module. */
    public readonly base $adapter;

    /** @var stdClass The activity record. */
    public readonly stdClass $instance;

    /**
     * Creates the manager for an activity.
     *
     * @param cm_info $cm The course module, of a supported module.
     */
    public function __construct(
        /** @var cm_info The course module. */
        public readonly cm_info $cm,
    ) {
        $adapter = adapters::get($cm->modname);
        if (!$adapter) {
            throw new coding_exception('The activity module does not support overrides: ' . $cm->modname);
        }
        $this->adapter = $adapter;
        $this->context = context_module::instance($cm->id);
        $this->instance = $adapter->get_instance((int) $cm->instance);
    }

    /**
     * Returns the names of the dates that can be overridden.
     *
     * @return string[]
     */
    public function get_setting_names(): array {
        return array_keys($this->adapter->get_settings());
    }

    /**
     * Returns the activity value of an overrideable date.
     *
     * @param string $key The setting.
     * @return int
     */
    public function get_default(string $key): int {
        return $this->adapter->get_defaults($this->instance)[$key] ?? 0;
    }

    /**
     * Returns all overrides of the activity, with their dates.
     *
     * @return stdClass[]
     */
    public function get_all_overrides(): array {
        return self::load_overrides((int) $this->cm->id, $this->get_setting_names());
    }

    /**
     * Returns the overrides of an activity with their dates as properties, null where they do not set them.
     *
     * @param int $cmid The course module id.
     * @param string[] $settingnames The names of the dates.
     * @return stdClass[] Indexed by override id.
     */
    public static function load_overrides(int $cmid, array $settingnames): array {
        global $DB;

        $overrides = $DB->get_records(self::TABLE, ['cmid' => $cmid], 'id');
        self::add_dates($overrides, $settingnames);
        return $overrides;
    }

    /**
     * Returns only the overrides of an activity that apply to some users: their own and those of their groups.
     *
     * An activity can have hundreds of overrides, and checking one user must not load all of them.
     *
     * @param int $cmid The course module id.
     * @param int[] $userids The user ids, not empty.
     * @param string[] $settingnames The names of the dates.
     * @return stdClass[] Indexed by override id, with their dates as properties, null where they do not set them.
     */
    public static function load_overrides_for_users(int $cmid, array $userids, array $settingnames): array {
        global $DB;

        [$usersql, $params] = $DB->get_in_or_equal($userids, SQL_PARAMS_NAMED, 'user');
        [$membersql, $memberparams] = $DB->get_in_or_equal($userids, SQL_PARAMS_NAMED, 'member');
        $select = "cmid = :cmid
                   AND (userid $usersql OR groupid IN (SELECT gm.groupid FROM {groups_members} gm WHERE gm.userid $membersql))";
        $overrides = $DB->get_records_select(self::TABLE, $select, $params + $memberparams + ['cmid' => $cmid], 'id');
        self::add_dates($overrides, $settingnames);
        return $overrides;
    }

    /**
     * Returns the overrides of the activities of a course that apply to a user: their own and those of their groups.
     *
     * @param int $courseid The course id.
     * @param int $userid The user id.
     * @return stdClass[] Indexed by override id, without their dates.
     */
    public static function get_user_overrides_in_course(int $courseid, int $userid): array {
        global $DB;

        $sql = "SELECT o.*
                  FROM {local_modoverrides} o
                  JOIN {course_modules} cm ON cm.id = o.cmid
                 WHERE cm.course = :courseid
                   AND (o.userid = :userid
                        OR o.groupid IN (SELECT gm.groupid FROM {groups_members} gm WHERE gm.userid = :memberid))
              ORDER BY o.id";

        return $DB->get_records_sql($sql, ['courseid' => $courseid, 'userid' => $userid, 'memberid' => $userid]);
    }

    /**
     * Returns the activities of a course where a user has an override of their own or one of their groups.
     *
     * @param int $courseid The course id.
     * @param int $userid The user id.
     * @return int[] Course module ids.
     */
    public static function get_user_cmids_in_course(int $courseid, int $userid): array {
        return array_values(array_unique(array_map(
            'intval',
            array_column(self::get_user_overrides_in_course($courseid, $userid), 'cmid')
        )));
    }

    /**
     * Adds the dates to the given overrides, as properties, null where they do not set them.
     *
     * @param stdClass[] $overrides Overrides indexed by id.
     * @param string[] $settingnames The names of the dates.
     */
    public static function add_dates(array $overrides, array $settingnames): void {
        global $DB;

        foreach ($overrides as $override) {
            foreach ($settingnames as $name) {
                $override->$name = null;
            }
        }
        if (empty($overrides)) {
            return;
        }

        [$insql, $params] = $DB->get_in_or_equal(array_keys($overrides), SQL_PARAMS_NAMED);
        $dates = $DB->get_recordset_select(self::DATES_TABLE, "overrideid $insql", $params, '', 'id, overrideid, name, value');
        foreach ($dates as $date) {
            if (in_array($date->name, $settingnames, true)) {
                $overrides[$date->overrideid]->{$date->name} = (int) $date->value;
            }
        }
        $dates->close();
    }

    /**
     * Validates the data, usually from a moodleform.
     *
     * @param array $formdata The data. If it contains an 'id', it is validated against the existing record.
     * @return array Error strings indexed by element name.
     */
    public function validate_data(array $formdata): array {
        global $DB;

        $formdata = (object) $this->parse_formdata($formdata);
        $errors = [];

        $hasvalues = false;
        foreach ($this->get_setting_names() as $key) {
            $hasvalues = $hasvalues || isset($formdata->$key);
        }
        if (!$hasvalues) {
            $errors['general'][] = new lang_string('nooverridedata', 'local_modoverrides');
        }

        if (empty($formdata->userid) && empty($formdata->groupid)) {
            $errors['general'][] = new lang_string('overridemustsetuserorgroup', 'local_modoverrides');
        }
        if (!empty($formdata->userid) && !empty($formdata->groupid)) {
            $errors['general'][] = new lang_string('overridecannotsetbothgroupanduser', 'local_modoverrides');
        }

        // A new override must be for a group or an enrolled user the current user can access, as the form lists, even
        // if another id is sent. Existing overrides are checked by the pages before editing them.
        $isnew = empty($formdata->id);
        if (!empty($formdata->groupid)) {
            $group = groups_get_group($formdata->groupid);
            if (empty($group) || $group->courseid != $this->cm->course || ($isnew && !$this->can_view_override($formdata))) {
                $errors['groupid'][] = new lang_string('overrideinvalidgroup', 'local_modoverrides');
            }
        }
        if (!empty($formdata->userid)) {
            if (
                !\core_user::is_real_user($formdata->userid, true)
                || ($isnew && (!is_enrolled($this->context, $formdata->userid) || !$this->can_view_override($formdata)))
            ) {
                $errors['userid'][] = new lang_string('overrideinvaliduser', 'local_modoverrides');
            }
        }

        // The effective dates are checked, so an override that only sets some of them is validated against the activity,
        // the same as the assignment overrides.
        $dates = [];
        foreach ($this->get_setting_names() as $key) {
            $dates[$key] = $formdata->$key ?? $this->get_default($key);
        }
        foreach ($this->adapter->validate($dates) as $key => $error) {
            $errors[$key][] = $error;
        }

        if (!empty($formdata->userid) || !empty($formdata->groupid)) {
            $params = ['cmid' => $this->cm->id, 'userid' => $formdata->userid ?? null, 'groupid' => $formdata->groupid ?? null];
            $records = $DB->get_records(self::TABLE, $params, '', 'id');
            if (!empty($formdata->id)) {
                unset($records[$formdata->id]);
            }
            if (!empty($records)) {
                $errors['general'][] = new lang_string('overridemultiplerecordsexist', 'local_modoverrides');
            }
        }

        if (!empty($formdata->id)) {
            $errors = array_merge_recursive($errors, $this->validate_against_existing_record((int) $formdata->id, $formdata));
        }

        foreach ($errors as $key => $value) {
            $errors[$key] = implode(',', $value);
        }

        return $errors;
    }

    /**
     * Validates the data against an existing record.
     *
     * @param int $existingid The existing override id.
     * @param stdClass $formdata The parsed data.
     * @return array Lists of error strings indexed by element name.
     */
    private function validate_against_existing_record(int $existingid, stdClass $formdata): array {
        global $DB;

        $existing = $DB->get_record(self::TABLE, ['id' => $existingid, 'cmid' => $this->cm->id]);
        if (!$existing) {
            return ['general' => [new lang_string('overrideinvalidexistingid', 'local_modoverrides')]];
        }

        $errors = [];
        if (!empty($formdata->groupid) && $existing->groupid != $formdata->groupid) {
            $errors['groupid'][] = new lang_string('overridecannotchange', 'local_modoverrides');
        }
        if (!empty($formdata->userid) && $existing->userid != $formdata->userid) {
            $errors['userid'][] = new lang_string('overridecannotchange', 'local_modoverrides');
        }
        return $errors;
    }

    /**
     * Keeps only the overrideable dates, the user or group and the ids, clearing dates equal to the activity ones.
     *
     * @param array $formdata The data, usually from a moodleform.
     * @return array The parsed data. Dates equal to the activity ones are set to null.
     */
    public function parse_formdata(array $formdata): array {
        $settings = [];
        foreach ($this->get_setting_names() as $key) {
            $value = $formdata[$key] ?? null;
            if (!is_numeric($value) || (int) $value === $this->get_default($key)) {
                $value = null;
            }
            $settings[$key] = $value === null ? null : (int) $value;
        }

        $userorgroup = array_intersect_key($formdata, array_flip(['userid', 'groupid', 'id']));

        return array_merge($settings, $userorgroup);
    }

    /**
     * Returns a warning for each date of an override that can not take effect, as an override can only extend the
     * activity dates. They do not stop the override from being saved.
     *
     * @param array $data The override or the form data, with the dates it sets.
     * @return string[] Warnings indexed by setting name, ready to display.
     */
    public function get_ineffective_dates(array $data): array {
        $settings = $this->adapter->get_settings();
        $dates = array_intersect_key($this->parse_formdata($data), $settings);

        $warnings = [];
        foreach ($this->adapter->get_ineffective_dates($this->instance, $dates) as $name => $reason) {
            $warnings[$name] = get_string('ineffectivedate', 'local_modoverrides', [
                'setting' => (string) $settings[$name]['label'],
                'message' => (string) $reason,
            ]);
        }
        return $warnings;
    }

    /**
     * Saves the override. If an id is given it updates, otherwise it creates a new one.
     * Capabilities are not checked, {@see require_manage_capability()}.
     *
     * @param array $formdata The data, usually from a moodleform.
     * @return int The override id.
     */
    public function save_override(array $formdata): int {
        global $DB;

        $datatoset = $this->parse_formdata($formdata);
        $datatoset['cmid'] = $this->cm->id;

        $errors = $this->validate_data($datatoset);
        if (!empty($errors)) {
            // The same error can be on several dates, such as the overlap of the workshop phases.
            throw new invalid_parameter_exception(implode(',', array_unique($errors)));
        }

        $record = array_intersect_key($datatoset, array_flip(['id', 'cmid', 'userid', 'groupid']));
        $id = (int) ($record['id'] ?? 0);
        $transaction = $DB->start_delegated_transaction();
        if ($id) {
            $DB->update_record(self::TABLE, $record);
            $DB->delete_records(self::DATES_TABLE, ['overrideid' => $id]);
        } else {
            $id = (int) $DB->insert_record(self::TABLE, $record);
        }
        $dates = [];
        foreach ($this->get_setting_names() as $name) {
            if ($datatoset[$name] !== null) {
                $dates[] = ['overrideid' => $id, 'name' => $name, 'value' => $datatoset[$name]];
            }
        }
        $DB->insert_records(self::DATES_TABLE, $dates);
        $transaction->allow_commit();

        $userid = empty($datatoset['userid']) ? null : (int) $datatoset['userid'];
        $groupid = empty($datatoset['groupid']) ? null : (int) $datatoset['groupid'];

        if ($userid) {
            access_sync::sync_user((int) $this->cm->id, $userid);
        } else {
            access_sync::sync_cm((int) $this->cm->id);
        }
        calendar::update_events((int) $this->cm->id);

        if (empty($formdata['id'])) {
            $this->fire_event($id, 'created', $userid, $groupid);
        } else {
            $this->fire_event($id, 'updated', $userid, $groupid);
        }

        return $id;
    }

    /**
     * Deletes all the overrides of the activity.
     *
     * @param bool $shouldlog Whether to log the deleted events.
     */
    public function delete_all_overrides(bool $shouldlog = true): void {
        $this->delete_overrides($this->get_all_overrides(), $shouldlog);
    }

    /**
     * Deletes overrides given their ids. They must exist and the user must be able to view them.
     * Capabilities are not checked, {@see require_manage_capability()}.
     *
     * @param int[] $ids The override ids.
     * @param bool $shouldlog Whether to log the deleted events.
     */
    public function delete_overrides_by_id(array $ids, bool $shouldlog = true): void {
        global $DB;

        [$insql, $params] = $DB->get_in_or_equal($ids, SQL_PARAMS_NAMED);
        $params['cmid'] = $this->cm->id;
        $records = array_filter(
            $DB->get_records_select(self::TABLE, "id $insql AND cmid = :cmid", $params),
            fn(stdClass $override): bool => $this->can_view_override($override),
        );

        $missingids = array_diff($ids, array_keys($records));
        if (!empty($missingids)) {
            throw new invalid_parameter_exception(
                get_string('overridemissingdelete', 'local_modoverrides', implode(',', $missingids))
            );
        }

        $this->delete_overrides($records, $shouldlog);
    }

    /**
     * Deletes the given overrides of the activity.
     * Capabilities are not checked, {@see require_manage_capability()}.
     *
     * @param stdClass[] $overrides The overrides, each with id, cmid and either userid or groupid.
     * @param bool $shouldlog Whether to log the deleted events.
     */
    public function delete_overrides(array $overrides, bool $shouldlog = true): void {
        if (empty($overrides)) {
            return;
        }

        foreach ($overrides as $override) {
            if (empty($override->id) || $override->cmid != $this->cm->id) {
                throw new coding_exception('All overrides must have an id and belong to the activity of this manager');
            }
            self::ensure_userid_xor_groupid_set($override->userid ?? null, $override->groupid ?? null);
        }

        self::delete_records(array_column($overrides, 'id'));
        access_sync::sync_cm((int) $this->cm->id);
        calendar::update_events((int) $this->cm->id);

        if ($shouldlog) {
            foreach ($overrides as $override) {
                $userid = empty($override->userid) ? null : (int) $override->userid;
                $groupid = empty($override->groupid) ? null : (int) $override->groupid;
                $this->fire_event((int) $override->id, 'deleted', $userid, $groupid);
            }
        }
    }

    /**
     * Deletes overrides and their dates.
     *
     * @param int[] $ids The override ids.
     */
    public static function delete_records(array $ids): void {
        global $DB;

        if (empty($ids)) {
            return;
        }
        $DB->delete_records_list(self::DATES_TABLE, 'overrideid', $ids);
        $DB->delete_records_list(self::TABLE, 'id', $ids);
    }

    /**
     * Deletes the overrides of a group in every activity, synchronises the affected activities and triggers the deleted
     * event of each override.
     *
     * @param int $groupid The group id.
     */
    public static function delete_for_group(int $groupid): void {
        global $DB;

        $overrides = $DB->get_records(self::TABLE, ['groupid' => $groupid], '', 'id, cmid, userid, groupid');
        self::delete_records(array_keys($overrides));
        foreach (array_unique(array_column($overrides, 'cmid')) as $cmid) {
            access_sync::sync_cm((int) $cmid);
            calendar::update_events((int) $cmid);
        }
        self::fire_deleted_events($overrides);
    }

    /**
     * Deletes the overrides of a course module. Its role assignments go with its context.
     *
     * No deleted events are triggered: the activity is gone, and its own deletion is already logged.
     *
     * @param int $cmid The course module id.
     */
    public static function delete_for_cm(int $cmid): void {
        global $DB;
        self::delete_records($DB->get_fieldset(self::TABLE, 'id', ['cmid' => $cmid]));
    }

    /**
     * Deletes the overrides of a user in every activity and their calendar events, and triggers the deleted event of each
     * override. Core removes their role assignments when the user is deleted.
     *
     * @param int $userid The user id.
     */
    public static function delete_for_user(int $userid): void {
        global $DB;

        $overrides = $DB->get_records(self::TABLE, ['userid' => $userid], '', 'id, cmid, userid, groupid');
        self::delete_records(array_keys($overrides));
        calendar::delete_user_events($userid);
        self::fire_deleted_events($overrides);
    }

    /**
     * Deletes the overrides whose course module no longer exists. Their role assignments went with the context.
     *
     * No deleted events are triggered: the activities are gone, and their deletion is already logged.
     */
    public static function delete_orphans(): void {
        global $DB;
        self::delete_records($DB->get_fieldset_select(self::TABLE, 'id', 'cmid NOT IN (SELECT id FROM {course_modules})'));
    }

    /**
     * Triggers the deleted event of overrides of any activity, already deleted.
     *
     * The activities that no longer exist are skipped. An error in an activity is reported, and the events of the other
     * activities are still triggered.
     *
     * @param stdClass[] $overrides The deleted overrides, each with id, cmid, userid and groupid.
     */
    private static function fire_deleted_events(array $overrides): void {
        $activities = [];
        foreach ($overrides as $override) {
            $activities[(int) $override->cmid][] = $override;
        }

        foreach ($activities as $cmid => $activityoverrides) {
            try {
                $cm = get_coursemodule_from_id('', $cmid);
                if (!$cm) {
                    continue;
                }
                $manager = new self(get_fast_modinfo($cm->course)->get_cm($cmid));
                foreach ($activityoverrides as $override) {
                    $userid = empty($override->userid) ? null : (int) $override->userid;
                    $groupid = empty($override->groupid) ? null : (int) $override->groupid;
                    $manager->fire_event((int) $override->id, 'deleted', $userid, $groupid);
                }
            } catch (\Throwable $e) {
                debugging('local_modoverrides: ' . $e->getMessage(), DEBUG_DEVELOPER, $e->getTrace());
            }
        }
    }

    /**
     * Returns the activities of a course that have overrides.
     *
     * @param int $courseid The course id.
     * @return int[] Course module ids.
     */
    public static function get_cmids_in_course(int $courseid): array {
        global $DB;

        $sql = "SELECT DISTINCT o.cmid
                  FROM {local_modoverrides} o
                  JOIN {course_modules} cm ON cm.id = o.cmid
                 WHERE cm.course = :courseid";

        return array_map('intval', $DB->get_fieldset_sql($sql, ['courseid' => $courseid]));
    }

    /**
     * Ensures either the user or the group is set, but not both.
     *
     * @param int|string|null $userid The user id.
     * @param int|string|null $groupid The group id.
     */
    private static function ensure_userid_xor_groupid_set(int|string|null $userid, int|string|null $groupid): void {
        if (empty($userid) === empty($groupid)) {
            throw new coding_exception('Either userid or groupid must be specified, but not both.');
        }
    }

    /**
     * Requires the capability to manage overrides.
     */
    public function require_manage_capability(): void {
        require_capability('local/modoverrides:manageoverrides', $this->context);
    }

    /**
     * Requires the capability to view overrides. Managing them implies viewing them.
     */
    public function require_read_capability(): void {
        $capabilities = ['local/modoverrides:viewoverrides', 'local/modoverrides:manageoverrides'];
        if (!has_any_capability($capabilities, $this->context)) {
            throw new required_capability_exception($this->context, 'local/modoverrides:viewoverrides', 'nopermissions', '');
        }
    }

    /**
     * Returns whether the current user can view an override, according to the groups they can access.
     *
     * @param stdClass $override The override.
     * @return bool
     */
    public function can_view_override(stdClass $override): bool {
        $course = $this->cm->get_course();
        if (!empty($override->groupid)) {
            return groups_group_visible($override->groupid, $course, $this->cm);
        }
        return groups_user_groups_visible($course, $override->userid, $this->cm);
    }

    /**
     * Triggers the event of an override.
     *
     * @param int $id The override id.
     * @param string $action One of created, updated or deleted.
     * @param int|null $userid The user of the override.
     * @param int|null $groupid The group of the override.
     */
    private function fire_event(int $id, string $action, ?int $userid, ?int $groupid): void {
        $params = [
            'context' => $this->context,
            'objectid' => $id,
            'other' => ['modulename' => $this->cm->modname, 'instanceid' => (int) $this->cm->instance],
        ];

        if ($userid) {
            $params['relateduserid'] = $userid;
            $classes = [
                'created' => user_override_created::class,
                'updated' => user_override_updated::class,
                'deleted' => user_override_deleted::class,
            ];
        } else {
            $params['other']['groupid'] = $groupid;
            $classes = [
                'created' => group_override_created::class,
                'updated' => group_override_updated::class,
                'deleted' => group_override_deleted::class,
            ];
        }

        $classes[$action]::create($params)->trigger();
    }
}
