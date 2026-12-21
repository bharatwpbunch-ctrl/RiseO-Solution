<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class CheckSiteLaunchMode
{
    /**
     * Handle an incoming request based on the configured site launch mode.
     *
     * Modes:
     * - 'live': All public pages are accessible.
     * - 'landing_only': Only the Home landing page is accessible publicly; inner pages redirect to Coming Soon.
     *                   Logged-in admins can view and work on ALL inner pages normally.
     * - 'coming_soon': Entire public site redirects to Coming Soon (except /admin).
     */
    public function handle(Request $request, Closure $next): Response
    {
        $mode = Setting::get('site_launch_mode', 'live');

        // If site is in live mode, pass through
        if ($mode === 'live') {
            return $next($request);
        }

        // Always allow admin routes
        if ($request->is('admin') || $request->is('admin/*')) {
            return $next($request);
        }

        // Always allow coming-soon route, healthchecks, and assets
        if ($request->is('coming-soon') || $request->is('up') || $request->is('sitemap.xml') || $request->is('robots.txt')) {
            return $next($request);
        }

        // Always allow contact submission POST requests
        if ($request->isMethod('POST') && $request->is('contact')) {
            return $next($request);
        }

        // If authenticated as admin, allow access to all pages for background development and preview
        if (auth()->check()) {
            View::share('isAdminLaunchPreview', true);
            View::share('currentLaunchMode', $mode);
            return $next($request);
        }

        // Mode: Full Coming Soon
        if ($mode === 'coming_soon') {
            return redirect()->route('coming-soon');
        }

        // Mode: Landing Page Only (Soft Launch)
        if ($mode === 'landing_only') {
            // Bulletproof homepage allowance: matches by route name, empty path, root '/', 'home', or legal routes
            if (
                $request->routeIs('home') ||
                $request->path() === '/' ||
                $request->path() === '' ||
                $request->path() === 'home' ||
                $request->is('/') ||
                $request->is('privacy-policy') ||
                $request->is('terms-and-conditions')
            ) {
                return $next($request);
            }

            // For all inner pages, redirect to Coming Soon with section indicator
            $segment = $request->segment(1) ?: 'inner';
            return redirect()->route('coming-soon', ['from' => $segment]);
        }

        return $next($request);
    }
}

