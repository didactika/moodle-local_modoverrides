---
id: UC-014
name: deleteObsoleteOverrides
title: Delete the overrides that no longer apply
actor: System
package: Upkeep
status: draft
origin: code
sourceOfTruth: code
requirement: RF-014
includes:
extends:
entryPoints:
interface: api
---

# UC-014 Delete the overrides that no longer apply

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/deleteObsoleteOverrides/README.md) | [Design](../../../design/use-cases/deleteObsoleteOverrides/README.md) | [Implementation](../../../implementation/use-cases/deleteObsoleteOverrides/README.md) | [Tests](../../../implementation/use-cases/deleteObsoleteOverrides/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | System |
| Package | Upkeep |
| Goal | Keep no override of a deleted group, activity or user, or of a past course period. |
| Type | Secondary, essential |
| Level | User goal |
| Requirement | RF-014 |
| Domain entities | Override, Extension, CalendarEvent |

## Context

Moodle announces deletions and the course reset.

How it is done: [Troubleshooting](page:guides/troubleshooting).

## Preconditions

- Something that has overrides is deleted, or a course is reset.

## Postconditions

- Success: The obsolete overrides, their events and roles are gone.
- Failure: The overrides stay.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Announces the deletion of a group, activity, course content or user. | Deletes the overrides that depend on it, with their dates. |
| 2 |  | Updates roles and calendar where the activity remains. |
| 3 |  | Logs the deletion of each override removed with a group or a user. Those removed with an activity get no log of their own, as the deletion of the activity is already logged. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | A course is reset. | Deletes every override of its activities, without a log for each. | Step 2 |
| A2 | 1 | A group is deleted and the plugin fails. | Reports it without stopping the deletion. | End |
| A3 | 3 | An activity no longer exists, or logging its overrides fails. | Skips it, reporting a failure, and logs those of the other activities. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-012 | An error of the plugin never stops a user from opening an activity, or a group change. |
| RN-014 | A course reset deletes every override of its activities. Unenrolment keeps them. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
