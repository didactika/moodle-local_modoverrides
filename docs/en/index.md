---
title: Activity overrides
summary: User and group date overrides, like the quiz and assignment ones, for forums and workshops.
order: 1
---

Activity overrides (`local_modoverrides`) is a Moodle local plugin that gives forums and workshops the user and group overrides that quizzes and assignments already have. A teacher opens the **Overrides** page of the activity, chooses a user or a group and sets their own dates. Those students can then post or submit after the activity dates, and they see their own dates on the activity, on the course page and in the calendar.

![The user overrides of a forum, with the dates of each user and the actions of each override](asset:en/overrides-users.png)

> [!IMPORTANT]
> **Overrides give students more time, never less.** Everyone can post in a forum until its cut-off date, so an override only takes effect after it. To close a forum for everyone except some students or groups, set the forum cut-off date in the past and add overrides for them.

It works on Moodle 4.5 to 5.2, and on Moodle 5.3 through a line of its own. See [Compatibility](page:reference/compatibility).

## What it does

| Activity | Dates of an override | What the student can do with them |
|---|---|---|
| Forum | Allow posting from, due date, cut-off date | Post after the forum cut-off date, inside their own dates |
| Workshop | Submissions open and deadline, assessment open and deadline | Submit or assess outside the workshop dates, in the current phase |

- A user override wins over the group ones, and several group overrides combine. See [Which dates a student gets](page:concepts/which-dates-apply).
- A date that can not give more time is saved, marked in the list and explained.
- [Web services](page:reference/web-services) read, create, change and delete overrides of forums and workshops, and also of quizzes, assignments and lessons.
- Overrides are included in the backup of the activity, deleted when the course is reset and covered by the privacy requests of Moodle.

Other activities, such as choice, feedback, SCORM or database, check their dates without any capability that lets a user act outside them, so they can not be supported without changing Moodle core.

## Find your way

| You | Start here |
|---|---|
| Teach | [Quick start](page:getting-started/quick-start), then [Add or change an override](page:guides/teachers/add-an-override) |
| Study | [See your own dates](page:guides/students/see-your-dates) |
| Administer the site | [Installation](page:getting-started/installation), [who can override](page:guides/administrators/choose-who-can-override) and [integrations](page:guides/administrators/let-an-integration-manage-overrides) |
| Integrate another system | [Manage overrides through web services](page:guides/developers/manage-overrides-through-web-services) |
