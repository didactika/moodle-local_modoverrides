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

namespace local_activityoverrides\output;

use core\output\renderable;
use core\output\renderer_base;
use core\output\single_button;
use core\output\templatable;
use core\output\url_select;
use moodle_url;

/**
 * Tertiary navigation of the overrides page, the same as the quiz one.
 *
 * @package    local_activityoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class overrides_actions implements renderable, templatable {
    /**
     * Constructor.
     *
     * @param int $cmid The course module id.
     * @param string $mode Either 'user' or 'group'.
     * @param bool $canedit Whether the user can manage overrides.
     * @param bool $addenabled Whether the add button is enabled.
     */
    public function __construct(
        /** @var int The course module id. */
        private readonly int $cmid,
        /** @var string Either 'user' or 'group'. */
        private readonly string $mode,
        /** @var bool Whether the user can manage overrides. */
        private readonly bool $canedit,
        /** @var bool Whether the add button is enabled. */
        private readonly bool $addenabled,
    ) {
    }

    #[\Override]
    public function export_for_template(renderer_base $output): array {
        $useroverridesurl = new moodle_url('/local/activityoverrides/overrides.php', ['cmid' => $this->cmid, 'mode' => 'user']);
        $groupoverridesurl = new moodle_url('/local/activityoverrides/overrides.php', ['cmid' => $this->cmid, 'mode' => 'group']);
        $currenturl = $this->mode === 'user' ? $useroverridesurl : $groupoverridesurl;

        $menu = [
            $useroverridesurl->out(false) => get_string('useroverrides', 'local_activityoverrides'),
            $groupoverridesurl->out(false) => get_string('groupoverrides', 'local_activityoverrides'),
        ];
        $overridesnav = new url_select($menu, $currenturl->out(false), null, 'activityoverrides');

        $templatecontext = ['overridesnav' => $overridesnav->export_for_template($output)];

        if ($this->canedit) {
            $params = ['cmid' => $this->cmid, 'action' => 'add' . $this->mode];
            $addurl = new moodle_url('/local/activityoverrides/overrideedit.php', $params);
            $label = get_string($this->mode === 'group' ? 'addnewgroupoverride' : 'addnewuseroverride', 'local_activityoverrides');
            $button = new single_button($addurl, $label, 'get', single_button::BUTTON_PRIMARY);
            $button->disabled = !$this->addenabled;
            $templatecontext['addoverridebutton'] = $button->export_for_template($output);
        }

        return $templatecontext;
    }
}
