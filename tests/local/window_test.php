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

namespace local_activityoverrides\local;

/**
 * Tests for the posting window calculation.
 *
 * @package    local_activityoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers \local_activityoverrides\local\window
 */
final class window_test extends \basic_testcase {
    /**
     * Builds an override record.
     *
     * @param int|null $from Allow posting from.
     * @param int|null $until Cut-off date.
     * @return \stdClass
     */
    private static function override(?int $from, ?int $until): \stdClass {
        return (object) ['allowpostingfrom' => $from, 'cutoffdate' => $until];
    }

    /**
     * Data provider for {@see test_resolve}.
     *
     * @return array
     */
    public static function resolve_provider(): array {
        return [
            'No overrides' => [500, null, [], null],
            'User override inherits the forum cut-off' => [
                500,
                self::override(100, null),
                [],
                ['from' => 100, 'due' => 0, 'until' => 500],
            ],
            'User override wins over groups' => [
                500,
                self::override(100, 900),
                [self::override(50, 2000)],
                ['from' => 100, 'due' => 0, 'until' => 900],
            ],
            'Unset user fields are taken from groups' => [
                500,
                self::override(100, null),
                [self::override(50, 2000)],
                ['from' => 100, 'due' => 0, 'until' => 2000],
            ],
            'Earliest start and latest cut-off of the groups' => [
                500,
                null,
                [self::override(300, 800), self::override(200, 1200), self::override(400, null)],
                ['from' => 200, 'due' => 0, 'until' => 1200],
            ],
            'An empty group start counts as 0 and wins' => [
                500,
                null,
                [self::override(null, 900), self::override(500, 2000)],
                ['from' => 0, 'due' => 0, 'until' => 2000],
            ],
            'A group cut-off of zero means no limit and wins' => [
                500,
                null,
                [self::override(null, 800), self::override(null, 0)],
                ['from' => 0, 'due' => 0, 'until' => 0],
            ],
        ];
    }

    /**
     * Tests the resolution of the posting window.
     *
     * @param int $forumcutoff Forum cut-off date.
     * @param \stdClass|null $useroverride User override.
     * @param array $groupoverrides Group overrides.
     * @param array|null $expected Expected window.
     * @dataProvider resolve_provider
     */
    public function test_resolve(int $forumcutoff, ?\stdClass $useroverride, array $groupoverrides, ?array $expected): void {
        $this->assertSame($expected, window::resolve($forumcutoff, $useroverride, $groupoverrides));
    }

    /**
     * Data provider for {@see test_resolve_due_date}.
     *
     * @return array
     */
    public static function resolve_due_date_provider(): array {
        return [
            'Inherits the forum due date' => [700, (object) ['cutoffdate' => 900], [], 700],
            'User due date wins over groups' => [700, (object) ['duedate' => 800], [(object) ['duedate' => 1500]], 800],
            'User override without due date takes it from groups' => [
                700,
                (object) ['duedate' => null],
                [(object) ['duedate' => 1500]],
                1500,
            ],
            'Latest due date of the groups' => [700, null, [(object) ['duedate' => 1200], (object) ['duedate' => 1500]], 1500],
            'A group due date of zero means no due date and wins' => [
                700,
                null,
                [(object) ['duedate' => 1200], (object) ['duedate' => 0]],
                0,
            ],
            'A user due date of zero means no due date' => [700, (object) ['duedate' => 0], [], 0],
        ];
    }

    /**
     * Tests the resolution of the due date.
     *
     * @param int $forumduedate Forum due date.
     * @param \stdClass|null $useroverride User override.
     * @param array $groupoverrides Group overrides.
     * @param int $expected Expected due date.
     * @dataProvider resolve_due_date_provider
     */
    public function test_resolve_due_date(int $forumduedate, ?\stdClass $useroverride, array $groupoverrides, int $expected): void {
        $this->assertSame($expected, window::resolve(2000, $useroverride, $groupoverrides, $forumduedate)['due']);
    }

    /**
     * Data provider for {@see test_is_extended}.
     *
     * @return array
     */
    public static function is_extended_provider(): array {
        $window = ['from' => 600, 'due' => 0, 'until' => 1000];
        return [
            'No window' => [500, null, 700, false],
            'Forum without cut-off date' => [0, $window, 700, false],
            'Forum still open' => [500, ['from' => 0, 'due' => 0, 'until' => 1000], 500, false],
            'Before the start' => [500, $window, 599, false],
            'At the start' => [500, $window, 600, true],
            'At the cut-off' => [500, $window, 1000, true],
            'After the cut-off' => [500, $window, 1001, false],
            'No limit' => [500, ['from' => 0, 'due' => 0, 'until' => 0], 99999, true],
        ];
    }

    /**
     * Tests whether a window extends posting at a given time.
     *
     * @dataProvider is_extended_provider
     * @param int $forumcutoff Forum cut-off date.
     * @param array|null $window The window.
     * @param int $now The time.
     * @param bool $expected Expected result.
     */
    public function test_is_extended(int $forumcutoff, ?array $window, int $now, bool $expected): void {
        $this->assertSame($expected, window::is_extended($forumcutoff, $window, $now));
    }
}
