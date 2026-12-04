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
 * Strings for component 'local_modoverrides', language 'en'.
 *
 * @package    local_modoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['activitydate:opened'] = 'Opened:';
$string['activitydate:opens'] = 'Opens:';
$string['activitynotsupported'] = 'This activity does not support overrides.';
$string['addnewgroupoverride'] = 'Add group override';
$string['addnewuseroverride'] = 'Add user override';
$string['allowpostingfrom'] = 'Allow posting from';
$string['allowpostingfrom_help'] = 'If enabled, the extension applies from this date. Before it, the user or group follows the forum cut-off date.';
$string['cutoffbeforestart'] = 'The cut-off date must be later than the date posting is allowed from.';
$string['cutoffdate'] = 'Cut-off date';
$string['cutoffdate_help'] = 'If enabled, the user or group can keep posting after the forum cut-off date until this date. If disabled, they can keep posting with no limit.';
$string['cutoffdatereachedopens'] = 'The cut-off date for posting to this forum is reached, but you will be able to post to it from {$a}.';
$string['duebeforestart'] = 'The due date cannot be earlier than the date posting is allowed from.';
$string['duedate'] = 'Due date';
$string['duedate_help'] = 'If enabled, the user or group sees this due date instead of the forum one. Like the forum due date, posting is still allowed after it: use the cut-off date to stop posting. If disabled, they have no due date.';
$string['editoverride'] = 'Edit override';
$string['eventoverridecreated'] = 'Activity override created';
$string['eventoverridedeleted'] = 'Activity override deleted';
$string['eventoverrideupdated'] = 'Activity override updated';
$string['extendedroledescription'] = 'Assigned automatically by activity overrides while a user can act outside the activity dates, such as posting after the forum cut-off date. It can not be assigned manually.';
$string['extendedrolename'] = 'Activity dates extended';
$string['groupoverrides'] = 'Group overrides';
$string['groupsnone'] = 'There are no groups you can access.';
$string['inactiveoverridehelp'] = '* This user can not take part in this activity or is not affected by overrides, so the override has no effect.';
$string['ineffectivedate'] = '{$a->setting}: {$a->message}';
$string['ineffectiveend'] = 'An override can only extend the activity dates, never restrict them. This end is earlier than the activity one, or the activity has none, so the user can still act until the activity end.';
$string['ineffectivepostingfrom'] = 'An override can only extend the forum dates, never restrict them. Everyone can post until the forum cut-off date, so a posting start before it, or in a forum without one, has no effect.';
$string['ineffectivestart'] = 'An override can only extend the activity dates, never restrict them. This start is later than the activity one, or the activity has none, so it does not stop the user before it.';
$string['invalidoverrideid'] = 'Invalid override id';
$string['invalidtimelimit'] = 'The time limit can not be negative.';
$string['modoverrides:manageoverrides'] = 'Manage activity overrides';
$string['modoverrides:viewoverrides'] = 'View activity overrides';
$string['nocutoffdate'] = 'No cut-off date';
$string['nodate'] = 'No date';
$string['noduedate'] = 'No due date';
$string['nooverridedata'] = 'You must override at least one of the activity dates.';
$string['nostartdate'] = 'No restriction';
$string['override'] = 'Override';
$string['overridecannotchange'] = 'The user or group can not be changed';
$string['overridecannotsetbothgroupanduser'] = 'Both a user and a group can not be set at the same time';
$string['overridedeletegroupsure'] = 'Are you sure you want to delete the override for group {$a}?';
$string['overridedeleteusersure'] = 'Are you sure you want to delete the override for user {$a}?';
$string['overridegroup'] = 'Override group';
$string['overrideinvalidexistingid'] = 'Existing override does not exist';
$string['overrideinvalidgroup'] = 'The group does not exist';
$string['overrideinvaliduser'] = 'The user does not exist';
$string['overridemissingdelete'] = 'Override ids {$a} could not be deleted because they do not exist or are not part of the given activity';
$string['overridemultiplerecordsexist'] = 'Multiple overrides can not be made for the same user or group';
$string['overridemustsetuserorgroup'] = 'A user or a group must be set';
$string['overridenotfound'] = 'The user or group has no override in this activity.';
$string['overrides'] = 'Overrides';
$string['overridesforactivity'] = 'Overrides for {$a}';
$string['overridesnoneforgroups'] = 'No group overrides have been created for this activity.';
$string['overridesnoneforusers'] = 'No user overrides have been created for this activity.';
$string['overrideuser'] = 'Override user';
$string['pluginname'] = 'Activity overrides';
$string['privacy:metadata:core_calendar'] = 'Users with an override get their own calendar events with their dates.';
$string['privacy:metadata:core_role'] = 'Users with an override get a role assigned in the activity, managed by this plugin, while they can act outside the activity dates.';
$string['privacy:metadata:local_modoverrides'] = 'The activity dates overridden for a user.';
$string['privacy:metadata:local_modoverrides:userid'] = 'The id of the user the override applies to.';
$string['privacy:metadata:local_modoverrides_date'] = 'The dates set by an override.';
$string['privacy:metadata:local_modoverrides_date:name'] = 'The date that is overridden, such as the cut-off date.';
$string['privacy:metadata:local_modoverrides_date:value'] = 'The date of the user.';
$string['reverttodefaults'] = 'Revert to activity defaults';
$string['save'] = 'Save';
$string['saveoverrideandstay'] = 'Save and enter another override';
$string['taskcheckevents'] = 'Check the calendar events of activity overrides';
$string['tasksyncoverrides'] = 'Apply activity overrides';
$string['useroverrides'] = 'User overrides';
$string['usersnone'] = 'No users can take part in this activity.';
$string['workshopphaseswitchwarning'] = 'This workshop switches to the assessment phase automatically after the submissions deadline. From then on nobody can submit, so a later submissions deadline in an override has no effect. The workshop only lets a user submit in the submission phase and assess in the assessment phase.';
$string['workshopphasewarning'] = 'The workshop only lets a user submit in the submission phase and assess in the assessment phase. These dates extend the user inside the current phase: once the workshop switches phase, they no longer apply. While extended, the user plan of the workshop tells them that the deadlines are ignored for them.';
$string['wscmidoridnumber'] = 'Give either the course module id or the activity ID number, but not both.';
$string['wsinvalididnumber'] = 'There is not exactly one activity with the ID number {$a} in the course.';
$string['wsinvalidsetting'] = '{$a} can not be overridden in this activity.';
$string['wsinvalidvalue'] = 'The value of {$a} is not valid.';
$string['wsmodulenotsupported'] = 'Overrides can not be managed in {$a} activities.';
$string['wsoverrideerror'] = 'Error in overrides[{$a->index}] ({$a->errorcode}): {$a->error}';
$string['wssettingrepeated'] = '{$a} is given more than once.';
$string['wstoomanyoverrides'] = 'A call can not have more than {$a} overrides. Send them in several calls.';
