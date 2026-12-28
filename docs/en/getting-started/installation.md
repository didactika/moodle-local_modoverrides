---
title: Installation
summary: Requirements, and how to install, update and remove the plugin.
order: 10
---

This page is for site administrators.

## Requirements

- Moodle 4.5 to 5.2, with the PHP version your Moodle release requires.
- Moodle 5.3 has a line of its own. See [Compatibility](page:reference/compatibility).
- Cron running every minute: extensions that start or end while nobody opens the activity, and the repair of the calendar events, run from the scheduled tasks. See [Cron](https://docs.moodle.org/en/Cron) in the documentation of Moodle.

## Install from a release

1. Download the latest `-m405` ZIP from the [releases](https://github.com/didactika/moodle-local_modoverrides/releases).
2. Go to **Site administration > Plugins > Install plugins** and select **Choose a file...** (1) to pick the ZIP.
3. Select **Install plugin from the ZIP file** (2) and follow the prompts.

![The plugin installer with the Choose a file button (1) and the Install plugin from the ZIP file button (2)](asset:en/install-zip.png)

## Install from Git

Run these commands from the root of Moodle:

```bash
# Moodle 4.5 and 5.0
git clone -b MOODLE_405_STABLE https://github.com/didactika/moodle-local_modoverrides.git local/modoverrides

# Moodle 5.1 and 5.2
git clone -b MOODLE_405_STABLE https://github.com/didactika/moodle-local_modoverrides.git public/local/modoverrides

php admin/cli/upgrade.php
```

The installation creates the **Activity dates extended** role, which only the plugin assigns (see [How it works](page:concepts/how-it-works)). The plugin has no settings.

## Update

Install the newer ZIP the same way, or run `git pull` in the plugin folder and then `php admin/cli/upgrade.php`.

## Uninstall

Uninstalling deletes every override of the plugin, the calendar events it created, its role assignments and the **Activity dates extended** role. The overrides of quizzes, assignments and lessons belong to Moodle and stay.

1. Go to **Site administration > Plugins > Plugins overview**.
2. Find **Activity overrides** and select **Uninstall** (1). Moodle asks you to confirm.

![The Activity overrides row of the plugins overview with its Uninstall link marked as 1](asset:en/uninstall.png)

## Next

Follow the [quick start](page:getting-started/quick-start).
