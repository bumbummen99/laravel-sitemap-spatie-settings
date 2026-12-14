<?php

declare(strict_types=1);

namespace SkyRaptor\LaravelSitemapSpatieSettings\ChangeStrategies;

use InvalidArgumentException;
use SkyRaptor\LaravelSitemap\Contracts\DependencyChangeStrategy;
use SkyRaptor\LaravelSitemapSpatieSettings\Concerns\TracksSitemapSettings;
use SkyRaptor\LaravelSitemapSpatieSettings\Contracts\TrackedSettings;

final readonly class SettingsChanges implements DependencyChangeStrategy
{
    /** @var non-empty-list<class-string<TrackedSettings>> */
    private array $settings;

    /** @param list<mixed> $settings */
    public function __construct(array $settings)
    {
        if ($settings === []) {
            throw new InvalidArgumentException('A settings change strategy requires at least one settings class.');
        }

        $validated = [];

        foreach ($settings as $class) {
            if (! is_string($class) || ! is_a($class, TrackedSettings::class, true)
                || ! in_array(TracksSitemapSettings::class, class_uses_recursive($class), true)) {
                throw new InvalidArgumentException('Tracked settings must implement '.TrackedSettings::class.' and use '.TracksSitemapSettings::class.'.');
            }

            $validated[] = $class;
        }

        $this->settings = array_values(array_unique($validated));
    }

    public function key(): string
    {
        $settings = $this->settings;
        sort($settings);

        return 'settings:'.hash('sha256', implode(',', $settings));
    }

    /** @return non-empty-list<class-string<TrackedSettings>> */
    public function dependencies(): array
    {
        return $this->settings;
    }
}
