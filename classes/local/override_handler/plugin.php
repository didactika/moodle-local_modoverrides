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

use local_activityoverrides\local\override_manager;
use stdClass;

/**
 * Handles the overrides of this plugin, in the activities supported by an adapter.
 *
 * @package    local_activityoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class plugin extends base {
    /** @var override_manager|null The override manager, loaded when needed. */
    private ?override_manager $manager = null;

    /**
     * Returns the override manager of the activity.
     *
     * @return override_manager
     */
    private function get_manager(): override_manager {
        $this->manager ??= new override_manager($this->cm);
        return $this->manager;
    }

    #[\Override]
    public function get_capability(): string {
        return 'local/activityoverrides:manageoverrides';
    }

    #[\Override]
    public function get_settings(): array {
        return array_fill_keys($this->get_manager()->get_setting_names(), PARAM_INT);
    }

    #[\Override]
    public function get_override(?int $userid, ?int $groupid): ?stdClass {
        global $DB;

        $params = ['cmid' => $this->cm->id, 'userid' => $userid, 'groupid' => $groupid];
        $override = $DB->get_record(override_manager::TABLE, $params);
        if (!$override) {
            return null;
        }
        override_manager::add_dates([$override->id => $override], $this->get_manager()->get_setting_names());
        return $override;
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
        $defaults = [];
        foreach ($this->get_manager()->get_setting_names() as $name) {
            $defaults[$name] = $this->get_manager()->get_default($name);
        }
        return $defaults;
    }

    #[\Override]
    public function get_view_capabilities(): array {
        return ['local/activityoverrides:viewoverrides', 'local/activityoverrides:manageoverrides'];
    }

    #[\Override]
    protected function delete_override(stdClass $override): void {
        $this->get_manager()->delete_overrides_by_id([(int) $override->id]);
    }
}
