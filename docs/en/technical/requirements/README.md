---
id: REQ
status: draft
origin: code
sourceOfTruth: code
---

# Requirements

## Index

- [Vision](./vision.md)
- [Actors](./actors.md)
- [Requirements catalogue](./requirements.md)

## Use cases

<!-- use-cases:start -->

19 use cases, 6 actors.

| ID | Use case | Actor | Package | Requirement | Analysis | Design | Implementation | Status |
| --- | --- | --- | --- | --- | --- | --- | --- | --- |
| UC-001 | [See the overrides of an activity](./use-cases/openOverrides/README.md) | [Teacher](./context-teacher.svg) | Overrides | RF-001 | [card](../analysis/use-cases/openOverrides/README.md) | [card](../design/use-cases/openOverrides/README.md) | [card](../implementation/use-cases/openOverrides/README.md) | draft |
| UC-002 | [Add an override](./use-cases/createOverride/README.md) | [Teacher](./context-teacher.svg) | Overrides | RF-002 | [card](../analysis/use-cases/createOverride/README.md) | [card](../design/use-cases/createOverride/README.md) | [card](../implementation/use-cases/createOverride/README.md) | draft |
| UC-003 | [Change an override](./use-cases/editOverride/README.md) | [Teacher](./context-teacher.svg) | Overrides | RF-003 | [card](../analysis/use-cases/editOverride/README.md) | [card](../design/use-cases/editOverride/README.md) | [card](../implementation/use-cases/editOverride/README.md) | draft |
| UC-004 | [Copy an override to someone else](./use-cases/duplicateOverride/README.md) | [Teacher](./context-teacher.svg) | Overrides | RF-004 | [card](../analysis/use-cases/duplicateOverride/README.md) | [card](../design/use-cases/duplicateOverride/README.md) | [card](../implementation/use-cases/duplicateOverride/README.md) | draft |
| UC-005 | [Delete an override](./use-cases/deleteOverride/README.md) | [Teacher](./context-teacher.svg) | Overrides | RF-005 | [card](../analysis/use-cases/deleteOverride/README.md) | [card](../design/use-cases/deleteOverride/README.md) | [card](../implementation/use-cases/deleteOverride/README.md) | draft |
| UC-006 | [See my own dates](./use-cases/openOwnDates/README.md) | [Student](./context-student.svg) | StudentDates | RF-006 | [card](../analysis/use-cases/openOwnDates/README.md) | [card](../design/use-cases/openOwnDates/README.md) | [card](../implementation/use-cases/openOwnDates/README.md) | draft |
| UC-007 | [Post or submit outside the activity dates](./use-cases/participateOutsideDates/README.md) | [Student](./context-student.svg) | StudentDates | RF-007 | [card](../analysis/use-cases/participateOutsideDates/README.md) | [card](../design/use-cases/participateOutsideDates/README.md) | [card](../implementation/use-cases/participateOutsideDates/README.md) | draft |
| UC-008 | [Read the overrides of an activity from another system](./use-cases/readOverrides/README.md) | [Integration](./context-integration.svg) | Integration | RF-008 | [card](../analysis/use-cases/readOverrides/README.md) | [card](../design/use-cases/readOverrides/README.md) | [card](../implementation/use-cases/readOverrides/README.md) | draft |
| UC-009 | [Create overrides from another system](./use-cases/createOverrideBatch/README.md) | [Integration](./context-integration.svg) | Integration | RF-009 | [card](../analysis/use-cases/createOverrideBatch/README.md) | [card](../design/use-cases/createOverrideBatch/README.md) | [card](../implementation/use-cases/createOverrideBatch/README.md) | draft |
| UC-010 | [Change overrides from another system](./use-cases/updateOverrideBatch/README.md) | [Integration](./context-integration.svg) | Integration | RF-010 | [card](../analysis/use-cases/updateOverrideBatch/README.md) | [card](../design/use-cases/updateOverrideBatch/README.md) | [card](../implementation/use-cases/updateOverrideBatch/README.md) | draft |
| UC-011 | [Delete overrides from another system](./use-cases/deleteOverrideBatch/README.md) | [Integration](./context-integration.svg) | Integration | RF-011 | [card](../analysis/use-cases/deleteOverrideBatch/README.md) | [card](../design/use-cases/deleteOverrideBatch/README.md) | [card](../implementation/use-cases/deleteOverrideBatch/README.md) | draft |
| UC-012 | [Apply the dates that are reached](./use-cases/applyReachedDates/README.md) | [Scheduler](./context-scheduler.svg) | Upkeep | RF-012 | [card](../analysis/use-cases/applyReachedDates/README.md) | [card](../design/use-cases/applyReachedDates/README.md) | [card](../implementation/use-cases/applyReachedDates/README.md) | draft |
| UC-013 | [Apply the overrides again after a change](./use-cases/reapplyOverrides/README.md) | [System](./context-system.svg) | Upkeep | RF-013 | [card](../analysis/use-cases/reapplyOverrides/README.md) | [card](../design/use-cases/reapplyOverrides/README.md) | [card](../implementation/use-cases/reapplyOverrides/README.md) | draft |
| UC-014 | [Delete the overrides that no longer apply](./use-cases/deleteObsoleteOverrides/README.md) | [System](./context-system.svg) | Upkeep | RF-014 | [card](../analysis/use-cases/deleteObsoleteOverrides/README.md) | [card](../design/use-cases/deleteObsoleteOverrides/README.md) | [card](../implementation/use-cases/deleteObsoleteOverrides/README.md) | draft |
| UC-015 | [Repair the calendar events of the overrides](./use-cases/repairCalendarEvents/README.md) | [System](./context-system.svg), [Scheduler](./context-scheduler.svg) | Upkeep | RF-015 | [card](../analysis/use-cases/repairCalendarEvents/README.md) | [card](../design/use-cases/repairCalendarEvents/README.md) | [card](../implementation/use-cases/repairCalendarEvents/README.md) | draft |
| UC-016 | [Include the overrides of an activity in a backup](./use-cases/backupOverrides/README.md) | [Teacher](./context-teacher.svg) | SiteData | RF-016 | [card](../analysis/use-cases/backupOverrides/README.md) | [card](../design/use-cases/backupOverrides/README.md) | [card](../implementation/use-cases/backupOverrides/README.md) | draft |
| UC-017 | [Restore an activity with its overrides](./use-cases/restoreOverrides/README.md) | [Teacher](./context-teacher.svg) | SiteData | RF-016 | [card](../analysis/use-cases/restoreOverrides/README.md) | [card](../design/use-cases/restoreOverrides/README.md) | [card](../implementation/use-cases/restoreOverrides/README.md) | draft |
| UC-018 | [Export the override data of a person](./use-cases/exportOverrideData/README.md) | [Administrator](./context-administrator.svg) | SiteData | RF-017 | [card](../analysis/use-cases/exportOverrideData/README.md) | [card](../design/use-cases/exportOverrideData/README.md) | [card](../implementation/use-cases/exportOverrideData/README.md) | draft |
| UC-019 | [Delete the override data of people](./use-cases/deleteOverrideData/README.md) | [Administrator](./context-administrator.svg) | SiteData | RF-017 | [card](../analysis/use-cases/deleteOverrideData/README.md) | [card](../design/use-cases/deleteOverrideData/README.md) | [card](../implementation/use-cases/deleteOverrideData/README.md) | draft |

### Use-case diagram

![Use cases](./use-case-overview.svg)

### By actor

#### Administrator

![Administrator](./use-cases-administrator.svg)

#### Integration

![Integration](./use-cases-integration.svg)

#### Scheduler

![Scheduler](./use-cases-scheduler.svg)

#### Student

![Student](./use-cases-student.svg)

#### System

![System](./use-cases-system.svg)

#### Teacher

![Teacher](./use-cases-teacher.svg)

### By package

#### Overrides

![Overrides](./use-cases-package_overrides.svg)

#### StudentDates

![StudentDates](./use-cases-package_studentdates.svg)

#### Integration

![Integration](./use-cases-package_integration.svg)

#### Upkeep

![Upkeep](./use-cases-package_upkeep.svg)

#### SiteData

![SiteData](./use-cases-package_sitedata.svg)

<!-- use-cases:end -->

## Conventions

- The context diagram of an actor shows the situations the actor can be in; each arrow is a use case.
- The specification of a use case is a conversation between the actor and the system: a bold line is the main flow, a dashed one an alternative and a dotted one giving up. The codes `A1`, `A2`... are those of its alternative flows.
