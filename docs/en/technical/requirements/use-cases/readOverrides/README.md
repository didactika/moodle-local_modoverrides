---
id: UC-008
name: readOverrides
title: Read the overrides of an activity from another system
actor: Integration
package: Integration
status: draft
origin: code
sourceOfTruth: code
requirement: RF-008
includes:
extends:
entryPoints:
interface: api
---

# UC-008 Read the overrides of an activity from another system

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/readOverrides/README.md) | [Design](../../../design/use-cases/readOverrides/README.md) | [Implementation](../../../implementation/use-cases/readOverrides/README.md) | [Tests](../../../implementation/use-cases/readOverrides/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Integration |
| Package | Web services |
| Goal | Know the overrides of an activity, in any of the five activity types. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-008 |
| Domain entities | Override, OverrideDate, Activity |

## Context

`local_modoverrides_get_overrides` reads forums and workshops from the plugin tables, and quizzes, assignments and lessons from those of Moodle.

How it is done: [Manage overrides through web services](page:guides/developers/manage-overrides-through-web-services).

## Preconditions

- The calling user has the capability to view or manage the overrides of the activity, and a token of a service with the function.

## Postconditions

- Success: The overrides of the accessible users and groups are returned, with every setting and whether it is inherited.
- Failure: An error is returned and nothing changes.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Gives the course, the activity and optionally a user or group. | Finds the activity and checks the capability. |
| 2 |  | Returns each override with its settings; an activity password only to who can manage. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | Both a user and a group are given. | Returns an error. | End |
| A2 | 1 | Both or neither of `cmid` and `idnumber`, or the ID number is not of exactly one activity. | Returns an error. | End |
| A3 | 1 | The activity has no supported overrides. | Returns `wsmodulenotsupported`. | End |
| A4 | 1 | The user lacks the capability. | Returns a permission error. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-009 | A person only sees and changes the overrides of the users and groups they can access in the activity. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
