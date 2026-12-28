---
id: ANA
status: draft
origin: code
sourceOfTruth: code
---

# Analysis

## Analysis classes

Each use case has a boundary. Each main concept has a control that is the only one to change it. A boundary talks to controls, never to the concepts.

![Analysis classes](./class-diagram.svg)

### Overrides

![Analysis classes of Overrides](./class-diagram-overrides.svg)

### Student dates

![Analysis classes of Student dates](./class-diagram-studentdates.svg)

### Web services

![Analysis classes of Web services](./class-diagram-integration.svg)

### Upkeep

![Analysis classes of Upkeep](./class-diagram-upkeep.svg)

### Site data

![Analysis classes of Site data](./class-diagram-sitedata.svg)

## Use-case realizations

| ID | Use case | Collaboration |
| --- | --- | --- |
| UC-001 | [See the overrides of an activity](./use-cases/openOverrides/README.md) | [collaboration](./use-cases/openOverrides/collaboration.svg) |
| UC-002 | [Add an override](./use-cases/createOverride/README.md) | [collaboration](./use-cases/createOverride/collaboration.svg) |
| UC-003 | [Change an override](./use-cases/editOverride/README.md) | [collaboration](./use-cases/editOverride/collaboration.svg) |
| UC-004 | [Copy an override to someone else](./use-cases/duplicateOverride/README.md) | [collaboration](./use-cases/duplicateOverride/collaboration.svg) |
| UC-005 | [Delete an override](./use-cases/deleteOverride/README.md) | [collaboration](./use-cases/deleteOverride/collaboration.svg) |
| UC-006 | [See my own dates](./use-cases/openOwnDates/README.md) | [collaboration](./use-cases/openOwnDates/collaboration.svg) |
| UC-007 | [Post or submit outside the activity dates](./use-cases/participateOutsideDates/README.md) | [collaboration](./use-cases/participateOutsideDates/collaboration.svg) |
| UC-008 | [Read the overrides of an activity from another system](./use-cases/readOverrides/README.md) | [collaboration](./use-cases/readOverrides/collaboration.svg) |
| UC-009 | [Create overrides from another system](./use-cases/createOverrideBatch/README.md) | [collaboration](./use-cases/createOverrideBatch/collaboration.svg) |
| UC-010 | [Change overrides from another system](./use-cases/updateOverrideBatch/README.md) | [collaboration](./use-cases/updateOverrideBatch/collaboration.svg) |
| UC-011 | [Delete overrides from another system](./use-cases/deleteOverrideBatch/README.md) | [collaboration](./use-cases/deleteOverrideBatch/collaboration.svg) |
| UC-012 | [Apply the dates that are reached](./use-cases/applyReachedDates/README.md) | [collaboration](./use-cases/applyReachedDates/collaboration.svg) |
| UC-013 | [Apply the overrides again after a change](./use-cases/reapplyOverrides/README.md) | [collaboration](./use-cases/reapplyOverrides/collaboration.svg) |
| UC-014 | [Delete the overrides that no longer apply](./use-cases/deleteObsoleteOverrides/README.md) | [collaboration](./use-cases/deleteObsoleteOverrides/collaboration.svg) |
| UC-015 | [Repair the calendar events of the overrides](./use-cases/repairCalendarEvents/README.md) | [collaboration](./use-cases/repairCalendarEvents/collaboration.svg) |
| UC-016 | [Include the overrides of an activity in a backup](./use-cases/backupOverrides/README.md) | [collaboration](./use-cases/backupOverrides/collaboration.svg) |
| UC-017 | [Restore an activity with its overrides](./use-cases/restoreOverrides/README.md) | [collaboration](./use-cases/restoreOverrides/collaboration.svg) |
| UC-018 | [Export the override data of a person](./use-cases/exportOverrideData/README.md) | [collaboration](./use-cases/exportOverrideData/collaboration.svg) |
| UC-019 | [Delete the override data of people](./use-cases/deleteOverrideData/README.md) | [collaboration](./use-cases/deleteOverrideData/collaboration.svg) |
