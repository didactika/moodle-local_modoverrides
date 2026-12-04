# Activity overrides (local_modoverrides)

User and group overrides of activity dates, like the quiz and assignment overrides, for activities that do not have
them. It replaces `local_forumoverrides`: uninstall that plugin before installing this one, never use both.

Supported activities:

| Activity | Dates of the override | What the user can do with them |
|---|---|---|
| Forum | Allow posting from, due date, cut-off date | Post after the forum cut-off date, inside their own dates |
| Workshop | Submissions open and deadline, assessment open and deadline | Submit or assess outside the workshop dates, in the current phase |

An override only extends: the activity dates still block everyone, and the user gets past them only while their own
dates allow it. An override that tries to restrict, such as a cut-off date earlier than the forum one, is saved, but the
teacher is warned after saving it and in the list of overrides that those dates have no effect.

Other activities (choice, feedback, SCORM, database) check their dates without any capability that lets a user act
outside them, so they can not be supported without changing core.

## How it works

- The **Overrides** tab appears in the supported activities, in the same place as in quiz and assignment.
- The user override wins. Dates it does not set come from the user's groups: the earliest start and the latest end (no
  date wins).
- The plugin keeps the overrides, groups, roles, calendar events, course reset, backups and privacy. Each activity has
  an adapter (`classes/local/adapter`) that gives its dates, the capability that lets a user act outside them, when a
  user needs it and how the activity shows its dates. Supporting another activity means adding an adapter.
- Activities have no hook to decide who can act after their dates, so while the activity dates block a user and their
  own dates allow them, the plugin assigns them the **Activity dates extended** role in the activity context. It allows
  `mod/forum:canoverridecutoff` and `mod/workshop:ignoredeadlines`, the same capabilities teachers use. Only the plugin
  can assign it.
- The role is updated when an override is saved or deleted, when group members change, when the activity is updated,
  when the workshop phase changes, when a user is enrolled back in the course, and every minute by the scheduled task
  **Apply activity overrides**. The task keeps its own sync time, so dates reached while it runs or while cron is
  stopped are applied by the next run.
- Whenever the activity calls `require_login()` (its pages, submitted forms and the web services used by the mobile
  app), only the current user is checked in that activity, so their extension starts and ends on time even if cron is
  late or stopped. Only their own overrides and those of their groups are loaded, however many the activity has.
- The course page only shows each student their own dates and does not change roles, as nothing can be posted or
  submitted from it. It runs the same few queries however many activities of the course have overrides, and one for a
  student without any.
- Saving an override only changes the calendar events that differ, users added to a group are synchronised together,
  and enrolling a user only checks the activities with an override of theirs, so bulk changes such as a cohort sync stay
  cheap.
- When a user is unenrolled, core removes their roles, ours included, and the plugin does not give it back while they
  are not enrolled. Their overrides are kept, like in quiz and assignment, and apply again if they come back. When a
  user is deleted, their overrides are deleted too, and so are the overrides of a deleted course.
- Like assignment and quiz overrides, each override date with a calendar event gets its own event, for the user or the
  group, with a priority: the calendar, the timeline and the mobile app show the student their own date instead of the
  activity one, and no event when their override has no date.
- The activities look up their own events by activity only when they are saved, so they can pick an override event
  (the forum says it "found more than one record" with developer debugging). The plugin then creates the override
  events again and lets the activity update its own ones, so both end up right.
- Moodle also creates the events of the activities again outside their forms, such as when it refreshes the events of
  the modules after a restore. The plugin listens to the calendar events of the supported activities: when one of
  them changes events of an activity with overrides, an ad hoc task (`local_modoverrides\task\repair_events`) runs
  on the next cron and repairs them if they are not right. It runs later, not while the activity is still going
  through its events, and the plugin ignores its own changes. The scheduled task **Check the calendar events of
  activity overrides** checks every activity with overrides once an hour, for any other way the events can go wrong.
- The overrides pages of the plugin only open for forums and workshops. A quiz, assignment or lesson is sent to its own
  overrides page in Moodle, and any other activity gets the error "This activity does not support overrides".
- When the course is reset, the overrides of its activities are deleted, with their roles and calendar events, like quiz
  and assignment do by default. A local plugin can not add options to the reset form, so they are always deleted.
- An error in the plugin never stops a user from opening an activity or a teacher from changing groups. It is reported
  with `debugging()`, like core does with event observers, and the change is applied on the next visit of the user or
  by the scheduled task.
- Teachers and managers (`local/modoverrides:manageoverrides` or `:viewoverrides`) are never affected.

### Forum

- The forum's own **Cut-off date** blocks posting for everyone. To have a forum closed by default and open it only to
  some users or groups, set the forum cut-off date in the past and add overrides.
- The due date only changes the dates the student sees, like the forum due date: posting is still allowed after it.
- The forum page header and the course page show when posting opens for the student and their due date, and a
  discussion shows their due date notice.
- The forum shows its "cut-off date reached" or due date notice from core, with no hook to change it. When it does not
  apply to the student, the plugin adds a body class, and `styles.css` keeps the information notices of the discussion
  list or the discussion hidden until the script `local_modoverrides/hide_notice` has found the ones of the forum dates by
  their text, which the page gives in the language of the student. Only those are hidden, and the other notices, such as
  a locked discussion, are shown. The notice is never seen before it is hidden.
- Before their own posting start, a student whose dates open after the forum cut-off date can not post yet, but the
  forum would tell them they can no longer post. Its notice is hidden for them too, and the plugin tells them when they
  can post.

### Workshop

- The workshop only lets a user submit in the submission phase and assess in the assessment phase, and its phases are
  switched by the teacher, or automatically after the submissions deadline if the workshop is set to. An override
  extends the user inside the current phase only: once the workshop switches phase, nobody can submit, whatever their
  dates. The override form warns about it.
- `mod/workshop:ignoredeadlines` ignores both the submission and the assessment dates, but as the workshop only allows
  one of them in each phase, the user only gets it for the dates of the current phase.
- The activity header, the course page and the calendar show the dates of the student. The user plan of the workshop
  still shows the workshop dates, and tells an extended student that the deadlines do not apply to them.

## Web services

Four functions get, create, update and delete user or group overrides, in the activities of this plugin (forum,
workshop) and in quizzes, assignments and lessons, with their own core overrides:

- `local_modoverrides_get_overrides`
- `local_modoverrides_create_overrides`
- `local_modoverrides_update_overrides`
- `local_modoverrides_delete_overrides`

Each override is given by `courseid`, the activity by `cmid` or by its `idnumber` in the course, and `userid` or
`groupid`. Create and update also take `settings`, a list of `name` and `value`:

| Activity   | Settings                                                                            | Capability                                |
|------------|-------------------------------------------------------------------------------------|-------------------------------------------|
| Forum      | `allowpostingfrom`, `duedate`, `cutoffdate`                                         | `local/modoverrides:manageoverrides` |
| Workshop   | `submissionstart`, `submissionend`, `assessmentstart`, `assessmentend`              | `local/modoverrides:manageoverrides` |
| Quiz       | `timeopen`, `timeclose`, `timelimit`, `attempts`, `password`                        | `mod/quiz:manageoverrides`                |
| Assignment | `allowsubmissionsfromdate`, `duedate`, `cutoffdate`, `timelimit`                    | `mod/assign:manageoverrides`              |
| Lesson     | `available`, `deadline`, `timelimit`, `review`, `maxattempts`, `retake`, `password` | `mod/lesson:manageoverrides`              |

Dates are timestamps, and 0 means no date. The assignment time limit can only be given when time limits are enabled.
In lessons, `review` and `retake` are 0 (no) or 1 (yes), `maxattempts` goes from 0 (unlimited) to 10 as in the form, and
an empty `password` lets the user or group in without the lesson password.

- The overrides are saved as the override form of each activity does, with the same validation, calendar events and
  logs. Quiz overrides use the quiz override manager. The assignment override manager handles deletion and group
  ordering. The plugin follows the lesson override page when saving lesson overrides.
- As in the forms, a new override must be for an enrolled user or a group of the course, and the current user must be
  able to access that user or group.
- Update only changes the given settings. A setting given as `inherit`, or with the activity value, is no longer
  overridden, and the user or group gets the activity value. In a create, `inherit` is the same as not giving the
  setting. If an override would be left without any setting, the error is the same as in the form. As `inherit` is
  checked before the type of the value, a quiz or lesson password can not be `inherit`.
- The overrides of a call are saved together: if one fails, none is saved, and the override caches of the activities
  are cleared for every override of the call. Every error, of validation, permissions, course or activity, comes as
  `wsoverrideerror`, which says which override failed, the code of the original error and its message, such as
  `Error in overrides[1] (nopermissions): ...`, also when the debug info is not shown.
- A call can have up to 100 overrides, as they are all saved in one transaction with their roles and calendar events.
  More must be sent in several calls, or the call fails with `wstoomanyoverrides` and nothing is saved.
- Each function returns the `cmid`, `modname` and `id` of each override, in the order given. The id is the one of the
  overrides table of the activity.

`local_modoverrides_get_overrides` takes `courseid`, the activity by `cmid` or `idnumber`, and optionally a
`userid` or a `groupid` to get only their override. It returns the overrides of the users and groups the current user
can access, each with its `cmid`, `modname`, `id`, `userid` (0 for a group), `groupid` (0 for a user) and every setting
that can be overridden in the activity, with the `value` that applies and whether it is `inherited` from the activity.
It needs the capability to view the overrides (`local/modoverrides:viewoverrides` or `mod/quiz:viewoverrides`) or
to manage them. The passwords of the overrides are returned, as `mod_quiz_get_overrides` does, but the activity
password, when inherited, is only returned to those who can manage the overrides.

## Tests

- PHPUnit: `vendor/bin/phpunit --testsuite local_modoverrides_testsuite`.
- Behat: `vendor/bin/behat --tags=@local_modoverrides`. The scenarios check the overrides tab, the form and the
  list, the pages of the activities without overrides of the plugin, and that a student with an override sees their
  own dates and can post or submit after the activity dates, with the forum notice hidden only for them.
- Overrides can be created in Behat with `the following "local_modoverrides > overrides" exist`, by `activity`
  (ID number), `user` (username) or `group` (ID number), and the dates they set.

## Requirements

Moodle 5.3 (supported branch 5.3 only). Moodle 4.5 through 5.2 uses `MOODLE_405_STABLE`.
