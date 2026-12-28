---
id: UC-007
name: participateOutsideDates
title: Post or submit outside the activity dates
status: draft
origin: code
sourceOfTruth: code
---

# UC-007 Post or submit outside the activity dates — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/participateOutsideDates/README.md) | [Analysis](../../../analysis/use-cases/participateOutsideDates/README.md) | **Design** | [Implementation](../../../implementation/use-cases/participateOutsideDates/README.md) | [Tests](../../../implementation/use-cases/participateOutsideDates/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/participateOutsideDates/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `local_modoverrides_after_require_login` | callback | `lib.php:34` |
| `hook_callbacks::after_require_login` | method | `classes/local/hook_callbacks.php:111` |
| `access_sync::check_current_user` | method | `classes/local/access_sync.php:84` |
| `forum::is_extended` | method | `classes/local/adapter/forum.php:130` |
| `workshop::is_extended` | method | `classes/local/adapter/workshop.php:116` |
| `forum::get_request_cm` | method | `classes/local/adapter/forum.php:396` |
| `access_sync::apply` | method | `classes/local/access_sync.php:385` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `local_modoverrides_after_require_login` | course and course module | role assigned or removed | caught and reported |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `role_assignments` (`component = local_modoverrides`) | create or delete |
