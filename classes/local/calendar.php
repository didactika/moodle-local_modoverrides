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

use calendar_event;
use local_modoverrides\local\adapter\base;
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
 * @package    local_modoverrides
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
     * Updates the events of the overrides of an activity to the ones its overrides should have.
     *
     * Only the events that changed are deleted and created, so saving one override of an activity with hundreds of them
     * does not create all their events again.
     *
     * The modules look up their own events by activity only when they are saved (forum_update_calendar() and
     * workshop_calendar_update()), so they may update or delete one of these events instead of their own. In that case
     * $repairmoduleevents deletes these events, updates the module events again, so the module finds its own, and then
     * creates these events again.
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
            if ($repairmoduleevents) {
                self::delete_events($adapter, (int) $instance->id);
                $adapter->refresh_module_events($instance, $cmid);
            }

            $missing = [];
            foreach (self::get_expected_events($adapter, $instance, $cm) as $event) {
                $missing[self::get_event_key($event)][] = $event;
            }
            foreach (self::get_current_events($adapter, (int) $instance->id) as $record) {
                $key = self::get_event_key($record);
                if (!empty($missing[$key])) {
                    // The event is already right.
                    array_pop($missing[$key]);
                } else {
                    calendar_event::load($record)->delete();
                }
            }
            foreach ($missing as $events) {
                foreach ($events as $event) {
                    calendar_event::create($event, false);
                }
            }
        } finally {
            self::$updating--;
        }
    }

    /**
     * Returns the events of the overrides of an activity.
     *
     * @param base $adapter The adapter of the module.
     * @param int $instanceid The activity id.
     * @return stdClass[] The event records.
     */
    private static function get_current_events(base $adapter, int $instanceid): array {
        global $DB;

        [$select, $params] = self::get_module_select($adapter);
        $params['instance'] = $instanceid;
        return array_values($DB->get_records_select('event', "$select AND instance = :instance", $params));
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
        $cm = get_coursemodule_from_id('', $cmid);
        $adapter = $cm ? adapters::get($cm->modname) : null;
        if (!$adapter) {
            return false;
        }
        $instance = $adapter->get_instance((int) $cm->instance);

        $expected = array_map([self::class, 'get_event_key'], self::get_expected_events($adapter, $instance, $cm));
        $current = array_map([self::class, 'get_event_key'], self::get_current_events($adapter, (int) $instance->id));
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
        // The type is kept as the workshop start events change it with the end date of the override.
        foreach (['courseid', 'groupid', 'timestart', 'priority', 'visible', 'type'] as $field) {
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
        foreach (array_keys($adapter->get_event_types()) as $setting) {
            $isend = $settings[$setting]['type'] === base::END;
            $grouptimes = self::get_group_times($groupoverrides, $setting, $isend, $defaults[$setting]);

            // A hidden event needs a date the calendar finds with the events it hides: the activity one, or the latest of
            // the groups.
            $hiddentime = $defaults[$setting] ?: (int) max([0, ...$grouptimes]);

            $priority = CALENDAR_EVENT_USER_OVERRIDE_PRIORITY;
            foreach ($useroverrides as $override) {
                $time = $override->$setting;
                $events[] = self::get_event($adapter, $instance, $cm, $override, $setting, $time, $priority, $hiddentime);
            }

            // The same rule as the window: no date wins, then the latest end or the earliest start.
            uasort($grouptimes, fn(int $a, int $b): int => [$a !== 0, $isend ? -$a : $a] <=> [$b !== 0, $isend ? -$b : $b]);
            $priority = 1;
            foreach ($grouptimes as $id => $time) {
                $override = $groupoverrides[$id];
                $events[] = self::get_event($adapter, $instance, $cm, $override, $setting, $time, $priority++, $hiddentime);
            }
        }

        return array_values(array_filter($events));
    }

    /**
     * Returns the date of each group override that needs an event for a setting, with the same rule as the window.
     *
     * For an end, only the groups that set it count, as in {@see window::resolve()}. For a start, the window counts a
     * group that does not set it with the activity date, as the earliest start wins. So once a group sets a start, the
     * groups that do not set it get an event with the activity date too, or a user in both groups would see the start of
     * the first group in the calendar instead of the activity one, which is their start.
     *
     * @param stdClass[] $groupoverrides The group overrides of the activity, with their dates.
     * @param string $setting The setting name.
     * @param bool $isend Whether the setting is an end.
     * @param int $default The activity date.
     * @return int[] Dates indexed by override id.
     */
    private static function get_group_times(array $groupoverrides, string $setting, bool $isend, int $default): array {
        $times = [];
        foreach ($groupoverrides as $id => $override) {
            if ($override->$setting !== null) {
                $times[$id] = (int) $override->$setting;
            }
        }
        if ($isend || empty($times)) {
            return $times;
        }

        foreach ($groupoverrides as $id => $override) {
            $times[$id] ??= $default;
        }
        return $times;
    }

    /**
     * Returns the event of a date of an override, if it has one.
     *
     * @param base $adapter The adapter of the module.
     * @param stdClass $instance The activity record.
     * @param stdClass $cm The course module.
     * @param stdClass $override The override, with its dates.
     * @param string $setting The setting name.
     * @param int|null $time The date of the event, 0 for no date, or null if the override inherits it.
     * @param int $priority The event priority, the lowest one wins.
     * @param int $hiddentime The date of a hidden event.
     * @return stdClass|null The event, or null if the override has none for the date.
     */
    private static function get_event(
        base $adapter,
        stdClass $instance,
        stdClass $cm,
        stdClass $override,
        string $setting,
        ?int $time,
        int $priority,
        int $hiddentime,
    ): ?stdClass {
        if ($time === null) {
            // The user or group inherits the date, so they see the activity event or the one of a group.
            return null;
        }
        if ($time === 0 && $hiddentime === 0 && empty($override->userid)) {
            // No other date to hide for the group.
            return null;
        }

        $dates = [];
        foreach ($adapter->get_defaults($instance) as $name => $default) {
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
