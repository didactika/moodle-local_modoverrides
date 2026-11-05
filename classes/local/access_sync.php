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

namespace local_activityoverrides\local;

use context_course;
use context_module;
use core\clock;
use core\di;

/**
 * Applies the overrides by assigning or unassigning the extended role in the activity context.
 *
 * @package    local_activityoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class access_sync {
    /** @var array Capabilities that make a user exempt from the overrides. */
    public const EXEMPT_CAPABILITIES = [
        'local/activityoverrides:manageoverrides',
        'local/activityoverrides:viewoverrides',
    ];

    /**
     * Synchronises every user affected by the overrides of an activity.
     *
     * @param int $cmid The course module id.
     */
    public static function sync_cm(int $cmid): void {
        self::sync($cmid, null);
    }

    /**
     * Synchronises a single user of an activity.
     *
     * @param int $cmid The course module id.
     * @param int $userid The user id.
     */
    public static function sync_user(int $cmid, int $userid): void {
        self::sync($cmid, [$userid]);
    }

    /**
     * Checks the current user in an activity, so their extension starts and ends on time even if cron is late or stopped.
     *
     * Only reads, unless the role does not match the current time: then it is assigned or removed and the permissions of
     * the user are reloaded, so the change applies to this same request.
     *
     * @param \cm_info $cm The course module.
     * @return array|null If the overrides apply to the user, an array with 'window' (see {@see window::resolve()}) and
     *     'extended' (whether they have an extension now), otherwise null.
     */
    public static function check_current_user(\cm_info $cm): ?array {
        global $DB, $USER;

        // Without overrides nobody can have the role: deleting the last override already removed it.
        if (!$DB->record_exists(override_manager::TABLE, ['cmid' => $cm->id])) {
            return null;
        }
        if (!roles::get_extended_roleid()) {
            debugging('local_activityoverrides: the extended role is not configured, overrides are not applied.', DEBUG_DEVELOPER);
            return null;
        }

        $userid = (int) $USER->id;
        $result = self::sync((int) $cm->id, [$userid])[$userid] ?? null;
        if ($result === null) {
            return null;
        }
        if ($result['changed']) {
            reload_all_capabilities();
        }

        return $result['applies'] ? ['window' => $result['window'], 'extended' => $result['extended']] : null;
    }

    /**
     * Synchronises the given users of an activity, or every affected user if none is given.
     *
     * This is the only place that decides whether a user has an extension, for a whole activity or for a single user. Only
     * users enrolled in the course can have one: when a user is unenrolled core removes their roles, and they must not
     * get the extended role back until they are enrolled again.
     *
     * @param int $cmid The course module id.
     * @param int[]|null $userids The users to synchronise, or null for every affected user.
     * @return array For each user id, an array with 'window' (see {@see window::resolve()}), 'applies' (whether an
     *     override applies to them: they have one and are enrolled and not exempt), 'extended' (whether they have an
     *     extension now) and 'changed' (whether their role was assigned or removed).
     */
    private static function sync(int $cmid, ?array $userids): array {
        $cm = get_coursemodule_from_id('', $cmid);
        $adapter = $cm ? adapters::get($cm->modname) : null;
        if (!$adapter) {
            return [];
        }
        $instance = $adapter->get_instance((int) $cm->instance);
        $settings = $adapter->get_settings();
        $defaults = $adapter->get_defaults($instance);
        $context = context_module::instance($cmid);

        $useroverrides = [];
        $groupoverrides = [];
        foreach (override_manager::load_overrides($cmid, array_keys($settings)) as $override) {
            if (!empty($override->userid)) {
                $useroverrides[$override->userid] = $override;
            } else {
                $groupoverrides[$override->groupid] = $override;
            }
        }

        $wholeactivity = $userids === null;
        if (!$wholeactivity) {
            $userids = array_values(array_unique(array_map('intval', $userids)));
        }
        $membership = self::get_group_membership(array_keys($groupoverrides), $userids);
        $current = self::get_current_assignments($context->id, $userids);
        if ($wholeactivity) {
            $userids = array_values(array_unique(array_map(
                'intval',
                array_merge(array_keys($useroverrides), array_keys($membership), array_keys($current))
            )));
        }
        if (empty($userids)) {
            return [];
        }

        $enrolled = self::get_enrolled_users((int) $cm->course, $userids);
        $exempt = self::get_exempt_users($context, $wholeactivity ? null : $userids);

        $now = di::get(clock::class)->time();
        $results = [];
        foreach ($userids as $userid) {
            $usergroupoverrides = array_intersect_key($groupoverrides, array_flip($membership[$userid] ?? []));
            $window = window::resolve($settings, $defaults, $useroverrides[$userid] ?? null, $usergroupoverrides);
            $applies = $window !== null && isset($enrolled[$userid]) && !isset($exempt[$userid]) && !is_siteadmin($userid);
            $extended = $applies && $adapter->is_extended($instance, $window, $now);
            $hasrole = !empty($current[$userid]);

            self::apply($context->id, $userid, $extended, $hasrole);
            $results[$userid] = [
                'window' => $window,
                'applies' => $applies,
                'extended' => $extended,
                'changed' => $extended !== $hasrole,
            ];
        }

        return $results;
    }

    /**
     * Returns the members of the given groups.
     *
     * @param int[] $groupids The group ids.
     * @param int[]|null $userids Only these users, or null for every member.
     * @return array Group ids indexed by user id.
     */
    private static function get_group_membership(array $groupids, ?array $userids): array {
        global $DB;

        if (empty($groupids) || $userids === []) {
            return [];
        }

        [$insql, $params] = $DB->get_in_or_equal($groupids, SQL_PARAMS_NAMED, 'group');
        $select = "groupid $insql";
        if ($userids !== null) {
            [$usersql, $userparams] = $DB->get_in_or_equal($userids, SQL_PARAMS_NAMED, 'user');
            $select .= " AND userid $usersql";
            $params += $userparams;
        }

        $membership = [];
        $records = $DB->get_recordset_select('groups_members', $select, $params, '', 'id, groupid, userid');
        foreach ($records as $record) {
            $membership[$record->userid][] = (int) $record->groupid;
        }
        $records->close();

        return $membership;
    }

    /**
     * Returns the plugin role assignments in a context.
     *
     * @param int $contextid The context id.
     * @param int[]|null $userids Only these users, or null for every user.
     * @return array Role ids indexed by user id.
     */
    private static function get_current_assignments(int $contextid, ?array $userids): array {
        global $DB;

        if ($userids === []) {
            return [];
        }

        $select = 'contextid = :contextid AND component = :component';
        $params = ['contextid' => $contextid, 'component' => roles::COMPONENT];
        if ($userids !== null) {
            [$usersql, $userparams] = $DB->get_in_or_equal($userids, SQL_PARAMS_NAMED, 'user');
            $select .= " AND userid $usersql";
            $params += $userparams;
        }

        $assignments = [];
        foreach ($DB->get_records_select('role_assignments', $select, $params, '', 'id, roleid, userid') as $assignment) {
            $assignments[$assignment->userid][] = (int) $assignment->roleid;
        }

        return $assignments;
    }

    /**
     * Returns which of the given users are enrolled in the course and not deleted.
     *
     * @param int $courseid The course id.
     * @param int[] $userids The user ids.
     * @return array User ids as keys.
     */
    private static function get_enrolled_users(int $courseid, array $userids): array {
        global $DB;

        [$enrolledsql, $params] = get_enrolled_sql(context_course::instance($courseid), '', 0, false);
        [$usersql, $userparams] = $DB->get_in_or_equal($userids, SQL_PARAMS_NAMED, 'user');
        $sql = "SELECT u.id
                  FROM {user} u
                  JOIN ($enrolledsql) je ON je.id = u.id
                 WHERE u.deleted = 0 AND u.id $usersql";

        return array_flip(array_map('intval', $DB->get_fieldset_sql($sql, $params + $userparams)));
    }

    /**
     * Returns the users exempt from the overrides. Site admins are not returned.
     *
     * @param context_module $context The activity context.
     * @param int[]|null $userids Only these users, or null to look in the whole activity.
     * @return array User ids as keys.
     */
    private static function get_exempt_users(context_module $context, ?array $userids): array {
        if ($userids === null) {
            // One query for the whole activity, instead of loading the permissions of every user.
            return get_users_by_capability($context, self::EXEMPT_CAPABILITIES, 'u.id');
        }

        $exempt = [];
        foreach ($userids as $userid) {
            if (has_any_capability(self::EXEMPT_CAPABILITIES, $context, $userid, false)) {
                $exempt[$userid] = true;
            }
        }

        return $exempt;
    }

    /**
     * Assigns or unassigns the extended role.
     *
     * @param int $contextid The activity context id.
     * @param int $userid The user id.
     * @param bool $extended Whether the user must have the extended role.
     * @param bool $hasrole Whether the user has the extended role now.
     */
    private static function apply(int $contextid, int $userid, bool $extended, bool $hasrole): void {
        if ($extended && !$hasrole) {
            role_assign(roles::get_extended_roleid(), $userid, $contextid, roles::COMPONENT);
        } else if (!$extended && $hasrole) {
            role_unassign(roles::get_extended_roleid(), $userid, $contextid, roles::COMPONENT);
        }
    }
}
