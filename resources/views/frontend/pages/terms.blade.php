@extends('layouts.frontend')

@section('content')
{{-- Inner Hero Header --}}
<section class="relative bg-[#070b0c] pt-28 pb-16 sm:pt-36 sm:pb-20 md:pt-44 md:pb-28 border-b border-white/10 overflow-hidden z-10">
  <!-- Hero Background Image (Exact Match) -->
  <div class="absolute inset-0 bg-cover bg-center bg-no-repeat pointer-events-none -z-10" style="background-image: url('{{ asset('assets/images/hero-bg.jpg') }}');"></div>
  <div class="absolute inset-0 bg-gradient-to-b from-[#070b0c]/70 via-[#070b0c]/40 to-[#070b0c] pointer-events-none -z-10"></div>
  <!-- Smooth Bottom Gradient to prevent severed background image arcs -->
  <div class="absolute inset-x-0 bottom-0 h-36 bg-gradient-to-t from-[#070b0c] via-[#070b0c]/80 to-transparent pointer-events-none -z-10"></div>

  <div class="absolute top-0 right-1/4 w-96 h-96 bg-brand-deepTeal/20 rounded-full blur-[120px] pointer-events-none -z-10"></div>
  <div class="absolute bottom-0 left-1/4 w-96 h-96 bg-brand-growthGreen/15 rounded-full blur-[120px] pointer-events-none -z-10"></div>

  <div class="max-w-[900px] mx-auto px-4 sm:px-6 relative z-20 text-center">
    <div class="inline-flex items-center gap-2 bg-[#111718] border border-white/10 rounded-full px-4 py-1.5 text-xs font-semibold text-brand-limeGreen mb-6">
      Legal Terms
    </div>
    <h1 class="font-display font-extrabold text-3xl sm:text-4xl md:text-5xl text-white tracking-tight leading-[1.2] mb-4">
      Terms &amp; <span class="text-gradient">Conditions.</span>
    </h1>
    <p class="text-sm sm:text-base text-gray-300 max-w-xl mx-auto leading-relaxed">
      Last updated: {{ date('F Y') }}. Guidelines and conditions governing the use of Rise O Solution web properties and commercial engagements.
    </p>
  </div>
</section>

{{-- Main Content --}}
<section class="py-12 sm:py-16 md:py-24 bg-[#F4F7F5] text-brand-midnightNavy">
  <div class="max-w-[900px] mx-auto px-4 sm:px-6">
    <div class="bg-white rounded-2xl sm:rounded-3xl p-6 sm:p-10 md:p-14 shadow-xl border border-gray-100">
      
      <h2 class="font-display font-bold text-xl sm:text-2xl text-brand-midnightNavy mb-3">1. Acceptance of Terms</h2>
      <p class="text-brand-slateGrey leading-relaxed text-sm sm:text-base mb-6">
        By accessing or browsing this website, you acknowledge that you have read, understood, and agreed to be bound by these Terms and Conditions and all applicable regulations. If you do not agree with any part of these terms, you are prohibited from using this website or engaging services based solely on web representations.
      </p>

      <h2 class="font-display font-bold text-xl sm:text-2xl text-brand-midnightNavy mb-3 pt-4">2. Intellectual Property Rights</h2>
      <p class="text-brand-slateGrey leading-relaxed text-sm sm:text-base mb-6">
        All proprietary materials on this website—including visual designs, branding marks, logos, technical write-ups, custom code frameworks, software architectures, case study summaries, and graphics—are the exclusive intellectual property of Rise O Solution or its respective licensors, protected under applicable copyright and intellectual property legislation.
      </p>

      <h2 class="font-display font-bold text-xl sm:text-2xl text-brand-midnightNavy mb-3 pt-4">3. Professional Disclaimer &amp; Case Study Metrics</h2>
      <p class="text-brand-slateGrey leading-relaxed text-sm sm:text-base mb-6">
        Case studies, growth percentages, and performance benchmarks displayed on this website reflect historical outcomes achieved under specific commercial and technical parameters. They do not constitute a formal guarantee of identical results for any subsequent client project, as actual commercial results vary with market competition, operational capacity, and strategy execution.
      </p>

      <h2 class="font-display font-bold text-xl sm:text-2xl text-brand-midnightNavy mb-3 pt-4">4. Scope of Commercial Proposals</h2>
      <p class="text-brand-slateGrey leading-relaxed text-sm sm:text-base mb-6">
        Information submitted via website quotation or consultation forms does not constitute a legally binding contract until formal Master Service Agreements (MSAs) or Statements of Work (SOWs) are mutually executed between authorized representatives of both parties.
      </p>

      <h2 class="font-display font-bold text-xl sm:text-2xl text-brand-midnightNavy mb-3 pt-4">5. Governing Law &amp; Jurisdiction</h2>
      <p class="text-brand-slateGrey leading-relaxed text-sm sm:text-base mb-6">
        These Terms and Conditions shall be governed by and construed in accordance with the laws of India. Any legal disputes arising in relation to website usage shall be subject to the exclusive jurisdiction of the competent courts of Vadodara, Gujarat, India.
      </p>

      <div class="mt-8 pt-8 border-t border-gray-100 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
          <div class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Have Legal Inquiries?</div>
          <p class="text-xs text-brand-slateGrey">Contact our corporate compliance office directly.</p>
        </div>
        <a href="{{ route('contact.index') }}" class="inline-flex items-center gap-2 bg-brand-growthGreen hover:bg-brand-deepTeal text-white font-bold text-xs px-5 py-2.5 rounded-full transition-all">
          <span>Inquire With Us</span>
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </a>
      </div>

    </div>
  </div>
</section>
@endsection
