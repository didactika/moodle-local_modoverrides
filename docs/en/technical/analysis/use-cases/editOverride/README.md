---
id: UC-003
name: editOverride
title: Change an override
status: draft
origin: code
sourceOfTruth: code
---

# UC-003 Change an override — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/editOverride/README.md) | **Analysis** | [Design](../../../design/use-cases/editOverride/README.md) | [Implementation](../../../implementation/use-cases/editOverride/README.md) | [Tests](../../../implementation/use-cases/editOverride/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/editOverride/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| EditOverrideView | boundary | The page the actor uses. |
| OverrideController | control | Validates and saves the override. |
| ExtensionController | control | Decides who has the role now. |
| CalendarEventController | control | Changes only the events that differ. |
| Override | entity | The dates of a user or a group in an activity. |
| Extension | entity | The role that lets a user act outside the activity dates. |
| CalendarEvent | entity | An event of an override date. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `canViewOverride` is false. |
| A2 | `validate_data` returns the errors. |
| A3 | The view sends nothing. |
| A4 | The view reloads. |

## Collaboration

![Collaboration](./collaboration.svg)
