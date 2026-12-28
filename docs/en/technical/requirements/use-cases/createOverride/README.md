---
id: UC-002
name: createOverride
title: Add an override
actor: Teacher
package: Overrides
status: draft
origin: code
sourceOfTruth: code
requirement: RF-002
includes:
extends:
entryPoints:
interface: screens
---

# UC-002 Add an override

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/createOverride/README.md) | [Design](../../../design/use-cases/createOverride/README.md) | [Implementation](../../../implementation/use-cases/createOverride/README.md) | [Tests](../../../implementation/use-cases/createOverride/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Teacher |
| Package | Overrides |
| Goal | Give a user or a group its own dates in an activity. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-002 |
| Domain entities | Override, OverrideDate, DateWindow, Extension, CalendarEvent |

## Context

**Add user override** or **Add group override** opens a form with the dates of the activity.

How it is done: [Add or change an override](page:guides/teachers/add-an-override).

## Preconditions

- The teacher has `local/modoverrides:manageoverrides` in a forum or a workshop.

## Postconditions

- Success: The override is saved, applied at once, and recorded in the logs.
- Failure: Nothing is saved.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects **Add user override** or **Add group override**. | Asks for the user or group and shows the dates of the activity. |
| 2 | Chooses whom, changes dates and selects **Save**. | Checks them and saves the dates that differ. |
| 3 |  | Gives or removes the role, updates the calendar and goes back to the list. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | No user or group is left to choose. | Shows an error with a link to the list. | End |
| A2 | 2 | The dates are wrong, none differs or there is already an override. | Shows the errors in the form. | Step 2 |
| A3 | 2 | The teacher selects **Revert to activity defaults**. | Loads the dates of the activity again. | Step 2 |
| A4 | 2 | The teacher cancels. | Goes back to the list. | End |
| A5 | 3 | A date does not give more time. | Saves it and warns which one and why. | Step 3 |
| A6 | 2 | The teacher selects **Save and enter another override**. | Saves and opens the form again as a copy. | Step 2 |

## Business rules

| ID | Rule |
| --- | --- |
| RN-001 | An override is for one user or one group, never both, and each user or group has at most one in each activity. |
| RN-002 | Only the dates that differ from those of the activity are kept, and at least one must differ. A date of 0 means no date. |
| RN-005 | An override only extends. The user gets the role only while the dates of the activity block them and their own dates allow them. |
| RN-007 | The dates are checked as the settings of the activity check them, with the activity date where the override sets none. |
| RN-008 | A date with a calendar event gets one for the user or the group, with a priority. No date gets a hidden event. |
| RN-009 | A person only sees and changes the overrides of the users and groups they can access in the activity. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
