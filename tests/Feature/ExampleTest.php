<?php

declare(strict_types=1);

use LaravelSitemapSpatieSettings\LaravelSitemapSpatieSettings\LaravelSitemapSpatieSettings;

it('resolves the singleton', function () {
    expect(app(LaravelSitemapSpatieSettings::class))->toBeInstanceOf(LaravelSitemapSpatieSettings::class);
});

it('returns the same instance from the container', function () {
    expect(app(LaravelSitemapSpatieSettings::class))->toBe(app(LaravelSitemapSpatieSettings::class));
});

it('merges the package config', function () {
    expect(config('laravel-sitemap-spatie-settings.placeholder'))->toBe('default');
});

it('loads the package translations', function () {
    expect(trans('laravel-sitemap-spatie-settings::messages.placeholder'))->toBe('LaravelSitemapSpatieSettings placeholder translation.');
});

it('loads the package views', function () {
    expect(view()->exists('laravel-sitemap-spatie-settings::placeholder'))->toBeTrue();
});

it('registers the artisan command', function () {
    $this->artisan('laravel-sitemap-spatie-settings:placeholder')
        ->expectsOutputToContain('LaravelSitemapSpatieSettings placeholder command executed.')
        ->assertSuccessful();
});
