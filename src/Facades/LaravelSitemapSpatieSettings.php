<?php

declare(strict_types=1);

namespace SkyRaptor\LaravelSitemapSpatieSettings\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \SkyRaptor\LaravelSitemapSpatieSettings\LaravelSitemapSpatieSettings
 */
class LaravelSitemapSpatieSettings extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \SkyRaptor\LaravelSitemapSpatieSettings\LaravelSitemapSpatieSettings::class;
    }
}
