---
name: laravel-sitemap-spatie-settings-development
description: >
  Configure and apply the Laravel Sitemap Spatie Settings package in Laravel applications.
license: MIT
metadata:
  author: Patrick Henninger
---

# Laravel Sitemap Spatie Settings

Use this skill when a Laravel application needs to integrate the Laravel Sitemap Spatie Settings package.

## Primary Goal

- apply the `skyraptor/laravel-sitemap-spatie-settings` package's public API in the smallest correct way

## Workflow

### 1. Inspect the Laravel app context

- confirm the app is a Laravel project
- inspect the target code paths where the package should be applied

### 2. Track sitemap settings

- Install `skyraptor/laravel-sitemap-spatie-settings` following the README; it requires Laravel Sitemap `^0.2.0`. Composer discovers its provider automatically.
- Add `TracksSitemapSettings` and implement `TrackedSettings` on each Spatie Settings class that affects sitemap URLs.
- Return `new SettingsChanges([SiteSettings::class])` from the sitemap entry's `changeStrategies()`, or list the class under `laravel-sitemap-spatie-settings.shared` for dependencies shared by every entry with a modification page.
- Ensure tracked settings use Spatie's database repository on Laravel's default database connection.
- No extra integration config or migration is needed. When Spatie settings caching is enabled, the package invalidates stale cached values against sitemap page revisions.

## Rules, References, and Templates

Read before executing:

- See the package README for a complete settings class and sitemap entry example.

## Examples

- When sitemap URLs include a configurable site title, track the settings class with `SettingsChanges` so saving it refreshes the affected sitemap page.

## Anti-patterns

- do not document package internals here; keep the skill focused on adoption in Laravel apps
