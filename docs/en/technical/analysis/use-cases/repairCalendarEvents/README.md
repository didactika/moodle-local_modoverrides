---
id: UC-015
name: repairCalendarEvents
title: Repair the calendar events of the overrides
status: draft
origin: code
sourceOfTruth: code
---

# UC-015 Repair the calendar events of the overrides — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/repairCalendarEvents/README.md) | **Analysis** | [Design](../../../design/use-cases/repairCalendarEvents/README.md) | [Implementation](../../../implementation/use-cases/repairCalendarEvents/README.md) | [Tests](../../../implementation/use-cases/repairCalendarEvents/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/repairCalendarEvents/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| Moodle | boundary | Where Moodle or the cron starts it. |
| CalendarEventController | control | Compares and recreates the events. |
| Override | entity | The dates of a user or a group in an activity. |
| Activity | entity | A forum, workshop, quiz, assignment or lesson with its dates. |
| CalendarEvent | entity | An event of an override date. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `needsRepair` is false. |
| A2 | `is_updating` is true. |

## Collaboration

![Collaboration](./collaboration.svg)
