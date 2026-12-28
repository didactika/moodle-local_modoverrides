---
id: UC-010
name: updateOverrideBatch
title: Change overrides from another system
status: draft
origin: code
sourceOfTruth: code
---

# UC-010 Change overrides from another system — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/updateOverrideBatch/README.md) | [Analysis](../../../analysis/use-cases/updateOverrideBatch/README.md) | **Design** | [Implementation](../../../implementation/use-cases/updateOverrideBatch/README.md) | [Tests](../../../implementation/use-cases/updateOverrideBatch/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/updateOverrideBatch/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `update_overrides` | external function | `classes/external/update_overrides.php:52` |
| `base::update` | method | `classes/local/override_handler/base.php:193` |
| `override_function::process` | method | `classes/external/override_function.php:101` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `local_modoverrides_update_overrides` | `overrides[]` (with `settings[]`) | `overrides[]` (`cmid`, `modname`, `id`) | `wstoomanyoverrides`, `wsoverrideerror` |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_modoverrides*`, `quiz_overrides`, `assign_overrides`, `lesson_overrides` | update |
| `event`, `role_assignments` | create or delete |
