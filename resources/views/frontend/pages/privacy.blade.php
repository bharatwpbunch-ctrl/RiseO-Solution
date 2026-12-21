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
      Legal Governance
    </div>
    <h1 class="font-display font-extrabold text-3xl sm:text-4xl md:text-5xl text-white tracking-tight leading-[1.2] mb-4">
      Privacy <span class="text-gradient">Policy.</span>
    </h1>
    <p class="text-sm sm:text-base text-gray-300 max-w-xl mx-auto leading-relaxed">
      Last updated: {{ date('F Y') }}. Complete transparency in how Rise O Solution collects, protects, and handles your information.
    </p>
  </div>
</section>

{{-- Main Content --}}
<section class="py-12 sm:py-16 md:py-24 bg-[#F4F7F5] text-brand-midnightNavy">
  <div class="max-w-[900px] mx-auto px-4 sm:px-6">
    <div class="bg-white rounded-2xl sm:rounded-3xl p-6 sm:p-10 md:p-14 shadow-xl border border-gray-100">
      
      <h2 class="font-display font-bold text-xl sm:text-2xl text-brand-midnightNavy mb-3">1. Information We Collect</h2>
      <p class="text-brand-slateGrey leading-relaxed text-sm sm:text-base mb-6">
        Rise O Solution collects business contact details provided voluntarily through our consultation forms—including your full name, corporate email address, telephone number, company name, and project requirements. We collect this information exclusively to communicate regarding digital marketing, corporate web engineering, and brand strategy services.
      </p>

      <h2 class="font-display font-bold text-xl sm:text-2xl text-brand-midnightNavy mb-3 pt-4">2. Use of Information</h2>
      <p class="text-brand-slateGrey leading-relaxed text-sm sm:text-base mb-6">
        We utilize collected data to respond to commercial inquiries, provide preliminary proposals, deliver customized audit reports, and maintain ongoing business communications. We do not sell, rent, license, or trade your corporate information to any third parties for advertising or commercial monetization.
      </p>

      <h2 class="font-display font-bold text-xl sm:text-2xl text-brand-midnightNavy mb-3 pt-4">3. Data Security &amp; Storage Protocols</h2>
      <p class="text-brand-slateGrey leading-relaxed text-sm sm:text-base mb-6">
        We maintain rigorous administrative, technical, and physical safeguards designed to protect personal and business information against unauthorized access, loss, alteration, or disclosure. All web interactions are encrypted using Transport Layer Security (TLS/HTTPS).
      </p>

      <h2 class="font-display font-bold text-xl sm:text-2xl text-brand-midnightNavy mb-3 pt-4">4. Cookies and Analytical Tracking</h2>
      <p class="text-brand-slateGrey leading-relaxed text-sm sm:text-base mb-6">
        Our website may utilize technical cookies and anonymized telemetry solely to measure page performance, analyze navigational flows, and optimize browsing speeds. You can configure your browser to reject cookies, though certain interactive elements may experience degraded responsiveness.
      </p>

      <h2 class="font-display font-bold text-xl sm:text-2xl text-brand-midnightNavy mb-3 pt-4">5. Contact Regarding Privacy</h2>
      <p class="text-brand-slateGrey leading-relaxed text-sm sm:text-base mb-6">
        If you have questions, concerns, or requests concerning your data or our privacy compliance, please contact our administrative team directly at:
      </p>

      <div class="p-5 rounded-2xl bg-[#F4F7F5] border border-gray-200/80 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
          <div class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Direct Privacy Officer</div>
          <a href="mailto:riseosolution@gmail.com" class="text-sm font-bold text-brand-growthGreen hover:text-brand-deepTeal transition-colors">
            riseosolution@gmail.com
          </a>
        </div>
        <a href="{{ route('contact.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold bg-white text-brand-midnightNavy border border-gray-200 px-4 py-2 rounded-full hover:border-brand-growthGreen transition-all">
          <span>Contact Page</span>
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </a>
      </div>

    </div>
  </div>
</section>
@endsection
