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

use local_modoverrides\event\group_override_created;
use local_modoverrides\event\group_override_deleted;
use local_modoverrides\event\user_override_created;
use local_modoverrides\event\user_override_deleted;
use local_modoverrides\event\user_override_updated;

#[\PHPUnit\Framework\Attributes\CoversClass(\local_modoverrides\local\override_manager::class)]
/**
 * Tests for the override manager.
 *
 * @package    local_modoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers \local_modoverrides\local\override_manager
 */
final class override_manager_test extends \advanced_testcase {
    /** @var int Fixed current time. */
    private const NOW = 1800000000;

    /** @var int Forum cut-off date. */
    private const FORUM_CUTOFF = self::NOW - DAYSECS;

    /** @var \stdClass The course. */
    private \stdClass $course;

    /** @var override_manager The manager. */
    private override_manager $manager;

    #[\Override]
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        $this->mock_clock_with_frozen(self::NOW);
        $this->setAdminUser();

        $this->course = $this->getDataGenerator()->create_course();
        $forum = $this->getDataGenerator()->create_module('forum', [
            'course' => $this->course->id,
            'cutoffdate' => self::FORUM_CUTOFF,
        ]);
        $this->manager = new override_manager(get_fast_modinfo($this->course)->get_cm($forum->cmid));
    }

    /**
     * Data provider for {@see test_validate_data}.
     *
     * @return array
     */
    public static function validate_data_provider(): array {
        return [
            'Nothing overridden' => [['userid' => true, 'cutoffdate' => self::FORUM_CUTOFF], 'general'],
            'No user or group' => [['cutoffdate' => self::NOW], 'general'],
            'Both user and group' => [['userid' => true, 'groupid' => true, 'cutoffdate' => self::NOW], 'general'],
            'Cut-off before start' => [
                ['userid' => true, 'allowpostingfrom' => self::NOW, 'cutoffdate' => self::NOW - 1],
                'cutoffdate',
            ],
            'Start after the forum cut-off' => [['userid' => true, 'allowpostingfrom' => self::FORUM_CUTOFF + 1], 'cutoffdate'],
            'Due date before start' => [
                ['userid' => true, 'allowpostingfrom' => self::NOW, 'duedate' => self::NOW - 1, 'cutoffdate' => self::NOW + 1],
                'duedate',
            ],
            'Cut-off before due date' => [
                ['userid' => true, 'duedate' => self::NOW + 10, 'cutoffdate' => self::NOW + 5],
                'cutoffdate',
            ],
            'Due date after the forum cut-off' => [['userid' => true, 'duedate' => self::FORUM_CUTOFF + 1], 'cutoffdate'],
            'Valid' => [['userid' => true, 'allowpostingfrom' => self::NOW, 'cutoffdate' => self::NOW + 1], null],
            'Valid with due date' => [
                ['userid' => true, 'allowpostingfrom' => self::NOW, 'duedate' => self::NOW, 'cutoffdate' => self::NOW + 1],
                null,
            ],
        ];
    }

    /**
     * Tests the validation errors.
     *
     * @param array $data Override data, 'userid' and 'groupid' set to true are replaced by real ids.
     * @param string|null $expectederror The element expected to have an error, or null if valid.
     * @dataProvider validate_data_provider
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('validate_data_provider')]
    public function test_validate_data(array $data, ?string $expectederror): void {
        if (isset($data['userid'])) {
            $data['userid'] = $this->getDataGenerator()->create_and_enrol($this->course, 'student')->id;
        }
        if (isset($data['groupid'])) {
            $data['groupid'] = $this->getDataGenerator()->create_group(['courseid' => $this->course->id])->id;
        }

        $errors = $this->manager->validate_data($data);

        if ($expectederror === null) {
            $this->assertEmpty($errors);
        } else {
            $this->assertArrayHasKey($expectederror, $errors);
        }
    }

    /**
     * Tests a second override for the same user is rejected.
     */
    public function test_validate_data_duplicate(): void {
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $this->manager->save_override(['userid' => $student->id, 'cutoffdate' => self::NOW + DAYSECS]);

        $errors = $this->manager->validate_data(['userid' => $student->id, 'cutoffdate' => self::NOW + HOURSECS]);

        $this->assertArrayHasKey('general', $errors);
    }

    /**
     * Tests a new override is rejected for a user or group the current user can not access, or a user not enrolled.
     */
    public function test_validate_data_rejects_inaccessible_user_and_group(): void {
        $forum = $this->getDataGenerator()->create_module('forum', [
            'course' => $this->course->id,
            'cutoffdate' => self::FORUM_CUTOFF,
            'groupmode' => SEPARATEGROUPS,
        ]);
        $manager = new override_manager(get_fast_modinfo($this->course)->get_cm($forum->cmid));
        $owngroup = $this->getDataGenerator()->create_group(['courseid' => $this->course->id]);
        $othergroup = $this->getDataGenerator()->create_group(['courseid' => $this->course->id]);
        $teacher = $this->getDataGenerator()->create_and_enrol($this->course, 'teacher');
        $ownstudent = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $otherstudent = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $notenrolled = $this->getDataGenerator()->create_user();
        $this->getDataGenerator()->create_group_member(['groupid' => $owngroup->id, 'userid' => $teacher->id]);
        $this->getDataGenerator()->create_group_member(['groupid' => $owngroup->id, 'userid' => $ownstudent->id]);
        $this->getDataGenerator()->create_group_member(['groupid' => $othergroup->id, 'userid' => $otherstudent->id]);
        $cutoff = self::NOW + DAYSECS;

        $this->assertArrayHasKey('userid', $manager->validate_data(['userid' => $notenrolled->id, 'cutoffdate' => $cutoff]));

        $this->setUser($teacher);
        $this->assertEmpty($manager->validate_data(['userid' => $ownstudent->id, 'cutoffdate' => $cutoff]));
        $this->assertEmpty($manager->validate_data(['groupid' => $owngroup->id, 'cutoffdate' => $cutoff]));
        $this->assertArrayHasKey('userid', $manager->validate_data(['userid' => $otherstudent->id, 'cutoffdate' => $cutoff]));
        $this->assertArrayHasKey('groupid', $manager->validate_data(['groupid' => $othergroup->id, 'cutoffdate' => $cutoff]));
    }

    /**
     * Tests values equal to the forum ones are stored as null.
     */
    public function test_parse_formdata_clears_defaults(): void {
        $parsed = $this->manager->parse_formdata(['userid' => 5, 'allowpostingfrom' => 0, 'cutoffdate' => self::FORUM_CUTOFF]);

        $this->assertNull($parsed['allowpostingfrom']);
        $this->assertNull($parsed['cutoffdate']);
        $this->assertSame(5, $parsed['userid']);
    }

    /**
     * Tests saving a user override applies it and fires the created and updated events.
     */
    public function test_save_user_override(): void {
        global $DB;
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $sink = $this->redirectEvents();

        $id = $this->manager->save_override(['userid' => $student->id, 'cutoffdate' => self::NOW + DAYSECS]);
        $this->manager->save_override(['id' => $id, 'userid' => $student->id, 'cutoffdate' => 0]);

        $events = $sink->get_events();
        $this->assertInstanceOf(user_override_created::class, $events[count($events) - 2] ?? null);
        $this->assertInstanceOf(user_override_updated::class, end($events));
        $params = ['overrideid' => $id, 'name' => 'cutoffdate'];
        $this->assertSame('0', $DB->get_field(override_manager::DATES_TABLE, 'value', $params));
        $this->assertTrue(user_has_role_assignment($student->id, roles::get_extended_roleid(), $this->manager->context->id));
    }

    /**
     * Tests saving a group override applies it to its members and fires the created event.
     */
    public function test_save_group_override(): void {
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $group = $this->getDataGenerator()->create_group(['courseid' => $this->course->id]);
        $this->getDataGenerator()->create_group_member(['groupid' => $group->id, 'userid' => $student->id]);
        $sink = $this->redirectEvents();

        $this->manager->save_override(['groupid' => $group->id, 'cutoffdate' => self::NOW + DAYSECS]);

        $events = array_filter($sink->get_events(), fn($event): bool => $event instanceof group_override_created);
        $this->assertCount(1, $events);
        $this->assertTrue(user_has_role_assignment($student->id, roles::get_extended_roleid(), $this->manager->context->id));
    }

    /**
     * Tests deleting an override removes the role immediately and fires the deleted event.
     */
    public function test_delete_override_removes_role(): void {
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $id = $this->manager->save_override(['userid' => $student->id, 'cutoffdate' => self::NOW + DAYSECS]);
        $sink = $this->redirectEvents();

        $this->manager->delete_overrides_by_id([$id]);

        $events = array_filter($sink->get_events(), fn($event): bool => $event instanceof user_override_deleted);
        $this->assertCount(1, $events);
        $this->assertEmpty($this->manager->get_all_overrides());
        $this->assertFalse(user_has_role_assignment($student->id, roles::get_extended_roleid(), $this->manager->context->id));
    }

    /**
     * Tests deleting an id from another forum is rejected.
     */
    public function test_delete_missing_override(): void {
        $this->expectException(\invalid_parameter_exception::class);
        $this->manager->delete_overrides_by_id([-1]);
    }

    /**
     * Creates another forum in the course, and returns its manager.
     *
     * @return override_manager
     */
    private function create_other_manager(): override_manager {
        $forum = $this->getDataGenerator()->create_module('forum', [
            'course' => $this->course->id,
            'cutoffdate' => self::FORUM_CUTOFF,
        ]);
        return new override_manager(get_fast_modinfo($this->course)->get_cm($forum->cmid));
    }

    /**
     * Tests deleting a group fires one deleted event for each of its overrides, in the context of its activity.
     */
    public function test_delete_group_fires_events(): void {
        global $CFG;
        require_once($CFG->dirroot . '/group/lib.php');
        $other = $this->create_other_manager();
        $group = $this->getDataGenerator()->create_group(['courseid' => $this->course->id]);
        $data = ['groupid' => $group->id, 'cutoffdate' => self::NOW + DAYSECS];
        $expected = [
            $this->manager->save_override($data) => (int) $this->manager->cm->id,
            $other->save_override($data) => (int) $other->cm->id,
        ];
        $sink = $this->redirectEvents();

        groups_delete_group($group->id);

        $events = array_filter($sink->get_events(), fn($event): bool => $event instanceof group_override_deleted);
        $actual = [];
        foreach ($events as $event) {
            $actual[(int) $event->objectid] = (int) $event->contextinstanceid;
            $this->assertSame((int) $group->id, (int) $event->other['groupid']);
            $this->assertStringContainsString("for the group with id '{$group->id}'", $event->get_description());
            $this->assertSame((int) $event->contextinstanceid, (int) $event->get_url()->param('cmid'));
        }
        $this->assertCount(2, $events);
        $this->assertEquals($expected, $actual);
    }

    /**
     * Tests deleting the overrides of a deleted user fires one deleted event for each, in the context of its activity.
     */
    public function test_delete_user_fires_events(): void {
        $other = $this->create_other_manager();
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $data = ['userid' => $student->id, 'cutoffdate' => self::NOW + DAYSECS];
        $expected = [
            $this->manager->save_override($data) => (int) $this->manager->cm->id,
            $other->save_override($data) => (int) $other->cm->id,
        ];
        $sink = $this->redirectEvents();

        delete_user($student);
        override_manager::delete_for_user((int) $student->id);

        $events = array_filter($sink->get_events(), fn($event): bool => $event instanceof user_override_deleted);
        $actual = [];
        foreach ($events as $event) {
            $actual[(int) $event->objectid] = (int) $event->contextinstanceid;
            $this->assertSame((int) $student->id, (int) $event->relateduserid);
            $this->assertStringContainsString("for the user with id '{$student->id}'", $event->get_description());
            $this->assertSame((int) $event->contextinstanceid, (int) $event->get_url()->param('cmid'));
        }
        $this->assertCount(2, $events);
        $this->assertEquals($expected, $actual);
    }

    /**
     * Tests an override of an activity that no longer exists is deleted without an event, and the others still fire.
     */
    public function test_delete_for_group_skips_missing_activity(): void {
        global $DB;
        $other = $this->create_other_manager();
        $group = $this->getDataGenerator()->create_group(['courseid' => $this->course->id]);
        $data = ['groupid' => $group->id, 'cutoffdate' => self::NOW + DAYSECS];
        $this->manager->save_override($data);
        $id = $other->save_override($data);
        $DB->delete_records('course_modules', ['id' => $this->manager->cm->id]);
        $sink = $this->redirectEvents();

        override_manager::delete_for_group((int) $group->id);

        $events = array_filter($sink->get_events(), fn($event): bool => $event instanceof group_override_deleted);
        $this->assertSame([$id], array_values(array_map(fn($event): int => (int) $event->objectid, $events)));
        $this->assertFalse($DB->record_exists(override_manager::TABLE, ['groupid' => $group->id]));
    }
}
