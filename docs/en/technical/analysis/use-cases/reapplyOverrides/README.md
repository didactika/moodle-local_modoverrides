---
id: UC-013
name: reapplyOverrides
title: Apply the overrides again after a change
status: draft
origin: code
sourceOfTruth: code
---

# UC-013 Apply the overrides again after a change — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/reapplyOverrides/README.md) | **Analysis** | [Design](../../../design/use-cases/reapplyOverrides/README.md) | [Implementation](../../../implementation/use-cases/reapplyOverrides/README.md) | [Tests](../../../implementation/use-cases/reapplyOverrides/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/reapplyOverrides/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| Moodle | boundary | Where Moodle or the cron starts it. |
| ReapplyOverridesController | control | Receives the change and finds what it affects. |
| ExtensionController | control | Gives or removes the role. |
| CalendarEventController | control | Repairs the events of an updated activity. |
| Override | entity | The dates of a user or a group in an activity. |
| Extension | entity | The role that lets a user act outside the activity dates. |
| CalendarEvent | entity | An event of an override date. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `updateEvents` with repair. |
| A2 | The hook callback catches it. |

## Collaboration

![Collaboration](./collaboration.svg)
