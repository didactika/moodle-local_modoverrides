---
title: Web services
summary: Get, create, update and delete overrides from other systems, in forums and workshops, and in quizzes, assignments and lessons.
order: 20
---

Four functions get, create, update and delete the user and group overrides of an activity. They work in forums and workshops, and in quizzes, assignments and lessons through their own Moodle overrides, so another system can manage every override with the same calls. Add them to an external service and authorise a user who has the capability of the activity.

| Function | Type | What it does |
|---|---|---|
| `local_modoverrides_get_overrides` | read | The overrides of an activity, or of one user or group. |
| `local_modoverrides_create_overrides` | write | Create overrides. |
| `local_modoverrides_update_overrides` | write | Change overrides. |
| `local_modoverrides_delete_overrides` | write | Delete overrides. |

## Which override

Each override is given by `courseid`, the activity by `cmid` or by its `idnumber` in the course, and `userid` or `groupid`. A new override must be for an enrolled user or a group of the course, and the user who calls must be able to access that user or group.

## The settings

Create and update also take `settings`, a list of `name` and `value`.

| Activity | Settings | Capability |
|---|---|---|
| Forum | `allowpostingfrom`, `duedate`, `cutoffdate` | `local/modoverrides:manageoverrides` |
| Workshop | `submissionstart`, `submissionend`, `assessmentstart`, `assessmentend` | `local/modoverrides:manageoverrides` |
| Quiz | `timeopen`, `timeclose`, `timelimit`, `attempts`, `password` | `mod/quiz:manageoverrides` |
| Assignment | `allowsubmissionsfromdate`, `duedate`, `cutoffdate`, `timelimit` | `mod/assign:manageoverrides` |
| Lesson | `available`, `deadline`, `timelimit`, `review`, `maxattempts`, `retake`, `password` | `mod/lesson:manageoverrides` |

- Dates are timestamps, and 0 means no date.
- The time limit of an assignment can only be given when time limits are enabled.
- In lessons, `review` and `retake` are 0 (no) or 1 (yes), `maxattempts` goes from 0 (unlimited) to 10 as in the form, and an empty `password` lets the user or group in without the password of the lesson.

## The rules

- **The same rules as the forms.** Overrides are saved as the override form of each activity saves them, with the same checks, calendar events and logs.
- **Partial updates.** Update only changes the settings given. A setting given as `inherit`, or with the value of the activity, is no longer overridden, and the user or group gets the value of the activity. In a create, `inherit` is the same as not giving the setting. If an override would be left without any setting, the error is the same as in the form. A quiz or lesson password can not be `inherit`.
- **All or nothing.** The overrides of a call are saved together: if one fails, none is saved. Every error comes as `wsoverrideerror`, which says which override failed, the code of the original error and its message, such as `Error in overrides[1] (nopermissions): ...`.
- **Up to 100 overrides per call.** More must be sent in several calls, or the call fails with `wstoomanyoverrides` and nothing is saved.
- **Results in order.** Each function returns the `cmid`, `modname` and `id` of each override, in the order given. The id is the one of the overrides table of the activity.

## Get the overrides

`local_modoverrides_get_overrides` takes `courseid`, the activity by `cmid` or `idnumber`, and optionally a `userid` or a `groupid` to get only their override. It returns the overrides of the users and groups the user who calls can access, each with:

- its `cmid`, `modname` and `id`;
- `userid` (0 for a group) and `groupid` (0 for a user);
- every setting that can be overridden in the activity, with the `value` that applies and whether it is `inherited` from the activity.

It needs the capability to view the overrides (`local/modoverrides:viewoverrides` or `mod/quiz:viewoverrides`) or to manage them. The passwords of the overrides are returned, as `mod_quiz_get_overrides` does, but the password of the activity, when inherited, is only returned to those who can manage the overrides.
