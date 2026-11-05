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

/**
 * Restore of the activity overrides.
 *
 * @package    local_activityoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Restores the overrides of an activity, with their dates, from the module backup.
 *
 * @package    local_activityoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class restore_local_activityoverrides_plugin extends restore_local_plugin {
    /**
     * Defines the paths at module level.
     *
     * @return restore_path_element[]
     */
    protected function define_module_plugin_structure() {
        return [
            new restore_path_element('local_activityoverrides_override', $this->get_pathfor('/overrides/override')),
            new restore_path_element('local_activityoverrides_date', $this->get_pathfor('/overrides/override/dates/date')),
        ];
    }

    /**
     * Restores one override, skipping it if its user or group was not restored.
     *
     * @param array $data The override data.
     */
    public function process_local_activityoverrides_override($data) {
        global $DB;

        $data = (object) $data;
        $oldid = $data->id;
        $data->cmid = $this->task->get_moduleid();

        if (!empty($data->userid)) {
            if (!$this->get_setting_value('userinfo')) {
                return;
            }
            $data->userid = $this->get_mappingid('user', $data->userid);
            if (!$data->userid) {
                return;
            }
        }

        if (!empty($data->groupid)) {
            $data->groupid = $this->get_mappingid('group', $data->groupid);
            if (!$data->groupid) {
                return;
            }
        }

        $newid = $DB->insert_record('local_activityoverrides', $data);
        $this->set_mapping('local_activityoverrides_override', $oldid, $newid);
    }

    /**
     * Restores one date of an override, moving it with the course dates. A date of 0 (no date) stays 0.
     *
     * @param array $data The date data.
     */
    public function process_local_activityoverrides_date($data) {
        global $DB;

        $data = (object) $data;
        $data->overrideid = $this->get_new_parentid('local_activityoverrides_override');
        if (!$data->overrideid) {
            return;
        }
        $data->value = $this->apply_date_offset($data->value);

        $DB->insert_record('local_activityoverrides_date', $data);
    }

    /**
     * Applies the restored overrides and creates their calendar events once the whole course has been restored.
     */
    public function after_restore_module() {
        \local_activityoverrides\local\access_sync::sync_cm((int) $this->task->get_moduleid());
        \local_activityoverrides\local\calendar::update_events((int) $this->task->get_moduleid());
    }
}
