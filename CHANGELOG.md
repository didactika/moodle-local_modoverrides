# Changelog

All notable changes to this plugin will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

<!--
.github/workflows/release.yml reads this file: when $plugin->release changes
in version.php on `main` OR on any MOODLE_XXX_STABLE branch, it looks for a
"## [<that release>]" heading below and uses everything under it, verbatim,
as the GitHub Release body. If no such heading exists, NOTHING is published:
writing that heading is what cuts a release, which is why a repository fresh
from the template (only "## [Unreleased]" below) never publishes a 0.1.0.

Keep an "## [Unreleased]" section above the latest release for changes that
have not shipped yet; rename it to "## [x.y.z]" (matching $plugin->release)
when you cut that release, and start a fresh "## [Unreleased]" above it. Each
branch keeps its own CHANGELOG.md history from the point it was cut, same as
its own $plugin->release line -- no need to reconcile entries across branches.
-->

## [Unreleased]

## [1.0.1-m503] - 2026-12-28

### Fixed

- Log the deleted event of each override removed because its group or user is deleted.
- Show an invalid override error when a duplication is requested without an override, instead of failing with a PHP error.
- Give the menu of the overrides page its own id, as it shared it with the list of overrides.

## [1.0.0-m503]

### Added

- Add per-user and per-group date overrides for forums and workshops, with controls in the activity's Overrides tab.
- Show each user's effective dates on the activity and course pages and in the calendar. Apply extensions when users access an activity and keep role assignments and calendar events in sync with scheduled and ad hoc tasks.
- In the calendar, a member of several groups gets the activity start when only some of their groups set a later start, matching the dates they actually get.
- Warn teachers about override dates that cannot take effect because an override only extends the activity dates. The warning appears after saving and in the list of overrides, and the override is still saved.
- Hide the forum notices about the forum dates from students they do not apply to, found by their text with a script, so other notices such as a locked discussion stay visible. A student whose own dates start after the forum cut-off date is told when they can post instead.
- Duplicate user and group overrides, choosing the user or group of the copy.
- Delete the overrides of a course when it is reset, include them in activity backups and restores, and export and delete their personal data with the Privacy API.
- Add web services to list, create, update and delete overrides for forums, workshops, quizzes, assignments and lessons. The list includes inherited settings, and each write batch is applied in a single transaction.
- Cover override management and student access with PHPUnit and Behat tests.

### Changed

- Require Moodle 5.3. Use its assignment override manager and quiz override cache, and move test metadata to PHPUnit 11 attributes.
- Keep large sites fast: the course page shows each student their own dates with a fixed number of queries and without changing roles, an activity only loads the overrides of the current user and their groups, saving an override only changes the calendar events that differ, users added to a group are synchronised together, and enrolling a user only checks the activities with an override of theirs.

### Fixed

- Show personalized forum dates in the Moodle 5.3 activity header while preserving Moodle's completion display.
