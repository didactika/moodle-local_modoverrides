---
id: LOG
status: draft
origin: code
sourceOfTruth: code
---

# Decisions and discarded ideas

## Decisions

| ID | Date | Decision | Why |
| --- | --- | --- | --- |
| DEC-001 | 2026-11-05 | An extension is a role with the capability teachers already use to act outside the dates. | Activities have no hook to decide who can act after their dates. |
| DEC-002 | 2026-11-05 | One adapter per activity module holds what is particular to it. | Overrides, groups, roles, events and backups stay common. |
| DEC-003 | 2026-11-05 | A date of an override is a row of its own table. | A date not set is inherited, and each module has different dates. |
| DEC-004 | 2026-11-05 | Calendar events with a priority, like quiz and assignment overrides. | Moodle then shows each user their own date. |
| DEC-005 | 2026-11-06 | The web services save core overrides as their own pages do. | Another system manages every override with the same calls. |

## Discarded

| Idea | Why it was discarded |
| --- | --- |
| Overrides for choice, feedback, SCORM or database. | No capability lets a user act outside their dates without changing Moodle core. |
| Keeping the task last run time of Moodle as the sync time. | Moodle stores it when the task ends, so dates reached while it runs would be missed. |
