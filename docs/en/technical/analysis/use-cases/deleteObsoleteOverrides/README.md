---
id: UC-014
name: deleteObsoleteOverrides
title: Delete the overrides that no longer apply
status: draft
origin: code
sourceOfTruth: code
---

# UC-014 Delete the overrides that no longer apply — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteObsoleteOverrides/README.md) | **Analysis** | [Design](../../../design/use-cases/deleteObsoleteOverrides/README.md) | [Implementation](../../../implementation/use-cases/deleteObsoleteOverrides/README.md) | [Tests](../../../implementation/use-cases/deleteObsoleteOverrides/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/deleteObsoleteOverrides/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| Moodle | boundary | Where Moodle or the cron starts it. |
| OverrideController | control | Deletes what depends on the deleted thing. |
| ExtensionController | control | Removes roles no longer due. |
| CalendarEventController | control | Removes the events. |
| Override | entity | The dates of a user or a group in an activity. |
| Extension | entity | The role that lets a user act outside the activity dates. |
| CalendarEvent | entity | An event of an override date. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `deleteAll` without events. |
| A2 | The hook callback catches it. |
| A3 | OverrideController skips that activity and goes on with the next one. |

## Collaboration

![Collaboration](./collaboration.svg)
