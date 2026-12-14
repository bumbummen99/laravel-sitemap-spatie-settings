<?php

declare(strict_types=1);

namespace SkyRaptor\LaravelSitemapSpatieSettings\Tests;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\DB;
use LogicException;
use Orchestra\Testbench\TestCase as Orchestra;
use SkyRaptor\LaravelSitemap\Providers\LaravelSitemapServiceProvider;
use SkyRaptor\LaravelSitemapSpatieSettings\LaravelSitemapSpatieSettingsServiceProvider;
use SkyRaptor\LaravelSitemapSpatieSettings\Tests\Fixtures\FixtureSettings;
use SkyRaptor\LaravelSitemapSpatieSettings\Tests\Fixtures\SettingsEntry;
use Spatie\LaravelSettings\LaravelSettingsServiceProvider;
use Spatie\LaravelSettings\SettingsContainer;
use Spatie\Sitemap\SitemapServiceProvider;

abstract class TestCase extends Orchestra
{
    protected string $sitemapPath;

    protected function defineEnvironment($app): void
    {
        $this->sitemapPath = sys_get_temp_dir().DIRECTORY_SEPARATOR.'laravel-sitemap-'.bin2hex(random_bytes(8));
        $settings = require dirname(__DIR__).'/vendor/spatie/laravel-settings/config/settings.php';
        $settings['settings'] = [FixtureSettings::class];
        $settings['auto_discover_settings'] = [];
        $settings['cache']['enabled'] = true;
        $settings['cache']['store'] = 'array';
        $app['config']->set('settings', $settings);
        $app['config']->set('cache.default', 'array');
        $app['config']->set('laravel-sitemap.entries', [SettingsEntry::class]);
        $app['config']->set('laravel-sitemap.generation', 'queue');
        $app['config']->set('laravel-sitemap.cache_store', 'array');
        $app['config']->set('laravel-sitemap.disk', 'sitemap-settings-test');
        $app['config']->set('laravel-sitemap.local_copy_path', $this->sitemapPath.DIRECTORY_SEPARATOR.'local');
        $app['config']->set('filesystems.disks.sitemap-settings-test', [
            'driver' => 'local',
            'root' => $this->sitemapPath.DIRECTORY_SEPARATOR.'disk',
        ]);

        $server = self::serverDatabase();

        if ($server !== null) {
            $app['config']->set('database.connections.testing', $app['config']->get("database.connections.{$server}"));
            $app['config']->set('database.default', 'testing');
        }
    }

    protected function setUp(): void
    {
        parent::setUp();

        if (self::serverDatabase() !== null) {
            DB::connection('testing')->getSchemaBuilder()->dropAllTables();
        }

        $this->artisan('migrate', ['--force' => true])->assertSuccessful();
        $this->createSettingsTable();
        $settings = $this->app->make(SettingsContainer::class);
        $settings->clearCache()->registerBindings();
    }

    protected function tearDown(): void
    {
        try {
            parent::tearDown();
        } finally {
            if (isset($this->sitemapPath)) {
                // The application, and with it the File facade, is gone after the parent tear down.
                (new Filesystem)->deleteDirectory($this->sitemapPath);
            }
        }
    }

    protected function getPackageProviders($app): array
    {
        return [
            SitemapServiceProvider::class,
            LaravelSettingsServiceProvider::class,
            LaravelSitemapServiceProvider::class,
            LaravelSitemapSpatieSettingsServiceProvider::class,
        ];
    }

    public static function serverDatabase(): ?string
    {
        $database = getenv('SITEMAP_TEST_DATABASE');

        return match ($database) {
            false, '' => null,
            'mysql', 'pgsql' => $database,
            default => throw new LogicException("SITEMAP_TEST_DATABASE must be mysql or pgsql, [{$database}] given."),
        };
    }

    protected function createSettingsTable(?string $connection = null): void
    {
        $database = DB::connection($connection);
        $database->getSchemaBuilder()->create('settings', function (Blueprint $table): void {
            $table->id();
            $table->string('group');
            $table->string('name');
            $table->boolean('locked')->default(false);
            $table->text('payload');
            $table->timestamps();
            $table->unique(['group', 'name']);
        });
        $database->table('settings')->insert(['group' => 'fixture', 'name' => 'title', 'payload' => '"old"']);
    }
}
