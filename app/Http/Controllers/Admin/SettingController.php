<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SettingController extends Controller
{
    /**
     * Display settings & SEO manager interface.
     */
    public function index(): View
    {
        $settings = [
            // Launch & Visibility Mode
            'site_launch_mode' => Setting::get('site_launch_mode', 'live'),
            'coming_soon_title' => Setting::get('coming_soon_title', "We're Putting the Finishing Touches on Our Digital Platform"),
            'coming_soon_subtitle' => Setting::get('coming_soon_subtitle', 'Rise O Solution is preparing to launch our full enterprise digital experience. In the meantime, explore our primary capabilities or consult directly with our technical growth directors.'),
            'coming_soon_launch_date' => Setting::get('coming_soon_launch_date', '2026-12-01'),

            // General
            'site_name' => Setting::get('site_name', 'Rise O Solution'),
            'site_tagline' => Setting::get('site_tagline', 'Build Your Brand. Accelerate Your Growth.'),
            'site_core_message' => Setting::get('site_core_message', 'Modern Branding, Marketing & Digital Growth Agency.'),
            // Contact
            'contact_email' => Setting::get('contact_email', 'riseosolution@gmail.com'),
            'contact_phone' => Setting::get('contact_phone', '+91-97731 24586'),
            'contact_address' => Setting::get('contact_address', 'Vadodara, Gujarat, India'),
            'contact_map_location' => Setting::get('contact_map_location', 'Vadodara, Gujarat, India'),
            'contact_map_iframe' => Setting::get('contact_map_iframe', ''),
            'business_hours' => Setting::get('business_hours', 'Mon - Sat: 9:30 AM - 6:30 PM IST'),
            // Social
            'social_linkedin' => Setting::get('social_linkedin', 'https://linkedin.com/company/riseosolutions'),
            'social_facebook' => Setting::get('social_facebook', 'https://facebook.com/riseosolution'),
            'social_twitter' => Setting::get('social_twitter', 'https://x.com/riseosolutions'),
            'social_instagram' => Setting::get('social_instagram', 'https://instagram.com/riseosolutions'),
            // SEO
            'meta_title_default' => Setting::get('meta_title_default', 'Rise O Solution | Branding, Digital Marketing, SEO & Web Development'),
            'meta_description_default' => Setting::get('meta_description_default', 'Modern branding, digital marketing, technical SEO, and website development for manufacturing, engineering, and B2B enterprises.'),
            'site_robots' => Setting::get('site_robots', 'noindex, nofollow'),
            'footer_about' => Setting::get('footer_about', 'A strategic digital growth partner helping manufacturing, engineering, and B2B leaders build brand authority, generate qualified enquiries, and scale digitally.'),
            'footer_copyright' => Setting::get('footer_copyright', '© 2026 Rise O Solution. All rights reserved.'),
            // Blog Author Defaults
            'blog_author_default_name' => Setting::get('blog_author_default_name', 'Dhruv Gajera'),
            'blog_author_default_title' => Setting::get('blog_author_default_title', 'B2B Strategy & Technical Marketing Director'),
            'blog_author_default_avatar' => Setting::get('blog_author_default_avatar', 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=120&h=120&q=80'),
            'blog_author_connect_url' => Setting::get('blog_author_connect_url', '/contact'),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    /**
     * Update settings.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_launch_mode' => ['required', 'string', 'in:live,landing_only,coming_soon'],
            'coming_soon_title' => ['nullable', 'string', 'max:255'],
            'coming_soon_subtitle' => ['nullable', 'string', 'max:1000'],
            'coming_soon_launch_date' => ['nullable', 'string', 'max:50'],
            'site_name' => ['required', 'string', 'max:100'],
            'site_tagline' => ['required', 'string', 'max:255'],
            'site_core_message' => ['nullable', 'string', 'max:255'],
            'contact_email' => ['required', 'email', 'max:150'],
            'contact_phone' => ['required', 'string', 'max:50'],
            'contact_address' => ['required', 'string', 'max:255'],
            'contact_map_location' => ['nullable', 'string', 'max:255'],
            'contact_map_iframe' => ['nullable', 'string', 'max:2000'],
            'business_hours' => ['nullable', 'string', 'max:100'],
            'social_linkedin' => ['nullable', 'url', 'max:255'],
            'social_facebook' => ['nullable', 'url', 'max:255'],
            'social_twitter' => ['nullable', 'url', 'max:255'],
            'social_instagram' => ['nullable', 'url', 'max:255'],
            'meta_title_default' => ['required', 'string', 'max:255'],
            'meta_description_default' => ['required', 'string', 'max:500'],
            'site_robots' => ['required', 'string', Rule::in(['noindex, nofollow', 'index, follow', 'noindex, follow'])],
            'footer_about' => ['nullable', 'string', 'max:1000'],
            'footer_copyright' => ['nullable', 'string', 'max:255'],
            'blog_author_default_name' => ['nullable', 'string', 'max:255'],
            'blog_author_default_title' => ['nullable', 'string', 'max:255'],
            'blog_author_default_avatar' => ['nullable', 'string', 'max:500'],
            'blog_author_connect_url' => ['nullable', 'string', 'max:255'],
        ]);

        foreach ($validated as $key => $value) {
            $group = match (true) {
                $key === 'site_launch_mode' || str_starts_with($key, 'coming_soon_') => 'launch',
                str_starts_with($key, 'contact_') || $key === 'business_hours' => 'contact',
                str_starts_with($key, 'social_') => 'social',
                $key === 'site_robots' || str_starts_with($key, 'meta_') => 'seo',
                str_starts_with($key, 'blog_') => 'blog',
                default => 'general',
            };

            Setting::set($key, $value, 'string', $group, true);
        }

        return redirect()->route('admin.settings.index')->with('success', 'Site settings and SEO metadata updated successfully.');
    }
}
