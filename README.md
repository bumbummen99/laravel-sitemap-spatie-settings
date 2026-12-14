<div align="center">
    <h1>Laravel Sitemap Spatie Settings</h1>
</div>

<p align="center">
    <a href="https://packagist.org/packages/skyraptor/laravel-sitemap-spatie-settings"><img src="https://img.shields.io/packagist/v/skyraptor/laravel-sitemap-spatie-settings.svg?style=flat-square" alt="Packagist"></a>
    <a href="https://packagist.org/packages/skyraptor/laravel-sitemap-spatie-settings"><img src="https://img.shields.io/packagist/php-v/skyraptor/laravel-sitemap-spatie-settings.svg?style=flat-square" alt="PHP from Packagist"></a>
    <a href="https://github.com/bumbummen99/laravel-sitemap-spatie-settings/actions"><img alt="GitHub Workflow Status" src="https://img.shields.io/github/actions/workflow/status/bumbummen99/laravel-sitemap-spatie-settings/tests.yml?branch=master&label=Tests&style=flat-square"></a>
</p>

Connects [Spatie Laravel Settings](https://github.com/spatie/laravel-settings) to [Laravel Sitemap](https://github.com/bumbummen99/laravel-sitemap), recording sitemap changes when tracked settings are saved and keeping cached settings aligned with committed page revisions.

## Installation

Once a release is available on Packagist, you can install the package via Composer:

```bash
composer require skyraptor/laravel-sitemap-spatie-settings
```

<details>
<summary>Installing the development branch</summary>

```bash
composer config repositories.laravel-sitemap-spatie-settings vcs https://github.com/bumbummen99/laravel-sitemap-spatie-settings
composer require skyraptor/laravel-sitemap-spatie-settings:dev-master
```

</details>

Composer auto-discovers the service provider. The package requires Laravel Sitemap `^0.2.0` and `spatie/laravel-settings` 3.10.2 or newer in the 3.x series. No additional configuration or migrations are required.

## Usage

Use the integration's trait and contract on settings that affect sitemap URLs:

```php
use SkyRaptor\LaravelSitemapSpatieSettings\Concerns\TracksSitemapSettings;
use SkyRaptor\LaravelSitemapSpatieSettings\Contracts\TrackedSettings;
use Spatie\LaravelSettings\Settings;

class SiteSettings extends Settings implements TrackedSettings
{
    use TracksSitemapSettings;

    public string $title;

    public static function group(): string
    {
        return 'site';
    }
}
```

Declare the settings dependency on the sitemap entry:

```php
use SkyRaptor\LaravelSitemapSpatieSettings\ChangeStrategies\SettingsChanges;

public function changeStrategies(): array
{
    return [new SettingsChanges([SiteSettings::class])];
}
```

The entry must have a stable `modificationPage()`. Alternatively, list settings classes under `shared` in the `laravel-sitemap-spatie-settings` config to make every entry with a modification page depend on them.

Saving tracked settings records the affected page changes in the same transaction. The Spatie database repository must use Laravel's default database connection, including when using a custom settings property model.

When Spatie's settings cache is enabled, this package validates cached values against committed and pending sitemap page revisions. Saves do not write to the settings cache; the next read refreshes stale values. Untracked settings keep their normal Spatie cache behavior.

## License

Laravel Sitemap Spatie Settings is licensed under [AGPL-3.0-only](LICENSE.md) with a
[Library Integration Exception](COPYING.EXCEPTION). The exception permits
independently written applications to use the package under their own license,
including proprietary terms; the package and its covered modifications remain
subject to the AGPL.
