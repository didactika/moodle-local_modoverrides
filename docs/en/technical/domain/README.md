---
id: DOM
status: draft
origin: code
sourceOfTruth: code
---

# Domain model

## Purpose

The quiz and the assignment let a teacher give a user or a group other dates; forums and workshops do not. Activity overrides adds that to them, and lets another system manage the overrides of all five activities. This model names the concepts behind that; the words are in the [glossary](./glossary.md).

## Hierarchy of entities

The vertical position of an entity expresses its importance to the project objective. It is not UML inheritance or composition.

| Level | Meaning | Entities | Why they are here |
| --- | --- | --- | --- |
| 1 | Core: the project cannot exist without them | Override | The plugin exists to give other dates. |
| 2 | Structural: depend directly on the core | OverrideDate, Activity, Extension | An override sets dates of an activity and is applied as an extension. |
| 3 | Detail: qualify or specialize level 2 | DateWindow, CalendarEvent | What the user gets and sees. |

## Diagrams

![Domain model](./domain-model.svg)

![Simplified domain model](./domain-model-simple.svg)

## Entity dictionary

| Entity | Level | Definition | Key attributes | Omitted attributes and why |
| --- | --- | --- | --- | --- |
| Override | 1 | The exception of one user or one group in one activity. | `cmid`, `userid`, `groupid` | None. |
| OverrideDate | 2 | One date an override sets. A date it does not set is inherited. | `name`, `value` | None. |
| Activity | 2 | A forum or a workshop, with overrides of the plugin; a quiz, assignment or lesson, with those of Moodle, reached only through the web services. | type and dates | Its other settings belong to Moodle. |
| Extension | 2 | The role **Activity dates extended**, assigned to a user in an activity. | `roleid`, `userid`, `component` | It is a role assignment of Moodle. |
| DateWindow | 3 | The effective dates of a user, computed when needed. | one value per date | Not stored. |
| CalendarEvent | 3 | A Moodle event of an override date, with a priority. | `userid`, `groupid`, `priority`, `visible` | Name and text are those of the activity. |

## Business rules

| ID | Rule | Entities | Source |
| --- | --- | --- | --- |
| RN-001 | An override is for one user or one group, never both, and each user or group has at most one in each activity. | Override | `classes/local/override_manager.php:232`, `classes/local/override_manager.php:270` |
| RN-002 | Only the dates that differ from those of the activity are kept, and at least one must differ. A date of 0 means no date. | Override, OverrideDate | `classes/local/override_manager.php:316`, `classes/local/override_manager.php:225` |
| RN-003 | The user override wins. The dates it does not set come from the group overrides of the user, and those that no group sets come from the activity. | DateWindow | `classes/local/window.php:45` |
| RN-004 | Several group overrides give the earliest start, where an unset one counts as the activity date, and the latest end among those that set it. No date wins over any date. | DateWindow | `classes/local/window.php:71`, `classes/local/window.php:82` |
| RN-005 | An override only extends. The user gets the role only while the dates of the activity block them and their own dates allow them. | Extension | `classes/local/adapter/forum.php:128`, `classes/local/adapter/workshop.php:116` |
| RN-006 | The role is never given to a user who is not enrolled, who can view or manage the overrides, or who is a site administrator. | Extension | `classes/local/access_sync.php:247`, `classes/local/access_sync.php:35` |
| RN-007 | The dates are checked as the settings of the activity check them, with the activity date where the override sets none. | Override, Activity | `classes/local/override_manager.php:259`, `classes/local/adapter/forum.php:88`, `classes/local/adapter/workshop.php:79` |
| RN-008 | A date with a calendar event gets one for the user or the group, with a priority. No date gets a hidden event. | CalendarEvent | `classes/local/calendar.php:176`, `classes/local/calendar.php:255` |
| RN-009 | A person only sees and changes the overrides of the users and groups they can access in the activity. | Override | `classes/local/override_manager.php:630`, `classes/local/override_handler/base.php:248` |
| RN-010 | A web service call that writes takes up to 100 overrides and saves all of them or none. | Override | `classes/external/override_function.php:43`, `classes/external/override_function.php:101` |
| RN-011 | An update changes only the settings given. A setting given as `inherit`, or with the activity value, is no longer overridden. | Override, OverrideDate | `classes/local/override_handler/base.php:193` |
| RN-012 | An error of the plugin never stops a user from opening an activity, or a group change. | Extension | `classes/local/hook_callbacks.php:170`, `classes/local/hook_callbacks.php:145` |
| RN-013 | Only the plugin assigns the role **Activity dates extended**: it can be assigned by hand in no context. | Extension | `classes/local/roles.php:55`, `classes/local/access_sync.php:385` |
| RN-014 | A course reset deletes every override of its activities. Unenrolment keeps them. | Override | `classes/observer.php:139`, `classes/observer.php:123` |

## Life cycles

![Life cycle of an extension](./entity-states/entity-states.svg)
