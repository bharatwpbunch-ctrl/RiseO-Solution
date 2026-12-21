<?php

namespace Tests\Feature;

use Database\Seeders\RiseOContentSeeder;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FrontendRoutesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SettingSeeder::class);
        $this->seed(RiseOContentSeeder::class);
    }

    /**
     * Test all public frontend routes return 200 OK.
     */
    public function test_all_public_frontend_routes_are_accessible(): void
    {
        \App\Models\Setting::set('site_launch_mode', 'live');

        $routes = [
            '/',
            '/about',
            '/services',
            '/services/location',
            '/services/location/ahmedabad',
            '/services/website-design-dev',
            '/industries',
            '/industries/manufacturing-industrial',
            '/portfolio',
            '/portfolio/machinery-oem-transformation',
            '/blog',
            '/blog/how-to-improve-manufacturing-business-visibility',
            '/contact',
            '/privacy-policy',
            '/terms-and-conditions',
        ];

        foreach ($routes as $route) {
            $response = $this->get($route);
            $response->assertStatus(200);
            $response->assertSee('Rise O Solution');
        }
    }

    /**
     * Test dynamic XML sitemap outputs valid XML with active services and posts.
     */
    public function test_sitemap_xml_returns_valid_xml(): void
    {
        $response = $this->get('/sitemap.xml');
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/xml');
        $response->assertSee('<urlset', false);
        $response->assertSee('/services/website-design-dev', false);
        $response->assertSee('/industries/manufacturing-industrial', false);
        $response->assertSee('/blog/how-to-improve-manufacturing-business-visibility', false);
    }

    /**
     * Test dynamic robots.txt outputs valid directives and sitemap reference.
     */
    public function test_robots_txt_returns_valid_directives(): void
    {
        $response = $this->get('/robots.txt');
        $response->assertStatus(200);
        $response->assertSee('User-agent: *');
        $response->assertSee('Disallow: /admin');
        $response->assertSee('Sitemap:');
    }

    /**
     * Test approved homepage design renders all sections and interactive elements.
     */
    public function test_approved_homepage_design_renders_all_sections(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        // Hero and Key messaging
        $response->assertSee('Drive Smart Revenue');
        $response->assertSee('Growth for Your Business');
        $response->assertSee('Rise O Solution');
        $response->assertSee('Your Growth Partner');
        $response->assertSee('Digital Excellence');
        $response->assertSee('Marketing Expert');
        $response->assertSee('360° Digital Growth');
        $response->assertSee('Get A Free Growth Consultation');

        // Bento cards & capabilities strip
        $response->assertSee('Digital Marketing');
        $response->assertSee('Strategy & Execution');
        $response->assertSee('Your Business. Our Digital Strategy.');
        $response->assertSee('Brand Development');
        $response->assertSee('Performance Marketing');
        $response->assertSee('Search & Display Advertising');
        $response->assertSee('Audience & Search Growth');

        // Trust indicators & About
        $response->assertSee('Helping Businesses Rise');
        $response->assertSee('in the Digital World');
        $response->assertSee('Most agencies start with a channel');

        // Services & Industries
        $response->assertSee('Everything Your Business Needs');
        $response->assertSee('Digital Growth for the');
        $response->assertSee('Industries That Build India');

        // Why Choose Rise O Solution & Case Studies
        $response->assertSee('Why Choose Rise O Solution?');
        $response->assertSee('More than Marketing');
        $response->assertSee('A Strategic Partner in Your Growth');
        $response->assertSee('Results That Speak');

        // Testimonials, Insights, Final CTA
        $response->assertSee('Trusted by Industry Leaders');
        $response->assertSee('Insights to Help Your Business Stay Ahead');
        $response->assertSee('Ready to Take Your Business to the Next Level?');
    }

    /**
     * Test contact form submission handles validation, database save, and redirect.
     */
    public function test_contact_form_submission(): void
    {
        $response = $this->post('/contact', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '+91 99999 88888',
            'company' => 'Acme Manufacturing',
            'service' => 'corporate-website',
            'message' => 'We need a high-performance corporate website revamp.',
        ]);

        $response->assertSessionHas('success');
        $response->assertRedirect();

        $this->assertDatabaseHas('enquiries', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'company' => 'Acme Manufacturing',
        ]);
    }

    /**
     * Test alternative location-targeted services page renders distinct regional layout and sections.
     */
    public function test_services_location_variant_renders_target_location_content(): void
    {
        \App\Models\Setting::set('site_launch_mode', 'live');

        $response = $this->get('/services/location/pune');
        $response->assertStatus(200);
        $response->assertSee('REGIONAL GROWTH HUB');
        $response->assertSee('Pune');
        $response->assertSee('Win Commercial Search &amp; B2B Contracts Across', false);
        $response->assertSee('Request Your Free SEO &amp; Growth Audit', false);
        $response->assertSee('The Four Pillars Powering Search Visibility in Pune');
        $response->assertSee('The 5-Step Pune B2B Growth Roadmap');
        $response->assertSee('Questions B2B Leaders in Pune Ask Us');
    }
}
