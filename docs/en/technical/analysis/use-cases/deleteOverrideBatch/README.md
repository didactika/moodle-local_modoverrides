---
id: UC-011
name: deleteOverrideBatch
title: Delete overrides from another system
status: draft
origin: code
sourceOfTruth: code
---

# UC-011 Delete overrides from another system — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteOverrideBatch/README.md) | **Analysis** | [Design](../../../design/use-cases/deleteOverrideBatch/README.md) | [Implementation](../../../implementation/use-cases/deleteOverrideBatch/README.md) | [Tests](../../../implementation/use-cases/deleteOverrideBatch/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/deleteOverrideBatch/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| OverridesApi | boundary | The API the actor uses. |
| ActivityController | control | Finds each activity. |
| OverrideController | control | Finds and deletes each override. |
| Activity | entity | A forum, workshop, quiz, assignment or lesson with its dates. |
| Override | entity | The dates of a user or a group in an activity. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | The API counts before starting. |
| A2 | The control rolls back. |

## Collaboration

![Collaboration](./collaboration.svg)
