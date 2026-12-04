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

namespace local_modoverrides\privacy;

use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;
use core_privacy\tests\provider_testcase;
use local_modoverrides\local\override_manager;

/**
 * Tests for the privacy provider.
 *
 * @package    local_modoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers \local_modoverrides\privacy\provider
 */
#[\PHPUnit\Framework\Attributes\CoversClass(\local_modoverrides\privacy\provider::class)]
final class provider_test extends provider_testcase {
    /** @var \stdClass The student with an override. */
    private \stdClass $student;

    /** @var \stdClass The other student with an override. */
    private \stdClass $other;

    /** @var \context_module The forum context. */
    private \context_module $context;

    #[\Override]
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        $this->setAdminUser();

        $course = $this->getDataGenerator()->create_course();
        $this->student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $this->other = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $group = $this->getDataGenerator()->create_group(['courseid' => $course->id]);
        $forum = $this->getDataGenerator()->create_module('forum', ['course' => $course->id]);
        $this->context = \context_module::instance($forum->cmid);

        $manager = new override_manager(get_fast_modinfo($course)->get_cm($forum->cmid));
        $manager->save_override(['userid' => $this->student->id, 'cutoffdate' => 2000000000]);
        $manager->save_override(['userid' => $this->other->id, 'cutoffdate' => 2000000000]);
        $manager->save_override(['groupid' => $group->id, 'cutoffdate' => 2000000000]);
    }

    /**
     * Tests the contexts and users found.
     */
    public function test_get_contexts_and_users(): void {
        $this->assertEquals([$this->context->id], provider::get_contexts_for_userid((int) $this->student->id)->get_contextids());

        $userlist = new userlist($this->context, 'local_modoverrides');
        provider::get_users_in_context($userlist);
        $this->assertEqualsCanonicalizing([$this->student->id, $this->other->id], $userlist->get_userids());
    }

    /**
     * Tests the export of the user data.
     */
    public function test_export_user_data(): void {
        $contextlist = new approved_contextlist($this->student, 'local_modoverrides', [$this->context->id]);

        provider::export_user_data($contextlist);

        $data = writer::with_context($this->context)->get_data([get_string('pluginname', 'local_modoverrides')]);
        $this->assertNotEmpty($data->cutoffdate);
        $this->assertObjectNotHasProperty('allowpostingfrom', $data);
        $this->assertObjectNotHasProperty('duedate', $data);
    }

    /**
     * Tests a due date and a cut-off date of 0 are exported as no due date and no limit, not as dates.
     */
    public function test_export_user_data_without_limit(): void {
        global $DB;
        $overrideid = $DB->get_field(override_manager::TABLE, 'id', ['userid' => $this->student->id]);
        $DB->set_field(override_manager::DATES_TABLE, 'value', 0, ['overrideid' => $overrideid, 'name' => 'cutoffdate']);
        $DB->insert_record(override_manager::DATES_TABLE, ['overrideid' => $overrideid, 'name' => 'duedate', 'value' => 0]);
        $contextlist = new approved_contextlist($this->student, 'local_modoverrides', [$this->context->id]);

        provider::export_user_data($contextlist);

        $data = writer::with_context($this->context)->get_data([get_string('pluginname', 'local_modoverrides')]);
        $this->assertSame(get_string('nocutoffdate', 'local_modoverrides'), $data->cutoffdate);
        $this->assertSame(get_string('noduedate', 'local_modoverrides'), $data->duedate);
    }

    /**
     * Tests deleting the data of one user keeps the others.
     */
    public function test_delete_data_for_user(): void {
        global $DB;
        $contextlist = new approved_contextlist($this->student, 'local_modoverrides', [$this->context->id]);

        provider::delete_data_for_user($contextlist);

        $this->assertFalse($DB->record_exists(override_manager::TABLE, ['userid' => $this->student->id]));
        $this->assertTrue($DB->record_exists(override_manager::TABLE, ['userid' => $this->other->id]));
    }

    /**
     * Tests deleting the data of a list of users.
     */
    public function test_delete_data_for_users(): void {
        global $DB;
        $userlist = new approved_userlist($this->context, 'local_modoverrides', [$this->other->id]);

        provider::delete_data_for_users($userlist);

        $this->assertFalse($DB->record_exists(override_manager::TABLE, ['userid' => $this->other->id]));
        $this->assertTrue($DB->record_exists(override_manager::TABLE, ['userid' => $this->student->id]));
    }

    /**
     * Tests deleting the data of all users keeps the group overrides.
     */
    public function test_delete_data_for_all_users_in_context(): void {
        global $DB;

        provider::delete_data_for_all_users_in_context($this->context);

        $this->assertEquals(1, $DB->count_records(override_manager::TABLE));
        $this->assertFalse($DB->record_exists_select(override_manager::TABLE, 'userid IS NOT NULL'));
    }
}
