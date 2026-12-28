---
id: UC-001
name: openOverrides
title: See the overrides of an activity
status: draft
origin: code
sourceOfTruth: code
---

# UC-001 See the overrides of an activity — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openOverrides/README.md) | [Analysis](../../../analysis/use-cases/openOverrides/README.md) | **Design** | [Implementation](../../../implementation/use-cases/openOverrides/README.md) | [Tests](../../../implementation/use-cases/openOverrides/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/openOverrides/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `overrides.php` | page | `overrides.php:39` |
| `adapters::require_supported` | method | `classes/local/adapters.php:79` |
| `override_manager::require_read_capability` | method | `classes/local/override_manager.php:574` |
| `override_manager::get_ineffective_dates` | method | `classes/local/override_manager.php:338` |
| `overrides_actions` | output | `classes/output/overrides_actions.php:35` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `overrides.php` | `cmid`, `mode` (`user`, `group`) | the list of one mode | no capability; unsupported activity |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_modoverrides`, `local_modoverrides_date` | read |
