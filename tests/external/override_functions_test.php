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

namespace local_activityoverrides\external;

use core_external\external_api;
use local_activityoverrides\local\override_manager;
use local_activityoverrides\local\roles;

/**
 * Tests the web services that create, update and delete overrides.
 *
 * @package    local_activityoverrides
 * @category   test
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers \local_activityoverrides\external\override_function
 * @covers \local_activityoverrides\external\create_overrides
 * @covers \local_activityoverrides\external\update_overrides
 * @covers \local_activityoverrides\external\delete_overrides
 * @covers \local_activityoverrides\local\override_handler\base
 * @covers \local_activityoverrides\local\override_handler\plugin
 * @covers \local_activityoverrides\local\override_handler\quiz
 * @covers \local_activityoverrides\local\override_handler\assign
 */
final class override_functions_test extends \advanced_testcase {
    /** @var int Current time. */
    private int $now;

    /** @var \stdClass The course. */
    private \stdClass $course;

    /** @var \stdClass A student. */
    private \stdClass $student;

    /** @var \stdClass A group with the student. */
    private \stdClass $group;

    #[\Override]
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        // The functions roll back their transaction when an override fails, so the test can not be reset by rollback.
        $this->preventResetByRollback();
        $this->now = time();
        $this->setAdminUser();

        $this->course = $this->getDataGenerator()->create_course();
        $this->student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $this->group = $this->getDataGenerator()->create_group(['courseid' => $this->course->id]);
        $this->getDataGenerator()->create_group_member(['groupid' => $this->group->id, 'userid' => $this->student->id]);
    }

    /**
     * Calls a web service function and cleans its result.
     *
     * @param string $classname The function class.
     * @param array $overrides The overrides.
     * @return array The overrides of the result.
     */
    private function call(string $classname, array $overrides): array {
        $result = $classname::execute($overrides);
        return external_api::clean_returnvalue($classname::execute_returns(), $result)['overrides'];
    }

    /**
     * Returns settings in the web service format.
     *
     * @param array $values Values indexed by setting name.
     * @return array
     */
    private static function settings(array $values): array {
        $settings = [];
        foreach ($values as $name => $value) {
            $settings[] = ['name' => $name, 'value' => (string) $value];
        }
        return $settings;
    }

    /**
     * Creates a forum.
     *
     * @param array $options Module options.
     * @return \stdClass
     */
    private function create_forum(array $options = []): \stdClass {
        return $this->getDataGenerator()->create_module('forum', [
            'course' => $this->course->id,
            'cutoffdate' => $this->now - DAYSECS,
        ] + $options);
    }

    /**
     * Tests a forum group override is created from the activity ID number, and applies to the group members.
     */
    public function test_create_forum_group_override_by_idnumber(): void {
        global $DB;
        $forum = $this->create_forum(['idnumber' => 'FORUM-1']);

        $result = $this->call(create_overrides::class, [[
            'courseid' => $this->course->id,
            'idnumber' => 'FORUM-1',
            'groupid' => $this->group->id,
            'settings' => self::settings(['cutoffdate' => $this->now + DAYSECS]),
        ]]);

        $this->assertCount(1, $result);
        $this->assertEquals($forum->cmid, $result[0]['cmid']);
        $this->assertSame('forum', $result[0]['modname']);
        $override = $DB->get_record(override_manager::TABLE, ['id' => $result[0]['id']]);
        $this->assertEquals($this->group->id, $override->groupid);
        $value = $DB->get_field(override_manager::DATES_TABLE, 'value', ['overrideid' => $override->id, 'name' => 'cutoffdate']);
        $this->assertEquals($this->now + DAYSECS, $value);
        $context = \context_module::instance($forum->cmid);
        $this->assertTrue(user_has_role_assignment($this->student->id, roles::get_extended_roleid(), $context->id));
    }

    /**
     * Tests a quiz user override is created through the quiz override manager, with its calendar event.
     */
    public function test_create_quiz_user_override(): void {
        global $DB;
        $quiz = $this->getDataGenerator()->create_module('quiz', ['course' => $this->course->id, 'timeclose' => $this->now]);

        $result = $this->call(create_overrides::class, [[
            'courseid' => $this->course->id,
            'cmid' => $quiz->cmid,
            'userid' => $this->student->id,
            'settings' => self::settings(['timeclose' => $this->now + DAYSECS, 'attempts' => 3]),
        ]]);

        $override = $DB->get_record('quiz_overrides', ['id' => $result[0]['id']]);
        $this->assertEquals($quiz->id, $override->quiz);
        $this->assertEquals($this->student->id, $override->userid);
        $this->assertEquals($this->now + DAYSECS, $override->timeclose);
        $this->assertEquals(3, $override->attempts);
        $this->assertTrue($DB->record_exists('event', [
            'modulename' => 'quiz',
            'instance' => $quiz->id,
            'userid' => $this->student->id,
            'timestart' => $this->now + DAYSECS,
        ]));
    }

    /**
     * Tests an assignment group override is created as the override page does, and applies to the group members.
     */
    public function test_create_assign_group_override(): void {
        global $CFG, $DB;
        require_once($CFG->dirroot . '/mod/assign/locallib.php');
        $assign = $this->getDataGenerator()->create_module('assign', ['course' => $this->course->id, 'duedate' => $this->now]);
        $sink = $this->redirectEvents();

        $result = $this->call(create_overrides::class, [[
            'courseid' => $this->course->id,
            'cmid' => $assign->cmid,
            'groupid' => $this->group->id,
            'settings' => self::settings(['duedate' => $this->now + DAYSECS]),
        ]]);

        $override = $DB->get_record('assign_overrides', ['id' => $result[0]['id']]);
        $this->assertEquals($this->group->id, $override->groupid);
        $this->assertNull($override->userid);
        $this->assertEquals(1, $override->sortorder);
        $this->assertNull($override->cutoffdate);
        $events = array_filter($sink->get_events(), fn($event): bool => $event instanceof \mod_assign\event\group_override_created);
        $this->assertCount(1, $events);
        $this->assertTrue($DB->record_exists('event', [
            'modulename' => 'assign',
            'instance' => $assign->id,
            'groupid' => $this->group->id,
            'timestart' => $this->now + DAYSECS,
        ]));

        [$course, $cm] = get_course_and_cm_from_cmid($assign->cmid, 'assign');
        $instance = new \assign(\context_module::instance($cm->id), $cm, $course);
        $instance->update_effective_access((int) $this->student->id);
        $this->assertEquals($this->now + DAYSECS, $instance->get_instance((int) $this->student->id)->duedate);
    }

    /**
     * Tests the assignment override is validated as the override form does.
     */
    public function test_create_assign_override_validation(): void {
        $assign = $this->getDataGenerator()->create_module('assign', ['course' => $this->course->id, 'duedate' => $this->now]);

        $this->expectException(\moodle_exception::class);
        $this->expectExceptionMessage(get_string('cutoffdatevalidation', 'assign'));
        $this->call(create_overrides::class, [[
            'courseid' => $this->course->id,
            'cmid' => $assign->cmid,
            'userid' => $this->student->id,
            'settings' => self::settings(['duedate' => $this->now + 2 * DAYSECS, 'cutoffdate' => $this->now + DAYSECS]),
        ]]);
    }

    /**
     * Tests an update only changes the given settings, in each kind of activity.
     */
    public function test_update_keeps_other_settings(): void {
        global $DB;
        $forum = $this->create_forum();
        $quiz = $this->getDataGenerator()->create_module('quiz', ['course' => $this->course->id, 'timeclose' => $this->now]);
        $assign = $this->getDataGenerator()->create_module('assign', ['course' => $this->course->id, 'duedate' => $this->now]);
        $target = ['courseid' => $this->course->id, 'userid' => $this->student->id];
        $this->call(create_overrides::class, [
            $target + ['cmid' => $forum->cmid, 'settings' => self::settings([
                'duedate' => $this->now + DAYSECS,
                'cutoffdate' => $this->now + 2 * DAYSECS,
            ])],
            $target + ['cmid' => $quiz->cmid, 'settings' => self::settings(['timeclose' => $this->now + DAYSECS, 'attempts' => 2])],
            $target + ['cmid' => $assign->cmid, 'settings' => self::settings([
                'duedate' => $this->now + DAYSECS,
                'cutoffdate' => $this->now + 2 * DAYSECS,
            ])],
        ]);

        $result = $this->call(update_overrides::class, [
            $target + ['cmid' => $forum->cmid, 'settings' => self::settings(['cutoffdate' => $this->now + 3 * DAYSECS])],
            $target + ['cmid' => $quiz->cmid, 'settings' => self::settings(['attempts' => 5])],
            $target + ['cmid' => $assign->cmid, 'settings' => self::settings(['cutoffdate' => $this->now + 3 * DAYSECS])],
        ]);

        $this->assertCount(3, $result);
        $forumdates = $DB->get_records_menu(override_manager::DATES_TABLE, ['overrideid' => $result[0]['id']], '', 'name, value');
        $this->assertEquals(['duedate' => $this->now + DAYSECS, 'cutoffdate' => $this->now + 3 * DAYSECS], $forumdates);
        $quizoverride = $DB->get_record('quiz_overrides', ['id' => $result[1]['id']]);
        $this->assertEquals($this->now + DAYSECS, $quizoverride->timeclose);
        $this->assertEquals(5, $quizoverride->attempts);
        $assignoverride = $DB->get_record('assign_overrides', ['id' => $result[2]['id']]);
        $this->assertEquals($this->now + DAYSECS, $assignoverride->duedate);
        $this->assertEquals($this->now + 3 * DAYSECS, $assignoverride->cutoffdate);
    }

    /**
     * Tests updating a setting to the activity value stops overriding it.
     */
    public function test_update_to_activity_value(): void {
        global $DB;
        $quiz = $this->getDataGenerator()->create_module('quiz', ['course' => $this->course->id, 'timeclose' => $this->now]);
        $target = ['courseid' => $this->course->id, 'cmid' => $quiz->cmid, 'groupid' => $this->group->id];
        $this->call(create_overrides::class, [
            $target + ['settings' => self::settings(['timeclose' => $this->now + DAYSECS, 'attempts' => 2])],
        ]);

        $result = $this->call(update_overrides::class, [$target + ['settings' => self::settings(['timeclose' => $this->now])]]);

        $override = $DB->get_record('quiz_overrides', ['id' => $result[0]['id']]);
        $this->assertNull($override->timeclose);
        $this->assertEquals(2, $override->attempts);
    }

    /**
     * Tests the overrides are deleted, in each kind of activity.
     */
    public function test_delete_overrides(): void {
        global $DB;
        $forum = $this->create_forum();
        $quiz = $this->getDataGenerator()->create_module('quiz', ['course' => $this->course->id, 'timeclose' => $this->now]);
        $assign = $this->getDataGenerator()->create_module('assign', ['course' => $this->course->id, 'duedate' => $this->now]);
        $target = ['courseid' => $this->course->id, 'groupid' => $this->group->id];
        $this->call(create_overrides::class, [
            $target + ['cmid' => $forum->cmid, 'settings' => self::settings(['cutoffdate' => $this->now + DAYSECS])],
            $target + ['cmid' => $quiz->cmid, 'settings' => self::settings(['timeclose' => $this->now + DAYSECS])],
            $target + ['cmid' => $assign->cmid, 'settings' => self::settings(['duedate' => $this->now + DAYSECS])],
        ]);

        $result = $this->call(delete_overrides::class, [
            $target + ['cmid' => $forum->cmid],
            $target + ['cmid' => $quiz->cmid],
            $target + ['cmid' => $assign->cmid],
        ]);

        $this->assertCount(3, $result);
        $this->assertFalse($DB->record_exists(override_manager::TABLE, []));
        $this->assertFalse($DB->record_exists('quiz_overrides', []));
        $this->assertFalse($DB->record_exists('assign_overrides', []));
        $this->assertFalse($DB->record_exists('event', ['groupid' => $this->group->id]));
        $context = \context_module::instance($forum->cmid);
        $this->assertFalse(user_has_role_assignment($this->student->id, roles::get_extended_roleid(), $context->id));
    }

    /**
     * Tests no override of a call is saved when one of them fails, and the error tells which one.
     */
    public function test_all_or_nothing(): void {
        global $DB;
        $forum = $this->create_forum();
        $target = ['courseid' => $this->course->id, 'cmid' => $forum->cmid];

        try {
            $this->call(create_overrides::class, [
                $target + ['userid' => $this->student->id, 'settings' => self::settings(['cutoffdate' => $this->now + DAYSECS])],
                $target + ['groupid' => $this->group->id, 'settings' => self::settings(['timeclose' => $this->now])],
            ]);
            $this->fail('The second override should fail');
        } catch (\moodle_exception $e) {
            $this->assertStringContainsString('overrides[1]', $e->getMessage());
            $message = get_string('wsinvalidsetting', 'local_activityoverrides', 'timeclose');
            $this->assertStringContainsString($message, $e->getMessage());
        }

        $this->assertFalse($DB->record_exists(override_manager::TABLE, []));
    }

    /**
     * Data provider for {@see test_invalid_overrides}.
     *
     * @return array
     */
    public static function invalid_overrides_provider(): array {
        return [
            'Both course module id and ID number' => [['idnumber' => 'FORUM-1'], 'wscmidoridnumber'],
            'Unknown ID number' => [['cmid' => 0, 'idnumber' => 'NONE'], 'wsinvalididnumber'],
            'No user or group' => [['userid' => 0], 'overridemustsetuserorgroup'],
            'Both user and group' => [['groupid' => true], 'overridecannotsetbothgroupanduser'],
            'Repeated setting' => [['settings' => [
                ['name' => 'cutoffdate', 'value' => '1'],
                ['name' => 'cutoffdate', 'value' => '2'],
            ]], 'wssettingrepeated'],
            'Not a number' => [['settings' => [['name' => 'cutoffdate', 'value' => 'tomorrow']]], null],
            'Not enrolled user' => [['userid' => 'notenrolled'], 'overrideinvaliduser'],
            'Group of another course' => [['userid' => 0, 'groupid' => 'othercourse'], 'overrideinvalidgroup'],
        ];
    }

    /**
     * Tests invalid overrides are rejected.
     *
     * @param array $changes Changes to a valid user override of a forum.
     * @param string|null $error The expected error string of the plugin, or null for any invalid parameter.
     * @dataProvider invalid_overrides_provider
     */
    public function test_invalid_overrides(array $changes, ?string $error): void {
        $forum = $this->create_forum(['idnumber' => 'FORUM-1']);
        $override = array_merge([
            'courseid' => $this->course->id,
            'cmid' => $forum->cmid,
            'userid' => $this->student->id,
            'settings' => self::settings(['cutoffdate' => $this->now + DAYSECS]),
        ], $changes);
        if (($override['groupid'] ?? null) === true) {
            $override['groupid'] = $this->group->id;
        } else if (($override['groupid'] ?? null) === 'othercourse') {
            $othercourse = $this->getDataGenerator()->create_course();
            $override['groupid'] = $this->getDataGenerator()->create_group(['courseid' => $othercourse->id])->id;
        }
        if ($override['userid'] === 'notenrolled') {
            $override['userid'] = $this->getDataGenerator()->create_user()->id;
        }

        $this->expectException(\moodle_exception::class);
        if ($error) {
            $this->expectExceptionMessage(get_string($error, 'local_activityoverrides', $changes['idnumber'] ?? 'cutoffdate'));
        }
        $this->call(create_overrides::class, [$override]);
    }

    /**
     * Tests an override is not created twice, and is not updated or deleted when it does not exist.
     */
    public function test_existing_overrides(): void {
        $forum = $this->create_forum();
        $override = [
            'courseid' => $this->course->id,
            'cmid' => $forum->cmid,
            'userid' => $this->student->id,
            'settings' => self::settings(['cutoffdate' => $this->now + DAYSECS]),
        ];

        try {
            $this->call(update_overrides::class, [$override]);
            $this->fail('There is no override to update');
        } catch (\moodle_exception $e) {
            $this->assertStringContainsString(get_string('overridenotfound', 'local_activityoverrides'), $e->getMessage());
        }

        $this->call(create_overrides::class, [$override]);
        try {
            $this->call(create_overrides::class, [$override]);
            $this->fail('The override already exists');
        } catch (\moodle_exception $e) {
            $message = get_string('overridemultiplerecordsexist', 'local_activityoverrides');
            $this->assertStringContainsString($message, $e->getMessage());
        }

        unset($override['settings']);
        $this->call(delete_overrides::class, [$override]);
        $this->expectException(\moodle_exception::class);
        $this->call(delete_overrides::class, [$override]);
    }

    /**
     * Tests the activities without overrides are rejected.
     */
    public function test_module_not_supported(): void {
        $page = $this->getDataGenerator()->create_module('page', ['course' => $this->course->id]);

        $this->expectException(\moodle_exception::class);
        $this->expectExceptionMessage(get_string('wsmodulenotsupported', 'local_activityoverrides', 'page'));
        $this->call(create_overrides::class, [[
            'courseid' => $this->course->id,
            'cmid' => $page->cmid,
            'userid' => $this->student->id,
            'settings' => self::settings(['duedate' => $this->now]),
        ]]);
    }

    /**
     * Tests the capability of each kind of activity is required.
     */
    public function test_capability_required(): void {
        $teacher = $this->getDataGenerator()->create_and_enrol($this->course, 'teacher');
        $quiz = $this->getDataGenerator()->create_module('quiz', ['course' => $this->course->id, 'timeclose' => $this->now]);
        $this->setUser($teacher);

        $this->expectException(\required_capability_exception::class);
        $this->call(create_overrides::class, [[
            'courseid' => $this->course->id,
            'cmid' => $quiz->cmid,
            'userid' => $this->student->id,
            'settings' => self::settings(['timeclose' => $this->now + DAYSECS]),
        ]]);
    }

    /**
     * Tests a teacher in separate groups can only manage the overrides of their own groups.
     */
    public function test_separate_groups(): void {
        global $DB;
        $assign = $this->getDataGenerator()->create_module('assign', [
            'course' => $this->course->id,
            'duedate' => $this->now,
            'groupmode' => SEPARATEGROUPS,
        ]);
        $teacher = $this->getDataGenerator()->create_and_enrol($this->course, 'editingteacher');
        $othergroup = $this->getDataGenerator()->create_group(['courseid' => $this->course->id]);
        $this->getDataGenerator()->create_group_member(['groupid' => $othergroup->id, 'userid' => $teacher->id]);
        $roleid = $DB->get_field('role', 'id', ['shortname' => 'editingteacher']);
        role_change_permission($roleid, \context_module::instance($assign->cmid), 'moodle/site:accessallgroups', CAP_PREVENT);
        $this->setUser($teacher);
        $override = [
            'courseid' => $this->course->id,
            'cmid' => $assign->cmid,
            'settings' => self::settings(['duedate' => $this->now + DAYSECS]),
        ];

        $this->assertCount(1, $this->call(create_overrides::class, [$override + ['groupid' => $othergroup->id]]));
        $this->expectException(\moodle_exception::class);
        $this->expectExceptionMessage(get_string('overrideinvalidgroup', 'local_activityoverrides'));
        $this->call(create_overrides::class, [$override + ['groupid' => $this->group->id]]);
    }
}
