---
id: UC-006
name: openOwnDates
title: See my own dates
actor: Student
package: StudentDates
status: draft
origin: code
sourceOfTruth: code
requirement: RF-006
includes:
extends:
entryPoints:
interface: screens
---

# UC-006 See my own dates

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/openOwnDates/README.md) | [Design](../../../design/use-cases/openOwnDates/README.md) | [Implementation](../../../implementation/use-cases/openOwnDates/README.md) | [Tests](../../../implementation/use-cases/openOwnDates/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Student |
| Package | Student dates |
| Goal | Know until when the student can act in an activity. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-006 |
| Domain entities | DateWindow, Override, CalendarEvent, Activity |

## Context

The course page, the activity page, the calendar and the timeline show the dates of the student instead of those of the activity.

How it is done: [See your own dates](page:guides/students/see-your-dates).

## Preconditions

- The student is enrolled and an override of theirs or of their group exists.

## Postconditions

- Success: The student sees their own dates. The course page changes no role.
- Failure: The student sees the dates of the activity.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Opens the course page. | Shows their own dates in the forums and workshops with an override. |
| 2 | Opens one of the activities. | Shows their dates in the activity header. |
| 3 | Opens the calendar. | Moodle shows the events of the override instead of those of the activity. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | No override applies to the student. | Shows the dates of the activity. | End |
| A2 | 2 | The forum cut-off date has passed and the student starts later. | Hides the forum notice and says when they can post. | End |
| A3 | 2 | A forum discussion with a due date other than that of the forum. | Shows the due date notice with the date of the student. | End |
| A4 | 1 | The plugin fails. | Shows the dates of the activity and reports the error in debugging. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-003 | The user override wins. The dates it does not set come from the group overrides of the user, and those that no group sets come from the activity. |
| RN-004 | Several group overrides give the earliest start, where an unset one counts as the activity date, and the latest end among those that set it. No date wins over any date. |
| RN-006 | The role is never given to a user who is not enrolled, who can view or manage the overrides, or who is a site administrator. |
| RN-012 | An error of the plugin never stops a user from opening an activity, or a group change. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
