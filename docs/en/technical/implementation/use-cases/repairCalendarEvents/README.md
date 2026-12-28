---
id: UC-015
name: repairCalendarEvents
title: Repair the calendar events of the overrides
status: draft
origin: code
sourceOfTruth: code
---

# UC-015 Repair the calendar events of the overrides — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/repairCalendarEvents/README.md) | [Analysis](../../../analysis/use-cases/repairCalendarEvents/README.md) | [Design](../../../design/use-cases/repairCalendarEvents/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/repairCalendarEvents/README.md#tests) |

Design: [README](../../../design/use-cases/repairCalendarEvents/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `observer::calendar_event_changed` | method | `classes/observer.php:64` | yes |
| `repair_events` | ad hoc task | `classes/task/repair_events.php:34` | yes |
| `check_events` | scheduled task | `classes/task/check_events.php:34` | yes |
| `calendar::needs_repair` | method | `classes/local/calendar.php:135` | yes |
| `calendar::update_events` | method | `classes/local/calendar.php:69` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| The forum refreshes its events | main flow | `tests/local/calendar_test.php:229` | passing |
| The workshop refreshes its events | main flow | `tests/local/workshop_overrides_test.php:166` | passing |
| The hourly check | main flow, A1 | `tests/local/calendar_test.php:257` | passing |
| No automated test | A2 |  | not run |
