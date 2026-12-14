<?php

declare(strict_types=1);

namespace SkyRaptor\LaravelSitemapSpatieSettings\Support;

use LogicException;
use SkyRaptor\LaravelSitemap\Contracts\DependencyChangeStrategy;
use SkyRaptor\LaravelSitemap\Contracts\SharedChangeStrategies;
use SkyRaptor\LaravelSitemapSpatieSettings\ChangeStrategies\SettingsChanges;

/**
 * Adds the configured shared settings to every sitemap entry with a modification page.
 */
class SharedSettingsChanges implements SharedChangeStrategies
{
    public function fingerprint(): string
    {
        return hash('sha256', serialize($this->settings()));
    }

    public function strategies(array $own): array
    {
        $ownSettings = [];

        foreach ($own as $strategy) {
            if ($strategy instanceof DependencyChangeStrategy) {
                array_push($ownSettings, ...$strategy->dependencies());
            }
        }

        $settings = array_values(array_diff($this->settings(), $ownSettings));

        return $settings === [] ? [] : [new SettingsChanges($settings)];
    }

    /** @return list<string> */
    private function settings(): array
    {
        if (config('laravel-sitemap.shared.settings', []) !== []) {
            throw new LogicException('Move laravel-sitemap.shared.settings to laravel-sitemap-spatie-settings.shared.');
        }

        $settings = config('laravel-sitemap-spatie-settings.shared', []);

        if (! is_array($settings) || ! array_is_list($settings)) {
            throw new LogicException('Shared sitemap settings must be a list of class names.');
        }

        foreach ($settings as $class) {
            if (! is_string($class)) {
                throw new LogicException('Shared sitemap settings must be a list of class names.');
            }
        }

        return $settings;
    }
}
