---
id: UC-013
name: reapplyOverrides
title: Apply the overrides again after a change
status: draft
origin: code
sourceOfTruth: code
---

# UC-013 Apply the overrides again after a change — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/reapplyOverrides/README.md) | [Analysis](../../../analysis/use-cases/reapplyOverrides/README.md) | **Design** | [Implementation](../../../implementation/use-cases/reapplyOverrides/README.md) | [Tests](../../../implementation/use-cases/reapplyOverrides/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/reapplyOverrides/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `hook_callbacks::after_group_membership_added` | method | `classes/local/hook_callbacks.php:179` |
| `hook_callbacks::after_group_membership_removed` | method | `classes/local/hook_callbacks.php:188` |
| `observer::course_module_updated` | method | `classes/observer.php:47` |
| `observer::workshop_phase_switched` | method | `classes/observer.php:86` |
| `observer::user_enrolment_created` | method | `classes/observer.php:123` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `core_group\hook\after_group_membership_*` | group and users | roles | caught and reported |
| `db/events.php` | event | roles | handled by Moodle |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `role_assignments` | create or delete |
| `event` | create or delete |
