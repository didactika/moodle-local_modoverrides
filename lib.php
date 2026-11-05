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
 * Library callbacks.
 *
 * @package    local_activityoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Checks the current user in an activity before the activity checks their permissions.
 *
 * @param mixed $courseorid The course given to require_login().
 * @param bool|null $autologinguest Whether guests are logged in automatically.
 * @param stdClass|cm_info|null $cm The course module given to require_login().
 * @param bool|null $setwantsurltome Whether the wanted URL is set to the current page.
 * @param bool|null $preventredirect Whether redirects are prevented.
 */
function local_activityoverrides_after_require_login(
    $courseorid,
    $autologinguest,
    $cm,
    $setwantsurltome,
    $preventredirect
): void {
    \local_activityoverrides\local\hook_callbacks::after_require_login($cm);
}

/**
 * Adds the overrides page to the settings of a supported activity, where quiz and assign have it.
 *
 * The node uses the same key as the quiz and assign overrides, so the secondary navigation places it in the same position.
 *
 * @param settings_navigation $settingsnav The settings navigation.
 * @param context $context The current context.
 */
function local_activityoverrides_extend_settings_navigation(settings_navigation $settingsnav, context $context): void {
    $cm = $settingsnav->get_page()->cm;
    if (
        !$cm
        || !\local_activityoverrides\local\adapters::is_supported($cm->modname)
        || !$context instanceof context_module
    ) {
        return;
    }

    $capabilities = ['local/activityoverrides:manageoverrides', 'local/activityoverrides:viewoverrides'];
    $modulenode = $settingsnav->find('modulesettings', navigation_node::TYPE_SETTING);
    if (!$modulenode || !has_any_capability($capabilities, $context)) {
        return;
    }

    $url = new moodle_url('/local/activityoverrides/overrides.php', ['cmid' => $cm->id, 'mode' => 'user']);
    $node = navigation_node::create(
        get_string('overrides', 'local_activityoverrides'),
        $url,
        navigation_node::TYPE_SETTING,
        null,
        'mod_' . $cm->modname . '_useroverrides'
    );
    $modulenode->add_node($node);
}
