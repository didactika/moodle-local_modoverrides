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

namespace local_activityoverrides\form;

use local_activityoverrides\local\override_manager;
use moodle_exception;
use moodle_url;
use moodleform;
use stdClass;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/formslib.php');

/**
 * Form to edit an activity override, the same as the quiz one.
 *
 * @package    local_activityoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class edit_override_form extends moodleform {
    /** @var override_manager The override manager of the activity. */
    protected override_manager $manager;

    /** @var bool Editing a group override (true) or a user override (false). */
    protected bool $groupmode;

    /** @var int The group id, if any. */
    protected int $groupid;

    /** @var int The user id, if any. */
    protected int $userid;

    /** @var int The override id, if any. */
    protected int $overrideid;

    /**
     * Constructor.
     *
     * @param moodle_url $submiturl The form action URL.
     * @param override_manager $manager The override manager of the activity.
     * @param bool $groupmode Editing a group override (true) or a user override (false).
     * @param stdClass|null $override The override being edited, if it already exists.
     */
    public function __construct(moodle_url $submiturl, override_manager $manager, bool $groupmode, ?stdClass $override) {
        $this->manager = $manager;
        $this->groupmode = $groupmode;
        $this->groupid = (int) ($override->groupid ?? 0);
        $this->userid = (int) ($override->userid ?? 0);
        $this->overrideid = (int) ($override->id ?? 0);

        parent::__construct($submiturl);
    }

    #[\Override]
    protected function definition() {
        $mform = $this->_form;

        $mform->addElement('header', 'override', get_string('override', 'local_activityoverrides'));

        if ($this->groupmode) {
            $this->add_group_selector();
        } else {
            $this->add_user_selector();
        }

        $warning = $this->manager->adapter->get_form_warning($this->manager->instance);
        if ($warning) {
            $mform->addElement('static', 'warning', '', \html_writer::div($warning, 'alert alert-warning'));
        }

        foreach ($this->manager->adapter->get_settings() as $name => $setting) {
            $mform->addElement('date_time_selector', $name, (string) $setting['label'], ['optional' => true]);
            if ($setting['help']) {
                [$identifier, $component] = $setting['help'];
                $mform->addHelpButton($name, $identifier, $component);
            }
        }

        $mform->addElement('submit', 'resetbutton', get_string('reverttodefaults', 'local_activityoverrides'));

        $buttonarray = [];
        $buttonarray[] = $mform->createElement('submit', 'submitbutton', get_string('save', 'local_activityoverrides'));
        $buttonarray[] = $mform->createElement(
            'submit',
            'againbutton',
            get_string('saveoverrideandstay', 'local_activityoverrides')
        );
        $buttonarray[] = $mform->createElement('cancel');
        $mform->addGroup($buttonarray, 'buttonbar', '', [' '], false);
        $mform->closeHeaderBefore('buttonbar');
    }

    /**
     * Returns whether the current user can access all groups of the activity.
     *
     * @return bool
     */
    protected function can_access_all_groups(): bool {
        return groups_get_activity_groupmode($this->manager->cm) == NOGROUPS
            || has_capability('moodle/site:accessallgroups', $this->manager->context);
    }

    /**
     * Adds the group selector, frozen if the override already has a group.
     */
    protected function add_group_selector(): void {
        $mform = $this->_form;
        $cm = $this->manager->cm;
        $context = $this->manager->context;

        if ($this->groupid) {
            $groupchoices = [$this->groupid => format_string(groups_get_group_name($this->groupid), true, ['context' => $context])];
            $mform->addElement('select', 'groupid', get_string('overridegroup', 'local_activityoverrides'), $groupchoices);
            $mform->freeze('groupid');
            return;
        }

        $groups = $this->can_access_all_groups() ? groups_get_all_groups($cm->course) : groups_get_activity_allowed_groups($cm);
        $groupchoices = [];
        foreach ($groups as $group) {
            if ($group->visibility != GROUPS_VISIBILITY_NONE) {
                $groupchoices[$group->id] = format_string($group->name, true, ['context' => $context]);
            }
        }
        if (empty($groupchoices)) {
            $link = new moodle_url('/local/activityoverrides/overrides.php', ['cmid' => $cm->id]);
            throw new moodle_exception('groupsnone', 'local_activityoverrides', $link);
        }

        $mform->addElement('select', 'groupid', get_string('overridegroup', 'local_activityoverrides'), $groupchoices);
        $mform->addRule('groupid', get_string('required'), 'required', null, 'client');
    }

    /**
     * Adds the user selector, frozen if the override already has a user.
     */
    protected function add_user_selector(): void {
        global $DB;

        $mform = $this->_form;
        $cm = $this->manager->cm;
        $context = $this->manager->context;
        $userfieldsapi = \core_user\fields::for_identity($context)->with_userpic()->with_name();
        $extrauserfields = $userfieldsapi->get_required_fields([\core_user\fields::PURPOSE_IDENTITY]);

        if ($this->userid) {
            $user = $DB->get_record('user', ['id' => $this->userid]);
            profile_load_custom_fields($user);
            $userchoices = [$this->userid => self::display_user_name($user, $extrauserfields)];
            $mform->addElement('select', 'userid', get_string('overrideuser', 'local_activityoverrides'), $userchoices);
            $mform->freeze('userid');
            return;
        }

        // Users who take part in the activity and do not have an override yet.
        $groupids = $this->can_access_all_groups() ? 0 : array_keys(groups_get_activity_allowed_groups($cm));
        if ($groupids === []) {
            // An empty list would mean no group filter, so a teacher without groups would see every user.
            $link = new moodle_url('/local/activityoverrides/overrides.php', ['cmid' => $cm->id, 'mode' => 'user']);
            throw new moodle_exception('groupsnone', 'local_activityoverrides', $link);
        }
        $enrolledjoin = get_enrolled_with_capabilities_join(
            $context,
            '',
            $this->manager->adapter->get_participant_capability(),
            $groupids,
            true
        );
        $userfieldsql = $userfieldsapi->get_sql('u', true, '', '', false);
        [$sort, $sortparams] = users_order_by_sql('u', null, $context, $userfieldsql->mappings);

        $users = $DB->get_records_sql(
            "
                SELECT DISTINCT $userfieldsql->selects
                  FROM {user} u
                  $enrolledjoin->joins
                  $userfieldsql->joins
             LEFT JOIN {local_activityoverrides} existingoverride
                       ON existingoverride.userid = u.id AND existingoverride.cmid = :cmid
                 WHERE existingoverride.id IS NULL
                   AND $enrolledjoin->wheres
              ORDER BY $sort",
            array_merge(['cmid' => $cm->id], $userfieldsql->params, $enrolledjoin->params, $sortparams)
        );

        $info = new \core_availability\info_module($cm);
        $users = $info->filter_user_list($users);
        if (empty($users)) {
            $link = new moodle_url('/local/activityoverrides/overrides.php', ['cmid' => $cm->id, 'mode' => 'user']);
            throw new moodle_exception('usersnone', 'local_activityoverrides', $link);
        }

        $userchoices = [];
        foreach ($users as $id => $user) {
            $userchoices[$id] = self::display_user_name($user, $extrauserfields);
        }

        $mform->addElement('searchableselector', 'userid', get_string('overrideuser', 'local_activityoverrides'), $userchoices);
        $mform->addRule('userid', get_string('required'), 'required', null, 'client');
    }

    /**
     * Returns a user's name and identity ready to display.
     *
     * @param stdClass $user The user.
     * @param array $extrauserfields Identity fields.
     * @return string
     */
    public static function display_user_name(stdClass $user, array $extrauserfields): string {
        $username = fullname($user);
        $namefields = [];
        foreach ($extrauserfields as $field) {
            if (isset($user->$field) && $user->$field !== '') {
                $namefields[] = s($user->$field);
            } else if (strpos($field, 'profile_field_') === 0) {
                $field = substr($field, 14);
                if (isset($user->profile[$field]) && $user->profile[$field] !== '') {
                    $namefields[] = s($user->profile[$field]);
                }
            }
        }
        if ($namefields) {
            $username .= ' (' . implode(', ', $namefields) . ')';
        }
        return $username;
    }

    #[\Override]
    public function validation($data, $files) {
        $errors = parent::validation($data, $files);
        $data['id'] = $this->overrideid;

        $errors = array_merge($errors, $this->manager->validate_data($data));

        // General errors are shown next to the user or group selector.
        if (!empty($errors['general'])) {
            $element = $this->groupmode ? 'groupid' : 'userid';
            $errors[$element] = trim(($errors[$element] ?? '') . ' ' . $errors['general']);
            unset($errors['general']);
        }

        return $errors;
    }
}
