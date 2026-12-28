---
id: UC-007
name: participateOutsideDates
title: Post or submit outside the activity dates
status: draft
origin: code
sourceOfTruth: code
---

# UC-007 Post or submit outside the activity dates — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/participateOutsideDates/README.md) | [Analysis](../../../analysis/use-cases/participateOutsideDates/README.md) | [Design](../../../design/use-cases/participateOutsideDates/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/participateOutsideDates/README.md#tests) |

Design: [README](../../../design/use-cases/participateOutsideDates/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `local_modoverrides_after_require_login` | callback | `lib.php:34` | yes |
| `hook_callbacks::after_require_login` | method | `classes/local/hook_callbacks.php:111` | yes |
| `access_sync::check_current_user` | method | `classes/local/access_sync.php:84` | yes |
| `forum::is_extended` | method | `classes/local/adapter/forum.php:130` | yes |
| `workshop::is_extended` | method | `classes/local/adapter/workshop.php:116` | yes |
| `forum::get_request_cm` | method | `classes/local/adapter/forum.php:396` | yes |
| `access_sync::apply` | method | `classes/local/access_sync.php:385` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| Only the student with an override posts after the cut-off date | main flow | `tests/behat/student_overrides.feature:29` | passing |
| Only the student with an override submits after the deadline | main flow | `tests/behat/student_overrides.feature:52` | passing |
| The extension starts on require_login without cron | step 1 | `tests/local/hook_callbacks_test.php:239` | passing |
| The extension ends on the post page without cron | A1, A4 | `tests/local/hook_callbacks_test.php:255` | passing |
| Teachers and non members get no role | A2 | `tests/local/access_sync_test.php:164` | passing |
| The extension follows the workshop phase | A3 | `tests/local/workshop_overrides_test.php:110` | passing |
| A failing check does not block the forum | A5 | `tests/local/hook_callbacks_test.php:275` | passing |
