---
id: UC-002
name: createOverride
title: Add an override
status: draft
origin: code
sourceOfTruth: code
---

# UC-002 Add an override — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/createOverride/README.md) | [Analysis](../../../analysis/use-cases/createOverride/README.md) | [Design](../../../design/use-cases/createOverride/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/createOverride/README.md#tests) |

Design: [README](../../../design/use-cases/createOverride/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `overrideedit.php` | page | `overrideedit.php:105` | yes |
| `edit_override_form` | form | `classes/form/edit_override_form.php:36` | yes |
| `override_manager::validate_data` | method | `classes/local/override_manager.php:214` | yes |
| `override_manager::save_override` | method | `classes/local/override_manager.php:359` | yes |
| `access_sync::sync_user` | method | `classes/local/access_sync.php:58` | yes |
| `calendar::update_events` | method | `classes/local/calendar.php:69` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| A teacher adds, edits and deletes an override | main flow | `tests/behat/manage_overrides.feature:36` | passing |
| The form validates the dates as the forum does | A2 | `tests/behat/manage_overrides.feature:59` | passing |
| A group override of a workshop, with the warning about phases | main flow, RN-007 | `tests/behat/manage_overrides.feature:74` | passing |
| Validation errors of the data | A2, RN-001, RN-002 | `tests/local/override_manager_test.php:103` | passing |
| A second override for the same user is refused | RN-001 | `tests/local/override_manager_test.php:123` | passing |
| A user override gives the role | RN-005 | `tests/local/override_manager_test.php:176` | passing |
| No automated test | A1, A3, A4, A5, A6 |  | not run |
