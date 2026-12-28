---
id: UC-004
name: duplicateOverride
title: Copy an override to someone else
actor: Teacher
package: Overrides
status: draft
origin: code
sourceOfTruth: code
requirement: RF-004
includes:
extends:
entryPoints:
interface: screens
---

# UC-004 Copy an override to someone else

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/duplicateOverride/README.md) | [Design](../../../design/use-cases/duplicateOverride/README.md) | [Implementation](../../../implementation/use-cases/duplicateOverride/README.md) | [Tests](../../../implementation/use-cases/duplicateOverride/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Teacher |
| Package | Overrides |
| Goal | Give the dates of an override to another user or group. |
| Type | Secondary, non-essential |
| Level | User goal |
| Requirement | RF-004 |
| Domain entities | Override, OverrideDate |

## Context

The copy icon opens the form with the same dates and no user or group. The copy of a group override is a group override.

How it is done: [The Overrides page](page:guides/teachers/overrides-page).

## Preconditions

- The teacher has `local/modoverrides:manageoverrides` in a forum or a workshop.
- The override to copy is accessible to the teacher.

## Postconditions

- Success: A second override exists with the same dates.
- Failure: Nothing is saved.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects the copy icon of an override. | Shows its dates and asks for another user or group. |
| 2 | Chooses whom and selects **Save**. | Saves a new override and applies it. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | No user or group is left to choose. | Shows an error. | End |
| A2 | 2 | The one chosen already has an override, or the dates are wrong. | Shows the errors in the form. | Step 2 |
| A3 | 2 | The teacher cancels. | Goes back to the list. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-001 | An override is for one user or one group, never both, and each user or group has at most one in each activity. |
| RN-009 | A person only sees and changes the overrides of the users and groups they can access in the activity. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
