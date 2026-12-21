<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // General
            [
                'group' => 'general',
                'key' => 'site_name',
                'value' => 'Rise O Solution',
                'type' => 'string',
                'is_public' => true,
                'description' => 'Official agency name displayed across the website',
            ],
            [
                'group' => 'general',
                'key' => 'site_tagline',
                'value' => 'Build Your Brand. Accelerate Your Growth.',
                'type' => 'string',
                'is_public' => true,
                'description' => 'Brand tagline',
            ],
            [
                'group' => 'general',
                'key' => 'site_core_message',
                'value' => 'Modern Branding, Marketing & Digital Growth Agency.',
                'type' => 'string',
                'is_public' => true,
                'description' => 'Core positioning message',
            ],

            // Contact
            [
                'group' => 'contact',
                'key' => 'contact_email',
                'value' => 'riseosolution@gmail.com',
                'type' => 'string',
                'is_public' => true,
                'description' => 'Primary public contact email',
            ],
            [
                'group' => 'contact',
                'key' => 'contact_phone',
                'value' => '+91-97731 24586',
                'type' => 'string',
                'is_public' => true,
                'description' => 'Primary public phone number',
            ],
            [
                'group' => 'contact',
                'key' => 'contact_address',
                'value' => 'Vadodara, Gujarat, India',
                'type' => 'string',
                'is_public' => true,
                'description' => 'Headquarters address',
            ],
            [
                'group' => 'contact',
                'key' => 'contact_map_location',
                'value' => 'Vadodara, Gujarat, India',
                'type' => 'string',
                'is_public' => true,
                'description' => 'Google Map location / landmark query',
            ],
            [
                'group' => 'contact',
                'key' => 'contact_map_iframe',
                'value' => '',
                'type' => 'string',
                'is_public' => true,
                'description' => 'Custom Google Maps embed URL or iframe override',
            ],
            [
                'group' => 'contact',
                'key' => 'business_hours',
                'value' => 'Mon - Sat: 9:30 AM - 6:30 PM IST',
                'type' => 'string',
                'is_public' => true,
                'description' => 'Standard operating hours',
            ],

            // Social Media
            [
                'group' => 'social',
                'key' => 'social_linkedin',
                'value' => 'https://linkedin.com/company/riseosolutions',
                'type' => 'string',
                'is_public' => true,
                'description' => 'Official LinkedIn profile URL',
            ],
            [
                'group' => 'social',
                'key' => 'social_facebook',
                'value' => 'https://facebook.com/riseosolution',
                'type' => 'string',
                'is_public' => true,
                'description' => 'Official Facebook page URL',
            ],
            [
                'group' => 'social',
                'key' => 'social_twitter',
                'value' => 'https://x.com/riseosolutions',
                'type' => 'string',
                'is_public' => true,
                'description' => 'Official X / Twitter profile URL',
            ],
            [
                'group' => 'social',
                'key' => 'social_instagram',
                'value' => 'https://instagram.com/riseosolutions',
                'type' => 'string',
                'is_public' => true,
                'description' => 'Official Instagram profile URL',
            ],

            // SEO Defaults
            [
                'group' => 'seo',
                'key' => 'meta_title_default',
                'value' => 'Rise O Solution | Branding, Digital Marketing, SEO & Web Development',
                'type' => 'string',
                'is_public' => true,
                'description' => 'Default meta title for public pages',
            ],
            [
                'group' => 'seo',
                'key' => 'meta_description_default',
                'value' => 'Rise O Solution is a premier branding, SEO, and website development partner helping manufacturing, engineering, and B2B enterprises accelerate online growth.',
                'type' => 'text',
                'is_public' => true,
                'description' => 'Default meta description for public pages',
            ],
            [
                'group' => 'seo',
                'key' => 'site_robots',
                'value' => 'noindex, nofollow',
                'type' => 'string',
                'is_public' => true,
                'description' => 'Default robots meta tag (e.g. noindex, nofollow for staging)',
            ],
            [
                'group' => 'seo',
                'key' => 'meta_keywords_default',
                'value' => 'branding agency, digital marketing, technical SEO, web development, B2B marketing, industrial marketing, manufacturing digital growth',
                'type' => 'string',
                'is_public' => true,
                'description' => 'Default meta keywords',
            ],
        ];

        foreach ($settings as $setting) {
            Setting::firstOrCreate(['key' => $setting['key']], $setting);
        }
    }
}

