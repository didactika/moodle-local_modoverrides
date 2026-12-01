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
 * Event observers.
 *
 * @package    local_activityoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$observers = [
    [
        'eventname' => '\core\event\course_module_updated',
        'callback' => '\local_activityoverrides\observer::course_module_updated',
    ],
    [
        'eventname' => '\core\event\course_module_deleted',
        'callback' => '\local_activityoverrides\observer::course_module_deleted',
    ],
    [
        'eventname' => '\core\event\course_content_deleted',
        'callback' => '\local_activityoverrides\observer::course_content_deleted',
    ],
    [
        'eventname' => '\core\event\user_enrolment_created',
        'callback' => '\local_activityoverrides\observer::user_enrolment_created',
    ],
    [
        'eventname' => '\core\event\user_deleted',
        'callback' => '\local_activityoverrides\observer::user_deleted',
    ],
    [
        'eventname' => '\core\event\course_reset_ended',
        'callback' => '\local_activityoverrides\observer::course_reset_ended',
    ],
    [
        'eventname' => '\mod_workshop\event\phase_switched',
        'callback' => '\local_activityoverrides\observer::workshop_phase_switched',
    ],
    [
        'eventname' => '\core\event\calendar_event_created',
        'callback' => '\local_activityoverrides\observer::calendar_event_changed',
    ],
    [
        'eventname' => '\core\event\calendar_event_updated',
        'callback' => '\local_activityoverrides\observer::calendar_event_changed',
    ],
    [
        'eventname' => '\core\event\calendar_event_deleted',
        'callback' => '\local_activityoverrides\observer::calendar_event_changed',
    ],
];
