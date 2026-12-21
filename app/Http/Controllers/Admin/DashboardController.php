<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\BlogPost;
use App\Models\Enquiry;
use App\Models\Industry;
use App\Models\Project;
use App\Models\Service;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the CMS administration dashboard.
     */
    public function index(): View
    {
        $currentUser = Auth::user();

        $stats = [
            'active_admins' => User::where('status', 'active')->count(),
            'system_status' => 'Healthy',
            'total_services' => Service::count(),
            'total_industries' => Industry::count(),
            'total_projects' => Project::count(),
            'total_posts' => BlogPost::count(),
            'total_enquiries' => Enquiry::count(),
            'new_enquiries' => Enquiry::where('status', 'new')->count(),
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
        ];

        $recentEnquiries = Enquiry::latest()->take(5)->get();

        $recentActivities = ActivityLog::with('user')
            ->latest('id')
            ->limit(5)
            ->get();

        return view('admin.dashboard.index', compact('currentUser', 'recentActivities', 'recentEnquiries', 'stats'));
    }
}
