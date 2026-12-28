---
id: UC-017
name: restoreOverrides
title: Restore an activity with its overrides
status: draft
origin: code
sourceOfTruth: code
---

# UC-017 Restore an activity with its overrides — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/restoreOverrides/README.md) | **Analysis** | [Design](../../../design/use-cases/restoreOverrides/README.md) | [Implementation](../../../implementation/use-cases/restoreOverrides/README.md) | [Tests](../../../implementation/use-cases/restoreOverrides/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/restoreOverrides/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| BackupApi | boundary | The API the actor uses. |
| OverrideController | control | Creates the restored overrides. |
| ExtensionController | control | Gives the role due. |
| CalendarEventController | control | Creates the events. |
| Override | entity | The dates of a user or a group in an activity. |
| Extension | entity | The role that lets a user act outside the activity dates. |
| CalendarEvent | entity | An event of an override date. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | No mapping for the user. |
| A2 | No mapping for the group. |

## Collaboration

![Collaboration](./collaboration.svg)
