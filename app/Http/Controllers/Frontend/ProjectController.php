<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\View\View;

class ProjectController extends Controller
{
    /**
     * Display portfolio overview.
     */
    public function index(): View
    {
        return view('frontend.projects.index', [
            'metaTitle' => 'Case Studies & B2B Growth Portfolio | Rise O Solution',
            'metaDescription' => 'Explore measurable results achieved by Rise O Solution for manufacturing, engineering, and B2B enterprises across India.',
            'projects' => Project::published()->get(),
        ]);
    }

    /**
     * Display single project case study.
     */
    public function show(string $slug): View
    {
        $project = Project::where('slug', $slug)->first();

        return view('frontend.projects.show', [
            'slug' => $slug,
            'project' => $project,
            'metaTitle' => $project?->meta_title ?? (ucwords(str_replace('-', ' ', $slug)) . ' Case Study | Rise O Solution'),
            'metaDescription' => $project?->meta_description ?? ('Read how Rise O Solution helped ' . str_replace('-', ' ', $slug) . ' accelerate digital growth.'),
            'relatedProjects' => Project::published()->where('slug', '!=', $slug)->take(2)->get(),
        ]);
    }
}
