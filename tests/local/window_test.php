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

namespace local_modoverrides\local;

/**
 * Tests for the resolution of the dates of a user, with the forum dates.
 *
 * @package    local_modoverrides
 * @category   test
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers \local_modoverrides\local\window
 */
#[\PHPUnit\Framework\Attributes\CoversClass(\local_modoverrides\local\window::class)]
final class window_test extends \basic_testcase {
    /**
     * Builds an override record with the forum dates, null where it does not set them.
     *
     * @param int|null $from Allow posting from.
     * @param int|null $until Cut-off date.
     * @param int|null $due Due date.
     * @return \stdClass
     */
    private static function override(?int $from, ?int $until, ?int $due = null): \stdClass {
        return (object) ['allowpostingfrom' => $from, 'duedate' => $due, 'cutoffdate' => $until];
    }

    /**
     * Resolves the dates with the forum adapter.
     *
     * @param int $forumcutoff Forum cut-off date.
     * @param int $forumduedate Forum due date.
     * @param \stdClass|null $useroverride User override.
     * @param array $groupoverrides Group overrides.
     * @return array|null
     */
    private static function resolve(int $forumcutoff, int $forumduedate, ?\stdClass $useroverride, array $groupoverrides): ?array {
        $adapter = adapters::get('forum');
        $defaults = $adapter->get_defaults((object) ['duedate' => $forumduedate, 'cutoffdate' => $forumcutoff]);
        return window::resolve($adapter->get_settings(), $defaults, $useroverride, $groupoverrides);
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
                ['allowpostingfrom' => 100, 'duedate' => 0, 'cutoffdate' => 500],
            ],
            'User override wins over groups' => [
                500,
                self::override(100, 900),
                [self::override(50, 2000)],
                ['allowpostingfrom' => 100, 'duedate' => 0, 'cutoffdate' => 900],
            ],
            'Unset user fields are taken from groups' => [
                500,
                self::override(100, null),
                [self::override(50, 2000)],
                ['allowpostingfrom' => 100, 'duedate' => 0, 'cutoffdate' => 2000],
            ],
            'Earliest start and latest cut-off of the groups' => [
                500,
                null,
                [self::override(300, 800), self::override(200, 1200), self::override(400, null)],
                ['allowpostingfrom' => 200, 'duedate' => 0, 'cutoffdate' => 1200],
            ],
            'An empty group start counts as 0 and wins' => [
                500,
                null,
                [self::override(null, 900), self::override(500, 2000)],
                ['allowpostingfrom' => 0, 'duedate' => 0, 'cutoffdate' => 2000],
            ],
            'A group cut-off of zero means no limit and wins' => [
                500,
                null,
                [self::override(null, 800), self::override(null, 0)],
                ['allowpostingfrom' => 0, 'duedate' => 0, 'cutoffdate' => 0],
            ],
        ];
    }

    /**
     * Tests the resolution of the posting dates.
     *
     * @param int $forumcutoff Forum cut-off date.
     * @param \stdClass|null $useroverride User override.
     * @param array $groupoverrides Group overrides.
     * @param array|null $expected Expected dates.
     * @dataProvider resolve_provider
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('resolve_provider')]
    public function test_resolve(int $forumcutoff, ?\stdClass $useroverride, array $groupoverrides, ?array $expected): void {
        $this->assertSame($expected, self::resolve($forumcutoff, 0, $useroverride, $groupoverrides));
    }

    /**
     * Data provider for {@see test_resolve_due_date}.
     *
     * @return array
     */
    public static function resolve_due_date_provider(): array {
        return [
            'Inherits the forum due date' => [700, self::override(null, 900), [], 700],
            'User due date wins over groups' => [700, self::override(null, null, 800), [self::override(null, null, 1500)], 800],
            'User override without due date takes it from groups' => [
                700,
                self::override(null, 900),
                [self::override(null, null, 1500)],
                1500,
            ],
            'Latest due date of the groups' => [
                700,
                null,
                [self::override(null, null, 1200), self::override(null, null, 1500)],
                1500,
            ],
            'A group due date of zero means no due date and wins' => [
                700,
                null,
                [self::override(null, null, 1200), self::override(null, null, 0)],
                0,
            ],
            'A user due date of zero means no due date' => [700, self::override(null, null, 0), [], 0],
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
    #[\PHPUnit\Framework\Attributes\DataProvider('resolve_due_date_provider')]
    public function test_resolve_due_date(int $forumduedate, ?\stdClass $useroverride, array $groupoverrides, int $expected): void {
        $this->assertSame($expected, self::resolve(2000, $forumduedate, $useroverride, $groupoverrides)['duedate']);
    }

    /**
     * Tests an empty group start counts as the activity start, which is not always 0.
     */
    public function test_empty_group_start_counts_as_activity_start(): void {
        $adapter = adapters::get('workshop');
        $defaults = ['submissionstart' => 300, 'submissionend' => 900, 'assessmentstart' => 0, 'assessmentend' => 0];
        $groups = [(object) ['submissionstart' => null, 'submissionend' => 1200], (object) ['submissionstart' => 500]];

        $window = window::resolve($adapter->get_settings(), $defaults, null, $groups);

        $this->assertSame(300, $window['submissionstart']);
        $this->assertSame(1200, $window['submissionend']);
    }
}
