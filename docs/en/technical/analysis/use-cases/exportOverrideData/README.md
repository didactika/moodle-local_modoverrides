---
id: UC-018
name: exportOverrideData
title: Export the override data of a person
status: draft
origin: code
sourceOfTruth: code
---

# UC-018 Export the override data of a person — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/exportOverrideData/README.md) | **Analysis** | [Design](../../../design/use-cases/exportOverrideData/README.md) | [Implementation](../../../implementation/use-cases/exportOverrideData/README.md) | [Tests](../../../implementation/use-cases/exportOverrideData/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/exportOverrideData/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| PrivacyApi | boundary | The API the actor uses. |
| OverrideController | control | Finds and writes the user overrides. |
| Override | entity | The dates of a user or a group in an activity. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | The query finds no context. |

## Collaboration

![Collaboration](./collaboration.svg)
