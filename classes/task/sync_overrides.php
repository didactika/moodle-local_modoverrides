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

use core\clock;
use core\di;
use local_activityoverrides\local\access_sync;
use local_activityoverrides\local\adapters;

/**
 * Applies the overrides of the activities whose dates have been reached since the last sync.
 *
 * The task keeps its own sync time instead of the task last run time, because Moodle stores the last run time when the
 * task ends, so dates reached while it runs would be missed.
 *
 * @package    local_activityoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class sync_overrides extends \core\task\scheduled_task {
    /** @var string Config name of the time the last sync covered. */
    public const LAST_SYNC_CONFIG = 'lastsynctime';

    #[\Override]
    public function get_name() {
        return get_string('tasksyncoverrides', 'local_activityoverrides');
    }

    #[\Override]
    public function execute() {
        $from = (int) get_config('local_activityoverrides', self::LAST_SYNC_CONFIG);
        $to = di::get(clock::class)->time();

        foreach ($this->get_cmids_to_sync($from, $to) as $cmid) {
            access_sync::sync_cm($cmid);
        }

        // Only saved once every activity is synced, so a failed run is covered by the next one.
        set_config(self::LAST_SYNC_CONFIG, $to, 'local_activityoverrides');
    }

    /**
     * Returns the activities with an override date, or an activity date that can change the overrides, in the period.
     *
     * Both ends are included: a cut-off date only closes posting the second after it, so a date equal to the previous
     * sync time must be checked again. Syncing an activity twice changes nothing.
     *
     * @param int $from Start of the period, included.
     * @param int $to End of the period, included.
     * @return int[] Course module ids.
     */
    public function get_cmids_to_sync(int $from, int $to): array {
        global $DB;

        $sql = "SELECT DISTINCT o.cmid
                  FROM {local_activityoverrides} o
                  JOIN {local_activityoverrides_date} d ON d.overrideid = o.id
                 WHERE d.value >= :from AND d.value <= :to";
        $cmids = $DB->get_fieldset_sql($sql, ['from' => $from, 'to' => $to]);

        foreach (adapters::get_all() as $modname => $adapter) {
            $conditions = [];
            $params = ['modname' => $modname];
            foreach ($adapter->get_transition_fields() as $i => $field) {
                $conditions[] = "(i.$field >= :from$i AND i.$field <= :to$i)";
                $params += ["from$i" => $from, "to$i" => $to];
            }
            $sql = "SELECT DISTINCT o.cmid
                      FROM {local_activityoverrides} o
                      JOIN {course_modules} cm ON cm.id = o.cmid
                      JOIN {modules} m ON m.id = cm.module AND m.name = :modname
                      JOIN {{$modname}} i ON i.id = cm.instance
                     WHERE " . implode(' OR ', $conditions);
            $cmids = array_merge($cmids, $DB->get_fieldset_sql($sql, $params));
        }

        return array_values(array_unique(array_map('intval', $cmids)));
    }
}
