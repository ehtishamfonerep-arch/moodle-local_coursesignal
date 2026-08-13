# Moodle Marketplace submission notes

This file contains the release metadata and the final non-code tasks needed when publishing CourseSignal.

## Component

- Display name: **CourseSignal**
- Frankenstyle component: `local_coursesignal`
- Repository naming convention: `moodle-local_coursesignal`
- Current release: `1.0.5`
- Moodle branches supported: `4.4` through `5.2`, inclusive
- License: GNU GPL v3 or later

Search the Marketplace once more immediately before registering the component name. Component names are reserved during Marketplace registration and cannot be guaranteed by a ZIP alone.

## Short description

Let learners report broken, unclear, incorrect or inaccessible course content from the exact Moodle activity they are viewing.

## Full description

CourseSignal adds an accessible **Report a problem** action to Moodle activity and resource pages. Learners choose a structured problem type, add optional detail and decide whether to receive updates. The plugin captures the course and activity location automatically.

Editing teachers and managers receive a course dashboard where they can review reports, respond and move them through New, In progress, Resolved, Duplicate or Dismissed statuses. Authorised site managers can review reports across courses. Enrolled course managers and site administrators receive new-report notifications. Moodle events, role capabilities, rate limiting and Privacy API support are included. CourseSignal uses no external services and has no third-party dependencies.

## Suggested Marketplace tags

- Administration
- Course management
- Feedback
- Accessibility
- Reports

## URLs to provide during submission

Before submitting, publish the source in a public repository named `moodle-local_coursesignal`, then provide real URLs for:

- Source control repository
- Issue tracker
- User documentation, if different from the repository README

Do not enter placeholder or inaccessible URLs in the Marketplace form.

The source package includes GitHub issue templates, pull-request guidance and a Moodle Plugin CI workflow. These become functional when the plugin directory is published as the root of the public repository.

## Screenshots to capture

Use a clean Moodle installation with the Boost theme and realistic sample data. Do not include real learner information.

1. Floating **Report a problem** control on an activity page.
2. Learner report form showing the problem types.
3. Course dashboard containing several workflow statuses.
4. Report detail page with a course-team response.
5. CourseSignal administration settings.

## Release checklist

- [x] Correct top-level `coursesignal` directory and `local_coursesignal` component.
- [x] Moodle 4.4–5.2 compatibility metadata.
- [x] English source language pack with all user-facing runtime messages.
- [x] GNU GPL v3-or-later headers and complete `COPYING.txt`.
- [x] README, changelog, contribution, security, support and testing documentation.
- [x] Privacy API metadata, export and deletion implementation.
- [x] Role capabilities, Moodle Forms protection and server-side validation.
- [x] PHPUnit tests and Moodle Plugin CI workflow.
- [ ] Reserve `local_coursesignal` in Moodle Marketplace.
- [ ] Publish the complete source history in `moodle-local_coursesignal`.
- [ ] Add a public issue tracker and documentation URL.
- [ ] Install the ZIP on a clean Moodle 4.4 site with developer debugging enabled.
- [ ] Install the ZIP on a clean Moodle 4.5 site with developer debugging enabled.
- [ ] Install the ZIP on a clean Moodle 5.2 site with developer debugging enabled.
- [ ] Run Moodle PHPUnit tests for `local_coursesignal`.
- [ ] Run Moodle Plugin CI on the public repository.
- [ ] Test MySQL/MariaDB and PostgreSQL.
- [ ] Test learner, editing teacher, manager and administrator permissions.
- [ ] Test email/popup notifications with cron configured.
- [ ] Capture anonymised screenshots.
- [ ] Upload the ZIP whose root directory is `coursesignal`.

The remaining unchecked items require the maintainer's public repository, live Moodle environments or Marketplace account. They cannot be completed or truthfully represented by source files alone.
