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

// NOTE: no MOODLE_INTERNAL test here, this file may be required by behat before including /config.php.

require_once(__DIR__ . '/../../../../lib/behat/behat_base.php');

/**
 * Behat steps and pages of local_activityoverrides.
 *
 * @package    local_activityoverrides
 * @category   test
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class behat_local_activityoverrides extends behat_base {
    /**
     * Returns the URL of a page of the plugin for an activity, given by its ID number.
     *
     * Recognised page names are:
     * | Page             | Description                                        |
     * | Overrides        | The user overrides page of the plugin.              |
     * | Group overrides  | The group overrides page of the plugin.             |
     *
     * @param string $type The page name.
     * @param string $identifier The activity ID number.
     * @return moodle_url
     */
    protected function resolve_page_instance_url(string $type, string $identifier): moodle_url {
        $cm = $this->get_course_module_for_identifier($identifier);
        if (!$cm) {
            throw new Exception('The activity "' . $identifier . '" does not exist');
        }

        return match (core_text::strtolower($type)) {
            'overrides' => new moodle_url('/local/activityoverrides/overrides.php', ['cmid' => $cm->id, 'mode' => 'user']),
            'group overrides' => new moodle_url('/local/activityoverrides/overrides.php', ['cmid' => $cm->id, 'mode' => 'group']),
            default => throw new Exception('Unrecognised local_activityoverrides page type "' . $type . '"'),
        };
    }
}
