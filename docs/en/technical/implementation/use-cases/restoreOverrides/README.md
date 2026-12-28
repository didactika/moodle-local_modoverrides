---
id: UC-017
name: restoreOverrides
title: Restore an activity with its overrides
status: draft
origin: code
sourceOfTruth: code
---

# UC-017 Restore an activity with its overrides — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/restoreOverrides/README.md) | [Analysis](../../../analysis/use-cases/restoreOverrides/README.md) | [Design](../../../design/use-cases/restoreOverrides/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/restoreOverrides/README.md#tests) |

Design: [README](../../../design/use-cases/restoreOverrides/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `process_local_modoverrides_override` | restore | `backup/moodle2/restore_local_modoverrides_plugin.class.php:50` | yes |
| `process_local_modoverrides_date` | restore | `backup/moodle2/restore_local_modoverrides_plugin.class.php:83` | yes |
| `after_restore_module` | restore | `backup/moodle2/restore_local_modoverrides_plugin.class.php:99` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| Restore with user data | main flow | `tests/backup/backup_restore_test.php:122` | passing |
| Restore without user data | A1 | `tests/backup/backup_restore_test.php:140` | passing |
| No automated test | A2 |  | not run |
