---
id: UC-018
name: exportOverrideData
title: Export the override data of a person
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

# UC-018 Export the override data of a person

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/exportOverrideData/README.md) | [Design](../../../design/use-cases/exportOverrideData/README.md) | [Implementation](../../../implementation/use-cases/exportOverrideData/README.md) | [Tests](../../../implementation/use-cases/exportOverrideData/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Administrator |
| Package | Site data |
| Goal | Answer a data access request. |
| Type | Secondary, essential |
| Level | User goal |
| Requirement | RF-017 |
| Domain entities | Override, OverrideDate |

## Context

The privacy tool of Moodle asks the plugin for the data of the person.

How it is done: [Choose who can see and change overrides](page:guides/administrators/choose-who-can-override).

## Preconditions

- A data request exists in Moodle.

## Postconditions

- Success: The export holds the dates of the user overrides, per activity.
- Failure: Nothing is exported.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Processes an access request. | Writes the dates of each user override of the person. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | The person only has group overrides. | Exports nothing: group overrides hold no user data. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-002 | Only the dates that differ from those of the activity are kept, and at least one must differ. A date of 0 means no date. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
