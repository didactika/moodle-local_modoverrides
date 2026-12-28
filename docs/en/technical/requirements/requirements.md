---
id: RQ
status: draft
origin: code
sourceOfTruth: code
---

# Requirements catalogue

The requirements were read in the code. Their priority is a proposal until someone confirms it (Q-002).

## Functional

| ID | Requirement | Priority | Origin | Confirmed by | Use cases |
| --- | --- | --- | --- | --- | --- |
| RF-001 | A teacher sees the user and group overrides of a forum or a workshop. | Must | `classes/local/override_manager.php:617` | Q-002 | UC-001 |
| RF-002 | A teacher gives a user or a group other dates in a forum or a workshop. | Must | `classes/local/override_manager.php:359` | Q-002 | UC-002 |
| RF-003 | A teacher changes an override. | Must | `classes/local/override_manager.php:630` | Q-002 | UC-003 |
| RF-004 | A teacher copies an override to another user or group. | Could | `classes/form/edit_override_form.php:245` | Q-002 | UC-004 |
| RF-005 | A teacher deletes an override. | Must | `classes/local/override_manager.php:451` | Q-002 | UC-005 |
| RF-006 | A student sees their own dates in the activity, the course page and the calendar. | Must | `classes/local/hook_callbacks.php:43` | Q-002 | UC-006 |
| RF-007 | A student acts outside the activity dates while their own dates allow. | Must | `classes/local/access_sync.php:84` | Q-002 | UC-007 |
| RF-008 | Another system reads the overrides of five activity types. | Should | `db/services.php:28` | Q-002 | UC-008 |
| RF-009 | Another system creates overrides, all or none. | Should | `db/services.php:36` | Q-002 | UC-009 |
| RF-010 | Another system changes some settings of overrides. | Should | `db/services.php:43` | Q-002 | UC-010 |
| RF-011 | Another system deletes overrides. | Should | `db/services.php:50` | Q-002 | UC-011 |
| RF-012 | Extensions start and end as their dates are reached. | Must | `classes/task/sync_overrides.php:46` | Q-002 | UC-012 |
| RF-013 | Extensions follow group, activity, phase and enrolment changes. | Must | `db/hooks.php:27`, `db/events.php:27` | Q-002 | UC-013 |
| RF-014 | Obsolete overrides are deleted. | Must | `classes/observer.php:139`, `classes/local/override_manager.php:497` | Q-002 | UC-014 |
| RF-015 | The calendar events of the overrides stay right. | Should | `classes/local/calendar.php:135` | Q-002 | UC-015 |
| RF-016 | Backup and restore keep the overrides of forums and workshops. | Should | `backup/moodle2/backup_local_modoverrides_plugin.class.php:38` | Q-002 | UC-016, UC-017 |
| RF-017 | The user overrides are exported and deleted by privacy requests. | Must | `classes/privacy/provider.php:88` | Q-002 | UC-018, UC-019 |

## Non-functional

| ID | Quality attribute | Requirement | Measure | Priority |
| --- | --- | --- | --- | --- |
| RNF-001 | Compatibility | The plugin works on Moodle 4.5 to 5.2. | 10 automated test jobs pass on Moodle 4.5 and 5.2, with PHP 8.1 to 8.4, on PostgreSQL and MariaDB. | Must |
| RNF-002 | Performance | The course page and the check of a user cost the same whatever the number of overrides. | 1 automated test on the queries of the course page (`tests/local/hook_callbacks_test.php:398`). A limit of size is open: Q-003. | Should |
| RNF-003 | Reliability | An error of the plugin never blocks a user or a group change. | 2 automated tests. | Must |
| RNF-004 | Privacy | The plugin declares, exports and deletes the personal data it keeps. | 2 tables, roles and calendar declared; the tests of the provider pass. | Must |
| RNF-005 | Localisation | Every text of the interface is translated to English, Spanish, French, Italian and Portuguese. | 5 languages with 79 texts each. | Should |

## Business rules

The rules are in the [domain model](../domain/README.md); each use case repeats the ones it applies.
