---
id: UC-017
name: restoreOverrides
title: Restore an activity with its overrides
status: draft
origin: code
sourceOfTruth: code
---

# UC-017 Restore an activity with its overrides — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/restoreOverrides/README.md) | [Analysis](../../../analysis/use-cases/restoreOverrides/README.md) | **Design** | [Implementation](../../../implementation/use-cases/restoreOverrides/README.md) | [Tests](../../../implementation/use-cases/restoreOverrides/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/restoreOverrides/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `process_local_modoverrides_override` | restore | `backup/moodle2/restore_local_modoverrides_plugin.class.php:50` |
| `process_local_modoverrides_date` | restore | `backup/moodle2/restore_local_modoverrides_plugin.class.php:83` |
| `after_restore_module` | restore | `backup/moodle2/restore_local_modoverrides_plugin.class.php:99` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `restore_local_modoverrides_plugin` | backup data | overrides created | unmapped ones are skipped |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_modoverrides`, `local_modoverrides_date` | create |
| `role_assignments`, `event` | create |
