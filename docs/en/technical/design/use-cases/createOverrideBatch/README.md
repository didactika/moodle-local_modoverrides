---
id: UC-009
name: createOverrideBatch
title: Create overrides from another system
status: draft
origin: code
sourceOfTruth: code
---

# UC-009 Create overrides from another system — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/createOverrideBatch/README.md) | [Analysis](../../../analysis/use-cases/createOverrideBatch/README.md) | **Design** | [Implementation](../../../implementation/use-cases/createOverrideBatch/README.md) | [Tests](../../../implementation/use-cases/createOverrideBatch/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/createOverrideBatch/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `create_overrides` | external function | `classes/external/create_overrides.php:50` |
| `override_function::process` | method | `classes/external/override_function.php:101` |
| `base::create` | method | `classes/local/override_handler/base.php:175` |
| `plugin::save` | method | `classes/local/override_handler/plugin.php:69` |
| `quiz::save` | method | `classes/local/override_handler/quiz.php:75` |
| `assign::save` | method | `classes/local/override_handler/assign.php:103` |
| `lesson::save` | method | `classes/local/override_handler/lesson.php:92` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `local_modoverrides_create_overrides` | `overrides[]` (`courseid`, `cmid` | `idnumber`, `userid` | `groupid`, `settings[]`) | `overrides[]` (`cmid`, `modname`, `id`) | `wstoomanyoverrides`, `wsoverrideerror` |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_modoverrides*`, `quiz_overrides`, `assign_overrides`, `lesson_overrides` | create |
| `event`, `role_assignments` | create |
