<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            // Dashboard
            ['name' => 'View Dashboard', 'slug' => 'view-dashboard', 'module' => 'dashboard', 'description' => 'Access the admin dashboard metrics'],

            // Website Pages
            ['name' => 'View Pages', 'slug' => 'view-pages', 'module' => 'pages', 'description' => 'View website pages list'],
            ['name' => 'Edit Pages', 'slug' => 'edit-pages', 'module' => 'pages', 'description' => 'Edit page content and sections'],

            // Services
            ['name' => 'View Services', 'slug' => 'view-services', 'module' => 'services', 'description' => 'View services list'],
            ['name' => 'Manage Services', 'slug' => 'manage-services', 'module' => 'services', 'description' => 'Create, edit and delete services'],

            // Industries
            ['name' => 'View Industries', 'slug' => 'view-industries', 'module' => 'industries', 'description' => 'View industries list'],
            ['name' => 'Manage Industries', 'slug' => 'manage-industries', 'module' => 'industries', 'description' => 'Create, edit and delete industries'],

            // Blog
            ['name' => 'View Blog', 'slug' => 'view-blog', 'module' => 'blog', 'description' => 'View blog posts, categories and tags'],
            ['name' => 'Manage Blog', 'slug' => 'manage-blog', 'module' => 'blog', 'description' => 'Create and edit blog posts'],
            ['name' => 'Publish Blog', 'slug' => 'publish-blog', 'module' => 'blog', 'description' => 'Publish or unpublish blog articles'],

            // Portfolio
            ['name' => 'View Portfolio', 'slug' => 'view-portfolio', 'module' => 'portfolio', 'description' => 'View case studies'],
            ['name' => 'Manage Portfolio', 'slug' => 'manage-portfolio', 'module' => 'portfolio', 'description' => 'Create, edit and delete case studies'],

            // Media
            ['name' => 'View Media', 'slug' => 'view-media', 'module' => 'media', 'description' => 'Browse media library'],
            ['name' => 'Upload Media', 'slug' => 'upload-media', 'module' => 'media', 'description' => 'Upload files to media library'],
            ['name' => 'Delete Media', 'slug' => 'delete-media', 'module' => 'media', 'description' => 'Delete files from media library'],

            // Enquiries
            ['name' => 'View Enquiries', 'slug' => 'view-enquiries', 'module' => 'enquiries', 'description' => 'View received enquiries and leads'],
            ['name' => 'Manage Enquiries', 'slug' => 'manage-enquiries', 'module' => 'enquiries', 'description' => 'Update status, add notes, and export'],

            // Settings & Users
            ['name' => 'Manage Settings', 'slug' => 'manage-settings', 'module' => 'settings', 'description' => 'Update site-wide settings and SEO'],
            ['name' => 'Manage Users', 'slug' => 'manage-users', 'module' => 'users', 'description' => 'Manage administrator accounts'],
            ['name' => 'View Activity Logs', 'slug' => 'view-activity-logs', 'module' => 'logs', 'description' => 'View security audit logs'],
        ];

        foreach ($permissions as $item) {
            Permission::firstOrCreate(['slug' => $item['slug']], $item);
        }

        // Assign standard permissions to Administrator role
        $adminRole = Role::where('slug', 'admin')->first();
        if ($adminRole) {
            $adminPermissions = Permission::whereNotIn('slug', ['manage-users', 'view-activity-logs'])->get();
            $adminRole->permissions()->sync($adminPermissions->pluck('id'));
        }

        // Assign content permissions to Editor role
        $editorRole = Role::where('slug', 'editor')->first();
        if ($editorRole) {
            $editorPermissions = Permission::whereIn('slug', [
                'view-dashboard',
                'view-pages',
                'view-services',
                'view-industries',
                'view-blog',
                'manage-blog',
                'view-portfolio',
                'view-media',
                'upload-media',
            ])->get();
            $editorRole->permissions()->sync($editorPermissions->pluck('id'));
        }
    }
}

