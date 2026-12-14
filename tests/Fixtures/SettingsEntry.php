<?php

declare(strict_types=1);

namespace SkyRaptor\LaravelSitemapSpatieSettings\Tests\Fixtures;

use SkyRaptor\LaravelSitemap\Concerns\TracksSitemapEntryChanges;
use SkyRaptor\LaravelSitemap\Contracts\HasChangeStrategies;
use SkyRaptor\LaravelSitemap\Entries\SitemapEntry;
use SkyRaptor\LaravelSitemapSpatieSettings\ChangeStrategies\SettingsChanges;

class SettingsEntry extends SitemapEntry implements HasChangeStrategies
{
    use TracksSitemapEntryChanges;

    public function getUrl(): string
    {
        return 'https://example.test/settings';
    }

    public function modificationPage(): ?string
    {
        return 'settings-page';
    }

    public function changeStrategies(): array
    {
        return [new SettingsChanges([FixtureSettings::class])];
    }
}
