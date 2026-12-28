---
id: UC-003
name: editOverride
title: Change an override
actor: Teacher
package: Overrides
status: draft
origin: code
sourceOfTruth: code
requirement: RF-003
includes:
extends:
entryPoints:
interface: screens
---

# UC-003 Change an override

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/editOverride/README.md) | [Design](../../../design/use-cases/editOverride/README.md) | [Implementation](../../../implementation/use-cases/editOverride/README.md) | [Tests](../../../implementation/use-cases/editOverride/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Teacher |
| Package | Overrides |
| Goal | Change the dates of a user or a group that already has an override. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-003 |
| Domain entities | Override, OverrideDate, Extension, CalendarEvent |

## Context

The pencil of an override in the list opens its form; the user or group cannot change.

How it is done: [Add or change an override](page:guides/teachers/add-an-override).

## Preconditions

- The teacher has `local/modoverrides:manageoverrides` in a forum or a workshop.
- The override exists and its user or group is accessible to the teacher.

## Postconditions

- Success: The override has the new dates, applied at once.
- Failure: The override stays as it was.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects the pencil of an override. | Shows its dates, and those of the activity where it sets none. |
| 2 | Changes dates and selects **Save**. | Replaces its dates, updates role and calendar, goes back to the list. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | The teacher cannot access its user or group. | Shows an error. | End |
| A2 | 2 | The new dates are not valid. | Shows the errors in the form. | Step 2 |
| A3 | 2 | The teacher cancels. | Goes back to the list. | End |
| A4 | 2 | The teacher reverts to the activity defaults. | Loads them; nothing is saved until **Save**. | Step 2 |

## Business rules

| ID | Rule |
| --- | --- |
| RN-002 | Only the dates that differ from those of the activity are kept, and at least one must differ. A date of 0 means no date. |
| RN-007 | The dates are checked as the settings of the activity check them, with the activity date where the override sets none. |
| RN-009 | A person only sees and changes the overrides of the users and groups they can access in the activity. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
