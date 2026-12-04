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

declare(strict_types=1);

namespace local_modoverrides\local;

#[\PHPUnit\Framework\Attributes\CoversClass(\local_modoverrides\local\hook_callbacks::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(\local_modoverrides\observer::class)]
/**
 * Tests for the group hooks and the course module observers.
 *
 * @package    local_modoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers \local_modoverrides\local\hook_callbacks
 * @covers \local_modoverrides\observer
 */
final class hook_callbacks_test extends \advanced_testcase {
    /** @var int Fixed current time. */
    private const NOW = 1800000000;

    /** @var \stdClass The course. */
    private \stdClass $course;

    /** @var \stdClass The forum. */
    private \stdClass $forum;

    /** @var \stdClass The group with an override. */
    private \stdClass $group;

    /** @var \context_module The forum context. */
    private \context_module $context;

    #[\Override]
    protected function setUp(): void {
        global $CFG;
        parent::setUp();
        require_once($CFG->dirroot . '/group/lib.php');
        require_once($CFG->dirroot . '/course/lib.php');
        require_once($CFG->dirroot . '/course/modlib.php');
        $this->resetAfterTest();
        $this->mock_clock_with_frozen(self::NOW);
        $this->setAdminUser();

        $this->course = $this->getDataGenerator()->create_course();
        $this->forum = $this->getDataGenerator()->create_module('forum', [
            'course' => $this->course->id,
            'cutoffdate' => self::NOW - DAYSECS,
        ]);
        $this->context = \context_module::instance($this->forum->cmid);
        $this->group = $this->getDataGenerator()->create_group(['courseid' => $this->course->id]);

        $manager = new override_manager(get_fast_modinfo($this->course)->get_cm($this->forum->cmid));
        $manager->save_override(['groupid' => $this->group->id, 'cutoffdate' => self::NOW + DAYSECS]);
    }

    /**
     * Returns whether the user has the extended role in the forum.
     *
     * @param int $userid The user id.
     * @return bool
     */
    private function is_extended(int $userid): bool {
        return user_has_role_assignment($userid, roles::get_extended_roleid(), $this->context->id);
    }

    /**
     * Tests joining and leaving the group applies and removes the override.
     */
    public function test_group_membership_changes(): void {
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');

        groups_add_member($this->group->id, $student->id);
        $this->assertTrue($this->is_extended((int) $student->id));

        groups_remove_member($this->group->id, $student->id);
        $this->assertFalse($this->is_extended((int) $student->id));
    }

    /**
     * Tests deleting the group deletes its overrides and removes the roles of its members.
     */
    public function test_group_deleted(): void {
        global $DB;
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        groups_add_member($this->group->id, $student->id);

        groups_delete_group($this->group->id);

        $this->assertFalse($DB->record_exists(override_manager::TABLE, ['groupid' => $this->group->id]));
        $this->assertFalse($this->is_extended((int) $student->id));
    }

    /**
     * Tests updating the forum cut-off date applies the overrides again.
     */
    public function test_forum_updated(): void {
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        groups_add_member($this->group->id, $student->id);

        $cm = get_coursemodule_from_id('forum', $this->forum->cmid);
        [$cm, , , $data] = get_moduleinfo_data($cm, $this->course);
        $data->cutoffdate = self::NOW + WEEKSECS;
        update_moduleinfo($cm, $data, $this->course);

        $this->assertFalse($this->is_extended((int) $student->id));
    }

    /**
     * Tests deleting the forum deletes its overrides.
     */
    public function test_forum_deleted(): void {
        global $DB;

        if (method_exists(\core_courseformat\local\cmactions::class, 'delete')) {
            // Moodle 5.2 deprecates course_delete_module().
            \core_courseformat\formatactions::cm($this->course->id)->delete((int) $this->forum->cmid);
        } else {
            course_delete_module($this->forum->cmid);
        }

        $this->assertFalse($DB->record_exists(override_manager::TABLE, ['cmid' => $this->forum->cmid]));
    }

    /**
     * Tests unenrolling removes the role and keeps the override, and enrolling back applies it again.
     */
    public function test_unenrol_and_enrol_back(): void {
        global $DB;
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $manager = new override_manager(get_fast_modinfo($this->course)->get_cm($this->forum->cmid));
        $manager->save_override(['userid' => $student->id, 'cutoffdate' => self::NOW + DAYSECS]);
        $this->assertTrue($this->is_extended((int) $student->id));

        $manual = enrol_get_plugin('manual');
        $instance = $DB->get_record('enrol', ['courseid' => $this->course->id, 'enrol' => 'manual'], '*', MUST_EXIST);
        $manual->unenrol_user($instance, $student->id);
        $this->assertFalse($this->is_extended((int) $student->id));
        $this->assertTrue($DB->record_exists(override_manager::TABLE, ['userid' => $student->id]));

        $manual->enrol_user($instance, $student->id, $DB->get_field('role', 'id', ['shortname' => 'student']));
        $this->assertTrue($this->is_extended((int) $student->id));
    }

    /**
     * Tests deleting a user deletes their overrides.
     */
    public function test_user_deleted(): void {
        global $DB;
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $manager = new override_manager(get_fast_modinfo($this->course)->get_cm($this->forum->cmid));
        $manager->save_override(['userid' => $student->id, 'cutoffdate' => self::NOW + DAYSECS]);

        delete_user($student);

        $this->assertFalse($DB->record_exists(override_manager::TABLE, ['userid' => $student->id]));
        $this->assertFalse($DB->record_exists('role_assignments', ['userid' => $student->id]));
    }

    /**
     * Tests deleting the course deletes its overrides, as core does not trigger course_module_deleted then.
     */
    public function test_course_deleted(): void {
        global $DB;
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $manager = new override_manager(get_fast_modinfo($this->course)->get_cm($this->forum->cmid));
        $manager->save_override(['userid' => $student->id, 'cutoffdate' => self::NOW + DAYSECS]);

        delete_course($this->course, false);

        $this->assertFalse($DB->record_exists(override_manager::TABLE, ['cmid' => $this->forum->cmid]));
    }

    /**
     * Opens the forum view page as a user, running the hook the page runs before its header.
     *
     * @param \stdClass $user The user.
     */
    private function open_forum_as(\stdClass $user): void {
        global $PAGE;
        $this->setUser($user);
        $PAGE = new \moodle_page();
        $PAGE->set_url(new \moodle_url('/mod/forum/view.php', ['id' => $this->forum->cmid]));
        $PAGE->set_cm(get_coursemodule_from_id('forum', $this->forum->cmid));
        $PAGE->set_pagetype('mod-forum-view');
        hook_callbacks::before_http_headers(new \core\hook\output\before_http_headers($PAGE->get_renderer('core')));
    }

    /**
     * Tests an extension ends when the student opens the forum, without cron, and applies in the same request.
     */
    public function test_extension_ends_on_forum_visit_without_cron(): void {
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $manager = new override_manager(get_fast_modinfo($this->course)->get_cm($this->forum->cmid));
        $manager->save_override(['userid' => $student->id, 'cutoffdate' => self::NOW + HOURSECS]);
        $this->assertTrue($this->is_extended((int) $student->id));

        $this->mock_clock_with_frozen(self::NOW + HOURSECS + 1);
        $this->open_forum_as($student);

        $this->assertFalse($this->is_extended((int) $student->id));
        $this->assertFalse(has_capability('mod/forum:canoverridecutoff', $this->context));
    }

    /**
     * Tests an extension starts when the student opens the forum, without cron, and applies in the same request.
     */
    public function test_extension_starts_on_forum_visit_without_cron(): void {
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $manager = new override_manager(get_fast_modinfo($this->course)->get_cm($this->forum->cmid));
        $manager->save_override(['userid' => $student->id, 'allowpostingfrom' => self::NOW + HOURSECS, 'cutoffdate' => 0]);
        $this->assertFalse($this->is_extended((int) $student->id));

        $this->mock_clock_with_frozen(self::NOW + HOURSECS);
        $this->open_forum_as($student);

        $this->assertTrue($this->is_extended((int) $student->id));
        $this->assertTrue(has_capability('mod/forum:canoverridecutoff', $this->context));
    }

    /**
     * Tests an extension starts in require_login(), as the forum web services and a submitted post run it before checking
     * the permissions.
     */
    public function test_extension_starts_on_require_login_without_cron(): void {
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $manager = new override_manager(get_fast_modinfo($this->course)->get_cm($this->forum->cmid));
        $manager->save_override(['userid' => $student->id, 'allowpostingfrom' => self::NOW + HOURSECS, 'cutoffdate' => 0]);

        $this->mock_clock_with_frozen(self::NOW + HOURSECS);
        $this->setUser($student);
        require_login($this->course, false, get_coursemodule_from_id('forum', $this->forum->cmid), false, true);

        $this->assertTrue($this->is_extended((int) $student->id));
        $this->assertTrue(has_capability('mod/forum:canoverridecutoff', $this->context));
    }

    /**
     * Tests an extension ends when post.php is opened directly, where require_login() is first called without the forum.
     */
    public function test_extension_ends_on_post_page_without_cron(): void {
        global $SCRIPT;
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $manager = new override_manager(get_fast_modinfo($this->course)->get_cm($this->forum->cmid));
        $manager->save_override(['userid' => $student->id, 'cutoffdate' => self::NOW + HOURSECS]);

        $this->mock_clock_with_frozen(self::NOW + HOURSECS + 1);
        $this->setUser($student);
        $SCRIPT = '/mod/forum/post.php';
        $_GET['forum'] = $this->forum->id;
        hook_callbacks::after_require_login(null);
        unset($_GET['forum']);

        $this->assertFalse($this->is_extended((int) $student->id));
        $this->assertFalse(has_capability('mod/forum:canoverridecutoff', $this->context));
    }

    /**
     * Tests a failing check is reported and never stops the user from opening the forum.
     */
    public function test_failing_check_does_not_block_the_forum(): void {
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $manager = new override_manager(get_fast_modinfo($this->course)->get_cm($this->forum->cmid));
        $manager->save_override(['userid' => $student->id, 'allowpostingfrom' => self::NOW + HOURSECS, 'cutoffdate' => 0]);
        unset_config('extendedroleid', roles::COMPONENT);

        $this->mock_clock_with_frozen(self::NOW + HOURSECS);
        $this->setUser($student);
        require_login($this->course, false, get_coursemodule_from_id('forum', $this->forum->cmid), false, true);

        $this->assertDebuggingCalled();
        $this->assertFalse(has_capability('mod/forum:canoverridecutoff', $this->context));
    }

    /**
     * Tests a failing sync is reported and never stops the group change.
     */
    public function test_failing_sync_does_not_block_group_changes(): void {
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        unset_config('extendedroleid', roles::COMPONENT);

        $this->assertTrue(groups_add_member($this->group->id, $student->id));
        $this->assertDebuggingCalled();
        $this->assertTrue(groups_is_member($this->group->id, $student->id));
    }

    /**
     * Tests the forum cut-off date notice is hidden for a student with an extension, with no notice of the plugin, and
     * shown to other students.
     */
    public function test_extension_hides_cutoff_notice(): void {
        global $PAGE;
        $member = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $other = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        groups_add_member($this->group->id, $member->id);

        $PAGE->set_url(new \moodle_url('/mod/forum/view.php', ['id' => $this->forum->cmid]));
        $PAGE->set_cm(get_coursemodule_from_id('forum', $this->forum->cmid));
        $PAGE->set_pagetype('mod-forum-view');
        $hook = new \core\hook\output\before_http_headers($PAGE->get_renderer('core'));

        $this->setUser($other);
        hook_callbacks::before_http_headers($hook);
        $this->assertEmpty(\core\notification::fetch());
        $this->assertStringNotContainsString(adapter\forum::HIDE_NOTICE_CLASS, $PAGE->bodyclasses);

        $this->setUser($member);
        hook_callbacks::before_http_headers($hook);
        $this->assertEmpty(\core\notification::fetch());
        $this->assertStringContainsString(adapter\forum::HIDE_NOTICE_CLASS, $PAGE->bodyclasses);

        // The script that hides the notice gets its text, so it hides that notice only.
        $endcode = $PAGE->requires->get_end_code();
        $this->assertStringContainsString('local_modoverrides/hide_notice', $endcode);
        $this->assertStringContainsString(json_encode(get_string('cutoffdatereached', 'mod_forum')), $endcode);
    }

    /**
     * Tests a student whose own dates start later does not see that they can no longer post, but when they can, and
     * sees the forum notice once their own cut-off date has passed.
     */
    public function test_cutoff_notice_before_own_start(): void {
        global $PAGE;
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $manager = new override_manager(get_fast_modinfo($this->course)->get_cm($this->forum->cmid));
        $manager->save_override([
            'userid' => $student->id,
            'allowpostingfrom' => self::NOW + HOURSECS,
            'cutoffdate' => self::NOW + DAYSECS,
        ]);
        \core\notification::fetch();

        $this->open_page_as($student, (int) $this->forum->cmid, 'mod-forum-view');
        $notices = array_map(fn($notice): string => $notice->get_message(), \core\notification::fetch());
        $expected = get_string('postingopens', 'local_modoverrides', userdate(self::NOW + HOURSECS));
        $this->assertSame([$expected], $notices);
        $this->assertStringContainsString(adapter\forum::HIDE_NOTICE_CLASS, $PAGE->bodyclasses);
        $cutoffnotice = json_encode(get_string('cutoffdatereached', 'mod_forum'));
        $this->assertStringContainsString($cutoffnotice, $PAGE->requires->get_end_code());

        // Once their own cut-off date has passed, the forum notice is right.
        $this->mock_clock_with_frozen(self::NOW + 2 * DAYSECS);
        $this->open_page_as($student, (int) $this->forum->cmid, 'mod-forum-view');
        $this->assertEmpty(\core\notification::fetch());
        $this->assertStringNotContainsString(adapter\forum::HIDE_NOTICE_CLASS, $PAGE->bodyclasses);
    }

    /**
     * Opens the course page as a user, running the hook the page runs before its header.
     *
     * @param \stdClass $user The user.
     */
    private function open_course_as(\stdClass $user): void {
        global $PAGE;
        $this->setUser($user);
        get_fast_modinfo(0, 0, true);
        $PAGE = new \moodle_page();
        $PAGE->set_url(new \moodle_url('/course/view.php', ['id' => $this->course->id]));
        $PAGE->set_course($this->course);
        $PAGE->set_pagetype('course-view-topics');
        hook_callbacks::before_http_headers(new \core\hook\output\before_http_headers($PAGE->get_renderer('core')));
    }

    /**
     * Tests the course page only shows the dates and does not change roles, which the student gets in the forum.
     */
    public function test_course_page_does_not_change_roles(): void {
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $manager = new override_manager(get_fast_modinfo($this->course)->get_cm($this->forum->cmid));
        $manager->save_override(['userid' => $student->id, 'cutoffdate' => self::NOW + HOURSECS]);
        $this->assertTrue($this->is_extended((int) $student->id));

        $this->mock_clock_with_frozen(self::NOW + HOURSECS + 1);
        $this->open_course_as($student);
        $this->assertTrue($this->is_extended((int) $student->id));

        $this->open_forum_as($student);
        $this->assertFalse($this->is_extended((int) $student->id));
    }

    /**
     * Tests the course page runs the same queries however many activities of the course have overrides.
     */
    public function test_course_page_queries_do_not_grow(): void {
        global $DB;
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        groups_add_member($this->group->id, $student->id);

        $countreads = function () use ($DB, $student): int {
            $this->setUser($student);
            get_fast_modinfo($this->course);
            \context_helper::preload_course((int) $this->course->id);
            $reads = $DB->perf_get_reads();
            $this->open_course_as($student);
            return $DB->perf_get_reads() - $reads;
        };
        // The course page itself builds the course cache: it is built here before counting.
        $this->open_course_as($student);
        $reads = $countreads();

        $this->setAdminUser();
        for ($i = 0; $i < 5; $i++) {
            $forum = $this->getDataGenerator()->create_module('forum', ['course' => $this->course->id, 'duedate' => self::NOW]);
            $manager = new override_manager(get_fast_modinfo($this->course)->get_cm($forum->cmid));
            $manager->save_override(['userid' => $student->id, 'duedate' => self::NOW + DAYSECS]);
        }
        $this->open_course_as($student);

        $this->assertSame($reads, $countreads());
    }

    /**
     * Opens a page of a forum as a user, running the hook the page runs before its header.
     *
     * @param \stdClass $user The user.
     * @param int $cmid The forum course module id.
     * @param string $pagetype The page type, mod-forum-view or mod-forum-discuss.
     */
    private function open_page_as(\stdClass $user, int $cmid, string $pagetype): void {
        global $PAGE;
        $this->setUser($user);
        $PAGE = new \moodle_page();
        $PAGE->set_url(new \moodle_url('/mod/forum/view.php', ['id' => $cmid]));
        $PAGE->set_cm(get_coursemodule_from_id('forum', $cmid));
        $PAGE->set_pagetype($pagetype);
        hook_callbacks::before_http_headers(new \core\hook\output\before_http_headers($PAGE->get_renderer('core')));
    }

    /**
     * Tests a student with their own due date sees it in a discussion instead of the forum one, and other students see
     * the forum as it is.
     */
    public function test_own_due_date_in_discussion(): void {
        global $PAGE;
        $forum = $this->getDataGenerator()->create_module('forum', [
            'course' => $this->course->id,
            'duedate' => self::NOW + DAYSECS,
            'cutoffdate' => self::NOW + 3 * DAYSECS,
        ]);
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $other = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $manager = new override_manager(get_fast_modinfo($this->course)->get_cm($forum->cmid));
        $manager->save_override(['userid' => $student->id, 'duedate' => self::NOW + 2 * DAYSECS]);

        $this->open_page_as($other, (int) $forum->cmid, 'mod-forum-discuss');
        $this->assertEmpty(\core\notification::fetch());
        $this->assertStringNotContainsString(adapter\forum::HIDE_NOTICE_CLASS, $PAGE->bodyclasses);

        $this->open_page_as($student, (int) $forum->cmid, 'mod-forum-discuss');
        $notifications = \core\notification::fetch();
        $this->assertCount(1, $notifications);
        $this->assertSame(
            get_string('thisforumhasduedate', 'mod_forum', userdate(self::NOW + 2 * DAYSECS)),
            $notifications[0]->get_message()
        );
        $this->assertStringContainsString(adapter\forum::HIDE_NOTICE_CLASS, $PAGE->bodyclasses);
    }

    /**
     * Tests the activity header of the forum shows the posting start and the due date of the student.
     */
    public function test_own_dates_in_activity_header(): void {
        global $OUTPUT, $PAGE;
        $forum = $this->getDataGenerator()->create_module('forum', [
            'course' => $this->course->id,
            'intro' => 'Forum description',
            'duedate' => self::NOW + DAYSECS,
        ]);
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $manager = new override_manager(get_fast_modinfo($this->course)->get_cm($forum->cmid));
        $manager->save_override([
            'userid' => $student->id,
            'allowpostingfrom' => self::NOW + HOURSECS,
            'duedate' => self::NOW + 2 * DAYSECS,
        ]);

        $this->open_page_as($student, (int) $forum->cmid, 'mod-forum-view');

        $header = $PAGE->activityheader->export_for_template($OUTPUT);
        if (method_exists($PAGE, 'add_header_extras')) {
            // Moodle 5.2 and later show the activity dates in the page header, not in the activity information.
            $this->assertFalse($header['activitydates']['hasdates']);
            $dates = implode('', $PAGE->get_header_extras());
        } else {
            $this->assertNull($header['completion']);
            $dates = $header['description'];
        }
        $format = get_string('strftimedaydatetime', 'core_langconfig');
        $this->assertStringContainsString(get_string('activitydate:opens', 'local_modoverrides'), $dates);
        $this->assertStringContainsString(userdate(self::NOW + HOURSECS, $format), $dates);
        $this->assertStringContainsString(userdate(self::NOW + 2 * DAYSECS, $format), $dates);
        $this->assertStringNotContainsString(userdate(self::NOW + DAYSECS, $format), $dates);
        $this->assertStringContainsString('Forum description', $header['description']);
        $this->assertStringNotContainsString(adapter\forum::HIDE_NOTICE_CLASS, $PAGE->bodyclasses);
    }

    /**
     * Tests the course page shows the due date of the student in the forum, and the forum one to other students.
     */
    public function test_own_due_date_in_course_page(): void {
        global $PAGE;
        $forum = $this->getDataGenerator()->create_module('forum', [
            'course' => $this->course->id,
            'duedate' => self::NOW + DAYSECS,
        ]);
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $other = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $manager = new override_manager(get_fast_modinfo($this->course)->get_cm($forum->cmid));
        $manager->save_override(['userid' => $student->id, 'duedate' => self::NOW + 2 * DAYSECS]);

        foreach ([[$student, self::NOW + 2 * DAYSECS], [$other, self::NOW + DAYSECS]] as [$user, $expected]) {
            $this->setUser($user);
            get_fast_modinfo(0, 0, true);
            $PAGE = new \moodle_page();
            $PAGE->set_url(new \moodle_url('/course/view.php', ['id' => $this->course->id]));
            $PAGE->set_course($this->course);
            $PAGE->set_pagetype('course-view-topics');
            hook_callbacks::before_http_headers(new \core\hook\output\before_http_headers($PAGE->get_renderer('core')));

            $cm = get_fast_modinfo($this->course)->get_cm($forum->cmid);
            $dates = \core\activity_dates::get_dates_for_module($cm, (int) $user->id);
            $this->assertSame($expected, $dates[0]['timestamp']);
        }
    }

    /**
     * Tests the course page shows the posting start and the due date of the student, like the assignment does.
     */
    public function test_own_start_and_due_date_in_course_page(): void {
        global $DB, $PAGE;
        $DB->set_field('course', 'showactivitydates', 1, ['id' => $this->course->id]);
        $this->course->showactivitydates = 1;
        $forum = $this->getDataGenerator()->create_module('forum', [
            'course' => $this->course->id,
            'duedate' => self::NOW + DAYSECS,
        ]);
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $manager = new override_manager(get_fast_modinfo($this->course)->get_cm($forum->cmid));
        $manager->save_override([
            'userid' => $student->id,
            'allowpostingfrom' => self::NOW - HOURSECS,
            'duedate' => self::NOW + 2 * DAYSECS,
        ]);

        $this->setUser($student);
        get_fast_modinfo(0, 0, true);
        $PAGE = new \moodle_page();
        $PAGE->set_url(new \moodle_url('/course/view.php', ['id' => $this->course->id]));
        $PAGE->set_course($this->course);
        $PAGE->set_pagetype('course-view-topics');
        hook_callbacks::before_http_headers(new \core\hook\output\before_http_headers($PAGE->get_renderer('core')));

        $cm = get_fast_modinfo($this->course)->get_cm($forum->cmid);
        $format = get_string('strftimedaydatetime', 'core_langconfig');
        $this->assertEmpty(\core\activity_dates::get_dates_for_module($cm, (int) $student->id));
        $this->assertStringContainsString(adapter\forum::DATES_CLASS, $cm->afterlink);
        $this->assertStringContainsString(get_string('activitydate:opened', 'local_modoverrides'), $cm->afterlink);
        $this->assertStringContainsString(userdate(self::NOW - HOURSECS, $format), $cm->afterlink);
        $this->assertStringContainsString(userdate(self::NOW + 2 * DAYSECS, $format), $cm->afterlink);
    }
}
