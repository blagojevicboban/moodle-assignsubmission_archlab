# Changelog

## 0.2.0 (2026-12-28)

- First stable release (`MATURITY_STABLE`).
- Replaced free-text preset ID input with a grouped `selectgroups` menu of all 52 ArchLab presets by module.
- Added clear validation error when a submission exceeds the 256 KB limit instead of silently saving an empty submission.
- Lazy-loaded `editor-lazy.js` with per-module dynamic loading and full read-only lock in the grader.
- The saved work reaches the page as a data attribute, so long submissions no longer cause a developer debugging message.
- Added PHPUnit tests (`tests/locallib_test.php`) and enabled `phpunit` and `savepoints` in CI.

## 0.1.0 (2026-12-15)

- First release: ArchLab as an assignment submission type. Students complete an interactive computer architecture or operating systems lab exercise directly in the assignment.
- The teacher opens every submission in the Moodle grader next to the rubric and the feedback.
- Settings of the assignment: pick a preset or give a custom JSON configuration.
- Backup and restore, the Privacy API (export and deletion), copy of a submission, remove and delete of an assignment.
- Strings in English, Serbian Latin and Serbian Cyrillic.
- Requires filter_archlab 2026121300.
