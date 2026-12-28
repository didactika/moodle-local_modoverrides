---
id: UC-008
name: readOverrides
title: Read the overrides of an activity from another system
status: draft
origin: code
sourceOfTruth: code
---

# UC-008 Read the overrides of an activity from another system — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/readOverrides/README.md) | [Analysis](../../../analysis/use-cases/readOverrides/README.md) | **Design** | [Implementation](../../../implementation/use-cases/readOverrides/README.md) | [Tests](../../../implementation/use-cases/readOverrides/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/readOverrides/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `get_overrides` | external function | `classes/external/get_overrides.php:65` |
| `override_function::get_handler` | method | `classes/external/override_function.php:173` |
| `override_handler\base::get` | method | `classes/local/override_handler/base.php:62` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `local_modoverrides_get_overrides` | `courseid`, `cmid` | `idnumber`, `userid`, `groupid` | `overrides[]` (`cmid`, `modname`, `id`, `userid`, `groupid`, `settings[]`) | parameters, module, permission |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_modoverrides*`, `quiz_overrides`, `assign_overrides`, `lesson_overrides` | read |
