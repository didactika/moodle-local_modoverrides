---
id: UC-005
name: deleteOverride
title: Delete an override
status: draft
origin: code
sourceOfTruth: code
---

# UC-005 Delete an override — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteOverride/README.md) | [Analysis](../../../analysis/use-cases/deleteOverride/README.md) | **Design** | [Implementation](../../../implementation/use-cases/deleteOverride/README.md) | [Tests](../../../implementation/use-cases/deleteOverride/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/deleteOverride/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `overridedelete.php` | page | `overridedelete.php:56` |
| `override_manager::delete_overrides` | method | `classes/local/override_manager.php:451` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `overridedelete.php` | `id`, `confirm`, `sesskey` | redirect to the list | `invalidoverrideid` |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_modoverrides`, `local_modoverrides_date` | delete |
| `role_assignments`, `event` | delete |
