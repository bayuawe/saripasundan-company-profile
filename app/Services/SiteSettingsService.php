<?php

namespace App\Services;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Cache;

class SiteSettingsService
{
    /**
     * Get a setting value by key.
     *
     * @param  string  $key
     * @param  mixed  $default
     * @return mixed
     */
    public function get($key, $default = null)
    {
        $settings = $this->getAllCached();

        if (isset($settings[$key])) {
            return $settings[$key];
        }

        return $default;
    }

    /**
     * Get all settings cached.
     *
     * @return array
     */
    public function getAllCached()
    {
        return Cache::rememberForever('site_settings', function () {
            // Retrieve all settings
            $settings = SiteSetting::all();

            $mapped = [];
            foreach ($settings as $setting) {
                if ($setting->type === 'image') {
                    $url = $setting->getFirstMediaUrl('image', 'preview');
                    $mapped[$setting->key] = !empty($url) ? $url : $setting->getFirstMediaUrl('image');
                } elseif ($setting->type === 'gallery') {
                    $mapped[$setting->key] = $setting->getMedia('image')->map(fn($media) => $media->getUrl());
                } else {
                    $mapped[$setting->key] = $setting->value;
                }
            }
            return $mapped;
        });
    }

    /**
     * Clear settings cache.
     */
    public function clearCache()
    {
        Cache::forget('site_settings');
    }
}
