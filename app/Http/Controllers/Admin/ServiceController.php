<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ServiceController extends Controller
{
    /**
     * Display a listing of services.
     */
    public function index(): View
    {
        $services = Service::orderBy('sort_order', 'asc')->paginate(15);
        return view('admin.services.index', compact('services'));
    }

    /**
     * Show the form for creating a new service.
     */
    public function create(): View
    {
        $service = new Service();
        return view('admin.services.form', compact('service'));
    }

    /**
     * Store a newly created service in database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:services,slug'],
            'badge_text' => ['nullable', 'string', 'max:50'],
            'icon_svg' => ['nullable', 'string'],
            'excerpt' => ['required', 'string', 'max:1000'],
            'description' => ['nullable', 'string'],
            'features' => ['nullable', 'string'], // Comma/newline separated
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $slug = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['title']);

        $features = !empty($validated['features'])
            ? array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/', $validated['features']))))
            : [];

        Service::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'badge_text' => $validated['badge_text'] ?? null,
            'icon_svg' => $validated['icon_svg'] ?? null,
            'excerpt' => $validated['excerpt'],
            'description' => $validated['description'] ?? null,
            'features' => $features,
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_featured' => $request->boolean('is_featured', true),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.services.index')->with('success', 'Service created successfully.');
    }

    /**
     * Show the form for editing the specified service.
     */
    public function edit(Service $service): View
    {
        return view('admin.services.form', compact('service'));
    }

    /**
     * Update the specified service in database.
     */
    public function update(Request $request, Service $service): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:services,slug,' . $service->id],
            'badge_text' => ['nullable', 'string', 'max:50'],
            'icon_svg' => ['nullable', 'string'],
            'excerpt' => ['required', 'string', 'max:1000'],
            'description' => ['nullable', 'string'],
            'features' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $slug = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['title']);

        $features = !empty($validated['features'])
            ? array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/', $validated['features']))))
            : [];

        $service->update([
            'title' => $validated['title'],
            'slug' => $slug,
            'badge_text' => $validated['badge_text'] ?? null,
            'icon_svg' => $validated['icon_svg'] ?? null,
            'excerpt' => $validated['excerpt'],
            'description' => $validated['description'] ?? null,
            'features' => $features,
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.services.index')->with('success', 'Service updated successfully.');
    }

    /**
     * Remove the specified service.
     */
    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();
        return redirect()->route('admin.services.index')->with('success', 'Service deleted successfully.');
    }
}

