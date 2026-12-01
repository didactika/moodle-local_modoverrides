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

/**
 * Behat data generator of local_activityoverrides.
 *
 * Overrides are given by the activity ID number and the username or the group ID number, with the dates they set,
 * such as:
 *
 *     And the following "local_activityoverrides > overrides" exist:
 *       | activity | user     | cutoffdate     |
 *       | forum1   | student1 | ##tomorrow##   |
 *
 * @package    local_activityoverrides
 * @category   test
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class behat_local_activityoverrides_generator extends behat_generator_base {
    #[\Override]
    protected function get_creatable_entities(): array {
        return [
            'overrides' => [
                'singular' => 'override',
                'datagenerator' => 'override',
                'required' => ['activity'],
                'switchids' => ['activity' => 'cmid', 'user' => 'userid', 'group' => 'groupid'],
            ],
        ];
    }
}
