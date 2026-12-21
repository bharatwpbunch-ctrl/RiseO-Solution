<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProjectController extends Controller
{
    /**
     * Display a listing of projects/case studies.
     */
    public function index(): View
    {
        $projects = Project::orderBy('published_at', 'desc')->paginate(15);
        return view('admin.projects.index', compact('projects'));
    }

    /**
     * Show form for creating a new project.
     */
    public function create(): View
    {
        $project = new Project();
        return view('admin.projects.form', compact('project'));
    }

    /**
     * Store newly created project in database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:projects,slug'],
            'client_name' => ['required', 'string', 'max:255'],
            'industry_slug' => ['nullable', 'string', 'max:100'],
            'service_slug' => ['nullable', 'string', 'max:100'],
            'thumbnail_image' => ['nullable', 'string', 'max:500'],
            'summary' => ['required', 'string', 'max:1000'],
            'challenge' => ['nullable', 'string'],
            'solution' => ['nullable', 'string'],
            'results' => ['nullable', 'string'],
            'metric1_label' => ['nullable', 'string', 'max:50'],
            'metric1_value' => ['nullable', 'string', 'max:50'],
            'metric2_label' => ['nullable', 'string', 'max:50'],
            'metric2_value' => ['nullable', 'string', 'max:50'],
            'metric3_label' => ['nullable', 'string', 'max:50'],
            'metric3_value' => ['nullable', 'string', 'max:50'],
            'testimonial_quote' => ['nullable', 'string'],
            'testimonial_author' => ['nullable', 'string', 'max:255'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'is_featured' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $slug = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['title']);

        $metrics = [];
        if (!empty($validated['metric1_label']) && !empty($validated['metric1_value'])) {
            $metrics[] = ['label' => $validated['metric1_label'], 'value' => $validated['metric1_value']];
        }
        if (!empty($validated['metric2_label']) && !empty($validated['metric2_value'])) {
            $metrics[] = ['label' => $validated['metric2_label'], 'value' => $validated['metric2_value']];
        }
        if (!empty($validated['metric3_label']) && !empty($validated['metric3_value'])) {
            $metrics[] = ['label' => $validated['metric3_label'], 'value' => $validated['metric3_value']];
        }

        Project::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'client_name' => $validated['client_name'],
            'industry_slug' => $validated['industry_slug'] ?? null,
            'service_slug' => $validated['service_slug'] ?? null,
            'thumbnail_image' => $validated['thumbnail_image'] ?? null,
            'summary' => $validated['summary'],
            'challenge' => $validated['challenge'] ?? null,
            'solution' => $validated['solution'] ?? null,
            'results' => $validated['results'] ?? null,
            'metrics' => $metrics,
            'testimonial_quote' => $validated['testimonial_quote'] ?? null,
            'testimonial_author' => $validated['testimonial_author'] ?? null,
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'is_featured' => $request->boolean('is_featured', true),
            'is_published' => $request->boolean('is_published', true),
            'published_at' => now(),
        ]);

        return redirect()->route('admin.projects.index')->with('success', 'Case study created successfully.');
    }

    /**
     * Show form for editing project.
     */
    public function edit(Project $project): View
    {
        return view('admin.projects.form', compact('project'));
    }

    /**
     * Update specified project in database.
     */
    public function update(Request $request, Project $project): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:projects,slug,' . $project->id],
            'client_name' => ['required', 'string', 'max:255'],
            'industry_slug' => ['nullable', 'string', 'max:100'],
            'service_slug' => ['nullable', 'string', 'max:100'],
            'thumbnail_image' => ['nullable', 'string', 'max:500'],
            'summary' => ['required', 'string', 'max:1000'],
            'challenge' => ['nullable', 'string'],
            'solution' => ['nullable', 'string'],
            'results' => ['nullable', 'string'],
            'metric1_label' => ['nullable', 'string', 'max:50'],
            'metric1_value' => ['nullable', 'string', 'max:50'],
            'metric2_label' => ['nullable', 'string', 'max:50'],
            'metric2_value' => ['nullable', 'string', 'max:50'],
            'metric3_label' => ['nullable', 'string', 'max:50'],
            'metric3_value' => ['nullable', 'string', 'max:50'],
            'testimonial_quote' => ['nullable', 'string'],
            'testimonial_author' => ['nullable', 'string', 'max:255'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'is_featured' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $slug = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['title']);

        $metrics = [];
        if (!empty($validated['metric1_label']) && !empty($validated['metric1_value'])) {
            $metrics[] = ['label' => $validated['metric1_label'], 'value' => $validated['metric1_value']];
        }
        if (!empty($validated['metric2_label']) && !empty($validated['metric2_value'])) {
            $metrics[] = ['label' => $validated['metric2_label'], 'value' => $validated['metric2_value']];
        }
        if (!empty($validated['metric3_label']) && !empty($validated['metric3_value'])) {
            $metrics[] = ['label' => $validated['metric3_label'], 'value' => $validated['metric3_value']];
        }

        $project->update([
            'title' => $validated['title'],
            'slug' => $slug,
            'client_name' => $validated['client_name'],
            'industry_slug' => $validated['industry_slug'] ?? null,
            'service_slug' => $validated['service_slug'] ?? null,
            'thumbnail_image' => $validated['thumbnail_image'] ?? null,
            'summary' => $validated['summary'],
            'challenge' => $validated['challenge'] ?? null,
            'solution' => $validated['solution'] ?? null,
            'results' => $validated['results'] ?? null,
            'metrics' => $metrics,
            'testimonial_quote' => $validated['testimonial_quote'] ?? null,
            'testimonial_author' => $validated['testimonial_author'] ?? null,
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()->route('admin.projects.index')->with('success', 'Case study updated successfully.');
    }

    /**
     * Remove specified project.
     */
    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();
        return redirect()->route('admin.projects.index')->with('success', 'Case study deleted successfully.');
    }
}

