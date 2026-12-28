---
id: UC-011
name: deleteOverrideBatch
title: Delete overrides from another system
status: draft
origin: code
sourceOfTruth: code
---

# UC-011 Delete overrides from another system — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteOverrideBatch/README.md) | [Analysis](../../../analysis/use-cases/deleteOverrideBatch/README.md) | **Design** | [Implementation](../../../implementation/use-cases/deleteOverrideBatch/README.md) | [Tests](../../../implementation/use-cases/deleteOverrideBatch/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/deleteOverrideBatch/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `delete_overrides` | external function | `classes/external/delete_overrides.php:50` |
| `base::delete` | method | `classes/local/override_handler/base.php:218` |
| `plugin::delete_override` | method | `classes/local/override_handler/plugin.php:97` |
| `quiz::delete_override` | method | `classes/local/override_handler/quiz.php:117` |
| `assign::delete_override` | method | `classes/local/override_handler/assign.php:259` |
| `lesson::delete_override` | method | `classes/local/override_handler/lesson.php:211` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `local_modoverrides_delete_overrides` | `overrides[]` (`courseid`, `cmid` | `idnumber`, `userid` | `groupid`) | `overrides[]` (`cmid`, `modname`, `id`) | `wstoomanyoverrides`, `wsoverrideerror` |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_modoverrides*`, `quiz_overrides`, `assign_overrides`, `lesson_overrides` | delete |
| `event`, `role_assignments` | delete |
