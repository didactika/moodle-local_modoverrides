---
id: UC-011
name: deleteOverrideBatch
title: Delete overrides from another system
actor: Integration
package: Integration
status: draft
origin: code
sourceOfTruth: code
requirement: RF-011
includes:
extends:
entryPoints:
interface: api
---

# UC-011 Delete overrides from another system

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/deleteOverrideBatch/README.md) | [Design](../../../design/use-cases/deleteOverrideBatch/README.md) | [Implementation](../../../implementation/use-cases/deleteOverrideBatch/README.md) | [Tests](../../../implementation/use-cases/deleteOverrideBatch/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Integration |
| Package | Web services |
| Goal | Remove the overrides of users or groups in one call. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-011 |
| Domain entities | Override, Activity |

## Context

`local_modoverrides_delete_overrides` deletes as the delete page of each activity does.

How it is done: [Manage overrides through web services](page:guides/developers/manage-overrides-through-web-services).

## Preconditions

- The calling user can manage the overrides of each activity of the call.

## Postconditions

- Success: The overrides no longer exist; their ids are returned.
- Failure: None is deleted.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Sends the course, activity and user or group of each. | Finds each override and checks the access. |
| 2 |  | Deletes them in one transaction and returns their ids. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | More than 100 overrides. | Returns `wstoomanyoverrides`. | End |
| A2 | 1 | The user or group has no override. | Rolls back and returns `wsoverrideerror`. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-009 | A person only sees and changes the overrides of the users and groups they can access in the activity. |
| RN-010 | A web service call that writes takes up to 100 overrides and saves all of them or none. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
