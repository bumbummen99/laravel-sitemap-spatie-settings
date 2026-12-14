<?php

declare(strict_types=1);

namespace SkyRaptor\LaravelSitemapSpatieSettings\Tests;

use SkyRaptor\LaravelSitemapSpatieSettings\LaravelSitemapSpatieSettingsServiceProvider;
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
