---
id: UC-009
name: createOverrideBatch
title: Create overrides from another system
status: draft
origin: code
sourceOfTruth: code
---

# UC-009 Create overrides from another system — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/createOverrideBatch/README.md) | [Analysis](../../../analysis/use-cases/createOverrideBatch/README.md) | [Design](../../../design/use-cases/createOverrideBatch/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/createOverrideBatch/README.md#tests) |

Design: [README](../../../design/use-cases/createOverrideBatch/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `create_overrides` | external function | `classes/external/create_overrides.php:50` | yes |
| `override_function::process` | method | `classes/external/override_function.php:101` | yes |
| `base::create` | method | `classes/local/override_handler/base.php:175` | yes |
| `plugin::save` | method | `classes/local/override_handler/plugin.php:69` | yes |
| `quiz::save` | method | `classes/local/override_handler/quiz.php:75` | yes |
| `assign::save` | method | `classes/local/override_handler/assign.php:103` | yes |
| `lesson::save` | method | `classes/local/override_handler/lesson.php:92` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| Forum group override by ID number | main flow | `tests/external/override_functions_test.php:113` | passing |
| Quiz user override | main flow | `tests/external/override_functions_test.php:138` | passing |
| Assignment group override | main flow | `tests/external/override_functions_test.php:165` | passing |
| Lesson user override | main flow | `tests/external/override_functions_test.php:442` | passing |
| All or nothing | A2 | `tests/external/override_functions_test.php:303` | passing |
| Invalid overrides are rejected | A2, RN-001 | `tests/external/override_functions_test.php:351` | passing |
| The capability of each activity is required | A2 | `tests/external/override_functions_test.php:839` | passing |
| Separate groups limit what can be written | RN-009 | `tests/external/override_functions_test.php:861` | passing |
| More than 100 overrides | A1 | `tests/external/override_functions_test.php:683` | passing |
