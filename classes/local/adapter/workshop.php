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
use lang_string;
use stdClass;

/**
 * Workshop overrides: submission and assessment dates.
 *
 * mod/workshop:ignoredeadlines lets a user submit or assess outside the workshop dates, but only in the phase the
 * workshop is in: submitting in the submission phase, assessing in the assessment phase. So a user gets it while the
 * workshop dates of the current phase block them and their own dates allow them. The workshop phase is still switched
 * by the teacher, or automatically after the submissions deadline if the workshop is set to, and once it changes nobody
 * can submit, whatever their dates.
 *
 * @package    local_modoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class workshop extends base {
    /** @var int The submission phase, workshop::PHASE_SUBMISSION. */
    private const PHASE_SUBMISSION = 20;

    /** @var int The assessment phase, workshop::PHASE_ASSESSMENT. */
    private const PHASE_ASSESSMENT = 30;

    /** @var string[] The dates, which are also the names of the workshop fields and custom data. */
    private const DATES = ['submissionstart', 'submissionend', 'assessmentstart', 'assessmentend'];

    #[\Override]
    public function get_modname(): string {
        return 'workshop';
    }

    #[\Override]
    public function get_bypass_capability(): string {
        return 'mod/workshop:ignoredeadlines';
    }

    #[\Override]
    public function get_participant_capability(): string {
        return 'mod/workshop:submit';
    }

    #[\Override]
    public function get_settings(): array {
        $settings = [];
        foreach (self::DATES as $name) {
            $settings[$name] = [
                'type' => str_ends_with($name, 'start') ? self::START : self::END,
                'label' => new lang_string($name, 'mod_workshop'),
                'help' => null,
                'field' => $name,
                'none' => new lang_string('nodate', 'local_modoverrides'),
            ];
        }
        return $settings;
    }

    #[\Override]
    public function validate(array $dates): array {
        // The same as mod_workshop_mod_form::validation().
        $errors = [];
        foreach (['submission', 'assessment'] as $phase) {
            $start = $dates[$phase . 'start'];
            $end = $dates[$phase . 'end'];
            if ($start > 0 && $end > 0 && $start >= $end) {
                $errors[$phase . 'end'] = new lang_string($phase . 'endbeforestart', 'mod_workshop');
            }
        }

        $phasesubmissionend = max($dates['submissionstart'], $dates['submissionend']);
        $phaseassessmentstart = min($dates['assessmentstart'], $dates['assessmentend'])
            ?: max($dates['assessmentstart'], $dates['assessmentend']);
        if ($phasesubmissionend > 0 && $phaseassessmentstart > 0 && $phaseassessmentstart < $phasesubmissionend) {
            foreach (self::DATES as $name) {
                if ($dates[$name] > 0 && !isset($errors[$name])) {
                    $errors[$name] = new lang_string('phasesoverlap', 'mod_workshop');
                }
            }
        }
        return $errors;
    }

    #[\Override]
    public function get_ineffective_dates(stdClass $instance, array $dates): array {
        $reasons = [];
        foreach ($this->get_settings() as $name => $setting) {
            $reason = $this->get_ineffective_reason($setting['type'], $dates[$name] ?? null, (int) $instance->$name);
            if ($reason) {
                $reasons[$name] = $reason;
            }
        }
        return $reasons;
    }

    #[\Override]
    public function is_extended(stdClass $instance, array $window, int $now): bool {
        $phase = match ((int) $instance->phase) {
            self::PHASE_SUBMISSION => 'submission',
            self::PHASE_ASSESSMENT => 'assessment',
            default => null,
        };
        if ($phase === null) {
            return false;
        }

        // The same comparisons as workshop::modifying_submission_allowed() and workshop::assessing_allowed().
        $start = (int) $instance->{$phase . 'start'};
        $end = (int) $instance->{$phase . 'end'};
        $blocked = ($start > 0 && $start > $now) || ($end > 0 && $now > $end);

        $userstart = $window[$phase . 'start'];
        $userend = $window[$phase . 'end'];
        $allowed = ($userstart === 0 || $userstart <= $now) && ($userend === 0 || $now <= $userend);

        return $blocked && $allowed;
    }

    #[\Override]
    public function get_transition_fields(): array {
        return self::DATES;
    }

    #[\Override]
    public function get_event_types(): array {
        return [
            'submissionstart' => 'opensubmission',
            'submissionend' => 'closesubmission',
            'assessmentstart' => 'openassessment',
            'assessmentend' => 'closeassessment',
        ];
    }

    #[\Override]
    public function create_event(stdClass $instance, int $cmid, string $setting, int $time, array $dates): stdClass {
        // The same as workshop_calendar_update(): an opening date is an action event when there is no deadline.
        $type = match ($setting) {
            'submissionstart' => empty($dates['submissionend']) ? CALENDAR_EVENT_TYPE_ACTION : CALENDAR_EVENT_TYPE_STANDARD,
            'assessmentstart' => empty($dates['assessmentend']) ? CALENDAR_EVENT_TYPE_ACTION : CALENDAR_EVENT_TYPE_STANDARD,
            default => CALENDAR_EVENT_TYPE_ACTION,
        };
        return (object) [
            'name' => get_string($setting . 'event', 'mod_workshop', $instance->name),
            'description' => format_module_intro('workshop', $instance, $cmid, false),
            'format' => FORMAT_HTML,
            'modulename' => 'workshop',
            'instance' => $instance->id,
            'type' => $type,
            'eventtype' => $this->get_event_types()[$setting],
            'timestart' => $time,
            'timesort' => $time,
            'timeduration' => 0,
        ];
    }

    #[\Override]
    public function refresh_module_events(stdClass $instance, int $cmid): void {
        global $CFG;
        require_once($CFG->dirroot . '/mod/workshop/lib.php');
        workshop_calendar_update($instance, $cmid);
    }

    #[\Override]
    public function get_pagetypes(): array {
        return ['mod-workshop-view', 'mod-workshop-submission', 'mod-workshop-assessment'];
    }

    /**
     * Shows the current user their own dates in the activity header, which mod_workshop\dates reads from the course
     * module custom data.
     *
     * The user plan of the workshop still shows the workshop dates, as it reads them from the workshop record.
     *
     * @param cm_info $cm The workshop course module.
     * @param array $window The dates of the user.
     * @param bool $extended Whether the user has the bypass now.
     */
    #[\Override]
    public function show_dates_on_page(cm_info $cm, array $window, bool $extended): void {
        $this->override_customdata($cm, $window, array_combine(self::DATES, self::DATES));
    }

    #[\Override]
    public function show_dates_in_course(cm_info $cm, array $window, stdClass $course): void {
        $this->override_customdata($cm, $window, array_combine(self::DATES, self::DATES));
    }

    #[\Override]
    public function get_form_warning(stdClass $instance): ?string {
        if (!empty($instance->phaseswitchassessment)) {
            return get_string('workshopphaseswitchwarning', 'local_modoverrides');
        }
        return get_string('workshopphasewarning', 'local_modoverrides');
    }
}
