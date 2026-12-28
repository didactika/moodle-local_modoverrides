---
id: UC-016
name: backupOverrides
title: Include the overrides of an activity in a backup
status: draft
origin: code
sourceOfTruth: code
---

# UC-016 Include the overrides of an activity in a backup — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/backupOverrides/README.md) | [Analysis](../../../analysis/use-cases/backupOverrides/README.md) | **Design** | [Implementation](../../../implementation/use-cases/backupOverrides/README.md) | [Tests](../../../implementation/use-cases/backupOverrides/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/backupOverrides/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `backup_local_modoverrides_plugin` | backup | `backup/moodle2/backup_local_modoverrides_plugin.class.php:38` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `define_module_plugin_structure()` | activity, `userinfo` | overrides in the backup | — |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_modoverrides`, `local_modoverrides_date` | read |
