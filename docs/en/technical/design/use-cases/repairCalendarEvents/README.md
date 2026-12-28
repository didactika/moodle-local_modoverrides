---
id: UC-015
name: repairCalendarEvents
title: Repair the calendar events of the overrides
status: draft
origin: code
sourceOfTruth: code
---

# UC-015 Repair the calendar events of the overrides — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/repairCalendarEvents/README.md) | [Analysis](../../../analysis/use-cases/repairCalendarEvents/README.md) | **Design** | [Implementation](../../../implementation/use-cases/repairCalendarEvents/README.md) | [Tests](../../../implementation/use-cases/repairCalendarEvents/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/repairCalendarEvents/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `observer::calendar_event_changed` | method | `classes/observer.php:64` |
| `repair_events` | ad hoc task | `classes/task/repair_events.php:34` |
| `check_events` | scheduled task | `classes/task/check_events.php:34` |
| `calendar::needs_repair` | method | `classes/local/calendar.php:135` |
| `calendar::update_events` | method | `classes/local/calendar.php:69` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `repair_events` (`cmid`) | course module id | events repaired | retried by cron |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `event` | create or delete |
