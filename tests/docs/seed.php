<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Example data of the documentation captures: six accounts, a role, a course with a forum and a workshop, their
 * overrides and an external service, all with invented names. It can run again: the course is made once, with dates
 * around the day it is made. The option --remove deletes the example data.
 *
 * @package    local_modoverrides
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define('CLI_SCRIPT', true);

require(__DIR__ . '/../../../../config.php');
require_once($CFG->libdir . '/clilib.php');
require_once($CFG->libdir . '/testing/generator/lib.php');
require_once($CFG->dirroot . '/course/lib.php');
require_once($CFG->dirroot . '/group/lib.php');
require_once($CFG->dirroot . '/user/lib.php');
require_once($CFG->dirroot . '/webservice/lib.php');

[$options] = cli_get_params(['remove' => false]);

\core\session\manager::set_user(get_admin());

$shortname = 'MO-POET';
$serviceshortname = 'mo_overridesync';
$system = context_system::instance();
$people = [
    'moadmin' => ['Elvira', 'Nogales'],
    'moteacher' => ['Nuria', 'Valbuena'],
    'mostudent' => ['Marcos', 'Ferrer'],
    'mostudent2' => ['Irene', 'Salas'],
    'mostudent3' => ['Pablo', 'Quintana'],
    'mostudent4' => ['Sara', 'Montalbán'],
];
$webservices = new webservice();

if ($options['remove']) {
    if ($course = $DB->get_record('course', ['shortname' => $shortname])) {
        delete_course($course, false);
        $bin = new \tool_recyclebin\category_bin($course->category);
        foreach ($bin->get_items() as $item) {
            if ($item->shortname === $shortname) {
                $bin->delete_item($item);
            }
        }
    }
    foreach (array_keys($people) as $username) {
        if ($user = $DB->get_record('user', ['username' => $username, 'deleted' => 0])) {
            delete_user($user);
        }
    }
    if ($roleid = $DB->get_field('role', 'id', ['shortname' => 'mositeadmin'])) {
        delete_role($roleid);
    }
    if ($serviceid = $DB->get_field('external_services', 'id', ['shortname' => $serviceshortname])) {
        $webservices->delete_service($serviceid);
    }
    cli_writeln('Example data removed.');
    exit(0);
}

$password = getenv('DOCS_PASSWORD');
if (!$password) {
    cli_error('Set DOCS_PASSWORD with the password of the example accounts.');
}

$generator = new testing_data_generator();
$ids = [];
foreach ($people as $username => [$firstname, $lastname]) {
    $user = $DB->get_record('user', ['username' => $username, 'deleted' => 0]);
    if (!$user) {
        $user = $generator->create_user([
            'username' => $username,
            'firstname' => $firstname,
            'lastname' => $lastname,
            'email' => $username . '@example.com',
            'password' => $password,
        ]);
    }
    update_internal_user_password($user, $password);
    $ids[$username] = (int) $user->id;
}

$siteadmin = (int) $DB->get_field('role', 'id', ['shortname' => 'mositeadmin']);
if (!$siteadmin) {
    $siteadmin = create_role('Documentation site administrator (Activity overrides)', 'mositeadmin', '');
    set_role_contextlevels($siteadmin, [CONTEXT_SYSTEM]);
}
assign_capability('moodle/site:config', CAP_ALLOW, $siteadmin, $system->id, true);
role_assign($siteadmin, $ids['moadmin'], $system->id);
role_assign((int) $DB->get_field('role', 'id', ['shortname' => 'manager'], MUST_EXIST), $ids['moadmin'], $system->id);

if (!$DB->record_exists('external_services', ['shortname' => $serviceshortname])) {
    $serviceid = $webservices->add_external_service((object) [
        'name' => 'Override sync',
        'shortname' => $serviceshortname,
        'enabled' => 1,
        'restrictedusers' => 1,
        'downloadfiles' => 0,
        'uploadfiles' => 0,
    ]);
    foreach (['get', 'create', 'update', 'delete'] as $action) {
        $webservices->add_external_function_to_service("local_modoverrides_{$action}_overrides", $serviceid);
    }
}

if ($DB->record_exists('course', ['shortname' => $shortname])) {
    cli_writeln('Example data ready.');
    exit(0);
}

/**
 * A moment at a fixed time of a day counted from today.
 *
 * @param int $days Days from today, negative for the past.
 * @param int $hour Hour of the day.
 * @param int $minute Minute of the hour.
 * @return int Unix time.
 */
function local_modoverrides_docs_time(int $days, int $hour, int $minute = 0): int {
    return usergetmidnight(time() + $days * DAYSECS) + $hour * HOURSECS + $minute * MINSECS;
}

$course = $generator->create_course([
    'shortname' => $shortname,
    'fullname' => 'Modern Poetry',
    'numsections' => 1,
    'showactivitydates' => 1,
]);
$generator->enrol_user($ids['moteacher'], $course->id, 'editingteacher');
foreach (['mostudent', 'mostudent2', 'mostudent3', 'mostudent4'] as $username) {
    $generator->enrol_user($ids[$username], $course->id, 'student');
}

$forum = $generator->create_module('forum', [
    'course' => $course->id,
    'section' => 1,
    'name' => 'Reading journal',
    'intro' => 'Share your notes on the poem of the week.',
    'idnumber' => 'mo-journal',
    'duedate' => local_modoverrides_docs_time(-4, 18),
    'cutoffdate' => local_modoverrides_docs_time(-3, 23, 59),
]);
$generator->get_plugin_generator('mod_forum')->create_discussion([
    'course' => $course->id,
    'forum' => $forum->id,
    'userid' => $ids['moteacher'],
    'name' => 'Week 1: a first reading',
    'message' => 'Write what caught your attention on a first reading.',
]);

$workshop = $generator->create_module('workshop', [
    'course' => $course->id,
    'section' => 1,
    'name' => 'Poetry portfolio',
    'intro' => 'Submit three poems with a short commentary.',
    'idnumber' => 'mo-portfolio',
    'submissionstart' => local_modoverrides_docs_time(-10, 9),
    'submissionend' => local_modoverrides_docs_time(-1, 23, 59),
    'assessmentstart' => local_modoverrides_docs_time(7, 9),
    'assessmentend' => local_modoverrides_docs_time(14, 23, 59),
]);
$DB->set_field('workshop', 'phase', 20, ['id' => $workshop->id]);
rebuild_course_cache($course->id, true);

$groups = [];
foreach (['Morning group' => ['mostudent', 'mostudent4'], 'Evening group' => ['mostudent2']] as $name => $members) {
    $groups[$name] = groups_create_group((object) ['courseid' => $course->id, 'name' => $name]);
    foreach ($members as $username) {
        groups_add_member($groups[$name], $ids[$username]);
    }
}

$modinfo = get_fast_modinfo($course);
$forums = new \local_modoverrides\local\override_manager($modinfo->get_cm($forum->cmid));
$forums->save_override([
    'userid' => $ids['mostudent'],
    'duedate' => local_modoverrides_docs_time(3, 18),
    'cutoffdate' => local_modoverrides_docs_time(5, 23, 59),
]);
$forums->save_override([
    'userid' => $ids['mostudent2'],
    'allowpostingfrom' => local_modoverrides_docs_time(2, 9),
    'duedate' => local_modoverrides_docs_time(6, 18),
    'cutoffdate' => local_modoverrides_docs_time(8, 23, 59),
]);
$forums->save_override([
    'userid' => $ids['mostudent4'],
    'cutoffdate' => local_modoverrides_docs_time(-4, 23, 59),
]);
$forums->save_override([
    'groupid' => $groups['Morning group'],
    'cutoffdate' => local_modoverrides_docs_time(4, 23, 59),
]);
$forums->save_override([
    'groupid' => $groups['Evening group'],
    'cutoffdate' => local_modoverrides_docs_time(10, 23, 59),
]);
(new \local_modoverrides\local\override_manager($modinfo->get_cm($workshop->cmid)))->save_override([
    'userid' => $ids['mostudent'],
    'submissionend' => local_modoverrides_docs_time(4, 23, 59),
]);

cli_writeln('Example data ready.');
