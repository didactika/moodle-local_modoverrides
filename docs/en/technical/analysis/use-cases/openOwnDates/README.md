---
id: UC-006
name: openOwnDates
title: See my own dates
status: draft
origin: code
sourceOfTruth: code
---

# UC-006 See my own dates — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openOwnDates/README.md) | **Analysis** | [Design](../../../design/use-cases/openOwnDates/README.md) | [Implementation](../../../implementation/use-cases/openOwnDates/README.md) | [Tests](../../../implementation/use-cases/openOwnDates/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/openOwnDates/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| OpenOwnDatesView | boundary | The page the actor uses. |
| DateWindowController | control | Resolves the dates of a user from the activity and the overrides. |
| CalendarEventController | control | Holds the events; Moodle picks the one with the best priority. |
| Override | entity | The dates of a user or a group in an activity. |
| Activity | entity | A forum, workshop, quiz, assignment or lesson with its dates. |
| CalendarEvent | entity | An event of an override date. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `getDates` returns nothing. |
| A2 | The view adds the notice `postingopens`. |
| A3 | The view replaces the forum notice. |
| A4 | `hook_callbacks` catches the error (RN-012). |

## Collaboration

![Collaboration](./collaboration.svg)
