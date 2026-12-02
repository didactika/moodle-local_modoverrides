# Changelog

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

- Show personalized forum dates in the Moodle 5.3 activity header while preserving Moodle's completion display.\n