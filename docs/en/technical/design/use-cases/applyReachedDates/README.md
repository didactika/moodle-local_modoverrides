---
id: UC-012
name: applyReachedDates
title: Apply the dates that are reached
status: draft
origin: code
sourceOfTruth: code
---

# UC-012 Apply the dates that are reached — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/applyReachedDates/README.md) | [Analysis](../../../analysis/use-cases/applyReachedDates/README.md) | **Design** | [Implementation](../../../implementation/use-cases/applyReachedDates/README.md) | [Tests](../../../implementation/use-cases/applyReachedDates/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/applyReachedDates/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `sync_overrides::execute` | method | `classes/task/sync_overrides.php:46` |
| `sync_overrides::get_cmids_to_sync` | method | `classes/task/sync_overrides.php:68` |
| `access_sync::sync_cm` | method | `classes/local/access_sync.php:48` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `local_modoverrides\task\sync_overrides` | `lastsynctime` | roles, `lastsynctime` | the period is repeated |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_modoverrides*`, `forum`, `workshop` | read |
| `role_assignments` | create or delete |
| `config_plugins` | update |
