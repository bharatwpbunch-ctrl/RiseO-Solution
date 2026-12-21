<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Industry;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Testimonial;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the Rise O Solution homepage with dynamic CMS data.
     */
    public function index(): View
    {
        $homeSections = [
            'hero' => Setting::get('home_section_hero_enabled', true),
            'about' => Setting::get('home_section_about_enabled', true),
            'services' => Setting::get('home_section_services_enabled', true),
            'industries' => Setting::get('home_section_industries_enabled', true),
            'process' => Setting::get('home_section_process_enabled', true),
            'proof' => Setting::get('home_section_proof_enabled', true),
            'testimonials' => Setting::get('home_section_testimonials_enabled', true),
            'blog' => Setting::get('home_section_blog_enabled', true),
            'cta' => Setting::get('home_section_cta_enabled', true),
        ];

        $isLandingOnly = Setting::get('site_launch_mode', 'live') === 'landing_only' && !auth()->check();

        return view('frontend.pages.home', [
            'metaTitle' => Setting::get('meta_title_default', 'Rise O Solution | Branding, Digital Marketing, SEO & Web Development'),
            'metaDescription' => Setting::get('meta_description_default', 'Modern branding, digital marketing, technical SEO, and website development for manufacturing, engineering, and B2B growth.'),
            'services' => Service::active()->get(),
            'industries' => Industry::active()->get(),
            'projects' => Project::featured()->take(3)->get(),
            'testimonials' => Testimonial::active()->take(3)->get(),
            'posts' => BlogPost::published()->with(['category', 'author'])->latest('published_at')->take(3)->get(),
            'homeSections' => $homeSections,
            'isLandingOnly' => $isLandingOnly,
        ]);
    }
}
