---
id: UC-015
name: repairCalendarEvents
title: Repair the calendar events of the overrides
actor: System, Scheduler
package: Upkeep
status: draft
origin: code
sourceOfTruth: code
requirement: RF-015
includes:
extends:
entryPoints:
interface: api
---

# UC-015 Repair the calendar events of the overrides

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/repairCalendarEvents/README.md) | [Design](../../../design/use-cases/repairCalendarEvents/README.md) | [Implementation](../../../implementation/use-cases/repairCalendarEvents/README.md) | [Tests](../../../implementation/use-cases/repairCalendarEvents/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | System, Scheduler |
| Package | Upkeep |
| Goal | Keep one right event per override date when the activity rewrites its own events. |
| Type | Secondary, essential |
| Level | User goal |
| Requirement | RF-015 |
| Domain entities | CalendarEvent, Override, Activity |

## Context

The modules find their events by activity only, so they may change those of an override as if they were their own.

How it is done: [Troubleshooting](page:guides/troubleshooting).

## Preconditions

- The activity has overrides.

## Postconditions

- Success: The events are those the overrides should have.
- Failure: The hourly check tries again.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | The module changes a calendar event, or the hourly task starts. | Queues or runs the check of the activity. |
| 2 |  | Compares the events and, if they differ, recreates those of the module and of the overrides. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 2 | The events are already right. | Changes nothing. | End |
| A2 | 1 | The plugin made the change itself. | Ignores it. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-008 | A date with a calendar event gets one for the user or the group, with a priority. No date gets a hidden event. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
