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
 * Deletes an activity override, the same as the quiz override page.
 *
 * @package    local_activityoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use local_activityoverrides\form\edit_override_form;
use local_activityoverrides\local\adapters;
use local_activityoverrides\local\override_manager;

require_once(__DIR__ . '/../../config.php');

$overrideid = required_param('id', PARAM_INT);
$confirm = optional_param('confirm', false, PARAM_BOOL);

$override = $DB->get_record(override_manager::TABLE, ['id' => $overrideid], '*', MUST_EXIST);
[$course, $cm] = get_course_and_cm_from_cmid($override->cmid);

require_login($course, false, $cm);
adapters::require_supported($cm, 'overrides.php', ['cmid' => $cm->id]);

$manager = new override_manager($cm);
$context = $manager->context;
$manager->require_manage_capability();
if (!$manager->can_view_override($override)) {
    throw new moodle_exception('invalidoverrideid', 'local_activityoverrides');
}

$url = new moodle_url('/local/activityoverrides/overridedelete.php', ['id' => $override->id]);
$confirmurl = new moodle_url($url, ['confirm' => 1]);
$cancelurl = new moodle_url(
    '/local/activityoverrides/overrides.php',
    ['cmid' => $cm->id, 'mode' => empty($override->userid) ? 'group' : 'user']
);

if ($confirm) {
    require_sesskey();
    $manager->delete_overrides([$override]);
    redirect($cancelurl);
}

$title = get_string('deletecheck', null, get_string('override', 'local_activityoverrides'));
$PAGE->set_url($url);
$PAGE->set_secondary_active_tab('mod_' . $cm->modname . '_useroverrides');
$PAGE->set_pagelayout('admin');
$PAGE->add_body_class('limitedwidth');
$PAGE->navbar->add($title);
$PAGE->set_title($title);
$PAGE->set_heading($course->fullname);
$PAGE->activityheader->set_attrs([
    'title' => format_string($cm->name, true, ['context' => $context]),
    'description' => '',
    'hidecompletion' => true,
]);

echo $OUTPUT->header();

if ($override->groupid) {
    $groupname = format_string(groups_get_group_name($override->groupid), true, ['context' => $context]);
    $confirmstr = get_string('overridedeletegroupsure', 'local_activityoverrides', $groupname);
} else {
    $user = $DB->get_record('user', ['id' => $override->userid]);
    profile_load_custom_fields($user);
    $username = edit_override_form::display_user_name($user, \core_user\fields::get_identity_fields($context));
    $confirmstr = get_string('overridedeleteusersure', 'local_activityoverrides', $username);
}

echo $OUTPUT->confirm($confirmstr, $confirmurl, $cancelurl);
echo $OUTPUT->footer();
