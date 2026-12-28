---
id: UC-012
name: applyReachedDates
title: Apply the dates that are reached
status: draft
origin: code
sourceOfTruth: code
---

# UC-012 Apply the dates that are reached — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/applyReachedDates/README.md) | **Analysis** | [Design](../../../design/use-cases/applyReachedDates/README.md) | [Implementation](../../../implementation/use-cases/applyReachedDates/README.md) | [Tests](../../../implementation/use-cases/applyReachedDates/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/applyReachedDates/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| Scheduler | boundary | Where Moodle or the cron starts it. |
| ApplyReachedDatesController | control | Picks the activities to sync. |
| ExtensionController | control | Gives or removes the role. |
| Override | entity | The dates of a user or a group in an activity. |
| Activity | entity | A forum, workshop, quiz, assignment or lesson with its dates. |
| Extension | entity | The role that lets a user act outside the activity dates. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | The control saves the time only at the end. |

## Collaboration

![Collaboration](./collaboration.svg)
