<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use Illuminate\View\View;

class BlogController extends Controller
{
    /**
     * Display blog listing.
     */
    public function index(): View
    {
        return view('frontend.blog.index', [
            'metaTitle' => 'Insights & Growth Articles | Rise O Solution Blog',
            'metaDescription' => 'Actionable insights on B2B digital marketing, technical SEO, corporate web development, and brand strategy for industrial leaders.',
            'posts' => BlogPost::published()->with(['category', 'author'])->paginate(9),
            'categories' => BlogCategory::all(),
            'featuredPosts' => BlogPost::featured()->take(3)->get(),
        ]);
    }

    /**
     * Display articles filtered by category.
     */
    public function category(string $slug): View
    {
        $category = BlogCategory::where('slug', $slug)->first();

        $posts = $category
            ? BlogPost::published()->where('category_id', $category->id)->with(['category', 'author'])->paginate(9)
            : BlogPost::published()->with(['category', 'author'])->paginate(9);

        return view('frontend.blog.index', [
            'categorySlug' => $slug,
            'category' => $category,
            'metaTitle' => ($category ? $category->name : ucwords(str_replace('-', ' ', $slug))) . ' Articles | Rise O Solution',
            'metaDescription' => 'Articles and actionable guides on ' . str_replace('-', ' ', $slug) . '.',
            'posts' => $posts,
            'categories' => BlogCategory::all(),
            'featuredPosts' => BlogPost::featured()->take(3)->get(),
        ]);
    }

    /**
     * Display single blog article.
     */
    public function show(string $slug): View
    {
        $post = BlogPost::with(['category', 'author'])->where('slug', $slug)->first();

        if ($post) {
            $post->increment('views_count');
        }

        return view('frontend.blog.show', [
            'slug' => $slug,
            'post' => $post,
            'metaTitle' => $post?->meta_title ?? (ucwords(str_replace('-', ' ', $slug)) . ' | Rise O Solution'),
            'metaDescription' => $post?->meta_description ?? 'Read this comprehensive B2B growth guide by Rise O Solution experts.',
            'relatedPosts' => BlogPost::published()->where('slug', '!=', $slug)->with(['category', 'author'])->take(3)->get(),
        ]);
    }
}
