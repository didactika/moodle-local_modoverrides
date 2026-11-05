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
 * Hook callbacks.
 *
 * @package    local_activityoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$callbacks = [
    [
        'hook' => \core_group\hook\after_group_membership_added::class,
        'callback' => [\local_activityoverrides\local\hook_callbacks::class, 'after_group_membership_added'],
    ],
    [
        'hook' => \core_group\hook\after_group_membership_removed::class,
        'callback' => [\local_activityoverrides\local\hook_callbacks::class, 'after_group_membership_removed'],
    ],
    [
        'hook' => \core_group\hook\after_group_deleted::class,
        'callback' => [\local_activityoverrides\local\hook_callbacks::class, 'after_group_deleted'],
    ],
    [
        'hook' => \core\hook\output\before_http_headers::class,
        'callback' => [\local_activityoverrides\local\hook_callbacks::class, 'before_http_headers'],
    ],
];
