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

namespace local_modoverrides\local\override_handler;

use invalid_parameter_exception;
use mod_assign\event\group_override_created;
use mod_assign\event\group_override_updated;
use mod_assign\event\user_override_created;
use mod_assign\event\user_override_updated;
use mod_assign\override_manager;
use stdClass;

/**
 * Handles the core overrides of an assignment.
 *
 * The overrides are saved and validated the same as mod/assign/overrideedit.php and assign_override_form did in
 * Moodle 4.5, so they behave the same in both branches. The sort order of the group overrides and the deletion go
 * through the assignment override manager, which replaces the functions deprecated in Moodle 5.3.
 *
 * @package    local_modoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class assign extends base {
    /** @var string[] The assignment settings that can be overridden. */
    private const SETTINGS = ['allowsubmissionsfromdate', 'duedate', 'cutoffdate', 'timelimit'];

    /** @var \assign|null The assignment, loaded when needed. */
    private ?\assign $assign = null;

    /** @var override_manager|null The assignment override manager, loaded when needed. */
    private ?override_manager $manager = null;

    /**
     * Returns the override manager of the assignment.
     *
     * @return override_manager
     */
    private function get_manager(): override_manager {
        global $DB;

        if ($this->manager === null) {
            $instance = $DB->get_record('assign', ['id' => $this->cm->instance], '*', MUST_EXIST);
            $this->manager = new override_manager($instance, $this->context);
        }
        return $this->manager;
    }

    /**
     * Returns the assignment.
     *
     * @return \assign
     */
    private function get_assign(): \assign {
        global $CFG;

        require_once($CFG->dirroot . '/mod/assign/lib.php');
        require_once($CFG->dirroot . '/mod/assign/locallib.php');
        $this->assign ??= new \assign($this->context, $this->cm, $this->cm->get_course());
        return $this->assign;
    }

    #[\Override]
    public function get_capability(): string {
        return 'mod/assign:manageoverrides';
    }

    #[\Override]
    public function get_settings(): array {
        $settings = self::SETTINGS;
        // The override form only has the time limit when time limits are enabled.
        if (!get_config('assign', 'enabletimelimit')) {
            $settings = array_diff($settings, ['timelimit']);
        }
        return array_fill_keys($settings, PARAM_INT);
    }

    #[\Override]
    public function get_override(?int $userid, ?int $groupid): ?stdClass {
        global $DB;

        $params = ['assignid' => $this->cm->instance, 'userid' => $userid, 'groupid' => $groupid];
        return $DB->get_record('assign_overrides', $params) ?: null;
    }

    #[\Override]
    protected function save(?stdClass $existing, ?int $userid, ?int $groupid, array $settings): int {
        global $DB;

        $assign = $this->get_assign();
        $instance = $assign->get_instance($userid);

        // Values equal to the assignment ones are not overridden, the same as the override page. A setting that can not
        // be given, the time limit when time limits are disabled, keeps the value it has.
        $allowed = $this->get_settings();
        $override = (object) ['assignid' => $instance->id, 'userid' => $userid, 'groupid' => $groupid];
        $effective = [];
        foreach (self::SETTINGS as $key) {
            $value = isset($allowed[$key]) ? ($settings[$key] ?? null) : ($existing->$key ?? null);
            if ($value !== null && $value == $instance->$key) {
                $value = null;
            }
            $override->$key = $value;
            $effective[$key] = $value ?? $instance->$key;
        }

        $extensionduedate = $this->get_extension_duedate($userid, $groupid, (int) $instance->id);
        $errors = $this->validate($override, $effective, $extensionduedate);
        if (!empty($errors)) {
            throw new invalid_parameter_exception(implode(',', $errors));
        }

        $isgroup = !empty($groupid);
        if ($existing) {
            $override->id = $existing->id;
            $DB->update_record('assign_overrides', $override);
            $eventclass = $isgroup ? group_override_updated::class : user_override_updated::class;
        } else {
            $override->id = $DB->insert_record('assign_overrides', $override);
            if ($isgroup) {
                // The same sort order as the override page gives a new group override.
                $countgroup = $DB->count_records('assign_overrides', ['userid' => null, 'assignid' => $instance->id]);
                $countall = $DB->count_records('assign_overrides', ['assignid' => $instance->id]);
                $override->sortorder = (!$countgroup && $countall) ? 1 : $countgroup;
                $DB->update_record('assign_overrides', $override);
                $this->get_manager()->reorder_group_overrides();
            }
            $eventclass = $isgroup ? group_override_created::class : user_override_created::class;
        }

        $cachekey = $isgroup ? "{$instance->id}_g_{$groupid}" : "{$instance->id}_u_{$userid}";
        \cache::make('mod_assign', 'overrides')->delete($cachekey);

        $params = ['context' => $this->context, 'objectid' => $override->id, 'other' => ['assignid' => $instance->id]];
        if ($isgroup) {
            $params['other']['groupid'] = $groupid;
        } else {
            $params['relateduserid'] = $userid;
        }
        $eventclass::create($params)->trigger();

        assign_update_events($assign, $override);

        return (int) $override->id;
    }

    /**
     * Returns the latest extension granted to the user, or to any member of the group, as assign_override_form does.
     *
     * @param int|null $userid The user of the override.
     * @param int|null $groupid The group of the override.
     * @param int $assignid The assignment id.
     * @return int The extension due date, or 0 if there is none.
     */
    private function get_extension_duedate(?int $userid, ?int $groupid, int $assignid): int {
        global $DB;

        $userids = $groupid ? $DB->get_fieldset('groups_members', 'userid', ['groupid' => $groupid]) : [$userid];
        if (empty($userids)) {
            return 0;
        }

        [$insql, $params] = $DB->get_in_or_equal($userids, SQL_PARAMS_NAMED);
        $params['assignment'] = $assignid;
        $sql = "SELECT MAX(extensionduedate)
                  FROM {assign_user_flags}
                 WHERE assignment = :assignment AND userid $insql";

        return (int) $DB->get_field_sql($sql, $params);
    }

    /**
     * Validates an override the same as assign_override_form.
     *
     * @param stdClass $override The override, with null where it does not override a setting.
     * @param array $effective The values of the settings for the user or group, indexed by setting name.
     * @param int $extensionduedate The latest extension of the user or the group members, 0 if none.
     * @return string[] The errors.
     */
    private function validate(stdClass $override, array $effective, int $extensionduedate): array {
        $errors = [];

        $changed = false;
        foreach (self::SETTINGS as $key) {
            $changed = $changed || $override->$key !== null;
        }
        if (!$changed) {
            $errors['allowsubmissionsfromdate'] = get_string('nooverridedata', 'assign');
        }

        $from = $effective['allowsubmissionsfromdate'];
        $due = $effective['duedate'];
        $cutoff = $effective['cutoffdate'];
        if (!empty($from) && !empty($cutoff) && $cutoff < $from) {
            $errors['cutoffdate'] = get_string('cutoffdatefromdatevalidation', 'assign');
        }
        if (!empty($from) && !empty($due) && $due <= $from) {
            $errors['duedate'] = get_string('duedateaftersubmissionvalidation', 'assign');
        }
        if (!empty($cutoff) && !empty($due) && $cutoff < $due) {
            $errors['cutoffdate'] = get_string('cutoffdatevalidation', 'assign');
        }
        if (!empty($extensionduedate) && !empty($due) && $extensionduedate < $due) {
            $errors['duedate'] = get_string('extensionnotafterduedate', 'assign');
        }
        if (!empty($extensionduedate) && !empty($from) && $extensionduedate < $from) {
            $errors['allowsubmissionsfromdate'] = get_string('extensionnotafterfromdate', 'assign');
        }

        // The form uses a duration, that can not be negative.
        if ($effective['timelimit'] < 0) {
            $errors['timelimit'] = get_string('invalidtimelimit', 'local_modoverrides');
        }

        return $errors;
    }

    #[\Override]
    public function get_all_overrides(): array {
        global $DB;
        return array_values($DB->get_records('assign_overrides', ['assignid' => $this->cm->instance], 'id'));
    }

    #[\Override]
    public function get_defaults(): array {
        global $DB;

        $assign = $DB->get_record('assign', ['id' => $this->cm->instance], '*', MUST_EXIST);
        $defaults = [];
        foreach (array_keys($this->get_settings()) as $name) {
            $defaults[$name] = $assign->$name;
        }
        return $defaults;
    }

    #[\Override]
    public function purge_cache(?int $userid, ?int $groupid): void {
        $key = $groupid ? "{$this->cm->instance}_g_{$groupid}" : "{$this->cm->instance}_u_{$userid}";
        \cache::make('mod_assign', 'overrides')->delete($key);
    }

    #[\Override]
    protected function delete_override(stdClass $override): void {
        $this->get_manager()->delete_overrides_by_id([(int) $override->id]);
    }
}
