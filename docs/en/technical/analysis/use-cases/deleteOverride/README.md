---
id: UC-005
name: deleteOverride
title: Delete an override
status: draft
origin: code
sourceOfTruth: code
---

# UC-005 Delete an override — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteOverride/README.md) | **Analysis** | [Design](../../../design/use-cases/deleteOverride/README.md) | [Implementation](../../../implementation/use-cases/deleteOverride/README.md) | [Tests](../../../implementation/use-cases/deleteOverride/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/deleteOverride/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| DeleteOverrideView | boundary | The page the actor uses. |
| OverrideController | control | Deletes the override and records it. |
| ExtensionController | control | Removes the role no longer due. |
| CalendarEventController | control | Removes the events no longer due. |
| Override | entity | The dates of a user or a group in an activity. |
| Extension | entity | The role that lets a user act outside the activity dates. |
| CalendarEvent | entity | An event of an override date. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `canViewOverride` is false. |
| A2 | The view sends nothing. |

## Collaboration

![Collaboration](./collaboration.svg)
