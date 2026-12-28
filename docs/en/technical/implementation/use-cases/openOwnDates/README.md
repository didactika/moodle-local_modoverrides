---
id: UC-006
name: openOwnDates
title: See my own dates
status: draft
origin: code
sourceOfTruth: code
---

# UC-006 See my own dates — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openOwnDates/README.md) | [Analysis](../../../analysis/use-cases/openOwnDates/README.md) | [Design](../../../design/use-cases/openOwnDates/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/openOwnDates/README.md#tests) |

Design: [README](../../../design/use-cases/openOwnDates/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `hook_callbacks::before_http_headers` | method | `classes/local/hook_callbacks.php:43` | yes |
| `access_sync::get_windows_in_course` | method | `classes/local/access_sync.php:118` | yes |
| `window::resolve` | method | `classes/local/window.php:45` | yes |
| `forum::show_dates_on_page` | method | `classes/local/adapter/forum.php:191` | yes |
| `forum::show_dates_in_course` | method | `classes/local/adapter/forum.php:297` | yes |
| `workshop::show_dates_on_page` | method | `classes/local/adapter/workshop.php:198` | yes |
| `hide_notice.init` | AMD | `amd/src/hide_notice.js:51` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| The student sees their own due date in the course page and the calendar | main flow, A1 | `tests/behat/student_overrides.feature:41` | passing |
| Own dates in the activity header | step 2 | `tests/local/hook_callbacks_test.php:469` | passing |
| Own start and due date in the course page | step 1 | `tests/local/hook_callbacks_test.php:531` | passing |
| Notice before the own start | A2 | `tests/local/hook_callbacks_test.php:329` | passing |
| Own due date in a discussion | A3 | `tests/local/hook_callbacks_test.php:440` | passing |
| The course page changes no role | RN-005 | `tests/local/hook_callbacks_test.php:374` | passing |
| Own dates of a workshop in the course page | step 1 | `tests/local/workshop_overrides_test.php:259` | passing |
| No automated test | A4 |  | not run |
