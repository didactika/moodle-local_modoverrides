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

## [1.0.0-m503]

### Added

- Add per-user and per-group date overrides for forums and workshops, with controls in the activity's Overrides tab.
- Show each user's effective dates on the activity and course pages and in the calendar. Apply extensions when users access an activity and keep role assignments and calendar events in sync with scheduled and ad hoc tasks.
- Add web services to list, create, update and delete overrides for forums, workshops, quizzes, assignments and lessons. The list includes inherited settings, and each write batch is applied in a single transaction.
- Cover override management and student access with PHPUnit and Behat tests.

### Changed

- Use local_modoverrides as the plugin component. Keep course resets, backups and restores, and privacy handling available for forum and workshop overrides.
- Require Moodle 5.3. Use its assignment override manager and quiz override cache, and move test metadata to PHPUnit 11 attributes.

### Fixed

- Show personalized forum dates in the Moodle 5.3 activity header while preserving Moodle's completion display.
