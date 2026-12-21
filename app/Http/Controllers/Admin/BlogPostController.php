<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BlogPostController extends Controller
{
    /**
     * Display a listing of blog articles.
     */
    public function index(): View
    {
        $posts = BlogPost::with(['category', 'author'])->orderBy('published_at', 'desc')->paginate(15);
        return view('admin.posts.index', compact('posts'));
    }

    /**
     * Show form for creating a new post.
     */
    public function create(): View
    {
        $post = new BlogPost();
        $categories = BlogCategory::orderBy('name')->get();
        $authors = User::orderBy('name')->get();
        return view('admin.posts.form', compact('post', 'categories', 'authors'));
    }

    /**
     * Store a newly created post in database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:blog_posts,slug'],
            'category_id' => ['nullable', 'exists:blog_categories,id'],
            'author_id' => ['nullable', 'exists:users,id'],
            'author_name' => ['nullable', 'string', 'max:255'],
            'author_title' => ['nullable', 'string', 'max:255'],
            'author_avatar' => ['nullable', 'string', 'max:500'],
            'excerpt' => ['required', 'string', 'max:1000'],
            'content' => ['required', 'string'],
            'featured_image' => ['nullable', 'string', 'max:500'],
            'reading_time' => ['nullable', 'integer', 'min:1'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'is_featured' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $slug = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['title']);

        BlogPost::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'category_id' => $validated['category_id'] ?? null,
            'author_id' => $validated['author_id'] ?? Auth::id(),
            'author_name' => $validated['author_name'] ?? null,
            'author_title' => $validated['author_title'] ?? null,
            'author_avatar' => $validated['author_avatar'] ?? null,
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
            'featured_image' => $validated['featured_image'] ?? null,
            'reading_time' => $validated['reading_time'] ?? 5,
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
            'is_published' => $request->boolean('is_published', true),
            'published_at' => now(),
        ]);

        return redirect()->route('admin.posts.index')->with('success', 'Blog article published successfully.');
    }

    /**
     * Show form for editing post.
     */
    public function edit(BlogPost $post): View
    {
        $categories = BlogCategory::orderBy('name')->get();
        $authors = User::orderBy('name')->get();
        return view('admin.posts.form', compact('post', 'categories', 'authors'));
    }

    /**
     * Update specified post in database.
     */
    public function update(Request $request, BlogPost $post): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:blog_posts,slug,' . $post->id],
            'category_id' => ['nullable', 'exists:blog_categories,id'],
            'author_id' => ['nullable', 'exists:users,id'],
            'author_name' => ['nullable', 'string', 'max:255'],
            'author_title' => ['nullable', 'string', 'max:255'],
            'author_avatar' => ['nullable', 'string', 'max:500'],
            'excerpt' => ['required', 'string', 'max:1000'],
            'content' => ['required', 'string'],
            'featured_image' => ['nullable', 'string', 'max:500'],
            'reading_time' => ['nullable', 'integer', 'min:1'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'is_featured' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $slug = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['title']);

        $post->update([
            'title' => $validated['title'],
            'slug' => $slug,
            'category_id' => $validated['category_id'] ?? null,
            'author_id' => $validated['author_id'] ?? $post->author_id,
            'author_name' => $validated['author_name'] ?? null,
            'author_title' => $validated['author_title'] ?? null,
            'author_avatar' => $validated['author_avatar'] ?? null,
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
            'featured_image' => $validated['featured_image'] ?? null,
            'reading_time' => $validated['reading_time'] ?? 5,
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()->route('admin.posts.index')->with('success', 'Blog article updated successfully.');
    }

    /**
     * Remove specified post.
     */
    public function destroy(BlogPost $post): RedirectResponse
    {
        $post->delete();
        return redirect()->route('admin.posts.index')->with('success', 'Blog article deleted successfully.');
    }
}

