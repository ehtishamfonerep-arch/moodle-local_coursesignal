# Security policy

## Supported versions

Security fixes are provided for the latest CourseSignal release on Moodle versions declared by that release's `version.php` file. Administrators should run a maintained Moodle branch and keep Moodle, PHP, the database and CourseSignal updated.

## Reporting a vulnerability

Do not disclose a suspected vulnerability through a public issue, forum, screenshot or course report.

After the public source repository is created, use its private security-advisory feature to contact the maintainer. Include:

- The CourseSignal, Moodle, PHP and database versions.
- A minimal reproduction that uses test data only.
- The required role and capabilities.
- The expected security impact.
- Any suggested mitigation.

Do not include production credentials, access tokens, personal information or confidential course content. The maintainer should acknowledge a valid private report, investigate it and coordinate disclosure after affected users have a reasonable opportunity to update.

## Security design

CourseSignal uses Moodle authentication, contexts, capabilities, forms, parameter validation, output escaping, messaging and Privacy APIs. It does not send data to an external service and does not include third-party runtime libraries.
