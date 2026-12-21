@extends('layouts.frontend', [
  'metaTitle' => 'B2B SEO & Digital Growth Services | Rise O Solution',
  'metaDescription' => 'Comprehensive technical SEO, on-page optimization, off-page authority building, and website development engineered for manufacturing and B2B enterprises.'
])

@section('content')

{{-- ==========================================
     SECTION 02 — HERO SECTION
=========================================== --}}
<section class="relative bg-[#070b0c] pt-28 pb-16 sm:pt-36 sm:pb-24 md:pt-44 md:pb-28 border-b border-white/10 overflow-hidden z-10">
  <!-- Hero Background Image (Exact Artwork Match) -->
  <div class="absolute inset-0 bg-cover bg-center bg-no-repeat pointer-events-none -z-10" style="background-image: url('{{ asset('assets/images/hero-bg.jpg') }}');"></div>
  <div class="absolute inset-0 bg-gradient-to-b from-[#070b0c]/60 via-[#070b0c]/40 to-[#070b0c] pointer-events-none -z-10"></div>
  <div class="absolute inset-x-0 bottom-0 h-36 bg-gradient-to-t from-[#070b0c] via-[#070b0c]/80 to-transparent pointer-events-none -z-10"></div>

  <!-- Ambient Radial Light Beams -->
  <div class="absolute top-0 right-1/4 w-[450px] h-[450px] bg-brand-deepTeal/25 rounded-full blur-[140px] pointer-events-none -z-10"></div>
  <div class="absolute bottom-0 left-1/4 w-[450px] h-[450px] bg-brand-growthGreen/20 rounded-full blur-[140px] pointer-events-none -z-10"></div>

  <div class="max-w-[1240px] mx-auto px-4 sm:px-6 relative z-20 text-center flex flex-col items-center">
    <!-- Category Pill Badge -->
    <div class="inline-flex items-center gap-2 bg-[#111718] border border-white/10 rounded-full px-4 py-1.5 text-xs font-semibold text-brand-limeGreen mb-6 shadow-sm">
      <span class="w-2 h-2 rounded-full bg-brand-limeGreen animate-pulse"></span>
      <span>B2B DIGITAL GROWTH &amp; SEO EXCELLENCE</span>
    </div>

    <!-- Giant Headline -->
    <h1 class="font-display font-extrabold text-3xl xs:text-4xl sm:text-5xl md:text-6xl lg:text-[62px] text-white tracking-tight leading-[1.18] sm:leading-[1.14] mb-5 sm:mb-6 max-w-4xl">
      Transform Your Search Visibility Into High-Value <span class="text-gradient">B2B Contracts.</span>
    </h1>

    <!-- Strategic Subheading -->
    <p class="text-sm sm:text-base md:text-lg text-gray-300 max-w-3xl leading-relaxed mb-8 sm:mb-10 px-2">
      Precision technical SEO, authoritative link equity, and on-page content architectures engineered specifically for manufacturing, industrial machinery, and B2B enterprises across India and global markets.
    </p>

    <!-- Hero CTA Buttons -->
    <div class="flex flex-col sm:flex-row items-center justify-center gap-3.5 sm:gap-4 w-full sm:w-auto px-4 sm:px-0">
      <a href="#audit" class="w-full sm:w-auto bg-white hover:bg-gray-100 text-black text-sm font-bold px-8 py-4 rounded-full text-center transition-all shadow-lg shadow-white/10 hover:shadow-xl">
        Get A Free SEO Audit
      </a>
      <a href="#solutions" class="w-full sm:w-auto bg-white/5 hover:bg-white/10 border border-white/15 text-white font-semibold text-sm px-8 py-4 rounded-full transition-colors flex items-center justify-center gap-2">
        <span>Explore Solutions</span>
        <svg class="w-4 h-4 text-brand-limeGreen" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
      </a>
    </div>

    <!-- Trust Badges Strip -->
    <div class="mt-12 sm:mt-16 flex flex-wrap items-center justify-center gap-6 sm:gap-10 text-xs sm:text-sm font-semibold text-gray-400">
      <div class="flex items-center gap-2">
        <svg class="w-4 h-4 text-brand-limeGreen" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
        <span>100% White-Hat Google Practices</span>
      </div>
      <div class="flex items-center gap-2">
        <svg class="w-4 h-4 text-brand-limeGreen" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
        <span>Engineered for B2B &amp; OEMs</span>
      </div>
      <div class="flex items-center gap-2">
        <svg class="w-4 h-4 text-brand-limeGreen" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
        <span>Zero-Bloat Performance Architecture</span>
      </div>
    </div>
  </div>
</section>


{{-- ==========================================
     SECTION 03 — SERVICES OVERVIEW
=========================================== --}}
<section class="py-16 sm:py-24 bg-white text-brand-midnightNavy">
  <div class="max-w-[1240px] mx-auto px-4 sm:px-6">
    <div class="text-center max-w-3xl mx-auto mb-12 sm:mb-16">
      <span class="text-xs font-bold uppercase tracking-widest text-brand-growthGreen block mb-2">SERVICES OVERVIEW</span>
      <h2 class="font-display font-extrabold text-2xl sm:text-3xl md:text-4xl text-brand-midnightNavy tracking-tight leading-tight mb-4">
        Integrated Digital Growth Capabilities for Modern Industry
      </h2>
      <p class="text-sm sm:text-base text-brand-slateGrey leading-relaxed">
        We don't deliver disconnected tactical checklists. We design cohesive organic growth ecosystems that capture high-intent procurement searches and turn visitors into multimillion-rupee commercial orders.
      </p>
    </div>

    <!-- 4 Capabilities Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
      <!-- 1. Search Engine Optimization -->
      <div class="p-6 sm:p-8 rounded-2xl bg-[#F4F7F5] border border-gray-200/80 hover:border-brand-growthGreen transition-all duration-300 hover:shadow-lg flex flex-col justify-between">
        <div>
          <div class="w-12 h-12 rounded-xl bg-brand-growthGreen/15 text-brand-growthGreen flex items-center justify-center font-bold text-xl mb-5">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
          </div>
          <h3 class="font-display font-bold text-lg text-brand-midnightNavy mb-2">Technical B2B SEO</h3>
          <p class="text-xs sm:text-sm text-brand-slateGrey leading-relaxed mb-4">
            Dominating technical, specification, and procurement search queries that industrial buyers use when evaluating tier-1 suppliers.
          </p>
        </div>
        <ul class="text-xs space-y-1.5 text-gray-600 font-medium pt-4 border-t border-gray-200/60">
          <li class="flex items-center gap-2"><span class="text-brand-growthGreen font-bold">&check;</span> Schema &amp; Spec Architecture</li>
          <li class="flex items-center gap-2"><span class="text-brand-growthGreen font-bold">&check;</span> High-DR Backlink Moats</li>
        </ul>
      </div>

      <!-- 2. Website Development -->
      <div class="p-6 sm:p-8 rounded-2xl bg-[#F4F7F5] border border-gray-200/80 hover:border-brand-growthGreen transition-all duration-300 hover:shadow-lg flex flex-col justify-between">
        <div>
          <div class="w-12 h-12 rounded-xl bg-brand-deepTeal/15 text-brand-deepTeal flex items-center justify-center font-bold text-xl mb-5">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
          </div>
          <h3 class="font-display font-bold text-lg text-brand-midnightNavy mb-2">Website Development</h3>
          <p class="text-xs sm:text-sm text-brand-slateGrey leading-relaxed mb-4">
            Custom, sub-second corporate web applications engineered on modern frameworks to maximize crawlability and RFQ conversions.
          </p>
        </div>
        <ul class="text-xs space-y-1.5 text-gray-600 font-medium pt-4 border-t border-gray-200/60">
          <li class="flex items-center gap-2"><span class="text-brand-growthGreen font-bold">&check;</span> 90+ Core Web Vitals Score</li>
          <li class="flex items-center gap-2"><span class="text-brand-growthGreen font-bold">&check;</span> High-Converting RFQ Flows</li>
        </ul>
      </div>

      <!-- 3. Brand Strategy -->
      <div class="p-6 sm:p-8 rounded-2xl bg-[#F4F7F5] border border-gray-200/80 hover:border-brand-growthGreen transition-all duration-300 hover:shadow-lg flex flex-col justify-between">
        <div>
          <div class="w-12 h-12 rounded-xl bg-[#e67026]/15 text-[#e67026] flex items-center justify-center font-bold text-xl mb-5">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
          </div>
          <h3 class="font-display font-bold text-lg text-brand-midnightNavy mb-2">Brand Positioning</h3>
          <p class="text-xs sm:text-sm text-brand-slateGrey leading-relaxed mb-4">
            Repositioning manufacturing enterprises from price-sensitive commodity vendors into trusted, premium engineering leaders.
          </p>
        </div>
        <ul class="text-xs space-y-1.5 text-gray-600 font-medium pt-4 border-t border-gray-200/60">
          <li class="flex items-center gap-2"><span class="text-brand-growthGreen font-bold">&check;</span> Corporate Identity &amp; Voice</li>
          <li class="flex items-center gap-2"><span class="text-brand-growthGreen font-bold">&check;</span> Commercial Sales Collateral</li>
        </ul>
      </div>

      <!-- 4. Performance Marketing -->
      <div class="p-6 sm:p-8 rounded-2xl bg-[#F4F7F5] border border-gray-200/80 hover:border-brand-growthGreen transition-all duration-300 hover:shadow-lg flex flex-col justify-between">
        <div>
          <div class="w-12 h-12 rounded-xl bg-[#2563eb]/15 text-[#2563eb] flex items-center justify-center font-bold text-xl mb-5">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
          </div>
          <h3 class="font-display font-bold text-lg text-brand-midnightNavy mb-2">Lead Generation</h3>
          <p class="text-xs sm:text-sm text-brand-slateGrey leading-relaxed mb-4">
            Targeted Google Ads, LinkedIn Account-Based Marketing (ABM), and multi-touch re-engagement for industrial procurement officers.
          </p>
        </div>
        <ul class="text-xs space-y-1.5 text-gray-600 font-medium pt-4 border-t border-gray-200/60">
          <li class="flex items-center gap-2"><span class="text-brand-growthGreen font-bold">&check;</span> Precision Account Targeting</li>
          <li class="flex items-center gap-2"><span class="text-brand-growthGreen font-bold">&check;</span> Granular RFQ Cost Attribution</li>
        </ul>
      </div>
    </div>

    <!-- Impact Numbers -->
    <div class="mt-12 sm:mt-16 p-6 sm:p-8 rounded-2xl bg-[#111718] text-white grid grid-cols-2 lg:grid-cols-4 gap-6 text-center">
      <div>
        <div class="font-display font-extrabold text-3xl sm:text-4xl text-brand-limeGreen mb-1">+320%</div>
        <div class="text-xs text-gray-400 font-semibold uppercase tracking-wider">Organic Inquiries</div>
      </div>
      <div>
        <div class="font-display font-extrabold text-3xl sm:text-4xl text-white mb-1">Top 3</div>
        <div class="text-xs text-gray-400 font-semibold uppercase tracking-wider">Commercial Query Rankings</div>
      </div>
      <div>
        <div class="font-display font-extrabold text-3xl sm:text-4xl text-brand-limeGreen mb-1">4.8x</div>
        <div class="text-xs text-gray-400 font-semibold uppercase tracking-wider">Qualified RFQ Velocity</div>
      </div>
      <div>
        <div class="font-display font-extrabold text-3xl sm:text-4xl text-white mb-1">&lt;0.8s</div>
        <div class="text-xs text-gray-400 font-semibold uppercase tracking-wider">Core Web Vitals Speed</div>
      </div>
    </div>
  </div>
</section>


{{-- ==========================================
     SECTION 04 — OUR SOLUTIONS (ON-PAGE, OFF-PAGE, TECHNICAL & LOCAL SEO)
=========================================== --}}
<section id="solutions" class="py-16 sm:py-24 bg-[#070b0c] text-white border-t border-b border-white/10 relative overflow-hidden">
  <div class="absolute top-1/3 left-0 w-96 h-96 bg-brand-deepTeal/15 rounded-full blur-[140px] pointer-events-none"></div>
  <div class="absolute bottom-1/4 right-0 w-96 h-96 bg-brand-growthGreen/10 rounded-full blur-[140px] pointer-events-none"></div>

  <div class="max-w-[1240px] mx-auto px-4 sm:px-6 relative z-10">
    <div class="text-center max-w-3xl mx-auto mb-12 sm:mb-16">
      <span class="text-xs font-bold uppercase tracking-widest text-brand-limeGreen block mb-2">OUR SOLUTIONS</span>
      <h2 class="font-display font-extrabold text-2xl sm:text-3xl md:text-4xl text-white tracking-tight leading-tight mb-4">
        The Four Pillars of High-ROI Industrial Search
      </h2>
      <p class="text-sm sm:text-base text-gray-400 leading-relaxed">
        B2B search algorithms require specialized technical rigor. We deploy four distinct disciplines to establish unshakeable authority in your sector.
      </p>
    </div>

    <!-- 4 Pillars 2x2 Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8">
      
      <!-- 1. On-Page SEO -->
      <div class="p-8 sm:p-10 rounded-3xl bg-[#101416] border border-white/10 hover:border-brand-growthGreen/60 transition-all duration-300">
        <div class="flex items-center justify-between mb-6">
          <span class="text-xs font-mono font-bold text-brand-limeGreen tracking-widest uppercase">PILLAR 01</span>
          <div class="w-10 h-10 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-brand-limeGreen">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
          </div>
        </div>
        <h3 class="font-display font-bold text-xl sm:text-2xl text-white mb-3">On-Page SEO &amp; Semantic Content</h3>
        <p class="text-sm text-gray-400 leading-relaxed mb-6">
          Aligning every page with technical buyer intent, machine specifications, and commercial procurement phrases rather than consumer keywords.
        </p>
        <ul class="space-y-3 text-xs sm:text-sm text-gray-300">
          <li class="flex items-start gap-2.5">
            <span class="w-5 h-5 rounded-full bg-brand-growthGreen/20 text-brand-limeGreen flex items-center justify-center text-xs shrink-0 font-bold mt-0.5">&check;</span>
            <span>Technical keyword architecture mapped to OEM, RFQ, and supplier search intent.</span>
          </li>
          <li class="flex items-start gap-2.5">
            <span class="w-5 h-5 rounded-full bg-brand-growthGreen/20 text-brand-limeGreen flex items-center justify-center text-xs shrink-0 font-bold mt-0.5">&check;</span>
            <span>Granular specification tables, downloadable CAD/PDF sheets, and industry schema.</span>
          </li>
          <li class="flex items-start gap-2.5">
            <span class="w-5 h-5 rounded-full bg-brand-growthGreen/20 text-brand-limeGreen flex items-center justify-center text-xs shrink-0 font-bold mt-0.5">&check;</span>
            <span>Strict heading hierarchy (`H1`–`H4`) and deep internal link siloing.</span>
          </li>
          <li class="flex items-start gap-2.5">
            <span class="w-5 h-5 rounded-full bg-brand-growthGreen/20 text-brand-limeGreen flex items-center justify-center text-xs shrink-0 font-bold mt-0.5">&check;</span>
            <span>Structured Data JSON-LD (Product, Organization, BreadcrumbList, FAQPage).</span>
          </li>
        </ul>
      </div>

      <!-- 2. Off-Page SEO -->
      <div class="p-8 sm:p-10 rounded-3xl bg-[#101416] border border-white/10 hover:border-brand-growthGreen/60 transition-all duration-300">
        <div class="flex items-center justify-between mb-6">
          <span class="text-xs font-mono font-bold text-brand-limeGreen tracking-widest uppercase">PILLAR 02</span>
          <div class="w-10 h-10 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-brand-limeGreen">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
          </div>
        </div>
        <h3 class="font-display font-bold text-xl sm:text-2xl text-white mb-3">Off-Page SEO &amp; Domain Authority</h3>
        <p class="text-sm text-gray-400 leading-relaxed mb-6">
          Acquiring high-authority editorial backlinks from manufacturing journals, engineering portals, and trade directories that search engines respect.
        </p>
        <ul class="space-y-3 text-xs sm:text-sm text-gray-300">
          <li class="flex items-start gap-2.5">
            <span class="w-5 h-5 rounded-full bg-brand-growthGreen/20 text-brand-limeGreen flex items-center justify-center text-xs shrink-0 font-bold mt-0.5">&check;</span>
            <span>Placements in verified manufacturing registries, trade directories, and export portals.</span>
          </li>
          <li class="flex items-start gap-2.5">
            <span class="w-5 h-5 rounded-full bg-brand-growthGreen/20 text-brand-limeGreen flex items-center justify-center text-xs shrink-0 font-bold mt-0.5">&check;</span>
            <span>B2B Digital PR and engineering thought leadership articles that build genuine industry weight.</span>
          </li>
          <li class="flex items-start gap-2.5">
            <span class="w-5 h-5 rounded-full bg-brand-growthGreen/20 text-brand-limeGreen flex items-center justify-center text-xs shrink-0 font-bold mt-0.5">&check;</span>
            <span>Competitor link-gap exploitation to capture high-value backlink referrals.</span>
          </li>
          <li class="flex items-start gap-2.5">
            <span class="w-5 h-5 rounded-full bg-brand-growthGreen/20 text-brand-limeGreen flex items-center justify-center text-xs shrink-0 font-bold mt-0.5">&check;</span>
            <span>100% white-hat link acquisition ensuring permanent protection against Google algorithm shifts.</span>
          </li>
        </ul>
      </div>

      <!-- 3. Technical SEO -->
      <div class="p-8 sm:p-10 rounded-3xl bg-[#101416] border border-white/10 hover:border-brand-growthGreen/60 transition-all duration-300">
        <div class="flex items-center justify-between mb-6">
          <span class="text-xs font-mono font-bold text-brand-limeGreen tracking-widest uppercase">PILLAR 03</span>
          <div class="w-10 h-10 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-brand-limeGreen">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
          </div>
        </div>
        <h3 class="font-display font-bold text-xl sm:text-2xl text-white mb-3">Technical SEO &amp; Core Web Vitals</h3>
        <p class="text-sm text-gray-400 leading-relaxed mb-6">
          Clean server-side architecture, instant load speeds, and crawl budget optimization that guarantee flawless Googlebot indexation.
        </p>
        <ul class="space-y-3 text-xs sm:text-sm text-gray-300">
          <li class="flex items-start gap-2.5">
            <span class="w-5 h-5 rounded-full bg-brand-growthGreen/20 text-brand-limeGreen flex items-center justify-center text-xs shrink-0 font-bold mt-0.5">&check;</span>
            <span>Sub-second page loading speed achieving green scores across all Core Web Vitals.</span>
          </li>
          <li class="flex items-start gap-2.5">
            <span class="w-5 h-5 rounded-full bg-brand-growthGreen/20 text-brand-limeGreen flex items-center justify-center text-xs shrink-0 font-bold mt-0.5">&check;</span>
            <span>Dynamic XML sitemaps with automatic priority weights and canonical tag enforcement.</span>
          </li>
          <li class="flex items-start gap-2.5">
            <span class="w-5 h-5 rounded-full bg-brand-growthGreen/20 text-brand-limeGreen flex items-center justify-center text-xs shrink-0 font-bold mt-0.5">&check;</span>
            <span>Elimination of redirect chains, 404 dead-ends, and unindexed JavaScript hurdles.</span>
          </li>
          <li class="flex items-start gap-2.5">
            <span class="w-5 h-5 rounded-full bg-brand-growthGreen/20 text-brand-limeGreen flex items-center justify-center text-xs shrink-0 font-bold mt-0.5">&check;</span>
            <span>Crawl-budget maximization ensuring fresh machine and product pages index instantly.</span>
          </li>
        </ul>
      </div>

      <!-- 4. Local & Regional SEO -->
      <div class="p-8 sm:p-10 rounded-3xl bg-[#101416] border border-white/10 hover:border-brand-growthGreen/60 transition-all duration-300">
        <div class="flex items-center justify-between mb-6">
          <span class="text-xs font-mono font-bold text-brand-limeGreen tracking-widest uppercase">PILLAR 04</span>
          <div class="w-10 h-10 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-brand-limeGreen">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
          </div>
        </div>
        <h3 class="font-display font-bold text-xl sm:text-2xl text-white mb-3">Local &amp; Regional Industrial SEO</h3>
        <p class="text-sm text-gray-400 leading-relaxed mb-6">
          Capturing localized OEM vendor searches and industrial cluster buyers searching across Ahmedabad, Pune, NCR, Bangalore, and export ports.
        </p>
        <ul class="space-y-3 text-xs sm:text-sm text-gray-300">
          <li class="flex items-start gap-2.5">
            <span class="w-5 h-5 rounded-full bg-brand-growthGreen/20 text-brand-limeGreen flex items-center justify-center text-xs shrink-0 font-bold mt-0.5">&check;</span>
            <span>Google Business Profile optimization tuned for factory locations and OEM certifications.</span>
          </li>
          <li class="flex items-start gap-2.5">
            <span class="w-5 h-5 rounded-full bg-brand-growthGreen/20 text-brand-limeGreen flex items-center justify-center text-xs shrink-0 font-bold mt-0.5">&check;</span>
            <span>Consistent Name, Address, and Phone (NAP) citations across national industrial directories.</span>
          </li>
          <li class="flex items-start gap-2.5">
            <span class="w-5 h-5 rounded-full bg-brand-growthGreen/20 text-brand-limeGreen flex items-center justify-center text-xs shrink-0 font-bold mt-0.5">&check;</span>
            <span>Dedicated regional landing pages targeting major manufacturing clusters and SEZs.</span>
          </li>
          <li class="flex items-start gap-2.5">
            <span class="w-5 h-5 rounded-full bg-brand-growthGreen/20 text-brand-limeGreen flex items-center justify-center text-xs shrink-0 font-bold mt-0.5">&check;</span>
            <span>Google Maps 3-Pack prominence for regional vendor searches like "CNC machining near me".</span>
          </li>
        </ul>
      </div>

    </div>
  </div>
</section>


{{-- ==========================================
     SECTION 05 — OUR PROCESS
=========================================== --}}
<section class="py-16 sm:py-24 bg-white text-brand-midnightNavy">
  <div class="max-w-[1240px] mx-auto px-4 sm:px-6">
    <div class="text-center max-w-3xl mx-auto mb-14 sm:mb-20">
      <span class="text-xs font-bold uppercase tracking-widest text-brand-growthGreen block mb-2">OUR PROCESS</span>
      <h2 class="font-display font-extrabold text-2xl sm:text-3xl md:text-4xl text-brand-midnightNavy tracking-tight leading-tight mb-4">
        The 5-Step RiseO Industrial SEO Roadmap
      </h2>
      <p class="text-sm sm:text-base text-brand-slateGrey leading-relaxed">
        A structured, disciplined engineering methodology designed to deliver compounding organic ranking growth and verified inbound commercial RFQs.
      </p>
    </div>

    <!-- 5 Process Steps Horizontal on lg, Vertical on mobile -->
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-6 relative">
      
      <!-- Step 1 -->
      <div class="p-6 rounded-2xl bg-[#F4F7F5] border border-gray-200/80 flex flex-col justify-between relative group hover:border-brand-growthGreen transition-colors">
        <div>
          <span class="font-display font-extrabold text-3xl sm:text-4xl text-brand-growthGreen/40 block mb-3 group-hover:text-brand-growthGreen transition-colors">01</span>
          <h3 class="font-display font-bold text-base sm:text-lg text-brand-midnightNavy mb-2">Audit &amp; Diagnostic</h3>
          <p class="text-xs sm:text-[13px] text-brand-slateGrey leading-relaxed">
            Exhaustive crawl of site architecture, indexation bottlenecks, speed roadblocks, and technical vulnerabilities.
          </p>
        </div>
      </div>

      <!-- Step 2 -->
      <div class="p-6 rounded-2xl bg-[#F4F7F5] border border-gray-200/80 flex flex-col justify-between relative group hover:border-brand-growthGreen transition-colors">
        <div>
          <span class="font-display font-extrabold text-3xl sm:text-4xl text-brand-growthGreen/40 block mb-3 group-hover:text-brand-growthGreen transition-colors">02</span>
          <h3 class="font-display font-bold text-base sm:text-lg text-brand-midnightNavy mb-2">Keyword Gap Analysis</h3>
          <p class="text-xs sm:text-[13px] text-brand-slateGrey leading-relaxed">
            Deconstructing what industrial procurement heads type into Google when searching for high-value suppliers.
          </p>
        </div>
      </div>

      <!-- Step 3 -->
      <div class="p-6 rounded-2xl bg-[#F4F7F5] border border-gray-200/80 flex flex-col justify-between relative group hover:border-brand-growthGreen transition-colors">
        <div>
          <span class="font-display font-extrabold text-3xl sm:text-4xl text-brand-growthGreen/40 block mb-3 group-hover:text-brand-growthGreen transition-colors">03</span>
          <h3 class="font-display font-bold text-base sm:text-lg text-brand-midnightNavy mb-2">On-Site Optimization</h3>
          <p class="text-xs sm:text-[13px] text-brand-slateGrey leading-relaxed">
            Restructuring product taxonomy, rewriting titles/descriptions, and deploying custom schema JSON-LD code.
          </p>
        </div>
      </div>

      <!-- Step 4 -->
      <div class="p-6 rounded-2xl bg-[#F4F7F5] border border-gray-200/80 flex flex-col justify-between relative group hover:border-brand-growthGreen transition-colors">
        <div>
          <span class="font-display font-extrabold text-3xl sm:text-4xl text-brand-growthGreen/40 block mb-3 group-hover:text-brand-growthGreen transition-colors">04</span>
          <h3 class="font-display font-bold text-base sm:text-lg text-brand-midnightNavy mb-2">Authority Building</h3>
          <p class="text-xs sm:text-[13px] text-brand-slateGrey leading-relaxed">
            Executing strategic digital PR and authoritative backlink placements in recognized engineering journals and trade portals.
          </p>
        </div>
      </div>

      <!-- Step 5 -->
      <div class="p-6 rounded-2xl bg-[#F4F7F5] border border-gray-200/80 flex flex-col justify-between relative group hover:border-brand-growthGreen transition-colors">
        <div>
          <span class="font-display font-extrabold text-3xl sm:text-4xl text-brand-growthGreen/40 block mb-3 group-hover:text-brand-growthGreen transition-colors">05</span>
          <h3 class="font-display font-bold text-base sm:text-lg text-brand-midnightNavy mb-2">Tracking &amp; ROI</h3>
          <p class="text-xs sm:text-[13px] text-brand-slateGrey leading-relaxed">
            Monthly reporting tracking rank movements, organic buyer sessions, phone inquiries, and verified RFQ submission pipeline.
          </p>
        </div>
      </div>

    </div>
  </div>
</section>


{{-- ==========================================
     SECTION 06 — BENEFITS OF SEO FOR YOUR BUSINESS
=========================================== --}}
<section class="py-16 sm:py-24 bg-[#F4F7F5] text-brand-midnightNavy">
  <div class="max-w-[1240px] mx-auto px-4 sm:px-6">
    <div class="text-center max-w-3xl mx-auto mb-14 sm:mb-18">
      <span class="text-xs font-bold uppercase tracking-widest text-brand-growthGreen block mb-2">BENEFITS OF SEO FOR YOUR BUSINESS</span>
      <h2 class="font-display font-extrabold text-2xl sm:text-3xl md:text-4xl text-brand-midnightNavy tracking-tight leading-tight mb-4">
        Why Industrial Leaders Treat Organic Search as an Asset
      </h2>
      <p class="text-sm sm:text-base text-brand-slateGrey leading-relaxed">
        Paid advertising ends the second you stop spending. Organic SEO builds an appreciating enterprise moat that continuously attracts tier-1 procurement contracts.
      </p>
    </div>

    <!-- Split Layout: High-Impact SEO Analytics Visual (Left) + 4 Value Cards (Right) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
      
      <!-- Visual Card (Left) -->
      <div class="lg:col-span-5 relative group">
        <div class="absolute -top-6 -left-6 w-48 h-48 bg-brand-growthGreen/20 rounded-full blur-[70px] pointer-events-none"></div>
        <div class="relative rounded-3xl overflow-hidden shadow-2xl border border-gray-200/80 bg-[#07191D] group-hover:shadow-brand-growthGreen/20 transition-all duration-500 img-zoom-container">
          <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1000&q=80" alt="Rise O Solution B2B Search Analytics and RFQ Growth" class="w-full h-[460px] object-cover img-zoom transition-transform duration-700 group-hover:scale-105">
          <div class="absolute inset-0 bg-gradient-to-t from-[#07191D]/90 via-[#07191D]/30 to-transparent"></div>
          
          <!-- Top Tag -->
          <div class="absolute top-5 left-5">
            <span class="inline-flex items-center gap-2 bg-[#07191D]/85 backdrop-blur-md border border-white/15 px-3.5 py-1.5 rounded-full text-xs font-bold text-brand-limeGreen shadow-sm">
              <span class="w-2 h-2 rounded-full bg-brand-limeGreen animate-pulse"></span>
              Asset-Class Organic Search
            </span>
          </div>

          <!-- Bottom Floating Glass Card -->
          <div class="absolute bottom-5 left-5 right-5 p-4 sm:p-5 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 text-white flex items-center justify-between gap-4">
            <div>
              <span class="text-[11px] font-bold uppercase tracking-wider text-brand-limeGreen block">Predictable Pipeline</span>
              <span class="text-xs sm:text-sm font-semibold text-white">Sub-Second B2B Shortlisting</span>
            </div>
            <div class="text-right shrink-0">
              <div class="text-[11px] text-gray-300 uppercase tracking-wider">Average Growth</div>
              <div class="text-xl font-extrabold font-display text-brand-limeGreen">+4.8x RFQs</div>
            </div>
          </div>
        </div>
      </div>

      <!-- 4 Value Proposition Cards (Right) -->
      <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-5 sm:gap-6">
        
        <!-- Card 1 -->
        <div class="p-6 sm:p-7 rounded-2xl bg-white border border-gray-200/80 shadow-sm hover:shadow-lg hover:border-brand-growthGreen/50 transition-all flex flex-col justify-between">
          <div>
            <div class="w-11 h-11 rounded-xl bg-brand-growthGreen/15 text-brand-growthGreen flex items-center justify-center font-bold text-lg mb-4">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h3 class="font-display font-bold text-base sm:text-lg text-brand-midnightNavy mb-2">High-Intent RFQ Shortlisting</h3>
            <p class="text-xs sm:text-sm text-brand-slateGrey leading-relaxed">
              When procurement heads search for industrial machinery OEMs, ranking on page 1 puts you directly on their supplier shortlist.
            </p>
          </div>
        </div>

        <!-- Card 2 -->
        <div class="p-6 sm:p-7 rounded-2xl bg-white border border-gray-200/80 shadow-sm hover:shadow-lg hover:border-brand-growthGreen/50 transition-all flex flex-col justify-between">
          <div>
            <div class="w-11 h-11 rounded-xl bg-brand-deepTeal/15 text-brand-deepTeal flex items-center justify-center font-bold text-lg mb-4">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            </div>
            <h3 class="font-display font-bold text-base sm:text-lg text-brand-midnightNavy mb-2">Lower Customer Acquisition Costs</h3>
            <p class="text-xs sm:text-sm text-brand-slateGrey leading-relaxed">
              Industrial Google Ads cost ₹150–₹500/click. Organic positions ensure continuous high-margin inquiries with zero extra ad spend.
            </p>
          </div>
        </div>

        <!-- Card 3 -->
        <div class="p-6 sm:p-7 rounded-2xl bg-white border border-gray-200/80 shadow-sm hover:shadow-lg hover:border-brand-growthGreen/50 transition-all flex flex-col justify-between">
          <div>
            <div class="w-11 h-11 rounded-xl bg-[#e67026]/15 text-[#e67026] flex items-center justify-center font-bold text-lg mb-4">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h3 class="font-display font-bold text-base sm:text-lg text-brand-midnightNavy mb-2">24/7 Global Export Pipeline</h3>
            <p class="text-xs sm:text-sm text-brand-slateGrey leading-relaxed">
              International procurement directors in Europe, USA, and Middle East vet Indian suppliers online before trade shows.
            </p>
          </div>
        </div>

        <!-- Card 4 -->
        <div class="p-6 sm:p-7 rounded-2xl bg-white border border-gray-200/80 shadow-sm hover:shadow-lg hover:border-brand-growthGreen/50 transition-all flex flex-col justify-between">
          <div>
            <div class="w-11 h-11 rounded-xl bg-[#7c3aed]/15 text-[#7c3aed] flex items-center justify-center font-bold text-lg mb-4">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            </div>
            <h3 class="font-display font-bold text-base sm:text-lg text-brand-midnightNavy mb-2">Unshakable Market Authority</h3>
            <p class="text-xs sm:text-sm text-brand-slateGrey leading-relaxed">
              Holding top organic ranks across dozens of critical queries establishes instant credibility with engineering consultants.
            </p>
          </div>
        </div>

      </div>

    </div>
  </div>
</section>


{{-- ==========================================
     SECTION 07 — MID-PAGE CTA BANNER
=========================================== --}}
<section class="py-14 sm:py-20 bg-gradient-to-r from-[#07191D] via-[#092B28] to-[#07191D] text-white border-t border-b border-white/10 relative overflow-hidden">
  <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-brand-growthGreen/20 via-transparent to-transparent pointer-events-none"></div>

  <div class="max-w-[1240px] mx-auto px-4 sm:px-6 relative z-10 text-center flex flex-col items-center">
    <span class="text-xs uppercase tracking-widest font-bold text-brand-limeGreen mb-3 block">GET ACCELERATED GROWTH</span>
    <h2 class="font-display font-extrabold text-2xl sm:text-3xl md:text-4xl text-white tracking-tight max-w-3xl mb-4 leading-tight">
      Ready to Turn Google into Your Most Productive Sales Channel?
    </h2>
    <p class="text-sm sm:text-base text-gray-300 max-w-2xl leading-relaxed mb-8 sm:mb-10">
      Request a confidential 30-minute search strategy audit with our senior technical marketing director. We'll show you exactly how many qualified inquiries your competitors are taking from you.
    </p>

    <div class="flex flex-col sm:flex-row items-center justify-center gap-3.5 sm:gap-4 w-full sm:w-auto">
      <a href="#audit" class="w-full sm:w-auto bg-gradient-growth hover:shadow-lg hover:shadow-brand-growthGreen/30 text-white font-bold text-sm px-8 py-4 rounded-full text-center transition-all">
        Claim Free SEO Audit
      </a>
      <a href="tel:+919773124586" class="w-full sm:w-auto bg-white/5 hover:bg-white/10 border border-white/15 text-white font-semibold text-sm px-8 py-4 rounded-full transition-colors flex items-center justify-center gap-2">
        <svg class="w-4 h-4 text-brand-limeGreen" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
        <span>Call Our Team (+91-97731 24586)</span>
      </a>
    </div>
  </div>
</section>


{{-- ==========================================
     SECTION 08 — WHY CHOOSE US?
=========================================== --}}
<section class="py-16 sm:py-24 bg-white text-brand-midnightNavy">
  <div class="max-w-[1240px] mx-auto px-4 sm:px-6">
    <div class="text-center max-w-3xl mx-auto mb-14 sm:mb-20">
      <span class="text-xs font-bold uppercase tracking-widest text-brand-growthGreen block mb-2">WHY CHOOSE US?</span>
      <h2 class="font-display font-extrabold text-2xl sm:text-3xl md:text-4xl text-brand-midnightNavy tracking-tight leading-tight mb-4">
        The RiseO Difference: Engineered for B2B &amp; Manufacturing
      </h2>
      <p class="text-sm sm:text-base text-brand-slateGrey leading-relaxed">
        Generic consumer SEO agencies don't understand tolerance grades, ISO standards, or 9-month industrial sales cycles. We do.
      </p>
    </div>

    <!-- Split Layout: 4 Differentiator Cards (Left) + High-Tech Robotics & Precision Engineering Visual (Right) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
      
      <!-- 4 Differentiator Cards (Left) -->
      <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-5 sm:gap-6">
        
        <!-- 1 -->
        <div class="p-6 sm:p-7 rounded-2xl bg-[#F4F7F5] border border-gray-200/80 hover:border-brand-growthGreen/50 hover:shadow-md transition-all">
          <div class="w-11 h-11 rounded-xl bg-brand-growthGreen text-white flex items-center justify-center font-bold text-lg mb-4 shadow-sm">
            01
          </div>
          <h3 class="font-display font-bold text-base sm:text-lg text-brand-midnightNavy mb-2">Deep B2B Specialization</h3>
          <p class="text-xs sm:text-sm text-brand-slateGrey leading-relaxed">
            We focus exclusively on manufacturing, machinery OEMs, and engineering companies. We speak your technical language from day one.
          </p>
        </div>

        <!-- 2 -->
        <div class="p-6 sm:p-7 rounded-2xl bg-[#F4F7F5] border border-gray-200/80 hover:border-brand-growthGreen/50 hover:shadow-md transition-all">
          <div class="w-11 h-11 rounded-xl bg-brand-deepTeal text-white flex items-center justify-center font-bold text-lg mb-4 shadow-sm">
            02
          </div>
          <h3 class="font-display font-bold text-base sm:text-lg text-brand-midnightNavy mb-2">Code-Level Engineers</h3>
          <p class="text-xs sm:text-sm text-brand-slateGrey leading-relaxed">
            Our team includes real software engineers who edit source code, rewrite backend queries, and solve technical hurdles directly.
          </p>
        </div>

        <!-- 3 -->
        <div class="p-6 sm:p-7 rounded-2xl bg-[#F4F7F5] border border-gray-200/80 hover:border-brand-growthGreen/50 hover:shadow-md transition-all">
          <div class="w-11 h-11 rounded-xl bg-[#070b0c] text-white flex items-center justify-center font-bold text-lg mb-4 shadow-sm">
            03
          </div>
          <h3 class="font-display font-bold text-base sm:text-lg text-brand-midnightNavy mb-2">Real RFQ Attribution</h3>
          <p class="text-xs sm:text-sm text-brand-slateGrey leading-relaxed">
            We measure real pipeline impact: verified phone calls, spec sheet downloads, and RFQ form submissions — not meaningless vanity impressions.
          </p>
        </div>

        <!-- 4 -->
        <div class="p-6 sm:p-7 rounded-2xl bg-[#F4F7F5] border border-gray-200/80 hover:border-brand-growthGreen/50 hover:shadow-md transition-all">
          <div class="w-11 h-11 rounded-xl bg-[#e67026] text-white flex items-center justify-center font-bold text-lg mb-4 shadow-sm">
            04
          </div>
          <h3 class="font-display font-bold text-base sm:text-lg text-brand-midnightNavy mb-2">Dedicated Senior Strategist</h3>
          <p class="text-xs sm:text-sm text-brand-slateGrey leading-relaxed">
            You work directly with experienced growth directors who have scaled industrial brands across India, with zero junior hand-offs.
          </p>
        </div>

      </div>

      <!-- Precision Robotics / Manufacturing Visual (Right) -->
      <div class="lg:col-span-5 relative group">
        <div class="absolute -top-6 -right-6 w-48 h-48 bg-brand-growthGreen/20 rounded-full blur-[70px] pointer-events-none"></div>
        <div class="relative rounded-3xl overflow-hidden shadow-2xl border border-gray-200/80 bg-[#07191D] group-hover:shadow-brand-growthGreen/20 transition-all duration-500 img-zoom-container">
          <img src="https://images.unsplash.com/photo-1581092580497-e0d23cbdf1dc?auto=format&fit=crop&w=1000&q=80" alt="Rise O Solution Precision Manufacturing and Robotics" class="w-full h-[460px] object-cover img-zoom transition-transform duration-700 group-hover:scale-105">
          <div class="absolute inset-0 bg-gradient-to-t from-[#07191D]/90 via-[#07191D]/30 to-transparent"></div>
          
          <!-- Top Tag -->
          <div class="absolute top-5 left-5">
            <span class="inline-flex items-center gap-2 bg-[#07191D]/85 backdrop-blur-md border border-white/15 px-3.5 py-1.5 rounded-full text-xs font-bold text-brand-limeGreen shadow-sm">
              <span class="w-2 h-2 rounded-full bg-brand-limeGreen animate-pulse"></span>
              Precision Engineering Standard
            </span>
          </div>

          <!-- Bottom Floating Glass Card -->
          <div class="absolute bottom-5 left-5 right-5 p-4 sm:p-5 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 text-white flex items-center justify-between gap-4">
            <div>
              <span class="text-[11px] font-bold uppercase tracking-wider text-brand-limeGreen block">Direct Access</span>
              <span class="text-xs sm:text-sm font-semibold text-white">Zero Junior Hand-offs</span>
            </div>
            <div class="text-right shrink-0">
              <div class="text-[11px] text-gray-300 uppercase tracking-wider">OEM Experience</div>
              <div class="text-xl font-extrabold font-display text-brand-limeGreen">12+ Years</div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


{{-- ==========================================
     SECTION 09 — SEO CASE STUDIES / RESULTS
=========================================== --}}
<section class="py-16 sm:py-24 bg-[#070b0c] text-white border-t border-b border-white/10 relative overflow-hidden">
  <div class="max-w-[1240px] mx-auto px-4 sm:px-6 relative z-10">
    <div class="text-center max-w-3xl mx-auto mb-14 sm:mb-20">
      <span class="text-xs font-bold uppercase tracking-widest text-brand-limeGreen block mb-2">SEO CASE STUDIES / RESULTS</span>
      <h2 class="font-display font-extrabold text-2xl sm:text-3xl md:text-4xl text-white tracking-tight leading-tight mb-4">
        Verified Growth Stories for Manufacturing Enterprises
      </h2>
      <p class="text-sm sm:text-base text-gray-400 leading-relaxed">
        Explore how our technical search architectures replaced broker dependence with high-margin direct manufacturer inquiries.
      </p>
    </div>

    <!-- 3 Case Study Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8">
      
      <!-- Case 1 -->
      <div class="p-8 rounded-3xl bg-[#101416] border border-white/10 flex flex-col justify-between hover:border-brand-growthGreen/60 transition-all">
        <div>
          <span class="bg-brand-growthGreen/20 text-brand-limeGreen border border-brand-growthGreen/30 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider inline-block mb-4">
            HEAVY MACHINERY
          </span>
          <h3 class="font-display font-bold text-xl text-white mb-2">Hydraulic Press &amp; Automation OEM</h3>
          <p class="text-xs sm:text-sm text-gray-400 leading-relaxed mb-6">
            Ranked on page 1 for 18 primary high-tonnage hydraulic press queries across India, capturing 15+ verified domestic purchase inquiries every month.
          </p>
        </div>
        <div class="pt-6 border-t border-white/10 grid grid-cols-2 gap-4">
          <div>
            <div class="font-display font-extrabold text-2xl text-brand-limeGreen">+320%</div>
            <div class="text-[11px] text-gray-400 font-semibold uppercase">Organic Traffic</div>
          </div>
          <div>
            <div class="font-display font-extrabold text-2xl text-white">4.2x</div>
            <div class="text-[11px] text-gray-400 font-semibold uppercase">RFQ Growth</div>
          </div>
        </div>
      </div>

      <!-- Case 2 -->
      <div class="p-8 rounded-3xl bg-[#101416] border border-white/10 flex flex-col justify-between hover:border-brand-growthGreen/60 transition-all">
        <div>
          <span class="bg-brand-deepTeal/30 text-white border border-brand-deepTeal/40 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider inline-block mb-4">
            PRECISION ENGINEERING
          </span>
          <h3 class="font-display font-bold text-xl text-white mb-2">CNC Turned Components Supplier</h3>
          <p class="text-xs sm:text-sm text-gray-400 leading-relaxed mb-6">
            Engineered custom specification schema and technical CAD downloads that outranked 30-year legacy suppliers for export component manufacturing queries.
          </p>
        </div>
        <div class="pt-6 border-t border-white/10 grid grid-cols-2 gap-4">
          <div>
            <div class="font-display font-extrabold text-2xl text-brand-limeGreen">+240%</div>
            <div class="text-[11px] text-gray-400 font-semibold uppercase">Export Inquiries</div>
          </div>
          <div>
            <div class="font-display font-extrabold text-2xl text-white">&lt;60 Days</div>
            <div class="text-[11px] text-gray-400 font-semibold uppercase">To Page 1</div>
          </div>
        </div>
      </div>

      <!-- Case 3 -->
      <div class="p-8 rounded-3xl bg-[#101416] border border-white/10 flex flex-col justify-between hover:border-brand-growthGreen/60 transition-all">
        <div>
          <span class="bg-[#e67026]/20 text-[#e67026] border border-[#e67026]/30 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider inline-block mb-4">
            INDUSTRIAL VALVES
          </span>
          <h3 class="font-display font-bold text-xl text-white mb-2">Forged Steel Industrial Valve Mfr</h3>
          <p class="text-xs sm:text-sm text-gray-400 leading-relaxed mb-6">
            Consolidated 60+ individual valve spec sheets into an authoritative technical hub, driving high-intent RFQs from oil &amp; gas and petrochemical contractors.
          </p>
        </div>
        <div class="pt-6 border-t border-white/10 grid grid-cols-2 gap-4">
          <div>
            <div class="font-display font-extrabold text-2xl text-brand-limeGreen">+190%</div>
            <div class="text-[11px] text-gray-400 font-semibold uppercase">Search Footprint</div>
          </div>
          <div>
            <div class="font-display font-extrabold text-2xl text-white">#1 Rank</div>
            <div class="text-[11px] text-gray-400 font-semibold uppercase">Across 14 Queries</div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


{{-- ==========================================
     SECTION 10 — INDUSTRIES WE SERVE
=========================================== --}}
<section class="py-16 sm:py-24 bg-white text-brand-midnightNavy">
  <div class="max-w-[1240px] mx-auto px-4 sm:px-6">
    <div class="text-center max-w-3xl mx-auto mb-14 sm:mb-20">
      <span class="text-xs font-bold uppercase tracking-widest text-brand-growthGreen block mb-2">INDUSTRIES WE SERVE</span>
      <h2 class="font-display font-extrabold text-2xl sm:text-3xl md:text-4xl text-brand-midnightNavy tracking-tight leading-tight mb-4">
        Tailored Search Architectures Across Industrial Verticals
      </h2>
      <p class="text-sm sm:text-base text-brand-slateGrey leading-relaxed">
        Every industrial sector has unique buyer personas, technical specification requirements, and trade vocabularies. We customize our architectures accordingly.
      </p>
    </div>

    <!-- 6 Industry Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      
      <!-- 1 -->
      <a href="{{ route('industries.show', 'manufacturing-industrial') }}" class="group p-6 sm:p-8 rounded-2xl bg-[#F4F7F5] border border-gray-200/80 hover:border-brand-growthGreen hover:bg-white hover:shadow-xl transition-all duration-300">
        <div class="w-10 h-10 rounded-xl bg-brand-growthGreen/15 text-brand-growthGreen flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
        </div>
        <h3 class="font-display font-bold text-lg text-brand-midnightNavy mb-2 group-hover:text-brand-growthGreen transition-colors">
          Manufacturing &amp; Heavy Machinery
        </h3>
        <p class="text-xs text-brand-slateGrey leading-relaxed">
          Hydraulic presses, packaging machinery, textile equipment, and custom automated assembly systems.
        </p>
      </a>

      <!-- 2 -->
      <a href="{{ route('industries.show', 'engineering-machinery') }}" class="group p-6 sm:p-8 rounded-2xl bg-[#F4F7F5] border border-gray-200/80 hover:border-brand-growthGreen hover:bg-white hover:shadow-xl transition-all duration-300">
        <div class="w-10 h-10 rounded-xl bg-brand-deepTeal/15 text-brand-deepTeal flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/></svg>
        </div>
        <h3 class="font-display font-bold text-lg text-brand-midnightNavy mb-2 group-hover:text-brand-growthGreen transition-colors">
          Engineering &amp; Automation
        </h3>
        <p class="text-xs text-brand-slateGrey leading-relaxed">
          Robotics integrators, conveyor systems, PLC control systems, and precision contract machining.
        </p>
      </a>

      <!-- 3 -->
      <a href="{{ route('industries.show', 'steel-metal') }}" class="group p-6 sm:p-8 rounded-2xl bg-[#F4F7F5] border border-gray-200/80 hover:border-brand-growthGreen hover:bg-white hover:shadow-xl transition-all duration-300">
        <div class="w-10 h-10 rounded-xl bg-[#e67026]/15 text-[#e67026] flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
        </div>
        <h3 class="font-display font-bold text-lg text-brand-midnightNavy mb-2 group-hover:text-brand-growthGreen transition-colors">
          Steel, Metals &amp; Fabrication
        </h3>
        <p class="text-xs text-brand-slateGrey leading-relaxed">
          Stainless steel coils, structural fabrication, industrial forgings, casting, and extrusion mills.
        </p>
      </a>

      <!-- 4 -->
      <a href="{{ route('industries.show', 'automotive-ancillaries') }}" class="group p-6 sm:p-8 rounded-2xl bg-[#F4F7F5] border border-gray-200/80 hover:border-brand-growthGreen hover:bg-white hover:shadow-xl transition-all duration-300">
        <div class="w-10 h-10 rounded-xl bg-[#2563eb]/15 text-[#2563eb] flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
        </div>
        <h3 class="font-display font-bold text-lg text-brand-midnightNavy mb-2 group-hover:text-brand-growthGreen transition-colors">
          Automotive &amp; Ancillary Components
        </h3>
        <p class="text-xs text-brand-slateGrey leading-relaxed">
          Tier-1 &amp; Tier-2 auto component manufacturers, sheet metal stampings, gears, and fasteners.
        </p>
      </a>

      <!-- 5 -->
      <a href="{{ route('industries.show', 'chemical-pharma') }}" class="group p-6 sm:p-8 rounded-2xl bg-[#F4F7F5] border border-gray-200/80 hover:border-brand-growthGreen hover:bg-white hover:shadow-xl transition-all duration-300">
        <div class="w-10 h-10 rounded-xl bg-[#059669]/15 text-[#059669] flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
        </div>
        <h3 class="font-display font-bold text-lg text-brand-midnightNavy mb-2 group-hover:text-brand-growthGreen transition-colors">
          Chemical, Polymers &amp; Pharma
        </h3>
        <p class="text-xs text-brand-slateGrey leading-relaxed">
          Specialty chemicals, masterbatches, pharma cleanroom machinery, APIs, and laboratory equipment.
        </p>
      </a>

      <!-- 6 -->
      <a href="{{ route('industries.index') }}" class="group p-6 sm:p-8 rounded-2xl bg-[#F4F7F5] border border-gray-200/80 hover:border-brand-growthGreen hover:bg-white hover:shadow-xl transition-all duration-300">
        <div class="w-10 h-10 rounded-xl bg-[#d97706]/15 text-[#d97706] flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
        </div>
        <h3 class="font-display font-bold text-lg text-brand-midnightNavy mb-2 group-hover:text-brand-growthGreen transition-colors">
          Electrical &amp; Power Equipment
        </h3>
        <p class="text-xs text-brand-slateGrey leading-relaxed">
          Transformers, control panels, switchgear, solar structures, and industrial power distribution systems.
        </p>
      </a>

    </div>
  </div>
</section>


{{-- ==========================================
     SECTION 11 — FREQUENTLY ASKED QUESTIONS
=========================================== --}}
<section class="py-16 sm:py-24 bg-[#F4F7F5] text-brand-midnightNavy">
  <div class="max-w-[1000px] mx-auto px-4 sm:px-6">
    <div class="text-center max-w-3xl mx-auto mb-14 sm:mb-18">
      <span class="text-xs font-bold uppercase tracking-widest text-brand-growthGreen block mb-2">FREQUENTLY ASKED QUESTIONS</span>
      <h2 class="font-display font-extrabold text-2xl sm:text-3xl md:text-4xl text-brand-midnightNavy tracking-tight leading-tight mb-4">
        Everything You Need to Know About B2B SEO
      </h2>
      <p class="text-sm sm:text-base text-brand-slateGrey leading-relaxed">
        Common strategic, commercial, and technical questions industrial executives ask before partnering with RiseO.
      </p>
    </div>

    <!-- Interactive FAQ Accordion -->
    <div class="space-y-4" id="faq-accordion">
      
      <!-- FAQ 1 -->
      <div class="faq-item bg-white rounded-2xl border border-gray-200/80 overflow-hidden shadow-sm transition-all duration-200">
        <button class="faq-toggle w-full p-6 text-left flex items-center justify-between gap-4 font-display font-bold text-base sm:text-lg text-brand-midnightNavy hover:text-brand-growthGreen transition-colors" aria-expanded="false">
          <span>How long does it typically take to see tangible ranking improvements?</span>
          <svg class="faq-icon w-5 h-5 text-gray-400 shrink-0 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
        </button>
        <div class="faq-content hidden px-6 pb-6 text-xs sm:text-sm text-brand-slateGrey leading-relaxed border-t border-gray-100 pt-4">
          For technical B2B keywords, initial crawl improvements and long-tail query ranking jumps typically begin within 45 to 60 days of resolving technical health roadblocks. Substantial competitive rankings for primary commercial terms (e.g., top-3 positions) generally solidify between months 4 and 6 as authoritative link equity compounds.
        </div>
      </div>

      <!-- FAQ 2 -->
      <div class="faq-item bg-white rounded-2xl border border-gray-200/80 overflow-hidden shadow-sm transition-all duration-200">
        <button class="faq-toggle w-full p-6 text-left flex items-center justify-between gap-4 font-display font-bold text-base sm:text-lg text-brand-midnightNavy hover:text-brand-growthGreen transition-colors" aria-expanded="false">
          <span>How is B2B / Industrial SEO different from regular consumer B2C SEO?</span>
          <svg class="faq-icon w-5 h-5 text-gray-400 shrink-0 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
        </button>
        <div class="faq-content hidden px-6 pb-6 text-xs sm:text-sm text-brand-slateGrey leading-relaxed border-t border-gray-100 pt-4">
          B2C SEO focuses on broad, high-volume search queries and impulse purchases. B2B industrial SEO targets highly technical, lower-volume but exceptionally high-value commercial intent (e.g. procurement queries, material tolerances, CAD requirements, and OEM specifications). A single qualified contract captured through B2B SEO can be worth millions of rupees.
        </div>
      </div>

      <!-- FAQ 3 -->
      <div class="faq-item bg-white rounded-2xl border border-gray-200/80 overflow-hidden shadow-sm transition-all duration-200">
        <button class="faq-toggle w-full p-6 text-left flex items-center justify-between gap-4 font-display font-bold text-base sm:text-lg text-brand-midnightNavy hover:text-brand-growthGreen transition-colors" aria-expanded="false">
          <span>Do you guarantee #1 rankings on Google?</span>
          <svg class="faq-icon w-5 h-5 text-gray-400 shrink-0 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
        </button>
        <div class="faq-content hidden px-6 pb-6 text-xs sm:text-sm text-brand-slateGrey leading-relaxed border-t border-gray-100 pt-4">
          No ethical agency can guarantee an absolute #1 rank because Google owns the algorithm. However, we guarantee strict adherence to white-hat engineering standards, verifiable Core Web Vitals performance, continuous backlink acquisition, and transparent keyword tracking. Our historical track record across industrial clients consistently achieves page-1 dominance.
        </div>
      </div>

      <!-- FAQ 4 -->
      <div class="faq-item bg-white rounded-2xl border border-gray-200/80 overflow-hidden shadow-sm transition-all duration-200">
        <button class="faq-toggle w-full p-6 text-left flex items-center justify-between gap-4 font-display font-bold text-base sm:text-lg text-brand-midnightNavy hover:text-brand-growthGreen transition-colors" aria-expanded="false">
          <span>What technical deliverables are included in your monthly engagement?</span>
          <svg class="faq-icon w-5 h-5 text-gray-400 shrink-0 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
        </button>
        <div class="faq-content hidden px-6 pb-6 text-xs sm:text-sm text-brand-slateGrey leading-relaxed border-t border-gray-100 pt-4">
          Each month includes continuous code-level Core Web Vitals tuning, technical on-page content updates, semantic schema updates, ethical engineering backlink building, search console crawl error fixes, and monthly commercial pipeline attribution reports.
        </div>
      </div>

      <!-- FAQ 5 -->
      <div class="faq-item bg-white rounded-2xl border border-gray-200/80 overflow-hidden shadow-sm transition-all duration-200">
        <button class="faq-toggle w-full p-6 text-left flex items-center justify-between gap-4 font-display font-bold text-base sm:text-lg text-brand-midnightNavy hover:text-brand-growthGreen transition-colors" aria-expanded="false">
          <span>Can SEO help our manufacturing company capture export and overseas buyers?</span>
          <svg class="faq-icon w-5 h-5 text-gray-400 shrink-0 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
        </button>
        <div class="faq-content hidden px-6 pb-6 text-xs sm:text-sm text-brand-slateGrey leading-relaxed border-t border-gray-100 pt-4">
          Yes! International procurement officers in the US, Europe, and Middle East actively search for "OEM component manufacturers in India" and specialized engineering suppliers. We configure international geo-targeting, language hreflang protocols, and global export directories to ensure your brand appears in global searches.
        </div>
      </div>

      <!-- FAQ 6 -->
      <div class="faq-item bg-white rounded-2xl border border-gray-200/80 overflow-hidden shadow-sm transition-all duration-200">
        <button class="faq-toggle w-full p-6 text-left flex items-center justify-between gap-4 font-display font-bold text-base sm:text-lg text-brand-midnightNavy hover:text-brand-growthGreen transition-colors" aria-expanded="false">
          <span>How do you track and report commercial return on investment (ROI)?</span>
          <svg class="faq-icon w-5 h-5 text-gray-400 shrink-0 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
        </button>
        <div class="faq-content hidden px-6 pb-6 text-xs sm:text-sm text-brand-slateGrey leading-relaxed border-t border-gray-100 pt-4">
          We install verified conversion tracking for RFQ form fills, WhatsApp business chats, specification PDF downloads, and direct phone inquiries. Our monthly executive dashboard clearly outlines exactly which organic keywords generated real pipeline opportunities.
        </div>
      </div>

    </div>
  </div>
</section>


{{-- ==========================================
     SECTION 12 — FINAL CTA (GET A FREE SEO AUDIT)
=========================================== --}}
<section id="audit" class="py-20 sm:py-28 bg-[#070b0c] text-white border-t border-white/10 relative overflow-hidden">
  <!-- Glowing Background Orbs -->
  <div class="absolute top-1/2 left-1/4 -translate-y-1/2 w-[500px] h-[500px] bg-brand-deepTeal/30 rounded-full blur-[140px] pointer-events-none"></div>
  <div class="absolute top-1/2 right-1/4 -translate-y-1/2 w-[450px] h-[450px] bg-brand-growthGreen/25 rounded-full blur-[140px] pointer-events-none"></div>

  <div class="max-w-[1240px] mx-auto px-4 sm:px-6 relative z-10">
    <div class="bg-[#101416] border border-white/10 rounded-3xl p-8 sm:p-12 md:p-16 shadow-2xl">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-14 items-center">
        
        <!-- Left: Value Prop -->
        <div class="lg:col-span-7">
          <span class="inline-flex items-center gap-2 bg-[#182124] border border-brand-growthGreen/30 text-brand-limeGreen px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider mb-5">
            NO-OBLIGATION TECHNICAL AUDIT
          </span>
          <h2 class="font-display font-extrabold text-2xl sm:text-3xl md:text-4xl lg:text-5xl text-white tracking-tight leading-tight mb-4">
            Claim Your Free Technical B2B SEO Audit
          </h2>
          <p class="text-sm sm:text-base text-gray-300 leading-relaxed mb-8">
            Discover exactly why your competitors are outranking you for primary commercial keywords. Our senior engineering analysts will deliver a comprehensive 12-page diagnostic report within 48 hours.
          </p>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs sm:text-sm text-gray-300">
            <div class="flex items-center gap-3">
              <span class="w-5 h-5 rounded-full bg-brand-growthGreen text-white flex items-center justify-center font-bold text-xs shrink-0">&check;</span>
              <span>Full Core Web Vitals crawl diagnostic</span>
            </div>
            <div class="flex items-center gap-3">
              <span class="w-5 h-5 rounded-full bg-brand-growthGreen text-white flex items-center justify-center font-bold text-xs shrink-0">&check;</span>
              <span>Competitor keyword ranking gap dissection</span>
            </div>
            <div class="flex items-center gap-3">
              <span class="w-5 h-5 rounded-full bg-brand-growthGreen text-white flex items-center justify-center font-bold text-xs shrink-0">&check;</span>
              <span>Schema &amp; indexation penalty audit</span>
            </div>
            <div class="flex items-center gap-3">
              <span class="w-5 h-5 rounded-full bg-brand-growthGreen text-white flex items-center justify-center font-bold text-xs shrink-0">&check;</span>
              <span>Prioritized 90-day RFQ growth roadmap</span>
            </div>
          </div>
        </div>

        <!-- Right: Action Card -->
        <div class="lg:col-span-5 bg-[#182124] p-8 sm:p-10 rounded-2xl border border-white/10 text-center">
          <h3 class="font-display font-bold text-xl text-white mb-2">Request Your Free Audit</h3>
          <p class="text-xs text-gray-400 mb-6">
            Enter your details or connect directly with our strategic team.
          </p>

          <a href="{{ route('contact.index') }}" class="block w-full bg-gradient-growth hover:shadow-lg hover:shadow-brand-growthGreen/30 text-white font-bold text-sm uppercase tracking-wider py-4 px-6 rounded-full transition-all duration-300 mb-4 text-center">
            Request SEO Audit Now
          </a>

          <div class="pt-4 border-t border-white/10 flex flex-col items-center gap-2">
            <span class="text-xs text-gray-400">Prefer an immediate conversation?</span>
            <a href="tel:+919773124586" class="text-sm font-bold text-brand-limeGreen hover:underline inline-flex items-center gap-1.5">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
              <span>+91-97731 24586</span>
            </a>
            <a href="mailto:riseosolution@gmail.com" class="text-xs text-gray-400 hover:text-white transition-colors">
              riseosolution@gmail.com
            </a>
          </div>
        </div>

      </div>
    </div>
  </div>
</section>

@endsection

@push('scripts')
<script>
  // Simple Vanilla JS FAQ Accordion Toggle
  document.addEventListener('DOMContentLoaded', function () {
    const toggles = document.querySelectorAll('.faq-toggle');
    toggles.forEach(toggle => {
      toggle.addEventListener('click', function () {
        const item = this.closest('.faq-item');
        const content = item.querySelector('.faq-content');
        const icon = item.querySelector('.faq-icon');
        const isHidden = content.classList.contains('hidden');

        // Close all other items
        document.querySelectorAll('.faq-content').forEach(c => c.classList.add('hidden'));
        document.querySelectorAll('.faq-icon').forEach(i => i.classList.remove('rotate-180'));
        document.querySelectorAll('.faq-toggle').forEach(t => t.setAttribute('aria-expanded', 'false'));

        if (isHidden) {
          content.classList.remove('hidden');
          icon.classList.add('rotate-180');
          this.setAttribute('aria-expanded', 'true');
        }
      });
    });
  });
</script>
@endpush
