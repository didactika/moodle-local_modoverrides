# Activity overrides (local_activityoverrides)

User and group overrides of activity dates, like the quiz and assignment overrides, for activities that do not have
them. It replaces `local_forumoverrides`: uninstall that plugin before installing this one, never use both.

Supported activities:

| Activity | Dates of the override | What the user can do with them |
|---|---|---|
| Forum | Allow posting from, due date, cut-off date | Post after the forum cut-off date, inside their own dates |
| Workshop | Submissions open and deadline, assessment open and deadline | Submit or assess outside the workshop dates, in the current phase |

An override only extends: the activity dates still block everyone, and the user gets past them only while their own
dates allow it. Other activities (choice, feedback, SCORM, database) check their dates without any capability that lets
a user act outside them, so they can not be supported without changing core.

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
  late or stopped.
- When a user is unenrolled, core removes their roles, ours included, and the plugin does not give it back while they
  are not enrolled. Their overrides are kept, like in quiz and assignment, and apply again if they come back. When a
  user is deleted, their overrides are deleted too, and so are the overrides of a deleted course.
- Like assignment and quiz overrides, each override date with a calendar event gets its own event, for the user or the
  group, with a priority: the calendar, the timeline and the mobile app show the student their own date instead of the
  activity one, and no event when their override has no date.
- The activities look up their own events by activity only when they are saved, so they can pick an override event
  (the forum says it "found more than one record" with developer debugging). The plugin then creates the override
  events again and lets the activity update its own ones, so both end up right.
- When the course is reset, the overrides of its activities are deleted, with their roles and calendar events, like quiz
  and assignment do by default. A local plugin can not add options to the reset form, so they are always deleted.
- An error in the plugin never stops a user from opening an activity or a teacher from changing groups. It is reported
  with `debugging()`, like core does with event observers, and the change is applied on the next visit of the user or
  by the scheduled task.
- Teachers and managers (`local/activityoverrides:manageoverrides` or `:viewoverrides`) are never affected.

### Forum

- The forum's own **Cut-off date** blocks posting for everyone. To have a forum closed by default and open it only to
  some users or groups, set the forum cut-off date in the past and add overrides.
- The due date only changes the dates the student sees, like the forum due date: posting is still allowed after it.
- The forum page header and the course page show when posting opens for the student and their due date, and a
  discussion shows their due date notice.
- The forum shows its "cut-off date reached" or due date notice from core, with no hook to change it. When it does not
  apply to the student, the plugin adds a body class and `styles.css` hides that notice by its place in the page, not by
  its text, so it works in every language.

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

Three functions create, update and delete user or group overrides, in the activities of this plugin (forum, workshop)
and in quizzes and assignments, with their own core overrides:

- `local_activityoverrides_create_overrides`
- `local_activityoverrides_update_overrides`
- `local_activityoverrides_delete_overrides`

Each override is given by `courseid`, the activity by `cmid` or by its `idnumber` in the course, and `userid` or
`groupid`. Create and update also take `settings`, a list of `name` and `value`:

| Activity   | Settings                                                                  | Capability                                |
|------------|---------------------------------------------------------------------------|-------------------------------------------|
| Forum      | `allowpostingfrom`, `duedate`, `cutoffdate`                               | `local/activityoverrides:manageoverrides` |
| Workshop   | `submissionstart`, `submissionend`, `assessmentstart`, `assessmentend`    | `local/activityoverrides:manageoverrides` |
| Quiz       | `timeopen`, `timeclose`, `timelimit`, `attempts`, `password`              | `mod/quiz:manageoverrides`                |
| Assignment | `allowsubmissionsfromdate`, `duedate`, `cutoffdate`, `timelimit`          | `mod/assign:manageoverrides`              |

Dates are timestamps, and 0 means no date. The assignment time limit can only be given when time limits are enabled.

- The overrides are saved as the override form of each activity does, with the same validation, calendar events and
  logs. The quiz ones go through the quiz override manager. The assignment has none, so the plugin does the steps of
  its override page.
- As in the forms, a new override must be for an enrolled user or a group of the course, and the current user must be
  able to access that user or group.
- Update only changes the given settings. A setting given with the activity value is no longer overridden.
- The overrides of a call are saved together: if one fails, none is saved. The error, `wsoverrideerror`, says which one
  and why, such as `Error in overrides[1]: ...`, also when the debug info is not shown.
- Each function returns the `cmid`, `modname` and `id` of each override, in the order given. The id is the one of the
  overrides table of the activity.

## Requirements

Moodle 4.5.
