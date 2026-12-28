---
title: Privacy
summary: What the plugin stores, why, and when it is deleted.
order: 30
---

## What is stored

| Data | Why |
|---|---|
| For a user override: the activity, the user and the dates it sets | To give that user their own dates |
| Calendar events of the override | So the calendar shows the user their own dates |
| A role assignment in the activity, while the extension lasts | To let the user act after the activity dates |

A group override holds no user data. Creating, changing and deleting an override is recorded in the Moodle logs.

## What leaves the site

Nothing. The plugin does not send data to external services.

## When it is deleted

When the override, the user, the activity or the course is deleted, when the course is reset, and when the plugin is uninstalled. The overrides of an unenrolled user are kept, as in the quiz and the assignment, and apply again if they come back.

The privacy requests of Moodle can export and delete the user overrides.
