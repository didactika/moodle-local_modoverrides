---
title: Settings and tasks
summary: The settings, scheduled tasks and role of the plugin.
order: 10
---

## Settings

The plugin has no settings: everything is done on the **Overrides** page of each activity.

## Scheduled tasks

They are in **Site administration > Server > Scheduled tasks**.

| Task | Class | Default schedule | What it does |
|---|---|---|---|
| **Apply activity overrides** | `local_modoverrides\task\sync_overrides` | Every minute | Assigns and removes the role as dates are reached |
| **Check the calendar events of activity overrides** | `local_modoverrides\task\check_events` | Every hour, at a random minute | Repairs the calendar events of the activities with overrides |

The ad hoc task `local_modoverrides\task\repair_events` runs when an activity, or a restore, rebuilds the calendar events of an activity with overrides.

## The Activity dates extended role

The plugin creates this role, which allows `mod/forum:canoverridecutoff` and `mod/workshop:ignoredeadlines`. It assigns it in the activity to a student while their own dates allow them and the activity dates do not. It can not be assigned by hand. See [How it works](page:concepts/how-it-works).

## Course reset, backup and restore

- **Course reset:** the overrides of the activities of the course are deleted, with their roles and calendar events. A local plugin can not add options to the reset form, so they are always deleted.
- **Backup and restore:** group overrides are always included in the backup of an activity, and user overrides when user data is included.
