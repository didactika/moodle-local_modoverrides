---
id: UC-013
name: reapplyOverrides
title: Apply the overrides again after a change
status: draft
origin: code
sourceOfTruth: code
---

# UC-013 Apply the overrides again after a change — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/reapplyOverrides/README.md) | [Analysis](../../../analysis/use-cases/reapplyOverrides/README.md) | [Design](../../../design/use-cases/reapplyOverrides/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/reapplyOverrides/README.md#tests) |

Design: [README](../../../design/use-cases/reapplyOverrides/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `hook_callbacks::after_group_membership_added` | method | `classes/local/hook_callbacks.php:179` | yes |
| `hook_callbacks::after_group_membership_removed` | method | `classes/local/hook_callbacks.php:188` | yes |
| `observer::course_module_updated` | method | `classes/observer.php:47` | yes |
| `observer::workshop_phase_switched` | method | `classes/observer.php:86` | yes |
| `observer::user_enrolment_created` | method | `classes/observer.php:123` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| Group membership changes | main flow | `tests/local/hook_callbacks_test.php:82` | passing |
| The forum is updated | A1 | `tests/local/hook_callbacks_test.php:109` | passing |
| Unenrolled and enrolled back | main flow | `tests/local/hook_callbacks_test.php:135` | passing |
| Workshop phase switched | main flow | `tests/local/workshop_overrides_test.php:106` | passing |
| A failing sync does not block group changes | A2 | `tests/local/hook_callbacks_test.php:285` | passing |
