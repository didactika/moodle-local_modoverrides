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
 * Web service functions.
 *
 * @package    local_activityoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$functions = [
    'local_activityoverrides_create_overrides' => [
        'classname' => \local_activityoverrides\external\create_overrides::class,
        'description' => 'Creates user or group overrides in forums, workshops, quizzes and assignments.',
        'type' => 'write',
        'capabilities' => 'local/activityoverrides:manageoverrides, mod/quiz:manageoverrides, mod/assign:manageoverrides',
    ],
    'local_activityoverrides_update_overrides' => [
        'classname' => \local_activityoverrides\external\update_overrides::class,
        'description' => 'Updates user or group overrides in forums, workshops, quizzes and assignments.',
        'type' => 'write',
        'capabilities' => 'local/activityoverrides:manageoverrides, mod/quiz:manageoverrides, mod/assign:manageoverrides',
    ],
    'local_activityoverrides_delete_overrides' => [
        'classname' => \local_activityoverrides\external\delete_overrides::class,
        'description' => 'Deletes user or group overrides in forums, workshops, quizzes and assignments.',
        'type' => 'write',
        'capabilities' => 'local/activityoverrides:manageoverrides, mod/quiz:manageoverrides, mod/assign:manageoverrides',
    ],
];
