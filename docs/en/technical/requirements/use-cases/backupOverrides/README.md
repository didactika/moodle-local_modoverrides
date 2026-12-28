---
id: UC-016
name: backupOverrides
title: Include the overrides of an activity in a backup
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

# UC-016 Include the overrides of an activity in a backup

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/backupOverrides/README.md) | [Design](../../../design/use-cases/backupOverrides/README.md) | [Implementation](../../../implementation/use-cases/backupOverrides/README.md) | [Tests](../../../implementation/use-cases/backupOverrides/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Teacher |
| Package | Site data |
| Goal | Have the overrides inside the backup of the activity. |
| Type | Secondary, non-essential |
| Level | User goal |
| Requirement | RF-016 |
| Domain entities | Override, OverrideDate, Activity |

## Context

The backup of Moodle asks the plugin for the data of each forum and workshop.

How it is done: [Troubleshooting](page:guides/troubleshooting).

## Preconditions

- The teacher can back up the activity or its course.

## Postconditions

- Success: The backup holds the group overrides, and the user ones when it includes user data.
- Failure: The backup holds no overrides.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Runs the backup. | Adds the overrides and their dates to the data of each activity. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | The backup has no user data. | Adds only the group overrides. | End |
| A2 | 1 | The activity is not a forum or a workshop. | Adds nothing. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-001 | An override is for one user or one group, never both, and each user or group has at most one in each activity. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
