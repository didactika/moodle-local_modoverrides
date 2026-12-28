---
id: UC-009
name: createOverrideBatch
title: Create overrides from another system
status: draft
origin: code
sourceOfTruth: code
---

# UC-009 Create overrides from another system — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/createOverrideBatch/README.md) | **Analysis** | [Design](../../../design/use-cases/createOverrideBatch/README.md) | [Implementation](../../../implementation/use-cases/createOverrideBatch/README.md) | [Tests](../../../implementation/use-cases/createOverrideBatch/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/createOverrideBatch/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| OverridesApi | boundary | The API the actor uses. |
| ActivityController | control | Finds each activity and how its overrides are saved. |
| OverrideController | control | Checks and saves each override. |
| Activity | entity | A forum, workshop, quiz, assignment or lesson with its dates. |
| Override | entity | The dates of a user or a group in an activity. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | The API counts before starting. |
| A2 | The control rolls back and purges the caches. |

## Collaboration

![Collaboration](./collaboration.svg)
