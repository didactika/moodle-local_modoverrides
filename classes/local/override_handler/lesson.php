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

use invalid_parameter_exception;
use mod_lesson\event\group_override_created;
use mod_lesson\event\group_override_updated;
use mod_lesson\event\user_override_created;
use mod_lesson\event\user_override_updated;
use stdClass;

/**
 * Handles the core overrides of a lesson.
 *
 * The lesson has no override manager: it saves its overrides in mod/lesson/overrideedit.php and validates them in
 * lesson_override_form. This class does the same steps, so the lesson behaves as if the override was saved there.
 *
 * @package    local_activityoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class lesson extends base {
    /** @var string[] The PARAM_* type of the lesson settings that can be overridden, indexed by setting name. */
    private const SETTINGS = [
        'available' => PARAM_INT,
        'deadline' => PARAM_INT,
        'timelimit' => PARAM_INT,
        'review' => PARAM_INT,
        'maxattempts' => PARAM_INT,
        'retake' => PARAM_INT,
        'password' => PARAM_TEXT,
    ];

    /** @var int The highest number of attempts the override form offers. */
    private const MAX_ATTEMPTS = 10;

    /** @var int The length of the password field of the overrides table. */
    private const PASSWORD_LENGTH = 32;

    /** @var \lesson|null The lesson, loaded when needed. */
    private ?\lesson $lesson = null;

    /**
     * Returns the lesson.
     *
     * @return \lesson
     */
    private function get_lesson(): \lesson {
        global $CFG, $DB;

        require_once($CFG->dirroot . '/mod/lesson/lib.php');
        require_once($CFG->dirroot . '/mod/lesson/locallib.php');
        $this->lesson ??= new \lesson($DB->get_record('lesson', ['id' => $this->cm->instance], '*', MUST_EXIST));
        return $this->lesson;
    }

    #[\Override]
    public function get_capability(): string {
        return 'mod/lesson:manageoverrides';
    }

    #[\Override]
    public function get_settings(): array {
        return self::SETTINGS;
    }

    #[\Override]
    public function get_override(?int $userid, ?int $groupid): ?stdClass {
        global $DB;

        $params = ['lessonid' => $this->cm->instance, 'userid' => $userid, 'groupid' => $groupid];
        return $DB->get_record('lesson_overrides', $params) ?: null;
    }

    #[\Override]
    protected function save(?stdClass $existing, ?int $userid, ?int $groupid, array $settings): int {
        global $DB;

        $lesson = $this->get_lesson();

        // Values equal to the lesson ones are not overridden, the same as the override page.
        $override = (object) ['lessonid' => $lesson->id, 'userid' => $userid, 'groupid' => $groupid];
        $effective = [];
        foreach (array_keys(self::SETTINGS) as $key) {
            $value = $settings[$key] ?? null;
            if ($value !== null && $value == $lesson->$key) {
                $value = null;
            }
            $override->$key = $value;
            $effective[$key] = $value ?? $lesson->$key;
        }

        $errors = $this->validate($override, $effective);
        if (!empty($errors)) {
            throw new invalid_parameter_exception(implode(',', $errors));
        }

        $isgroup = !empty($groupid);
        if ($existing) {
            $override->id = $existing->id;
            $DB->update_record('lesson_overrides', $override);
            $eventclass = $isgroup ? group_override_updated::class : user_override_updated::class;
        } else {
            $override->id = $DB->insert_record('lesson_overrides', $override);
            $eventclass = $isgroup ? group_override_created::class : user_override_created::class;
        }

        $cachekey = $isgroup ? "{$lesson->id}_g_{$groupid}" : "{$lesson->id}_u_{$userid}";
        \cache::make('mod_lesson', 'overrides')->delete($cachekey);

        $params = ['context' => $this->context, 'objectid' => $override->id, 'other' => ['lessonid' => $lesson->id]];
        if ($isgroup) {
            $params['other']['groupid'] = $groupid;
        } else {
            $params['relateduserid'] = $userid;
        }
        $eventclass::create($params)->trigger();

        if ($isgroup) {
            // Priorities may have shifted, so the override page updates the events of every group override.
            lesson_update_events($lesson);
        } else {
            lesson_update_events($lesson, $override);
        }

        return (int) $override->id;
    }

    /**
     * Validates an override the same as lesson_override_form, and the values its fields can take.
     *
     * @param stdClass $override The override, with null where it does not override a setting.
     * @param array $effective The values of the settings for the user or group, indexed by setting name.
     * @return string[] The errors.
     */
    private function validate(stdClass $override, array $effective): array {
        $errors = [];

        $changed = false;
        foreach (array_keys(self::SETTINGS) as $key) {
            $changed = $changed || $override->$key !== null;
        }
        if (!$changed) {
            $errors['available'] = get_string('nooverridedata', 'lesson');
        }

        if (!empty($effective['available']) && !empty($effective['deadline']) && $effective['deadline'] < $effective['available']) {
            $errors['deadline'] = get_string('closebeforeopen', 'lesson');
        }

        // The form uses a duration, a yes or no for review and retake, and a list of 0 (unlimited) to 10 attempts.
        if ($effective['timelimit'] < 0) {
            $errors['timelimit'] = get_string('invalidtimelimit', 'local_activityoverrides');
        }
        foreach (['review', 'retake'] as $key) {
            if (!in_array((int) $effective[$key], [0, 1], true)) {
                $errors[$key] = get_string('wsinvalidvalue', 'local_activityoverrides', $key);
            }
        }
        if ($effective['maxattempts'] < 0 || $effective['maxattempts'] > self::MAX_ATTEMPTS) {
            $errors['maxattempts'] = get_string('wsinvalidvalue', 'local_activityoverrides', 'maxattempts');
        }
        if (\core_text::strlen((string) $effective['password']) > self::PASSWORD_LENGTH) {
            $errors['password'] = get_string('wsinvalidvalue', 'local_activityoverrides', 'password');
        }

        return $errors;
    }

    #[\Override]
    public function get_all_overrides(): array {
        global $DB;
        return array_values($DB->get_records('lesson_overrides', ['lessonid' => $this->cm->instance], 'id'));
    }

    #[\Override]
    public function get_defaults(): array {
        global $DB;

        $lesson = $DB->get_record('lesson', ['id' => $this->cm->instance], '*', MUST_EXIST);
        $defaults = [];
        foreach (array_keys(self::SETTINGS) as $name) {
            $defaults[$name] = $lesson->$name;
        }
        return $defaults;
    }

    #[\Override]
    public function purge_cache(?int $userid, ?int $groupid): void {
        $key = $groupid ? "{$this->cm->instance}_g_{$groupid}" : "{$this->cm->instance}_u_{$userid}";
        \cache::make('mod_lesson', 'overrides')->delete($key);
    }

    #[\Override]
    protected function delete_override(stdClass $override): void {
        $this->get_lesson()->delete_override($override->id);
    }
}
