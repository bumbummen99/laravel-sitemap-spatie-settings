<?php

declare(strict_types=1);

namespace SkyRaptor\LaravelSitemapSpatieSettings\Tests\Fixtures;

use SkyRaptor\LaravelSitemapSpatieSettings\Concerns\TracksSitemapSettings;
use SkyRaptor\LaravelSitemapSpatieSettings\Contracts\TrackedSettings;
use Spatie\LaravelSettings\Settings;

class FixtureSettings extends Settings implements TrackedSettings
{
    use TracksSitemapSettings;

    public string $title;

    public static function group(): string
    {
        return 'fixture';
    }
}
