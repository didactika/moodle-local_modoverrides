---
id: UC-018
name: exportOverrideData
title: Export the override data of a person
status: draft
origin: code
sourceOfTruth: code
---

# UC-018 Export the override data of a person — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/exportOverrideData/README.md) | [Analysis](../../../analysis/use-cases/exportOverrideData/README.md) | [Design](../../../design/use-cases/exportOverrideData/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/exportOverrideData/README.md#tests) |

Design: [README](../../../design/use-cases/exportOverrideData/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `provider::get_contexts_for_userid` | method | `classes/privacy/provider.php:62` | yes |
| `provider::export_user_data` | method | `classes/privacy/provider.php:88` | yes |
| `provider::get_metadata` | method | `classes/privacy/provider.php:47` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| Contexts and users of the data | step 1 | `tests/privacy/provider_test.php:69` | passing |
| Export of the dates | main flow | `tests/privacy/provider_test.php:80` | passing |
| No automated test | A1 |  | not run |
