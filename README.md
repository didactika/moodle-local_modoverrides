<div align="center">

<img src="pix/icon.svg" width="96" alt="Activity overrides icon">

# Activity overrides for Moodle

*User and group date overrides, like the quiz and assignment ones, for the activities that do not have them*

[![Release](https://img.shields.io/github/v/release/didactika/moodle-local_modoverrides?style=flat-square)](https://github.com/didactika/moodle-local_modoverrides/releases)
[![Moodle](https://img.shields.io/badge/Moodle-5.3-f98012?style=flat-square&logo=moodle&logoColor=white)](https://moodle.org)
[![PHP](https://img.shields.io/badge/PHP-8.3+-777bb4?style=flat-square&logo=php&logoColor=white)](https://www.php.net)
[![License](https://img.shields.io/badge/License-GPL_v3-blue?style=flat-square)](LICENSE)

[Overview](#overview) • [Installation](#installation) • [Usage](#usage) • [How it works](#how-it-works) • [Configuration](#configuration) • [Web services](#web-services) • [Troubleshooting](#troubleshooting)

</div>

Activity overrides (`local_modoverrides`) is a Moodle local plugin that gives forums and workshops the user and group overrides that quizzes and assignments already have. A teacher opens the **Overrides** page from the activity menu, chooses a user or a group and sets their own dates. Those students can then post or submit after the activity dates, and they see their own dates on the activity page, on the course page and in the calendar.

> [!NOTE]
> **Overrides give students more time, never less.** Everyone can post in a forum until the forum cut-off date, so an override only takes effect after it: the student can keep posting until their own cut-off date. Give the override a cut-off date later than the forum one.
>
> To close a forum for everyone except some students or groups, set the forum cut-off date in the past and add overrides for them. Workshop deadlines work the same way. A date that would give less time is still saved, but it has no effect and the teacher sees a warning.

## Overview

Quizzes and assignments let a teacher give one student more time, or open the activity later for one group. Forums and workshops do not: their dates are the same for everyone. Activity overrides adds the same overrides to them, with the same page, form and list as the quiz and the assignment.

| Activity | Dates of an override | What the student can do with them |
|---|---|---|
| Forum | Allow posting from, due date, cut-off date | Post after the forum cut-off date, inside their own dates |
| Workshop | Submissions open and deadline, assessment open and deadline | Submit or assess outside the workshop dates, in the current phase |

Other activities, such as choice, feedback, SCORM or database, check their dates without any capability that lets a user act outside them, so they can not be supported without changing Moodle core.

### Which dates a student gets

- **A user override wins.** The dates it does not set come from the student's groups.
- **Group overrides combine.** A student in several groups with overrides gets the earliest start and the latest end of them, and no end date wins over any date.
- **Teachers are never affected.** Users who can view or manage the overrides (`local/modoverrides:viewoverrides` or `:manageoverrides`) and site administrators already act outside the activity dates, so their overrides are not applied.

### Features

- **The Overrides page** of the forum and the workshop, in the same place as in the quiz and the assignment, with user and group overrides that can be added, edited, duplicated and deleted.
- **Warnings about ineffective dates**, after saving and in the list of overrides, for dates that can not extend the activity dates.
- **Each student's own dates** in the activity header, on the course page, in the calendar and on the timeline.
- **Forum notices that fit the student.** A student with an extension does not see "The cut-off date for posting to this forum is reached", and a student whose dates start later is told when they can post.
- **Extensions on time**, applied when the student opens the activity, even if cron is late.
- **Web services** to get, create, update and delete overrides of forums and workshops, and also of quizzes, assignments and lessons through their own Moodle overrides.
- **Course reset, backup and restore, and privacy** handled for every override.

## Installation

> [!IMPORTANT]
> Extensions that start or end while nobody opens the activity, and the repair of the calendar events, run from the scheduled tasks of Moodle, so [cron](https://docs.moodle.org/en/Cron) must run every minute.

**Requirements:** Moodle 5.3, with the PHP version it requires (8.3 or later). Moodle 4.5 to 5.2 have a line of their own (`MOODLE_405_STABLE`) with the same features.

| Moodle | Branch | Releases |
|---|---|---|
| 4.5 to 5.2 | `MOODLE_405_STABLE` | `X.Y.Z-m405` |
| 5.3 | `main` | `X.Y.Z-m503` |

A release is named after the delivery and the lowest Moodle version of the line, so `1.0.0-m405` and `1.0.0-m503` bring the same features to different Moodle versions.

**From a release:** download the latest release ZIP of your line, go to **Site administration → Plugins → Install plugins**, upload the file and follow the prompts.

**From Git:**

```bash
cd /path/to/moodle
git clone --branch main https://github.com/didactika/moodle-local_modoverrides.git public/local/modoverrides
php admin/cli/upgrade.php --non-interactive
```

The plugin directory in Moodle 5.3 is `public/local/modoverrides`.

The installation creates the **Activity dates extended** role, which the plugin assigns by itself (see [How it works](#how-it-works)).

## Usage

### 1. Add an override (teachers)

1. Open the forum or the workshop and select **Overrides**.
2. Choose **Add user override** or **Add group override**.
3. Choose the user or the group, enable the dates to override and set them.
4. Save. The override applies at once.

The list shows each override with its dates, and an icon marks the dates that have no effect, with the reason. From the list an override can be edited, duplicated for another user or group, or deleted.

### 2. What the student sees

The student sees their own dates in the activity header, on the course page, in the calendar and on the timeline. In the mobile app, the calendar events show their own dates, and the dates shown on the activity are the ones of the activity. While their own dates allow it, they can post or submit as if the activity were still open.

### Forum

- The forum's own **cut-off date** blocks posting for everyone. An override lets the student post after it, from **Allow posting from**, if set, until their own cut-off date, or with no limit if their override has none.
- The **due date** only changes the date the student sees, like the forum due date: posting is still allowed after it.
- The forum header and the course page show when posting opens for the student and their due date, and a discussion shows their due date notice.
- The forum shows its "cut-off date reached" and due date notices from Moodle core, with no hook to change them. When they do not apply to the student, the plugin hides them with `styles.css` and the script `local_modoverrides/hide_notice`, which finds them by their text in the language of the student. Other notices, such as a locked discussion, stay visible, and the notice is never seen before it is hidden. A student whose dates start after the forum cut-off date is told when they can post instead.

### Workshop

- The workshop only lets a user submit in the submission phase and assess in the assessment phase. The teacher switches the phases, or the workshop switches to assessment after the submissions deadline if it is set to. An override extends the student inside the current phase only: once the workshop switches phase, nobody can submit, whatever their dates. The override form warns about it.
- The activity header, the course page and the calendar show the student's dates. The user plan of the workshop still shows the workshop dates, and tells an extended student that the deadlines do not apply to them.

## How it works

Activities have no hook to decide who can act after their dates. While the activity dates block a student and their own dates allow them, the plugin assigns them the **Activity dates extended** role in the activity. The role allows `mod/forum:canoverridecutoff` and `mod/workshop:ignoredeadlines`, the capabilities teachers already use, and only the plugin can assign it.

- **When it is applied.** The role is updated when an override is saved or deleted, when group members change, when the activity is updated, when the workshop phase changes, when a user is enrolled back in the course, and every minute by the scheduled task. The task keeps its own sync time, so dates reached while cron was stopped are applied on its next run.
- **On time, even without cron.** Whenever the activity calls `require_login()` (its pages, submitted forms and the web services of the mobile app), the plugin checks the current user in that activity, so their extension starts and ends on time.
- **Built for large sites.** Checking a student only loads their own overrides and those of their groups. The course page only reads, with the same few queries however many activities have overrides. Saving an override only changes the calendar events that differ, users added to a group are synchronised together, and enrolling a user only checks the activities with an override of theirs.
- **Calendar events.** Like quiz and assignment overrides, each override date with an event gets its own event for the user or the group, with a priority, so Moodle shows each student their own date. When an activity or a restore rebuilds the events of an activity with overrides, the ad hoc task `local_modoverrides\task\repair_events` repairs them on the next cron, and a scheduled task checks every activity with overrides once an hour.
- **Unenrolled and deleted users.** When a user is unenrolled, Moodle removes their roles, this one included, and the plugin does not give it back while they are not enrolled. Their overrides are kept, as in the quiz and the assignment, and apply again if they come back. Deleting a user or a course deletes their overrides.
- **Errors never block anyone.** An error in the plugin never stops a user from opening an activity or a teacher from changing groups. It is reported with `debugging()`, and the change is applied on the next visit or by the scheduled task.

Each activity has an adapter in `classes/local/adapter` that gives its dates, the capability that lets a user act outside them, when a user needs it and how the activity shows its dates. Supporting another activity means adding an adapter.

## Configuration

The plugin has no settings: everything is done on the **Overrides** page of each activity.

### Capabilities

| Capability | Context | Default roles | Allows the user to |
|---|---|---|---|
| `local/modoverrides:viewoverrides` | Activity | Non-editing teacher, Editing teacher, Manager | See the overrides of an activity |
| `local/modoverrides:manageoverrides` | Activity | Editing teacher, Manager | Add, edit, duplicate and delete overrides |

### Scheduled tasks

| Task | Default schedule | Purpose |
|---|---|---|
| Apply activity overrides | Every minute | Assigns and removes the role as dates are reached |
| Check the calendar events of activity overrides | Every hour | Repairs the calendar events of activities with overrides |

### Course reset, backup and privacy

- **Course reset:** the overrides of the course activities are deleted, with their roles and calendar events, as the quiz and the assignment do by default. A local plugin can not add options to the reset form, so they are always deleted.
- **Backup and restore:** group overrides are always included in the backup of an activity, and user overrides when user data is included.
- **Privacy:** the plugin implements the Privacy API. It stores the dates overridden for each user, and gives users with an override their own calendar events and the plugin role. This data can be exported and deleted.

## Web services

Four functions get, create, update and delete user or group overrides, in forums and workshops, and in quizzes, assignments and lessons through their own Moodle overrides:

- `local_modoverrides_get_overrides`
- `local_modoverrides_create_overrides`
- `local_modoverrides_update_overrides`
- `local_modoverrides_delete_overrides`

Each override is given by `courseid`, the activity by `cmid` or by its `idnumber` in the course, and `userid` or `groupid`. Create and update also take `settings`, a list of `name` and `value`:

| Activity | Settings | Capability |
|---|---|---|
| Forum | `allowpostingfrom`, `duedate`, `cutoffdate` | `local/modoverrides:manageoverrides` |
| Workshop | `submissionstart`, `submissionend`, `assessmentstart`, `assessmentend` | `local/modoverrides:manageoverrides` |
| Quiz | `timeopen`, `timeclose`, `timelimit`, `attempts`, `password` | `mod/quiz:manageoverrides` |
| Assignment | `allowsubmissionsfromdate`, `duedate`, `cutoffdate`, `timelimit` | `mod/assign:manageoverrides` |
| Lesson | `available`, `deadline`, `timelimit`, `review`, `maxattempts`, `retake`, `password` | `mod/lesson:manageoverrides` |

Dates are timestamps, and 0 means no date. The assignment time limit can only be given when time limits are enabled. In lessons, `review` and `retake` are 0 (no) or 1 (yes), `maxattempts` goes from 0 (unlimited) to 10 as in the form, and an empty `password` lets the user or group in without the lesson password.

- **Same rules as the forms.** Overrides are saved as the override form of each activity saves them, with the same validation, calendar events and logs. Quiz overrides go through the quiz override manager, the assignment override manager handles the deletion and the group order of assignment overrides, and the plugin follows the steps of the lesson override page. A new override must be for an enrolled user or a group of the course, and the current user must be able to access that user or group.
- **Partial updates.** Update only changes the given settings. A setting given as `inherit`, or with the activity value, is no longer overridden, and the user or group gets the activity value. In a create, `inherit` is the same as not giving the setting. If an override would be left without any setting, the error is the same as in the form. As `inherit` is checked before the type of the value, a quiz or lesson password can not be `inherit`.
- **All or nothing.** The overrides of a call are saved together: if one fails, none is saved, and the override caches of the activities are cleared for every override of the call. Every error comes as `wsoverrideerror`, which says which override failed, the code of the original error and its message, such as `Error in overrides[1] (nopermissions): ...`, also when the debug info is not shown.
- **Up to 100 overrides per call**, as they are all saved in one transaction with their roles and calendar events. More must be sent in several calls, or the call fails with `wstoomanyoverrides` and nothing is saved.
- **Results in order.** Each function returns the `cmid`, `modname` and `id` of each override, in the order given. The id is the one of the overrides table of the activity.

`local_modoverrides_get_overrides` takes `courseid`, the activity by `cmid` or `idnumber`, and optionally a `userid` or a `groupid` to get only their override. It returns the overrides of the users and groups the current user can access, each with its `cmid`, `modname`, `id`, `userid` (0 for a group), `groupid` (0 for a user) and every setting that can be overridden in the activity, with the `value` that applies and whether it is `inherited` from the activity. It needs the capability to view the overrides (`local/modoverrides:viewoverrides` or `mod/quiz:viewoverrides`) or to manage them. The passwords of the overrides are returned, as `mod_quiz_get_overrides` does, but the activity password, when inherited, is only returned to those who can manage the overrides.

## Development

The script that hides the forum notices is an AMD module: the source is in `amd/src` and the build that Moodle serves is committed in `amd/build`. Rebuild it with `npx grunt amd` from the root of Moodle. The tests run in a Moodle checkout:

```bash
vendor/bin/phpunit --testsuite local_modoverrides_testsuite
php public/admin/tool/behat/cli/init.php
vendor/bin/behat --config /path/to/behatdata/behatrun/behat/behat.yml --tags=@local_modoverrides
```

The Behat scenarios check the Overrides page, the form and the list, the activities without overrides of the plugin, and that a student with an override sees their own dates and can post or submit after the activity dates, with the forum notice hidden only for them. Overrides can be created in Behat with `the following "local_modoverrides > overrides" exist`, by `activity` (ID number), `user` (username) or `group` (ID number), and the dates they set.

## Troubleshooting

| Problem | Possible cause |
|---|---|
| The **Overrides** page is not in the activity menu | The activity is not a forum or a workshop, or you do not have `local/modoverrides:viewoverrides` |
| A quiz, assignment or lesson opens its own overrides page | Expected: those activities have overrides in Moodle, and the plugin sends you to them |
| "This activity does not support overrides" | The activity is neither supported by the plugin nor has overrides of its own in Moodle |
| A date of an override is marked with a warning icon | It can not extend the activity dates, such as a cut-off date earlier than the forum one, so it has no effect. The icon explains why |
| A student with an override still can not post or submit | Their own start has not been reached or their end has passed, they are not enrolled in the course, or the workshop has switched phase |
| An override before the forum cut-off date seems to do nothing | Expected: everyone can post until the forum cut-off date, so the override only matters after it |
| "You are not allowed to post to this forum" after submitting a post | The student's own cut-off date passed while they were writing. The forum checks it when the post is sent, for every student |
| The calendar shows the activity date to a student with an override | The events of the activity were rebuilt and are waiting for the repair task. Check that cron is running |
| The **Activity dates extended** role can not be assigned by hand | Expected: only the plugin assigns it |

## Getting help

To report a bug or request a feature, please open an [issue](https://github.com/didactika/moodle-local_modoverrides/issues). Include your Moodle and PHP versions, the activity type, the dates of the activity and of the override, and the steps that reproduce the problem.
