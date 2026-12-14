<?php

declare(strict_types=1);

namespace SkyRaptor\LaravelSitemapSpatieSettings;

use Illuminate\Support\ServiceProvider;
use LogicException;
use SkyRaptor\LaravelSitemap\Contracts\SharedChangeStrategies;
use SkyRaptor\LaravelSitemapSpatieSettings\Support\RevisionedSettingsCacheFactory;
use SkyRaptor\LaravelSitemapSpatieSettings\Support\SharedSettingsChanges;
use Spatie\LaravelSettings\LaravelSettingsServiceProvider as SpatieSettingsServiceProvider;
use Spatie\LaravelSettings\SettingsContainer;
use Spatie\LaravelSettings\Support\SettingsCacheFactory;

class LaravelSitemapSpatieSettingsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/laravel-sitemap-spatie-settings.php', 'laravel-sitemap-spatie-settings');

        $this->app->tag([SharedSettingsChanges::class], SharedChangeStrategies::class);
        $this->app->booting(fn () => $this->registerSettingsCache());
    }

    public function boot(): void
    {
        if (! $this->app->runningInConsole()) {
            return;
        }

        $this->publishes([
            __DIR__.'/../config/laravel-sitemap-spatie-settings.php' => config_path('laravel-sitemap-spatie-settings.php'),
        ], ['laravel-sitemap-spatie-settings', 'laravel-sitemap-spatie-settings-config']);
    }

    private function registerSettingsCache(): void
    {
        if (! class_exists(SettingsContainer::class) || ! $this->app->getProvider(SpatieSettingsServiceProvider::class)) {
            throw new LogicException('The settings integration requires the spatie/laravel-settings service provider.');
        }

        $factory = $this->app->make(SettingsCacheFactory::class);

        foreach ($factory->all() as $cache) {
            if ($cache->isEnabled()) {
                $this->app->bind(SettingsCacheFactory::class, fn () => new RevisionedSettingsCacheFactory(config('settings')));
                $this->app->make(SettingsContainer::class)->registerBindings();

                return;
            }
        }
    }
}
