---
id: ACT
status: draft
origin: code
sourceOfTruth: code
---

# Actors

| Actor | Type | Goal | Related use cases |
| --- | --- | --- | --- |
| Teacher | Primary | Whoever runs the activity. Sees its overrides with `local/modoverrides:viewoverrides` and changes them with `local/modoverrides:manageoverrides`. | [UC-001](./use-cases/openOverrides/README.md), [UC-002](./use-cases/createOverride/README.md), [UC-003](./use-cases/editOverride/README.md), [UC-004](./use-cases/duplicateOverride/README.md), [UC-005](./use-cases/deleteOverride/README.md), [UC-016](./use-cases/backupOverrides/README.md), [UC-017](./use-cases/restoreOverrides/README.md) |
| Student | Primary | A participant with an override of their own or of one of their groups. Wants to see their dates and act inside them. | [UC-006](./use-cases/openOwnDates/README.md), [UC-007](./use-cases/participateOutsideDates/README.md) |
| Integration | System | Another system that reads and writes overrides through the web services, with a user who holds the capabilities of each activity. | [UC-008](./use-cases/readOverrides/README.md), [UC-009](./use-cases/createOverrideBatch/README.md), [UC-010](./use-cases/updateOverrideBatch/README.md), [UC-011](./use-cases/deleteOverrideBatch/README.md) |
| Administrator | Secondary | Answers the privacy requests of the site. | [UC-018](./use-cases/exportOverrideData/README.md), [UC-019](./use-cases/deleteOverrideData/README.md) |
| System | System | Moodle itself, when it announces a change through hooks and events. | [UC-013](./use-cases/reapplyOverrides/README.md), [UC-014](./use-cases/deleteObsoleteOverrides/README.md), [UC-015](./use-cases/repairCalendarEvents/README.md) |
| Scheduler | System | The cron of Moodle, which runs the scheduled tasks. | [UC-012](./use-cases/applyReachedDates/README.md), [UC-015](./use-cases/repairCalendarEvents/README.md) |

What each capability allows is in [Permissions](page:reference/permissions).
