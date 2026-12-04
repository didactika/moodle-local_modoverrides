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
use core\hook\output\before_http_headers;
use core_group\hook\after_group_deleted;
use core_group\hook\after_group_membership_added;
use core_group\hook\after_group_membership_removed;

/**
 * Hook callbacks that keep the overrides applied when groups change, and show students their own dates.
 *
 * @package    local_modoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class hook_callbacks {
    /**
     * Checks the current user when they open a page of an activity, and shows them their own dates.
     *
     * The check makes the extension start and end on time even if cron is late or stopped. It runs before the page
     * decides what the user can do, and the activity checks the permissions again when something is submitted.
     *
     * @param before_http_headers $hook
     */
    public static function before_http_headers(before_http_headers $hook): void {
        global $PAGE;

        if (!isloggedin() || isguestuser()) {
            return;
        }
        if (str_starts_with($PAGE->pagetype, 'course-view-')) {
            self::show_dates_in_course($PAGE->course);
            return;
        }

        // The page cm is a magic property without __isset(), so empty() can not be used on it.
        $cm = $PAGE->cm;
        $adapter = $cm ? adapters::get($cm->modname) : null;
        if (!$adapter || !in_array($PAGE->pagetype, $adapter->get_pagetypes(), true)) {
            return;
        }

        $checked = self::check_current_user($cm);
        if ($checked === null) {
            return;
        }
        try {
            $adapter->show_dates_on_page($cm, $checked['window'], $checked['extended']);
        } catch (\Throwable $e) {
            self::report_error($e);
        }
    }

    /**
     * Shows the current user their own dates in the activities of the course page.
     *
     * It only reads, and runs the same few queries however many activities have overrides: one for a user without any.
     * The role is not changed here, as nothing can be posted or submitted from the course page: the user gets it when
     * they open the activity, or from the scheduled task.
     *
     * @param \stdClass $course The course.
     */
    private static function show_dates_in_course(\stdClass $course): void {
        global $USER;

        try {
            $modinfo = get_fast_modinfo($course);
            $windows = access_sync::get_windows_in_course($modinfo, (int) $USER->id);
        } catch (\Throwable $e) {
            self::report_error($e);
            return;
        }

        foreach ($windows as $cmid => $window) {
            $cm = $modinfo->get_cm($cmid);
            try {
                adapters::get($cm->modname)->show_dates_in_course($cm, $window, $course);
            } catch (\Throwable $e) {
                self::report_error($e);
            }
        }
    }

    /**
     * Checks the current user in an activity before the activity checks their permissions.
     *
     * require_login() runs it on the activity pages, when something is submitted and in the web services, which call it
     * through validate_context(). So the extension also starts and ends on time in the mobile app. Pages that first call
     * require_login() without the activity, such as the forum post.php, get it from the adapter.
     *
     * @param \stdClass|\cm_info|null $cm The course module given to require_login().
     */
    public static function after_require_login($cm): void {
        if (!isloggedin() || isguestuser()) {
            return;
        }
        try {
            if (!$cm) {
                foreach (adapters::get_all() as $adapter) {
                    $cm = $adapter->get_request_cm() ?? $cm;
                }
            }
            if (!$cm || (isset($cm->modname) && !adapters::is_supported($cm->modname))) {
                // Every activity calls require_login(), so the unsupported ones return before loading anything.
                return;
            }
            if (!$cm instanceof \cm_info) {
                $cm = get_fast_modinfo($cm->course)->get_cm($cm->id);
            }
        } catch (\Throwable $e) {
            self::report_error($e);
            return;
        }
        if (adapters::is_supported($cm->modname)) {
            self::check_current_user($cm);
        }
    }

    /**
     * Checks the current user in an activity once per request, as require_login() and the page header both need it.
     *
     * An error never stops the user from opening the activity: it is reported and the user sees it as it is now.
     *
     * @param \cm_info $cm The course module.
     * @return array|null See {@see access_sync::check_current_user()}.
     */
    private static function check_current_user(\cm_info $cm): ?array {
        global $USER;

        $cache = \cache::make_from_params(\cache_store::MODE_REQUEST, 'local_modoverrides', 'currentuser');
        $key = $USER->id . '_' . $cm->id;
        $checked = $cache->get($key);
        if ($checked === false) {
            try {
                $checked = ['result' => access_sync::check_current_user($cm)];
            } catch (\Throwable $e) {
                self::report_error($e);
                $checked = ['result' => null];
            }
            $cache->set($key, $checked);
        }

        return $checked['result'];
    }

    /**
     * Reports an error of the plugin without stopping the operation that triggered it, like core does with event
     * observers. The change is applied later, on the next visit of the user or by the scheduled task.
     *
     * @param \Throwable $e The error.
     */
    private static function report_error(\Throwable $e): void {
        debugging('local_modoverrides: ' . $e->getMessage(), DEBUG_DEVELOPER, $e->getTrace());
    }

    /**
     * Applies the group overrides to the users added to a group.
     *
     * @param after_group_membership_added $hook
     */
    public static function after_group_membership_added(after_group_membership_added $hook): void {
        self::sync_group_members((int) $hook->groupinstance->id, $hook->userids);
    }

    /**
     * Removes the group overrides from the users removed from a group.
     *
     * @param after_group_membership_removed $hook
     */
    public static function after_group_membership_removed(after_group_membership_removed $hook): void {
        self::sync_group_members((int) $hook->groupinstance->id, $hook->userids);
    }

    /**
     * Deletes the overrides of a deleted group.
     *
     * @param after_group_deleted $hook
     */
    public static function after_group_deleted(after_group_deleted $hook): void {
        try {
            override_manager::delete_for_group((int) $hook->groupinstance->id);
        } catch (\Throwable $e) {
            self::report_error($e);
        }
    }

    /**
     * Synchronises the given users in every activity where the group has an override.
     *
     * The users are synchronised together in each activity, as a group sync or a cohort can add hundreds at once.
     * An error never stops the group change: it is reported and the users are checked again on their next visit.
     *
     * @param int $groupid The group id.
     * @param int[] $userids The user ids.
     */
    private static function sync_group_members(int $groupid, array $userids): void {
        global $DB;

        try {
            $cmids = $DB->get_fieldset(override_manager::TABLE, 'cmid', ['groupid' => $groupid]);
            foreach ($cmids as $cmid) {
                access_sync::sync_users((int) $cmid, array_map('intval', $userids));
            }
        } catch (\Throwable $e) {
            self::report_error($e);
        }
    }
}
