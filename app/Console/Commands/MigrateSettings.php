<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class MigrateSettings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:migrate-settings';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $setting = \App\Models\Setting::first();

        if (!$setting) {
            $this->info('No settings found to migrate.');
            return;
        }

        $this->info('Migrating settings...');

        $mapping = [
            'site_title' => ['group' => 'general', 'type' => 'text', 'label' => 'Judul Situs'],
            'site_description' => ['group' => 'general', 'type' => 'text', 'label' => 'Deskripsi Situs'],
            'site_logo' => ['group' => 'general', 'type' => 'image', 'label' => 'Logo Situs'],
            'site_favicon' => ['group' => 'general', 'type' => 'image', 'label' => 'Favicon'],
            'meta_description' => ['group' => 'general', 'type' => 'textarea', 'label' => 'Meta Description'],
            'meta_keywords' => ['group' => 'general', 'type' => 'textarea', 'label' => 'Meta Keywords'],
            'hero_title' => ['group' => 'hero', 'type' => 'text', 'label' => 'Hero Title'],
            'hero_subtitle' => ['group' => 'hero', 'type' => 'text', 'label' => 'Hero Subtitle'],
            'hero_images' => ['group' => 'hero', 'type' => 'image', 'label' => 'Hero Images'],
            'about_content' => ['group' => 'about', 'type' => 'textarea', 'label' => 'About Content'],
            'about_image' => ['group' => 'about', 'type' => 'image', 'label' => 'About Image'],
            'contact_address' => ['group' => 'contact', 'type' => 'text', 'label' => 'Alamat'],
            'contact_email' => ['group' => 'contact', 'type' => 'text', 'label' => 'Email'],
            'contact_phone' => ['group' => 'contact', 'type' => 'text', 'label' => 'Telepon'],
            'contact_image' => ['group' => 'contact', 'type' => 'image', 'label' => 'Contact Image'],
            'social_facebook' => ['group' => 'social', 'type' => 'text', 'label' => 'Facebook'],
            'social_instagram' => ['group' => 'social', 'type' => 'text', 'label' => 'Instagram'],
            'social_tiktok' => ['group' => 'social', 'type' => 'text', 'label' => 'TikTok'],
        ];

        foreach ($mapping as $key => $config) {
            $value = $setting->$key ?? null;
            // Skip if value is null and it's not an image (images are handled via media)
            // But we should create the row anyway for the UI

            $siteSetting = \App\Models\SiteSetting::updateOrCreate(
                ['key' => $key],
                [
                    'label' => $config['label'],
                    'value' => $config['type'] === 'image' ? null : $value,
                    'type' => $config['type'],
                    'group' => $config['group'],
                ]
            );

            // Handle Media
            if ($config['type'] === 'image' && $setting->hasMedia($key)) {
                $mediaItems = $setting->getMedia($key);
                foreach ($mediaItems as $media) {
                    $media->copy($siteSetting, 'image');
                }
            }
        }

        $this->info('Settings migrated successfully.');
    }
}
