---
id: UC-008
name: readOverrides
title: Read the overrides of an activity from another system
status: draft
origin: code
sourceOfTruth: code
---

# UC-008 Read the overrides of an activity from another system — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/readOverrides/README.md) | [Analysis](../../../analysis/use-cases/readOverrides/README.md) | [Design](../../../design/use-cases/readOverrides/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/readOverrides/README.md#tests) |

Design: [README](../../../design/use-cases/readOverrides/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `get_overrides` | external function | `classes/external/get_overrides.php:65` | yes |
| `override_function::get_handler` | method | `classes/external/override_function.php:173` | yes |
| `override_handler\base::get` | method | `classes/local/override_handler/base.php:62` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| Reads overrides with inherited settings | main flow | `tests/external/override_functions_test.php:764` | passing |
| Capabilities needed to read | A4 | `tests/external/override_functions_test.php:804` | passing |
| Separate groups limit the result | RN-009 | `tests/external/override_functions_test.php:873` | passing |
| No automated test | A1, A2, A3 |  | not run |
