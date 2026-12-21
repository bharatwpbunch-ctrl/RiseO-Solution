<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComingSoonController extends Controller
{
    /**
     * Display the branded Coming Soon / Platform Launch page.
     */
    public function index(Request $request): View
    {
        $launchMode = Setting::get('site_launch_mode', 'live');
        $title = Setting::get('coming_soon_title', "We're Putting the Finishing Touches on Our Digital Platform");
        $subtitle = Setting::get('coming_soon_subtitle', 'Rise O Solution is preparing to launch our full enterprise digital experience. In the meantime, explore our primary capabilities or consult directly with our technical growth directors.');
        
        // Guarantee clean branding even if legacy database strings exist
        $title = str_ireplace(['RiseO Solutions', 'Rise O Solutions', 'RiseO Solution'], 'Rise O Solution', $title);
        $subtitle = str_ireplace(['RiseO Solutions', 'Rise O Solutions', 'RiseO Solution'], 'Rise O Solution', $subtitle);

        $targetDate = Setting::get('coming_soon_launch_date', '2026-12-01');

        $fromSection = $request->query('from');
        $sectionLabels = [
            'about' => 'About Rise O Solution & Our Engineering Standard',
            'services' => 'Specialized Technical B2B Services',
            'industries' => 'Core Industrial Sector Portals',
            'portfolio' => 'Case Studies & Client Impact Portals',
            'blog' => 'B2B Insights & Technical Articles',
            'contact' => 'Dedicated Inquiry & Consultation System',
        ];

        $fromLabel = $fromSection && isset($sectionLabels[$fromSection]) ? $sectionLabels[$fromSection] : null;

        $metaTitle = 'Platform Launch Coming Soon | ' . Setting::get('site_name', 'Rise O Solution');
        $metaDescription = $subtitle;

        return view('frontend.pages.coming-soon', compact(
            'launchMode',
            'title',
            'subtitle',
            'targetDate',
            'fromSection',
            'fromLabel',
            'metaTitle',
            'metaDescription'
        ));
    }
}

