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

use calendar_event;
use local_activityoverrides\local\adapter\base;
use stdClass;

/**
 * Calendar events of the override dates, like the assignment and quiz overrides.
 *
 * Each override date with an event type gets an event of the activity with a priority: user overrides for the user,
 * group overrides for the group. The calendar, the timeline and the mobile app show each user the event with the best
 * priority instead of the activity one. A date of 0 (no date) gets a hidden event, so the user sees none.
 *
 * The activity modules never give their own events a priority, so the events of the plugin are the events of the
 * supported modules and event types with a priority.
 *
 * @package    local_activityoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class calendar {
    /**
     * Creates the events of the overrides of an activity again.
     *
     * The modules look up their own events by activity only when they are saved (forum_update_calendar() and
     * workshop_calendar_update()), so they may update or delete one of these events instead of their own. In that case
     * $repairmoduleevents updates the module events again once these events are deleted, so the module finds its own.
     *
     * @param int $cmid The course module id.
     * @param bool $repairmoduleevents Whether to update the module events again, after the activity was updated.
     */
    public static function update_events(int $cmid, bool $repairmoduleevents = false): void {
        global $CFG;

        require_once($CFG->dirroot . '/calendar/lib.php');

        $cm = get_coursemodule_from_id('', $cmid);
        $adapter = $cm ? adapters::get($cm->modname) : null;
        if (!$adapter) {
            return;
        }
        $instance = $adapter->get_instance((int) $cm->instance);
        $eventtypes = $adapter->get_event_types();

        self::delete_events($adapter, (int) $instance->id);
        if ($repairmoduleevents) {
            $adapter->refresh_module_events($instance, $cmid);
        }

        $settings = $adapter->get_settings();
        $defaults = $adapter->get_defaults($instance);
        $overrides = override_manager::load_overrides($cmid, array_keys($settings));
        $useroverrides = array_filter($overrides, fn(stdClass $override): bool => !empty($override->userid));
        $groupoverrides = array_filter($overrides, fn(stdClass $override): bool => !empty($override->groupid));

        foreach ($eventtypes as $setting => $eventtype) {
            // A hidden event needs a date the calendar finds with the events it hides: the activity one, or the latest of
            // the groups.
            $groupsetting = array_filter($groupoverrides, fn(stdClass $override): bool => $override->$setting !== null);
            $hiddentime = $defaults[$setting] ?: (int) max([0, ...array_column($groupsetting, $setting)]);

            $priority = CALENDAR_EVENT_USER_OVERRIDE_PRIORITY;
            foreach ($useroverrides as $override) {
                self::create_event($adapter, $instance, $cm, $override, $setting, $priority, $hiddentime, $defaults);
            }

            // The same rule as the window: no date wins, then the latest end or the earliest start.
            $isend = $settings[$setting]['type'] === base::END;
            usort($groupsetting, function (stdClass $a, stdClass $b) use ($setting, $isend): int {
                $keya = [$a->$setting !== 0, $isend ? -$a->$setting : $a->$setting];
                $keyb = [$b->$setting !== 0, $isend ? -$b->$setting : $b->$setting];
                return $keya <=> $keyb;
            });
            foreach ($groupsetting as $index => $override) {
                self::create_event($adapter, $instance, $cm, $override, $setting, $index + 1, $hiddentime, $defaults);
            }
        }
    }

    /**
     * Creates the event of a date of an override, if it sets it.
     *
     * @param base $adapter The adapter of the module.
     * @param stdClass $instance The activity record.
     * @param stdClass $cm The course module.
     * @param stdClass $override The override, with its dates.
     * @param string $setting The setting name.
     * @param int $priority The event priority, the lowest one wins.
     * @param int $hiddentime The date of a hidden event.
     * @param int[] $defaults The activity dates.
     */
    private static function create_event(
        base $adapter,
        stdClass $instance,
        stdClass $cm,
        stdClass $override,
        string $setting,
        int $priority,
        int $hiddentime,
        array $defaults,
    ): void {
        $time = $override->$setting;
        if ($time === null) {
            // The user or group inherits the date, so they see the activity event or the one of a group.
            return;
        }
        if ($time === 0 && $hiddentime === 0 && empty($override->userid)) {
            // No other date to hide for the group.
            return;
        }

        $dates = [];
        foreach ($defaults as $name => $default) {
            $dates[$name] = $override->$name ?? $default;
        }

        // A hidden event hides the other events of the user for that date.
        $event = $adapter->create_event($instance, (int) $cm->id, $setting, $time ?: $hiddentime, $dates);
        $event->courseid = $override->userid ? 0 : $cm->course;
        $event->groupid = $override->groupid ? (int) $override->groupid : 0;
        $event->userid = $override->userid ? (int) $override->userid : 0;
        $event->priority = $priority;
        $event->visible = (int) ($time > 0 && instance_is_visible($cm->modname, $instance));

        calendar_event::create($event, false);
    }

    /**
     * Deletes the events of the overrides of an activity.
     *
     * @param base $adapter The adapter of the module.
     * @param int $instanceid The activity id.
     */
    private static function delete_events(base $adapter, int $instanceid): void {
        global $DB;

        [$typesql, $params] = $DB->get_in_or_equal(array_values($adapter->get_event_types()), SQL_PARAMS_NAMED);
        $select = "modulename = :modulename AND instance = :instance AND eventtype $typesql AND priority IS NOT NULL";
        $params += ['modulename' => $adapter->get_modname(), 'instance' => $instanceid];
        foreach ($DB->get_records_select('event', $select, $params) as $record) {
            calendar_event::load($record)->delete();
        }
    }

    /**
     * Returns the SQL that selects the events of the plugin for a module.
     *
     * @param base $adapter The adapter of the module.
     * @return array The SQL and its parameters.
     */
    private static function get_module_select(base $adapter): array {
        global $DB;

        [$typesql, $params] = $DB->get_in_or_equal(array_values($adapter->get_event_types()), SQL_PARAMS_NAMED);
        $params['modulename'] = $adapter->get_modname();
        return ["modulename = :modulename AND eventtype $typesql AND priority IS NOT NULL", $params];
    }

    /**
     * Deletes the events of the overrides of a deleted user. Core only deletes the events of their courses.
     *
     * @param int $userid The user id.
     */
    public static function delete_user_events(int $userid): void {
        global $DB;

        foreach (adapters::get_all() as $adapter) {
            [$select, $params] = self::get_module_select($adapter);
            $DB->delete_records_select('event', "$select AND userid = :userid", $params + ['userid' => $userid]);
        }
    }

    /**
     * Deletes the user override events of deleted activities. Deleting a course only deletes the events of the course.
     */
    public static function delete_orphan_events(): void {
        global $DB;

        foreach (adapters::get_all() as $adapter) {
            [$select, $params] = self::get_module_select($adapter);
            $table = $adapter->get_modname();
            $DB->delete_records_select('event', "$select AND instance NOT IN (SELECT id FROM {{$table}})", $params);
        }
    }

    /**
     * Deletes the events of the overrides of every activity, on uninstall.
     */
    public static function delete_all_events(): void {
        global $DB;

        foreach (adapters::get_all() as $adapter) {
            [$select, $params] = self::get_module_select($adapter);
            $DB->delete_records_select('event', $select, $params);
        }
    }
}
