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

/**
 * Tests the check of the activities the override pages are opened for (QA-01).
 *
 * @package    local_modoverrides
 * @category   test
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_modoverrides\local\adapters
 */
#[\PHPUnit\Framework\Attributes\CoversClass(\local_modoverrides\local\adapters::class)]
final class adapters_test extends \advanced_testcase {
    /**
     * Data provider for {@see test_require_supported}.
     *
     * @return array
     */
    public static function require_supported_provider(): array {
        return [
            'Forum, with overrides of the plugin' => ['forum', null, null],
            'Workshop, with overrides of the plugin' => ['workshop', null, null],
            'Quiz, sent to its own page' => ['quiz', 'redirecterrordetected', 'error'],
            'Assignment, sent to its own page' => ['assign', 'redirecterrordetected', 'error'],
            'Lesson, sent to its own page' => ['lesson', 'redirecterrordetected', 'error'],
            'Page, without overrides' => ['page', 'activitynotsupported', 'local_modoverrides'],
        ];
    }

    /**
     * Tests the pages go on for the supported activities, send the ones with core overrides to their own page and give
     * the others a clear error, instead of a coding error.
     *
     * @param string $modname The module.
     * @param string|null $errorcode The expected error code, or null if the page goes on. A redirect is an error in tests.
     * @param string|null $component The component of the error string.
     * @dataProvider require_supported_provider
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('require_supported_provider')]
    public function test_require_supported(string $modname, ?string $errorcode, ?string $component): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();
        $module = $this->getDataGenerator()->create_module($modname, ['course' => $course->id]);
        $cm = get_fast_modinfo($course)->get_cm($module->cmid);

        if ($errorcode) {
            $this->expectException(\moodle_exception::class);
            $this->expectExceptionMessage(get_string($errorcode, $component));
        }
        adapters::require_supported($cm, 'overrides.php', ['cmid' => $cm->id, 'mode' => 'user']);
        $this->assertNull($errorcode);
    }
}
