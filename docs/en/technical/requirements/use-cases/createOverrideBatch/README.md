---
id: UC-009
name: createOverrideBatch
title: Create overrides from another system
actor: Integration
package: Integration
status: draft
origin: code
sourceOfTruth: code
requirement: RF-009
includes:
extends:
entryPoints:
interface: api
---

# UC-009 Create overrides from another system

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/createOverrideBatch/README.md) | [Design](../../../design/use-cases/createOverrideBatch/README.md) | [Implementation](../../../implementation/use-cases/createOverrideBatch/README.md) | [Tests](../../../implementation/use-cases/createOverrideBatch/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Integration |
| Package | Web services |
| Goal | Give dates to many users or groups in one call, in any of the five activity types. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-009 |
| Domain entities | Override, OverrideDate, Activity |

## Context

`local_modoverrides_create_overrides` saves each override as the form of its activity does, with its checks, calendar events and logs.

How it is done: [Manage overrides through web services](page:guides/developers/manage-overrides-through-web-services).

## Preconditions

- The calling user can manage the overrides of each activity of the call.

## Postconditions

- Success: Every override of the call exists; the ids are returned in the order given.
- Failure: None is saved.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Sends a list of overrides with their settings. | Opens one transaction for the whole list. |
| 2 |  | For each one, checks the capability, the user or group and the settings, and saves it. |
| 3 |  | Returns `cmid`, `modname` and `id` of each. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | More than 100 overrides. | Returns `wstoomanyoverrides`. | End |
| A2 | 2 | One override is not valid or not allowed. | Rolls everything back and returns `wsoverrideerror` with its position. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-001 | An override is for one user or one group, never both, and each user or group has at most one in each activity. |
| RN-002 | Only the dates that differ from those of the activity are kept, and at least one must differ. A date of 0 means no date. |
| RN-007 | The dates are checked as the settings of the activity check them, with the activity date where the override sets none. |
| RN-009 | A person only sees and changes the overrides of the users and groups they can access in the activity. |
| RN-010 | A web service call that writes takes up to 100 overrides and saves all of them or none. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
