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
 * Lists the overrides of an activity, the same as the quiz overrides page.
 *
 * @package    local_modoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use local_modoverrides\local\access_sync;
use local_modoverrides\local\adapters;
use local_modoverrides\local\override_manager;
use local_modoverrides\output\overrides_actions;

require_once(__DIR__ . '/../../config.php');

$cmid = required_param('cmid', PARAM_INT);
$mode = optional_param('mode', '', PARAM_ALPHA);

[$course, $cm] = get_course_and_cm_from_cmid($cmid);
require_login($course, false, $cm);
adapters::require_supported($cm, 'overrides.php', array_filter(['cmid' => $cm->id, 'mode' => $mode]));

$manager = new override_manager($cm);
$context = $manager->context;
$manager->require_read_capability();
$canedit = has_capability('local/modoverrides:manageoverrides', $context);

$showallgroups = groups_get_activity_groupmode($cm) == NOGROUPS || has_capability('moodle/site:accessallgroups', $context);
$groups = $showallgroups ? groups_get_all_groups($cm->course) : groups_get_activity_allowed_groups($cm);

// Default mode is "group", unless there are no groups.
if ($mode !== 'user' && $mode !== 'group') {
    $mode = empty($groups) ? 'user' : 'group';
}
$groupmode = $mode === 'group';

$url = new moodle_url('/local/modoverrides/overrides.php', ['cmid' => $cm->id, 'mode' => $mode]);
$title = get_string('overridesforactivity', 'local_modoverrides', format_string($cm->name, true, ['context' => $context]));
$PAGE->set_url($url);
$PAGE->set_pagelayout('admin');
$PAGE->add_body_class('limitedwidth');
$PAGE->set_title($title);
$PAGE->set_heading($course->fullname);
$PAGE->activityheader->disable();
$PAGE->set_secondary_active_tab('mod_' . $cm->modname . '_useroverrides');

$headers = [];
$colclasses = [];
$overrides = [];
$extrauserfields = [];

if ($groupmode) {
    $headers[] = get_string('group');
    if ($groups) {
        [$insql, $params] = $DB->get_in_or_equal(array_keys($groups), SQL_PARAMS_NAMED);
        $params['cmid'] = $cm->id;
        $overrides = $DB->get_records_sql(
            "SELECT o.*, g.name
               FROM {local_modoverrides} o
               JOIN {groups} g ON o.groupid = g.id
              WHERE o.cmid = :cmid AND g.id $insql
           ORDER BY g.name",
            $params
        );
    }
} else {
    $colclasses[] = 'colname';
    $headers[] = get_string('user');
    $userfieldsapi = \core_user\fields::for_identity($context)->with_name()->with_userpic();
    $extrauserfields = $userfieldsapi->get_required_fields([\core_user\fields::PURPOSE_IDENTITY]);
    $userfieldssql = $userfieldsapi->get_sql('u', true, '', 'userid', false);
    foreach ($extrauserfields as $field) {
        $colclasses[] = 'col' . $field;
        $headers[] = \core_user\fields::get_display_name($field);
    }

    [$sort, $params] = users_order_by_sql('u', null, $context, $extrauserfields);
    $params['cmid'] = $cm->id;

    $groupswhere = '';
    if (!$showallgroups) {
        if ($groups) {
            // EXISTS instead of a join, so a user in several of these groups is listed once.
            [$insql, $inparams] = $DB->get_in_or_equal(array_keys($groups), SQL_PARAMS_NAMED);
            $groupswhere = " AND EXISTS (SELECT 1 FROM {groups_members} gm WHERE gm.userid = u.id AND gm.groupid $insql)";
            $params += $inparams;
        } else {
            // The user can not see any data.
            $groupswhere = ' AND 1 = 2';
        }
    }

    $overrides = $DB->get_records_sql(
        "SELECT o.*, {$userfieldssql->selects}
           FROM {local_modoverrides} o
           JOIN {user} u ON o.userid = u.id
                {$userfieldssql->joins}
          WHERE o.cmid = :cmid
                $groupswhere
       ORDER BY $sort",
        array_merge($params, $userfieldssql->params)
    );
}

$table = new html_table();
$table->head = $headers;
$table->colclasses = $colclasses;
$table->headspan = array_fill(0, count($headers), 1);
$table->head[] = get_string('overrides', 'local_modoverrides');
$table->colclasses[] = 'colsetting';
$table->colclasses[] = 'colvalue';
$table->headspan[] = 2;
if ($canedit) {
    $table->head[] = get_string('action');
    $table->colclasses[] = 'colaction';
    $table->headspan[] = 1;
}

$userurl = new moodle_url('/user/view.php', ['course' => $course->id]);
$groupurl = new moodle_url('/group/overview.php', ['id' => $course->id]);
$overrideediturl = new moodle_url('/local/modoverrides/overrideedit.php');
$overridedeleteurl = new moodle_url('/local/modoverrides/overridedelete.php');
$hasinactive = false;
$settings = $manager->adapter->get_settings();
override_manager::add_dates($overrides, array_keys($settings));

foreach ($overrides as $override) {
    // A user override is inactive if the user can not take part in the activity or is not affected by overrides.
    $active = true;
    if (!$groupmode) {
        $active = has_capability($manager->adapter->get_participant_capability(), $context, $override->userid)
            && !has_any_capability(access_sync::EXEMPT_CAPABILITIES, $context, $override->userid)
            && \core_availability\info_module::is_user_visible($cm, $override->userid);
    }
    $hasinactive = $hasinactive || !$active;

    $fields = [];
    $values = [];
    $ineffective = $manager->get_ineffective_dates((array) $override);
    foreach ($settings as $name => $setting) {
        if (isset($override->$name)) {
            $fields[] = (string) $setting['label'];
            $value = $override->$name > 0 ? userdate($override->$name) : (string) $setting['none'];
            if (isset($ineffective[$name])) {
                $value .= ' ' . $OUTPUT->pix_icon('i/warning', $ineffective[$name], 'moodle', ['class' => 'text-warning']);
            }
            $values[] = $value;
        }
    }

    $extranamebit = $active ? '' : '*';
    $usercells = [];
    if ($groupmode) {
        $cell = new html_table_cell(html_writer::link(
            new moodle_url($groupurl, ['group' => $override->groupid]),
            format_string($override->name, true, ['context' => $context]) . $extranamebit
        ));
        $cell->rowspan = count($fields);
        $usercells[] = $cell;
    } else {
        $cell = new html_table_cell(html_writer::link(
            new moodle_url($userurl, ['id' => $override->userid]),
            fullname($override) . $extranamebit
        ));
        $cell->rowspan = count($fields);
        $usercells[] = $cell;
        foreach ($extrauserfields as $field) {
            $cell = new html_table_cell(s($override->$field));
            $cell->rowspan = count($fields);
            $usercells[] = $cell;
        }
    }

    if ($canedit) {
        $actions = html_writer::link(
            new moodle_url($overrideediturl, ['id' => $override->id]),
            $OUTPUT->pix_icon('t/edit', get_string('edit')),
            ['title' => get_string('edit')]
        ) . ' ';
        $actions .= html_writer::link(
            new moodle_url($overrideediturl, ['id' => $override->id, 'action' => 'duplicate']),
            $OUTPUT->pix_icon('t/copy', get_string('copy')),
            ['title' => get_string('copy')]
        ) . ' ';
        $actions .= html_writer::link(
            new moodle_url($overridedeleteurl, ['id' => $override->id, 'sesskey' => sesskey()]),
            $OUTPUT->pix_icon('t/delete', get_string('delete')),
            ['title' => get_string('delete')]
        );
        $actioncell = new html_table_cell($actions);
        $actioncell->rowspan = count($fields);
    }

    foreach ($fields as $i => $field) {
        $row = new html_table_row();
        if (!$active) {
            $row->attributes['class'] = 'dimmed_text';
        }
        if ($i === 0) {
            $row->cells = $usercells;
        }
        $row->cells[] = new html_table_cell($field);
        $row->cells[] = new html_table_cell($values[$i]);
        if ($canedit && $i === 0) {
            $row->cells[] = $actioncell;
        }
        $table->data[] = $row;
    }
}

// Work out whether overrides can be added.
$addenabled = true;
$warningmessage = '';
if ($canedit) {
    if ($groupmode) {
        if (empty($groups)) {
            $warningmessage = get_string('groupsnone', 'local_modoverrides');
            $addenabled = false;
        }
    } else {
        $users = [];
        if ($showallgroups || $groups) {
            $groupids = $showallgroups ? '' : array_keys($groups);
            $capability = $manager->adapter->get_participant_capability();
            $users = get_users_by_capability($context, $capability, 'u.id', '', '', '', $groupids);
            $users = (new \core_availability\info_module($cm))->filter_user_list($users);
        }
        if (empty($users)) {
            $warningmessage = get_string($showallgroups || $groups ? 'usersnone' : 'groupsnone', 'local_modoverrides');
            $addenabled = false;
        }
    }
}

echo $OUTPUT->header();
echo $OUTPUT->render(new overrides_actions($cm->id, $mode, $canedit, $addenabled));
echo $OUTPUT->heading(get_string($groupmode ? 'groupoverrides' : 'useroverrides', 'local_modoverrides'));

echo html_writer::start_div('', ['id' => 'modoverrides']);
if (count($table->data)) {
    echo html_writer::table($table);
} else {
    $nonestring = $groupmode ? 'overridesnoneforgroups' : 'overridesnoneforusers';
    echo $OUTPUT->notification(get_string($nonestring, 'local_modoverrides'), 'info', false);
}
if ($hasinactive) {
    echo $OUTPUT->notification(get_string('inactiveoverridehelp', 'local_modoverrides'), 'info', false);
}
if ($warningmessage) {
    echo $OUTPUT->notification($warningmessage, 'error');
}
echo html_writer::end_div();

echo $OUTPUT->footer();
