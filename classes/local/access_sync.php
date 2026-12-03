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

use context_course;
use context_module;
use core\clock;
use core\di;

/**
 * Applies the overrides by assigning or unassigning the extended role in the activity context.
 *
 * @package    local_modoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class access_sync {
    /** @var array Capabilities that make a user exempt from the overrides. */
    public const EXEMPT_CAPABILITIES = [
        'local/modoverrides:manageoverrides',
        'local/modoverrides:viewoverrides',
    ];

    /** @var int Up to this many users, the exempt ones are checked one by one instead of in the whole activity. */
    private const EXEMPT_CHECK_ONE_BY_ONE = 20;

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
     * Synchronises some users of an activity at once, such as the users added to a group.
     *
     * @param int $cmid The course module id.
     * @param int[] $userids The user ids.
     */
    public static function sync_users(int $cmid, array $userids): void {
        if (!empty($userids)) {
            self::sync($cmid, $userids);
        }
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
            debugging('local_modoverrides: the extended role is not configured, overrides are not applied.', DEBUG_DEVELOPER);
            return null;
        }

        $userid = (int) $USER->id;
        $result = self::sync((int) $cm->id, [$userid], $cm)[$userid] ?? null;
        if ($result === null) {
            return null;
        }
        if ($result['changed']) {
            reload_all_capabilities();
        }

        return $result['applies'] ? ['window' => $result['window'], 'extended' => $result['extended']] : null;
    }

    /**
     * Returns the dates of a user in every activity of a course where an override applies to them, without changing roles.
     *
     * The course page only shows the dates, so it does not need the role, which the user gets when they open the activity
     * or from the scheduled task. It runs the same few queries however many activities have overrides.
     *
     * @param \course_modinfo $modinfo The course, as seen by the user.
     * @param int $userid The user id.
     * @return array The dates of the user (see {@see window::resolve()}), indexed by course module id.
     */
    public static function get_windows_in_course(\course_modinfo $modinfo, int $userid): array {
        global $DB;

        $courseid = (int) $modinfo->get_course_id();
        $overrides = override_manager::get_user_overrides_in_course($courseid, $userid);
        if (empty($overrides) || is_siteadmin($userid) || !is_enrolled(context_course::instance($courseid), $userid)) {
            return [];
        }

        $bycm = [];
        $instanceids = [];
        $settingnames = [];
        foreach ($overrides as $override) {
            $cm = $modinfo->get_cms()[$override->cmid] ?? null;
            $adapter = $cm ? adapters::get($cm->modname) : null;
            if (!$adapter) {
                continue;
            }
            $bycm[$cm->id][] = $override;
            $instanceids[$cm->modname][] = (int) $cm->instance;
            $settingnames = array_merge($settingnames, array_keys($adapter->get_settings()));
        }
        if (empty($bycm)) {
            return [];
        }
        override_manager::add_dates($overrides, array_values(array_unique($settingnames)));

        $instances = [];
        foreach ($instanceids as $modname => $ids) {
            $instances[$modname] = $DB->get_records_list($modname, 'id', array_unique($ids));
        }

        $windows = [];
        foreach ($bycm as $cmid => $cmoverrides) {
            $cm = $modinfo->get_cm($cmid);
            $instance = $instances[$cm->modname][$cm->instance] ?? null;
            if (!$instance || has_any_capability(self::EXEMPT_CAPABILITIES, context_module::instance($cmid), $userid, false)) {
                continue;
            }
            $adapter = adapters::get($cm->modname);
            $useroverride = null;
            $groupoverrides = [];
            foreach ($cmoverrides as $override) {
                if (!empty($override->userid)) {
                    $useroverride = $override;
                } else {
                    $groupoverrides[$override->groupid] = $override;
                }
            }
            $window = window::resolve($adapter->get_settings(), $adapter->get_defaults($instance), $useroverride, $groupoverrides);
            if ($window !== null) {
                $windows[$cmid] = $window;
            }
        }

        return $windows;
    }

    /**
     * Synchronises the given users of an activity, or every affected user if none is given.
     *
     * This is the only place that decides whether a user has an extension, for a whole activity or for some users. Only
     * users enrolled in the course can have one: when a user is unenrolled core removes their roles, and they must not
     * get the extended role back until they are enrolled again.
     *
     * When some users are given, only their overrides and those of their groups are loaded, so checking a user costs
     * the same whatever the number of overrides of the activity.
     *
     * @param int $cmid The course module id.
     * @param int[]|null $userids The users to synchronise, or null for every affected user.
     * @param \cm_info|null $cm The course module, if the caller has it.
     * @return array For each user id, an array with 'window' (see {@see window::resolve()}), 'applies' (whether an
     *     override applies to them: they have one and are enrolled and not exempt), 'extended' (whether they have an
     *     extension now) and 'changed' (whether their role was assigned or removed).
     */
    private static function sync(int $cmid, ?array $userids, ?\cm_info $cm = null): array {
        $cm ??= get_coursemodule_from_id('', $cmid);
        $adapter = $cm ? adapters::get($cm->modname) : null;
        if (!$adapter) {
            return [];
        }
        $instance = $adapter->get_instance((int) $cm->instance);
        $settings = $adapter->get_settings();
        $defaults = $adapter->get_defaults($instance);
        $context = context_module::instance($cmid);

        $wholeactivity = $userids === null;
        if ($wholeactivity) {
            $overrides = override_manager::load_overrides($cmid, array_keys($settings));
        } else {
            $userids = array_values(array_unique(array_map('intval', $userids)));
            $overrides = override_manager::load_overrides_for_users($cmid, $userids, array_keys($settings));
        }

        $useroverrides = [];
        $groupoverrides = [];
        foreach ($overrides as $override) {
            if (!empty($override->userid)) {
                $useroverrides[$override->userid] = $override;
            } else {
                $groupoverrides[$override->groupid] = $override;
            }
        }

        if (!$wholeactivity && count($userids) === 1) {
            // The group overrides loaded for a single user are those of their groups.
            $membership = [$userids[0] => array_keys($groupoverrides)];
        } else {
            $membership = self::get_group_membership(array_keys($groupoverrides), $userids);
        }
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
     * A single user is checked with is_enrolled(), which uses the enrolments cached in the session of the current user.
     *
     * @param int $courseid The course id.
     * @param int[] $userids The user ids.
     * @return array User ids as keys.
     */
    private static function get_enrolled_users(int $courseid, array $userids): array {
        global $DB;

        $coursecontext = context_course::instance($courseid);
        if (count($userids) === 1) {
            $userid = reset($userids);
            return is_enrolled($coursecontext, $userid) ? [$userid => true] : [];
        }

        [$enrolledsql, $params] = get_enrolled_sql($coursecontext, '', 0, false);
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
        if ($userids === null || count($userids) > self::EXEMPT_CHECK_ONE_BY_ONE) {
            // One query for the whole activity, instead of loading the permissions of every user.
            $exempt = get_users_by_capability($context, self::EXEMPT_CAPABILITIES, 'u.id');
            return $userids === null ? $exempt : array_intersect_key($exempt, array_flip($userids));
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
