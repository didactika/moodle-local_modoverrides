---
id: UC-019
name: deleteOverrideData
title: Delete the override data of people
status: draft
origin: code
sourceOfTruth: code
---

# UC-019 Delete the override data of people — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteOverrideData/README.md) | [Analysis](../../../analysis/use-cases/deleteOverrideData/README.md) | [Design](../../../design/use-cases/deleteOverrideData/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/deleteOverrideData/README.md#tests) |

Design: [README](../../../design/use-cases/deleteOverrideData/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `provider::delete_data_for_user` | method | `classes/privacy/provider.php:133` | yes |
| `provider::delete_data_for_users` | method | `classes/privacy/provider.php:145` | yes |
| `provider::delete_data_for_all_users_in_context` | method | `classes/privacy/provider.php:115` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| Delete the data of one person | main flow | `tests/privacy/provider_test.php:110` | passing |
| Delete the data of several people | A2 | `tests/privacy/provider_test.php:123` | passing |
| Delete all in an activity | A1 | `tests/privacy/provider_test.php:136` | passing |
