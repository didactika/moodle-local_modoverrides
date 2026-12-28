---
id: UC-004
name: duplicateOverride
title: Copy an override to someone else
status: draft
origin: code
sourceOfTruth: code
---

# UC-004 Copy an override to someone else — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/duplicateOverride/README.md) | [Analysis](../../../analysis/use-cases/duplicateOverride/README.md) | [Design](../../../design/use-cases/duplicateOverride/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/duplicateOverride/README.md#tests) |

Design: [README](../../../design/use-cases/duplicateOverride/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `overrideedit.php` | page | `overrideedit.php:82` | yes |
| `override_manager::save_override` | method | `classes/local/override_manager.php:359` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| No automated test | main flow, A1, A2, A3 |  | not run |
