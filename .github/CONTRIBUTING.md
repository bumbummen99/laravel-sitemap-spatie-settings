# Contribution Guide

Thank you for considering contributing to Laravel Sitemap Spatie Settings! Please review the following guidelines before submitting a pull request.

For significant changes, please open an issue first so we can discuss the approach.

## Process

1. Fork the project
2. Create a new branch
3. Code, test, commit, and push
4. Open a pull request detailing your changes

## Guidelines

- Ensure the coding style passes by running `composer lint`.
- Send a coherent commit history, making sure each commit in your pull request is meaningful.
- You may need to [rebase](https://git-scm.com/book/en/v2/Git-Branching-Rebasing) to avoid merge conflicts.
- Please remember that we follow [SemVer](http://semver.org/).

## Setup

Clone your fork, then install the dev dependencies:

```bash
composer install
```

## Lint

Lint your code:

```bash
composer lint
```

## Tests

Run all tests:

```bash
composer test
```

CI also runs the suite serially against MySQL 8.4 and PostgreSQL 17 on PHP 8.5
and Laravel 13. To run these lanes locally, configure `DB_HOST`, `DB_PORT`,
`DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` for a disposable database, then run:

```bash
composer test:mysql
composer test:pgsql
```

Each command drops every table in the configured database between tests. Never
point these commands at an application database. The default suite uses SQLite.
