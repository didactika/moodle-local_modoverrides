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

namespace local_activityoverrides\local\override_handler;

use cm_info;
use context_module;
use invalid_parameter_exception;
use local_activityoverrides\local\adapters;
use stdClass;

/**
 * Creates, updates and deletes the overrides of one activity, for the web services.
 *
 * Each activity type keeps its overrides in its own table: the ones of this plugin for the supported modules, and the
 * core ones for quizzes and assignments. An override is found by its user or group, as there is at most one for each.
 *
 * @package    local_activityoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class base {
    /** @var context_module The activity context. */
    public readonly context_module $context;

    /**
     * Creates the handler of an activity.
     *
     * @param cm_info $cm The course module.
     */
    public function __construct(
        /** @var cm_info The course module. */
        public readonly cm_info $cm,
    ) {
        $this->context = context_module::instance($cm->id);
    }

    /**
     * Returns the handler of an activity, or null if its overrides are not supported.
     *
     * @param cm_info $cm The course module.
     * @return base|null
     */
    public static function get(cm_info $cm): ?base {
        if (adapters::is_supported($cm->modname)) {
            return new plugin($cm);
        }
        return match ($cm->modname) {
            'assign' => new assign($cm),
            'quiz' => new quiz($cm),
            default => null,
        };
    }

    /**
     * Returns the capability needed to manage the overrides of the activity.
     *
     * @return string
     */
    abstract public function get_capability(): string;

    /**
     * Returns the settings that can be overridden.
     *
     * @return string[] The PARAM_* type of each setting, indexed by setting name.
     */
    abstract public function get_settings(): array;

    /**
     * Returns the override of a user or a group.
     *
     * @param int|null $userid The user id, for a user override.
     * @param int|null $groupid The group id, for a group override.
     * @return stdClass|null The override with its id, and its settings as properties, null where it does not set them.
     */
    abstract public function get_override(?int $userid, ?int $groupid): ?stdClass;

    /**
     * Saves an override with the given settings, the same as the override form of the activity.
     *
     * @param stdClass|null $existing The override to update, or null to create one.
     * @param int|null $userid The user id, for a user override.
     * @param int|null $groupid The group id, for a group override.
     * @param array $settings The values of the overridden settings, indexed by setting name.
     * @return int The override id.
     */
    abstract protected function save(?stdClass $existing, ?int $userid, ?int $groupid, array $settings): int;

    /**
     * Deletes an override, the same as the override delete page of the activity.
     *
     * @param stdClass $override The override.
     */
    abstract protected function delete_override(stdClass $override): void;

    /**
     * Creates the override of a user or a group.
     *
     * @param int|null $userid The user id, for a user override.
     * @param int|null $groupid The group id, for a group override.
     * @param array $settings The raw values of the settings to override, indexed by setting name.
     * @return int The override id.
     */
    public function create(?int $userid, ?int $groupid, array $settings): int {
        $this->check_target($userid, $groupid, true);
        $settings = $this->clean_settings($settings);
        if ($this->get_override($userid, $groupid)) {
            throw new invalid_parameter_exception(get_string('overridemultiplerecordsexist', 'local_activityoverrides'));
        }
        return $this->save(null, $userid, $groupid, $settings);
    }

    /**
     * Updates the override of a user or a group. The settings not given keep their override values.
     *
     * @param int|null $userid The user id, for a user override.
     * @param int|null $groupid The group id, for a group override.
     * @param array $settings The raw values of the settings to change, indexed by setting name. A value equal to the
     *     activity one stops overriding the setting.
     * @return int The override id.
     */
    public function update(?int $userid, ?int $groupid, array $settings): int {
        $this->check_target($userid, $groupid, false);
        $settings = $this->clean_settings($settings);
        $existing = $this->get_existing($userid, $groupid);

        $values = [];
        foreach (array_keys($this->get_settings()) as $name) {
            if (array_key_exists($name, $settings)) {
                $values[$name] = $settings[$name];
            } else if ($existing->$name !== null) {
                $values[$name] = $existing->$name;
            }
        }
        return $this->save($existing, $userid, $groupid, $values);
    }

    /**
     * Deletes the override of a user or a group.
     *
     * @param int|null $userid The user id, for a user override.
     * @param int|null $groupid The group id, for a group override.
     * @return int The id of the deleted override.
     */
    public function delete(?int $userid, ?int $groupid): int {
        $this->check_target($userid, $groupid, false);
        $existing = $this->get_existing($userid, $groupid);
        $this->delete_override($existing);
        return (int) $existing->id;
    }

    /**
     * Returns the override of a user or a group, failing if there is none.
     *
     * @param int|null $userid The user id, for a user override.
     * @param int|null $groupid The group id, for a group override.
     * @return stdClass
     */
    private function get_existing(?int $userid, ?int $groupid): stdClass {
        $existing = $this->get_override($userid, $groupid);
        if (!$existing) {
            throw new invalid_parameter_exception(get_string('overridenotfound', 'local_activityoverrides'));
        }
        return $existing;
    }

    /**
     * Checks the override is for a user or a group the current user can access, as the override pages of the activities
     * do. A new override must also be for a user enrolled in the course, as the override forms list.
     *
     * @param int|null $userid The user id, for a user override.
     * @param int|null $groupid The group id, for a group override.
     * @param bool $isnew Whether the override is being created.
     */
    private function check_target(?int $userid, ?int $groupid, bool $isnew): void {
        if (empty($userid) && empty($groupid)) {
            throw new invalid_parameter_exception(get_string('overridemustsetuserorgroup', 'local_activityoverrides'));
        }
        if (!empty($userid) && !empty($groupid)) {
            throw new invalid_parameter_exception(get_string('overridecannotsetbothgroupanduser', 'local_activityoverrides'));
        }

        $course = $this->cm->get_course();
        if (!empty($groupid)) {
            $group = groups_get_group($groupid);
            if (empty($group) || $group->courseid != $course->id || !groups_group_visible($groupid, $course, $this->cm)) {
                throw new invalid_parameter_exception(get_string('overrideinvalidgroup', 'local_activityoverrides'));
            }
            return;
        }
        if (
            !\core_user::is_real_user($userid, true)
            || ($isnew && !is_enrolled($this->context, $userid))
            || !groups_user_groups_visible($course, $userid, $this->cm)
        ) {
            throw new invalid_parameter_exception(get_string('overrideinvaliduser', 'local_activityoverrides'));
        }
    }

    /**
     * Checks the settings can be overridden in the activity and cleans their values.
     *
     * @param array $settings The raw values, indexed by setting name.
     * @return array The clean values, indexed by setting name.
     */
    private function clean_settings(array $settings): array {
        $types = $this->get_settings();
        $clean = [];
        foreach ($settings as $name => $value) {
            if (!isset($types[$name])) {
                throw new invalid_parameter_exception(get_string('wsinvalidsetting', 'local_activityoverrides', $name));
            }
            $clean[$name] = validate_param($value, $types[$name], NULL_NOT_ALLOWED, $name);
        }
        return $clean;
    }
}
