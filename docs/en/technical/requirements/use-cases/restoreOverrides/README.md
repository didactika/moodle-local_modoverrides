---
id: UC-017
name: restoreOverrides
title: Restore an activity with its overrides
actor: Teacher
package: SiteData
status: draft
origin: code
sourceOfTruth: code
requirement: RF-016
includes:
extends:
entryPoints:
interface: api
---

# UC-017 Restore an activity with its overrides

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/restoreOverrides/README.md) | [Design](../../../design/use-cases/restoreOverrides/README.md) | [Implementation](../../../implementation/use-cases/restoreOverrides/README.md) | [Tests](../../../implementation/use-cases/restoreOverrides/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Teacher |
| Package | Site data |
| Goal | Get the overrides back, applied, with their dates moved with the course. |
| Type | Secondary, non-essential |
| Level | User goal |
| Requirement | RF-016 |
| Domain entities | Override, OverrideDate, Extension, CalendarEvent |

## Context

The restore of Moodle gives each override to the plugin.

How it is done: [Troubleshooting](page:guides/troubleshooting).

## Preconditions

- The backup holds overrides.

## Postconditions

- Success: The restored activity has its overrides, roles and events.
- Failure: The override is left out.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Restores the backup. | Creates each override with the new user or group and moves its dates. |
| 2 |  | Applies them when the course is restored. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | The user was not restored or there is no user data. | Skips the user override. | Step 2 |
| A2 | 1 | The group was not restored. | Skips the group override. | Step 2 |

## Business rules

| ID | Rule |
| --- | --- |
| RN-001 | An override is for one user or one group, never both, and each user or group has at most one in each activity. |
| RN-005 | An override only extends. The user gets the role only while the dates of the activity block them and their own dates allow them. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
