---
id: UC-004
name: duplicateOverride
title: Copy an override to someone else
status: draft
origin: code
sourceOfTruth: code
---

# UC-004 Copy an override to someone else — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/duplicateOverride/README.md) | [Analysis](../../../analysis/use-cases/duplicateOverride/README.md) | **Design** | [Implementation](../../../implementation/use-cases/duplicateOverride/README.md) | [Tests](../../../implementation/use-cases/duplicateOverride/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/duplicateOverride/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `overrideedit.php` | page | `overrideedit.php:82` |
| `override_manager::save_override` | method | `classes/local/override_manager.php:359` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `overrideedit.php` | `id`, `action=duplicate` | a new override | `invalidoverrideid` without `id`; validation errors |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_modoverrides`, `local_modoverrides_date` | create |
