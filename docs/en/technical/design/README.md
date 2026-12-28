---
id: DES
status: draft
origin: code
sourceOfTruth: code
---

# Design

## Architecture

Activity overrides is a Moodle local plugin with three layers:

- **Entry points**: three pages (`overrides.php`, `overrideedit.php`, `overridedelete.php`), four web service functions, the `require_login` and navigation callbacks, four hook callbacks, ten event observers, two scheduled tasks and one ad hoc task, and the backup, restore and privacy classes.
- **Services**: `override_manager` saves the overrides; `window` computes the dates of a user; `access_sync` gives and removes the role; `calendar` keeps the events; one adapter per activity module (`forum`, `workshop`) says what is particular to it; `override_handler` classes serve the web services for the five activities.
- **Persistence**: two tables, `local_modoverrides` and `local_modoverrides_date`, and the role assignments and calendar events of Moodle.

## How the effective dates are decided

`window::resolve()` returns nothing when no override applies. Otherwise, for each date of the adapter:

1. The value of the user override, if it sets it.
2. Else, from the group overrides: the earliest start (an unset one counts as the activity date) or the latest end among those that set it, where 0 (no date) wins.
3. Else the date of the activity.

`access_sync` then assigns the role only if the user is enrolled, not exempt, and the adapter says the activity blocks them now while their dates allow them (`classes/local/access_sync.php:247`).

## Adapters per activity

| Activity | Dates | Capability of the role | When the role is due | Dates shown |
| --- | --- | --- | --- | --- |
| `forum` | `allowpostingfrom`, `duedate`, `cutoffdate` | `mod/forum:canoverridecutoff` | The forum cut-off date has passed and the dates of the user allow. | Activity header, course page, notices. |
| `workshop` | `submissionstart`, `submissionend`, `assessmentstart`, `assessmentend` | `mod/workshop:ignoredeadlines` | The dates of the current phase block and those of the user allow. | Activity header and course page; the user plan keeps the workshop dates. |

A new module is added with a class that extends `adapter\base` and an entry in `classes/local/adapters.php:35`.

## The role and who assigns it

The role **Activity dates extended** (`modoverridesextended`) is created at installation and checked again at each upgrade. It has no context level where it can be assigned by hand, and allows only the two capabilities above (`classes/local/roles.php:44`). Only `access_sync` assigns and removes it, in the context of the activity, with the component `local_modoverrides` (`classes/local/access_sync.php:385`).

## Web services for five activities

| Activity | Handler | How it saves | Capability |
| --- | --- | --- | --- |
| `forum`, `workshop` | `plugin` | `override_manager` | `local/modoverrides:manageoverrides` |
| `quiz` | `quiz` | The quiz override manager. | `mod/quiz:manageoverrides` |
| `assign` | `assign` | The steps of the override page; sort order and deletion through the assignment override manager. | `mod/assign:manageoverrides` |
| `lesson` | `lesson` | The steps of the override page of the lesson. | `mod/lesson:manageoverrides` |

## Design classes

![Packages](./class-diagram.svg)

### Overrides and adapters

![Classes of the overrides and adapters](./class-diagram-overrides.svg)

### Access and calendar

![Classes of access and calendar](./class-diagram-access.svg)

### Web services

![Classes of the web services](./class-diagram-services.svg)

## Components

![Components](./components/components.svg)

## Data model

![Data model](./data-model/data-model.svg)

## Deployment

![Deployment](./deployment/deployment.svg)

## Use-case realizations

| ID | Use case | Sequence |
| --- | --- | --- |
| UC-001 | [See the overrides of an activity](./use-cases/openOverrides/README.md) | [sequence](./use-cases/openOverrides/sequence.svg) |
| UC-002 | [Add an override](./use-cases/createOverride/README.md) | [sequence](./use-cases/createOverride/sequence.svg) |
| UC-003 | [Change an override](./use-cases/editOverride/README.md) | [sequence](./use-cases/editOverride/sequence.svg) |
| UC-004 | [Copy an override to someone else](./use-cases/duplicateOverride/README.md) | [sequence](./use-cases/duplicateOverride/sequence.svg) |
| UC-005 | [Delete an override](./use-cases/deleteOverride/README.md) | [sequence](./use-cases/deleteOverride/sequence.svg) |
| UC-006 | [See my own dates](./use-cases/openOwnDates/README.md) | [sequence](./use-cases/openOwnDates/sequence.svg) |
| UC-007 | [Post or submit outside the activity dates](./use-cases/participateOutsideDates/README.md) | [sequence](./use-cases/participateOutsideDates/sequence.svg) |
| UC-008 | [Read the overrides of an activity from another system](./use-cases/readOverrides/README.md) | [sequence](./use-cases/readOverrides/sequence.svg) |
| UC-009 | [Create overrides from another system](./use-cases/createOverrideBatch/README.md) | [sequence](./use-cases/createOverrideBatch/sequence.svg) |
| UC-010 | [Change overrides from another system](./use-cases/updateOverrideBatch/README.md) | [sequence](./use-cases/updateOverrideBatch/sequence.svg) |
| UC-011 | [Delete overrides from another system](./use-cases/deleteOverrideBatch/README.md) | [sequence](./use-cases/deleteOverrideBatch/sequence.svg) |
| UC-012 | [Apply the dates that are reached](./use-cases/applyReachedDates/README.md) | [sequence](./use-cases/applyReachedDates/sequence.svg) |
| UC-013 | [Apply the overrides again after a change](./use-cases/reapplyOverrides/README.md) | [sequence](./use-cases/reapplyOverrides/sequence.svg) |
| UC-014 | [Delete the overrides that no longer apply](./use-cases/deleteObsoleteOverrides/README.md) | [sequence](./use-cases/deleteObsoleteOverrides/sequence.svg) |
| UC-015 | [Repair the calendar events of the overrides](./use-cases/repairCalendarEvents/README.md) | [sequence](./use-cases/repairCalendarEvents/sequence.svg) |
| UC-016 | [Include the overrides of an activity in a backup](./use-cases/backupOverrides/README.md) | [sequence](./use-cases/backupOverrides/sequence.svg) |
| UC-017 | [Restore an activity with its overrides](./use-cases/restoreOverrides/README.md) | [sequence](./use-cases/restoreOverrides/sequence.svg) |
| UC-018 | [Export the override data of a person](./use-cases/exportOverrideData/README.md) | [sequence](./use-cases/exportOverrideData/sequence.svg) |
| UC-019 | [Delete the override data of people](./use-cases/deleteOverrideData/README.md) | [sequence](./use-cases/deleteOverrideData/sequence.svg) |

## Project configuration

See [project-configuration.md](./project-configuration.md).
