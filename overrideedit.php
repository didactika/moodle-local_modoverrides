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
 * Adds or edits an activity override, the same as the quiz override page.
 *
 * @package    local_activityoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use local_activityoverrides\form\edit_override_form;
use local_activityoverrides\local\adapters;
use local_activityoverrides\local\override_manager;

require_once(__DIR__ . '/../../config.php');

$cmid = optional_param('cmid', 0, PARAM_INT);
$overrideid = optional_param('id', 0, PARAM_INT);
$action = optional_param('action', null, PARAM_ALPHA);
$reset = optional_param('reset', false, PARAM_BOOL);

$override = null;
if ($overrideid) {
    $override = $DB->get_record(override_manager::TABLE, ['id' => $overrideid], '*', MUST_EXIST);
    $cmid = (int) $override->cmid;
}
[$course, $cm] = get_course_and_cm_from_cmid($cmid);

$url = new moodle_url('/local/activityoverrides/overrideedit.php');
if ($action) {
    $url->param('action', $action);
}
if ($overrideid) {
    $url->param('id', $overrideid);
} else {
    $url->param('cmid', $cmid);
}
$PAGE->set_url($url);
$PAGE->set_secondary_active_tab('mod_' . $cm->modname . '_useroverrides');

require_login($course, false, $cm);
adapters::require_supported($cm, 'overrideedit.php', array_filter(['cmid' => $cm->id, 'action' => $action]));

$manager = new override_manager($cm);
$context = $manager->context;
$manager->require_manage_capability();

if ($override && !$manager->can_view_override($override)) {
    throw new moodle_exception('invalidoverrideid', 'local_activityoverrides');
}
if ($override) {
    override_manager::add_dates([$override->id => $override], $manager->get_setting_names());
}
$data = $override ? clone $override : new stdClass();

// Merge the activity defaults with the data.
foreach ($manager->get_setting_names() as $key) {
    if (!isset($data->$key) || $reset) {
        $data->$key = $manager->get_default($key);
    }
}

// When duplicating, the user or group and the id will change.
if ($action === 'duplicate') {
    $override->id = null;
    $override->userid = null;
    $override->groupid = null;
}

$groupmode = !empty($data->groupid) || ($action === 'addgroup' && empty($overrideid));

$listparams = ['cmid' => $cm->id, 'mode' => $groupmode ? 'group' : 'user'];
$overridelisturl = new moodle_url('/local/activityoverrides/overrides.php', $listparams);

$mform = new edit_override_form($url, $manager, $groupmode, $override);
$mform->set_data($data);

if ($mform->is_cancelled()) {
    redirect($overridelisturl);
} else if (optional_param('resetbutton', 0, PARAM_ALPHA)) {
    $url->param('reset', true);
    redirect($url);
} else if ($fromform = $mform->get_data()) {
    // The id is only kept when editing.
    if (empty($action) && !empty($overrideid)) {
        $fromform->id = $overrideid;
    }

    $id = $manager->save_override((array) $fromform);

    if (!empty($fromform->submitbutton)) {
        redirect($overridelisturl);
    }

    // The user pressed the 'again' button, so redirect back to this page.
    $url->remove_params('cmid');
    $url->param('action', 'duplicate');
    $url->param('id', $id);
    redirect($url);
}

$pagetitle = get_string('editoverride', 'local_activityoverrides');
$PAGE->navbar->add($pagetitle);
$PAGE->set_pagelayout('admin');
$PAGE->add_body_class('limitedwidth');
$PAGE->set_title($pagetitle);
$PAGE->set_heading($course->fullname);
$PAGE->activityheader->set_attrs([
    'title' => format_string($cm->name, true, ['context' => $context]),
    'description' => '',
    'hidecompletion' => true,
]);

echo $OUTPUT->header();
$mform->display();
echo $OUTPUT->footer();
