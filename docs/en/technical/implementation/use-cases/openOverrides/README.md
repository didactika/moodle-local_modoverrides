---
id: UC-001
name: openOverrides
title: See the overrides of an activity
status: draft
origin: code
sourceOfTruth: code
---

# UC-001 See the overrides of an activity — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openOverrides/README.md) | [Analysis](../../../analysis/use-cases/openOverrides/README.md) | [Design](../../../design/use-cases/openOverrides/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/openOverrides/README.md#tests) |

Design: [README](../../../design/use-cases/openOverrides/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `overrides.php` | page | `overrides.php:39` | yes |
| `adapters::require_supported` | method | `classes/local/adapters.php:79` | yes |
| `override_manager::require_read_capability` | method | `classes/local/override_manager.php:617` | yes |
| `override_manager::get_ineffective_dates` | method | `classes/local/override_manager.php:338` | yes |
| `overrides_actions` | output | `classes/output/overrides_actions.php:35` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| The activities with their own overrides go to their page | A1 | `tests/behat/manage_overrides.feature:89` | passing |
| The unsupported activities get an error | A1, A2 | `tests/local/adapters_test.php:56` | passing |
| A teacher adds, edits and deletes an override in the list | main flow, steps 1 and 3 | `tests/behat/manage_overrides.feature:36` | passing |
| No automated test | A3, A4 |  | not run |
