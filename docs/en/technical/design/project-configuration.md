---
id: CFG
status: draft
origin: code
sourceOfTruth: code
---

# Project configuration

| Configuration item | Value |
| --- | --- |
| Language | PHP 8.3 or later, JavaScript, CSS |
| Framework | Moodle 5.3 (`version.php:30`) |
| Persistence | Moodle database, tables in `db/install.xml` |
| Testing | PHPUnit, Behat |
| Build and run | Scripts: the JavaScript build of Moodle |
| Continuous integration | `.github/workflows/ci.yml` |

## Settings of the site

None. The two scheduled tasks are in `db/tasks.php`; see [Settings and tasks](page:reference/settings).

## Environment variables

None: the plugin reads only the configuration of Moodle.
