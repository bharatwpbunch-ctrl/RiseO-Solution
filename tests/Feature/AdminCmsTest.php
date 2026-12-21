<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use App\Models\Industry;
use App\Models\Project;
use App\Models\Role;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\RiseOContentSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCmsTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);
        $this->seed(AdminUserSeeder::class);
        $this->seed(SettingSeeder::class);
        $this->seed(RiseOContentSeeder::class);

        $this->adminUser = User::where('email', 'admin@riseosolutions.com')->first();
    }

    /**
     * Unauthenticated visitors cannot access admin dashboard.
     */
    public function test_guest_is_redirected_to_admin_login(): void
    {
        $response = $this->get('/admin/dashboard');
        $response->assertRedirect('/admin/login');
    }

    /**
     * Admin login with valid credentials succeeds.
     */
    public function test_admin_can_login_successfully(): void
    {
        $response = $this->post('/admin/login', [
            'email' => 'admin@riseosolutions.com',
            'password' => 'RiseO#2026Secure!',
        ]);

        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($this->adminUser);
    }

    /**
     * Admin dashboard renders live metrics and counts.
     */
    public function test_admin_dashboard_renders_metrics(): void
    {
        $response = $this->actingAs($this->adminUser)->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Admin Dashboard');
        $response->assertSee('Services');
        $response->assertSee('Enquiries');
    }

    /**
     * Admin can view services list and create a new service.
     */
    public function test_admin_can_manage_services(): void
    {
        // View index
        $indexResponse = $this->actingAs($this->adminUser)->get('/admin/services');
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Services Management');

        // Store new service
        $storeResponse = $this->actingAs($this->adminUser)->post('/admin/services', [
            'title' => 'Cloud Architecture & DevOps',
            'slug' => 'cloud-architecture-devops',
            'badge_text' => 'Infrastructure',
            'excerpt' => 'High-availability server infrastructure tailored for scale.',
            'description' => 'Complete containerized and serverless architecture deployments.',
            'features' => "Docker\nKubernetes\nAWS\nCI/CD Pipelines",
            'is_active' => '1',
            'sort_order' => '10',
        ]);

        $storeResponse->assertRedirect('/admin/services');
        $this->assertDatabaseHas('services', [
            'slug' => 'cloud-architecture-devops',
            'title' => 'Cloud Architecture & DevOps',
        ]);
    }

    /**
     * Admin can create an industry.
     */
    public function test_admin_can_manage_industries(): void
    {
        $response = $this->actingAs($this->adminUser)->post('/admin/industries', [
            'name' => 'Textile & Apparel Machinery',
            'slug' => 'textile-apparel-machinery',
            'badge_text' => 'Textile',
            'excerpt' => 'Digital positioning for loom and textile component manufacturers.',
            'description' => 'Comprehensive marketing and SEO for high-speed industrial looms.',
            'key_points' => "Domestic procurement\nGlobal export contracts\nCatalog SEO",
            'is_active' => '1',
            'sort_order' => '15',
        ]);

        $response->assertRedirect('/admin/industries');
        $this->assertDatabaseHas('industries', [
            'slug' => 'textile-apparel-machinery',
        ]);
    }

    /**
     * Admin can create a project case study.
     */
    public function test_admin_can_manage_projects(): void
    {
        $response = $this->actingAs($this->adminUser)->post('/admin/projects', [
            'title' => 'Hydraulic Press Manufacturer Growth Program',
            'slug' => 'hydraulic-press-growth-program',
            'client_name' => 'Apex Hydraulics India',
            'industry_slug' => 'heavy-engineering',
            'summary' => 'Generated 300% growth in qualified press inquiries in 6 months.',
            'challenge' => 'Lack of search visibility for high-tonnage hydraulic presses.',
            'solution' => 'Structured product taxonomy and B2B technical SEO.',
            'results' => 'Ranked #1 for 18 primary procurement queries.',
            'metric_keys' => ['organic_traffic', 'lead_volume'],
            'metric_values' => ['+320%', '+215%'],
            'is_published' => '1',
        ]);

        $response->assertRedirect('/admin/projects');
        $this->assertDatabaseHas('projects', [
            'slug' => 'hydraulic-press-growth-program',
            'client_name' => 'Apex Hydraulics India',
        ]);
    }

    /**
     * Admin can manage enquiries and update status.
     */
    public function test_admin_can_manage_enquiries(): void
    {
        $enquiry = Enquiry::create([
            'name' => 'Suresh Kumar',
            'email' => 'suresh@kumar-forge.com',
            'phone' => '+91 98222 33444',
            'company' => 'Kumar Forgings Pvt Ltd',
            'service_requested' => 'seo',
            'message' => 'Looking for international B2B buyer inquiries.',
            'status' => 'new',
        ]);

        $showResponse = $this->actingAs($this->adminUser)->get("/admin/enquiries/{$enquiry->id}");
        $showResponse->assertStatus(200);
        $showResponse->assertSee('Kumar Forgings Pvt Ltd');

        $updateResponse = $this->actingAs($this->adminUser)->put("/admin/enquiries/{$enquiry->id}", [
            'status' => 'contacted',
            'admin_notes' => 'Called client on phone. Scheduled initial discovery meeting.',
        ]);

        $updateResponse->assertRedirect("/admin/enquiries/{$enquiry->id}");
        $this->assertDatabaseHas('enquiries', [
            'id' => $enquiry->id,
            'status' => 'contacted',
            'admin_notes' => 'Called client on phone. Scheduled initial discovery meeting.',
        ]);
    }

    /**
     * Admin can update site settings & SEO.
     */
    public function test_admin_can_update_site_settings(): void
    {
        $response = $this->actingAs($this->adminUser)->put('/admin/settings', [
            'site_launch_mode' => 'live',
            'site_name' => 'Rise O Solution Digital',
            'site_tagline' => 'Accelerate Your Industrial Enterprise',
            'site_core_message' => 'India Premier B2B Growth Agency',
            'contact_email' => 'corporate@riseosolutions.com',
            'contact_phone' => '+91 79 1234 5678',
            'contact_address' => 'S.G. Highway, Ahmedabad, Gujarat, India',
            'business_hours' => 'Mon-Sat 9 AM - 7 PM',
            'social_linkedin' => 'https://linkedin.com/company/riseosolutions',
            'social_facebook' => 'https://facebook.com/riseosolution',
            'social_twitter' => 'https://x.com/riseosolutions',
            'social_instagram' => 'https://instagram.com/riseosolutions',
            'meta_title_default' => 'Rise O Solution | Premier B2B Industrial Growth Agency',
            'meta_description_default' => 'Comprehensive branding, web engineering and SEO.',
            'site_robots' => 'noindex, nofollow',
            'footer_about' => 'Accelerating industrial enterprises across India.',
            'footer_copyright' => '© 2026 Rise O Solution. All rights reserved.',
        ]);

        $response->assertRedirect('/admin/settings');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('settings', [
            'key' => 'site_name',
            'value' => 'Rise O Solution Digital',
        ]);
        $this->assertDatabaseHas('settings', [
            'key' => 'contact_email',
            'value' => 'corporate@riseosolutions.com',
        ]);
    }

    /**
     * Admin can update profile credentials and author persona.
     */
    public function test_admin_can_update_profile(): void
    {
        $response = $this->actingAs($this->adminUser)->put('/admin/profile', [
            'name' => 'Alexander Vance',
            'email' => 'alexander@riseosolutions.com',
            'phone' => '+91 98989 12345',
            'avatar' => 'https://example.com/avatar.jpg',
        ]);

        $response->assertRedirect('/admin/profile');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id' => $this->adminUser->id,
            'name' => 'Alexander Vance',
            'email' => 'alexander@riseosolutions.com',
        ]);
    }

    /**
     * Admin can manage blog posts with custom author.
     */
    public function test_admin_can_manage_blog_posts_with_author(): void
    {
        $response = $this->actingAs($this->adminUser)->post('/admin/posts', [
            'title' => 'Industrial Lead Generation Best Practices',
            'slug' => 'industrial-lead-generation-best-practices',
            'excerpt' => 'How to generate leads in heavy industries.',
            'content' => '<p>Detailed article content on manufacturing marketing.</p>',
            'author_name' => 'Sarah Jenkins',
            'author_title' => 'VP of Digital Strategy',
            'is_published' => '1',
        ]);

        $response->assertRedirect('/admin/posts');
        $this->assertDatabaseHas('blog_posts', [
            'slug' => 'industrial-lead-generation-best-practices',
            'author_name' => 'Sarah Jenkins',
            'author_title' => 'VP of Digital Strategy',
        ]);
    }
}
