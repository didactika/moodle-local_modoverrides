---
title: Add or change an override
summary: The form of an override, its buttons, the checks it makes and the warnings about dates that can not give more time.
order: 20
---

This page is for teachers who can manage overrides. The form opens from **Add user override**, **Add group override**, or the pencil or copy icon of an override on the [Overrides page](page:guides/teachers/overrides-page). It is the same for users and groups.

1. In **Override user** (1), search by name or email, or choose a group in **Override group**.
2. To open posting later, tick **Enable** on **Allow posting from** (2) and set the date.
3. Set **Cut-off date** (3), or any other date you want to change.
4. **Revert to activity defaults** (4) puts every date back to the one of the activity. Nothing is saved until you save.
5. Select **Save** (5), or **Save and enter another override** to add the same dates for someone else.

![The form of a forum override with the user (1), Allow posting from (2), the cut-off date (3), Revert to activity defaults (4) and Save (5)](asset:en/override-form.png)

## The user or the group

The list holds the users who can take part in the activity and have no override yet, or the groups of the course, among those you can access. A user or a group has at most one override in each activity, and it can not be changed once saved: to give the same dates to someone else, copy the override.

## The dates

Each date starts as the one of the activity, and only the dates that differ are saved. At least one date must differ. Clearing **Enable** on a date that the activity has gives the user or group no such date: with no cut-off date, for example, they can post with no limit.

| Activity | Dates |
|---|---|
| Forum | **Allow posting from**, **Due date**, **Cut-off date** |
| Workshop | **Open for submissions from**, **Submissions deadline**, **Open for assessment from**, **Deadline for assessment** |

What each date does is in [Forums](page:guides/teachers/forum) and [Workshops](page:guides/teachers/workshop). The form checks the dates as the settings of the activity do. In a forum, the cut-off date must be later than the date posting is allowed from and not earlier than the due date, and the due date can not be earlier than the date posting is allowed from. In a workshop, the phases can not overlap.

The override applies at once: the student gets or loses the extension without waiting for cron.

## Warnings about dates with no effect

A date that does not give more time, such as a cut-off date earlier than the forum one, is saved anyway, and a warning after saving says which date it is and why (1). The list marks the date with an icon (2).

![The list of overrides after saving one whose cut-off date is earlier than the forum one, with the warning (1) and the icon next to the date (2)](asset:en/override-warning.png)

1. Read the warning (1).
2. Find the date marked with the icon (2) and edit the override to set a date later than the one of the activity.
