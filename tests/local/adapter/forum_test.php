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

namespace local_modoverrides\local\adapter;

#[\PHPUnit\Framework\Attributes\CoversClass(\local_modoverrides\local\adapter\forum::class)]
/**
 * Tests for the forum adapter.
 *
 * @package    local_modoverrides
 * @category   test
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers \local_modoverrides\local\adapter\forum
 */
final class forum_test extends \basic_testcase {
    /**
     * Data provider for {@see test_is_extended}.
     *
     * @return array
     */
    public static function is_extended_provider(): array {
        $window = ['allowpostingfrom' => 600, 'duedate' => 0, 'cutoffdate' => 1000];
        return [
            'Forum without cut-off date' => [0, $window, 700, false],
            'Forum still open' => [500, ['allowpostingfrom' => 0, 'duedate' => 0, 'cutoffdate' => 1000], 500, false],
            'Before the start' => [500, $window, 599, false],
            'At the start' => [500, $window, 600, true],
            'At the cut-off' => [500, $window, 1000, true],
            'After the cut-off' => [500, $window, 1001, false],
            'No limit' => [500, ['allowpostingfrom' => 0, 'duedate' => 0, 'cutoffdate' => 0], 99999, true],
        ];
    }

    /**
     * Tests whether the dates of a user extend posting at a given time.
     *
     * @dataProvider is_extended_provider
     * @param int $forumcutoff Forum cut-off date.
     * @param array $window The dates of the user.
     * @param int $now The time.
     * @param bool $expected Expected result.
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('is_extended_provider')]
    public function test_is_extended(int $forumcutoff, array $window, int $now, bool $expected): void {
        $forum = (object) ['cutoffdate' => $forumcutoff];
        $this->assertSame($expected, (new forum())->is_extended($forum, $window, $now));
    }

    /**
     * Data provider for {@see test_validate}.
     *
     * @return array
     */
    public static function validate_provider(): array {
        return [
            'Valid' => [100, 200, 300, []],
            'Due date before the start' => [100, 50, 300, ['duedate']],
            'Cut-off date not after the start' => [100, 0, 100, ['cutoffdate']],
            'Cut-off date before the due date' => [0, 300, 200, ['cutoffdate']],
            'No dates' => [0, 0, 0, []],
        ];
    }

    /**
     * Tests the validation of the dates, the same as the assignment overrides.
     *
     * @dataProvider validate_provider
     * @param int $from Allow posting from.
     * @param int $due Due date.
     * @param int $until Cut-off date.
     * @param string[] $errors The dates with errors.
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('validate_provider')]
    public function test_validate(int $from, int $due, int $until, array $errors): void {
        $result = (new forum())->validate(['allowpostingfrom' => $from, 'duedate' => $due, 'cutoffdate' => $until]);
        $this->assertSame($errors, array_keys($result));
    }

    /**
     * Data provider for {@see test_get_ineffective_dates}.
     *
     * @return array
     */
    public static function ineffective_dates_provider(): array {
        return [
            'Later cut-off date' => [1000, ['cutoffdate' => 2000], []],
            'No cut-off date' => [1000, ['cutoffdate' => 0], []],
            'Earlier cut-off date' => [1000, ['cutoffdate' => 500], ['cutoffdate' => 'ineffectiveend']],
            'Cut-off date in a forum without one' => [0, ['cutoffdate' => 2000], ['cutoffdate' => 'ineffectiveend']],
            'Posting start after the forum cut-off date' => [1000, ['allowpostingfrom' => 1500], []],
            'Posting start before the forum cut-off date' => [
                1000,
                ['allowpostingfrom' => 500],
                ['allowpostingfrom' => 'ineffectivepostingfrom'],
            ],
            'Posting start in a forum without cut-off date' => [
                0,
                ['allowpostingfrom' => 1500],
                ['allowpostingfrom' => 'ineffectivepostingfrom'],
            ],
            'Earlier due date, only shown' => [1000, ['duedate' => 100], []],
            'Dates not set' => [1000, ['allowpostingfrom' => null, 'duedate' => null, 'cutoffdate' => null], []],
        ];
    }

    /**
     * Tests the dates that can not let the user post when the forum does not are found, as an override only extends.
     *
     * @dataProvider ineffective_dates_provider
     * @param int $forumcutoff Forum cut-off date.
     * @param array $dates The dates of the override.
     * @param string[] $expected The string identifiers of the warnings, indexed by setting name.
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('ineffective_dates_provider')]
    public function test_get_ineffective_dates(int $forumcutoff, array $dates, array $expected): void {
        $result = (new forum())->get_ineffective_dates((object) ['cutoffdate' => $forumcutoff], $dates);
        $expected = array_map(fn(string $identifier): string => get_string($identifier, 'local_modoverrides'), $expected);
        $this->assertSame($expected, array_map('strval', $result));
    }
}
