---
id: UC-010
name: updateOverrideBatch
title: Change overrides from another system
status: draft
origin: code
sourceOfTruth: code
---

# UC-010 Change overrides from another system — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/updateOverrideBatch/README.md) | [Analysis](../../../analysis/use-cases/updateOverrideBatch/README.md) | [Design](../../../design/use-cases/updateOverrideBatch/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/updateOverrideBatch/README.md#tests) |

Design: [README](../../../design/use-cases/updateOverrideBatch/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `update_overrides` | external function | `classes/external/update_overrides.php:52` | yes |
| `base::update` | method | `classes/local/override_handler/base.php:193` | yes |
| `override_function::process` | method | `classes/external/override_function.php:101` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| Keeps the other settings | main flow, RN-011 | `tests/external/override_functions_test.php:227` | passing |
| The activity value stops overriding | RN-011 | `tests/external/override_functions_test.php:265` | passing |
| `inherit` stops overriding | RN-011 | `tests/external/override_functions_test.php:718` | passing |
| A missing override is not updated | A2 | `tests/external/override_functions_test.php:390` | passing |
| No automated test | A1 |  | not run |
