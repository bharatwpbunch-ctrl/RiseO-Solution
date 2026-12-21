@extends('layouts.frontend', [
  'metaTitle' => 'About Us | Rise O Solution — B2B Branding & Digital Growth Agency',
  'metaDescription' => 'Discover Rise O Solution: Our vision, industrial marketing philosophy, and dedication to growing manufacturing, engineering, and B2B leaders across India.'
])

@section('content')
{{-- ==========================================
     SECTION 01 — HERO BANNER (Clean, Uncluttered & Spacious)
=========================================== --}}
<section class="relative bg-[#070b0c] pt-28 pb-16 sm:pt-36 sm:pb-24 md:pt-44 md:pb-32 border-b border-white/10 overflow-hidden z-10">
  <!-- Hero Background Image (Exact Match) -->
  <div class="absolute inset-0 bg-cover bg-center bg-no-repeat pointer-events-none -z-10" style="background-image: url('{{ asset('assets/images/hero-bg.jpg') }}');"></div>
  <div class="absolute inset-0 bg-gradient-to-b from-[#070b0c]/70 via-[#070b0c]/40 to-[#070b0c] pointer-events-none -z-10"></div>
  <!-- Smooth Bottom Gradient to prevent severed background image arcs -->
  <div class="absolute inset-x-0 bottom-0 h-40 bg-gradient-to-t from-[#070b0c] via-[#070b0c]/80 to-transparent pointer-events-none -z-10"></div>

  <!-- Ambient Radial Light Beams -->
  <div class="absolute top-0 right-1/4 w-[500px] h-[500px] bg-brand-deepTeal/20 rounded-full blur-[140px] pointer-events-none -z-10"></div>
  <div class="absolute bottom-0 left-1/4 w-[450px] h-[450px] bg-brand-growthGreen/15 rounded-full blur-[140px] pointer-events-none -z-10"></div>

  <div class="max-w-[1100px] mx-auto px-4 sm:px-6 relative z-20 text-center">
    
    <!-- Category Pill -->
    <div class="inline-flex items-center gap-2 bg-[#111718] border border-white/10 rounded-full px-4 py-1.5 text-xs font-semibold text-brand-limeGreen mb-6">
      <span>✦ About Rise O Solution</span>
      <span class="text-white/20">&bull;</span>
      <span class="text-gray-300">B2B Growth Agency</span>
    </div>

    <!-- Main Hero Headline -->
    <h1 class="font-display font-extrabold text-3xl sm:text-4xl md:text-5xl lg:text-[68px] text-white tracking-tight leading-[1.18] sm:leading-[1.12] mb-6 max-w-4xl mx-auto">
      Engineering Digital Growth for <span class="text-gradient">Industrial Leaders.</span>
    </h1>

    <!-- Subtitle -->
    <p class="text-sm sm:text-base md:text-xl text-gray-300 max-w-2xl mx-auto leading-relaxed px-2">
      A dedicated team of B2B web engineers, technical SEO specialists, and brand consultants helping manufacturing, engineering, and export enterprises build digital authority and win high-value commercial contracts.
    </p>

  </div>
</section>

{{-- ==========================================
     SECTION 02 — PERFORMANCE & PROOF STRIP
=========================================== --}}
<section class="py-10 sm:py-12 bg-white border-b border-gray-200/80">
  <div class="max-w-[1200px] mx-auto px-4 sm:px-6">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 sm:gap-8 md:gap-12 divide-x-0 md:divide-x divide-gray-200/80 text-center">
      <div class="flex flex-col">
        <span class="font-display font-extrabold text-2xl sm:text-3xl md:text-4xl text-brand-midnightNavy mb-1">12+ Years</span>
        <span class="text-[11px] sm:text-xs font-semibold text-brand-slateGrey uppercase tracking-wider">Industrial B2B Focus</span>
      </div>
      <div class="flex flex-col">
        <span class="font-display font-extrabold text-2xl sm:text-3xl md:text-4xl text-brand-midnightNavy mb-1">500+</span>
        <span class="text-[11px] sm:text-xs font-semibold text-brand-slateGrey uppercase tracking-wider">Portals Engineered</span>
      </div>
      <div class="flex flex-col">
        <span class="font-display font-extrabold text-2xl sm:text-3xl md:text-4xl text-brand-midnightNavy mb-1">320%</span>
        <span class="text-[11px] sm:text-xs font-semibold text-brand-slateGrey uppercase tracking-wider">Average RFQ Surge</span>
      </div>
      <div class="flex flex-col">
        <span class="font-display font-extrabold text-2xl sm:text-3xl md:text-4xl text-brand-midnightNavy mb-1">99.4%</span>
        <span class="text-[11px] sm:text-xs font-semibold text-brand-slateGrey uppercase tracking-wider">Core Web Vitals Pass</span>
      </div>
    </div>
  </div>
</section>

{{-- ==========================================
     SECTION 03 — GENESIS & MISSION (Concise & Human)
=========================================== --}}
<section class="py-24 bg-[#F8FAFB]">
  <div class="max-w-[1200px] mx-auto px-6">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
      
      <!-- Narrative (Left) -->
      <div class="lg:col-span-7">
        <span class="inline-block text-xs uppercase tracking-widest font-bold text-brand-growthGreen mb-3">Our Origin</span>
        <h2 class="font-display font-extrabold text-3xl sm:text-4xl text-brand-midnightNavy tracking-tight leading-tight mb-6">
          Industrial Leaders Deserve Better Than Generic Marketing.
        </h2>
        
        <div class="space-y-4 text-base sm:text-lg text-brand-slateGrey leading-relaxed mb-8">
          <p class="text-brand-midnightNavy font-medium">
            We started Rise O Solution with a straightforward conviction: companies that manufacture India's critical components and heavy machinery deserve a digital presence as well-engineered as the products they build.
          </p>
          <p>
            Too many engineering firms get handed slow, generic WordPress templates and consumer social media tactics that corporate procurement officers ignore. We replace that with clean, high-performance web engineering and search visibility built around technical specifications, DIN standards, and qualified RFQ pipelines.
          </p>
        </div>

        <!-- 2 Authentic Value Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
          <div class="p-5 rounded-2xl bg-white border border-gray-200/80 shadow-sm">
            <div class="w-10 h-10 rounded-xl bg-brand-growthGreen/15 text-brand-growthGreen flex items-center justify-center font-bold mb-3">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            </div>
            <h4 class="font-bold text-base text-brand-midnightNavy mb-1">Shop-Floor Precision</h4>
            <p class="text-xs sm:text-sm text-brand-slateGrey leading-relaxed">We translate complex machinery tolerances, material grades, and CAD specs into clear digital authority.</p>
          </div>

          <div class="p-5 rounded-2xl bg-white border border-gray-200/80 shadow-sm">
            <div class="w-10 h-10 rounded-xl bg-brand-deepTeal/15 text-brand-deepTeal flex items-center justify-center font-bold mb-3">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
            </div>
            <h4 class="font-bold text-base text-brand-midnightNavy mb-1">Procurement-First Focus</h4>
            <p class="text-xs sm:text-sm text-brand-slateGrey leading-relaxed">We measure success in qualified commercial inquiries and tier-1 purchase orders, not vanity impressions.</p>
          </div>
        </div>
      </div>

      <!-- Origin Visual (Right) — Industrial Engineering & Shop-Floor Precision -->
      <div class="lg:col-span-5 relative group">
        <div class="absolute -top-6 -right-6 w-48 h-48 bg-brand-growthGreen/20 rounded-full blur-[70px] pointer-events-none"></div>
        <div class="relative rounded-3xl overflow-hidden shadow-2xl border border-gray-200/80 bg-[#07191D] group-hover:shadow-brand-growthGreen/20 transition-all duration-500 img-zoom-container">
          <img src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1000&q=80" alt="Rise O Solution Industrial Engineering and Manufacturing" class="w-full h-[460px] object-cover img-zoom transition-transform duration-700 group-hover:scale-105">
          <div class="absolute inset-0 bg-gradient-to-t from-[#07191D]/90 via-[#07191D]/30 to-transparent"></div>
          
          <!-- Top Tag -->
          <div class="absolute top-5 left-5">
            <span class="inline-flex items-center gap-2 bg-[#07191D]/85 backdrop-blur-md border border-white/15 px-3.5 py-1.5 rounded-full text-xs font-bold text-brand-limeGreen shadow-sm">
              <span class="w-2 h-2 rounded-full bg-brand-limeGreen animate-pulse"></span>
              Shop-Floor to Digital Authority
            </span>
          </div>

          <!-- Bottom Floating Glass Card -->
          <div class="absolute bottom-5 left-5 right-5 p-4 sm:p-5 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 text-white flex items-center justify-between gap-4">
            <div>
              <span class="text-[11px] font-bold uppercase tracking-wider text-brand-limeGreen block">Engineered For OEMs</span>
              <span class="text-xs sm:text-sm font-semibold text-white">Precision B2B Growth Engine</span>
            </div>
            <div class="text-right shrink-0">
              <div class="text-[11px] text-gray-300 uppercase tracking-wider">Average RFQ Surge</div>
              <div class="text-xl font-extrabold font-display text-brand-limeGreen">+320%</div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

{{-- ==========================================
     SECTION 03 — THE 4 STRATEGIC PILLARS
=========================================== --}}
<section class="py-24 bg-[#F4F7F5] border-t border-gray-200/80">
  <div class="max-w-[1200px] mx-auto px-6">
    
    <div class="text-center max-w-2xl mx-auto mb-16">
      <span class="inline-block text-xs uppercase tracking-widest font-bold text-brand-growthGreen mb-3">Our Capabilities</span>
      <h2 class="font-display font-extrabold text-3xl sm:text-4xl text-brand-midnightNavy tracking-tight leading-tight mb-4">
        Four Pillars of the RiseO Advantage
      </h2>
      <p class="text-base sm:text-lg text-brand-slateGrey leading-relaxed">
        We integrate custom web architecture, technical search optimization, and industrial branding into a single cohesive growth engine.
      </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
      
      <!-- Pillar 1 -->
      <div class="bg-white rounded-3xl p-8 sm:p-10 border border-gray-200/80 hover:border-brand-growthGreen/50 shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between gap-4 mb-6">
            <div class="w-12 h-12 rounded-2xl bg-brand-deepTeal/10 text-brand-deepTeal flex items-center justify-center font-bold">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
            </div>
            <span class="text-xs font-bold uppercase tracking-wider text-brand-growthGreen bg-brand-growthGreen/10 px-3 py-1 rounded-full">Pillar 01</span>
          </div>

          <h3 class="font-display font-bold text-2xl text-brand-midnightNavy mb-3">B2B Web Engineering</h3>
          <p class="text-sm sm:text-base text-brand-slateGrey leading-relaxed mb-6">
            Handcrafted semantic HTML5, CSS3, vanilla JavaScript, and dedicated Laravel 12 architecture. We engineer lighting-fast product portals with zero plugin vulnerabilities, designed to handle large industrial catalogs.
          </p>
        </div>

        <div class="pt-4 border-t border-gray-100 flex items-center justify-between text-xs font-bold">
          <span class="text-brand-midnightNavy">Sub-second Speed</span>
          <span class="text-brand-growthGreen">99.4% Performance Pass</span>
        </div>
      </div>

      <!-- Pillar 2 -->
      <div class="bg-white rounded-3xl p-8 sm:p-10 border border-gray-200/80 hover:border-brand-growthGreen/50 shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between gap-4 mb-6">
            <div class="w-12 h-12 rounded-2xl bg-brand-growthGreen/10 text-brand-growthGreen flex items-center justify-center font-bold">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <span class="text-xs font-bold uppercase tracking-wider text-brand-growthGreen bg-brand-growthGreen/10 px-3 py-1 rounded-full">Pillar 02</span>
          </div>

          <h3 class="font-display font-bold text-2xl text-brand-midnightNavy mb-3">Procurement-Intent SEO</h3>
          <p class="text-sm sm:text-base text-brand-slateGrey leading-relaxed mb-6">
            Beyond generic vanity traffic. We systematically map DIN standards, alloy specifications (SS316, Inconel, Hastelloy), and CNC component searches to capture buyers ready to issue purchase orders.
          </p>
        </div>

        <div class="pt-4 border-t border-gray-100 flex items-center justify-between text-xs font-bold">
          <span class="text-brand-midnightNavy">High-Intent Keywords</span>
          <span class="text-brand-growthGreen">Top 3 Google Ranks</span>
        </div>
      </div>

      <!-- Pillar 3 -->
      <div class="bg-white rounded-3xl p-8 sm:p-10 border border-gray-200/80 hover:border-brand-growthGreen/50 shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between gap-4 mb-6">
            <div class="w-12 h-12 rounded-2xl bg-brand-deepTeal/10 text-brand-deepTeal flex items-center justify-center font-bold">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            </div>
            <span class="text-xs font-bold uppercase tracking-wider text-brand-growthGreen bg-brand-growthGreen/10 px-3 py-1 rounded-full">Pillar 03</span>
          </div>

          <h3 class="font-display font-bold text-2xl text-brand-midnightNavy mb-3">Corporate Brand Architecture</h3>
          <p class="text-sm sm:text-base text-brand-slateGrey leading-relaxed mb-6">
            Translating shop-floor technical mastery into digital prestige. We elevate brand perception so engineering leaders escape reverse bidding and command 20-35% price premiums over commodity competitors.
          </p>
        </div>

        <div class="pt-4 border-t border-gray-100 flex items-center justify-between text-xs font-bold">
          <span class="text-brand-midnightNavy">Margin Expansion</span>
          <span class="text-brand-growthGreen">+20-35% Pricing Moat</span>
        </div>
      </div>

      <!-- Pillar 4 -->
      <div class="bg-white rounded-3xl p-8 sm:p-10 border border-gray-200/80 hover:border-brand-growthGreen/50 shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between gap-4 mb-6">
            <div class="w-12 h-12 rounded-2xl bg-brand-growthGreen/10 text-brand-growthGreen flex items-center justify-center font-bold">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
            <span class="text-xs font-bold uppercase tracking-wider text-brand-growthGreen bg-brand-growthGreen/10 px-3 py-1 rounded-full">Pillar 04</span>
          </div>

          <h3 class="font-display font-bold text-2xl text-brand-midnightNavy mb-3">Commercial RFQ Conversion</h3>
          <p class="text-sm sm:text-base text-brand-slateGrey leading-relaxed mb-6">
            Frictionless technical specification downloads, digital CAD integration, and smart quotation request workflows built specifically for procurement committees and EPC engineers.
          </p>
        </div>

        <div class="pt-4 border-t border-gray-100 flex items-center justify-between text-xs font-bold">
          <span class="text-brand-midnightNavy">Inbound Pipeline</span>
          <span class="text-brand-growthGreen">+215% RFQ Volume</span>
        </div>
      </div>

    </div>
  </div>
</section>

{{-- ==========================================
     SECTION 04 — LIVE IMPACT METRICS (Dark)
=========================================== --}}
<section class="py-20 bg-[#070b0c] text-white border-y border-white/10 relative overflow-hidden">
  <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-brand-deepTeal/20 via-transparent to-transparent pointer-events-none"></div>

  <div class="max-w-[1200px] mx-auto px-6 relative z-10">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 text-center">
      <div class="p-6 rounded-2xl bg-white/[0.03] border border-white/10">
        <div class="font-display font-extrabold text-4xl sm:text-5xl text-brand-limeGreen mb-2">₹450 Cr+</div>
        <div class="text-xs sm:text-sm text-gray-300 uppercase tracking-wider font-semibold">Client Pipeline Influenced</div>
      </div>

      <div class="p-6 rounded-2xl bg-white/[0.03] border border-white/10">
        <div class="font-display font-extrabold text-4xl sm:text-5xl text-white mb-2">150+</div>
        <div class="text-xs sm:text-sm text-gray-300 uppercase tracking-wider font-semibold">Industrial Leaders Scaled</div>
      </div>

      <div class="p-6 rounded-2xl bg-white/[0.03] border border-white/10">
        <div class="font-display font-extrabold text-4xl sm:text-5xl text-brand-limeGreen mb-2">99.4%</div>
        <div class="text-xs sm:text-sm text-gray-300 uppercase tracking-wider font-semibold">Lighthouse Pass Rate</div>
      </div>

      <div class="p-6 rounded-2xl bg-white/[0.03] border border-white/10">
        <div class="font-display font-extrabold text-4xl sm:text-5xl text-white mb-2">18+</div>
        <div class="text-xs sm:text-sm text-gray-300 uppercase tracking-wider font-semibold">Global Export Countries</div>
      </div>
    </div>
  </div>
</section>

{{-- ==========================================
     SECTION 05 — EXECUTION ROADMAP (Balanced Split Layout)
=========================================== --}}
<section class="py-24 bg-white">
  <div class="max-w-[1200px] mx-auto px-6">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
      
      <!-- Sticky Intro Column (Left) -->
      <div class="lg:col-span-5 lg:sticky lg:top-28">
        <span class="inline-block text-xs uppercase tracking-widest font-bold text-brand-growthGreen mb-3">How We Work</span>
        <h2 class="font-display font-extrabold text-3xl sm:text-4xl text-brand-midnightNavy tracking-tight leading-tight mb-6">
          A Measured, Transparent 5-Phase Roadmap.
        </h2>
        <p class="text-base sm:text-lg text-brand-slateGrey leading-relaxed mb-8">
          We don't do vague creative guesswork. Every engagement follows a calibrated milestone framework designed to deliver production-ready systems and high-intent RFQ inquiries within 90 days.
        </p>
        
        <div class="p-6 rounded-2xl bg-[#F4F7F5] border border-gray-200/80 mb-6">
          <div class="text-xs font-bold uppercase tracking-wider text-brand-growthGreen mb-1">Predictable Delivery</div>
          <div class="text-sm font-semibold text-brand-midnightNavy mb-1">Average Full Deployment: 6 to 8 Weeks</div>
          <p class="text-xs text-gray-500">Includes complete component taxonomy, custom Laravel CMS, and high-intent SEO rollout.</p>
        </div>

        <a href="{{ route('contact.index') }}" class="inline-flex items-center gap-2 bg-brand-midnightNavy hover:bg-brand-growthGreen text-white text-xs font-bold uppercase tracking-wider px-6 py-3.5 rounded-full transition-all">
          <span>Schedule Project Kickoff</span>
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </a>
      </div>

      <!-- Connected Milestone Cards (Right) -->
      <div class="lg:col-span-7 space-y-6">
        
        <!-- Step 1 -->
        <div class="p-7 rounded-3xl bg-[#F4F7F5] border border-gray-200/80 hover:border-brand-growthGreen/50 transition-all">
          <div class="flex items-center justify-between gap-4 mb-3">
            <span class="text-xs font-extrabold uppercase tracking-wider text-brand-growthGreen bg-brand-growthGreen/10 px-3 py-1 rounded-full">Phase 01</span>
            <span class="text-xs font-semibold text-gray-400">Week 01 - 02</span>
          </div>
          <h3 class="font-display font-bold text-xl text-brand-midnightNavy mb-2">Technical Discovery &amp; Specification Audit</h3>
          <p class="text-sm text-brand-slateGrey leading-relaxed mb-4">
            We review your machine catalog, CAD specifications, ISO certifications, and target OEM buyer personas to identify search demand gaps your competitors miss.
          </p>
          <div class="inline-flex items-center gap-2 text-xs font-semibold text-brand-deepTeal">
            <span class="w-1.5 h-1.5 rounded-full bg-brand-growthGreen"></span>
            Deliverable: Component Taxonomy &amp; Search Demand Audit
          </div>
        </div>

        <!-- Step 2 -->
        <div class="p-7 rounded-3xl bg-[#F4F7F5] border border-gray-200/80 hover:border-brand-growthGreen/50 transition-all">
          <div class="flex items-center justify-between gap-4 mb-3">
            <span class="text-xs font-extrabold uppercase tracking-wider text-brand-deepTeal bg-brand-deepTeal/10 px-3 py-1 rounded-full">Phase 02</span>
            <span class="text-xs font-semibold text-gray-400">Week 03</span>
          </div>
          <h3 class="font-display font-bold text-xl text-brand-midnightNavy mb-2">Information Architecture &amp; UI Wireframes</h3>
          <p class="text-sm text-brand-slateGrey leading-relaxed mb-4">
            Mapping out category hierarchies, specification tables, and mobile RFQ forms so plant managers find technical data in under three clicks.
          </p>
          <div class="inline-flex items-center gap-2 text-xs font-semibold text-brand-deepTeal">
            <span class="w-1.5 h-1.5 rounded-full bg-brand-growthGreen"></span>
            Deliverable: Approved High-Fidelity Architectural Blueprints
          </div>
        </div>

        <!-- Step 3 -->
        <div class="p-7 rounded-3xl bg-[#F4F7F5] border border-gray-200/80 hover:border-brand-growthGreen/50 transition-all">
          <div class="flex items-center justify-between gap-4 mb-3">
            <span class="text-xs font-extrabold uppercase tracking-wider text-brand-growthGreen bg-brand-growthGreen/10 px-3 py-1 rounded-full">Phase 03</span>
            <span class="text-xs font-semibold text-gray-400">Week 04 - 06</span>
          </div>
          <h3 class="font-display font-bold text-xl text-brand-midnightNavy mb-2">Precision Engineering &amp; Laravel Development</h3>
          <p class="text-sm text-brand-slateGrey leading-relaxed mb-4">
            Handcrafting clean HTML5, CSS3, vanilla JavaScript, and the custom Laravel CMS. Every query is indexed for sub-second responses.
          </p>
          <div class="inline-flex items-center gap-2 text-xs font-semibold text-brand-deepTeal">
            <span class="w-1.5 h-1.5 rounded-full bg-brand-growthGreen"></span>
            Deliverable: Live Staging Environment with Sub-Second Page Speeds
          </div>
        </div>

        <!-- Step 4 -->
        <div class="p-7 rounded-3xl bg-[#F4F7F5] border border-gray-200/80 hover:border-brand-growthGreen/50 transition-all">
          <div class="flex items-center justify-between gap-4 mb-3">
            <span class="text-xs font-extrabold uppercase tracking-wider text-brand-deepTeal bg-brand-deepTeal/10 px-3 py-1 rounded-full">Phase 04</span>
            <span class="text-xs font-semibold text-gray-400">Week 07</span>
          </div>
          <h3 class="font-display font-bold text-xl text-brand-midnightNavy mb-2">Procurement SEO &amp; Schema Rollout</h3>
          <p class="text-sm text-brand-slateGrey leading-relaxed mb-4">
            Technical schema indexing for machine models, high-intent landing page indexing, and authoritative B2B citation establishment.
          </p>
          <div class="inline-flex items-center gap-2 text-xs font-semibold text-brand-deepTeal">
            <span class="w-1.5 h-1.5 rounded-full bg-brand-growthGreen"></span>
            Deliverable: Complete Google Search Console &amp; Analytics Baseline
          </div>
        </div>

        <!-- Step 5 -->
        <div class="p-7 rounded-3xl bg-[#F4F7F5] border border-gray-200/80 hover:border-brand-growthGreen/50 transition-all">
          <div class="flex items-center justify-between gap-4 mb-3">
            <span class="text-xs font-extrabold uppercase tracking-wider text-brand-growthGreen bg-brand-growthGreen/10 px-3 py-1 rounded-full">Phase 05</span>
            <span class="text-xs font-semibold text-gray-400">Ongoing</span>
          </div>
          <h3 class="font-display font-bold text-xl text-brand-midnightNavy mb-2">Pipeline Optimization &amp; Quarterly Sprints</h3>
          <p class="text-sm text-brand-slateGrey leading-relaxed mb-4">
            We continuously analyze RFQ form completions, track commercial keyword rankings, and roll out monthly content upgrades to maintain your market moat.
          </p>
          <div class="inline-flex items-center gap-2 text-xs font-semibold text-brand-deepTeal">
            <span class="w-1.5 h-1.5 rounded-full bg-brand-growthGreen"></span>
            Deliverable: Monthly Commercial RFQ Pipeline Report
          </div>
        </div>

      </div>

    </div>
  </div>
</section>

{{-- ==========================================
     SECTION 06 — CORE VALUES & ETHICS
=========================================== --}}
<section class="py-24 bg-[#F4F7F5] border-t border-gray-200/80">
  <div class="max-w-[1200px] mx-auto px-6">
    
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-14 items-center">
      
      <!-- Visual & Intro Column (Left) -->
      <div class="lg:col-span-5 flex flex-col justify-between">
        <div>
          <span class="inline-block text-xs uppercase tracking-widest font-bold text-brand-growthGreen mb-3">How We Operate</span>
          <h2 class="font-display font-extrabold text-3xl sm:text-4xl text-brand-midnightNavy tracking-tight leading-tight mb-4">
            Pragmatic Standards for Serious Enterprises
          </h2>
          <p class="text-base text-brand-slateGrey leading-relaxed mb-8">
            We respect our clients' time and capital. That means direct communication, zero vanity metrics, and clean engineering designed for long-term scalability.
          </p>
        </div>

        <!-- High-Impact Technical Team Visual Card -->
        <div class="relative rounded-3xl overflow-hidden shadow-xl border border-gray-200/80 bg-[#07191D] group img-zoom-container">
          <img src="https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=1000&q=80" alt="Rise O Solution Technical Engineering Team" class="w-full h-72 sm:h-80 object-cover img-zoom transition-transform duration-700 group-hover:scale-105">
          <div class="absolute inset-0 bg-gradient-to-t from-[#07191D]/90 via-[#07191D]/35 to-transparent"></div>
          
          <!-- Top Tag -->
          <div class="absolute top-4 left-4">
            <span class="inline-flex items-center gap-1.5 bg-[#07191D]/80 backdrop-blur-md border border-white/15 px-3 py-1 rounded-full text-[11px] font-bold text-brand-limeGreen">
              <span class="w-1.5 h-1.5 rounded-full bg-brand-limeGreen"></span>
              Engineering Integrity
            </span>
          </div>

          <!-- Bottom Glass Ribbon -->
          <div class="absolute bottom-4 left-4 right-4 p-3.5 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 text-white flex items-center justify-between text-xs">
            <span class="font-semibold text-white">Sub-Second Delivery</span>
            <span class="text-brand-limeGreen font-bold">&check; 100% Client IP Ownership</span>
          </div>
        </div>
      </div>

      <!-- 3 Strategic Standards Cards (Right) -->
      <div class="lg:col-span-7 space-y-5">
        
        <div class="bg-white rounded-3xl p-6 sm:p-7 border border-gray-200/80 shadow-sm hover:shadow-lg hover:border-brand-growthGreen/50 transition-all flex items-start gap-5">
          <div class="w-12 h-12 rounded-2xl bg-brand-deepTeal/10 text-brand-deepTeal flex items-center justify-center font-bold shrink-0 mt-0.5">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
          </div>
          <div>
            <h3 class="font-display font-bold text-xl text-brand-midnightNavy mb-1.5">100% Code &amp; Data Ownership</h3>
            <p class="text-xs sm:text-sm text-brand-slateGrey leading-relaxed">
              You retain complete legal ownership of your source code, database architectures, and client inquiries. No proprietary page builder locks, hidden licensing fees, or hosting restrictions.
            </p>
          </div>
        </div>

        <!-- Card 2 -->
        <div class="bg-white rounded-3xl p-6 sm:p-7 border border-gray-200/80 shadow-sm hover:shadow-lg hover:border-brand-growthGreen/50 transition-all flex items-start gap-5">
          <div class="w-12 h-12 rounded-2xl bg-brand-growthGreen/10 text-brand-growthGreen flex items-center justify-center font-bold shrink-0 mt-0.5">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
          </div>
          <div>
            <h3 class="font-display font-bold text-xl text-brand-midnightNavy mb-1.5">Clean Code, Zero Bloat</h3>
            <p class="text-xs sm:text-sm text-brand-slateGrey leading-relaxed">
              We refuse to use bloated themes that slow down browsing speeds or introduce security vulnerabilities. Every stylesheet, database query, and script is handcrafted for enterprise reliability.
            </p>
          </div>
        </div>

              <!-- Card 3 -->
        <div class="bg-white rounded-3xl p-6 sm:p-7 border border-gray-200/80 shadow-sm hover:shadow-lg hover:border-brand-growthGreen/50 transition-all flex items-start gap-5">
          <div class="w-12 h-12 rounded-2xl bg-[#070b0c]/10 text-brand-midnightNavy flex items-center justify-center font-bold shrink-0 mt-0.5">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
          </div>
          <div>
            <h3 class="font-display font-bold text-xl text-brand-midnightNavy mb-1.5">Honest Commercial Reporting</h3>
            <p class="text-xs sm:text-sm text-brand-slateGrey leading-relaxed">
              We report on metrics that actually impact your balance sheet: high-intent keyword ranking, quotation request volume, and pipeline conversion rates.
            </p>
          </div>
        </div>

      </div>

    </div>
  </div>
</section>

{{-- ==========================================
     SECTION 07 — CORE SECTOR FOCUS (Premium Industrial Bento)
=========================================== --}}
<section class="py-24 bg-white border-t border-gray-100">
  <div class="max-w-[1200px] mx-auto px-6">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-14">
      <div class="max-w-2xl">
        <span class="inline-block text-xs uppercase tracking-widest font-bold text-brand-growthGreen mb-3">Sector Expertise</span>
        <h2 class="font-display font-extrabold text-3xl sm:text-4xl text-brand-midnightNavy tracking-tight leading-tight mb-3">
          Specialized for Core Industrial Verticals
        </h2>
        <p class="text-base text-brand-slateGrey leading-relaxed">
          Each industrial domain operates on distinct buyer workflows, certifications, and technical standards. Here are the core sectors we accelerate:
        </p>
      </div>
      <a href="{{ route('industries.index') }}" class="inline-flex items-center gap-2 bg-[#F4F7F5] hover:bg-brand-midnightNavy text-brand-midnightNavy hover:text-white border border-gray-200 font-bold text-xs uppercase tracking-wider px-6 py-3 rounded-full transition-all shrink-0">
        <span>View All Industries</span>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
      </a>
    </div>

    <!-- 6 Rich Industrial Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      
      <!-- Sector 1 -->
      <a href="{{ route('industries.show', 'manufacturing-industrial') }}" class="group bg-[#0B1E22] rounded-3xl p-8 border border-white/10 hover:border-brand-growthGreen/50 shadow-md hover:shadow-2xl transition-all duration-300 flex flex-col justify-between">
        <div>
          <div class="w-12 h-12 rounded-2xl bg-white/5 border border-white/10 text-brand-limeGreen flex items-center justify-center font-bold mb-6 group-hover:scale-110 transition-transform">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
          </div>
          <span class="text-[11px] font-bold uppercase tracking-wider text-brand-limeGreen block mb-1">Sector 01</span>
          <h3 class="font-display font-bold text-xl text-white mb-2 group-hover:text-brand-limeGreen transition-colors">Heavy Machinery &amp; Equipment</h3>
          <p class="text-xs sm:text-sm text-gray-300 leading-relaxed mb-6">
            Turnkey plants, hydraulic presses, packaging lines, and industrial processing equipment targeting procurement committees.
          </p>
        </div>
        <div class="pt-4 border-t border-white/10 flex items-center justify-between text-xs font-semibold text-gray-400 group-hover:text-white transition-colors">
          <span>OEM RFQ Systems</span>
          <span class="text-brand-limeGreen">&rarr;</span>
        </div>
      </a>

      <!-- Sector 2 -->
      <a href="{{ route('industries.show', 'engineering-machinery') }}" class="group bg-[#0B1E22] rounded-3xl p-8 border border-white/10 hover:border-brand-growthGreen/50 shadow-md hover:shadow-2xl transition-all duration-300 flex flex-col justify-between">
        <div>
          <div class="w-12 h-12 rounded-2xl bg-white/5 border border-white/10 text-brand-limeGreen flex items-center justify-center font-bold mb-6 group-hover:scale-110 transition-transform">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
          </div>
          <span class="text-[11px] font-bold uppercase tracking-wider text-brand-limeGreen block mb-1">Sector 02</span>
          <h3 class="font-display font-bold text-xl text-white mb-2 group-hover:text-brand-limeGreen transition-colors">Precision CNC &amp; Components</h3>
          <p class="text-xs sm:text-sm text-gray-300 leading-relaxed mb-6">
            5-axis milling, micro-machining, gears, valves, and precision turned parts requiring micron-level specification display.
          </p>
        </div>
        <div class="pt-4 border-t border-white/10 flex items-center justify-between text-xs font-semibold text-gray-400 group-hover:text-white transition-colors">
          <span>DIN/ISO Spec Search</span>
          <span class="text-brand-limeGreen">&rarr;</span>
        </div>
      </a>

      <!-- Sector 3 -->
      <a href="{{ route('industries.show', 'steel-metal') }}" class="group bg-[#0B1E22] rounded-3xl p-8 border border-white/10 hover:border-brand-growthGreen/50 shadow-md hover:shadow-2xl transition-all duration-300 flex flex-col justify-between">
        <div>
          <div class="w-12 h-12 rounded-2xl bg-white/5 border border-white/10 text-brand-limeGreen flex items-center justify-center font-bold mb-6 group-hover:scale-110 transition-transform">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
          </div>
          <span class="text-[11px] font-bold uppercase tracking-wider text-brand-limeGreen block mb-1">Sector 03</span>
          <h3 class="font-display font-bold text-xl text-white mb-2 group-hover:text-brand-limeGreen transition-colors">Steel, Metals &amp; Fabrication</h3>
          <p class="text-xs sm:text-sm text-gray-300 leading-relaxed mb-6">
            Structural steel, specialized alloys (SS316, Inconel, Hastelloy), pipe fittings, and heavy sheet metal fabrication.
          </p>
        </div>
        <div class="pt-4 border-t border-white/10 flex items-center justify-between text-xs font-semibold text-gray-400 group-hover:text-white transition-colors">
          <span>Global Export Portals</span>
          <span class="text-brand-limeGreen">&rarr;</span>
        </div>
      </a>

      <!-- Sector 4 -->
      <a href="{{ route('industries.show', 'automotive') }}" class="group bg-[#0B1E22] rounded-3xl p-8 border border-white/10 hover:border-brand-growthGreen/50 shadow-md hover:shadow-2xl transition-all duration-300 flex flex-col justify-between">
        <div>
          <div class="w-12 h-12 rounded-2xl bg-white/5 border border-white/10 text-brand-limeGreen flex items-center justify-center font-bold mb-6 group-hover:scale-110 transition-transform">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
          </div>
          <span class="text-[11px] font-bold uppercase tracking-wider text-brand-limeGreen block mb-1">Sector 04</span>
          <h3 class="font-display font-bold text-xl text-white mb-2 group-hover:text-brand-limeGreen transition-colors">Automotive &amp; Ancillaries</h3>
          <p class="text-xs sm:text-sm text-gray-300 leading-relaxed mb-6">
            Tier-1/Tier-2 auto components, stamping assemblies, forgings, and casting solutions catering to global OEMs.
          </p>
        </div>
        <div class="pt-4 border-t border-white/10 flex items-center justify-between text-xs font-semibold text-gray-400 group-hover:text-white transition-colors">
          <span>Tier-1 Supplier Credibility</span>
          <span class="text-brand-limeGreen">&rarr;</span>
        </div>
      </a>

      <!-- Sector 5 -->
      <a href="{{ route('industries.show', 'chemical-pharma') }}" class="group bg-[#0B1E22] rounded-3xl p-8 border border-white/10 hover:border-brand-growthGreen/50 shadow-md hover:shadow-2xl transition-all duration-300 flex flex-col justify-between">
        <div>
          <div class="w-12 h-12 rounded-2xl bg-white/5 border border-white/10 text-brand-limeGreen flex items-center justify-center font-bold mb-6 group-hover:scale-110 transition-transform">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
          </div>
          <span class="text-[11px] font-bold uppercase tracking-wider text-brand-limeGreen block mb-1">Sector 05</span>
          <h3 class="font-display font-bold text-xl text-white mb-2 group-hover:text-brand-limeGreen transition-colors">Chemical &amp; Process Equipment</h3>
          <p class="text-xs sm:text-sm text-gray-300 leading-relaxed mb-6">
            Reactors, distillation columns, glass-lined vessels, and filtration units requiring verified regulatory standards.
          </p>
        </div>
        <div class="pt-4 border-t border-white/10 flex items-center justify-between text-xs font-semibold text-gray-400 group-hover:text-white transition-colors">
          <span>Compliance &amp; Specs</span>
          <span class="text-brand-limeGreen">&rarr;</span>
        </div>
      </a>

      <!-- Sector 6 -->
      <a href="{{ route('industries.show', 'electrical-automation') }}" class="group bg-[#0B1E22] rounded-3xl p-8 border border-white/10 hover:border-brand-growthGreen/50 shadow-md hover:shadow-2xl transition-all duration-300 flex flex-col justify-between">
        <div>
          <div class="w-12 h-12 rounded-2xl bg-white/5 border border-white/10 text-brand-limeGreen flex items-center justify-center font-bold mb-6 group-hover:scale-110 transition-transform">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
          </div>
          <span class="text-[11px] font-bold uppercase tracking-wider text-brand-limeGreen block mb-1">Sector 06</span>
          <h3 class="font-display font-bold text-xl text-white mb-2 group-hover:text-brand-limeGreen transition-colors">Electrical &amp; Industrial Automation</h3>
          <p class="text-xs sm:text-sm text-gray-300 leading-relaxed mb-6">
            Control panels, PLCs, switchgear, SCADA integrations, and industrial power distribution systems.
          </p>
        </div>
        <div class="pt-4 border-t border-white/10 flex items-center justify-between text-xs font-semibold text-gray-400 group-hover:text-white transition-colors">
          <span>Systems Integration</span>
          <span class="text-brand-limeGreen">&rarr;</span>
        </div>
      </a>

    </div>
  </div>
</section>

{{-- ==========================================
     SECTION 08 — FINAL STRATEGIC CTA
=========================================== --}}
<section class="py-24 bg-[#07191D] relative overflow-hidden text-center text-white">
  <!-- Glowing ambient orb -->
  <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-brand-deepTeal/20 rounded-full blur-[140px] pointer-events-none"></div>

  <div class="max-w-[850px] mx-auto px-6 relative z-10">
    <span class="inline-flex items-center gap-2 bg-brand-growthGreen/20 border border-brand-growthGreen/40 rounded-full px-4 py-1.5 text-xs font-bold text-brand-limeGreen uppercase tracking-wider mb-6">
      Let's Connect
    </span>

    <h2 class="font-display font-extrabold text-3xl sm:text-4xl md:text-5xl text-white tracking-tight leading-[1.18] mb-6">
      Ready to Scale Your Inbound B2B Pipeline?
    </h2>

    <p class="text-base sm:text-lg text-gray-300 max-w-2xl mx-auto leading-relaxed mb-10">
      Speak directly with our senior strategy team in Vadodara. We'll examine your current web architecture, audit commercial search demand in your sector, and provide a clear execution roadmap.
    </p>

    <div class="flex flex-wrap items-center justify-center gap-4 mb-8">
      <a href="{{ route('contact.index') }}" class="inline-flex items-center gap-2 bg-[#198f84] hover:bg-[#157a71] text-white text-sm sm:text-base font-bold pl-7 pr-3 py-3.5 rounded-full transition-all duration-300 group shadow-lg hover:shadow-[0_0_25px_rgba(25,143,132,0.4)]">
        <span>Schedule Discovery Call</span>
        <div class="bg-[#2ebcb0] w-8 h-8 rounded-full flex items-center justify-center">
          <svg class="w-4 h-4 transform group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
        </div>
      </a>
      <a href="{{ route('services.index') }}" class="inline-flex items-center gap-2 bg-white/5 hover:bg-white/10 text-white border border-white/15 text-sm sm:text-base font-semibold px-7 py-4 rounded-full transition-all">
        <span>Explore All Services</span>
      </a>
    </div>

    <p class="text-xs text-gray-400">
      We reply within 24 business hours. No aggressive sales pitches — just practical, engineering-first strategic feedback.
    </p>
  </div>
</section>
@endsection
