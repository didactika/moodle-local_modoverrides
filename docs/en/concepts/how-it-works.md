---
title: How it works
summary: The role that lets a student act outside the activity dates, when it is given and taken away, the calendar events, and what happens to unenrolled users.
order: 20
---

Activities have no hook to decide who can act after their dates. While the activity dates block a student and their own dates allow them, the plugin gives them the **Activity dates extended** role in the activity. The role allows the capabilities that teachers already use to act outside the dates:

| Activity | Capability of the role |
|---|---|
| Forum | `mod/forum:canoverridecutoff` |
| Workshop | `mod/workshop:ignoredeadlines` |

Only the plugin assigns the role: it can not be assigned by hand.

## When the role is given and taken away

- **When something changes.** The role is updated when an override is saved or deleted, when the members of a group change, when the activity is updated, when the workshop changes phase and when a user is enrolled in the course again.
- **Every minute.** The scheduled task **Apply activity overrides** gives and takes away the role as dates are reached. It keeps its own time, so the dates reached while cron was stopped are applied on its next run.
- **On time, even without cron.** Whenever the activity checks the access of the user (its pages, the forms it sends and the web services of the mobile app), the plugin checks the current user in that activity, so their extension starts and ends on time.

## The dates the student sees

The student sees their own dates on the activity page, on the course page, in the calendar and on the timeline. In the mobile app, the calendar events show their own dates, and the dates shown on the activity are the ones of the activity.

Like quiz and assignment overrides, each date of an override with a calendar event gets its own event for the user or the group, so Moodle shows each student their own date. When the activity, or a restore, rebuilds the events of an activity with overrides, the plugin repairs them on the next cron, and the scheduled task **Check the calendar events of activity overrides** checks every activity with overrides once an hour.

The forum shows its notices "The cut-off date for posting to this forum is reached" and the due date notice from Moodle core, with no way for a plugin to change them. When they do not apply to the student, the plugin hides them before they are seen. A student whose own dates start after the forum cut-off date is told when they can post instead.

## Unenrolled and deleted users

When a user is unenrolled, Moodle removes their roles, this one included, and the plugin does not give it back while they are not enrolled. Their overrides are kept, as in the quiz and the assignment, and apply again if they come back. Deleting a user or a course deletes their overrides.

## Errors never block anyone

An error in the plugin never stops a user from opening an activity, or a teacher from changing groups. It is reported in the debugging messages of Moodle, and the change is applied on the next visit or by the scheduled task.
