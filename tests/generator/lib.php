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

use local_activityoverrides\local\override_manager;

/**
 * Data generator of local_activityoverrides.
 *
 * @package    local_activityoverrides
 * @category   test
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class local_activityoverrides_generator extends component_generator_base {
    /**
     * Creates an override, as the override form saves it, with its roles and calendar events.
     *
     * @param array|stdClass $record The override: cmid, userid or groupid, and the dates it sets, by setting name.
     * @return int The override id.
     */
    public function create_override($record): int {
        $record = (array) $record;
        if (empty($record['cmid'])) {
            throw new coding_exception('An override needs the course module id (cmid)');
        }

        [, $cm] = get_course_and_cm_from_cmid((int) $record['cmid']);
        return (new override_manager($cm))->save_override($record);
    }
}
