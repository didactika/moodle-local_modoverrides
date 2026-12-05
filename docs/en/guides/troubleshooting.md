---
title: Troubleshooting
summary: The usual problems, and what causes them.
order: 90
---

| Problem | Possible cause |
|---|---|
| The **Overrides** page is not in the **More** menu | The activity is not a forum or a workshop, or you do not have `local/modoverrides:viewoverrides` |
| A quiz, assignment or lesson opens its own overrides page | Expected: those activities have overrides in Moodle, and the plugin sends you to them |
| "This activity does not support overrides" | The activity is neither supported by the plugin nor has overrides of its own in Moodle |
| A date of an override is marked with a warning icon | It can not extend the activity dates, such as a cut-off date earlier than the forum one, so it has no effect. The icon explains why |
| An override is dimmed and marked with an asterisk | The user can not take part in the activity, or already acts outside its dates, such as a teacher |
| A student with an override still can not post or submit | Their own start has not been reached or their end has passed, they are not enrolled in the course, or the workshop has switched phase |
| An override before the forum cut-off date seems to do nothing | Expected: everyone can post until the forum cut-off date, so the override only matters after it |
| "You are not allowed to post to this forum" after submitting a post | The student's own cut-off date passed while they were writing. The forum checks it when the post is sent, for every student |
| The calendar shows the activity date to a student with an override | The events of the activity were rebuilt and are waiting for the repair on the next cron. Check that cron runs |
| The **Activity dates extended** role can not be assigned by hand | Expected: only the plugin assigns it |

To report a bug or ask for a feature, open an [issue](https://github.com/didactika/moodle-local_modoverrides/issues) with your Moodle and PHP versions, the activity type, the dates of the activity and of the override, and the steps that reproduce the problem.
