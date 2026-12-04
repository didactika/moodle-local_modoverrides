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

namespace local_modoverrides\backup;

use backup;
use backup_controller;
use local_modoverrides\local\override_manager;
use restore_controller;
use restore_dbops;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/backup/util/includes/backup_includes.php');
require_once($CFG->dirroot . '/backup/util/includes/restore_includes.php');

#[\PHPUnit\Framework\Attributes\CoversClass(\backup_local_modoverrides_plugin::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(\restore_local_modoverrides_plugin::class)]
/**
 * Tests for the backup and restore of the overrides.
 *
 * @package    local_modoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers \backup_local_modoverrides_plugin
 * @covers \restore_local_modoverrides_plugin
 */
final class backup_restore_test extends \advanced_testcase {
    /**
     * Backs up a course and restores it into a new course.
     *
     * @param \stdClass $course The course.
     * @param bool $users Whether to include users.
     * @return int The new course id.
     */
    private function backup_and_restore(\stdClass $course, bool $users): int {
        global $CFG, $USER;

        $CFG->backup_file_logger_level = backup::LOG_NONE;
        set_config('backup_general_users', (int) $users, 'backup');

        $bc = new backup_controller(
            backup::TYPE_1COURSE,
            $course->id,
            backup::FORMAT_MOODLE,
            backup::INTERACTIVE_NO,
            backup::MODE_GENERAL,
            $USER->id
        );
        $bc->execute_plan();
        $file = $bc->get_results()['backup_destination'];
        $file->extract_to_pathname(get_file_packer('application/vnd.moodle.backup'), $CFG->tempdir . '/backup/modoverrides');
        $bc->destroy();

        $newcourseid = restore_dbops::create_new_course($course->fullname, $course->shortname . '_2', $course->category);
        $rc = new restore_controller(
            'modoverrides',
            $newcourseid,
            backup::INTERACTIVE_NO,
            backup::MODE_GENERAL,
            $USER->id,
            backup::TARGET_NEW_COURSE
        );
        $this->assertTrue($rc->execute_precheck());
        $rc->execute_plan();
        $rc->destroy();

        return (int) $newcourseid;
    }

    /**
     * Creates a course with a forum, a user override and a group override.
     *
     * @return array The course and the group.
     */
    private function create_course_with_overrides(): array {
        $this->resetAfterTest();
        $this->setAdminUser();

        $course = $this->getDataGenerator()->create_course();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $group = $this->getDataGenerator()->create_group(['courseid' => $course->id, 'name' => 'Overridden']);
        $forum = $this->getDataGenerator()->create_module('forum', ['course' => $course->id]);

        $manager = new override_manager(get_fast_modinfo($course)->get_cm($forum->cmid));
        $manager->save_override(['userid' => $student->id, 'cutoffdate' => 2000000000]);
        $manager->save_override(['groupid' => $group->id, 'allowpostingfrom' => 1900000000, 'duedate' => 1950000000]);

        return [$course, $group];
    }

    /**
     * Returns the overrides of the only forum of a course.
     *
     * @param int $courseid The course id.
     * @return \stdClass[]
     */
    private function get_restored_overrides(int $courseid): array {
        $cm = get_fast_modinfo($courseid)->get_instances_of('forum');
        return override_manager::load_overrides((int) reset($cm)->id, ['allowpostingfrom', 'duedate', 'cutoffdate']);
    }

    /**
     * Tests both overrides are restored with users, mapped to the new group.
     */
    public function test_restore_with_users(): void {
        global $DB;
        [$course] = $this->create_course_with_overrides();

        $newcourseid = $this->backup_and_restore($course, true);

        $overrides = $this->get_restored_overrides($newcourseid);
        $this->assertCount(2, $overrides);
        $groupoverride = current(array_filter($overrides, fn($override): bool => !empty($override->groupid)));
        $newgroupid = $DB->get_field('groups', 'id', ['courseid' => $newcourseid, 'name' => 'Overridden']);
        $this->assertEquals($newgroupid, $groupoverride->groupid);
        $this->assertEquals(1900000000, $groupoverride->allowpostingfrom);
        $this->assertEquals(1950000000, $groupoverride->duedate);
    }

    /**
     * Tests only the group override is restored without users.
     */
    public function test_restore_without_users(): void {
        [$course] = $this->create_course_with_overrides();

        $newcourseid = $this->backup_and_restore($course, false);

        $overrides = $this->get_restored_overrides($newcourseid);
        $this->assertCount(1, $overrides);
        $this->assertNotEmpty(reset($overrides)->groupid);
    }
}
