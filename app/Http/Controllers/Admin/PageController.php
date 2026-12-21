<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    /**
     * List all core pages and overview of their status.
     */
    public function index(): View
    {
        $homeSections = $this->getHomeSections();
        $activeHomeSectionsCount = count(array_filter($homeSections, fn ($s) => $s['enabled']));

        $pages = [
            [
                'title' => 'Home Page (Main Landing Page)',
                'slug' => 'home',
                'url' => route('home'),
                'description' => 'The primary digital gateway with ' . count($homeSections) . ' customizable modular sections.',
                'sections_count' => count($homeSections),
                'active_sections' => $activeHomeSectionsCount,
                'status' => 'Live',
                'editable' => true,
                'edit_route' => route('admin.pages.home.edit'),
            ],
            [
                'title' => 'About Us',
                'slug' => 'about',
                'url' => route('about'),
                'description' => 'Agency genesis, engineering standards, and leadership framework.',
                'sections_count' => 6,
                'active_sections' => 6,
                'status' => Setting::get('site_launch_mode', 'live') === 'landing_only' ? 'Hidden (Landing Only Mode)' : 'Live',
                'editable' => false,
                'edit_route' => null,
            ],
            [
                'title' => 'Specialized Services',
                'slug' => 'services',
                'url' => route('services.index'),
                'description' => '5 specialized B2B offerings with search and brand frameworks (Style 1 - Classic).',
                'sections_count' => 11,
                'active_sections' => 11,
                'status' => Setting::get('site_launch_mode', 'live') === 'landing_only' ? 'Hidden (Landing Only Mode)' : 'Live',
                'editable' => false,
                'edit_route' => route('admin.services.index'),
            ],
            [
                'title' => 'Services (Location Targeting Variant)',
                'slug' => 'services/location',
                'url' => route('services.location'),
                'description' => 'Alternative split-executive layout engineered for city/region targeting (e.g. /services/location/ahmedabad).',
                'sections_count' => 11,
                'active_sections' => 11,
                'status' => Setting::get('site_launch_mode', 'live') === 'landing_only' ? 'Hidden (Landing Only Mode)' : 'Live',
                'editable' => false,
                'edit_route' => route('admin.services.index'),
            ],
            [
                'title' => 'Core Industries',
                'slug' => 'industries',
                'url' => route('industries.index'),
                'description' => 'Sector-specific landing pages for machinery, metals, and manufacturing.',
                'sections_count' => 6,
                'active_sections' => 6,
                'status' => Setting::get('site_launch_mode', 'live') === 'landing_only' ? 'Hidden (Landing Only Mode)' : 'Live',
                'editable' => false,
                'edit_route' => route('admin.industries.index'),
            ],
            [
                'title' => 'Portfolio & Case Studies',
                'slug' => 'portfolio',
                'url' => route('portfolio.index'),
                'description' => 'Client impact metrics, verified RFQ results, and deliverables.',
                'sections_count' => 4,
                'active_sections' => 4,
                'status' => Setting::get('site_launch_mode', 'live') === 'landing_only' ? 'Hidden (Landing Only Mode)' : 'Live',
                'editable' => false,
                'edit_route' => route('admin.projects.index'),
            ],
            [
                'title' => 'Blog & Technical Insights',
                'slug' => 'blog',
                'url' => route('blog.index'),
                'description' => 'Articles and guides on B2B marketing, DIN schemas, and SEO.',
                'sections_count' => 4,
                'active_sections' => 4,
                'status' => Setting::get('site_launch_mode', 'live') === 'landing_only' ? 'Hidden (Landing Only Mode)' : 'Live',
                'editable' => false,
                'edit_route' => route('admin.posts.index'),
            ],
        ];

        return view('admin.pages.index', compact('pages', 'homeSections', 'activeHomeSectionsCount'));
    }

    /**
     * Edit Home Page modular sections and toggle visibility.
     */
    public function editHome(): View
    {
        $sections = $this->getHomeSections();
        $launchMode = Setting::get('site_launch_mode', 'live');

        return view('admin.pages.edit-home', compact('sections', 'launchMode'));
    }

    /**
     * Update Home Page modular sections visibility.
     */
    public function updateHome(Request $request): RedirectResponse
    {
        $keys = [
            'hero',
            'about',
            'services',
            'industries',
            'process',
            'proof',
            'testimonials',
            'blog',
            'cta',
        ];

        foreach ($keys as $key) {
            $isEnabled = $request->boolean('section_' . $key);
            Setting::set('home_section_' . $key . '_enabled', $isEnabled, 'boolean', 'home_sections', true);
        }

        return redirect()->route('admin.pages.home.edit')
            ->with('success', 'Home page section visibility updated successfully. Disabled sections are now hidden on the public landing page.');
    }

    /**
     * Helper to retrieve all defined home page sections and their enabled status.
     */
    protected function getHomeSections(): array
    {
        return [
            'hero' => [
                'name' => 'Section 01: Hero & Strategic Positioning',
                'description' => 'Top headline, conversion buttons (Get Free Audit), client rating badges, and partner credibility strip.',
                'anchor' => '#hero',
                'enabled' => Setting::get('home_section_hero_enabled', true),
                'removable' => false,
            ],
            'about' => [
                'name' => 'Section 02: About Rise O Solution / Agency Positioning',
                'description' => '"Most agencies start with a channel..." B2B growth narrative with bullet points and growth mockup graphic.',
                'anchor' => '#about',
                'enabled' => Setting::get('home_section_about_enabled', true),
                'removable' => true,
            ],
            'services' => [
                'name' => 'Section 03: Core Services Bento & Interactive Tabs',
                'description' => 'Interactive service cards for Branding, SEO, Digital Marketing, Web Development, and Custom CMS.',
                'anchor' => '#services',
                'enabled' => Setting::get('home_section_services_enabled', true),
                'removable' => true,
            ],
            'industries' => [
                'name' => 'Section 04: Industries We Empower',
                'description' => 'Luminous bento grid showcasing 6 industrial sectors (Heavy Machinery, Precision CNC, Steel/Metal, Automotive, etc.).',
                'anchor' => '#industries',
                'enabled' => Setting::get('home_section_industries_enabled', true),
                'removable' => true,
            ],
            'process' => [
                'name' => 'Section 05: Why Choose Rise O Solution',
                'description' => '"More than Marketing: A Strategic Partner in Your Growth" 6 pillars with transparent partnership & sustainable growth.',
                'anchor' => '#why-choose',
                'enabled' => Setting::get('home_section_process_enabled', true),
                'removable' => true,
            ],
            'proof' => [
                'name' => 'Section 06: Impact Metrics & Proof',
                'description' => 'Data cards highlighting average RFQ surge, organic traffic multipliers, and pipeline attribution.',
                'anchor' => null,
                'enabled' => Setting::get('home_section_proof_enabled', true),
                'removable' => true,
            ],
            'testimonials' => [
                'name' => 'Section 07: Client Testimonials',
                'description' => 'Industrial client reviews, quotes, and verified ratings.',
                'anchor' => '#testimonials',
                'enabled' => Setting::get('home_section_testimonials_enabled', true),
                'removable' => true,
            ],
            'blog' => [
                'name' => 'Section 08: Latest Insights & Blog',
                'description' => 'Featured 3 latest articles grid. Disable this if blog content is not ready for the initial launch.',
                'anchor' => '#blog',
                'enabled' => Setting::get('home_section_blog_enabled', true),
                'removable' => true,
            ],
            'cta' => [
                'name' => 'Section 09: Final Call to Action & Audit Form',
                'description' => 'Bottom conversion section with inquiry/audit submission form and direct contact links.',
                'anchor' => '#contact',
                'enabled' => Setting::get('home_section_cta_enabled', true),
                'removable' => false,
            ],
        ];
    }
}

