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

namespace local_activityoverrides\event;

/**
 * The activity group override deleted event.
 *
 * @property-read array $other {
 *      Extra information about event.
 *
 *      - string modulename: the name of the activity module.
 *      - int instanceid: the id of the activity.
 *      - int groupid: the id of the group.
 * }
 *
 * @package    local_activityoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class group_override_deleted extends \core\event\base {
    #[\Override]
    protected function init() {
        $this->data['objecttable'] = 'local_activityoverrides';
        $this->data['crud'] = 'd';
        $this->data['edulevel'] = self::LEVEL_TEACHING;
    }

    #[\Override]
    public static function get_name() {
        return get_string('eventoverridedeleted', 'local_activityoverrides');
    }

    #[\Override]
    public function get_description() {
        return "The user with id '$this->userid' deleted the override with id '$this->objectid' for the activity with " .
            "course module id '$this->contextinstanceid' for the group with id '{$this->other['groupid']}'.";
    }

    #[\Override]
    public function get_url() {
        return new \moodle_url('/local/activityoverrides/overrides.php', ['cmid' => $this->contextinstanceid]);
    }

    #[\Override]
    protected function validate_data() {
        parent::validate_data();

        if (!isset($this->other['groupid'])) {
            throw new \coding_exception('The \'groupid\' value must be set in other.');
        }

        foreach (['modulename', 'instanceid'] as $name) {
            if (!isset($this->other[$name])) {
                throw new \coding_exception("The '$name' value must be set in other.");
            }
        }
    }

    #[\Override]
    public static function get_objectid_mapping() {
        return ['db' => 'local_activityoverrides', 'restore' => 'local_activityoverrides_override'];
    }

    #[\Override]
    public static function get_other_mapping() {
        $othermapped = [];
        $othermapped['modulename'] = self::NOT_MAPPED;
        $othermapped['instanceid'] = self::NOT_MAPPED;
        $othermapped['groupid'] = ['db' => 'groups', 'restore' => 'group'];

        return $othermapped;
    }
}
