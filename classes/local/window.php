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

use local_activityoverrides\local\adapter\base;
use stdClass;

/**
 * Computes the dates of a user from the activity dates and the overrides that apply to them.
 *
 * The rules follow the quiz overrides: the user override wins, and the dates it does not set are taken from the group
 * overrides, using the earliest start (an empty start counts as the activity one) and the latest end (a date of 0 means
 * no date or no limit and wins).
 *
 * @package    local_activityoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class window {
    /**
     * Resolves the dates of a user.
     *
     * @param array $settings The settings of the adapter, see {@see base::get_settings()}.
     * @param int[] $defaults The activity dates, indexed by setting name.
     * @param stdClass|null $useroverride The user override, if any, with its dates as properties (null if not set).
     * @param stdClass[] $groupoverrides The overrides of the groups the user belongs to.
     * @return int[]|null The dates of the user indexed by setting name (0 means no date), or null if no override applies.
     */
    public static function resolve(array $settings, array $defaults, ?stdClass $useroverride, array $groupoverrides): ?array {
        if ($useroverride === null && empty($groupoverrides)) {
            return null;
        }

        $window = [];
        foreach ($settings as $name => $setting) {
            $value = $useroverride->$name ?? null;
            if ($value === null && !empty($groupoverrides)) {
                $value = $setting['type'] === base::START
                    ? self::earliest_group_date($groupoverrides, $name, $defaults[$name])
                    : self::latest_group_date($groupoverrides, $name);
            }
            $window[$name] = (int) ($value ?? $defaults[$name]);
        }
        return $window;
    }

    /**
     * Returns the earliest start of the group overrides, where an empty one counts as the activity one.
     *
     * @param stdClass[] $groupoverrides The group overrides.
     * @param string $name The setting name.
     * @param int $default The activity date.
     * @return int
     */
    private static function earliest_group_date(array $groupoverrides, string $name, int $default): int {
        return min(array_map(fn(stdClass $override): int => (int) ($override->$name ?? $default), $groupoverrides));
    }

    /**
     * Returns the latest date the group overrides set for an end, where 0 means no date and wins.
     *
     * @param stdClass[] $groupoverrides The group overrides.
     * @param string $name The setting name.
     * @return int|null The date, or null if no group override sets it.
     */
    private static function latest_group_date(array $groupoverrides, string $name): ?int {
        $dates = [];
        foreach ($groupoverrides as $override) {
            if (isset($override->$name)) {
                $dates[] = (int) $override->$name;
            }
        }
        if (empty($dates)) {
            return null;
        }

        return in_array(0, $dates, true) ? 0 : max($dates);
    }
}
