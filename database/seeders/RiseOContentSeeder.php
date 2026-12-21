<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Industry;
use App\Models\Project;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RiseOContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::first();

        // 1. SERVICES
        $services = [
            [
                'title' => 'Branding & Identity',
                'slug' => 'branding-identity',
                'badge_text' => 'SERVICE 01',
                'icon_svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>',
                'excerpt' => 'Build a distinctive brand identity that communicates engineering excellence, earns trust, and creates lasting commercial recall.',
                'description' => 'In industrial and B2B markets, brand identity is more than a logo—it is proof of technical capability, financial stability, and operational reliability. We create comprehensive brand architectures that set your business apart from commodity competitors.',
                'features' => [
                    'Corporate Brand Strategy',
                    'B2B Market Positioning',
                    'Visual Identity & Logo Systems',
                    'Design Guidelines & Strategy',
                    'Product Catalogs & Brochure Systems',
                ],
                'meta_title' => 'B2B Branding & Visual Identity Services | Rise O Solution',
                'meta_description' => 'Build an authoritative corporate brand identity engineered for Indian and global industrial B2B markets.',
                'sort_order' => 1,
            ],
            [
                'title' => 'Search Engine Optimization',
                'slug' => 'search-engine-optimization',
                'badge_text' => 'SERVICE 02',
                'icon_svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>',
                'excerpt' => 'Dominate high-intent search terms where procurement managers, distributors, and enterprise buyers look for industrial suppliers.',
                'description' => 'Generic consumer SEO does not work for B2B. We focus purely on commercial-intent keyword clusters, technical website speed, industrial product schema, and authority backlinks that yield high-value RFQ enquiries.',
                'features' => [
                    'B2B Keyword Strategy',
                    'Technical Site Architecture & Schema',
                    'Product Catalog SEO',
                    'Authority Backlink Generation',
                    'Competitor Market Gap Analysis',
                ],
                'meta_title' => 'Technical B2B & Industrial SEO Services | Rise O Solution',
                'meta_description' => 'Rank #1 for commercial-intent keywords that procurement managers and distributors search for every day.',
                'sort_order' => 2,
            ],
            [
                'title' => 'Digital Marketing & Lead Generation',
                'slug' => 'digital-marketing',
                'badge_text' => 'SERVICE 03',
                'icon_svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>',
                'excerpt' => 'Targeted paid search, account-based marketing, and performance campaigns that generate measurable B2B commercial pipeline.',
                'description' => 'Reach decision-makers directly through Google Search Ads, LinkedIn B2B targeting, and high-converting landing pages built specifically for complex sales cycles.',
                'features' => [
                    'High-Intent Google Ads (PPC)',
                    'LinkedIn Account-Based Marketing (ABM)',
                    'Targeted Remarketing Funnels',
                    'Conversion Rate Optimization (CRO)',
                    'Lead Scoring & Attribution',
                ],
                'meta_title' => 'B2B Performance Marketing & Lead Gen | Rise O Solution',
                'meta_description' => 'Laser-targeted Google Search Ads, Meta, and LinkedIn campaigns engineered for high-ticket industrial contracts.',
                'sort_order' => 3,
            ],
            [
                'title' => 'Website Design & Development',
                'slug' => 'website-design-dev',
                'badge_text' => 'SERVICE 04',
                'icon_svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>',
                'excerpt' => 'Custom-engineered corporate websites with custom PHP CMS, lightning-fast server rendering, and zero bloat.',
                'description' => 'We reject fragile visual page builders and heavy generic themes. We build custom Laravel Blade web platforms designed to showcase technical machinery, facilitate RFQ requests, and deliver perfect Lighthouse scores.',
                'features' => [
                    'Custom Laravel CMS Architecture',
                    'Mobile-First Responsive Interface',
                    'Technical Spec & Download Portals',
                    'Secure Multi-Role Admin Management',
                    'Under 1s Page Load Speeds',
                ],
                'meta_title' => 'Custom Corporate Web Development | Rise O Solution',
                'meta_description' => 'Fast, secure, server-rendered Laravel web development tailored for Indian engineering and industrial enterprises.',
                'sort_order' => 4,
            ],
        ];

        foreach ($services as $srv) {
            Service::updateOrCreate(['slug' => $srv['slug']], $srv);
        }

        // 2. INDUSTRIES
        $industries = [
            [
                'name' => 'Manufacturing & Heavy Industrial',
                'slug' => 'manufacturing-industrial',
                'badge_text' => 'PRIMARY FOCUS',
                'image_url' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1200&q=80',
                'excerpt' => 'Driving brand authority, technical SEO, and high-value RFQ buyer inquiries for India\'s leading manufacturers and OEM exporters.',
                'description' => 'From precision CNC machining to heavy fabrication plants, we transform traditional manufacturing enterprises into digital market leaders capable of winning international supply contracts.',
                'key_points' => ['CNC Machining', 'Fabrication', 'Capital Goods', 'OEM Supply'],
                'meta_title' => 'Digital Marketing & Web Solutions for Manufacturing | Rise O Solution',
                'meta_description' => 'Accelerate export inquiries, improve brand recall, and rank #1 for manufacturing components.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Engineering & Machinery',
                'slug' => 'engineering-machinery',
                'badge_text' => 'CAPEX & EQUIPMENT',
                'image_url' => 'https://images.unsplash.com/photo-1581092580497-e0d23cbdf1dc?auto=format&fit=crop&w=800&q=80',
                'excerpt' => 'Technical specifications, 3D interactive catalogs, and buyer acquisition for equipment makers.',
                'description' => 'Machinery buyers demand exhaustive technical specifications, certifications, and reliability proof. We build comprehensive product showcase platforms that convince engineering teams and procurement committees.',
                'key_points' => ['Special Purpose Machines', 'Packaging Machinery', 'Textile Machinery', 'Automation Equipment'],
                'meta_title' => 'Machinery & Engineering Web Solutions | Rise O Solution',
                'meta_description' => 'Drive qualified buyer discovery for industrial equipment manufacturers across India and export markets.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Chemical & Pharmaceuticals',
                'slug' => 'chemical-pharma',
                'badge_text' => 'PROCESS INDUSTRIES',
                'image_url' => 'https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?auto=format&fit=crop&w=800&q=80',
                'excerpt' => 'Global export compliance, technical data sheets (TDS/COA), and specialized chemical SEO.',
                'description' => 'Chemical and API manufacturers require high credibility, regulatory compliance disclosures, and international discovery for specialty compounds and bulk intermediates.',
                'key_points' => ['Specialty Chemicals', 'API Intermediates', 'Polymers & Resins', 'Agrochemicals'],
                'meta_title' => 'Chemical & Pharma B2B Digital Marketing | Rise O Solution',
                'meta_description' => 'Establish global export visibility and lead funnels for chemical and pharmaceutical producers.',
                'sort_order' => 3,
            ],
            [
                'name' => 'Construction & Infrastructure',
                'slug' => 'construction-materials',
                'badge_text' => 'INFRASTRUCTURE',
                'image_url' => 'https://images.unsplash.com/photo-1541888946425-d0fbb186f5f7?auto=format&fit=crop&w=800&q=80',
                'excerpt' => 'Digital catalogs and dealer-locator networks for cement, steel, pipes, and precast infrastructure.',
                'description' => 'Connecting infrastructure manufacturers with EPC contractors, architects, structural consultants, and regional dealer networks through targeted search and interactive project portfolios.',
                'key_points' => ['Structural Steel', 'Cement & Precast', 'Pipes & Fittings', 'EPC Contractors'],
                'meta_title' => 'Construction & Infrastructure Digital Solutions | Rise O Solution',
                'meta_description' => 'Dealer portals and project showcases for building material and infrastructure manufacturers.',
                'sort_order' => 4,
            ],
            [
                'name' => 'Automotive & Ancillaries',
                'slug' => 'automotive-ancillaries',
                'badge_text' => 'AUTOMOTIVE & OEM',
                'image_url' => 'https://images.unsplash.com/photo-1619642751034-765dfdf7c58e?auto=format&fit=crop&w=800&q=80',
                'excerpt' => 'Tier-1/Tier-2 supplier positioning, OEM credibility, and international export catalogs.',
                'description' => 'Positioning automotive component manufacturers as certified, reliable Tier-1 and Tier-2 suppliers for commercial vehicles, passenger cars, and the emerging electric mobility ecosystem.',
                'key_points' => ['Tier-1 Suppliers', 'Precision Forgings', 'Auto Electricals', 'EV Powertrain'],
                'meta_title' => 'Automotive Component Manufacturer Marketing | Rise O Solution',
                'meta_description' => 'Establish OEM credibility and export buyer pipelines for automotive ancillary manufacturers.',
                'sort_order' => 5,
            ],
            [
                'name' => 'Electrical & Automation',
                'slug' => 'electrical-automation',
                'badge_text' => 'POWER & AUTOMATION',
                'image_url' => 'https://images.unsplash.com/photo-1508873696983-2df5703bc20d?auto=format&fit=crop&w=800&q=80',
                'excerpt' => 'High-intent lead generation for switchgears, PLC panels, robotics, and smart energy systems.',
                'description' => 'Powering growth for electrical equipment and industrial automation specialists through technical whitepaper funnels, system configurators, and buyer search optimization.',
                'key_points' => ['Switchgears & Panels', 'Industrial IoT', 'Solar Equipment', 'Motion Control'],
                'meta_title' => 'Electrical & Industrial Automation Marketing | Rise O Solution',
                'meta_description' => 'Generate qualified buyer inquiries for industrial electrical equipment and automation brands.',
                'sort_order' => 6,
            ],
        ];

        foreach ($industries as $ind) {
            Industry::updateOrCreate(['slug' => $ind['slug']], $ind);
        }

        // 3. PROJECTS / CASE STUDIES
        $projects = [
            [
                'title' => 'Industrial Machinery OEM Transformation',
                'slug' => 'machinery-oem-transformation',
                'client_name' => 'Apex Machinery Works',
                'industry_slug' => 'engineering-machinery',
                'service_slug' => 'website-design-dev',
                'thumbnail_image' => 'https://images.unsplash.com/photo-1581092580497-e0d23cbdf1dc?auto=format&fit=crop&w=800&q=80',
                'hero_image' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1200&q=80',
                'summary' => 'Complete digital revamp for a leading heavy equipment manufacturer, elevating organic visibility and generating international RFQ inquiries.',
                'challenge' => 'Apex had an outdated static site with zero organic rankings and an inefficient paper catalog system that failed to convert export buyers.',
                'solution' => 'Engineered a custom Laravel portal with interactive 3D machine specs, multi-language catalog downloads, and focused B2B technical SEO.',
                'results' => 'Achieved page 1 Google rankings for 42 high-volume export search terms, delivering 320% organic traffic growth within 6 months.',
                'metrics' => [
                    ['label' => 'Organic Search Traffic', 'value' => '+320%'],
                    ['label' => 'Qualified Buyer RFQs', 'value' => '+215%'],
                    ['label' => 'Target Keyword Rankings', 'value' => '#1 Rank'],
                ],
                'testimonial_quote' => 'Rise O Solution completely transformed our digital pipeline. We are now closing deals with European and Middle Eastern buyers who discovered us directly on Google.',
                'testimonial_author' => 'Rajesh Patel, Managing Director at Apex Machinery Works',
                'meta_title' => 'Case Study: Apex Machinery Works OEM Transformation | Rise O Solution',
                'meta_description' => 'Learn how Rise O Solution helped an Indian machinery OEM achieve +320% organic traffic and 215% more qualified buyer enquiries.',
                'is_featured' => true,
                'is_published' => true,
                'published_at' => now()->subMonths(2),
            ],
            [
                'title' => 'Structural Steel Fabricator Brand & SEO Revamp',
                'slug' => 'structural-steel-fabricator-revamp',
                'client_name' => 'SteelCraft Infra Solutions',
                'industry_slug' => 'construction-materials',
                'service_slug' => 'search-engine-optimization',
                'thumbnail_image' => 'https://images.unsplash.com/photo-1541888946425-d0fbb186f5f7?auto=format&fit=crop&w=800&q=80',
                'hero_image' => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1200&q=80',
                'summary' => 'Comprehensive brand architecture and authority SEO campaign positioning an EPC fabricator for government infrastructure tenders.',
                'challenge' => 'SteelCraft was competing purely on price against low-margin commoditized workshops with no distinct brand presence.',
                'solution' => 'Created an authoritative corporate brand identity and an extensive portfolio showcasing major bridge and airport projects.',
                'results' => 'Positioned SteelCraft as a preferred pre-qualified EPC vendor, leading to 3 large-scale commercial contracts.',
                'metrics' => [
                    ['label' => 'Commercial Pipeline', 'value' => '₹18 Cr'],
                    ['label' => 'Direct Brand Inquiries', 'value' => '+180%'],
                    ['label' => 'Tender Pre-qualification', 'value' => '100% Pass'],
                ],
                'testimonial_quote' => 'The brand identity and web portal built by RiseO gave our engineering team the credibility we needed to win major infrastructure contracts.',
                'testimonial_author' => 'Vikram Shah, Director of Operations at SteelCraft Infra',
                'meta_title' => 'Case Study: SteelCraft Infrastructure Brand Revamp | Rise O Solution',
                'meta_description' => 'Discover how a specialized B2B brand identity and SEO strategy helped SteelCraft Infra win enterprise commercial contracts.',
                'is_featured' => true,
                'is_published' => true,
                'published_at' => now()->subMonths(1),
            ],
        ];

        foreach ($projects as $proj) {
            Project::updateOrCreate(['slug' => $proj['slug']], $proj);
        }

        // 4. TESTIMONIALS
        $testimonials = [
            [
                'client_name' => 'Rajesh Patel',
                'client_position' => 'Managing Director',
                'company_name' => 'Apex Machinery Works',
                'avatar_url' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=150&q=80',
                'quote' => 'Rise O Solution gave our machinery brand the credibility and international search presence we needed. Their team understands industrial manufacturing far better than typical digital agencies.',
                'rating' => 5,
                'project_title' => 'Heavy Engineering Revamp',
                'sort_order' => 1,
            ],
            [
                'client_name' => 'Dr. Arvind Sharma',
                'client_position' => 'Head of Business Development',
                'company_name' => 'AuroChem Specialty Labs',
                'avatar_url' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=150&q=80',
                'quote' => 'Our chemical export leads doubled within 90 days of launching our new web platform with RiseO. The technical SEO architecture and data sheet portals work flawlessly.',
                'rating' => 5,
                'project_title' => 'Global Export SEO Campaign',
                'sort_order' => 2,
            ],
            [
                'client_name' => 'Vikram Shah',
                'client_position' => 'Chief Executive Officer',
                'company_name' => 'SteelCraft Infrastructure',
                'avatar_url' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=150&q=80',
                'quote' => 'The attention to detail and clean, fast website architecture built by RiseO is unmatched. Our enterprise clients and partners constantly praise our digital presence.',
                'rating' => 5,
                'project_title' => 'Corporate Brand Strategy',
                'sort_order' => 3,
            ],
        ];

        foreach ($testimonials as $t) {
            Testimonial::updateOrCreate(['client_name' => $t['client_name'], 'company_name' => $t['company_name']], $t);
        }

        // 5. BLOG CATEGORIES & POSTS
        $categories = [
            ['name' => 'B2B SEO', 'slug' => 'b2b-seo', 'description' => 'Actionable search engine optimization strategies for industrial and commercial businesses.'],
            ['name' => 'Brand Strategy', 'slug' => 'brand-strategy', 'description' => 'Positioning and corporate identity principles for established enterprises.'],
            ['name' => 'Digital Growth', 'slug' => 'digital-growth', 'description' => 'Insights on scaling sales pipelines, digital operations, and commercial outreach.'],
        ];

        $catMap = [];
        foreach ($categories as $cat) {
            $created = BlogCategory::updateOrCreate(['slug' => $cat['slug']], $cat);
            $catMap[$cat['slug']] = $created->id;
        }

        $posts = [
            [
                'title' => 'How to Improve Manufacturing Business Visibility Online in 2026',
                'slug' => 'how-to-improve-manufacturing-business-visibility',
                'category_id' => $catMap['b2b-seo'] ?? null,
                'author_id' => $admin?->id,
                'excerpt' => 'In 2026, digital visibility has become a core driver of industrial and manufacturing growth, transforming how enterprise buyers discover, vet, and contract component suppliers across India and globally.',
                'content' => '<p>In 2026, digital visibility has become a core driver of <strong>industrial and manufacturing growth</strong>, fundamentally transforming how enterprise buyers discover, vet, and contract component suppliers. For decades, manufacturers relied almost exclusively on trade exhibitions, broker networks, and word-of-mouth recommendations to generate commercial orders.</p>
<p>While relationship-based selling remains vital, the modern B2B purchasing journey has fundamentally changed. Procurement heads, engineering consultants, and global OEMs now begin over 75% of their supplier discovery journeys online. If your industrial business lacks technical search visibility, structured specification sheets, and a fast, modern digital footprint, high-margin commercial contracts slip directly to digital-first competitors.</p>

<h2>The State of Industrial Procurement in 2026</h2>
<p>The conversation around industrial digital marketing has matured from "Do we need a website?" to "How do we engineer a high-intent procurement pipeline?" Modern procurement directors no longer browse generic brochure sites. They seek granular technical validation: machine tolerances, alloy grades, ISO 9001:2015 certifications, and verifiable production capacities.</p>
<p>Recent studies in B2B buyer behavior show that corporate buyers complete up to 70% of their evaluation process before ever speaking to a sales representative. Websites that deliver immediate technical clarity capture high-intent inquiries at dramatically lower acquisition costs.</p>

<h2>Key B2B SEO Capabilities Transforming Manufacturing</h2>
<p>Unlike consumer e-commerce, manufacturing search optimization focuses on precision, commercial intent, and long-tail component specifications rather than mass search volume:</p>
<ul>
    <li><strong>Component-Level Keyword Mapping:</strong> Targeting specific DIN/ASTM standards, alloy codes (e.g., SS316L, Inconel 718), and machining processes (e.g., 5-axis CNC milling, precision gear hobbing).</li>
    <li><strong>Digital CAD & Spec Sheet Integration:</strong> Providing downloadable 2D/3D CAD models and downloadable PDF specification sheets that turn passive visitors into registered corporate leads.</li>
    <li><strong>Programmatic Landing Architectures:</strong> Structuring scalable service and material sub-pages that address distinct industry applications without code bloat.</li>
</ul>

<h2>Core Web Vitals & Sub-Second Page Speed for Global Buyers</h2>
<p>Global procurement teams often access supplier catalogs across varying network conditions, from corporate headquarters in Tokyo and Frankfurt to remote manufacturing plants. Slow, bloated WordPress templates laden with excessive plugins cause bounce rates exceeding 58%.</p>
<p>By leveraging dedicated, compiled Laravel Blade architectures with vanilla JavaScript, Rise O Solution delivers page speeds under 800ms. Fast load speeds directly elevate organic search ranking and build immediate trust with technical evaluators.</p>

<h2>Building Authoritative B2B Backlink Equity</h2>
<p>Search algorithms prioritize technical authority above vanity metrics. In industrial markets, backlink acquisition stems from trade associations, industry whitepapers, vendor directories, and engineering case studies.</p>
<p>High-quality engineering citations signal domain competence to search crawlers, elevating key capability pages above generic directory aggregators like Indiamart or ThomasNet.</p>

<h2>Measuring RFQ Quality and Commercial Pipeline ROI</h2>
<p>Traffic alone is a vanity metric; qualified Requests for Quotation (RFQs) represent commercial reality. Manufacturing leaders must track commercial conversion metrics:</p>
<ul>
    <li>Average quotation value generated through organic search channels.</li>
    <li>Ratio of tier-1 OEM inquiries versus generic consumer queries.</li>
    <li>Cost-per-qualified procurement lead compared to traditional expo marketing.</li>
</ul>

<h2>The RiseO Growth Framework for Industrial Leaders</h2>
<p>At Rise O Solution, we specialize exclusively in bridging traditional manufacturing pedigree with high-performance digital engineering. From custom Laravel web architecture and technical B2B SEO to corporate brand repositioning, our team transforms industrial websites into predictable growth engines.</p>',
                'featured_image' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=800&q=80',
                'reading_time' => 8,
                'meta_title' => 'How to Improve Manufacturing Visibility Online in 2026 | Rise O Solution',
                'meta_description' => 'Comprehensive SEO and digital growth roadmap for Indian manufacturing companies looking to scale.',
                'is_featured' => true,
                'is_published' => true,
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'The B2B Brand Moat: Why Commodity Pricing Kills Engineering Companies',
                'slug' => 'the-b2b-brand-moat-engineering-companies',
                'category_id' => $catMap['brand-strategy'] ?? null,
                'author_id' => $admin?->id,
                'excerpt' => 'Why industrial businesses that invest in distinct brand architecture command 20-35% price premiums over generic competitors.',
                'content' => '<p>Many industrial founders believe that branding is only for consumer products like Nike or Apple. They assume that B2B buyers only care about the lowest price per kilogram or per unit.</p>
<p>In reality, enterprise procurement decisions are heavily risk-averse. An equipment failure or delayed shipment can shut down an entire production line costing millions. A strong, authoritative brand acts as an insurance policy for the buyer.</p>

<h2>The Commodity Trap in Precision Engineering</h2>
<p>When buyers perceive all suppliers as identical job shops, price becomes the sole determining metric. Companies enter a race to the bottom, cutting margins and sacrificing R&D.</p>

<h2>Brand as Risk Mitigation for Enterprise Procurement</h2>
<p>Enterprise procurement managers are judged by reliability, quality consistency, and adherence to delivery schedules. A well-positioned brand signals stability, verified capability, and reduced operational risk.</p>

<h2>Visual Identity & Technical Pedigree Alignment</h2>
<p>From clean corporate logos and precision color systems to modern product spec sheets, consistent visual touchpoints establish enterprise credibility before sales conversations begin.</p>

<h2>Commanding 20-35% Price Premiums Through Distinct Positioning</h2>
<p>Engineering firms with established sector authority avoid reverse bidding and win sole-source contracts by demonstrating unmatched technical superiority.</p>',
                'featured_image' => 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=800&q=80',
                'reading_time' => 6,
                'meta_title' => 'The B2B Brand Moat for Industrial Companies | Rise O Solution',
                'meta_description' => 'Discover how strategic corporate branding allows B2B and engineering firms to escape the commodity pricing trap.',
                'is_featured' => true,
                'is_published' => true,
                'published_at' => now()->subDays(12),
            ],
            [
                'title' => 'Why Custom Laravel CMS Beats WordPress for B2B Corporate Websites',
                'slug' => 'why-custom-laravel-cms-beats-wordpress',
                'category_id' => $catMap['digital-growth'] ?? null,
                'author_id' => $admin?->id,
                'excerpt' => 'Speed, security, and scalability: how a custom PHP web architecture provides superior Lighthouse scores and zero plugin vulnerability risks.',
                'content' => '<p>Ready-made CMS platforms and heavy visual page builders come loaded with thousands of lines of unused JavaScript, fragile third-party plugins, and frequent security vulnerabilities.</p>
<p>By building a dedicated, custom Laravel web application with clean semantic HTML5, pure CSS3, and vanilla JavaScript, businesses achieve sub-second page loads, ironclad security, and effortless custom content management tailored exactly to their workflow.</p>

<h2>The Bloat Dilemma of Modern Page Builders</h2>
<p>Theme forests and page builders inject dozens of unoptimized CSS and JS files, causing mobile performance scores to plummet below acceptable thresholds.</p>

<h2>Zero-Plugin Architecture: Ironclad Security for Enterprise Data</h2>
<p>WordPress sites suffer from frequent plugin exploits. A custom Laravel solution uses battle-tested PHP security standards with zero third-party plugin exposure.</p>

<h2>Sub-Second Lighthouse Performance & Server-Side Rendering</h2>
<p>Server-side rendering ensures search engine crawlers instantly index every page, while sub-second response times guarantee immediate visitor engagement.</p>',
                'featured_image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=800&q=80',
                'reading_time' => 7,
                'meta_title' => 'Custom Laravel CMS vs WordPress for Corporate Sites | Rise O Solution',
                'meta_description' => 'Understand the architectural advantages of custom Laravel Blade websites over bloated WordPress themes.',
                'is_featured' => true,
                'is_published' => true,
                'published_at' => now()->subDays(20),
            ],
        ];

        foreach ($posts as $post) {
            BlogPost::updateOrCreate(['slug' => $post['slug']], $post);
        }
    }
}

