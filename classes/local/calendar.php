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
    /** @var int How many calls of this class are changing events now, so the plugin does not react to its own changes. */
    private static int $updating = 0;

    /**
     * Returns whether this class is changing calendar events now.
     *
     * The plugin listens to the calendar events of the supported modules, to repair the override events when a module
     * changes its own ones. The changes made here must be ignored, or the repair would trigger itself.
     *
     * @return bool
     */
    public static function is_updating(): bool {
        return self::$updating > 0;
    }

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

        self::$updating++;
        try {
            self::delete_events($adapter, (int) $instance->id);
            if ($repairmoduleevents) {
                $adapter->refresh_module_events($instance, $cmid);
            }
            foreach (self::get_expected_events($adapter, $instance, $cm) as $event) {
                calendar_event::create($event, false);
            }
        } finally {
            self::$updating--;
        }
    }

    /**
     * Returns whether the override events of an activity are not the ones its overrides should have.
     *
     * It happens when the module creates its events again outside the activity form, such as after a restore: it finds
     * the override events by activity only, and updates or deletes them as if they were its own.
     *
     * @param int $cmid The course module id.
     * @return bool
     */
    public static function needs_repair(int $cmid): bool {
        global $DB;

        $cm = get_coursemodule_from_id('', $cmid);
        $adapter = $cm ? adapters::get($cm->modname) : null;
        if (!$adapter) {
            return false;
        }
        $instance = $adapter->get_instance((int) $cm->instance);

        $expected = array_map([self::class, 'get_event_key'], self::get_expected_events($adapter, $instance, $cm));
        [$select, $params] = self::get_module_select($adapter);
        $records = $DB->get_records_select('event', "$select AND instance = :instance", $params + ['instance' => $instance->id]);
        $current = array_map([self::class, 'get_event_key'], array_values($records));
        sort($expected);
        sort($current);

        return $expected !== $current;
    }

    /**
     * Returns what identifies an override event, to compare the expected events with the current ones.
     *
     * @param stdClass $event The event.
     * @return string
     */
    private static function get_event_key(stdClass $event): string {
        // The calendar saves who created a group event as its user, so the user only tells a user event (with no course).
        $userid = empty($event->courseid) ? (int) ($event->userid ?? 0) : 0;
        $key = $event->eventtype . '|' . $userid;
        foreach (['courseid', 'groupid', 'timestart', 'priority', 'visible'] as $field) {
            $key .= '|' . (int) ($event->$field ?? 0);
        }
        return $key;
    }

    /**
     * Returns the events the overrides of an activity should have.
     *
     * @param base $adapter The adapter of the module.
     * @param stdClass $instance The activity record.
     * @param stdClass $cm The course module.
     * @return stdClass[] The events.
     */
    private static function get_expected_events(base $adapter, stdClass $instance, stdClass $cm): array {
        $cmid = (int) $cm->id;
        $settings = $adapter->get_settings();
        $defaults = $adapter->get_defaults($instance);
        $overrides = override_manager::load_overrides($cmid, array_keys($settings));
        $useroverrides = array_filter($overrides, fn(stdClass $override): bool => !empty($override->userid));
        $groupoverrides = array_filter($overrides, fn(stdClass $override): bool => !empty($override->groupid));

        $events = [];
        foreach ($adapter->get_event_types() as $setting => $eventtype) {
            // A hidden event needs a date the calendar finds with the events it hides: the activity one, or the latest of
            // the groups.
            $groupsetting = array_filter($groupoverrides, fn(stdClass $override): bool => $override->$setting !== null);
            $hiddentime = $defaults[$setting] ?: (int) max([0, ...array_column($groupsetting, $setting)]);

            $priority = CALENDAR_EVENT_USER_OVERRIDE_PRIORITY;
            foreach ($useroverrides as $override) {
                $events[] = self::get_event($adapter, $instance, $cm, $override, $setting, $priority, $hiddentime, $defaults);
            }

            // The same rule as the window: no date wins, then the latest end or the earliest start.
            $isend = $settings[$setting]['type'] === base::END;
            usort($groupsetting, function (stdClass $a, stdClass $b) use ($setting, $isend): int {
                $keya = [$a->$setting !== 0, $isend ? -$a->$setting : $a->$setting];
                $keyb = [$b->$setting !== 0, $isend ? -$b->$setting : $b->$setting];
                return $keya <=> $keyb;
            });
            foreach ($groupsetting as $index => $override) {
                $events[] = self::get_event($adapter, $instance, $cm, $override, $setting, $index + 1, $hiddentime, $defaults);
            }
        }

        return array_values(array_filter($events));
    }

    /**
     * Returns the event of a date of an override, if it sets it.
     *
     * @param base $adapter The adapter of the module.
     * @param stdClass $instance The activity record.
     * @param stdClass $cm The course module.
     * @param stdClass $override The override, with its dates.
     * @param string $setting The setting name.
     * @param int $priority The event priority, the lowest one wins.
     * @param int $hiddentime The date of a hidden event.
     * @param int[] $defaults The activity dates.
     * @return stdClass|null The event, or null if the override has none for the date.
     */
    private static function get_event(
        base $adapter,
        stdClass $instance,
        stdClass $cm,
        stdClass $override,
        string $setting,
        int $priority,
        int $hiddentime,
        array $defaults,
    ): ?stdClass {
        $time = $override->$setting;
        if ($time === null) {
            // The user or group inherits the date, so they see the activity event or the one of a group.
            return null;
        }
        if ($time === 0 && $hiddentime === 0 && empty($override->userid)) {
            // No other date to hide for the group.
            return null;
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

        return $event;
    }

    /**
     * Deletes the events of the overrides of an activity.
     *
     * @param base $adapter The adapter of the module.
     * @param int $instanceid The activity id.
     */
    private static function delete_events(base $adapter, int $instanceid): void {
        global $DB;

        [$select, $params] = self::get_module_select($adapter);
        $params['instance'] = $instanceid;
        foreach ($DB->get_records_select('event', "$select AND instance = :instance", $params) as $record) {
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
