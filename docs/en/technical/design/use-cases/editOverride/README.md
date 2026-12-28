---
id: UC-003
name: editOverride
title: Change an override
status: draft
origin: code
sourceOfTruth: code
---

# UC-003 Change an override — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/editOverride/README.md) | [Analysis](../../../analysis/use-cases/editOverride/README.md) | **Design** | [Implementation](../../../implementation/use-cases/editOverride/README.md) | [Tests](../../../implementation/use-cases/editOverride/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/editOverride/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `overrideedit.php` | page | `overrideedit.php:62` |
| `override_manager::save_override` | method | `classes/local/override_manager.php:359` |
| `override_manager::can_view_override` | method | `classes/local/override_manager.php:587` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `overrideedit.php` | `id` | redirect to the list | `invalidoverrideid`; validation errors |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_modoverrides` | update |
| `local_modoverrides_date` | delete and create |
| `role_assignments`, `event` | create or delete |
