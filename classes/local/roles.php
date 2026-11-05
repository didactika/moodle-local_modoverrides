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

use context_system;

/**
 * Manages the role used to apply the overrides.
 *
 * The extended role allows the capability of each supported module that lets a user act outside the activity dates,
 * such as posting after the forum cut-off date. It is assigned only by this plugin, in the activity context, and can not
 * be assigned manually. Blocking is done by the activity dates themselves.
 *
 * @package    local_activityoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class roles {
    /** @var string Component that owns the role assignments. */
    public const COMPONENT = 'local_activityoverrides';

    /** @var string Short name of the extended role. */
    public const EXTENDED_SHORTNAME = 'activityoverridesextended';

    /**
     * Creates the extended role, or reuses it if it already exists. It can not be assigned manually in any context.
     */
    public static function create(): void {
        global $DB;

        $roleid = (int) $DB->get_field('role', 'id', ['shortname' => self::EXTENDED_SHORTNAME]);
        if (!$roleid) {
            $roleid = (int) create_role(
                get_string('extendedrolename', self::COMPONENT),
                self::EXTENDED_SHORTNAME,
                get_string('extendedroledescription', self::COMPONENT)
            );
        }
        set_role_contextlevels($roleid, []);
        foreach (adapters::get_all() as $adapter) {
            $capability = $adapter->get_bypass_capability();
            if (get_capability_info($capability)) {
                assign_capability($capability, CAP_ALLOW, $roleid, context_system::instance()->id, true);
            }
        }
        set_config('extendedroleid', $roleid, self::COMPONENT);
    }

    /**
     * Returns the id of the extended role.
     *
     * @return int
     */
    public static function get_extended_roleid(): int {
        return (int) get_config(self::COMPONENT, 'extendedroleid');
    }

    /**
     * Removes every role assignment made by this plugin and deletes the role.
     */
    public static function delete(): void {
        // Never pass $includemanual: with only the component it would remove every manual role assignment of the site.
        role_unassign_all(['component' => self::COMPONENT]);

        $roleid = self::get_extended_roleid();
        if ($roleid) {
            delete_role($roleid);
        }
        unset_config('extendedroleid', self::COMPONENT);
    }
}
