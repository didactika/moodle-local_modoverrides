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
use local_activityoverrides\local\override_manager;

/**
 * Checks the override events of every activity with overrides, and repairs the ones that are not right.
 *
 * The events are repaired as soon as a module changes them through the calendar API, by {@see repair_events}. This
 * task covers any other way they can go wrong, such as a module writing to the events table directly.
 *
 * @package    local_activityoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class check_events extends \core\task\scheduled_task {
    #[\Override]
    public function get_name() {
        return get_string('taskcheckevents', 'local_activityoverrides');
    }

    #[\Override]
    public function execute() {
        global $DB;

        $cmids = $DB->get_fieldset_sql('SELECT DISTINCT cmid FROM {' . override_manager::TABLE . '}');
        foreach ($cmids as $cmid) {
            if (calendar::needs_repair((int) $cmid)) {
                mtrace("Repairing the override events of the course module {$cmid}");
                calendar::update_events((int) $cmid, true);
            }
        }
    }
}
