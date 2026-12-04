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

namespace local_modoverrides\external;

use core_external\external_api;
use local_modoverrides\local\override_manager;
use local_modoverrides\local\roles;

/**
 * Tests the web services that create, update and delete overrides.
 *
 * @package    local_modoverrides
 * @category   test
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers \local_modoverrides\external\override_function
 * @covers \local_modoverrides\external\create_overrides
 * @covers \local_modoverrides\external\update_overrides
 * @covers \local_modoverrides\external\delete_overrides
 * @covers \local_modoverrides\external\get_overrides
 * @covers \local_modoverrides\local\override_handler\base
 * @covers \local_modoverrides\local\override_handler\plugin
 * @covers \local_modoverrides\local\override_handler\quiz
 * @covers \local_modoverrides\local\override_handler\assign
 * @covers \local_modoverrides\local\override_handler\lesson
 */
#[\PHPUnit\Framework\Attributes\CoversClass(\local_modoverrides\external\override_function::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(\local_modoverrides\external\create_overrides::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(\local_modoverrides\external\update_overrides::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(\local_modoverrides\external\delete_overrides::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(\local_modoverrides\external\get_overrides::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(\local_modoverrides\local\override_handler\base::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(\local_modoverrides\local\override_handler\plugin::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(\local_modoverrides\local\override_handler\quiz::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(\local_modoverrides\local\override_handler\assign::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(\local_modoverrides\local\override_handler\lesson::class)]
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
            $message = get_string('wsinvalidsetting', 'local_modoverrides', 'timeclose');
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
    #[\PHPUnit\Framework\Attributes\DataProvider('invalid_overrides_provider')]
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
            $this->expectExceptionMessage(get_string($error, 'local_modoverrides', $changes['idnumber'] ?? 'cutoffdate'));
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
            $this->assertStringContainsString(get_string('overridenotfound', 'local_modoverrides'), $e->getMessage());
        }

        $this->call(create_overrides::class, [$override]);
        try {
            $this->call(create_overrides::class, [$override]);
            $this->fail('The override already exists');
        } catch (\moodle_exception $e) {
            $message = get_string('overridemultiplerecordsexist', 'local_modoverrides');
            $this->assertStringContainsString($message, $e->getMessage());
        }

        unset($override['settings']);
        $this->call(delete_overrides::class, [$override]);
        $this->expectException(\moodle_exception::class);
        $this->call(delete_overrides::class, [$override]);
    }

    /**
     * Creates a lesson.
     *
     * @param array $options Module options.
     * @return \stdClass
     */
    private function create_lesson(array $options = []): \stdClass {
        global $CFG;
        require_once($CFG->dirroot . '/mod/lesson/locallib.php');
        return $this->getDataGenerator()->create_module('lesson', $options + [
            'course' => $this->course->id,
            'deadline' => $this->now,
        ]);
    }

    /**
     * Returns the settings of a lesson that apply to a user, with their overrides.
     *
     * @param \stdClass $lesson The lesson record.
     * @param int $userid The user id.
     * @return \lesson
     */
    private function get_effective_lesson(\stdClass $lesson, int $userid): \lesson {
        global $DB;
        $effective = new \lesson($DB->get_record('lesson', ['id' => $lesson->id], '*', MUST_EXIST));
        $effective->update_effective_access($userid);
        return $effective;
    }

    /**
     * Tests a lesson user override is created as the override page does, with its calendar event, and applies to the user.
     */
    public function test_create_lesson_user_override(): void {
        global $DB;
        $lesson = $this->create_lesson(['usepassword' => 1, 'password' => 'secret', 'maxattempts' => 1]);
        $sink = $this->redirectEvents();

        $result = $this->call(create_overrides::class, [[
            'courseid' => $this->course->id,
            'cmid' => $lesson->cmid,
            'userid' => $this->student->id,
            'settings' => self::settings(['deadline' => $this->now + DAYSECS, 'maxattempts' => 3, 'password' => '']),
        ]]);

        $override = $DB->get_record('lesson_overrides', ['id' => $result[0]['id']]);
        $this->assertEquals('lesson', $result[0]['modname']);
        $this->assertEquals($lesson->id, $override->lessonid);
        $this->assertEquals($this->student->id, $override->userid);
        $this->assertNull($override->groupid);
        $this->assertEquals($this->now + DAYSECS, $override->deadline);
        $this->assertEquals(3, $override->maxattempts);
        $this->assertSame('', $override->password);
        $this->assertNull($override->available);
        $this->assertNull($override->retake);
        $events = array_filter($sink->get_events(), fn($event): bool => $event instanceof \mod_lesson\event\user_override_created);
        $this->assertCount(1, $events);
        $this->assertTrue($DB->record_exists('event', [
            'modulename' => 'lesson',
            'instance' => $lesson->id,
            'userid' => $this->student->id,
            'timestart' => $this->now + DAYSECS,
        ]));

        $effective = $this->get_effective_lesson($lesson, (int) $this->student->id);
        $this->assertEquals($this->now + DAYSECS, $effective->deadline);
        $this->assertEquals(3, $effective->maxattempts);
        $this->assertEquals(0, $effective->usepassword);
    }

    /**
     * Tests a lesson group override is created with its event, and applies to the group members.
     */
    public function test_create_lesson_group_override(): void {
        global $DB;
        $lesson = $this->create_lesson();
        $sink = $this->redirectEvents();

        $result = $this->call(create_overrides::class, [[
            'courseid' => $this->course->id,
            'cmid' => $lesson->cmid,
            'groupid' => $this->group->id,
            'settings' => self::settings(['deadline' => $this->now + DAYSECS, 'retake' => 1]),
        ]]);

        $override = $DB->get_record('lesson_overrides', ['id' => $result[0]['id']]);
        $this->assertEquals($this->group->id, $override->groupid);
        $this->assertNull($override->userid);
        $events = array_filter($sink->get_events(), fn($event): bool => $event instanceof \mod_lesson\event\group_override_created);
        $this->assertCount(1, $events);
        $this->assertTrue($DB->record_exists('event', [
            'modulename' => 'lesson',
            'instance' => $lesson->id,
            'groupid' => $this->group->id,
            'timestart' => $this->now + DAYSECS,
        ]));

        $effective = $this->get_effective_lesson($lesson, (int) $this->student->id);
        $this->assertEquals($this->now + DAYSECS, $effective->deadline);
        $this->assertEquals(1, $effective->retake);
    }

    /**
     * Tests a lesson override update only changes the given settings, and a deletion removes the override and its event.
     */
    public function test_update_and_delete_lesson_override(): void {
        global $DB;
        $lesson = $this->create_lesson();
        $target = ['courseid' => $this->course->id, 'cmid' => $lesson->cmid, 'userid' => $this->student->id];
        $this->call(create_overrides::class, [
            $target + ['settings' => self::settings(['deadline' => $this->now + DAYSECS, 'timelimit' => HOURSECS])],
        ]);

        $result = $this->call(update_overrides::class, [$target + ['settings' => self::settings(['timelimit' => 0])]]);

        $override = $DB->get_record('lesson_overrides', ['id' => $result[0]['id']]);
        $this->assertEquals($this->now + DAYSECS, $override->deadline);
        $this->assertNull($override->timelimit);

        $this->call(delete_overrides::class, [$target]);

        $this->assertFalse($DB->record_exists('lesson_overrides', []));
        $this->assertFalse($DB->record_exists('event', ['modulename' => 'lesson', 'userid' => $this->student->id]));
    }

    /**
     * Data provider for {@see test_invalid_lesson_overrides}.
     *
     * @return array
     */
    public static function invalid_lesson_overrides_provider(): array {
        return [
            'Deadline before available' => [['available' => 2 * DAYSECS, 'deadline' => DAYSECS], 'closebeforeopen', 'lesson'],
            'Only the lesson values' => [['deadline' => 0], 'nooverridedata', 'lesson'],
            'Negative time limit' => [['timelimit' => -1], 'invalidtimelimit', 'local_modoverrides'],
            'Too many attempts' => [['maxattempts' => 11], 'wsinvalidvalue', 'local_modoverrides'],
            'Review not yes or no' => [['review' => 2], 'wsinvalidvalue', 'local_modoverrides'],
            'Retake not yes or no' => [['retake' => -1], 'wsinvalidvalue', 'local_modoverrides'],
            'Password too long' => [['password' => str_repeat('a', 33)], 'wsinvalidvalue', 'local_modoverrides'],
        ];
    }

    /**
     * Tests the lesson overrides are validated as the override form does, and with the values its fields can take.
     *
     * @param array $values The settings, with dates relative to now.
     * @param string $error The expected error string.
     * @param string $component The component of the error string.
     * @dataProvider invalid_lesson_overrides_provider
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('invalid_lesson_overrides_provider')]
    public function test_invalid_lesson_overrides(array $values, string $error, string $component): void {
        global $DB;
        $lesson = $this->create_lesson(['deadline' => 0]);
        foreach (['available', 'deadline'] as $date) {
            if (!empty($values[$date])) {
                $values[$date] += $this->now;
            }
        }

        try {
            $this->call(create_overrides::class, [[
                'courseid' => $this->course->id,
                'cmid' => $lesson->cmid,
                'userid' => $this->student->id,
                'settings' => self::settings($values),
            ]]);
            $this->fail('The override should be rejected');
        } catch (\moodle_exception $e) {
            $this->assertStringContainsString(get_string($error, $component, array_key_first($values)), $e->getMessage());
        }
        $this->assertFalse($DB->record_exists('lesson_overrides', []));
    }

    /**
     * Tests an assignment override can not have a due date after the extension of the user, or of a group member, as
     * the override form does (QA-02).
     */
    public function test_assign_override_after_extension(): void {
        $assign = $this->create_assign_with_extension($this->now + DAYSECS);
        $override = ['courseid' => $this->course->id, 'cmid' => $assign->cmid];
        $message = get_string('extensionnotafterduedate', 'assign');

        foreach (['userid' => $this->student->id, 'groupid' => $this->group->id] as $field => $id) {
            try {
                $this->call(create_overrides::class, [$override + [
                    $field => $id,
                    'settings' => self::settings(['duedate' => $this->now + 2 * DAYSECS]),
                ]]);
                $this->fail('The due date is after the extension');
            } catch (\moodle_exception $e) {
                $this->assertStringContainsString($message, $e->getMessage());
            }
        }

        $result = $this->call(create_overrides::class, [$override + [
            'groupid' => $this->group->id,
            'settings' => self::settings(['duedate' => $this->now + HOURSECS]),
        ]]);
        $this->assertCount(1, $result);
    }

    /**
     * Creates an assignment due now, with an extension for the student.
     *
     * @param int $extension The extension due date.
     * @return \stdClass The assignment record from the generator.
     */
    private function create_assign_with_extension(int $extension): \stdClass {
        global $CFG;
        require_once($CFG->dirroot . '/mod/assign/locallib.php');
        $assign = $this->getDataGenerator()->create_module('assign', ['course' => $this->course->id, 'duedate' => $this->now]);
        [$course, $cm] = get_course_and_cm_from_cmid($assign->cmid, 'assign');
        $instance = new \assign(\context_module::instance($cm->id), $cm, $course);
        $this->assertTrue($instance->save_user_extension($this->student->id, $extension));
        return $assign;
    }

    /**
     * Tests the override cache of the activity does not keep an override of a call that failed (QA-04).
     *
     * Saving the user override reads the group overrides of the user through the assignment cache, while the group
     * override of the same call is not committed yet.
     */
    public function test_cache_after_failed_call(): void {
        global $CFG;
        require_once($CFG->dirroot . '/mod/assign/locallib.php');
        $assign = $this->getDataGenerator()->create_module('assign', ['course' => $this->course->id, 'duedate' => $this->now]);
        $target = ['courseid' => $this->course->id, 'cmid' => $assign->cmid];

        try {
            $this->call(create_overrides::class, [
                $target + ['groupid' => $this->group->id, 'settings' => self::settings(['duedate' => $this->now + DAYSECS])],
                $target + ['userid' => $this->student->id, 'settings' => self::settings([
                    'duedate' => $this->now + 2 * DAYSECS,
                    'cutoffdate' => $this->now + DAYSECS,
                ])],
            ]);
            $this->fail('The user override is not valid');
        } catch (\moodle_exception $e) {
            $this->assertStringContainsString('overrides[1]', $e->getMessage());
        }

        // The cache loads a missing key from the database, where there is no override.
        $cache = \cache::make('mod_assign', 'overrides');
        $this->assertNull($cache->get("{$assign->id}_g_{$this->group->id}"));
        [$course, $cm] = get_course_and_cm_from_cmid($assign->cmid, 'assign');
        $instance = new \assign(\context_module::instance($cm->id), $cm, $course);
        $this->assertEquals($this->now, $instance->get_instance((int) $this->student->id)->duedate);
    }

    /**
     * Tests every error says which override failed, with the code of the original error (QA-05).
     */
    public function test_error_tells_position(): void {
        $forum = $this->create_forum();
        $override = [
            'courseid' => $this->course->id,
            'cmid' => $forum->cmid,
            'userid' => $this->student->id,
            'settings' => self::settings(['cutoffdate' => $this->now + DAYSECS]),
        ];

        try {
            $this->call(create_overrides::class, [$override, ['courseid' => -1] + $override]);
            $this->fail('The course does not exist');
        } catch (\moodle_exception $e) {
            $this->assertEquals('wsoverrideerror', $e->errorcode);
            $this->assertStringContainsString('overrides[1] (invalidrecord)', $e->getMessage());
        }
    }

    /**
     * Tests a call can not have more overrides than the limit, and nothing is saved (QA-06).
     */
    public function test_too_many_overrides(): void {
        global $DB;
        $forum = $this->create_forum();
        $override = [
            'courseid' => $this->course->id,
            'cmid' => $forum->cmid,
            'userid' => $this->student->id,
            'settings' => self::settings(['cutoffdate' => $this->now + DAYSECS]),
        ];

        try {
            $this->call(create_overrides::class, array_fill(0, override_function::MAX_OVERRIDES + 1, $override));
            $this->fail('There are too many overrides');
        } catch (\moodle_exception $e) {
            $this->assertEquals('wstoomanyoverrides', $e->errorcode);
        }
        $this->assertFalse($DB->record_exists(override_manager::TABLE, []));
    }

    /**
     * Tests inherit stops overriding a setting on update, is ignored on create, and an override can not be left without
     * settings (QA-07).
     */
    public function test_inherit(): void {
        global $DB;
        $forum = $this->create_forum();
        $quiz = $this->getDataGenerator()->create_module('quiz', ['course' => $this->course->id, 'timeclose' => $this->now]);
        $target = ['courseid' => $this->course->id, 'userid' => $this->student->id];
        $result = $this->call(create_overrides::class, [
            $target + ['cmid' => $forum->cmid, 'settings' => self::settings([
                'duedate' => $this->now + DAYSECS,
                'cutoffdate' => $this->now + 2 * DAYSECS,
            ])],
            $target + ['cmid' => $quiz->cmid, 'settings' => self::settings([
                'timeclose' => $this->now + DAYSECS,
                'attempts' => 'inherit',
            ])],
        ]);
        $this->assertNull($DB->get_field('quiz_overrides', 'attempts', ['id' => $result[1]['id']]));

        $this->call(update_overrides::class, [
            $target + ['cmid' => $forum->cmid, 'settings' => self::settings(['duedate' => 'inherit'])],
        ]);
        $dates = $DB->get_records_menu(override_manager::DATES_TABLE, ['overrideid' => $result[0]['id']], '', 'name, value');
        $this->assertEquals(['cutoffdate' => $this->now + 2 * DAYSECS], $dates);

        // The validation applies to the dates that result: the forum cut-off date, yesterday, can not be inherited before
        // a due date of the override.
        try {
            $this->call(update_overrides::class, [$target + ['cmid' => $forum->cmid, 'settings' => self::settings([
                'duedate' => $this->now + DAYSECS,
                'cutoffdate' => 'inherit',
            ])]]);
            $this->fail('The inherited cut-off date is before the due date');
        } catch (\moodle_exception $e) {
            $this->assertStringContainsString(get_string('cutoffdatevalidation', 'mod_forum'), $e->getMessage());
        }

        $this->expectException(\moodle_exception::class);
        $this->expectExceptionMessage(get_string('nooverridedata', 'local_modoverrides'));
        $this->call(update_overrides::class, [
            $target + ['cmid' => $forum->cmid, 'settings' => self::settings(['cutoffdate' => 'inherit'])],
        ]);
    }

    /**
     * Tests the overrides of an activity are returned with every setting, the inherited ones with the activity value,
     * and can be filtered by user or group (QA-03).
     */
    public function test_get_overrides(): void {
        $forum = $this->create_forum(['idnumber' => 'FORUM-1', 'duedate' => $this->now + HOURSECS]);
        $target = ['courseid' => $this->course->id, 'cmid' => $forum->cmid];
        $created = $this->call(create_overrides::class, [
            $target + ['userid' => $this->student->id, 'settings' => self::settings(['cutoffdate' => $this->now + DAYSECS])],
            $target + ['groupid' => $this->group->id, 'settings' => self::settings([
                'duedate' => $this->now + DAYSECS,
                'cutoffdate' => $this->now + 2 * DAYSECS,
            ])],
        ]);

        $result = external_api::clean_returnvalue(
            get_overrides::execute_returns(),
            get_overrides::execute((int) $this->course->id, 0, 'FORUM-1'),
        )['overrides'];

        $this->assertCount(2, $result);
        $this->assertEquals($created[0]['id'], $result[0]['id']);
        $this->assertEquals($this->student->id, $result[0]['userid']);
        $this->assertEquals(0, $result[0]['groupid']);
        $settings = array_column($result[0]['settings'], null, 'name');
        $this->assertEquals(['allowpostingfrom', 'duedate', 'cutoffdate'], array_keys($settings));
        $this->assertEquals(
            ['name' => 'cutoffdate', 'value' => $this->now + DAYSECS, 'inherited' => false],
            $settings['cutoffdate']
        );
        $this->assertEquals(['name' => 'duedate', 'value' => $this->now + HOURSECS, 'inherited' => true], $settings['duedate']);

        $result = get_overrides::execute((int) $this->course->id, (int) $forum->cmid, '', 0, (int) $this->group->id)['overrides'];
        $this->assertCount(1, $result);
        $this->assertEquals($created[1]['id'], $result[0]['id']);
        $result = get_overrides::execute((int) $this->course->id, (int) $forum->cmid, '', (int) $this->student->id)['overrides'];
        $this->assertCount(1, $result);
        $this->assertEquals($created[0]['id'], $result[0]['id']);
    }

    /**
     * Tests the quiz overrides can be read with the capability to view them, without the inherited quiz password, and
     * not without it.
     */
    public function test_get_overrides_capabilities(): void {
        $quiz = $this->getDataGenerator()->create_module('quiz', [
            'course' => $this->course->id,
            'timeclose' => $this->now,
            'password' => 'secret',
        ]);
        $this->call(create_overrides::class, [[
            'courseid' => $this->course->id,
            'cmid' => $quiz->cmid,
            'userid' => $this->student->id,
            'settings' => self::settings(['timeclose' => $this->now + DAYSECS]),
        ]]);
        $teacher = $this->getDataGenerator()->create_and_enrol($this->course, 'teacher');
        $this->setUser($teacher);

        $result = external_api::clean_returnvalue(
            get_overrides::execute_returns(),
            get_overrides::execute((int) $this->course->id, (int) $quiz->cmid),
        )['overrides'];
        $settings = array_column($result[0]['settings'], null, 'name');
        $this->assertNull($settings['password']['value']);
        $this->assertTrue($settings['password']['inherited']);

        $this->setUser($this->student);
        $this->expectException(\required_capability_exception::class);
        get_overrides::execute((int) $this->course->id, (int) $quiz->cmid);
    }

    /**
     * Tests the activities without overrides are rejected.
     */
    public function test_module_not_supported(): void {
        $page = $this->getDataGenerator()->create_module('page', ['course' => $this->course->id]);

        $this->expectException(\moodle_exception::class);
        $this->expectExceptionMessage(get_string('wsmodulenotsupported', 'local_modoverrides', 'page'));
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

        try {
            $this->call(create_overrides::class, [[
                'courseid' => $this->course->id,
                'cmid' => $quiz->cmid,
                'userid' => $this->student->id,
                'settings' => self::settings(['timeclose' => $this->now + DAYSECS]),
            ]]);
            $this->fail('The teacher can not manage the quiz overrides');
        } catch (\moodle_exception $e) {
            $this->assertEquals('wsoverrideerror', $e->errorcode);
            $this->assertStringContainsString('overrides[0] (nopermissions)', $e->getMessage());
        }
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
        $this->expectExceptionMessage(get_string('overrideinvalidgroup', 'local_modoverrides'));
        $this->call(create_overrides::class, [$override + ['groupid' => $this->group->id]]);
    }
}
