<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Industry;
use Illuminate\View\View;

class IndustryController extends Controller
{
    /**
     * Display industries overview.
     */
    public function index(): View
    {
        return view('frontend.industries.index', [
            'metaTitle' => 'Industries We Serve | Rise O Solution',
            'metaDescription' => 'Digital solutions tailored for manufacturing, industrial engineering, heavy machinery, chemical, and B2B enterprises.',
            'industries' => Industry::active()->get(),
        ]);
    }

    /**
     * Display industry detail.
     */
    public function show(string $slug): View
    {
        $industry = Industry::where('slug', $slug)->first();

        return view('frontend.industries.show', [
            'slug' => $slug,
            'industry' => $industry,
            'metaTitle' => $industry?->meta_title ?? (ucwords(str_replace('-', ' ', $slug)) . ' Digital Solutions | Rise O Solution'),
            'metaDescription' => $industry?->meta_description ?? ('Specialized branding, website development, and SEO for ' . str_replace('-', ' ', $slug) . '.'),
            'allIndustries' => Industry::active()->where('slug', '!=', $slug)->take(3)->get(),
        ]);
    }
}
