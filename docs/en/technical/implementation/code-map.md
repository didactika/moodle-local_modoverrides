---
id: MAP
status: draft
origin: code
sourceOfTruth: code
---

# Code map

| Model element | Kind | Code location | Verified |
| --- | --- | --- | --- |
| Override | entity | `classes/local/override_manager.php:46` | yes |
| OverrideDate | entity | `db/install.xml:21` | yes |
| Activity | entity | `classes/local/adapter/base.php:39` | yes |
| DateWindow | entity | `classes/local/window.php:35` | yes |
| Extension | entity | `classes/local/roles.php:34` | yes |
| CalendarEvent | entity | `classes/local/calendar.php:39` | yes |
| OverrideController | class | `classes/local/override_manager.php:46` | yes |
| ActivityController | class | `classes/local/adapters.php:33` | yes |
| DateWindowController | class | `classes/local/window.php:45` | yes |
| ExtensionController | class | `classes/local/access_sync.php:33` | yes |
| CalendarEventController | class | `classes/local/calendar.php:39` | yes |
| ApplyReachedDatesController | class | `classes/task/sync_overrides.php:36` | yes |
| ReapplyOverridesController | class | `classes/observer.php:40` | yes |
| Adapter of the forum | class | `classes/local/adapter/forum.php:38` | yes |
| Adapter of the workshop | class | `classes/local/adapter/workshop.php:38` | yes |
| Permission checks | class | `db/access.php:27` | yes |
| Events of the log | class | `classes/event/user_override_created.php:35` | yes |
