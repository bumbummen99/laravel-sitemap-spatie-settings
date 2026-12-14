<?php

declare(strict_types=1);

namespace LaravelSitemapSpatieSettings\LaravelSitemapSpatieSettings;

use Illuminate\Support\ServiceProvider;
use LaravelSitemapSpatieSettings\LaravelSitemapSpatieSettings\Console\Commands\LaravelSitemapSpatieSettingsCommand;

class LaravelSitemapSpatieSettingsServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/laravel-sitemap-spatie-settings.php', 'laravel-sitemap-spatie-settings');

        $this->app->singleton(LaravelSitemapSpatieSettings::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../routes/laravel-sitemap-spatie-settings.php');

        $this->loadViewsFrom(__DIR__.'/../resources/views', 'laravel-sitemap-spatie-settings');

        $this->loadTranslationsFrom(__DIR__.'/../lang', 'laravel-sitemap-spatie-settings');

        if (! $this->app->runningInConsole()) {
            return;
        }

        $this->publishes([
            __DIR__.'/../config/laravel-sitemap-spatie-settings.php' => config_path('laravel-sitemap-spatie-settings.php'),
        ], ['laravel-sitemap-spatie-settings', 'laravel-sitemap-spatie-settings-config']);

        $this->publishes([
            __DIR__.'/../resources/views' => resource_path('views/vendor/laravel-sitemap-spatie-settings'),
        ], ['laravel-sitemap-spatie-settings', 'laravel-sitemap-spatie-settings-views']);

        $this->publishes([
            __DIR__.'/../lang' => $this->app->langPath('vendor/laravel-sitemap-spatie-settings'),
        ], ['laravel-sitemap-spatie-settings', 'laravel-sitemap-spatie-settings-lang']);

        $this->publishes([
            __DIR__.'/../public' => public_path('vendor/laravel-sitemap-spatie-settings'),
        ], ['laravel-sitemap-spatie-settings', 'laravel-sitemap-spatie-settings-assets']);

        $this->publishesMigrations([
            __DIR__.'/../database/migrations' => database_path('migrations'),
        ], ['laravel-sitemap-spatie-settings', 'laravel-sitemap-spatie-settings-migrations']);

        $this->commands([
            LaravelSitemapSpatieSettingsCommand::class,
        ]);
    }
}
