---
id: UC-012
name: applyReachedDates
title: Apply the dates that are reached
status: draft
origin: code
sourceOfTruth: code
---

# UC-012 Apply the dates that are reached — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/applyReachedDates/README.md) | [Analysis](../../../analysis/use-cases/applyReachedDates/README.md) | [Design](../../../design/use-cases/applyReachedDates/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/applyReachedDates/README.md#tests) |

Design: [README](../../../design/use-cases/applyReachedDates/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `sync_overrides::execute` | method | `classes/task/sync_overrides.php:46` | yes |
| `sync_overrides::get_cmids_to_sync` | method | `classes/task/sync_overrides.php:68` | yes |
| `access_sync::sync_cm` | method | `classes/local/access_sync.php:48` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| Activities picked for a period | step 1 | `tests/task/sync_overrides_test.php:39` | passing |
| The task extends the user | main flow | `tests/task/sync_overrides_test.php:63` | passing |
| A cut-off date at run time is handled next run | RN-005 | `tests/task/sync_overrides_test.php:90` | passing |
| No automated test | A1 |  | not run |
