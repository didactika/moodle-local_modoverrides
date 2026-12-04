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

namespace local_modoverrides\local\override_handler;

use mod_quiz\local\quiz_overrides_cache_manager;
use mod_quiz\local\override_manager;
use mod_quiz\quiz_settings;
use stdClass;

/**
 * Handles the core overrides of a quiz, through the quiz override manager.
 *
 * @package    local_modoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class quiz extends base {
    /** @var string[] The PARAM_* type of the quiz settings that can be overridden, indexed by setting name. */
    private const SETTINGS = [
        'timeopen' => PARAM_INT,
        'timeclose' => PARAM_INT,
        'timelimit' => PARAM_INT,
        'attempts' => PARAM_INT,
        'password' => PARAM_TEXT,
    ];

    /** @var override_manager|null The quiz override manager, loaded when needed. */
    private ?override_manager $manager = null;

    /**
     * Returns the override manager of the quiz.
     *
     * @return override_manager
     */
    private function get_manager(): override_manager {
        $this->manager ??= quiz_settings::create_for_cmid((int) $this->cm->id)->get_override_manager();
        return $this->manager;
    }

    #[\Override]
    public function get_capability(): string {
        return 'mod/quiz:manageoverrides';
    }

    #[\Override]
    public function get_settings(): array {
        return self::SETTINGS;
    }

    #[\Override]
    public function get_override(?int $userid, ?int $groupid): ?stdClass {
        global $DB;

        $params = ['quiz' => $this->cm->instance, 'userid' => $userid, 'groupid' => $groupid];
        return $DB->get_record('quiz_overrides', $params) ?: null;
    }

    #[\Override]
    protected function save(?stdClass $existing, ?int $userid, ?int $groupid, array $settings): int {
        $data = $settings + ($userid ? ['userid' => $userid] : ['groupid' => $groupid]);
        if ($existing) {
            $data['id'] = $existing->id;
        }
        return $this->get_manager()->save_override($data);
    }

    #[\Override]
    public function get_all_overrides(): array {
        return array_values($this->get_manager()->get_all_overrides());
    }

    #[\Override]
    public function get_defaults(): array {
        global $DB;

        $quiz = $DB->get_record('quiz', ['id' => $this->cm->instance], '*', MUST_EXIST);
        $defaults = [];
        foreach (array_keys(self::SETTINGS) as $name) {
            $defaults[$name] = $quiz->$name;
        }
        return $defaults;
    }

    #[\Override]
    public function get_view_capabilities(): array {
        return ['mod/quiz:viewoverrides', 'mod/quiz:manageoverrides'];
    }

    #[\Override]
    public function purge_cache(?int $userid, ?int $groupid): void {
        // Moodle 5.3 caches the overrides of each user, so a group override is cleared for every member.
        $quizid = (int) $this->cm->instance;
        if ($groupid) {
            quiz_overrides_cache_manager::purge_for_group($quizid, $groupid);
        } else if ($userid) {
            quiz_overrides_cache_manager::purge_for_user($quizid, $userid);
        }
    }

    #[\Override]
    protected function delete_override(stdClass $override): void {
        $this->get_manager()->delete_overrides_by_id([(int) $override->id]);
    }
}
