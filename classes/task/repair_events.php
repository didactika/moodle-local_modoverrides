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

namespace local_activityoverrides\task;

use local_activityoverrides\local\calendar;

/**
 * Repairs the override events of an activity after its module changed its own events.
 *
 * It is queued when a module changes its calendar events outside the plugin, such as when its events are refreshed
 * after a restore. It runs later, and not when the change happens, because the module is still going through its own
 * events and would find them changed under it. The events are only created again if they are not right.
 *
 * @package    local_activityoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class repair_events extends \core\task\adhoc_task {
    /**
     * Queues the repair of an activity, once even if several of its events change.
     *
     * @param int $cmid The course module id.
     */
    public static function queue(int $cmid): void {
        $task = new self();
        $task->set_custom_data(['cmid' => $cmid]);
        \core\task\manager::queue_adhoc_task($task, true);
    }

    #[\Override]
    public function execute() {
        $cmid = (int) $this->get_custom_data()->cmid;
        if (calendar::needs_repair($cmid)) {
            calendar::update_events($cmid, true);
        }
    }
}
