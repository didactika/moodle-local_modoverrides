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

use local_activityoverrides\local\adapter\base;

/**
 * The activity modules the plugin supports, each with its adapter.
 *
 * Supporting another module means adding its adapter here, and to db/events.php if it needs an extra event to apply
 * the overrides on time.
 *
 * @package    local_activityoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class adapters {
    /** @var string[] Adapter classes indexed by module name. */
    private const CLASSES = [
        'forum' => adapter\forum::class,
        'workshop' => adapter\workshop::class,
    ];

    /** @var base[] Adapters already created, indexed by module name. */
    private static array $adapters = [];

    /**
     * Returns the adapter of a module, or null if the module is not supported.
     *
     * @param string $modname The module name.
     * @return base|null
     */
    public static function get(string $modname): ?base {
        if (!isset(self::CLASSES[$modname])) {
            return null;
        }
        return self::$adapters[$modname] ??= new (self::CLASSES[$modname])();
    }

    /**
     * Returns whether a module is supported.
     *
     * @param string $modname The module name.
     * @return bool
     */
    public static function is_supported(string $modname): bool {
        return isset(self::CLASSES[$modname]);
    }

    /**
     * Returns the adapters of every supported module.
     *
     * @return base[] Indexed by module name.
     */
    public static function get_all(): array {
        return array_map(fn(string $modname): base => self::get($modname), array_combine(
            array_keys(self::CLASSES),
            array_keys(self::CLASSES)
        ));
    }
}
