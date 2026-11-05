# Forum overrides (local_activityoverrides)

User and group overrides for forum posting dates, like the quiz and assignment overrides.

The forum's own **Cut-off date** blocks posting for everyone. With an override, a teacher gives a user or a group an
extension: they can keep posting after the forum cut-off date, from **Allow posting from** until their own
**Cut-off date**. The override can also set their own **Due date**, like in assignment overrides.

To have a forum closed by default and open it only to some users or groups, set the forum cut-off date in the past
(for example 01/01/2025) and add overrides. This is forum configuration, not something the plugin does.

## How it works

- The **Overrides** tab appears in the forum, in the same place as in quiz and assignment.
- The user override wins. Fields it does not set come from the user's groups: the earliest start, the latest due date
  and the latest cut-off date (no due date or no cut-off date wins).
- The due date only changes the dates the student sees, like the forum due date: posting is still allowed after it.
- Forums have no hook to decide who can post, so while a user is inside their extension and the forum cut-off date
  has passed, the plugin assigns them the **Forum posting extended** role in the forum context. It allows
  `mod/forum:canoverridecutoff`, the same capability teachers use to post after the cut-off date. Only the plugin can
  assign it.
- The role is updated when an override is saved or deleted, when group members change, when the forum is updated,
  when a user is enrolled back in the course, and every minute by the scheduled task **Apply forum overrides**.
  The task keeps its own sync time, so dates reached while it runs or while cron is stopped are applied by the next
  run.
- Whenever the forum calls `require_login()` (forum pages, submitted posts, inline replies and the web services used
  by the mobile app), only the current user is checked in that forum before the forum checks their permissions, so
  their extension starts and ends on time even if cron is late or stopped. It only reads, unless their role is wrong
  for the current time, and the change applies to the same request.
- When a user is unenrolled, core removes their roles, ours included, and the plugin does not give it back while they
  are not enrolled. Their overrides are kept, like in quiz and assignment, and apply again if they come back. When a
  user is deleted, their overrides are deleted too, and so are the overrides of a deleted course.
- A student with an override sees their own dates, like in assignment: the forum page header and the course page show
  when posting opens for them and their due date, and a discussion shows their due date notice.
- The forum shows its "cut-off date reached" or due date notice from core, with no hook to change it. When it does not
  apply to the student, the plugin adds a body class and `styles.css` hides that notice by its place in the page (the
  first information notice of the discussion list or the discussion), not by its text, so it works in every language.
- Like assignment and quiz overrides, each override with a due date gets its own calendar event, for the user or the
  group, with a priority: the calendar, the timeline and the mobile app show the student their own due date instead of
  the forum one, and no event when their override has no due date.
- Core forum code looks up the forum event by forum only when the forum is saved, so it can pick an override event
  (with developer debugging it says it "found more than one record"). The plugin then creates the override events
  again and lets the forum update its own event, so both end up right.
- When the course is reset, the overrides of its forums are deleted, with their roles and calendar events, like quiz and
  assignment do by default: they belong to the previous period. A local plugin can not add options to the reset form,
  so they are always deleted.
- An error in the plugin never stops a user from opening a forum or a teacher from changing groups. It is reported
  with `debugging()`, like core does with event observers, and the change is applied on the next forum visit of the
  user or by the scheduled task.
- Teachers and managers (`local/activityoverrides:manageoverrides` or `:viewoverrides`) are never affected.

## Requirements

Moodle 4.5.
