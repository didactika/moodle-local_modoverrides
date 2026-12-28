---
id: UC-018
name: exportOverrideData
title: Export the override data of a person
status: draft
origin: code
sourceOfTruth: code
---

# UC-018 Export the override data of a person — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/exportOverrideData/README.md) | [Analysis](../../../analysis/use-cases/exportOverrideData/README.md) | **Design** | [Implementation](../../../implementation/use-cases/exportOverrideData/README.md) | [Tests](../../../implementation/use-cases/exportOverrideData/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/exportOverrideData/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `provider::get_contexts_for_userid` | method | `classes/privacy/provider.php:62` |
| `provider::export_user_data` | method | `classes/privacy/provider.php:88` |
| `provider::get_metadata` | method | `classes/privacy/provider.php:47` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `core_privacy` provider | user and contexts | dates of the overrides | — |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_modoverrides`, `local_modoverrides_date` | read |
