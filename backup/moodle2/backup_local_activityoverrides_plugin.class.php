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
 * Backup of the activity overrides.
 *
 * @package    local_activityoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Adds the overrides of an activity, with their dates, to the module backup.
 *
 * @package    local_activityoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class backup_local_activityoverrides_plugin extends backup_local_plugin {
    /**
     * Defines the structure at module level.
     *
     * @return backup_plugin_element
     */
    protected function define_module_plugin_structure() {
        $plugin = $this->get_plugin_element();

        if (!\local_activityoverrides\local\adapters::is_supported($this->task->get_modulename())) {
            return $plugin;
        }

        $wrapper = new backup_nested_element($this->get_recommended_name());
        $overrides = new backup_nested_element('overrides');
        $override = new backup_nested_element('override', ['id'], ['groupid', 'userid']);
        $dates = new backup_nested_element('dates');
        $date = new backup_nested_element('date', ['id'], ['name', 'value']);

        $plugin->add_child($wrapper);
        $wrapper->add_child($overrides);
        $overrides->add_child($override);
        $override->add_child($dates);
        $dates->add_child($date);

        // User overrides are user data, group overrides are always included.
        if ($this->get_setting_value('userinfo')) {
            $override->set_source_table('local_activityoverrides', ['cmid' => backup::VAR_MODID]);
        } else {
            $override->set_source_sql(
                'SELECT * FROM {local_activityoverrides} WHERE cmid = ? AND groupid IS NOT NULL',
                [backup::VAR_MODID]
            );
        }
        $date->set_source_table('local_activityoverrides_date', ['overrideid' => backup::VAR_PARENTID]);

        $override->annotate_ids('user', 'userid');
        $override->annotate_ids('group', 'groupid');

        return $plugin;
    }
}
