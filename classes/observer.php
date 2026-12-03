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

namespace local_modoverrides;

use core\event\course_content_deleted;
use core\event\course_module_deleted;
use core\event\course_module_updated;
use core\event\course_reset_ended;
use core\event\user_deleted;
use core\event\user_enrolment_created;
use local_modoverrides\local\access_sync;
use local_modoverrides\local\adapters;
use local_modoverrides\local\calendar;
use local_modoverrides\local\override_manager;
use local_modoverrides\task\repair_events;

/**
 * Event observers.
 *
 * @package    local_modoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class observer {
    /**
     * Applies the overrides again when an activity is updated, as its dates may have changed, and repairs the calendar
     * events, as the module updates its own ones looking them up by activity only.
     *
     * @param course_module_updated $event
     */
    public static function course_module_updated(course_module_updated $event): void {
        if (adapters::is_supported($event->other['modulename'])) {
            access_sync::sync_cm((int) $event->objectid);
            calendar::update_events((int) $event->objectid, true);
        }
    }

    /**
     * Queues the repair of the override events when a supported module changes its own events outside the plugin.
     *
     * The modules find their events by activity only, so when they create them again, such as when the events of the
     * modules are refreshed after a restore, they also update or delete the override events. Saving the activity and
     * resetting the course are repaired straight away by their own observers. The changes made by the plugin itself are
     * ignored, or the repair would trigger itself.
     *
     * @param \core\event\base $event A calendar event created, updated or deleted.
     */
    public static function calendar_event_changed(\core\event\base $event): void {
        global $DB;

        if (calendar::is_updating()) {
            return;
        }
        $record = $event->get_record_snapshot('event', $event->objectid);
        if (!$record || empty($record->modulename) || empty($record->instance) || !adapters::is_supported($record->modulename)) {
            return;
        }
        $cm = get_coursemodule_from_instance($record->modulename, $record->instance);
        if ($cm && $DB->record_exists(override_manager::TABLE, ['cmid' => $cm->id])) {
            repair_events::queue((int) $cm->id);
        }
    }

    /**
     * Applies the overrides again when the phase of a workshop changes, as the bypass only works in the phase of the
     * dates the user has.
     *
     * @param \mod_workshop\event\phase_switched $event
     */
    public static function workshop_phase_switched(\mod_workshop\event\phase_switched $event): void {
        access_sync::sync_cm((int) $event->contextinstanceid);
    }

    /**
     * Deletes the overrides of a deleted activity.
     *
     * @param course_module_deleted $event
     */
    public static function course_module_deleted(course_module_deleted $event): void {
        if (adapters::is_supported($event->other['modulename'])) {
            override_manager::delete_for_cm((int) $event->objectid);
        }
    }

    /**
     * Deletes the overrides of the activities removed with the content of a course.
     *
     * When a course is deleted, or its content is deleted by a restore, core removes its course modules without
     * triggering course_module_deleted, so the overrides left without a course module are deleted here.
     *
     * @param course_content_deleted $event
     */
    public static function course_content_deleted(course_content_deleted $event): void {
        override_manager::delete_orphans();
        calendar::delete_orphan_events();
    }

    /**
     * Applies the overrides of a user again when they are enrolled back in a course.
     *
     * When a user is unenrolled, core removes their roles in the course, ours included, and the overrides are kept like
     * in quiz and assign, so they apply again if the user comes back. Only the activities with an override of the user or
     * of their groups are synchronised, so enrolling many users, such as with a cohort, costs one query for each.
     *
     * @param user_enrolment_created $event
     */
    public static function user_enrolment_created(user_enrolment_created $event): void {
        foreach (override_manager::get_user_cmids_in_course((int) $event->courseid, (int) $event->relateduserid) as $cmid) {
            access_sync::sync_user($cmid, (int) $event->relateduserid);
        }
    }

    /**
     * Deletes the overrides of the activities of a reset course, like quiz and assign do by default.
     *
     * The overrides belong to the previous period, and their dates are not moved with the activity ones. A local plugin
     * can not add options to the course reset form, so they are always deleted. The reset has already moved the activity
     * dates and updated the activity events, looking them up by activity only, so they are updated again once the
     * override events are deleted. Deleting the overrides also removes the roles they gave.
     *
     * @param course_reset_ended $event
     */
    public static function course_reset_ended(course_reset_ended $event): void {
        $modinfo = get_fast_modinfo($event->courseid);
        foreach (override_manager::get_cmids_in_course((int) $event->courseid) as $cmid) {
            $manager = new override_manager($modinfo->get_cm($cmid));
            // Like quiz, for performance the deleted overrides are not logged one by one.
            $manager->delete_all_overrides(shouldlog: false);
            calendar::update_events($cmid, true);
        }
    }

    /**
     * Deletes the overrides of a deleted user. Core already removes their roles.
     *
     * @param user_deleted $event
     */
    public static function user_deleted(user_deleted $event): void {
        override_manager::delete_for_user((int) $event->objectid);
        calendar::delete_user_events((int) $event->objectid);
    }
}
