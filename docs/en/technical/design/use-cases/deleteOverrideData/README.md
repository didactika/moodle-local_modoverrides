---
id: UC-019
name: deleteOverrideData
title: Delete the override data of people
status: draft
origin: code
sourceOfTruth: code
---

# UC-019 Delete the override data of people — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteOverrideData/README.md) | [Analysis](../../../analysis/use-cases/deleteOverrideData/README.md) | **Design** | [Implementation](../../../implementation/use-cases/deleteOverrideData/README.md) | [Tests](../../../implementation/use-cases/deleteOverrideData/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/deleteOverrideData/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `provider::delete_data_for_user` | method | `classes/privacy/provider.php:133` |
| `provider::delete_data_for_users` | method | `classes/privacy/provider.php:145` |
| `provider::delete_data_for_all_users_in_context` | method | `classes/privacy/provider.php:115` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `core_privacy` provider | users and contexts | overrides removed | — |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_modoverrides`, `local_modoverrides_date` | delete |
| `role_assignments`, `event` | delete |
