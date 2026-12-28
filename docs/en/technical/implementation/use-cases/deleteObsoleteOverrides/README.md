---
id: UC-014
name: deleteObsoleteOverrides
title: Delete the overrides that no longer apply
status: draft
origin: code
sourceOfTruth: code
---

# UC-014 Delete the overrides that no longer apply — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteObsoleteOverrides/README.md) | [Analysis](../../../analysis/use-cases/deleteObsoleteOverrides/README.md) | [Design](../../../design/use-cases/deleteObsoleteOverrides/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/deleteObsoleteOverrides/README.md#tests) |

Design: [README](../../../design/use-cases/deleteObsoleteOverrides/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `override_manager::delete_for_group` | method | `classes/local/override_manager.php:496` | yes |
| `observer::course_module_deleted` | method | `classes/observer.php:95` | yes |
| `observer::course_content_deleted` | method | `classes/observer.php:109` | yes |
| `observer::user_deleted` | method | `classes/observer.php:154` | yes |
| `observer::course_reset_ended` | method | `classes/observer.php:139` | yes |
| `hook_callbacks::after_group_deleted` | method | `classes/local/hook_callbacks.php:197` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| Group deleted | main flow | `tests/local/hook_callbacks_test.php:95` | passing |
| Forum deleted | main flow | `tests/local/hook_callbacks_test.php:124` | passing |
| Course deleted | main flow | `tests/local/hook_callbacks_test.php:170` | passing |
| User deleted | main flow | `tests/local/hook_callbacks_test.php:155` | passing |
| Course reset | A1 | `tests/local/calendar_test.php:180` | passing |
| No automated test | A2 |  | not run |
