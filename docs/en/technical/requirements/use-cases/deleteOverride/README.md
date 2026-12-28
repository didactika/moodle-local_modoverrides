---
id: UC-005
name: deleteOverride
title: Delete an override
actor: Teacher
package: Overrides
status: draft
origin: code
sourceOfTruth: code
requirement: RF-005
includes:
extends:
entryPoints:
interface: screens
---

# UC-005 Delete an override

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/deleteOverride/README.md) | [Design](../../../design/use-cases/deleteOverride/README.md) | [Implementation](../../../implementation/use-cases/deleteOverride/README.md) | [Tests](../../../implementation/use-cases/deleteOverride/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Teacher |
| Package | Overrides |
| Goal | Give a user or a group the dates of the activity again. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-005 |
| Domain entities | Override, Extension, CalendarEvent |

## Context

The bin of an override asks for confirmation before deleting it.

How it is done: [The Overrides page](page:guides/teachers/overrides-page).

## Preconditions

- The teacher has `local/modoverrides:manageoverrides` in a forum or a workshop.
- The override is accessible to the teacher.

## Postconditions

- Success: The override, its events and the role it gave are removed; the deletion is logged.
- Failure: The override stays.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects the bin of an override. | Asks to confirm, naming the user or group. |
| 2 | Selects **Continue**. | Deletes it, updates role and calendar, goes back to the list. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | The teacher cannot access its user or group. | Shows an error. | End |
| A2 | 2 | The teacher cancels. | Goes back to the list. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-005 | An override only extends. The user gets the role only while the dates of the activity block them and their own dates allow them. |
| RN-008 | A date with a calendar event gets one for the user or the group, with a priority. No date gets a hidden event. |
| RN-009 | A person only sees and changes the overrides of the users and groups they can access in the activity. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
