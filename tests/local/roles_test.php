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

#[\PHPUnit\Framework\Attributes\CoversClass(\local_modoverrides\local\roles::class)]
/**
 * Tests for the role created by the plugin.
 *
 * @package    local_modoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_modoverrides\local\roles
 */
final class roles_test extends \advanced_testcase {
    /**
     * Tests the role exists after install, with the capability of each supported module and no assignable context levels.
     */
    public function test_role_created_with_capability(): void {
        $this->resetAfterTest();

        $roleid = roles::get_extended_roleid();
        $this->assertGreaterThan(0, $roleid);

        $capabilities = role_context_capabilities($roleid, \context_system::instance());
        $this->assertEquals(CAP_ALLOW, $capabilities['mod/forum:canoverridecutoff']);
        $this->assertEquals(CAP_ALLOW, $capabilities['mod/workshop:ignoredeadlines']);
        $this->assertEmpty(get_role_contextlevels($roleid));
    }

    /**
     * Tests deleting the role only removes the plugin assignments and keeps every other role assignment.
     */
    public function test_delete_keeps_other_role_assignments(): void {
        global $DB;
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $forum = $this->getDataGenerator()->create_module('forum', ['course' => $course->id]);
        $forumcontext = \context_module::instance($forum->cmid);
        role_assign(roles::get_extended_roleid(), $student->id, $forumcontext->id, roles::COMPONENT);
        $before = $DB->count_records('role_assignments');

        roles::delete();

        $this->assertEquals($before - 1, $DB->count_records('role_assignments'));
        $this->assertTrue(user_has_role_assignment($student->id, $DB->get_field('role', 'id', ['shortname' => 'student'])));
        $this->assertFalse($DB->record_exists('role', ['shortname' => roles::EXTENDED_SHORTNAME]));
    }

    /**
     * Tests creating the role again reuses the existing one.
     */
    public function test_create_is_idempotent(): void {
        $this->resetAfterTest();
        $roleid = roles::get_extended_roleid();

        roles::create();

        $this->assertSame($roleid, roles::get_extended_roleid());
    }
}
