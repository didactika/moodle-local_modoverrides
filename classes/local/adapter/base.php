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

namespace local_modoverrides\local\adapter;

use cm_info;
use lang_string;
use stdClass;

/**
 * What the plugin needs to know about an activity module to give its users their own dates.
 *
 * The plugin keeps the overrides, the groups, the roles, the calendar events, the course reset and the backups. Each
 * adapter tells it which dates of the module can be overridden, which capability lets a user act outside the module
 * dates, when a user needs it, and how the module shows its dates and calendar events.
 *
 * An override only extends: the module dates still block everyone, and the plugin gives the bypass capability, through
 * its own role in the module context, to the users whose own dates allow them to act when the module ones do not.
 *
 * @package    local_modoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class base {
    /** @var string A date that opens something: groups use the earliest one, an empty one counting as the default. */
    public const START = 'start';

    /** @var string A date that closes something: groups use the latest one, and 0 (no date) wins. */
    public const END = 'end';

    /**
     * Returns the module name, such as forum.
     *
     * @return string
     */
    abstract public function get_modname(): string;

    /**
     * Returns the capability that lets a user act outside the module dates, given by the plugin role.
     *
     * @return string
     */
    abstract public function get_bypass_capability(): string;

    /**
     * Returns the capability that users who can have an override hold, such as posting or submitting.
     *
     * @return string
     */
    abstract public function get_participant_capability(): string;

    /**
     * Returns the dates that can be overridden, in the order of the form.
     *
     * Each one is an array with 'type' ({@see START} or {@see END}), 'label' and 'help' (a [identifier, component] pair
     * of the help string, or null), 'field' (the field of the module record with its default, or null for a default of
     * 0) and 'none' (the string shown when the date is 0).
     *
     * @return array Arrays indexed by setting name.
     */
    abstract public function get_settings(): array;

    /**
     * Returns the module record.
     *
     * @param int $instanceid The module instance id.
     * @return stdClass
     */
    public function get_instance(int $instanceid): stdClass {
        global $DB;
        return $DB->get_record($this->get_modname(), ['id' => $instanceid], '*', MUST_EXIST);
    }

    /**
     * Returns the module dates used when an override does not set them.
     *
     * @param stdClass $instance The module record.
     * @return int[] Dates indexed by setting name.
     */
    public function get_defaults(stdClass $instance): array {
        $defaults = [];
        foreach ($this->get_settings() as $name => $setting) {
            $defaults[$name] = $setting['field'] ? (int) ($instance->{$setting['field']} ?? 0) : 0;
        }
        return $defaults;
    }

    /**
     * Validates the dates of a user, as the module form does with its own dates.
     *
     * @param array $dates The dates of the override, the module ones where it does not set them.
     * @return lang_string[] Errors indexed by setting name.
     */
    abstract public function validate(array $dates): array;

    /**
     * Returns the dates of an override that can not take effect, as an override can only extend the module dates.
     *
     * They are not errors: the override can be saved, and the teacher is warned that these dates do not restrict the user.
     *
     * @param stdClass $instance The module record.
     * @param array $dates The dates the override sets, indexed by setting name, null where it does not set them.
     * @return lang_string[] Why each date has no effect, indexed by setting name.
     */
    public function get_ineffective_dates(stdClass $instance, array $dates): array {
        return [];
    }

    /**
     * Returns why a date of an override can not extend the module date, if it can not.
     *
     * A start only extends if it is earlier than the module one, and an end if it is later. A module without the date
     * does not limit the user, so no override of it extends them.
     *
     * @param string $type {@see START} or {@see END}.
     * @param int|null $value The date of the override, 0 for no date, or null if it does not set it.
     * @param int $moduledate The module date, 0 for no date.
     * @return lang_string|null
     */
    protected function get_ineffective_reason(string $type, ?int $value, int $moduledate): ?lang_string {
        if (empty($value)) {
            // Not set, or no date, which only extends.
            return null;
        }
        if ($type === self::START && ($moduledate === 0 || $value > $moduledate)) {
            return new lang_string('ineffectivestart', 'local_modoverrides');
        }
        if ($type === self::END && ($moduledate === 0 || $value < $moduledate)) {
            return new lang_string('ineffectiveend', 'local_modoverrides');
        }
        return null;
    }

    /**
     * Returns whether the module dates block the user now and their own dates allow them, so they need the bypass.
     *
     * @param stdClass $instance The module record.
     * @param array $window The dates of the user, see {@see \local_modoverrides\local\window::resolve()}.
     * @param int $now The current time.
     * @return bool
     */
    abstract public function is_extended(stdClass $instance, array $window, int $now): bool;

    /**
     * Returns the fields of the module record whose dates can change whether a user needs the bypass, so the scheduled
     * task checks the module when they are reached.
     *
     * @return string[]
     */
    abstract public function get_transition_fields(): array;

    /**
     * Returns the calendar event type of each date that has one.
     *
     * @return string[] Event types indexed by setting name.
     */
    abstract public function get_event_types(): array;

    /**
     * Returns the calendar event of a date, as the module creates it, without course, user, group or priority.
     *
     * @param stdClass $instance The module record.
     * @param int $cmid The course module id.
     * @param string $setting The setting name.
     * @param int $time The date.
     * @param array $dates All the dates of the override, the module ones where it does not set them.
     * @return stdClass
     */
    abstract public function create_event(stdClass $instance, int $cmid, string $setting, int $time, array $dates): stdClass;

    /**
     * Updates the module calendar events, as the module does when it is saved.
     *
     * @param stdClass $instance The module record.
     * @param int $cmid The course module id.
     */
    abstract public function refresh_module_events(stdClass $instance, int $cmid): void;

    /**
     * Returns the page types of the module where the current user is checked and their dates are shown.
     *
     * @return string[]
     */
    abstract public function get_pagetypes(): array;

    /**
     * Shows the current user their own dates in a page of the module.
     *
     * @param cm_info $cm The course module.
     * @param array $window The dates of the user.
     * @param bool $extended Whether the user has the bypass now.
     */
    abstract public function show_dates_on_page(cm_info $cm, array $window, bool $extended): void;

    /**
     * Shows the current user their own dates in the activity of the course page.
     *
     * @param cm_info $cm The course module.
     * @param array $window The dates of the user.
     * @param stdClass $course The course.
     */
    abstract public function show_dates_in_course(cm_info $cm, array $window, stdClass $course): void;

    /**
     * Returns the course module of a request that calls require_login() without it, if the module has such a page.
     *
     * @return cm_info|null
     */
    public function get_request_cm(): ?cm_info {
        return null;
    }

    /**
     * Returns a warning for the override form, about how the module settings limit the overrides, if any.
     *
     * @param stdClass $instance The module record.
     * @return string|null
     */
    public function get_form_warning(stdClass $instance): ?string {
        return null;
    }

    /**
     * Overrides the dates of the module custom data for this request, so mod_{modname}\dates shows the user ones.
     *
     * @param cm_info $cm The course module.
     * @param array $window The dates of the user.
     * @param array $fields Custom data names indexed by setting name.
     */
    protected function override_customdata(cm_info $cm, array $window, array $fields): void {
        foreach ($fields as $setting => $field) {
            if ($window[$setting] !== (int) ($cm->customdata[$field] ?? 0)) {
                $cm->override_customdata($field, $window[$setting]);
            }
        }
    }
}
