# CourseSignal for Moodle

[![Moodle Plugin CI](https://img.shields.io/badge/Moodle%20Plugin%20CI-configured-blue)](./.github/workflows/moodle-plugin-ci.yml)
[![Licence: GPL v3 or later](https://img.shields.io/badge/licence-GPLv3%2B-blue)](./COPYING.txt)

CourseSignal gives learners a simple, structured way to report a problem with the exact activity or resource they are viewing. The course team receives the activity context automatically and can track each report from submission to resolution.

## Features

- Automatic icon-only **Report a problem** control on visible activity and resource pages.
- Seven translated problem categories: broken link, file problem, unclear instructions, incorrect information, typo, accessibility and other.
- Optional learner description and update-notification preference.
- Course-level dashboard for editing teachers and managers.
- Site-wide dashboard for authorised managers and administrators.
- New, In progress, Resolved, Duplicate and Dismissed workflow statuses.
- Course-team responses and duplicate linking.
- Moodle popup/email notifications to course managers and site administrators for new reports, plus learner status updates.
- Learner report history.
- Moodle events for report creation and update.
- GDPR Privacy API metadata, export and deletion support.
- Responsive, accessible interface with no JavaScript or external service dependency.

## Requirements

- Moodle 4.4 through Moodle 5.2.
- PHP and database versions supported by the installed Moodle version.
- No additional Moodle plugins or third-party services are required.

## Installation

1. Install the ZIP from **Site administration → Plugins → Install plugins**, or extract it to `local/coursesignal`.
2. Visit **Site administration → Notifications** to complete installation.
3. Review settings at **Site administration → Plugins → Local plugins → CourseSignal**.

The ZIP must contain a top-level directory named `coursesignal`.

## Usage

### Learners

Open any visible activity or resource and select **Report a problem**. Choose the problem type, add optional detail and submit. **My content reports** displays the learner's report history and course-team responses.

The contextual report button is not displayed on the dashboard or course landing page because no activity can be attached there. Learners can open **My content reports** from course navigation on those pages.

### Course teams

Open a course and select **Content problem reports** from course navigation. Open a report to add a response or change its workflow status. When choosing **Duplicate**, provide the ID of the original report from the same course.

### Site administrators

Open **Site administration → Reports → CourseSignal reports** for the site-wide dashboard. Plugin settings control availability, course-manager and site-administrator notifications, the maximum learner-description length and button position.

## Capabilities

| Capability | Default archetypes | Purpose |
| --- | --- | --- |
| `local/coursesignal:submit` | Student, non-editing teacher, editing teacher, manager | Submit content reports |
| `local/coursesignal:manage` | Editing teacher, manager | View and manage course reports |
| `local/coursesignal:viewall` | Manager | Access the site-wide report dashboard |

Site administrators have all capabilities automatically. Capabilities can be customised using Moodle's standard role-management interface.

## Privacy

CourseSignal stores the reporter, course, course module, activity name, problem type, optional description, workflow status, optional course-team response, notification preference, duplicate reference, workflow user references and timestamps. It uses Moodle's Privacy API to describe, export and delete this data. It uses Moodle messaging only for configured notifications.

Reports are operational records and are intentionally not included in Moodle course backup files. They are deleted when the associated course is deleted. If an individual activity is deleted, its report history and captured activity name are retained without an active activity link.

Do not ask learners to include passwords, health data or other sensitive information in report descriptions.

## Accessibility

The report action is keyboard accessible, uses a labelled navigation region, preserves visible focus styles and uses text labels in addition to icons. Status information is conveyed with text rather than colour alone.

## Language support

English source strings are included in `lang/en/local_coursesignal.php`. Once registered in Moodle Marketplace, the strings can be translated through Moodle's AMOS translation system and distributed in standard Moodle language packs.

## Support and maintenance

Before reporting a defect, enable Moodle developer debugging, reproduce the issue with the Boost theme and record the Moodle/PHP/database versions and exact steps. Do not include personal information or credentials.

- `SUPPORT.md` explains what to include in a support request.
- `SECURITY.md` explains private vulnerability reporting.
- `CONTRIBUTING.md` defines contribution and review requirements.
- `docs/TESTING.md` contains the complete release test matrix.

A public source repository and issue tracker URL must be added to the Moodle Marketplace listing before submission. The repository is ready to use Moodle Plugin CI after publication.

## License

Copyright © 2026 FoneRep Technologies.

This plugin is licensed under the GNU GPL v3 or later. The complete licence text is included in `COPYING.txt`.
