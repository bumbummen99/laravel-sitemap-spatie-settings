<?php

declare(strict_types=1);

namespace LaravelSitemapSpatieSettings\LaravelSitemapSpatieSettings\Console\Commands;

use Illuminate\Console\Command;

class LaravelSitemapSpatieSettingsCommand extends Command
{
    /**
     * The command signature.
     */
    protected $signature = 'laravel-sitemap-spatie-settings:placeholder';

    /**
     * The command description.
     */
    protected $description = 'Placeholder Artisan command shipped by the package laravel-sitemap-spatie-settings.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->line('LaravelSitemapSpatieSettings placeholder command executed.');

        return self::SUCCESS;
    }
}
