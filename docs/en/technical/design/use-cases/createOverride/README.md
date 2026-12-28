---
id: UC-002
name: createOverride
title: Add an override
status: draft
origin: code
sourceOfTruth: code
---

# UC-002 Add an override — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/createOverride/README.md) | [Analysis](../../../analysis/use-cases/createOverride/README.md) | **Design** | [Implementation](../../../implementation/use-cases/createOverride/README.md) | [Tests](../../../implementation/use-cases/createOverride/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/createOverride/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `overrideedit.php` | page | `overrideedit.php:105` |
| `edit_override_form` | form | `classes/form/edit_override_form.php:36` |
| `override_manager::validate_data` | method | `classes/local/override_manager.php:214` |
| `override_manager::save_override` | method | `classes/local/override_manager.php:359` |
| `access_sync::sync_user` | method | `classes/local/access_sync.php:58` |
| `calendar::update_events` | method | `classes/local/calendar.php:69` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `overrideedit.php` | `cmid`, `action=adduser|addgroup` | redirect to the list | no capability; validation errors |
| `override_manager::save_override(array)` | user or group and dates | override id | `invalid_parameter_exception` |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_modoverrides`, `local_modoverrides_date` | create |
| `role_assignments`, `event` | create or delete |
