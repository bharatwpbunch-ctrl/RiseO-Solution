<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Industry;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Testimonial;
use Illuminate\View\View;

class AboutController extends Controller
{
    /**
     * Display the About RiseO page with dynamic CMS data.
     */
    public function index(): View
    {
        return view('frontend.pages.about', [
            'metaTitle' => 'About Us | Rise O Solution — B2B Branding & Digital Growth Agency',
            'metaDescription' => 'Learn how Rise O Solution empowers manufacturing, engineering, and B2B enterprises across India to scale through custom web engineering and high-intent SEO.',
            'contactEmail' => Setting::get('contact_email', 'riseosolution@gmail.com'),
            'contactPhone' => Setting::get('contact_phone', '+91-97731 24586'),
            'industries' => Industry::active()->take(5)->get(),
            'testimonials' => Testimonial::active()->take(3)->get(),
            'projectsCount' => Project::count(),
            'servicesCount' => Service::count(),
        ]);
    }
}
