---
id: UC-007
name: participateOutsideDates
title: Post or submit outside the activity dates
actor: Student
package: StudentDates
status: draft
origin: code
sourceOfTruth: code
requirement: RF-007
includes:
extends:
entryPoints:
interface: screens
---

# UC-007 Post or submit outside the activity dates

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/participateOutsideDates/README.md) | [Design](../../../design/use-cases/participateOutsideDates/README.md) | [Implementation](../../../implementation/use-cases/participateOutsideDates/README.md) | [Tests](../../../implementation/use-cases/participateOutsideDates/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Student |
| Package | Student dates |
| Goal | Post in a forum, or submit or assess in a workshop, inside the own dates. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-007 |
| Domain entities | Extension, DateWindow, Activity |

## Context

The activity decides what the student can do. The plugin checks the student before the activity does, and gives or removes the role **Activity dates extended**.

How it is done: [See your own dates](page:guides/students/see-your-dates).

## Preconditions

- An override applies to the student and the activity dates block them.

## Postconditions

- Success: The student has the role in the activity while their dates allow, and acts as usual.
- Failure: The activity blocks the student as it blocks everyone.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Opens the activity, from the web or the app. | Checks the student and gives the role before the activity checks permissions. |
| 2 | Posts, submits or assesses. | Checks again on sending, and the activity accepts. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | The own dates do not allow now. | Removes the role if present; the activity blocks. | End |
| A2 | 1 | Exempt or not enrolled user. | Gives no role. | End |
| A3 | 1 | The workshop is not in the phase of the date. | Gives no role. | End |
| A4 | 2 | The request calls `require_login()` without the activity, as the page that sends a post does. | The adapter finds the activity from the request. | Step 2 |
| A5 | 1 | The check fails. | Reports it and leaves the student as they were. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-005 | An override only extends. The user gets the role only while the dates of the activity block them and their own dates allow them. |
| RN-006 | The role is never given to a user who is not enrolled, who can view or manage the overrides, or who is a site administrator. |
| RN-012 | An error of the plugin never stops a user from opening an activity, or a group change. |
| RN-013 | Only the plugin assigns the role **Activity dates extended**: it can be assigned by hand in no context. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
