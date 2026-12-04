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

use local_modoverrides\task\check_events;
use local_modoverrides\task\repair_events;

#[\PHPUnit\Framework\Attributes\CoversClass(\local_modoverrides\local\calendar::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(\local_modoverrides\observer::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(\local_modoverrides\task\check_events::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(\local_modoverrides\task\repair_events::class)]
/**
 * Tests for the calendar events of the override due dates.
 *
 * @package    local_modoverrides
 * @category   test
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_modoverrides\local\calendar
 * @covers     \local_modoverrides\observer
 * @covers     \local_modoverrides\task\check_events
 * @covers     \local_modoverrides\task\repair_events
 */
final class calendar_test extends \advanced_testcase {
    /** @var int Fixed current time. */
    private const NOW = 1800000000;

    /** @var \stdClass The course. */
    private \stdClass $course;

    /** @var \stdClass The forum. */
    private \stdClass $forum;

    /** @var override_manager The override manager of the forum. */
    private override_manager $manager;

    #[\Override]
    protected function setUp(): void {
        global $CFG;
        parent::setUp();
        require_once($CFG->dirroot . '/course/modlib.php');
        require_once($CFG->dirroot . '/mod/forum/lib.php');
        $this->resetAfterTest();
        $this->mock_clock_with_frozen(self::NOW);
        $this->setAdminUser();

        $this->course = $this->getDataGenerator()->create_course();
        $this->forum = $this->getDataGenerator()->create_module('forum', [
            'course' => $this->course->id,
            'duedate' => self::NOW + DAYSECS,
        ]);
        $this->manager = new override_manager(get_fast_modinfo($this->course)->get_cm($this->forum->cmid));
    }

    /**
     * Returns the due dates of the forum in the calendar of a user, as the timeline and the mobile app get them.
     *
     * @param \stdClass $user The user.
     * @return int[] The due dates.
     */
    private function get_due_dates(\stdClass $user): array {
        $this->setUser($user);
        $events = \core_calendar\local\api::get_action_events_by_timesort(1, null, null, 20, false, $user);
        $this->setAdminUser();

        return array_values(array_map(
            fn($event): int => $event->get_times()->get_sort_time()->getTimestamp(),
            array_filter($events, fn($event): bool => $event->get_course_module()->get('id') == $this->forum->cmid),
        ));
    }

    /**
     * Tests a user override replaces the forum event for the user only, and no due date removes it.
     */
    public function test_user_override(): void {
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $other = $this->getDataGenerator()->create_and_enrol($this->course, 'student');

        $id = $this->manager->save_override(['userid' => $student->id, 'duedate' => self::NOW + 2 * DAYSECS]);
        $this->assertSame([self::NOW + 2 * DAYSECS], $this->get_due_dates($student));
        $this->assertSame([self::NOW + DAYSECS], $this->get_due_dates($other));

        $this->manager->save_override(['id' => $id, 'userid' => $student->id, 'duedate' => 0]);
        $this->assertSame([], $this->get_due_dates($student));
        $this->assertSame([self::NOW + DAYSECS], $this->get_due_dates($other));

        $this->manager->delete_overrides_by_id([$id]);
        $this->assertSame([self::NOW + DAYSECS], $this->get_due_dates($student));
    }

    /**
     * Tests saving an override only changes its own events, so an activity with many overrides does not create all their
     * events again.
     */
    public function test_saving_keeps_other_events(): void {
        global $DB;
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $other = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $this->manager->save_override(['userid' => $student->id, 'duedate' => self::NOW + 2 * DAYSECS]);
        $params = ['modulename' => 'forum', 'instance' => $this->forum->id, 'userid' => $student->id];
        $eventid = $DB->get_field('event', 'id', $params, MUST_EXIST);

        $id = $this->manager->save_override(['userid' => $other->id, 'duedate' => self::NOW + 3 * DAYSECS]);
        $this->manager->save_override(['id' => $id, 'userid' => $other->id, 'duedate' => self::NOW + 4 * DAYSECS]);

        $this->assertEquals($eventid, $DB->get_field('event', 'id', $params, MUST_EXIST));
        $this->assertSame([self::NOW + 4 * DAYSECS], $this->get_due_dates($other));
        $this->assertFalse(calendar::needs_repair((int) $this->forum->cmid));
    }

    /**
     * Tests an override that does not set the due date keeps the forum event.
     */
    public function test_override_without_due_date(): void {
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');

        $this->manager->save_override(['userid' => $student->id, 'cutoffdate' => self::NOW + 3 * DAYSECS]);

        $this->assertSame([self::NOW + DAYSECS], $this->get_due_dates($student));
    }

    /**
     * Tests group overrides follow the same rule as the posting window, and the user override wins.
     */
    public function test_group_overrides(): void {
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $group1 = $this->getDataGenerator()->create_group(['courseid' => $this->course->id]);
        $group2 = $this->getDataGenerator()->create_group(['courseid' => $this->course->id]);
        groups_add_member($group1->id, $student->id);
        groups_add_member($group2->id, $student->id);

        $this->manager->save_override(['groupid' => $group1->id, 'duedate' => self::NOW + 2 * DAYSECS]);
        $id = $this->manager->save_override(['groupid' => $group2->id, 'duedate' => self::NOW + 3 * DAYSECS]);
        $this->assertSame([self::NOW + 3 * DAYSECS], $this->get_due_dates($student));

        $this->manager->save_override(['id' => $id, 'groupid' => $group2->id, 'duedate' => 0]);
        $this->assertSame([], $this->get_due_dates($student));

        $this->manager->save_override(['userid' => $student->id, 'duedate' => self::NOW + 4 * DAYSECS]);
        $this->assertSame([self::NOW + 4 * DAYSECS], $this->get_due_dates($student));
    }

    /**
     * Tests updating the forum keeps its own event and the events of the overrides.
     */
    public function test_forum_updated(): void {
        global $DB;
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $other = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $this->manager->save_override(['userid' => $student->id, 'duedate' => self::NOW + 2 * DAYSECS]);

        foreach ([self::NOW + 5 * DAYSECS, 0] as $duedate) {
            $cm = get_coursemodule_from_id('forum', $this->forum->cmid);
            [$cm, , , $data] = get_moduleinfo_data($cm, $this->course);
            $data->duedate = $duedate;
            update_moduleinfo($cm, $data, $this->course);
            $this->resetDebugging();

            $this->assertSame([self::NOW + 2 * DAYSECS], $this->get_due_dates($student));
            $this->assertSame($duedate ? [$duedate] : [], $this->get_due_dates($other));
            $params = ['modulename' => 'forum', 'instance' => $this->forum->id, 'eventtype' => 'due'];
            $this->assertSame($duedate ? 2 : 1, $DB->count_records('event', $params));
        }
    }

    /**
     * Tests resetting the course with a new start date deletes the overrides, their events and roles, and leaves the
     * forum event at its moved date, like the example of QA-10.
     */
    public function test_course_reset(): void {
        global $DB;
        $DB->set_field('forum', 'cutoffdate', self::NOW - HOURSECS, ['id' => $this->forum->id]);
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $member = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $group = $this->getDataGenerator()->create_group(['courseid' => $this->course->id]);
        groups_add_member($group->id, $member->id);
        $this->manager->save_override([
            'groupid' => $group->id,
            'duedate' => self::NOW + 2 * DAYSECS,
            'cutoffdate' => self::NOW + 2 * DAYSECS,
        ]);
        $this->manager->save_override([
            'userid' => $student->id,
            'duedate' => self::NOW + 3 * DAYSECS,
            'cutoffdate' => self::NOW + 3 * DAYSECS,
        ]);
        $context = \context_module::instance($this->forum->cmid);
        $this->assertTrue(user_has_role_assignment($student->id, roles::get_extended_roleid(), $context->id));

        $timeshift = 120 * DAYSECS;
        reset_course_userdata((object) [
            'id' => $this->course->id,
            'reset_start_date' => $this->course->startdate + $timeshift,
            'reset_start_date_old' => $this->course->startdate,
            'reset_end_date_old' => 0,
        ]);
        $this->resetDebugging();

        $this->assertFalse($DB->record_exists(override_manager::TABLE, ['cmid' => $this->forum->cmid]));
        $this->assertFalse(user_has_role_assignment($student->id, roles::get_extended_roleid(), $context->id));
        $this->assertFalse(user_has_role_assignment($member->id, roles::get_extended_roleid(), $context->id));
        $params = ['modulename' => 'forum', 'instance' => $this->forum->id, 'eventtype' => 'due'];
        $this->assertSame(1, $DB->count_records('event', $params));
        foreach ([$student, $member] as $user) {
            $this->assertSame([self::NOW + DAYSECS + $timeshift], $this->get_due_dates($user));
        }
    }

    /**
     * Tests the override events are repaired when the forum creates its events again outside its form, such as after a
     * restore, and the plugin does not react to its own changes (QA-08).
     *
     * The forum gets a due date after the override, so the only due event it finds by activity is the override one.
     */
    public function test_forum_events_refreshed(): void {
        global $DB;
        $this->forum = $this->getDataGenerator()->create_module('forum', ['course' => $this->course->id]);
        $this->manager = new override_manager(get_fast_modinfo($this->course)->get_cm($this->forum->cmid));
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $other = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $this->manager->save_override(['userid' => $student->id, 'duedate' => self::NOW + 2 * DAYSECS]);
        $this->assertEmpty(\core\task\manager::get_adhoc_tasks(repair_events::class));

        $DB->set_field('forum', 'duedate', self::NOW + DAYSECS, ['id' => $this->forum->id]);
        $cm = get_coursemodule_from_id('forum', $this->forum->cmid);
        forum_refresh_events(0, $DB->get_record('forum', ['id' => $this->forum->id]), $cm);
        $this->resetDebugging();
        $this->assertTrue(calendar::needs_repair((int) $this->forum->cmid));
        $this->assertCount(1, \core\task\manager::get_adhoc_tasks(repair_events::class));

        $this->runAdhocTasks(repair_events::class);
        $this->resetDebugging();

        $this->assertFalse(calendar::needs_repair((int) $this->forum->cmid));
        $this->assertSame([self::NOW + 2 * DAYSECS], $this->get_due_dates($student));
        $this->assertSame([self::NOW + DAYSECS], $this->get_due_dates($other));
        $this->assertEmpty(\core\task\manager::get_adhoc_tasks(repair_events::class));
    }

    /**
     * Tests the scheduled task repairs the override events changed without the calendar API (QA-08).
     */
    public function test_check_events_task(): void {
        global $DB;
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $this->manager->save_override(['userid' => $student->id, 'duedate' => self::NOW + 2 * DAYSECS]);
        $DB->delete_records_select('event', 'modulename = :forum AND priority IS NOT NULL', ['forum' => 'forum']);
        $this->assertTrue(calendar::needs_repair((int) $this->forum->cmid));

        ob_start();
        (new check_events())->execute();
        ob_end_clean();

        $this->assertFalse(calendar::needs_repair((int) $this->forum->cmid));
        $this->assertSame([self::NOW + 2 * DAYSECS], $this->get_due_dates($student));
    }

    /**
     * Tests the events of a deleted user are deleted.
     */
    public function test_user_deleted(): void {
        global $DB;
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $this->manager->save_override(['userid' => $student->id, 'duedate' => self::NOW + 2 * DAYSECS]);

        delete_user($student);

        $this->assertFalse($DB->record_exists('event', ['userid' => $student->id, 'modulename' => 'forum']));
    }
}
