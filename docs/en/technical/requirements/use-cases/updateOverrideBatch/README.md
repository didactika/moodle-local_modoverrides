---
id: UC-010
name: updateOverrideBatch
title: Change overrides from another system
actor: Integration
package: Integration
status: draft
origin: code
sourceOfTruth: code
requirement: RF-010
includes:
extends:
entryPoints:
interface: api
---

# UC-010 Change overrides from another system

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/updateOverrideBatch/README.md) | [Design](../../../design/use-cases/updateOverrideBatch/README.md) | [Implementation](../../../implementation/use-cases/updateOverrideBatch/README.md) | [Tests](../../../implementation/use-cases/updateOverrideBatch/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Integration |
| Package | Web services |
| Goal | Change some settings of existing overrides without repeating the rest. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-010 |
| Domain entities | Override, OverrideDate, Activity |

## Context

`local_modoverrides_update_overrides` finds each override by its user or group.

How it is done: [Manage overrides through web services](page:guides/developers/manage-overrides-through-web-services).

## Preconditions

- The calling user can manage the overrides of each activity of the call.

## Postconditions

- Success: The overrides have the new values and keep the settings not given.
- Failure: None is changed.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Sends the settings to change of each override. | Finds each existing override and merges its settings with the new ones. |
| 2 |  | Saves them in one transaction and returns their ids. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | More than 100 overrides. | Returns `wstoomanyoverrides`. | End |
| A2 | 1 | The user or group has no override, or a value is not valid. | Rolls back and returns `wsoverrideerror`. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-007 | The dates are checked as the settings of the activity check them, with the activity date where the override sets none. |
| RN-010 | A web service call that writes takes up to 100 overrides and saves all of them or none. |
| RN-011 | An update changes only the settings given. A setting given as `inherit`, or with the activity value, is no longer overridden. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
