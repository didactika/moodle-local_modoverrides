---
id: UC-006
name: openOwnDates
title: See my own dates
status: draft
origin: code
sourceOfTruth: code
---

# UC-006 See my own dates — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openOwnDates/README.md) | [Analysis](../../../analysis/use-cases/openOwnDates/README.md) | **Design** | [Implementation](../../../implementation/use-cases/openOwnDates/README.md) | [Tests](../../../implementation/use-cases/openOwnDates/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/openOwnDates/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `hook_callbacks::before_http_headers` | method | `classes/local/hook_callbacks.php:43` |
| `access_sync::get_windows_in_course` | method | `classes/local/access_sync.php:118` |
| `window::resolve` | method | `classes/local/window.php:45` |
| `forum::show_dates_on_page` | method | `classes/local/adapter/forum.php:191` |
| `forum::show_dates_in_course` | method | `classes/local/adapter/forum.php:297` |
| `workshop::show_dates_on_page` | method | `classes/local/adapter/workshop.php:198` |
| `hide_notice.init` | AMD | `amd/src/hide_notice.js:51` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `core\hook\output\before_http_headers` | page type and course module | dates in the page | caught and reported |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_modoverrides`, `local_modoverrides_date` | read |
| `event` | read by Moodle |
