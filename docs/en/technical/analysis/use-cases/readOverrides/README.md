---
id: UC-008
name: readOverrides
title: Read the overrides of an activity from another system
status: draft
origin: code
sourceOfTruth: code
---

# UC-008 Read the overrides of an activity from another system — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/readOverrides/README.md) | **Analysis** | [Design](../../../design/use-cases/readOverrides/README.md) | [Implementation](../../../implementation/use-cases/readOverrides/README.md) | [Tests](../../../implementation/use-cases/readOverrides/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/readOverrides/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| OverridesApi | boundary | The API the actor uses. |
| ActivityController | control | Finds the activity and its values. |
| OverrideController | control | Reads the overrides the user can access. |
| Activity | entity | A forum, workshop, quiz, assignment or lesson with its dates. |
| Override | entity | The dates of a user or a group in an activity. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | The API rejects the parameters. |
| A2 | `findActivity` fails. |
| A3 | No handler for the activity. |
| A4 | The control checks the capability. |

## Collaboration

![Collaboration](./collaboration.svg)
