<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Services\SiteSettingsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class SiteSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_returns_default_value_if_key_missing()
    {
        $this->assertEquals('Default Value', settings('missing_key', 'Default Value'));
    }

    public function test_it_returns_database_value()
    {
        SiteSetting::create([
            'key' => 'site_title',
            'value' => 'My Awesome Site',
            'type' => 'text',
            'label' => 'Site Title',
        ]);

        // Clear cache first
        Cache::forget('site_settings');

        $this->assertEquals('My Awesome Site', settings('site_title'));
    }

    public function test_it_caches_settings()
    {
        SiteSetting::create([
            'key' => 'cached_key',
            'value' => 'Cached Value',
            'type' => 'text',
            'label' => 'Cached Key',
        ]);

        Cache::forget('site_settings');

        $this->assertEquals('Cached Value', settings('cached_key'));

        // Access directly DB to change value
        SiteSetting::where('key', 'cached_key')->update(['value' => 'New Value']);

        // Helper should still return cached value because we haven't cleared cache
        $this->assertEquals('Cached Value', settings('cached_key'));

        // Clear cache
        app(SiteSettingsService::class)->clearCache();

        // Helper should return new value
        $this->assertEquals('New Value', settings('cached_key'));
    }
}
