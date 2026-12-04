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

/**
 * Tests for the workshop adapter.
 *
 * @package    local_modoverrides
 * @category   test
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers \local_modoverrides\local\adapter\workshop
 */
#[\PHPUnit\Framework\Attributes\CoversClass(\local_modoverrides\local\adapter\workshop::class)]
final class workshop_test extends \basic_testcase {
    /**
     * Builds a workshop record.
     *
     * @param int $phase The phase: 20 submission, 30 assessment.
     * @return \stdClass
     */
    private static function workshop(int $phase): \stdClass {
        return (object) [
            'phase' => $phase,
            'submissionstart' => 100,
            'submissionend' => 500,
            'assessmentstart' => 600,
            'assessmentend' => 900,
        ];
    }

    /**
     * Data provider for {@see test_is_extended}.
     *
     * @return array
     */
    public static function is_extended_provider(): array {
        $window = ['submissionstart' => 100, 'submissionend' => 800, 'assessmentstart' => 600, 'assessmentend' => 1200];
        return [
            'Submission phase, workshop still open' => [20, $window, 400, false],
            'Submission phase, after the workshop deadline, inside the user one' => [20, $window, 700, true],
            'Submission phase, at the user deadline' => [20, $window, 800, true],
            'Submission phase, after the user deadline' => [20, $window, 801, false],
            'Submission phase, user with no deadline' => [20, ['submissionend' => 0] + $window, 5000, true],
            'Submission phase, before the user start' => [20, ['submissionstart' => 50] + $window, 60, true],
            'Assessment phase, after the workshop deadline, inside the user one' => [30, $window, 1000, true],
            'Assessment phase, user without an assessment extension' => [30, ['assessmentend' => 900] + $window, 1000, false],
            'Setup phase' => [10, $window, 700, false],
            'Evaluation phase' => [40, $window, 1000, false],
        ];
    }

    /**
     * Tests the bypass is only given in the phase of the dates that block the user.
     *
     * @dataProvider is_extended_provider
     * @param int $phase The workshop phase.
     * @param array $window The dates of the user.
     * @param int $now The time.
     * @param bool $expected Expected result.
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('is_extended_provider')]
    public function test_is_extended(int $phase, array $window, int $now, bool $expected): void {
        $this->assertSame($expected, (new workshop())->is_extended(self::workshop($phase), $window, $now));
    }

    /**
     * Data provider for {@see test_validate}.
     *
     * @return array
     */
    public static function validate_provider(): array {
        return [
            'Valid' => [[100, 500, 600, 900], []],
            'Submissions deadline not after the start' => [[500, 500, 600, 900], ['submissionend']],
            'Assessment deadline not after the start' => [[100, 500, 900, 900], ['assessmentend']],
            'Phases overlap' => [[100, 700, 600, 900], ['submissionstart', 'submissionend', 'assessmentstart', 'assessmentend']],
            'No dates' => [[0, 0, 0, 0], []],
        ];
    }

    /**
     * Tests the validation of the dates, the same as the workshop form.
     *
     * @dataProvider validate_provider
     * @param int[] $dates Submission start and end, assessment start and end.
     * @param string[] $errors The dates with errors.
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('validate_provider')]
    public function test_validate(array $dates, array $errors): void {
        $names = ['submissionstart', 'submissionend', 'assessmentstart', 'assessmentend'];
        $result = (new workshop())->validate(array_combine($names, $dates));
        $this->assertEqualsCanonicalizing($errors, array_keys($result));
    }

    /**
     * Data provider for {@see test_get_ineffective_dates}.
     *
     * @return array
     */
    public static function ineffective_dates_provider(): array {
        return [
            'Later deadline' => [[], ['submissionend' => 800], []],
            'No deadline' => [[], ['submissionend' => 0], []],
            'Earlier deadline' => [[], ['submissionend' => 400], ['submissionend' => 'ineffectiveend']],
            'Deadline in a workshop without one' => [
                ['submissionend' => 0],
                ['submissionend' => 800],
                ['submissionend' => 'ineffectiveend'],
            ],
            'Earlier start' => [[], ['submissionstart' => 50], []],
            'Later start' => [[], ['submissionstart' => 200], ['submissionstart' => 'ineffectivestart']],
            'Start in a workshop without one' => [
                ['assessmentstart' => 0],
                ['assessmentstart' => 700],
                ['assessmentstart' => 'ineffectivestart'],
            ],
            'Some of each' => [
                [],
                ['submissionstart' => 200, 'submissionend' => 800, 'assessmentend' => 700],
                ['submissionstart' => 'ineffectivestart', 'assessmentend' => 'ineffectiveend'],
            ],
            'Dates not set' => [[], ['submissionstart' => null, 'submissionend' => null], []],
        ];
    }

    /**
     * Tests the dates that can not extend the workshop dates are found, as an override only extends.
     *
     * @dataProvider ineffective_dates_provider
     * @param array $workshopdates The workshop dates that change from {@see workshop()}.
     * @param array $dates The dates of the override.
     * @param string[] $expected The string identifiers of the warnings, indexed by setting name.
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('ineffective_dates_provider')]
    public function test_get_ineffective_dates(array $workshopdates, array $dates, array $expected): void {
        $instance = (object) ($workshopdates + (array) self::workshop(20));
        $result = (new workshop())->get_ineffective_dates($instance, $dates);
        $expected = array_map(fn(string $identifier): string => get_string($identifier, 'local_modoverrides'), $expected);
        $this->assertSame($expected, array_map('strval', $result));
    }
}
