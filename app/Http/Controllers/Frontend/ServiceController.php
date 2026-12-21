<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Industry;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ServiceController extends Controller
{
    /**
     * Display services overview (Style 1 - Classic).
     */
    public function index(): View
    {
        return view('frontend.services.index', [
            'metaTitle' => 'B2B SEO & Digital Growth Services | Rise O Solution',
            'metaDescription' => 'Explore Rise O Solution services: Technical B2B SEO, Corporate Website Engineering, Brand Strategy, Performance Marketing, and Custom CMS Solutions.',
            'services' => Service::active()->get(),
            'industries' => Industry::active()->get(),
            'projects' => Project::published()->take(3)->get(),
        ]);
    }

    /**
     * Display alternative regional/location-targeted services page layout (Style 2).
     */
    public function location(Request $request, ?string $location = null): View
    {
        $rawLocation = $location ?: $request->query('location', 'vadodara');
        $locationSlug = Str::slug($rawLocation) ?: 'vadodara';

        $locationName = collect(explode('-', $locationSlug))
            ->map(function (string $part) {
                $upper = strtoupper($part);
                return in_array($upper, ['NCR', 'UAE', 'UK', 'USA', 'SEZ'], true) ? $upper : Str::ucfirst($part);
            })
            ->implode(' ');

        $presetLocations = [
            'vadodara' => 'Vadodara',
            'ahmedabad' => 'Ahmedabad',
            'surat' => 'Surat',
            'pune' => 'Pune',
            'mumbai' => 'Mumbai',
            'delhi-ncr' => 'Delhi NCR',
        ];

        return view('frontend.services.location', [
            'metaTitle' => "B2B SEO & Digital Growth Services in {$locationName} | Rise O Solution",
            'metaDescription' => "Dedicated technical B2B SEO, web engineering, brand positioning, and industrial lead generation services for enterprises in {$locationName}.",
            'locationSlug' => $locationSlug,
            'locationName' => $locationName,
            'presetLocations' => $presetLocations,
            'services' => Service::active()->get(),
            'industries' => Industry::active()->get(),
            'projects' => Project::published()->take(3)->get(),
        ]);
    }

    /**
     * Display single service detail.
     */
    public function show(string $slug): View
    {
        $service = Service::where('slug', $slug)->first();

        return view('frontend.services.show', [
            'slug' => $slug,
            'service' => $service,
            'metaTitle' => $service?->meta_title ?? (ucwords(str_replace('-', ' ', $slug)) . ' | Rise O Solution'),
            'metaDescription' => $service?->meta_description ?? ('Comprehensive ' . str_replace('-', ' ', $slug) . ' solutions engineered for manufacturing and B2B growth.'),
            'allServices' => Service::active()->where('slug', '!=', $slug)->take(3)->get(),
        ]);
    }
}
