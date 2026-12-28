---
id: UC-012
name: applyReachedDates
title: Apply the dates that are reached
actor: Scheduler
package: Upkeep
status: draft
origin: code
sourceOfTruth: code
requirement: RF-012
includes:
extends:
entryPoints:
interface: api
---

# UC-012 Apply the dates that are reached

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/applyReachedDates/README.md) | [Design](../../../design/use-cases/applyReachedDates/README.md) | [Implementation](../../../implementation/use-cases/applyReachedDates/README.md) | [Tests](../../../implementation/use-cases/applyReachedDates/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Scheduler |
| Package | Upkeep |
| Goal | Start and end extensions when their dates arrive, even if nobody opens the activity. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-012 |
| Domain entities | Extension, DateWindow, Override |

## Context

The task **Apply activity overrides** runs every minute.

How it is done: [Add or change an override](page:guides/teachers/add-an-override).

## Preconditions

- Cron runs.

## Postconditions

- Success: Every activity with a date reached since the last run has the right roles.
- Failure: The period is covered again by the next run.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Starts the task. | Finds the activities with an override date, or an activity date that matters, since the last sync. |
| 2 |  | Gives and removes the role in each, then records the time. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 2 | The run fails. | Does not record the time. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-005 | An override only extends. The user gets the role only while the dates of the activity block them and their own dates allow them. |
| RN-006 | The role is never given to a user who is not enrolled, who can view or manage the overrides, or who is a site administrator. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
