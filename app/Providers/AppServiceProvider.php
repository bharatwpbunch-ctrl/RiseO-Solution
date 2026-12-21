<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Share site settings globally across public views
        View::composer(['layouts.frontend', 'components.frontend.*', 'frontend.*'], function ($view) {
            try {
                if (Schema::hasTable('settings')) {
                    $rawSiteName = Setting::get('site_name', 'Rise O Solution');
                    $cleanSiteName = str_ireplace(['RiseO Solutions', 'Rise O Solutions', 'RiseO Solution'], 'Rise O Solution', $rawSiteName);

                    $rawPhone = Setting::get('contact_phone', '+91-97731 24586');
                    if (strpos($rawPhone, '98765') !== false) {
                        $rawPhone = '+91-97731 24586';
                    }

                    $rawEmail = Setting::get('contact_email', 'riseosolution@gmail.com');
                    if (stripos($rawEmail, 'hello@riseosolutions') !== false || stripos($rawEmail, 'admin@riseosolutions') !== false) {
                        $rawEmail = 'riseosolution@gmail.com';
                    }

                    $rawAddress = Setting::get('contact_address', 'Vadodara, Gujarat, India');
                    if (stripos($rawAddress, 'Ahmedabad') !== false) {
                        $rawAddress = 'Vadodara, Gujarat, India';
                    }

                    $rawRobots = Setting::get('site_robots', 'noindex, nofollow');
                    if ($rawRobots === 'index, follow') {
                        $rawRobots = 'noindex, nofollow';
                    }

                    $view->with('siteSettings', [
                        'site_name' => $cleanSiteName,
                        'site_tagline' => Setting::get('site_tagline', 'Build Your Brand. Accelerate Your Growth.'),
                        'site_core_message' => Setting::get('site_core_message', 'Modern Branding, Marketing & Digital Growth Agency.'),
                        'contact_email' => $rawEmail,
                        'contact_phone' => $rawPhone,
                        'contact_address' => $rawAddress,
                        'business_hours' => Setting::get('business_hours', 'Mon - Sat: 9:30 AM - 6:30 PM IST'),
                        'social_linkedin' => Setting::get('social_linkedin', 'https://linkedin.com/company/riseosolutions'),
                        'social_facebook' => Setting::get('social_facebook', 'https://facebook.com/riseosolution'),
                        'social_twitter' => Setting::get('social_twitter', 'https://x.com/riseosolutions'),
                        'social_instagram' => Setting::get('social_instagram', 'https://instagram.com/riseosolutions'),
                        'meta_title_default' => str_ireplace(['RiseO Solutions', 'Rise O Solutions', 'RiseO Solution'], 'Rise O Solution', Setting::get('meta_title_default', 'Rise O Solution | Build Your Brand. Accelerate Your Growth.')),
                        'meta_description_default' => str_ireplace(['RiseO Solutions', 'Rise O Solutions', 'RiseO Solution'], 'Rise O Solution', Setting::get('meta_description_default', 'Rise O Solution is a modern branding, marketing, and digital growth agency helping manufacturing, industrial, and B2B businesses scale across India.')),
                        'site_robots' => $rawRobots,
                        'footer_about' => str_ireplace(['RiseO Solutions', 'Rise O Solutions'], 'Rise O Solution', Setting::get('footer_about', 'Your modern digital growth partner. We build brands and accelerate growth for industrial and B2B businesses.')),
                        'footer_copyright' => '© 2026 Rise O Solution. All rights reserved.',
                    ]);
                }
            } catch (\Throwable) {
                // Graceful fallback during install or migrations
            }
        });
    }
}
