# Changelog

All notable changes to CourseSignal are documented here.

## 1.0.5 - 2026-08-12

- Centred the floating flag SVG independently of theme icon margins and button line height.
- Removed redundant message-provider capability filters after recipient authorisation is completed by CourseSignal.
- Added an upgrade step that enables popup and email defaults for providers created by earlier releases.

## 1.0.4 - 2026-08-12

- Fixed the Moodle 5.x report-detail crash by passing the primary button type in the supported options array.
- Replaced the floating text control with one compact, accessible icon-only button.
- Added non-enrolled site administrators to new-report notification recipients without duplicating enrolled administrators.
- Enabled popup and email delivery by default for both CourseSignal message providers.

## 1.0.3 - 2026-08-12

- Fixed the activity-page guard so Moodle's magic `$PAGE->cm` and `$PAGE->course` properties are read correctly.
- Treated an unpersisted enabled setting as its documented enabled-by-default value.
- Treated an unpersisted course-manager notification setting as its documented enabled-by-default value.

## 1.0.2 - 2026-08-12

- Added a top-of-body output hook with a deduplicated footer fallback for broader theme compatibility.
- Added **My content reports** to course navigation for users who can submit reports.
- Kept the contextual **Report a problem** control limited to visible activity and resource pages.

## 1.0.1 - 2026-08-12

- Added the complete GNU GPL v3 licence text.
- Moved all runtime validation and diagnostic messages into the language pack.
- Added repository contribution, security, support and testing documentation.
- Added a Moodle Plugin CI workflow covering maintained Moodle branches and both MariaDB and PostgreSQL.
- Expanded Marketplace release-readiness metadata.

## 1.0.0 - 2026-08-12

- Initial stable release.
- Added contextual learner reporting for activities and resources.
- Added course-level and site-wide dashboards.
- Added report response, status and duplicate workflows.
- Added Moodle messaging notifications and events.
- Added Privacy API support and automated tests.
- Declared support for Moodle 4.4 through 5.2.
