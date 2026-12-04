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

namespace local_modoverrides\local;

/**
 * Tests the overrides applied to a real workshop.
 *
 * @package    local_modoverrides
 * @category   test
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers \local_modoverrides\local\adapter\workshop
 * @covers \local_modoverrides\local\access_sync
 * @covers \local_modoverrides\local\calendar
 * @covers \local_modoverrides\observer
 */
#[\PHPUnit\Framework\Attributes\CoversClass(\local_modoverrides\local\adapter\workshop::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(\local_modoverrides\local\access_sync::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(\local_modoverrides\local\calendar::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(\local_modoverrides\observer::class)]
final class workshop_overrides_test extends \advanced_testcase {
    /** @var int Current time, frozen in the clock. The workshop compares its dates with time(). */
    private int $now;

    /** @var \stdClass The course. */
    private \stdClass $course;

    /** @var \stdClass The workshop record from the generator, with cmid. */
    private \stdClass $workshop;

    /** @var \stdClass The student with an override. */
    private \stdClass $student;

    /** @var \stdClass Another student. */
    private \stdClass $other;

    #[\Override]
    protected function setUp(): void {
        global $CFG;
        parent::setUp();
        require_once($CFG->dirroot . '/mod/workshop/locallib.php');
        require_once($CFG->dirroot . '/course/modlib.php');
        $this->resetAfterTest();
        $this->now = time();
        $this->mock_clock_with_frozen($this->now);
        $this->setAdminUser();

        $this->course = $this->getDataGenerator()->create_course();
        $this->workshop = $this->getDataGenerator()->create_module('workshop', [
            'course' => $this->course->id,
            'submissionstart' => $this->now - 3 * DAYSECS,
            'submissionend' => $this->now - DAYSECS,
            'assessmentstart' => $this->now + 2 * DAYSECS,
            'assessmentend' => $this->now + 3 * DAYSECS,
        ]);
        $this->student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $this->other = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $this->get_workshop()->switch_phase(\workshop::PHASE_SUBMISSION);
    }

    /**
     * Returns the workshop object as the module uses it.
     *
     * @return \workshop
     */
    private function get_workshop(): \workshop {
        global $DB;
        $cm = get_fast_modinfo($this->course)->get_cm($this->workshop->cmid);
        return new \workshop($DB->get_record('workshop', ['id' => $cm->instance]), $cm, $this->course);
    }

    /**
     * Returns the override manager of the workshop.
     *
     * @return override_manager
     */
    private function get_manager(): override_manager {
        return new override_manager(get_fast_modinfo($this->course)->get_cm($this->workshop->cmid));
    }

    /**
     * Tests a student with a later submissions deadline can submit after the workshop one, and others can not.
     */
    public function test_submit_after_the_workshop_deadline(): void {
        $this->get_manager()->save_override(['userid' => $this->student->id, 'submissionend' => $this->now + DAYSECS]);

        $workshop = $this->get_workshop();
        $this->assertTrue($workshop->creating_submission_allowed($this->student->id));
        $this->assertTrue($workshop->modifying_submission_allowed($this->student->id));
        $this->assertFalse($workshop->creating_submission_allowed($this->other->id));
    }

    /**
     * Tests the extension only applies in the submission phase, and comes back if the teacher switches back to it.
     */
    public function test_extension_follows_the_phase(): void {
        $this->get_manager()->save_override(['userid' => $this->student->id, 'submissionend' => $this->now + DAYSECS]);
        $context = \context_module::instance($this->workshop->cmid);
        $roleid = roles::get_extended_roleid();

        $this->get_workshop()->switch_phase(\workshop::PHASE_ASSESSMENT);
        $this->assertFalse(user_has_role_assignment($this->student->id, $roleid, $context->id));

        $this->get_workshop()->switch_phase(\workshop::PHASE_SUBMISSION);
        $this->assertTrue(user_has_role_assignment($this->student->id, $roleid, $context->id));
    }

    /**
     * Tests a student with a later assessment deadline can assess after the workshop one, in the assessment phase.
     */
    public function test_assess_after_the_workshop_deadline(): void {
        $this->get_manager()->save_override(['userid' => $this->student->id, 'assessmentend' => $this->now + 5 * DAYSECS]);
        $this->get_workshop()->switch_phase(\workshop::PHASE_ASSESSMENT);
        $this->assertFalse($this->get_workshop()->assessing_allowed($this->student->id));

        $this->mock_clock_with_frozen($this->now + 4 * DAYSECS);
        access_sync::sync_cm((int) $this->workshop->cmid);

        $this->assertTrue($this->get_workshop()->assessing_allowed($this->student->id));
        $this->assertFalse($this->get_workshop()->assessing_allowed($this->other->id));
    }

    /**
     * Tests the calendar shows the student their own deadline, and the workshop keeps its own events when it is updated.
     */
    public function test_calendar_events(): void {
        global $DB;
        $this->get_manager()->save_override(['userid' => $this->student->id, 'submissionend' => $this->now + DAYSECS]);

        // What saving the workshop settings does: the workshop updates its events, reusing every event of the workshop,
        // and then the course module updated event is triggered.
        $DB->set_field('workshop', 'assessmentend', $this->now + 4 * DAYSECS, ['id' => $this->workshop->id]);
        $cm = get_fast_modinfo($this->course)->get_cm($this->workshop->cmid);
        workshop_calendar_update($DB->get_record('workshop', ['id' => $this->workshop->id]), $cm->id);
        \core\event\course_module_updated::create_from_cm($cm)->trigger();

        $params = ['modulename' => 'workshop', 'instance' => $this->workshop->id, 'eventtype' => 'closesubmission'];
        $events = $DB->get_records('event', $params, 'id');
        $this->assertCount(2, $events);
        $userevent = current(array_filter($events, fn($event): bool => $event->priority !== null));
        $this->assertEquals($this->student->id, $userevent->userid);
        $this->assertEquals($this->now + DAYSECS, $userevent->timestart);
        $workshopevent = current(array_filter($events, fn($event): bool => $event->priority === null));
        $this->assertEquals($this->now - DAYSECS, $workshopevent->timestart);
        $this->assertEquals($this->course->id, $workshopevent->courseid);
    }

    /**
     * Tests the override events are repaired when the workshop creates its events again outside its form, such as after
     * a restore (QA-08). The workshop reuses any event of the activity for its own dates, and deletes the rest.
     */
    public function test_calendar_events_refreshed(): void {
        global $DB;
        $group = $this->getDataGenerator()->create_group(['courseid' => $this->course->id]);
        groups_add_member($group->id, $this->other->id);
        $this->get_manager()->save_override(['userid' => $this->student->id, 'submissionend' => $this->now + DAYSECS]);
        $this->get_manager()->save_override(['groupid' => $group->id, 'submissionend' => $this->now + 2 * DAYSECS]);
        $this->assertEmpty(\core\task\manager::get_adhoc_tasks(\local_modoverrides\task\repair_events::class));

        $cm = get_coursemodule_from_id('workshop', $this->workshop->cmid);
        workshop_refresh_events(0, $DB->get_record('workshop', ['id' => $this->workshop->id]), $cm);
        $this->assertTrue(calendar::needs_repair((int) $this->workshop->cmid));

        $this->runAdhocTasks(\local_modoverrides\task\repair_events::class);

        $this->assertFalse(calendar::needs_repair((int) $this->workshop->cmid));
        $params = ['modulename' => 'workshop', 'instance' => $this->workshop->id, 'eventtype' => 'closesubmission'];
        $events = $DB->get_records('event', $params, 'id');
        $this->assertCount(3, $events);
        $workshopevents = array_filter($events, fn($event): bool => $event->priority === null);
        $this->assertCount(1, $workshopevents);
        $this->assertEquals($this->now - DAYSECS, current($workshopevents)->timestart);
        $this->assertEquals($this->course->id, current($workshopevents)->courseid);
        $this->assertEquals(0, current($workshopevents)->groupid);
        $userevent = current(array_filter($events, fn($event): bool => $event->userid == $this->student->id));
        $this->assertEquals($this->now + DAYSECS, $userevent->timestart);
        $groupevent = current(array_filter($events, fn($event): bool => $event->groupid == $group->id));
        $this->assertEquals($this->now + 2 * DAYSECS, $groupevent->timestart);
    }

    /**
     * Returns the start of submissions a user sees in the calendar, with the events of their groups and the priorities of
     * the override events, as the calendar view gets them.
     *
     * @param \stdClass $user The user.
     * @return int[] The dates of the events of the start of submissions of the workshop.
     */
    private function get_calendar_submission_starts(\stdClass $user): array {
        global $CFG;
        require_once($CFG->dirroot . '/calendar/lib.php');

        // The calendar checks the access to all groups as the current user, so it is the user who looks at it.
        $this->setUser($user);
        $groupids = array_keys(groups_get_all_groups($this->course->id, $user->id));
        $events = calendar_get_legacy_events(1, $this->now + 10 * DAYSECS, [$user->id], $groupids ?: false, [$this->course->id]);
        $this->setAdminUser();
        $starts = array_filter(
            $events,
            fn($event): bool => $event->modulename === 'workshop' && $event->eventtype === 'opensubmission' && $event->visible
        );
        return array_values(array_map(fn($event): int => (int) $event->timestart, $starts));
    }

    /**
     * Tests the calendar shows the start the user gets from their groups: a group that does not set the start counts with
     * the workshop one, which is earlier, so a member of both groups sees the workshop start, and a member of the group
     * with the later start sees that one.
     */
    public function test_calendar_group_starts(): void {
        $later = $this->getDataGenerator()->create_group(['courseid' => $this->course->id]);
        $endonly = $this->getDataGenerator()->create_group(['courseid' => $this->course->id]);
        $both = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        groups_add_member($later->id, $both->id);
        groups_add_member($endonly->id, $both->id);
        groups_add_member($later->id, $this->other->id);
        $this->get_manager()->save_override(['groupid' => $later->id, 'submissionstart' => $this->now - 2 * DAYSECS]);
        $this->get_manager()->save_override(['groupid' => $endonly->id, 'submissionend' => $this->now + DAYSECS]);

        $this->assertSame([$this->now - 3 * DAYSECS], $this->get_calendar_submission_starts($both));
        $this->assertSame([$this->now - 2 * DAYSECS], $this->get_calendar_submission_starts($this->other));
        $this->assertSame([$this->now - 3 * DAYSECS], $this->get_calendar_submission_starts($this->student));
        $this->assertFalse(calendar::needs_repair((int) $this->workshop->cmid));
    }

    /**
     * Tests the overrides list warns about the dates that do not restrict the user, as an override only extends.
     */
    public function test_ineffective_dates(): void {
        $manager = $this->get_manager();
        $id = $manager->save_override([
            'userid' => $this->student->id,
            'submissionstart' => $this->now - DAYSECS,
            'submissionend' => $this->now + DAYSECS,
        ]);
        $override = $manager->get_all_overrides()[$id];

        $warnings = $manager->get_ineffective_dates((array) $override);

        $this->assertSame(['submissionstart'], array_keys($warnings));
        $this->assertSame(get_string('ineffectivedate', 'local_modoverrides', [
            'setting' => get_string('submissionstart', 'mod_workshop'),
            'message' => get_string('ineffectivestart', 'local_modoverrides'),
        ]), $warnings['submissionstart']);
    }

    /**
     * Tests the course page and the activity header show the dates of the student, from the custom data.
     */
    public function test_own_dates_in_course_page(): void {
        global $PAGE;
        $this->get_manager()->save_override(['userid' => $this->student->id, 'submissionend' => $this->now + DAYSECS]);

        $this->setUser($this->student);
        get_fast_modinfo(0, 0, true);
        $PAGE = new \moodle_page();
        $PAGE->set_url(new \moodle_url('/course/view.php', ['id' => $this->course->id]));
        $PAGE->set_course($this->course);
        $PAGE->set_pagetype('course-view-topics');
        hook_callbacks::before_http_headers(new \core\hook\output\before_http_headers($PAGE->get_renderer('core')));

        $cm = get_fast_modinfo($this->course)->get_cm($this->workshop->cmid);
        $dates = \core\activity_dates::get_dates_for_module($cm, (int) $this->student->id);
        $submissionend = current(array_filter($dates, fn(array $date): bool => $date['dataid'] === 'submissionend'));
        $this->assertSame($this->now + DAYSECS, $submissionend['timestamp']);
    }

    /**
     * Tests the override form warns about the phases, and about the automatic switch when the workshop has it.
     */
    public function test_form_warning(): void {
        global $DB;
        $adapter = adapters::get('workshop');
        $record = $DB->get_record('workshop', ['id' => $this->workshop->id]);

        $record->phaseswitchassessment = 0;
        $this->assertSame(get_string('workshopphasewarning', 'local_modoverrides'), $adapter->get_form_warning($record));
        $record->phaseswitchassessment = 1;
        $this->assertSame(get_string('workshopphaseswitchwarning', 'local_modoverrides'), $adapter->get_form_warning($record));
    }
}
