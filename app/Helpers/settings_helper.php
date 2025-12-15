<?php

use App\Services\SiteSettingsService;

if (!function_exists('settings')) {
    /**
     * Get a site setting by key.
     *
     * @param  string  $key
     * @param  mixed  $default
     * @return mixed
     */
    function settings($key, $default = null)
    {
        return app(SiteSettingsService::class)->get($key, $default);
    }
}
