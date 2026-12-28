---
id: UC-002
name: createOverride
title: Add an override
status: draft
origin: code
sourceOfTruth: code
---

# UC-002 Add an override — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/createOverride/README.md) | **Analysis** | [Design](../../../design/use-cases/createOverride/README.md) | [Implementation](../../../implementation/use-cases/createOverride/README.md) | [Tests](../../../implementation/use-cases/createOverride/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/createOverride/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| CreateOverrideView | boundary | The page the actor uses. |
| OverrideController | control | Validates and saves the override. |
| ExtensionController | control | Decides who has the role now and gives or removes it. |
| CalendarEventController | control | Keeps one calendar event for each date of an override. |
| Override | entity | The dates of a user or a group in an activity. |
| Extension | entity | The role that lets a user act outside the activity dates. |
| CalendarEvent | entity | An event of an override date. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | The form throws `usersnone` or `groupsnone`. |
| A2 | `validate_data` returns the errors. |
| A3 | The view reloads without calling a control. |
| A4 | The view sends nothing. |
| A5 | `getIneffectiveDates` on the saved data. |
| A6 | The view continues as in `duplicateOverride`. |

## Collaboration

![Collaboration](./collaboration.svg)
