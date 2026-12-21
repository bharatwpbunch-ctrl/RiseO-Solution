@extends('layouts.frontend', [
  'metaTitle' => $metaTitle ?? "B2B SEO & Digital Growth Services in {$locationName} | Rise O Solution",
  'metaDescription' => $metaDescription ?? "Dedicated technical B2B SEO, website engineering, brand positioning, and industrial lead generation services for enterprises in {$locationName}."
])

@section('content')

{{-- ==========================================
     SECTION 01 — SPLIT-SCREEN REGIONAL HERO + INLINE AUDIT FORM
=========================================== --}}
<section class="relative bg-[#070b0c] pt-28 pb-16 sm:pt-36 sm:pb-24 md:pt-40 md:pb-24 border-b border-white/10 overflow-hidden z-10">
  {{-- Hero Background Image --}}
  <div class="absolute inset-0 bg-cover bg-center bg-no-repeat pointer-events-none -z-10" style="background-image: url('{{ asset('assets/images/hero-bg.jpg') }}');"></div>
  <div class="absolute inset-0 bg-gradient-to-br from-[#070b0c]/90 via-[#070b0c]/75 to-[#07191D]/90 pointer-events-none -z-10"></div>
  <div class="absolute inset-x-0 bottom-0 h-32 bg-gradient-to-t from-[#070b0c] to-transparent pointer-events-none -z-10"></div>

  {{-- Ambient Orbs --}}
  <div class="absolute -top-20 left-1/4 w-[420px] h-[420px] bg-brand-deepTeal/25 rounded-full blur-[140px] pointer-events-none -z-10"></div>
  <div class="absolute bottom-0 right-1/4 w-[420px] h-[420px] bg-brand-growthGreen/20 rounded-full blur-[140px] pointer-events-none -z-10"></div>

  <div class="max-w-[1240px] mx-auto px-4 sm:px-6 relative z-20">

    {{-- Top Location Preview Switcher Bar --}}
    <div class="flex flex-wrap items-center justify-between gap-4 pb-6 mb-8 border-b border-white/10">
      <div class="inline-flex items-center gap-2 bg-[#111718] border border-white/10 rounded-full px-4 py-1.5 text-xs font-semibold text-brand-limeGreen">
        <span class="w-2 h-2 rounded-full bg-brand-limeGreen animate-pulse"></span>
        <span>REGIONAL GROWTH HUB &bull; {{ strtoupper($locationName) }}</span>
      </div>

      <div class="flex flex-wrap items-center gap-1.5 text-xs">
        <span class="text-gray-400 mr-1 hidden sm:inline">Target Region:</span>
        @foreach($presetLocations as $slug => $label)
          <a href="{{ route('services.location', ['location' => $slug]) }}"
             class="px-3 py-1 rounded-full border transition-all {{ $locationSlug === $slug ? 'bg-brand-growthGreen border-brand-growthGreen text-white font-bold' : 'bg-white/5 border-white/10 text-gray-300 hover:bg-white/10 hover:text-white' }}">
            {{ $label }}
          </a>
        @endforeach
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">

      {{-- Left Column: Positioning & Trust Strip --}}
      <div class="lg:col-span-7 text-left">
        <h1 class="font-display font-extrabold text-3xl xs:text-4xl sm:text-5xl md:text-[54px] text-white tracking-tight leading-[1.15] mb-5">
          Win Commercial Search &amp; B2B Contracts Across <span class="text-gradient">{{ $locationName }}.</span>
        </h1>

        <p class="text-sm sm:text-base md:text-lg text-gray-300 max-w-2xl leading-relaxed mb-7">
          We help manufacturing plants, engineering OEMs, and B2B suppliers in <strong>{{ $locationName }}</strong> turn Google search, technical authority, and modern websites into predictable, high-margin commercial inquiries.
        </p>

        {{-- Action Buttons --}}
        <div class="flex flex-wrap items-center gap-3.5 mb-8">
          <a href="#solutions" class="bg-white hover:bg-gray-100 text-black text-sm font-bold px-7 py-3.5 rounded-full transition-all shadow-lg shadow-white/10 inline-flex items-center gap-2">
            <span>Explore 4-Pillar System</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
          </a>
          <a href="tel:+919773124586" class="bg-white/5 hover:bg-white/10 border border-white/15 text-white font-semibold text-sm px-6 py-3.5 rounded-full transition-colors inline-flex items-center gap-2">
            <svg class="w-4 h-4 text-brand-limeGreen" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
            <span>+91-97731 24586</span>
          </a>
        </div>

        {{-- Compact 3-Metric Bar --}}
        <div class="grid grid-cols-3 gap-3 sm:gap-5 pt-6 border-t border-white/10 max-w-xl">
          <div>
            <div class="font-display font-extrabold text-xl sm:text-2xl text-brand-limeGreen">+320%</div>
            <div class="text-[11px] sm:text-xs text-gray-400 font-medium mt-0.5">Organic RFQs</div>
          </div>
          <div>
            <div class="font-display font-extrabold text-xl sm:text-2xl text-white">Top 3</div>
            <div class="text-[11px] sm:text-xs text-gray-400 font-medium mt-0.5">Regional Ranks</div>
          </div>
          <div>
            <div class="font-display font-extrabold text-xl sm:text-2xl text-brand-limeGreen">&lt;0.8s</div>
            <div class="text-[11px] sm:text-xs text-gray-400 font-medium mt-0.5">Core Web Vitals</div>
          </div>
        </div>
      </div>

      {{-- Right Column: Inline Regional Audit Card --}}
      <div class="lg:col-span-5" id="audit">
        <div class="bg-[#0d171a]/95 backdrop-blur-xl border border-white/15 rounded-3xl p-6 sm:p-8 shadow-2xl relative overflow-hidden">
          <div class="absolute top-0 right-0 w-36 h-36 bg-brand-growthGreen/15 rounded-full blur-[60px] pointer-events-none"></div>

          <div class="relative z-10">
            <span class="inline-block text-[11px] font-bold uppercase tracking-widest text-brand-limeGreen mb-1">
              {{ $locationName }} Market Diagnostic
            </span>
            <h2 class="font-display font-bold text-xl sm:text-2xl text-white mb-2">
              Request Your Free SEO &amp; Growth Audit
            </h2>
            <p class="text-xs sm:text-sm text-gray-300 mb-5 leading-relaxed">
              See which keywords competitors in {{ $locationName }} are capturing and how to outrank them within 90 days.
            </p>

            <form action="{{ route('contact.submit') }}" method="POST" class="space-y-3.5">
              @csrf
              <input type="hidden" name="service" value="Regional Services Audit ({{ $locationName }})">

              <div>
                <input type="text" name="name" required placeholder="Your Full Name *"
                       class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-400 text-sm focus:outline-none focus:border-brand-growthGreen transition-colors">
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <input type="email" name="email" required placeholder="Work Email *"
                       class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-400 text-sm focus:outline-none focus:border-brand-growthGreen transition-colors">
                <input type="tel" name="phone" required placeholder="Phone / WhatsApp *"
                       class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-400 text-sm focus:outline-none focus:border-brand-growthGreen transition-colors">
              </div>

              <div>
                <input type="text" name="company" placeholder="Company Name &amp; Website URL"
                       class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-400 text-sm focus:outline-none focus:border-brand-growthGreen transition-colors">
              </div>

              <div>
                <textarea name="message" rows="2" required placeholder="Your products, target buyers, or goals in {{ $locationName }}... *"
                          class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-400 text-sm focus:outline-none focus:border-brand-growthGreen transition-colors"></textarea>
              </div>

              <button type="submit" class="w-full bg-gradient-growth hover:shadow-lg hover:shadow-brand-growthGreen/30 text-white font-bold text-sm py-3.5 rounded-xl transition-all flex items-center justify-center gap-2">
                <span>Get My Free {{ $locationName }} Audit</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
              </button>
            </form>

            <div class="mt-4 pt-3.5 border-t border-white/10 flex flex-wrap items-center justify-between gap-2 text-[11px] text-gray-400">
              <span>100% White-Hat Standards</span>
              <span>Confidential 12-Page Report in 48h</span>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


{{-- ==========================================
     SECTION 02 — SERVICES OVERVIEW (STICKY LEFT + 2x2 RIGHT GRID)
=========================================== --}}
<section class="py-16 sm:py-24 bg-white text-brand-midnightNavy">
  <div class="max-w-[1240px] mx-auto px-4 sm:px-6">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">

      {{-- Left Sticky Summary + Dark Impact Panel --}}
      <div class="lg:col-span-5 lg:sticky lg:top-28">
        <span class="text-xs font-bold uppercase tracking-widest text-brand-growthGreen block mb-2">
          SERVICES OVERVIEW &bull; {{ strtoupper($locationName) }}
        </span>
        <h2 class="font-display font-extrabold text-2xl sm:text-3xl md:text-4xl text-brand-midnightNavy tracking-tight leading-tight mb-4">
          Integrated Growth Systems for {{ $locationName }} Enterprises
        </h2>
        <p class="text-sm sm:text-base text-brand-slateGrey leading-relaxed mb-8">
          Instead of disconnected agencies running isolated campaigns, Rise O Solution unifies search engineering, fast corporate web architecture, brand credibility, and paid acquisition under one strategic partner.
        </p>

        {{-- Dark Vertical Impact Scorecard --}}
        <div class="rounded-2xl bg-[#0b181e] text-white p-6 sm:p-7 border border-white/10 shadow-xl">
          <div class="text-xs font-bold uppercase tracking-wider text-brand-limeGreen mb-4">Measured Client Benchmarks</div>
          <div class="grid grid-cols-2 gap-5">
            <div class="p-3.5 rounded-xl bg-white/5 border border-white/5">
              <div class="font-display font-extrabold text-2xl text-brand-limeGreen">+320%</div>
              <div class="text-[11px] text-gray-300 mt-1">Organic Inquiries</div>
            </div>
            <div class="p-3.5 rounded-xl bg-white/5 border border-white/5">
              <div class="font-display font-extrabold text-2xl text-white">4.8x</div>
              <div class="text-[11px] text-gray-300 mt-1">RFQ Velocity</div>
            </div>
            <div class="p-3.5 rounded-xl bg-white/5 border border-white/5">
              <div class="font-display font-extrabold text-2xl text-white">Top 3</div>
              <div class="text-[11px] text-gray-300 mt-1">Commercial Keywords</div>
            </div>
            <div class="p-3.5 rounded-xl bg-white/5 border border-white/5">
              <div class="font-display font-extrabold text-2xl text-brand-limeGreen">&lt;0.8s</div>
              <div class="text-[11px] text-gray-300 mt-1">Core Web Vitals</div>
            </div>
          </div>
        </div>
      </div>

      {{-- Right 2x2 Capability Cards --}}
      <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-6">

        {{-- 01 Technical B2B SEO --}}
        <div class="p-7 rounded-2xl bg-[#F4F7F5] border-t-4 border-brand-growthGreen border-x border-b border-gray-200/80 hover:bg-white hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between mb-4">
              <div class="w-11 h-11 rounded-xl bg-brand-growthGreen/15 text-brand-growthGreen flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
              </div>
              <span class="font-mono text-xs font-bold text-brand-growthGreen">01</span>
            </div>
            <h3 class="font-display font-bold text-lg text-brand-midnightNavy mb-2">Technical B2B SEO</h3>
            <p class="text-xs sm:text-sm text-brand-slateGrey leading-relaxed mb-4">
              Capturing high-intent specification, OEM vendor, and procurement searches across {{ $locationName }} and export corridors.
            </p>
          </div>
          <div class="pt-4 border-t border-gray-200/70 space-y-1.5 text-xs font-medium text-gray-600">
            <div class="flex items-center gap-2"><span class="text-brand-growthGreen font-bold">&check;</span> Schema &amp; Spec Architecture</div>
            <div class="flex items-center gap-2"><span class="text-brand-growthGreen font-bold">&check;</span> High-DR Backlink Moats</div>
          </div>
        </div>

        {{-- 02 Website Development --}}
        <div class="p-7 rounded-2xl bg-[#F4F7F5] border-t-4 border-brand-deepTeal border-x border-b border-gray-200/80 hover:bg-white hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between mb-4">
              <div class="w-11 h-11 rounded-xl bg-brand-deepTeal/15 text-brand-deepTeal flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
              </div>
              <span class="font-mono text-xs font-bold text-brand-deepTeal">02</span>
            </div>
            <h3 class="font-display font-bold text-lg text-brand-midnightNavy mb-2">Website Development</h3>
            <p class="text-xs sm:text-sm text-brand-slateGrey leading-relaxed mb-4">
              Custom, sub-second corporate web platforms built to pass Core Web Vitals and convert procurement visits into RFQs.
            </p>
          </div>
          <div class="pt-4 border-t border-gray-200/70 space-y-1.5 text-xs font-medium text-gray-600">
            <div class="flex items-center gap-2"><span class="text-brand-growthGreen font-bold">&check;</span> 90+ Performance Score</div>
            <div class="flex items-center gap-2"><span class="text-brand-growthGreen font-bold">&check;</span> Streamlined RFQ Flows</div>
          </div>
        </div>

        {{-- 03 Brand Positioning --}}
        <div class="p-7 rounded-2xl bg-[#F4F7F5] border-t-4 border-[#e67026] border-x border-b border-gray-200/80 hover:bg-white hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between mb-4">
              <div class="w-11 h-11 rounded-xl bg-[#e67026]/15 text-[#e67026] flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
              </div>
              <span class="font-mono text-xs font-bold text-[#e67026]">03</span>
            </div>
            <h3 class="font-display font-bold text-lg text-brand-midnightNavy mb-2">Brand Positioning</h3>
            <p class="text-xs sm:text-sm text-brand-slateGrey leading-relaxed mb-4">
              Elevating industrial companies from price-driven suppliers to recognized engineering leaders with clear messaging.
            </p>
          </div>
          <div class="pt-4 border-t border-gray-200/70 space-y-1.5 text-xs font-medium text-gray-600">
            <div class="flex items-center gap-2"><span class="text-brand-growthGreen font-bold">&check;</span> Corporate Identity &amp; Voice</div>
            <div class="flex items-center gap-2"><span class="text-brand-growthGreen font-bold">&check;</span> Distributor Sales Assets</div>
          </div>
        </div>

        {{-- 04 Lead Generation --}}
        <div class="p-7 rounded-2xl bg-[#F4F7F5] border-t-4 border-[#2583b7] border-x border-b border-gray-200/80 hover:bg-white hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between mb-4">
              <div class="w-11 h-11 rounded-xl bg-[#2583b7]/15 text-[#2583b7] flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
              </div>
              <span class="font-mono text-xs font-bold text-[#2583b7]">04</span>
            </div>
            <h3 class="font-display font-bold text-lg text-brand-midnightNavy mb-2">Performance &amp; Lead Gen</h3>
            <p class="text-xs sm:text-sm text-brand-slateGrey leading-relaxed mb-4">
              Precision Google Search, Display, and LinkedIn ABM campaigns geo-fenced around buyers looking in {{ $locationName }}.
            </p>
          </div>
          <div class="pt-4 border-t border-gray-200/70 space-y-1.5 text-xs font-medium text-gray-600">
            <div class="flex items-center gap-2"><span class="text-brand-growthGreen font-bold">&check;</span> Geo-Targeted B2B Ads</div>
            <div class="flex items-center gap-2"><span class="text-brand-growthGreen font-bold">&check;</span> Full Pipeline Attribution</div>
          </div>
        </div>

      </div>
    </div>
  </div>
</section>


{{-- ==========================================
     SECTION 03 — OUR SOLUTIONS (INTERACTIVE SIDE-TABBED SHOWCASE)
=========================================== --}}
<section id="solutions" class="py-16 sm:py-24 bg-[#07191D] text-white border-t border-b border-white/10 relative overflow-hidden">
  <div class="absolute top-0 right-0 w-96 h-96 bg-brand-growthGreen/10 rounded-full blur-[140px] pointer-events-none"></div>

  <div class="max-w-[1240px] mx-auto px-4 sm:px-6 relative z-10">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
      <div class="max-w-2xl">
        <span class="text-xs font-bold uppercase tracking-widest text-brand-limeGreen block mb-2">OUR SOLUTIONS FRAMEWORK</span>
        <h2 class="font-display font-extrabold text-2xl sm:text-3xl md:text-4xl text-white tracking-tight leading-tight">
          The Four Pillars Powering Search Visibility in {{ $locationName }}
        </h2>
      </div>
      <p class="text-xs sm:text-sm text-gray-400 max-w-md leading-relaxed">
        Select each pillar below to inspect our technical implementation deliverables and ranking architecture.
      </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

      {{-- Left Rail: Pillar Tabs --}}
      <div class="lg:col-span-4 flex flex-col gap-3">
        <button type="button" data-pillar-target="pillar-1" class="pillar-tab-btn text-left p-5 rounded-2xl border transition-all bg-[#10262b] border-brand-limeGreen/60 text-white shadow-lg">
          <div class="flex items-center justify-between mb-1">
            <span class="text-[11px] font-mono font-bold text-brand-limeGreen tracking-widest">PILLAR 01</span>
            <span class="text-xs text-brand-limeGreen">&rarr;</span>
          </div>
          <div class="font-display font-bold text-base sm:text-lg">On-Page SEO &amp; Semantic Content</div>
        </button>

        <button type="button" data-pillar-target="pillar-2" class="pillar-tab-btn text-left p-5 rounded-2xl border transition-all bg-[#0c1b1f] border-white/10 text-gray-300 hover:bg-[#10262b]/60 hover:text-white">
          <div class="flex items-center justify-between mb-1">
            <span class="text-[11px] font-mono font-bold text-gray-400 tracking-widest">PILLAR 02</span>
            <span class="text-xs opacity-50">&rarr;</span>
          </div>
          <div class="font-display font-bold text-base sm:text-lg">Off-Page SEO &amp; Domain Authority</div>
        </button>

        <button type="button" data-pillar-target="pillar-3" class="pillar-tab-btn text-left p-5 rounded-2xl border transition-all bg-[#0c1b1f] border-white/10 text-gray-300 hover:bg-[#10262b]/60 hover:text-white">
          <div class="flex items-center justify-between mb-1">
            <span class="text-[11px] font-mono font-bold text-gray-400 tracking-widest">PILLAR 03</span>
            <span class="text-xs opacity-50">&rarr;</span>
          </div>
          <div class="font-display font-bold text-base sm:text-lg">Technical SEO &amp; Core Web Vitals</div>
        </button>

        <button type="button" data-pillar-target="pillar-4" class="pillar-tab-btn text-left p-5 rounded-2xl border transition-all bg-[#0c1b1f] border-white/10 text-gray-300 hover:bg-[#10262b]/60 hover:text-white">
          <div class="flex items-center justify-between mb-1">
            <span class="text-[11px] font-mono font-bold text-gray-400 tracking-widest">PILLAR 04</span>
            <span class="text-xs opacity-50">&rarr;</span>
          </div>
          <div class="font-display font-bold text-base sm:text-lg">Local &amp; Regional SEO ({{ $locationName }})</div>
        </button>
      </div>

      {{-- Right Panel: Active Pillar Detail --}}
      <div class="lg:col-span-8 bg-[#0c1b1f] border border-white/10 rounded-3xl p-7 sm:p-10 flex flex-col justify-between">

        {{-- Panel 1 --}}
        <div id="pillar-1" class="pillar-content block">
          <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <span class="px-3 py-1 rounded-full bg-brand-growthGreen/20 border border-brand-growthGreen/40 text-brand-limeGreen text-xs font-bold uppercase tracking-wider">Pillar 01 &bull; Search Intent</span>
            <span class="text-xs text-gray-400">Procurement &amp; Spec Keyword Mapping</span>
          </div>
          <h3 class="font-display font-bold text-2xl sm:text-3xl text-white mb-3">On-Page SEO &amp; Semantic Content</h3>
          <p class="text-sm sm:text-base text-gray-300 leading-relaxed mb-7">
            Aligning every service, machinery, and product page with the exact technical parameters, tolerances, and RFQ queries used by procurement engineers looking for partners in {{ $locationName }}.
          </p>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="p-4 rounded-xl bg-white/5 border border-white/10 flex items-start gap-3">
              <span class="w-5 h-5 rounded-full bg-brand-growthGreen/25 text-brand-limeGreen flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">&check;</span>
              <span class="text-xs sm:text-sm text-gray-200">Technical keyword mapping to OEM, RFQ &amp; industrial buyer search intent.</span>
            </div>
            <div class="p-4 rounded-xl bg-white/5 border border-white/10 flex items-start gap-3">
              <span class="w-5 h-5 rounded-full bg-brand-growthGreen/25 text-brand-limeGreen flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">&check;</span>
              <span class="text-xs sm:text-sm text-gray-200">Structured specification tables &amp; downloadable CAD/PDF catalogs.</span>
            </div>
            <div class="p-4 rounded-xl bg-white/5 border border-white/10 flex items-start gap-3">
              <span class="w-5 h-5 rounded-full bg-brand-growthGreen/25 text-brand-limeGreen flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">&check;</span>
              <span class="text-xs sm:text-sm text-gray-200">Clean H1–H4 semantic hierarchy and topical internal link siloing.</span>
            </div>
            <div class="p-4 rounded-xl bg-white/5 border border-white/10 flex items-start gap-3">
              <span class="w-5 h-5 rounded-full bg-brand-growthGreen/25 text-brand-limeGreen flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">&check;</span>
              <span class="text-xs sm:text-sm text-gray-200">JSON-LD Structured Data (Product, LocalBusiness, Organization, FAQPage).</span>
            </div>
          </div>
        </div>

        {{-- Panel 2 --}}
        <div id="pillar-2" class="pillar-content hidden">
          <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <span class="px-3 py-1 rounded-full bg-brand-growthGreen/20 border border-brand-growthGreen/40 text-brand-limeGreen text-xs font-bold uppercase tracking-wider">Pillar 02 &bull; Authority Building</span>
            <span class="text-xs text-gray-400">Editorial &amp; Trade Trust Signals</span>
          </div>
          <h3 class="font-display font-bold text-2xl sm:text-3xl text-white mb-3">Off-Page SEO &amp; Domain Authority</h3>
          <p class="text-sm sm:text-base text-gray-300 leading-relaxed mb-7">
            Securing high-authority editorial backlinks from engineering portals, regional manufacturing associations, and trade registries so Google elevates your domain over established competitors.
          </p>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="p-4 rounded-xl bg-white/5 border border-white/10 flex items-start gap-3">
              <span class="w-5 h-5 rounded-full bg-brand-growthGreen/25 text-brand-limeGreen flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">&check;</span>
              <span class="text-xs sm:text-sm text-gray-200">Placements in verified manufacturing directories &amp; export trade portals.</span>
            </div>
            <div class="p-4 rounded-xl bg-white/5 border border-white/10 flex items-start gap-3">
              <span class="w-5 h-5 rounded-full bg-brand-growthGreen/25 text-brand-limeGreen flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">&check;</span>
              <span class="text-xs sm:text-sm text-gray-200">B2B Digital PR &amp; technical thought-leadership guest publications.</span>
            </div>
            <div class="p-4 rounded-xl bg-white/5 border border-white/10 flex items-start gap-3">
              <span class="w-5 h-5 rounded-full bg-brand-growthGreen/25 text-brand-limeGreen flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">&check;</span>
              <span class="text-xs sm:text-sm text-gray-200">Competitor backlink-gap reverse engineering for high-DR referrals.</span>
            </div>
            <div class="p-4 rounded-xl bg-white/5 border border-white/10 flex items-start gap-3">
              <span class="w-5 h-5 rounded-full bg-brand-growthGreen/25 text-brand-limeGreen flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">&check;</span>
              <span class="text-xs sm:text-sm text-gray-200">Strict 100% white-hat outreach safe against search core updates.</span>
            </div>
          </div>
        </div>

        {{-- Panel 3 --}}
        <div id="pillar-3" class="pillar-content hidden">
          <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <span class="px-3 py-1 rounded-full bg-brand-growthGreen/20 border border-brand-growthGreen/40 text-brand-limeGreen text-xs font-bold uppercase tracking-wider">Pillar 03 &bull; Code &amp; Speed</span>
            <span class="text-xs text-gray-400">Crawl Budget &amp; Core Web Vitals</span>
          </div>
          <h3 class="font-display font-bold text-2xl sm:text-3xl text-white mb-3">Technical SEO &amp; Core Web Vitals</h3>
          <p class="text-sm sm:text-base text-gray-300 leading-relaxed mb-7">
            Clean server-side rendering, sub-second asset delivery, and error-free indexation engineering that allow search bots to index every product line effortlessly.
          </p>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="p-4 rounded-xl bg-white/5 border border-white/10 flex items-start gap-3">
              <span class="w-5 h-5 rounded-full bg-brand-growthGreen/25 text-brand-limeGreen flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">&check;</span>
              <span class="text-xs sm:text-sm text-gray-200">Sub-second page load tuning passing Core Web Vitals benchmarks.</span>
            </div>
            <div class="p-4 rounded-xl bg-white/5 border border-white/10 flex items-start gap-3">
              <span class="w-5 h-5 rounded-full bg-brand-growthGreen/25 text-brand-limeGreen flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">&check;</span>
              <span class="text-xs sm:text-sm text-gray-200">Dynamic XML sitemaps &amp; strict canonical URL governance.</span>
            </div>
            <div class="p-4 rounded-xl bg-white/5 border border-white/10 flex items-start gap-3">
              <span class="w-5 h-5 rounded-full bg-brand-growthGreen/25 text-brand-limeGreen flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">&check;</span>
              <span class="text-xs sm:text-sm text-gray-200">Elimination of redirect chains, crawl traps, and 404 dead-ends.</span>
            </div>
            <div class="p-4 rounded-xl bg-white/5 border border-white/10 flex items-start gap-3">
              <span class="w-5 h-5 rounded-full bg-brand-growthGreen/25 text-brand-limeGreen flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">&check;</span>
              <span class="text-xs sm:text-sm text-gray-200">Mobile-first indexing &amp; instant new-product index submission.</span>
            </div>
          </div>
        </div>

        {{-- Panel 4 --}}
        <div id="pillar-4" class="pillar-content hidden">
          <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <span class="px-3 py-1 rounded-full bg-brand-growthGreen/20 border border-brand-growthGreen/40 text-brand-limeGreen text-xs font-bold uppercase tracking-wider">Pillar 04 &bull; {{ $locationName }} Focus</span>
            <span class="text-xs text-gray-400">Cluster &amp; Geo-Intent Domination</span>
          </div>
          <h3 class="font-display font-bold text-2xl sm:text-3xl text-white mb-3">Local &amp; Regional SEO in {{ $locationName }}</h3>
          <p class="text-sm sm:text-base text-gray-300 leading-relaxed mb-7">
            Positioning your facility directly in front of procurement officers, plant heads, and distributors searching specifically for vetted manufacturers and B2B partners in {{ $locationName }}.
          </p>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="p-4 rounded-xl bg-white/5 border border-white/10 flex items-start gap-3">
              <span class="w-5 h-5 rounded-full bg-brand-growthGreen/25 text-brand-limeGreen flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">&check;</span>
              <span class="text-xs sm:text-sm text-gray-200">Google Business Profile optimization for {{ $locationName }} plant &amp; office hubs.</span>
            </div>
            <div class="p-4 rounded-xl bg-white/5 border border-white/10 flex items-start gap-3">
              <span class="w-5 h-5 rounded-full bg-brand-growthGreen/25 text-brand-limeGreen flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">&check;</span>
              <span class="text-xs sm:text-sm text-gray-200">Consistent NAP citations across regional GIDC/industrial cluster portals.</span>
            </div>
            <div class="p-4 rounded-xl bg-white/5 border border-white/10 flex items-start gap-3">
              <span class="w-5 h-5 rounded-full bg-brand-growthGreen/25 text-brand-limeGreen flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">&check;</span>
              <span class="text-xs sm:text-sm text-gray-200">Geo-targeted service hubs capturing regional &amp; export supplier queries.</span>
            </div>
            <div class="p-4 rounded-xl bg-white/5 border border-white/10 flex items-start gap-3">
              <span class="w-5 h-5 rounded-full bg-brand-growthGreen/25 text-brand-limeGreen flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">&check;</span>
              <span class="text-xs sm:text-sm text-gray-200">Google Maps 3-Pack authority for local industrial &amp; vendor searches.</span>
            </div>
          </div>
        </div>

        <div class="mt-8 pt-6 border-t border-white/10 flex flex-wrap items-center justify-between gap-4">
          <span class="text-xs text-gray-400">Need a tailored roadmap for {{ $locationName }}?</span>
          <a href="#audit" class="text-xs sm:text-sm font-bold text-brand-limeGreen hover:underline inline-flex items-center gap-1.5">
            <span>Schedule Free Strategy Review</span>
            <span>&rarr;</span>
          </a>
        </div>
      </div>

    </div>
  </div>
</section>


{{-- ==========================================
     SECTION 04 — OUR PROCESS (VERTICAL CONNECTED TIMELINE)
=========================================== --}}
<section class="py-16 sm:py-24 bg-[#F4F7F5] text-brand-midnightNavy">
  <div class="max-w-[1240px] mx-auto px-4 sm:px-6">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">

      {{-- Left Sticky Overview --}}
      <div class="lg:col-span-5 lg:sticky lg:top-28">
        <span class="text-xs font-bold uppercase tracking-widest text-brand-growthGreen block mb-2">OUR PROCESS</span>
        <h2 class="font-display font-extrabold text-2xl sm:text-3xl md:text-4xl text-brand-midnightNavy tracking-tight leading-tight mb-4">
          The 5-Step {{ $locationName }} B2B Growth Roadmap
        </h2>
        <p class="text-sm sm:text-base text-brand-slateGrey leading-relaxed mb-8">
          A disciplined, transparent execution sequence engineered to turn search visibility into compounding commercial RFQ velocity.
        </p>

        <div class="p-6 rounded-2xl bg-white border border-gray-200/80 shadow-sm space-y-4">
          <div class="flex items-center justify-between text-xs border-b border-gray-100 pb-3">
            <span class="font-bold text-brand-midnightNavy uppercase tracking-wider">Weeks 1–2</span>
            <span class="text-brand-growthGreen font-semibold">Technical &amp; Market Audit</span>
          </div>
          <div class="flex items-center justify-between text-xs border-b border-gray-100 pb-3">
            <span class="font-bold text-brand-midnightNavy uppercase tracking-wider">Months 1–2</span>
            <span class="text-brand-deepTeal font-semibold">Architecture &amp; On-Page Deploy</span>
          </div>
          <div class="flex items-center justify-between text-xs">
            <span class="font-bold text-brand-midnightNavy uppercase tracking-wider">Month 3+</span>
            <span class="text-brand-growthGreen font-semibold">Authority &amp; Inbound RFQs</span>
          </div>
        </div>
      </div>

      {{-- Right Vertical Stepper --}}
      <div class="lg:col-span-7 space-y-5">
        @php
          $roadmapSteps = [
            ['01', 'Audit & Diagnostic', 'Exhaustive crawl of site architecture, indexation bottlenecks, Core Web Vitals speed roadblocks, and competitor market share in ' . $locationName . '.'],
            ['02', 'Keyword & Intent Gap Analysis', 'Deconstructing what industrial procurement heads and B2B buyers type into Google when shortlisting suppliers.'],
            ['03', 'On-Site Optimization & Schema', 'Restructuring service/product taxonomy, rewriting commercial copy, and deploying structured JSON-LD schema markup.'],
            ['04', 'Regional Authority & Digital PR', 'Executing ethical link placements across verified manufacturing journals, national B2B portals, and regional business registries.'],
            ['05', 'Conversion Tracking & ROI Attribution', 'Monthly executive reporting tracking keyword rankings, organic sessions, phone calls, and qualified RFQ form submissions.'],
          ];
        @endphp

        @foreach($roadmapSteps as [$num, $title, $desc])
          <div class="flex gap-4 sm:gap-5 items-start p-6 rounded-2xl bg-white border border-gray-200/80 hover:border-brand-growthGreen/60 hover:shadow-md transition-all">
            <div class="w-12 h-12 rounded-2xl bg-brand-growthGreen/10 border border-brand-growthGreen/25 text-brand-growthGreen font-display font-extrabold text-lg flex items-center justify-center shrink-0">
              {{ $num }}
            </div>
            <div>
              <h3 class="font-display font-bold text-base sm:text-lg text-brand-midnightNavy mb-1.5">{{ $title }}</h3>
              <p class="text-xs sm:text-sm text-brand-slateGrey leading-relaxed">{{ $desc }}</p>
            </div>
          </div>
        @endforeach
      </div>

    </div>
  </div>
</section>


{{-- ==========================================
     SECTION 05 — BENEFITS OF SEO FOR YOUR BUSINESS (EDITORIAL BENTO)
=========================================== --}}
<section class="py-16 sm:py-24 bg-white text-brand-midnightNavy">
  <div class="max-w-[1240px] mx-auto px-4 sm:px-6">

    {{-- Magazine Header Split --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-end mb-12">
      <div class="lg:col-span-7">
        <span class="text-xs font-bold uppercase tracking-widest text-brand-growthGreen block mb-2">BENEFITS OF SEO FOR YOUR BUSINESS</span>
        <h2 class="font-display font-extrabold text-2xl sm:text-3xl md:text-4xl text-brand-midnightNavy tracking-tight leading-tight">
          Why Leading {{ $locationName }} Enterprises Treat Organic Search as an Asset
        </h2>
      </div>
      <div class="lg:col-span-5">
        <p class="text-sm sm:text-base text-brand-slateGrey leading-relaxed">
          Paid clicks stop the moment ad budgets pause. Organic search authority compounds month over month into a permanent inbound sales moat.
        </p>
      </div>
    </div>

    {{-- Asymmetric Bento: 4 Benefit Cards Left + Visual Feature Right --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">

      <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div class="p-6 rounded-2xl bg-[#F4F7F5] border border-gray-200/80 hover:border-brand-growthGreen/50 transition-all">
          <div class="w-10 h-10 rounded-xl bg-brand-growthGreen/15 text-brand-growthGreen flex items-center justify-center mb-4">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          </div>
          <h3 class="font-display font-bold text-base sm:text-lg text-brand-midnightNavy mb-2">High-Intent RFQ Shortlisting</h3>
          <p class="text-xs sm:text-sm text-brand-slateGrey leading-relaxed">
            When procurement managers search for certified suppliers, ranking in top organic results earns direct placement on vendor shortlists.
          </p>
        </div>

        <div class="p-6 rounded-2xl bg-[#F4F7F5] border border-gray-200/80 hover:border-brand-growthGreen/50 transition-all">
          <div class="w-10 h-10 rounded-xl bg-brand-deepTeal/15 text-brand-deepTeal flex items-center justify-center mb-4">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
          </div>
          <h3 class="font-display font-bold text-base sm:text-lg text-brand-midnightNavy mb-2">Lower Acquisition Cost</h3>
          <p class="text-xs sm:text-sm text-brand-slateGrey leading-relaxed">
            Reduce reliance on expensive ₹150–₹500 PPC clicks with evergreen organic positions driving inquiries at zero incremental click cost.
          </p>
        </div>

        <div class="p-6 rounded-2xl bg-[#F4F7F5] border border-gray-200/80 hover:border-brand-growthGreen/50 transition-all">
          <div class="w-10 h-10 rounded-xl bg-[#e67026]/15 text-[#e67026] flex items-center justify-center mb-4">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          </div>
          <h3 class="font-display font-bold text-base sm:text-lg text-brand-midnightNavy mb-2">Domestic &amp; Global Export Reach</h3>
          <p class="text-xs sm:text-sm text-brand-slateGrey leading-relaxed">
            Capture buyers in {{ $locationName }}, pan-India hubs, and international importers searching for Indian OEM partners online.
          </p>
        </div>

        <div class="p-6 rounded-2xl bg-[#F4F7F5] border border-gray-200/80 hover:border-brand-growthGreen/50 transition-all">
          <div class="w-10 h-10 rounded-xl bg-[#7c3aed]/15 text-[#7c3aed] flex items-center justify-center mb-4">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
          </div>
          <h3 class="font-display font-bold text-base sm:text-lg text-brand-midnightNavy mb-2">Long-Term Brand Credibility</h3>
          <p class="text-xs sm:text-sm text-brand-slateGrey leading-relaxed">
            Consistent page-one authority builds immediate trust with engineering consultants, distributors, and enterprise boards.
          </p>
        </div>
      </div>

      {{-- Visual Analytics Card (Right) --}}
      <div class="lg:col-span-5 relative group">
        <div class="relative h-full min-h-[380px] rounded-3xl overflow-hidden shadow-2xl border border-gray-200/80 bg-[#07191D] img-zoom-container">
          <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1000&q=80" alt="Rise O Solution {{ $locationName }} Search Analytics" class="w-full h-full object-cover img-zoom transition-transform duration-700 group-hover:scale-105">
          <div class="absolute inset-0 bg-gradient-to-t from-[#07191D]/90 via-[#07191D]/30 to-transparent"></div>

          <div class="absolute top-5 left-5">
            <span class="inline-flex items-center gap-2 bg-[#07191D]/85 backdrop-blur-md border border-white/15 px-3.5 py-1.5 rounded-full text-xs font-bold text-brand-limeGreen">
              <span class="w-2 h-2 rounded-full bg-brand-limeGreen animate-pulse"></span>
              Asset-Class Organic Growth
            </span>
          </div>

          <div class="absolute bottom-5 left-5 right-5 p-5 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 text-white flex items-center justify-between gap-4">
            <div>
              <span class="text-[11px] font-bold uppercase tracking-wider text-brand-limeGreen block">{{ $locationName }} Pipeline</span>
              <span class="text-xs sm:text-sm font-semibold text-white">Verified Inbound RFQs</span>
            </div>
            <div class="text-right shrink-0">
              <div class="text-[11px] text-gray-300 uppercase">Avg Multiplier</div>
              <div class="text-xl font-extrabold font-display text-brand-limeGreen">+4.8x RFQs</div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


{{-- ==========================================
     SECTION 06 — MID-PAGE CONVERSION RIBBON
=========================================== --}}
<section class="py-12 sm:py-16 bg-gradient-to-r from-[#07191D] via-[#092B28] to-[#07191D] text-white border-t border-b border-white/10">
  <div class="max-w-[1240px] mx-auto px-4 sm:px-6 flex flex-col lg:flex-row items-center justify-between gap-8">
    <div class="max-w-2xl text-center lg:text-left">
      <span class="text-xs font-bold uppercase tracking-widest text-brand-limeGreen block mb-2">ACCELERATED REGIONAL GROWTH</span>
      <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-white tracking-tight mb-2">
        Ready to Turn Search Into Your #1 Sales Channel in {{ $locationName }}?
      </h2>
      <p class="text-sm text-gray-300">
        Get a confidential search &amp; competitor gap diagnostic from our senior technical growth team.
      </p>
    </div>
    <div class="flex flex-col sm:flex-row items-center gap-3.5 shrink-0 w-full lg:w-auto justify-center">
      <a href="#audit" class="w-full sm:w-auto bg-gradient-growth hover:shadow-lg hover:shadow-brand-growthGreen/30 text-white font-bold text-sm px-7 py-3.5 rounded-full text-center transition-all">
        Claim Free SEO Audit
      </a>
      <a href="{{ route('contact.index') }}" class="w-full sm:w-auto bg-white/10 hover:bg-white/15 border border-white/20 text-white font-semibold text-sm px-7 py-3.5 rounded-full text-center transition-colors">
        Schedule Discovery Call
      </a>
    </div>
  </div>
</section>


{{-- ==========================================
     SECTION 07 — WHY CHOOSE RISE O SOLUTION (VISUAL LEFT + STACKED ROWS RIGHT)
=========================================== --}}
<section class="py-16 sm:py-24 bg-[#F4F7F5] text-brand-midnightNavy">
  <div class="max-w-[1240px] mx-auto px-4 sm:px-6">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">

      {{-- Left: Robotics & Precision Engineering Visual --}}
      <div class="lg:col-span-5 relative group">
        <div class="relative rounded-3xl overflow-hidden shadow-2xl border border-gray-200/80 bg-[#07191D] img-zoom-container">
          <img src="https://images.unsplash.com/photo-1581092580497-e0d23cbdf1dc?auto=format&fit=crop&w=1000&q=80" alt="Rise O Solution Precision Engineering Standard" class="w-full h-[460px] object-cover img-zoom transition-transform duration-700 group-hover:scale-105">
          <div class="absolute inset-0 bg-gradient-to-t from-[#07191D]/90 via-[#07191D]/30 to-transparent"></div>

          <div class="absolute top-5 left-5">
            <span class="inline-flex items-center gap-2 bg-[#07191D]/85 backdrop-blur-md border border-white/15 px-3.5 py-1.5 rounded-full text-xs font-bold text-brand-limeGreen">
              <span class="w-2 h-2 rounded-full bg-brand-limeGreen animate-pulse"></span>
              Precision Engineering Standard
            </span>
          </div>

          <div class="absolute bottom-5 left-5 right-5 p-5 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 text-white flex items-center justify-between gap-4">
            <div>
              <span class="text-[11px] font-bold uppercase tracking-wider text-brand-limeGreen block">Direct Access</span>
              <span class="text-xs sm:text-sm font-semibold text-white">Zero Junior Hand-offs</span>
            </div>
            <div class="text-right shrink-0">
              <div class="text-[11px] text-gray-300 uppercase">OEM Experience</div>
              <div class="text-xl font-extrabold font-display text-brand-limeGreen">12+ Years</div>
            </div>
          </div>
        </div>
      </div>

      {{-- Right: Clean Divider-Separated Advantage Stack --}}
      <div class="lg:col-span-7">
        <span class="text-xs font-bold uppercase tracking-widest text-brand-growthGreen block mb-2">WHY CHOOSE RISE O SOLUTION</span>
        <h2 class="font-display font-extrabold text-2xl sm:text-3xl md:text-4xl text-brand-midnightNavy tracking-tight leading-tight mb-4">
          Engineered Specifically for Long B2B Sales Cycles
        </h2>
        <p class="text-sm sm:text-base text-brand-slateGrey leading-relaxed mb-8">
          Generic consumer agencies focus on vanity impressions. We build measurable commercial systems tailored to technical products and regional decision makers.
        </p>

        <div class="bg-white rounded-3xl border border-gray-200/80 shadow-sm divide-y divide-gray-100">
          <div class="p-6 flex items-start gap-4">
            <span class="w-10 h-10 rounded-xl bg-brand-growthGreen text-white font-bold text-sm flex items-center justify-center shrink-0">01</span>
            <div>
              <h3 class="font-display font-bold text-base sm:text-lg text-brand-midnightNavy mb-1">Deep Industrial &amp; B2B Specialization</h3>
              <p class="text-xs sm:text-sm text-brand-slateGrey leading-relaxed">We understand ISO certifications, technical spec sheets, and distributor networks across {{ $locationName }} and pan-India clusters.</p>
            </div>
          </div>

          <div class="p-6 flex items-start gap-4">
            <span class="w-10 h-10 rounded-xl bg-brand-deepTeal text-white font-bold text-sm flex items-center justify-center shrink-0">02</span>
            <div>
              <h3 class="font-display font-bold text-base sm:text-lg text-brand-midnightNavy mb-1">In-House Engineering &amp; Performance Team</h3>
              <p class="text-xs sm:text-sm text-brand-slateGrey leading-relaxed">Real developers and technical SEO engineers collaborate directly on source code, speed architecture, and schema implementation.</p>
            </div>
          </div>

          <div class="p-6 flex items-start gap-4">
            <span class="w-10 h-10 rounded-xl bg-[#070b0c] text-white font-bold text-sm flex items-center justify-center shrink-0">03</span>
            <div>
              <h3 class="font-display font-bold text-base sm:text-lg text-brand-midnightNavy mb-1">Transparent RFQ &amp; Revenue Attribution</h3>
              <p class="text-xs sm:text-sm text-brand-slateGrey leading-relaxed">Every dollar and rupee is tracked against verified phone calls, spec downloads, and commercial RFQ submissions.</p>
            </div>
          </div>

          <div class="p-6 flex items-start gap-4">
            <span class="w-10 h-10 rounded-xl bg-[#e67026] text-white font-bold text-sm flex items-center justify-center shrink-0">04</span>
            <div>
              <h3 class="font-display font-bold text-base sm:text-lg text-brand-midnightNavy mb-1">Dedicated Senior Growth Strategist</h3>
              <p class="text-xs sm:text-sm text-brand-slateGrey leading-relaxed">Direct partnership with senior B2B growth directors guiding your brand, search, paid media, and website together.</p>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


{{-- ==========================================
     SECTION 08 — SEO CASE STUDIES (FEATURED WIDE + 2-COL GRID)
=========================================== --}}
<section class="py-16 sm:py-24 bg-[#070b0c] text-white border-t border-b border-white/10">
  <div class="max-w-[1240px] mx-auto px-4 sm:px-6">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
      <div>
        <span class="text-xs font-bold uppercase tracking-widest text-brand-limeGreen block mb-2">PROVEN B2B IMPACT</span>
        <h2 class="font-display font-extrabold text-2xl sm:text-3xl md:text-4xl text-white tracking-tight">
          Verified Case Studies &amp; Growth Outcomes
        </h2>
      </div>
      <a href="{{ route('portfolio.index') }}" class="text-sm font-bold text-brand-limeGreen hover:underline inline-flex items-center gap-1.5 shrink-0">
        <span>View All Case Studies</span>
        <span>&rarr;</span>
      </a>
    </div>

    {{-- Featured Wide Horizontal Case Card --}}
    <div class="p-8 sm:p-10 rounded-3xl bg-gradient-to-r from-[#101416] to-[#0b1f24] border border-white/10 hover:border-brand-growthGreen/50 transition-all mb-6 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
      <div class="lg:col-span-8">
        <span class="bg-brand-growthGreen/20 text-brand-limeGreen border border-brand-growthGreen/30 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider inline-block mb-4">
          FEATURED CASE &bull; HEAVY MACHINERY
        </span>
        <h3 class="font-display font-bold text-2xl text-white mb-3">Hydraulic Press &amp; Industrial Automation OEM</h3>
        <p class="text-sm text-gray-300 leading-relaxed max-w-2xl">
          Ranked page 1 for 18 high-tonnage hydraulic press and industrial automation terms across Gujarat and major Indian manufacturing hubs, replacing broker reliance with 15+ direct plant purchase RFQs every month.
        </p>
      </div>
      <div class="lg:col-span-4 grid grid-cols-2 gap-4 bg-white/5 border border-white/10 rounded-2xl p-5">
        <div>
          <div class="font-display font-extrabold text-3xl text-brand-limeGreen">+320%</div>
          <div class="text-[11px] text-gray-400 font-semibold uppercase mt-1">Organic Traffic</div>
        </div>
        <div>
          <div class="font-display font-extrabold text-3xl text-white">4.2x</div>
          <div class="text-[11px] text-gray-400 font-semibold uppercase mt-1">RFQ Growth</div>
        </div>
      </div>
    </div>

    {{-- Secondary 2-Column Case Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <div class="p-8 rounded-3xl bg-[#101416] border border-white/10 hover:border-brand-growthGreen/50 transition-all flex flex-col justify-between">
        <div>
          <span class="bg-brand-deepTeal/30 text-white border border-brand-deepTeal/40 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider inline-block mb-4">
            PRECISION ENGINEERING
          </span>
          <h3 class="font-display font-bold text-xl text-white mb-2">CNC Turned Components Exporter</h3>
          <p class="text-xs sm:text-sm text-gray-400 leading-relaxed mb-6">
            Built technical tolerance schema and downloadable CAD spec libraries that outranked 30-year legacy OEM competitors for global buyer searches.
          </p>
        </div>
        <div class="pt-5 border-t border-white/10 grid grid-cols-2 gap-4">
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

      <div class="p-8 rounded-3xl bg-[#101416] border border-white/10 hover:border-brand-growthGreen/50 transition-all flex flex-col justify-between">
        <div>
          <span class="bg-[#e67026]/20 text-[#e67026] border border-[#e67026]/30 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider inline-block mb-4">
            INDUSTRIAL VALVES
          </span>
          <h3 class="font-display font-bold text-xl text-white mb-2">Forged Steel Valve Manufacturer</h3>
          <p class="text-xs sm:text-sm text-gray-400 leading-relaxed mb-6">
            Consolidated 60+ scattered valve specification datasheets into a unified, lightning-fast product hub attracting EPC &amp; petrochemical tenders.
          </p>
        </div>
        <div class="pt-5 border-t border-white/10 grid grid-cols-2 gap-4">
          <div>
            <div class="font-display font-extrabold text-2xl text-brand-limeGreen">+190%</div>
            <div class="text-[11px] text-gray-400 font-semibold uppercase">Search Footprint</div>
          </div>
          <div>
            <div class="font-display font-extrabold text-2xl text-white">#1 Rank</div>
            <div class="text-[11px] text-gray-400 font-semibold uppercase">14 Core Terms</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


{{-- ==========================================
     SECTION 09 — INDUSTRIES WE SERVE (2-COL HORIZONTAL DIRECTORY)
=========================================== --}}
<section class="py-16 sm:py-24 bg-white text-brand-midnightNavy">
  <div class="max-w-[1240px] mx-auto px-4 sm:px-6">
    <div class="text-center max-w-3xl mx-auto mb-12 sm:mb-16">
      <span class="text-xs font-bold uppercase tracking-widest text-brand-growthGreen block mb-2">INDUSTRIES IN {{ strtoupper($locationName) }}</span>
      <h2 class="font-display font-extrabold text-2xl sm:text-3xl md:text-4xl text-brand-midnightNavy tracking-tight leading-tight mb-3">
        Tailored Growth Systems Across Core B2B Verticals
      </h2>
      <p class="text-sm sm:text-base text-brand-slateGrey leading-relaxed">
        Every industrial sector has distinct buyer workflows and technical terminology. Our frameworks adapt directly to your domain.
      </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
      @php
        $verticals = [
          ['manufacturing-industrial', 'Manufacturing & Heavy Machinery', 'Hydraulic presses, packaging machinery, textile equipment, and custom assembly plants.', 'bg-brand-growthGreen/15 text-brand-growthGreen'],
          ['engineering-machinery', 'Engineering & Industrial Automation', 'Robotics integrators, conveyor lines, PLC panels, and precision contract machining.', 'bg-brand-deepTeal/15 text-brand-deepTeal'],
          ['steel-metal', 'Steel, Metals & Fabrication', 'Stainless steel coils, structural steel fabrication, industrial forgings, and foundries.', 'bg-[#e67026]/15 text-[#e67026]'],
          ['automotive-ancillaries', 'Automotive & Ancillary Suppliers', 'Tier-1 & Tier-2 component manufacturers, sheet metal stampings, gears, and fasteners.', 'bg-[#2563eb]/15 text-[#2563eb]'],
          ['chemical-pharma', 'Chemical, Polymers & Pharma', 'Specialty chemicals, masterbatches, APIs, cleanroom systems, and laboratory equipment.', 'bg-[#059669]/15 text-[#059669]'],
          [null, 'Electrical & Power Equipment', 'Transformers, switchgear, control panels, solar mounting structures, and cable systems.', 'bg-[#d97706]/15 text-[#d97706]'],
        ];
      @endphp

      @foreach($verticals as [$slug, $title, $desc, $badgeClasses])
        <a href="{{ $slug ? route('industries.show', $slug) : route('industries.index') }}"
           class="group flex items-start justify-between gap-4 p-6 rounded-2xl bg-[#F4F7F5] border border-gray-200/80 hover:bg-white hover:border-brand-growthGreen hover:shadow-lg transition-all">
          <div class="flex items-start gap-4">
            <div class="w-11 h-11 rounded-xl {{ $badgeClasses }} flex items-center justify-center font-bold shrink-0">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
            <div>
              <h3 class="font-display font-bold text-base sm:text-lg text-brand-midnightNavy group-hover:text-brand-growthGreen transition-colors mb-1">{{ $title }}</h3>
              <p class="text-xs sm:text-sm text-brand-slateGrey leading-relaxed">{{ $desc }}</p>
            </div>
          </div>
          <span class="text-gray-400 group-hover:text-brand-growthGreen group-hover:translate-x-1 transition-all font-bold text-lg shrink-0">&rarr;</span>
        </a>
      @endforeach
    </div>
  </div>
</section>


{{-- ==========================================
     SECTION 10 — FAQ ACCORDION (2-COL STICKY INTRO LEFT + QUESTIONS RIGHT)
=========================================== --}}
<section class="py-16 sm:py-24 bg-[#F4F7F5] text-brand-midnightNavy">
  <div class="max-w-[1240px] mx-auto px-4 sm:px-6">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">

      {{-- Left Sticky Intro --}}
      <div class="lg:col-span-4 lg:sticky lg:top-28">
        <span class="text-xs font-bold uppercase tracking-widest text-brand-growthGreen block mb-2">FREQUENTLY ASKED QUESTIONS</span>
        <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-brand-midnightNavy tracking-tight leading-tight mb-4">
          Questions B2B Leaders in {{ $locationName }} Ask Us
        </h2>
        <p class="text-sm text-brand-slateGrey leading-relaxed mb-6">
          Everything you need to know about timelines, deliverables, local vs. export targeting, and measurable ROI.
        </p>

        <div class="p-6 rounded-2xl bg-[#0b181e] text-white">
          <div class="text-xs font-bold uppercase tracking-wider text-brand-limeGreen mb-1">Direct Consultation</div>
          <p class="text-xs text-gray-300 leading-relaxed mb-4">Have a technical question about your current website or market visibility?</p>
          <a href="{{ route('contact.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-white bg-brand-growthGreen hover:bg-brand-deepTeal px-4 py-2.5 rounded-full transition-colors">
            <span>Ask Our Growth Team</span>
            <span>&rarr;</span>
          </a>
        </div>
      </div>

      {{-- Right Accordion --}}
      <div class="lg:col-span-8 space-y-3.5">
        @php
          $faqs = [
            ["How can dedicated location targeting help our business in {$locationName}?", "By aligning your website structure, Google Business Profile, technical schema, and commercial pages with regional search terms and industrial cluster keywords, buyers in {$locationName} and sourcing teams searching for suppliers in the region find you before brokers or aggregators."],
            ["How long does it take to see tangible ranking and RFQ improvements?", "Technical crawl health and long-tail specification query gains typically begin within 45–60 days. High-intent primary commercial keywords generally reach competitive page-1 positions between months 4 and 6."],
            ["How is B2B / Industrial SEO different from consumer B2C SEO?", "B2C SEO chases high-volume consumer clicks. B2B industrial SEO targets technical product specs, OEM tolerances, compliance certifications, and procurement intent where even a handful of qualified leads represent major annual contracts."],
            ["Can you also target national and international export buyers alongside {$locationName}?", "Yes. We architect multi-tier regional landing clusters and international export pages alongside local SEO so you capture domestic industrial buyers as well as overseas procurement directors in Europe, USA, and the Middle East."],
            ["What is included in your ongoing monthly engagement?", "Continuous Core Web Vitals optimization, semantic on-page updates, technical schema maintenance, editorial authority link acquisition, and transparent monthly RFQ pipeline attribution reports."],
          ];
        @endphp

        @foreach($faqs as [$q, $a])
          <div class="faq-item bg-white rounded-2xl border border-gray-200/80 overflow-hidden shadow-sm">
            <button type="button" class="faq-toggle w-full p-6 text-left flex items-center justify-between gap-4 font-display font-bold text-base sm:text-lg text-brand-midnightNavy hover:text-brand-growthGreen transition-colors" aria-expanded="false">
              <span>{{ $q }}</span>
              <svg class="faq-icon w-5 h-5 text-gray-400 shrink-0 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div class="faq-content hidden px-6 pb-6 text-xs sm:text-sm text-brand-slateGrey leading-relaxed border-t border-gray-100 pt-4">
              {{ $a }}
            </div>
          </div>
        @endforeach
      </div>

    </div>
  </div>
</section>


{{-- ==========================================
     SECTION 11 — FINAL BOTTOM CTA
=========================================== --}}
<section class="py-16 sm:py-24 bg-[#070b0c] text-white border-t border-white/10 relative overflow-hidden">
  <div class="max-w-[1000px] mx-auto px-4 sm:px-6 relative z-10 text-center">
    <span class="inline-flex items-center gap-2 bg-[#182124] border border-brand-growthGreen/30 text-brand-limeGreen px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider mb-5">
      READY FOR {{ strtoupper($locationName) }} MARKET LEADERSHIP?
    </span>
    <h2 class="font-display font-extrabold text-2xl sm:text-3xl md:text-4xl lg:text-5xl text-white tracking-tight leading-tight mb-4">
      Claim Your Free Technical Growth Audit
    </h2>
    <p class="text-sm sm:text-base text-gray-300 max-w-2xl mx-auto leading-relaxed mb-8">
      Let our senior growth team show you where your business is losing qualified B2B inquiries in {{ $locationName }} — and your prioritized 90-day roadmap to capture them.
    </p>

    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
      <a href="#audit" class="w-full sm:w-auto bg-gradient-growth hover:shadow-lg hover:shadow-brand-growthGreen/30 text-white font-bold text-sm px-8 py-4 rounded-full transition-all">
        Request Free {{ $locationName }} Audit
      </a>
      <a href="{{ route('contact.index') }}" class="w-full sm:w-auto bg-white/5 hover:bg-white/10 border border-white/15 text-white font-semibold text-sm px-8 py-4 rounded-full transition-colors">
        Contact Our Vadodara Team
      </a>
    </div>
  </div>
</section>

@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    // 1. Pillar Side-Tab Switcher
    const tabBtns = document.querySelectorAll('.pillar-tab-btn');
    const tabPanels = document.querySelectorAll('.pillar-content');

    tabBtns.forEach(btn => {
      btn.addEventListener('click', function () {
        const targetId = this.getAttribute('data-pillar-target');

        tabBtns.forEach(b => {
          b.classList.remove('bg-[#10262b]', 'border-brand-limeGreen/60', 'text-white', 'shadow-lg');
          b.classList.add('bg-[#0c1b1f]', 'border-white/10', 'text-gray-300');
          const label = b.querySelector('span');
          if (label) {
            label.classList.remove('text-brand-limeGreen');
            label.classList.add('text-gray-400');
          }
        });

        this.classList.remove('bg-[#0c1b1f]', 'border-white/10', 'text-gray-300');
        this.classList.add('bg-[#10262b]', 'border-brand-limeGreen/60', 'text-white', 'shadow-lg');
        const activeLabel = this.querySelector('span');
        if (activeLabel) {
          activeLabel.classList.remove('text-gray-400');
          activeLabel.classList.add('text-brand-limeGreen');
        }

        tabPanels.forEach(panel => {
          panel.classList.add('hidden');
          panel.classList.remove('block');
        });

        const activePanel = document.getElementById(targetId);
        if (activePanel) {
          activePanel.classList.remove('hidden');
          activePanel.classList.add('block');
        }
      });
    });

    // 2. FAQ Accordion Toggle
    const toggles = document.querySelectorAll('.faq-toggle');
    toggles.forEach(toggle => {
      toggle.addEventListener('click', function () {
        const item = this.closest('.faq-item');
        const content = item.querySelector('.faq-content');
        const icon = item.querySelector('.faq-icon');
        const isHidden = content.classList.contains('hidden');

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
