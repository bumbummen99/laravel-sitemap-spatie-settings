<?php

declare(strict_types=1);

namespace LaravelSitemapSpatieSettings\LaravelSitemapSpatieSettings\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \LaravelSitemapSpatieSettings\LaravelSitemapSpatieSettings\LaravelSitemapSpatieSettings
 */
class LaravelSitemapSpatieSettings extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \LaravelSitemapSpatieSettings\LaravelSitemapSpatieSettings\LaravelSitemapSpatieSettings::class;
    }
}
