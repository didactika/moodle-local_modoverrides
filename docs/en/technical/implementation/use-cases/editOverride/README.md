---
id: UC-003
name: editOverride
title: Change an override
status: draft
origin: code
sourceOfTruth: code
---

# UC-003 Change an override — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/editOverride/README.md) | [Analysis](../../../analysis/use-cases/editOverride/README.md) | [Design](../../../design/use-cases/editOverride/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/editOverride/README.md#tests) |

Design: [README](../../../design/use-cases/editOverride/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `overrideedit.php` | page | `overrideedit.php:62` | yes |
| `override_manager::save_override` | method | `classes/local/override_manager.php:359` | yes |
| `override_manager::can_view_override` | method | `classes/local/override_manager.php:630` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| A teacher edits the date of an override | main flow | `tests/behat/manage_overrides.feature:36` | passing |
| Only the events that change are created again | RN-008 | `tests/local/calendar_test.php:105` | passing |
| No automated test | A1, A2, A3, A4 |  | not run |
