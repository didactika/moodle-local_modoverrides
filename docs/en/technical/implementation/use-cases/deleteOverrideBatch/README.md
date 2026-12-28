---
id: UC-011
name: deleteOverrideBatch
title: Delete overrides from another system
status: draft
origin: code
sourceOfTruth: code
---

# UC-011 Delete overrides from another system — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteOverrideBatch/README.md) | [Analysis](../../../analysis/use-cases/deleteOverrideBatch/README.md) | [Design](../../../design/use-cases/deleteOverrideBatch/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/deleteOverrideBatch/README.md#tests) |

Design: [README](../../../design/use-cases/deleteOverrideBatch/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `delete_overrides` | external function | `classes/external/delete_overrides.php:50` | yes |
| `base::delete` | method | `classes/local/override_handler/base.php:218` | yes |
| `plugin::delete_override` | method | `classes/local/override_handler/plugin.php:97` | yes |
| `quiz::delete_override` | method | `classes/local/override_handler/quiz.php:111` | yes |
| `assign::delete_override` | method | `classes/local/override_handler/assign.php:239` | yes |
| `lesson::delete_override` | method | `classes/local/override_handler/lesson.php:211` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| Deletes in each kind of activity | main flow | `tests/external/override_functions_test.php:283` | passing |
| Updates and deletes a lesson override | main flow | `tests/external/override_functions_test.php:525` | passing |
| A missing override is not deleted | A2 | `tests/external/override_functions_test.php:390` | passing |
| No automated test | A1 |  | not run |
