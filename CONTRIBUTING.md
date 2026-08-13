# Contributing to CourseSignal

Thank you for contributing to CourseSignal. Contributions should remain useful to the wider Moodle community and preserve Moodle's security, privacy, accessibility and cross-database guarantees.

## Before opening an issue

1. Reproduce the behaviour on a currently supported Moodle release using the Boost theme.
2. Enable developer debugging and record the complete Moodle, PHP and database versions.
3. Search existing issues after the public repository is available.
4. Remove learner names, email addresses, report descriptions and all credentials from logs and screenshots.

Security vulnerabilities must follow `SECURITY.md` and must not be posted as public issues.

## Development requirements

- Follow the Moodle coding style and use Moodle core APIs.
- Keep all code, identifiers and comments in English.
- Put every user-visible string in `lang/en/local_coursesignal.php`.
- Use the Moodle Data Manipulation API without database-specific SQL.
- Check capabilities at the context where data is accessed or changed.
- Use Moodle forms or an equivalent sesskey-protected workflow for state changes.
- Update Privacy API metadata, export and deletion whenever stored personal data changes.
- Preserve keyboard operation, visible labels and text alternatives.
- Do not introduce external services or third-party libraries without documenting the dependency and licence.
- Add or update automated tests for behaviour changes.

## Pull requests

Create a focused branch and a pull request containing:

- A concise explanation of the problem and solution.
- Tests covering the change.
- Moodle, PHP and database versions used for validation.
- Screenshots for visible interface changes, with personal information removed.
- Updated documentation and `CHANGELOG.md` when appropriate.

The Moodle Plugin CI workflow must pass before a release is prepared.

## Licence

By contributing, you agree that your contribution is licensed under the GNU General Public License version 3 or later, consistent with CourseSignal and Moodle.
