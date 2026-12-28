---
title: Permissions
summary: The capabilities of the plugin and the roles that have them by default.
order: 20
---

| Capability | Name | Context | Default roles | What it allows |
|---|---|---|---|---|
| `local/modoverrides:viewoverrides` | View activity overrides | Activity | Non-editing teacher, Editing teacher, Manager | See the overrides of an activity |
| `local/modoverrides:manageoverrides` | Manage activity overrides | Activity | Editing teacher, Manager | Add, edit, copy and delete overrides |

When the plugin is installed, Moodle copies the permissions of `mod/quiz:viewoverrides` and `mod/quiz:manageoverrides`, so a site that changed those gets the same ones. The table is what a standard site gets.

A user who can only view does not get the buttons that change something. A user with either capability, and a site administrator, is never affected by overrides.

In separate groups, `moodle/site:accessallgroups` decides whether a teacher sees the overrides of all groups. Web services also need `webservice/rest:use`, and for quizzes, assignments and lessons their own `mod/...:manageoverrides` capability.
