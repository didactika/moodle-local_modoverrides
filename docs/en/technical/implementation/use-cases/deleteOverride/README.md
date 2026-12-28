---
id: UC-005
name: deleteOverride
title: Delete an override
status: draft
origin: code
sourceOfTruth: code
---

# UC-005 Delete an override — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteOverride/README.md) | [Analysis](../../../analysis/use-cases/deleteOverride/README.md) | [Design](../../../design/use-cases/deleteOverride/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/deleteOverride/README.md#tests) |

Design: [README](../../../design/use-cases/deleteOverride/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `overridedelete.php` | page | `overridedelete.php:56` | yes |
| `override_manager::delete_overrides` | method | `classes/local/override_manager.php:451` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| A teacher deletes an override | main flow | `tests/behat/manage_overrides.feature:36` | passing |
| Deleting removes the role | RN-005 | `tests/local/override_manager_test.php:211` | passing |
| No automated test | A1, A2 |  | not run |
