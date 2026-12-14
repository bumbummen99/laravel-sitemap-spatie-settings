<?php

declare(strict_types=1);

namespace SkyRaptor\LaravelSitemapSpatieSettings\Support;

use SkyRaptor\LaravelSitemap\Services\SitemapChanges;
use Spatie\LaravelSettings\Settings;

class TrackedSettingsRevision
{
    /** @param class-string<Settings> $settingsClass */
    public static function for(string $settingsClass): string
    {
        return SitemapChanges::dependencyRevision($settingsClass);
    }
}
