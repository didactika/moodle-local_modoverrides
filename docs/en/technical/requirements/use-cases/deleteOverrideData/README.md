---
id: UC-019
name: deleteOverrideData
title: Delete the override data of people
actor: Administrator
package: SiteData
status: draft
origin: code
sourceOfTruth: code
requirement: RF-017
includes:
extends:
entryPoints:
interface: api
---

# UC-019 Delete the override data of people

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/deleteOverrideData/README.md) | [Design](../../../design/use-cases/deleteOverrideData/README.md) | [Implementation](../../../implementation/use-cases/deleteOverrideData/README.md) | [Tests](../../../implementation/use-cases/deleteOverrideData/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Administrator |
| Package | Site data |
| Goal | Answer a data deletion request. |
| Type | Secondary, essential |
| Level | User goal |
| Requirement | RF-017 |
| Domain entities | Override, Extension, CalendarEvent |

## Context

The privacy tool of Moodle deletes user overrides of one person, of several, or of a whole activity.

How it is done: [Choose who can see and change overrides](page:guides/administrators/choose-who-can-override).

## Preconditions

- A deletion request or an expired context exists in Moodle.

## Postconditions

- Success: The user overrides are gone, with their roles and events.
- Failure: Nothing changes.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Processes a deletion request. | Deletes the user overrides of the person in each activity and applies the rest again. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | The whole activity is purged. | Deletes every user override of the activity; group ones stay. | End |
| A2 | 1 | Several people of one activity. | Deletes theirs. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-005 | An override only extends. The user gets the role only while the dates of the activity block them and their own dates allow them. |
| RN-008 | A date with a calendar event gets one for the user or the group, with a priority. No date gets a hidden event. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
