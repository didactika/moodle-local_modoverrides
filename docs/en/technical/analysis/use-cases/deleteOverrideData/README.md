---
id: UC-019
name: deleteOverrideData
title: Delete the override data of people
status: draft
origin: code
sourceOfTruth: code
---

# UC-019 Delete the override data of people — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteOverrideData/README.md) | **Analysis** | [Design](../../../design/use-cases/deleteOverrideData/README.md) | [Implementation](../../../implementation/use-cases/deleteOverrideData/README.md) | [Tests](../../../implementation/use-cases/deleteOverrideData/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/deleteOverrideData/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| PrivacyApi | boundary | The API the actor uses. |
| OverrideController | control | Deletes the user overrides. |
| ExtensionController | control | Removes roles no longer due. |
| CalendarEventController | control | Removes their events. |
| Override | entity | The dates of a user or a group in an activity. |
| Extension | entity | The role that lets a user act outside the activity dates. |
| CalendarEvent | entity | An event of an override date. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | The query takes every user. |
| A2 | The query takes the list. |

## Collaboration

![Collaboration](./collaboration.svg)
