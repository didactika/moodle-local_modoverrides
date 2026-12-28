---
id: UC-016
name: backupOverrides
title: Include the overrides of an activity in a backup
status: draft
origin: code
sourceOfTruth: code
---

# UC-016 Include the overrides of an activity in a backup — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/backupOverrides/README.md) | [Analysis](../../../analysis/use-cases/backupOverrides/README.md) | [Design](../../../design/use-cases/backupOverrides/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/backupOverrides/README.md#tests) |

Design: [README](../../../design/use-cases/backupOverrides/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `backup_local_modoverrides_plugin` | backup | `backup/moodle2/backup_local_modoverrides_plugin.class.php:38` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| Restore with user data | main flow | `tests/backup/backup_restore_test.php:122` | passing |
| Restore without user data | A1 | `tests/backup/backup_restore_test.php:140` | passing |
| No automated test | A2 |  | not run |
