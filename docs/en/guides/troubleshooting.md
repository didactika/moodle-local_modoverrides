---
title: Troubleshooting
summary: The usual problems, what causes them and what to do.
order: 90
---

| Symptom | Cause | Solution |
|---|---|---|
| The **Overrides** page is not in the menu of the activity | The activity is not a forum or a workshop, or your role can not view overrides | Look under **More**; see [Permissions](page:reference/permissions) |
| A quiz, assignment or lesson opens its own overrides page | Those activities have overrides in Moodle, and the plugin sends you to them | Use that page |
| "This activity does not support overrides" | The activity is neither supported by the plugin nor has overrides of its own | Change the dates of the activity instead |
| A date of an override has a warning icon | It does not extend the activity dates, such as a cut-off date earlier than the forum one | Set a later end or an earlier start |
| An override is dimmed and marked with an asterisk | The user can not take part in the activity, or already acts outside its dates, such as a teacher | Nothing to do: delete it if it is a mistake |
| A student with an override can not post or submit | Their start has not been reached or their end has passed, they are not enrolled, or the workshop has switched phase | Check the dates, the enrolment and the phase |
| An override before the forum cut-off date seems to do nothing | Everyone can post until the forum cut-off date | Set the student's cut-off date later than the forum one |
| The forum refuses a post when the student sends it | The student's own cut-off date passed while they were writing | Give a later cut-off date |
| Dates change only some time after they are reached | The student has not opened the activity and cron does not run every minute | Check [cron](https://docs.moodle.org/en/Cron) |
| The calendar shows the activity date to a student with an override | The events of the activity were rebuilt and wait for the repair on the next cron | Check that cron runs |
| The **Activity dates extended** role can not be assigned by hand | Only the plugin assigns it | Add an override instead |

To report a bug or ask for a feature, open an [issue](https://github.com/didactika/moodle-local_modoverrides/issues) with your Moodle and PHP versions, the activity type, the dates of the activity and of the override, and the steps that reproduce the problem.
