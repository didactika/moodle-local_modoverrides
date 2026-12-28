---
id: UC-001
name: openOverrides
title: See the overrides of an activity
actor: Teacher
package: Overrides
status: draft
origin: code
sourceOfTruth: code
requirement: RF-001
includes:
extends:
entryPoints:
interface: screens
---

# UC-001 See the overrides of an activity

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/openOverrides/README.md) | [Design](../../../design/use-cases/openOverrides/README.md) | [Implementation](../../../implementation/use-cases/openOverrides/README.md) | [Tests](../../../implementation/use-cases/openOverrides/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Teacher |
| Package | Overrides |
| Goal | Know who has other dates in an activity, and which. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-001 |
| Domain entities | Override, OverrideDate, Activity |

## Context

**Overrides**, in the menu of a forum or a workshop, lists the user overrides; a selector changes to the group ones.

How it is done: [The Overrides page](page:guides/teachers/overrides-page).

## Preconditions

- The teacher has `local/modoverrides:viewoverrides` or `local/modoverrides:manageoverrides` in the activity.

## Postconditions

- Success: The list is shown and nothing changes.
- Failure: Nothing is shown.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects **Overrides** in the activity. | Lists the user overrides with the dates each one sets. |
| 2 | Changes to **Group overrides**. | Lists the group overrides. |
| 3 |  | Marks the dates with no effect and dims the users who are not affected; offers the changes only to who can manage. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | The activity is a quiz, an assignment or a lesson. | Redirects to the overrides page of Moodle. | End |
| A2 | 1 | The activity supports no overrides. | Shows an error. | End |
| A3 | 2 | No group to access, or no user can take part. | Says so and disables the add button. | End |
| A4 | 1 | Separate groups, without access to all. | Lists only the groups and users the teacher can access. | Step 3 |

## Business rules

| ID | Rule |
| --- | --- |
| RN-002 | Only the dates that differ from those of the activity are kept, and at least one must differ. A date of 0 means no date. |
| RN-009 | A person only sees and changes the overrides of the users and groups they can access in the activity. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
