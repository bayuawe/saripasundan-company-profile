<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SettingTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            [
                'key' => 'site_title',
                'group' => 'general',
                'type' => 'text',
                'label' => 'Site Title',
                'value' => 'Sari Pasundan',
            ],
            [
                'key' => 'site_description',
                'group' => 'general',
                'type' => 'textarea',
                'label' => 'Site Description',
                'value' => 'Oleh-oleh khas Jawa Barat, menghadirkan aneka camilan tradisional dan modern, dari kue basah, kue kering, hingga jajanan unik, semuanya dibuat dengan bahan berkualitas dan cita rasa autentik Jawa Barat.',
            ],
            [
                'key' => 'meta_description',
                'group' => 'seo',
                'type' => 'textarea',
                'label' => 'Meta Description',
                'value' => 'Temukan oleh-oleh khas Jawa Barat, dari kue tradisional hingga camilan modern, dengan rasa autentik dan bahan berkualitas, cocok untuk hadiah atau dinikmati sendiri.',
            ],
            [
                'key' => 'meta_keywords',
                'group' => 'seo',
                'type' => 'textarea',
                'label' => 'Meta Keywords',
                'value' => 'oleh-oleh Jawa Barat, kue khas Jawa Barat, camilan tradisional, kue modern, jajanan autentik, oleh-oleh makanan, kue lumer, snack Jawa Barat, hadiah khas Jawa Barat, kuliner Jawa Barat',
            ],
            [
                'key' => 'site_logo',
                'group' => 'general',
                'type' => 'image',
                'label' => 'Site Logo',
                'value' => null,
            ],
            [
                'key' => 'site_favicon',
                'group' => 'general',
                'type' => 'image',
                'label' => 'Favicon',
                'value' => null,
            ],
            [
                'key' => 'hero_images',
                'group' => 'hero',
                'type' => 'gallery',
                'label' => 'Hero Images',
                'value' => null,
            ],
            [
                'key' => 'about_image',
                'group' => 'about',
                'type' => 'image',
                'label' => 'About Image',
                'value' => null,
            ],
            [
                'key' => 'contact_image',
                'group' => 'contact',
                'type' => 'image',
                'label' => 'Contact Image',
                'value' => null,
            ],
            [
                'key' => 'hero_title',
                'group' => 'hero',
                'type' => 'text',
                'label' => 'Hero Title',
                'value' => 'Oleh-Oleh Khas Jawa Barat, Lumer dan Autentik',
            ],
            [
                'key' => 'hero_subtitle',
                'group' => 'hero',
                'type' => 'textarea',
                'label' => 'Hero Subtitle',
                'value' => 'Nikmati camilan tradisional dan modern dengan rasa autentik Jawa Barat, sempurna untuk oleh-oleh atau teman santai Anda',
            ],
            [
                'key' => 'about_content',
                'group' => 'about',
                'type' => 'richtext',
                'label' => 'About Content',
                'value' => '<p>Restoran Nusantara hadir sejak tahun 2018 dengan komitmen untuk melestarikan cita rasa autentik menyajikan oleh-oleh khas Jawa Barat dengan kualitas terbaik. Kami menawarkan beragam kue tradisional dan modern yang lezat, lumer di mulut, dan cocok untuk hadiah maupun dinikmati sendiri. Komitmen kami adalah menjaga cita rasa autentik Jawa Barat di setiap produk.</p>
<p>Kunjungi kami dan nikmati pengalaman yang tak terlupakan.</p>',
            ],
            [
                'key' => 'contact_address',
                'group' => 'contact',
                'type' => 'text',
                'label' => 'Address',
                'value' => 'Jl. Paus No.505, Marpoyan Damai, Pekanbaru, Riau 28292',
            ],
            [
                'key' => 'contact_email',
                'group' => 'contact',
                'type' => 'text',
                'label' => 'Email',
                'value' => 'saripasundan@gmail.com',
            ],
            [
                'key' => 'contact_phone',
                'group' => 'contact',
                'type' => 'text',
                'label' => 'Phone',
                'value' => '(021) 555-7890',
            ],
            [
                'key' => 'social_facebook',
                'group' => 'social',
                'type' => 'text',
                'label' => 'Facebook',
                'value' => 'https://facebook.com/saripasundan',
            ],
            [
                'key' => 'social_tiktok', // Assumed from context, original was twitter link
                'group' => 'social',
                'type' => 'text',
                'label' => 'TikTok',
                'value' => 'https://twitter.com/saripasundan', // Keeping original value to be safe
            ],
            [
                'key' => 'social_instagram',
                'group' => 'social',
                'type' => 'text',
                'label' => 'Instagram',
                'value' => 'https://instagram.com/saripasundan',
            ],
        ];

        foreach ($settings as $setting) {
            SiteSetting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
