<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Industry;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * Generate dynamic XML sitemap for search crawlers.
     */
    public function index(): Response
    {
        $services = Service::active()->select(['slug', 'updated_at'])->get();
        $industries = Industry::active()->select(['slug', 'updated_at'])->get();
        $projects = Project::published()->select(['slug', 'updated_at'])->get();
        $posts = BlogPost::published()->select(['slug', 'updated_at', 'published_at'])->get();
        $categories = BlogCategory::select(['slug', 'updated_at'])->get();

        $content = view('frontend.sitemap', compact(
            'services',
            'industries',
            'projects',
            'posts',
            'categories'
        ))->render();

        return response($content, 200, [
            'Content-Type' => 'application/xml',
            'X-Robots-Tag' => 'noindex',
        ]);
    }

    /**
     * Generate dynamic robots.txt file.
     */
    public function robots(): Response
    {
        $sitemapUrl = route('sitemap');
        $robotsContent = "User-agent: *\n"
            . "Allow: /\n"
            . "Disallow: /admin\n"
            . "Disallow: /admin/\n\n"
            . "Sitemap: {$sitemapUrl}\n";

        return response($robotsContent, 200, [
            'Content-Type' => 'text/plain',
        ]);
    }
}

