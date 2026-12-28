---
id: UC-016
name: backupOverrides
title: Include the overrides of an activity in a backup
status: draft
origin: code
sourceOfTruth: code
---

# UC-016 Include the overrides of an activity in a backup — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/backupOverrides/README.md) | **Analysis** | [Design](../../../design/use-cases/backupOverrides/README.md) | [Implementation](../../../implementation/use-cases/backupOverrides/README.md) | [Tests](../../../implementation/use-cases/backupOverrides/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/backupOverrides/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| BackupApi | boundary | The API the actor uses. |
| OverrideController | control | Gives the overrides to the backup. |
| Override | entity | The dates of a user or a group in an activity. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | The query keeps group overrides. |
| A2 | The plugin structure stays empty. |

## Collaboration

![Collaboration](./collaboration.svg)
