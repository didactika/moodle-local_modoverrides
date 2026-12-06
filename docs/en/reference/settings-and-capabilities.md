---
title: Settings and capabilities
summary: Who can see and change overrides, the role of the plugin, its scheduled tasks, and what course reset, backup and privacy do with overrides.
order: 10
---

## Settings

The plugin has no settings: everything is done on the **Overrides** page of each activity.

## Capabilities

| Capability | Who has it by default | What it allows |
|---|---|---|
| `local/modoverrides:viewoverrides` | Non-editing teacher, Editing teacher, Manager | See the overrides of an activity. |
| `local/modoverrides:manageoverrides` | Editing teacher, Manager | Add, edit, copy and delete overrides. |

Both are checked in the activity, so they can be changed for one activity in **Permissions** of the activity. A user who can only view does not get the buttons that change something.

## The Activity dates extended role

The plugin creates the **Activity dates extended** role, which allows `mod/forum:canoverridecutoff` and `mod/workshop:ignoredeadlines`, the capabilities teachers already use to act outside the dates. The plugin assigns it in the activity to a student while their own dates allow them and the activity dates do not, and removes it when they no longer need it. It can not be assigned by hand. See [How it works](page:concepts/how-it-works).

## Scheduled tasks

They are in **Site administration → Server → Scheduled tasks**.

| Task | Default schedule | What it does |
|---|---|---|
| **Apply activity overrides** | Every minute | Assigns and removes the role as dates are reached. |
| **Check the calendar events of activity overrides** | Every hour | Repairs the calendar events of the activities with overrides. |

## Course reset, backup and privacy

- **Course reset:** the overrides of the activities of the course are deleted, with their roles and calendar events, as the quiz and the assignment do by default. A local plugin can not add options to the reset form, so they are always deleted.
- **Backup and restore:** group overrides are always included in the backup of an activity, and user overrides when user data is included.
- **Privacy:** the plugin stores the dates overridden for each user, and gives the users with an override their own calendar events and the role. This data can be exported and deleted from the privacy requests of Moodle.
