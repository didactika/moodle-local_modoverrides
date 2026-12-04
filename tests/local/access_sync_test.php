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

#[\PHPUnit\Framework\Attributes\CoversClass(\local_modoverrides\local\access_sync::class)]
/**
 * Tests for the role synchronisation.
 *
 * @package    local_modoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers \local_modoverrides\local\access_sync
 */
final class access_sync_test extends \advanced_testcase {
    /** @var int Current time, the forum checks its cut-off date against the real time. */
    private int $now;

    /** @var \stdClass The course. */
    private \stdClass $course;

    /** @var \stdClass The forum. */
    private \stdClass $forum;

    /** @var \context_module The forum context. */
    private \context_module $context;

    #[\Override]
    protected function setUp(): void {
        global $CFG;
        parent::setUp();
        require_once($CFG->dirroot . '/mod/forum/lib.php');

        $this->resetAfterTest();
        $this->now = time();
        $this->mock_clock_with_frozen($this->now);

        $this->course = $this->getDataGenerator()->create_course();
        $this->forum = $this->getDataGenerator()->create_module('forum', [
            'course' => $this->course->id,
            'cutoffdate' => $this->now - DAYSECS,
        ]);
        $this->context = \context_module::instance($this->forum->cmid);
    }

    /**
     * Inserts an override, without applying it.
     *
     * @param array $data The user or group id and the dates.
     */
    private function add_override(array $data): void {
        global $DB;
        $record = array_intersect_key($data, array_flip(['userid', 'groupid']));
        $id = $DB->insert_record(override_manager::TABLE, ['cmid' => $this->forum->cmid] + $record);
        foreach (array_diff_key($data, $record) as $name => $value) {
            if ($value !== null) {
                $DB->insert_record(override_manager::DATES_TABLE, ['overrideid' => $id, 'name' => $name, 'value' => $value]);
            }
        }
    }

    /**
     * Returns the plugin roles a user has in the forum.
     *
     * @param int $userid The user id.
     * @return array
     */
    private function get_plugin_roleids(int $userid): array {
        global $DB;
        $params = ['contextid' => $this->context->id, 'userid' => $userid, 'component' => roles::COMPONENT];
        return array_map('intval', $DB->get_fieldset('role_assignments', 'roleid', $params));
    }

    /**
     * Returns whether a user can start a discussion in the forum.
     *
     * @param \stdClass $user The user.
     * @return bool
     */
    private function can_post(\stdClass $user): bool {
        global $DB;
        $this->setUser($user);
        $forum = $DB->get_record('forum', ['id' => $this->forum->id]);
        $cm = get_coursemodule_from_id('forum', $this->forum->cmid);
        return forum_user_can_post_discussion($forum, null, -1, $cm, $this->context);
    }

    /**
     * Tests a user override extends posting after the forum cut-off date.
     */
    public function test_user_override_extends_posting(): void {
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $this->assertFalse($this->can_post($student));

        $this->add_override(['userid' => $student->id, 'cutoffdate' => $this->now + DAYSECS]);
        access_sync::sync_cm($this->forum->cmid);

        $this->assertSame([roles::get_extended_roleid()], $this->get_plugin_roleids((int) $student->id));
        $this->assertTrue($this->can_post($student));
    }

    /**
     * Tests a cut-off date of zero extends posting forever.
     */
    public function test_zero_cutoff_extends_forever(): void {
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');

        $this->add_override(['userid' => $student->id, 'cutoffdate' => 0]);
        access_sync::sync_cm($this->forum->cmid);

        $this->assertTrue($this->can_post($student));
    }

    /**
     * Tests a future start date only extends posting once it is reached.
     */
    public function test_future_start_extends_when_reached(): void {
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');

        $this->add_override(['userid' => $student->id, 'allowpostingfrom' => $this->now + HOURSECS, 'cutoffdate' => 0]);
        access_sync::sync_cm($this->forum->cmid);
        $this->assertSame([], $this->get_plugin_roleids((int) $student->id));
        $this->assertFalse($this->can_post($student));

        $this->mock_clock_with_frozen($this->now + HOURSECS);
        access_sync::sync_cm($this->forum->cmid);
        $this->assertSame([roles::get_extended_roleid()], $this->get_plugin_roleids((int) $student->id));
        $this->assertTrue($this->can_post($student));
    }

    /**
     * Tests an override never restricts posting while the forum is still open.
     */
    public function test_open_forum_is_not_restricted(): void {
        global $DB;
        $DB->set_field('forum', 'cutoffdate', 0, ['id' => $this->forum->id]);
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');

        $this->add_override(['userid' => $student->id, 'allowpostingfrom' => $this->now + HOURSECS]);
        access_sync::sync_cm($this->forum->cmid);

        $this->assertSame([], $this->get_plugin_roleids((int) $student->id));
        $this->assertTrue($this->can_post($student));
    }

    /**
     * Tests group overrides apply to members only and never to teachers.
     */
    public function test_group_override_skips_teachers_and_non_members(): void {
        $group = $this->getDataGenerator()->create_group(['courseid' => $this->course->id]);
        $member = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $other = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $teacher = $this->getDataGenerator()->create_and_enrol($this->course, 'teacher');
        $this->getDataGenerator()->create_group_member(['groupid' => $group->id, 'userid' => $member->id]);
        $this->getDataGenerator()->create_group_member(['groupid' => $group->id, 'userid' => $teacher->id]);

        $this->add_override(['groupid' => $group->id, 'cutoffdate' => $this->now + DAYSECS]);
        access_sync::sync_cm($this->forum->cmid);

        $this->assertSame([roles::get_extended_roleid()], $this->get_plugin_roleids((int) $member->id));
        $this->assertSame([], $this->get_plugin_roleids((int) $other->id));
        $this->assertSame([], $this->get_plugin_roleids((int) $teacher->id));
        $this->assertTrue($this->can_post($teacher));
    }

    /**
     * Tests many users of a group are synchronised at once, with the teachers among them still exempt.
     */
    public function test_sync_many_users(): void {
        $group = $this->getDataGenerator()->create_group(['courseid' => $this->course->id]);
        $this->add_override(['groupid' => $group->id, 'cutoffdate' => $this->now + DAYSECS]);
        $students = [];
        for ($i = 0; $i < 25; $i++) {
            $students[] = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        }
        $teacher = $this->getDataGenerator()->create_and_enrol($this->course, 'editingteacher');
        $outsider = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        foreach ([...$students, $teacher] as $user) {
            // Added without the group hooks, so the users are only synchronised below.
            $this->getDataGenerator()->create_group_member(['groupid' => $group->id, 'userid' => $user->id]);
        }

        access_sync::sync_users((int) $this->forum->cmid, array_map(
            fn(\stdClass $user): int => (int) $user->id,
            [...$students, $teacher, $outsider]
        ));

        foreach ($students as $student) {
            $this->assertSame([roles::get_extended_roleid()], $this->get_plugin_roleids((int) $student->id));
        }
        $this->assertSame([], $this->get_plugin_roleids((int) $teacher->id));
        $this->assertSame([], $this->get_plugin_roleids((int) $outsider->id));
    }

    /**
     * Tests checking a user only applies their own overrides and those of their groups, among many of the activity.
     */
    public function test_check_current_user_among_many_overrides(): void {
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $group = $this->getDataGenerator()->create_group(['courseid' => $this->course->id]);
        $this->getDataGenerator()->create_group_member(['groupid' => $group->id, 'userid' => $student->id]);
        for ($i = 0; $i < 5; $i++) {
            $other = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
            $this->add_override(['userid' => $other->id, 'cutoffdate' => $this->now - HOURSECS]);
        }
        $this->add_override(['groupid' => $group->id, 'cutoffdate' => $this->now + DAYSECS]);
        $this->add_override(['userid' => $student->id, 'allowpostingfrom' => $this->now - HOURSECS]);

        $this->setUser($student);
        $result = access_sync::check_current_user(get_fast_modinfo($this->course)->get_cm($this->forum->cmid));

        $this->assertTrue($result['extended']);
        $this->assertSame($this->now - HOURSECS, $result['window']['allowpostingfrom']);
        $this->assertSame($this->now + DAYSECS, $result['window']['cutoffdate']);
    }

    /**
     * Tests roles are removed when the override no longer exists.
     */
    public function test_roles_removed_without_override(): void {
        global $DB;
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $this->add_override(['userid' => $student->id, 'cutoffdate' => $this->now + DAYSECS]);
        access_sync::sync_cm($this->forum->cmid);

        $DB->delete_records('local_modoverrides', ['cmid' => $this->forum->cmid]);
        access_sync::sync_cm($this->forum->cmid);

        $this->assertSame([], $this->get_plugin_roleids((int) $student->id));
        $this->assertFalse($this->can_post($student));
    }

    /**
     * Tests an unenrolled user does not get the role back, neither from the forum sync nor when they are checked.
     */
    public function test_unenrolled_user_does_not_get_role_back(): void {
        global $DB;
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $this->add_override(['userid' => $student->id, 'cutoffdate' => $this->now + DAYSECS]);
        access_sync::sync_cm($this->forum->cmid);
        $this->assertSame([roles::get_extended_roleid()], $this->get_plugin_roleids((int) $student->id));

        $instance = $DB->get_record('enrol', ['courseid' => $this->course->id, 'enrol' => 'manual'], '*', MUST_EXIST);
        enrol_get_plugin('manual')->unenrol_user($instance, $student->id);
        access_sync::sync_cm($this->forum->cmid);
        $this->assertSame([], $this->get_plugin_roleids((int) $student->id));

        $this->setUser($student);
        $this->assertNull(access_sync::check_current_user(get_fast_modinfo($this->course)->get_cm($this->forum->cmid)));
        $this->assertSame([], $this->get_plugin_roleids((int) $student->id));
    }

    /**
     * Tests checking the current user in a forum without overrides only runs one query.
     */
    public function test_check_current_user_without_overrides(): void {
        global $DB;
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $this->setUser($student);
        $cm = get_fast_modinfo($this->course)->get_cm($this->forum->cmid);

        // Loads the table metadata first, Moodle caches it and it is not part of the check.
        $DB->get_columns('local_modoverrides');
        $reads = $DB->perf_get_reads();
        $this->assertNull(access_sync::check_current_user($cm));
        $this->assertSame(1, $DB->perf_get_reads() - $reads);
    }
}
