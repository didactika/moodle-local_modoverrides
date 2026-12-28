---
id: UC-014
name: deleteObsoleteOverrides
title: Delete the overrides that no longer apply
status: draft
origin: code
sourceOfTruth: code
---

# UC-014 Delete the overrides that no longer apply — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteObsoleteOverrides/README.md) | [Analysis](../../../analysis/use-cases/deleteObsoleteOverrides/README.md) | **Design** | [Implementation](../../../implementation/use-cases/deleteObsoleteOverrides/README.md) | [Tests](../../../implementation/use-cases/deleteObsoleteOverrides/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/deleteObsoleteOverrides/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `override_manager::delete_for_group` | method | `classes/local/override_manager.php:497` |
| `override_manager::delete_for_user` | method | `classes/local/override_manager.php:527` |
| `override_manager::fire_deleted_events` | method | `classes/local/override_manager.php:554` |
| `observer::course_module_deleted` | method | `classes/observer.php:95` |
| `observer::course_content_deleted` | method | `classes/observer.php:109` |
| `observer::user_deleted` | method | `classes/observer.php:154` |
| `observer::course_reset_ended` | method | `classes/observer.php:139` |
| `hook_callbacks::after_group_deleted` | method | `classes/local/hook_callbacks.php:197` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `db/events.php`, `db/hooks.php` | deleted subject | overrides removed; deleted events for those of a group or a user | group errors caught; errors logging an activity reported |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_modoverrides`, `local_modoverrides_date` | delete |
| `event`, `role_assignments` | delete |
