<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Industry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class IndustryController extends Controller
{
    /**
     * Display a listing of industries.
     */
    public function index(): View
    {
        $industries = Industry::orderBy('sort_order', 'asc')->paginate(15);
        return view('admin.industries.index', compact('industries'));
    }

    /**
     * Show the form for creating a new industry.
     */
    public function create(): View
    {
        $industry = new Industry();
        return view('admin.industries.form', compact('industry'));
    }

    /**
     * Store a newly created industry in database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:industries,slug'],
            'badge_text' => ['nullable', 'string', 'max:50'],
            'image_url' => ['nullable', 'string', 'max:500'],
            'excerpt' => ['required', 'string', 'max:1000'],
            'description' => ['nullable', 'string'],
            'key_points' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $slug = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['name']);

        $keyPoints = !empty($validated['key_points'])
            ? array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/', $validated['key_points']))))
            : [];

        Industry::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'badge_text' => $validated['badge_text'] ?? null,
            'image_url' => $validated['image_url'] ?? null,
            'excerpt' => $validated['excerpt'],
            'description' => $validated['description'] ?? null,
            'key_points' => $keyPoints,
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_featured' => $request->boolean('is_featured', true),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.industries.index')->with('success', 'Industry vertical created successfully.');
    }

    /**
     * Show the form for editing the specified industry.
     */
    public function edit(Industry $industry): View
    {
        return view('admin.industries.form', compact('industry'));
    }

    /**
     * Update the specified industry in database.
     */
    public function update(Request $request, Industry $industry): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:industries,slug,' . $industry->id],
            'badge_text' => ['nullable', 'string', 'max:50'],
            'image_url' => ['nullable', 'string', 'max:500'],
            'excerpt' => ['required', 'string', 'max:1000'],
            'description' => ['nullable', 'string'],
            'key_points' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $slug = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['name']);

        $keyPoints = !empty($validated['key_points'])
            ? array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/', $validated['key_points']))))
            : [];

        $industry->update([
            'name' => $validated['name'],
            'slug' => $slug,
            'badge_text' => $validated['badge_text'] ?? null,
            'image_url' => $validated['image_url'] ?? null,
            'excerpt' => $validated['excerpt'],
            'description' => $validated['description'] ?? null,
            'key_points' => $keyPoints,
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.industries.index')->with('success', 'Industry vertical updated successfully.');
    }

    /**
     * Remove the specified industry.
     */
    public function destroy(Industry $industry): RedirectResponse
    {
        $industry->delete();
        return redirect()->route('admin.industries.index')->with('success', 'Industry vertical deleted successfully.');
    }
}

