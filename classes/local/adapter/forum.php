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

namespace local_modoverrides\local\adapter;

use cm_info;
use core\clock;
use core\di;
use core_completion\cm_completion_details;
use core_course\output\activity_completion;
use core_course\output\activity_dates;
use lang_string;
use stdClass;

/**
 * Forum overrides: posting start, due date and cut-off date.
 *
 * The forum cut-off date blocks posting for everyone, and mod/forum:canoverridecutoff lets a user post after it, so a
 * user with an extension gets it while they are inside their own posting dates and the forum cut-off date has passed.
 *
 * @package    local_modoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class forum extends base {
    /** @var string Body class that hides the notices of the forum dates, see styles.css and amd/src/hide_notice.js. */
    public const HIDE_NOTICE_CLASS = 'local-modoverrides-hidenotice';

    /** @var string Class of the dates of the user in the course page, see styles.css. */
    public const DATES_CLASS = 'local-modoverrides-dates';

    #[\Override]
    public function get_modname(): string {
        return 'forum';
    }

    #[\Override]
    public function get_bypass_capability(): string {
        return 'mod/forum:canoverridecutoff';
    }

    #[\Override]
    public function get_participant_capability(): string {
        return 'mod/forum:replypost';
    }

    #[\Override]
    public function get_settings(): array {
        return [
            'allowpostingfrom' => [
                'type' => self::START,
                'label' => new lang_string('allowpostingfrom', 'local_modoverrides'),
                'help' => ['allowpostingfrom', 'local_modoverrides'],
                'field' => null,
                'none' => new lang_string('nostartdate', 'local_modoverrides'),
            ],
            'duedate' => [
                'type' => self::END,
                'label' => new lang_string('duedate', 'local_modoverrides'),
                'help' => ['duedate', 'local_modoverrides'],
                'field' => 'duedate',
                'none' => new lang_string('noduedate', 'local_modoverrides'),
            ],
            'cutoffdate' => [
                'type' => self::END,
                'label' => new lang_string('cutoffdate', 'local_modoverrides'),
                'help' => ['cutoffdate', 'local_modoverrides'],
                'field' => 'cutoffdate',
                'none' => new lang_string('nocutoffdate', 'local_modoverrides'),
            ],
        ];
    }

    #[\Override]
    public function validate(array $dates): array {
        // The same as the assignment overrides, with the forum dates where the override does not set them.
        $errors = [];
        ['allowpostingfrom' => $from, 'duedate' => $due, 'cutoffdate' => $until] = $dates;
        if ($from > 0 && $due > 0 && $due < $from) {
            $errors['duedate'] = new lang_string('duebeforestart', 'local_modoverrides');
        }
        if ($from > 0 && $until > 0 && $until <= $from) {
            $errors['cutoffdate'] = new lang_string('cutoffbeforestart', 'local_modoverrides');
        } else if ($due > 0 && $until > 0 && $until < $due) {
            $errors['cutoffdate'] = new lang_string('cutoffdatevalidation', 'mod_forum');
        }
        return $errors;
    }

    /**
     * Returns the dates that can not let the user post when the forum does not, the only thing an override can do.
     *
     * The cut-off date only extends after the forum one. The posting start only matters once the forum cut-off date has
     * passed, as everyone can post before it. The due date does not limit posting, it is only shown to the user.
     *
     * @param stdClass $instance The forum record.
     * @param array $dates The dates the override sets, null where it does not set them.
     * @return lang_string[] Indexed by setting name.
     */
    #[\Override]
    public function get_ineffective_dates(stdClass $instance, array $dates): array {
        $forumcutoff = (int) $instance->cutoffdate;
        $reasons = array_filter([
            'cutoffdate' => $this->get_ineffective_reason(self::END, $dates['cutoffdate'] ?? null, $forumcutoff),
        ]);

        $from = $dates['allowpostingfrom'] ?? null;
        if (!empty($from) && ($forumcutoff === 0 || $from < $forumcutoff)) {
            $reasons['allowpostingfrom'] = new lang_string('ineffectivepostingfrom', 'local_modoverrides');
        }
        return $reasons;
    }

    #[\Override]
    public function is_extended(stdClass $instance, array $window, int $now): bool {
        $forumcutoff = (int) $instance->cutoffdate;
        if ($forumcutoff === 0 || $forumcutoff >= $now) {
            return false;
        }

        // The same comparison as the forum, posting is closed once the cut-off date is in the past.
        $until = $window['cutoffdate'];
        return $now >= $window['allowpostingfrom'] && ($until === 0 || $until >= $now);
    }

    #[\Override]
    public function get_transition_fields(): array {
        return ['cutoffdate'];
    }

    #[\Override]
    public function get_event_types(): array {
        return ['duedate' => 'due'];
    }

    #[\Override]
    public function create_event(stdClass $instance, int $cmid, string $setting, int $time, array $dates): stdClass {
        // The same as forum_update_calendar().
        return (object) [
            'name' => get_string('calendardue', 'mod_forum', $instance->name),
            'description' => format_module_intro('forum', $instance, $cmid, false),
            'format' => FORMAT_HTML,
            'modulename' => 'forum',
            'instance' => $instance->id,
            'type' => CALENDAR_EVENT_TYPE_ACTION,
            'eventtype' => 'due',
            'timestart' => $time,
            'timesort' => $time,
            'timeduration' => 0,
        ];
    }

    #[\Override]
    public function refresh_module_events(stdClass $instance, int $cmid): void {
        global $CFG;
        require_once($CFG->dirroot . '/mod/forum/locallib.php');
        forum_update_calendar($instance, $cmid);
    }

    #[\Override]
    public function get_pagetypes(): array {
        return ['mod-forum-view', 'mod-forum-discuss', 'mod-forum-post'];
    }

    /**
     * Shows the current user their own dates instead of the forum ones.
     *
     * The forum renders its cut-off date notice, or in a discussion its due date notice, as the first information notice
     * of the page, and it has no hook to change it. When it does not apply to the user, the page gets a body class that
     * hides it (see styles.css). In a discussion the user gets the due date notice with their own date. In the forum
     * page, the activity header shows their own posting start and due date, like the assignment does.
     *
     * @param cm_info $cm The forum course module.
     * @param array $window The dates of the user.
     * @param bool $extended Whether the user has an extension now.
     */
    #[\Override]
    public function show_dates_on_page(cm_info $cm, array $window, bool $extended): void {
        global $PAGE;

        $forum = $PAGE->activityrecord;
        $now = di::get(clock::class)->time();
        $duechanged = $window['duedate'] !== (int) $forum->duedate;

        // The forum cut-off date notice does not apply to a user with an extension.
        $hidenotice = $extended;
        $cutoffreached = $forum->cutoffdate > 0 && $forum->cutoffdate < $now;

        // Nor to a user whose own dates have not started yet: the forum says they can no longer post, but they will, so
        // they are told when instead.
        $until = $window['cutoffdate'];
        if ($cutoffreached && !$extended && $window['allowpostingfrom'] > $now && ($until === 0 || $until >= $now)) {
            $hidenotice = true;
            $start = userdate($window['allowpostingfrom']);
            \core\notification::info(get_string('postingopens', 'local_modoverrides', $start));
        }

        // In a discussion the forum shows the due date notice when the cut-off date has not been reached, the same as
        // for a user with an extension. Single simple discussion forums show the due date in the activity header.
        if ($PAGE->pagetype === 'mod-forum-discuss' && $forum->type !== 'single' && (!$cutoffreached || $extended)) {
            if (!$cutoffreached && $forum->duedate > 0 && $duechanged) {
                $hidenotice = true;
            }
            if ($window['duedate'] > 0 && ($duechanged || $extended)) {
                $identifier = $window['duedate'] < $now ? 'thisforumisdue' : 'thisforumhasduedate';
                \core\notification::info(get_string($identifier, 'mod_forum', userdate($window['duedate'])));
            }
        }

        if ($hidenotice) {
            $PAGE->add_body_class(self::HIDE_NOTICE_CLASS);
            $PAGE->requires->js_call_amd('local_modoverrides/hide_notice', 'init', [$this->get_forum_notices($forum, $now)]);
        }
        if ($PAGE->pagetype === 'mod-forum-view' && ($window['allowpostingfrom'] > 0 || $duechanged)) {
            $this->show_dates_in_header($cm, $window, $now);
        }
    }

    /**
     * Returns the notices the forum can show about its own dates, as it renders them for the current user.
     *
     * The discussion list shows the cut-off date one, and a discussion the cut-off date one or else a due date one (see
     * mod_forum\local\renderers). They are found in the page by these texts, so only these notices are hidden.
     *
     * @param stdClass $forum The forum record.
     * @param int $now The current time.
     * @return string[]
     */
    private function get_forum_notices(stdClass $forum, int $now): array {
        $notices = [];
        if ($forum->cutoffdate > 0 && $forum->cutoffdate < $now) {
            $notices[] = get_string('cutoffdatereached', 'mod_forum');
        }
        if ($forum->duedate > 0) {
            $notices[] = get_string('thisforumisdue', 'mod_forum', userdate($forum->duedate));
            $notices[] = get_string('thisforumhasduedate', 'mod_forum', userdate($forum->duedate));
        }
        return $notices;
    }

    /**
     * Shows the posting start and the due date of the user in the activity header, instead of the forum due date.
     *
     * Until Moodle 5.1, the activity header shows the dates in its activity information. The forum dates come from
     * mod_forum\dates, which only reads the forum. So the header shows the same activity information as core, built
     * the same way but with the dates of the user, before the description. From Moodle 5.2 the dates go to the page
     * header instead, see {@see show_dates_in_page_header()}.
     *
     * @param cm_info $cm The forum course module.
     * @param array $window The dates of the user.
     * @param int $now The current time.
     */
    private function show_dates_in_header(cm_info $cm, array $window, int $now): void {
        global $OUTPUT, $PAGE, $USER;

        if (method_exists($PAGE, 'add_header_extras')) {
            $this->show_dates_in_page_header($cm, $window, $now);
            return;
        }

        $layoutoptions = $PAGE->layout_options['activityheader'] ?? [];
        if (!empty($layoutoptions['nocompletion'])) {
            // The theme does not show the activity information, so neither the dates.
            return;
        }

        // Build the completion and date data for the activity header.
        $completion = new activity_completion($cm, cm_completion_details::get_instance($cm, (int) $USER->id));
        $data = array_merge(
            (array) $completion->export_for_template($OUTPUT),
            (array) (new activity_dates($this->get_user_dates($window, $now)))->export_for_template($OUTPUT)
        );
        $activityinfo = $OUTPUT->render_from_template('core_course/activity_info', $data);

        // The same description as core\output\activity_header::__construct().
        $description = '';
        if (empty($layoutoptions['nodescription']) && trim((string) $PAGE->activityrecord->intro) !== '') {
            $description = format_module_intro('forum', $PAGE->activityrecord, $cm->id);
        }

        $PAGE->activityheader->set_attrs(['hidecompletion' => true, 'description' => $activityinfo . $description]);
    }

    /**
     * Shows the dates of the user in the page header, where Moodle 5.2 and later show the activity dates.
     *
     * mod_forum\dates reads the due date from the course module custom data. So the forum due date is removed from it
     * for this request, and the dates of the user are added to the page header with the same template and conditions
     * as core\output\activity_header::add_dates_to_page_header().
     *
     * @param cm_info $cm The forum course module.
     * @param array $window The dates of the user.
     * @param int $now The current time.
     */
    private function show_dates_in_page_header(cm_info $cm, array $window, int $now): void {
        global $OUTPUT, $PAGE;

        $pagecm = $PAGE->cm ?? $cm;
        $pagecm->override_customdata('duedate', 0);

        // The activity header only shows the dates when it shows the activity information, and the theme puts them in
        // the page header.
        $layoutoptions = $PAGE->layout_options;
        if (!empty($layoutoptions['activityheader']['nocompletion']) || !($layoutoptions['activityinfoinheader'] ?? true)) {
            return;
        }

        $dates = (array) (new activity_dates($this->get_user_dates($window, $now)))->export_for_template($OUTPUT);
        if (!empty($dates['hasdates'])) {
            $PAGE->add_header_extras($OUTPUT->render_from_template('core_course/activity_dates', $dates));
        }
    }

    /**
     * Shows the current user their own dates in the forum of the course page.
     *
     * The course page shows the forum due date from mod_forum\dates, which reads it from the course module custom data.
     * So it is overridden for this request with cm_info::override_customdata(), the same as the modules do for their
     * own overrides. mod_forum\dates has no start date, so when the user has one, their dates are shown after the link
     * instead, with the same markup as the activity dates, and styles.css places them where the activity dates go.
     *
     * @param cm_info $cm The forum course module.
     * @param array $window The dates of the user.
     * @param stdClass $course The course.
     */
    #[\Override]
    public function show_dates_in_course(cm_info $cm, array $window, stdClass $course): void {
        global $OUTPUT;

        if ($window['allowpostingfrom'] > 0 && $course->showactivitydates) {
            $now = di::get(clock::class)->time();
            $cm->override_customdata('duedate', 0);
            $dates = (new activity_dates($this->get_user_dates($window, $now)))->export_for_template($OUTPUT);
            $html = '';
            foreach ($dates->activitydates as $date) {
                $html .= $OUTPUT->render_from_template('core_course/activity_date', $date);
            }
            $cm->set_after_link(\html_writer::div($html, 'activity-dates ' . self::DATES_CLASS));
        } else {
            $this->override_customdata($cm, $window, ['duedate' => 'duedate']);
        }
    }

    /**
     * Returns the posting start and the due date of the user, as mod_forum\dates returns the forum dates.
     *
     * @param array $window The dates of the user.
     * @param int $now The current time.
     * @return array The dates.
     */
    private function get_user_dates(array $window, int $now): array {
        $dates = [];
        if ($window['allowpostingfrom'] > 0) {
            $identifier = $window['allowpostingfrom'] > $now ? 'activitydate:opens' : 'activitydate:opened';
            $dates[] = [
                'dataid' => 'allowpostingfrom',
                'label' => get_string($identifier, 'local_modoverrides'),
                'timestamp' => $window['allowpostingfrom'],
            ];
        }
        if ($window['duedate'] > 0) {
            $dates[] = [
                'dataid' => 'duedate',
                'label' => get_string('activitydate:due', 'mod_forum'),
                'timestamp' => $window['duedate'],
            ];
        }

        return $dates;
    }

    /**
     * Returns the forum of a post.php request, from the forum of a new discussion or the post being replied to.
     *
     * post.php first calls require_login() without the forum, so the extension is checked before the forum checks the
     * permissions of the submitted post.
     *
     * @return cm_info|null The forum course module, or null if the request has none.
     */
    #[\Override]
    public function get_request_cm(): ?cm_info {
        global $DB, $SCRIPT;

        if ($SCRIPT !== '/mod/forum/post.php') {
            return null;
        }
        $forumid = optional_param('forum', 0, PARAM_INT);
        $replyid = optional_param('reply', 0, PARAM_INT);
        if (!$forumid && $replyid) {
            $sql = "SELECT d.forum
                      FROM {forum_posts} p
                      JOIN {forum_discussions} d ON d.id = p.discussion
                     WHERE p.id = :postid";
            $forumid = (int) $DB->get_field_sql($sql, ['postid' => $replyid]);
        }
        if (!$forumid) {
            return null;
        }

        $cm = get_coursemodule_from_instance('forum', $forumid);
        return $cm ? get_fast_modinfo($cm->course)->get_cm($cm->id) : null;
    }
}
