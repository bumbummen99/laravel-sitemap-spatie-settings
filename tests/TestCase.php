<?php

declare(strict_types=1);

namespace LaravelSitemapSpatieSettings\LaravelSitemapSpatieSettings\Tests;

use LaravelSitemapSpatieSettings\LaravelSitemapSpatieSettings\LaravelSitemapSpatieSettingsServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            LaravelSitemapSpatieSettingsServiceProvider::class,
        ];
    }
}
