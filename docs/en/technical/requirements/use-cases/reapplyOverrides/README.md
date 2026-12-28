---
id: UC-013
name: reapplyOverrides
title: Apply the overrides again after a change
actor: System
package: Upkeep
status: draft
origin: code
sourceOfTruth: code
requirement: RF-013
includes:
extends:
entryPoints:
interface: api
---

# UC-013 Apply the overrides again after a change

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/reapplyOverrides/README.md) | [Design](../../../design/use-cases/reapplyOverrides/README.md) | [Implementation](../../../implementation/use-cases/reapplyOverrides/README.md) | [Tests](../../../implementation/use-cases/reapplyOverrides/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | System |
| Package | Upkeep |
| Goal | Keep the roles right when what decides them changes. |
| Type | Secondary, essential |
| Level | User goal |
| Requirement | RF-013 |
| Domain entities | Extension, Override, Activity |

## Context

Moodle announces group membership changes, activity updates, workshop phase switches and enrolments.

How it is done: [Workshops](page:guides/teachers/workshop).

## Preconditions

- The activities involved have overrides.

## Postconditions

- Success: The roles match the new situation.
- Failure: The users are checked again on their next visit or by the task.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Announces the change. | Finds the affected activities. |
| 2 |  | Gives and removes the role of the affected users. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 2 | The activity was updated. | Also repairs its calendar events. | End |
| A2 | 1 | A group change and the plugin fails. | Reports it without stopping the group change. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-005 | An override only extends. The user gets the role only while the dates of the activity block them and their own dates allow them. |
| RN-012 | An error of the plugin never stops a user from opening an activity, or a group change. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
