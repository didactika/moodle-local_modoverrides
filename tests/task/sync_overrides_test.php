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

namespace local_modoverrides\task;

use local_modoverrides\local\override_manager;
use local_modoverrides\local\roles;

/**
 * Tests for the scheduled task.
 *
 * @package    local_modoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers \local_modoverrides\task\sync_overrides
 */
#[\PHPUnit\Framework\Attributes\CoversClass(\local_modoverrides\task\sync_overrides::class)]
final class sync_overrides_test extends \advanced_testcase {
    /** @var int Fixed current time. */
    private const NOW = 1800000000;

    /**
     * Tests only forums with a date in the period are selected.
     */
    public function test_get_cmids_to_sync(): void {
        $this->resetAfterTest();
        $this->mock_clock_with_frozen(self::NOW);
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $soon = $this->getDataGenerator()->create_module('forum', ['course' => $course->id]);
        $later = $this->getDataGenerator()->create_module('forum', ['course' => $course->id]);
        $modinfo = get_fast_modinfo($course);
        (new override_manager($modinfo->get_cm($soon->cmid)))->save_override(
            ['userid' => $student->id, 'allowpostingfrom' => self::NOW + MINSECS]
        );
        (new override_manager($modinfo->get_cm($later->cmid)))->save_override(
            ['userid' => $student->id, 'allowpostingfrom' => self::NOW + DAYSECS]
        );

        $cmids = (new sync_overrides())->get_cmids_to_sync(self::NOW, self::NOW + HOURSECS);

        $this->assertSame([(int) $soon->cmid], $cmids);
    }

    /**
     * Tests the task extends posting for a user once the start date is reached.
     */
    public function test_execute_extends_user(): void {
        $this->resetAfterTest();
        $clock = $this->mock_clock_with_frozen(self::NOW);
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $forum = $this->getDataGenerator()->create_module('forum', ['course' => $course->id, 'cutoffdate' => self::NOW - DAYSECS]);
        $context = \context_module::instance($forum->cmid);
        (new override_manager(get_fast_modinfo($course)->get_cm($forum->cmid)))->save_override(
            ['userid' => $student->id, 'allowpostingfrom' => self::NOW + MINSECS, 'cutoffdate' => 0]
        );
        $this->assertFalse(user_has_role_assignment($student->id, roles::get_extended_roleid(), $context->id));

        set_config(sync_overrides::LAST_SYNC_CONFIG, self::NOW, 'local_modoverrides');
        $clock->bump(MINSECS);
        (new sync_overrides())->execute();

        $this->assertTrue(user_has_role_assignment($student->id, roles::get_extended_roleid(), $context->id));
        $this->assertEquals(self::NOW + MINSECS, get_config('local_modoverrides', sync_overrides::LAST_SYNC_CONFIG));
    }

    /**
     * Tests a cut-off date equal to the time of a run is handled by the next run.
     *
     * The extension only ends the second after its cut-off date, so the run at that very second keeps the role and the
     * next run, which starts from that second, must remove it.
     */
    public function test_cutoff_at_run_time_is_handled_by_next_run(): void {
        $this->resetAfterTest();
        $clock = $this->mock_clock_with_frozen(self::NOW);
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $forum = $this->getDataGenerator()->create_module('forum', ['course' => $course->id, 'cutoffdate' => self::NOW - DAYSECS]);
        $context = \context_module::instance($forum->cmid);
        (new override_manager(get_fast_modinfo($course)->get_cm($forum->cmid)))->save_override(
            ['userid' => $student->id, 'cutoffdate' => self::NOW + MINSECS]
        );
        set_config(sync_overrides::LAST_SYNC_CONFIG, self::NOW, 'local_modoverrides');

        $clock->bump(MINSECS);
        (new sync_overrides())->execute();
        $this->assertTrue(user_has_role_assignment($student->id, roles::get_extended_roleid(), $context->id));

        $clock->bump(MINSECS);
        (new sync_overrides())->execute();
        $this->assertFalse(user_has_role_assignment($student->id, roles::get_extended_roleid(), $context->id));
    }
}
