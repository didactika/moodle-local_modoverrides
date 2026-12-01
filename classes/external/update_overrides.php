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

namespace local_activityoverrides\external;

use core_external\external_function_parameters;
use core_external\external_multiple_structure;
use local_activityoverrides\local\override_handler\base;

/**
 * Updates user or group overrides in forums, workshops, quizzes, assignments and lessons.
 *
 * Only the given settings change. A setting given with the activity value is no longer overridden.
 *
 * @package    local_activityoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class update_overrides extends override_function {
    /**
     * Returns the description of the parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'overrides' => new external_multiple_structure(self::get_override_structure(true), 'The overrides to update'),
        ]);
    }

    /**
     * Updates the overrides.
     *
     * @param array $overrides The overrides.
     * @return array The updated overrides.
     */
    public static function execute(array $overrides): array {
        $params = self::validate_parameters(self::execute_parameters(), ['overrides' => $overrides]);

        return self::process(
            $params['overrides'],
            fn(base $handler, ?int $userid, ?int $groupid, array $settings): int => $handler->update($userid, $groupid, $settings),
        );
    }
}
