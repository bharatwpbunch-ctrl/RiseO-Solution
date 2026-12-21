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

  <div class="max-w-[1200px] mx-auto px-4 sm:px-6 relative z-20 text-center md:text-left">
    <div class="inline-flex items-center gap-2 bg-[#111718] border border-white/10 rounded-full px-4 py-1.5 text-xs font-semibold text-brand-limeGreen mb-6">
      Get in Touch
    </div>
    <h1 class="font-display font-extrabold text-3xl sm:text-4xl md:text-5xl lg:text-6xl text-white tracking-tight leading-[1.18] sm:leading-[1.15] mb-4 sm:mb-6 max-w-4xl">
      Start Your <span class="text-gradient">Growth Journey.</span>
    </h1>
    <p class="text-sm sm:text-base md:text-lg text-gray-300 max-w-2xl leading-relaxed">
      Connect with our strategic team to analyze your brand, website infrastructure, and SEO potential.
    </p>
  </div>
</section>

{{-- Main Contact Section --}}
<section class="py-14 sm:py-20 md:py-28 bg-[#F4F7F5] text-brand-midnightNavy">
  <div class="max-w-[1200px] mx-auto px-4 sm:px-6">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 sm:gap-12 lg:gap-16 items-start">
      
      {{-- Contact Information (Left Column) --}}
      <div class="lg:col-span-5 space-y-4 sm:space-y-6">
        <div>
          <span class="text-xs uppercase tracking-widest font-bold text-brand-growthGreen mb-2 sm:mb-3 block">Direct Communication</span>
          <h2 class="font-display font-bold text-2xl sm:text-3xl text-brand-midnightNavy leading-tight mb-3 sm:mb-4">
            Let's Discuss Your Business Objectives
          </h2>
          <p class="text-brand-slateGrey text-sm sm:text-base leading-relaxed">
            Whether you require a complete corporate website revamp, high-intent technical SEO, or a full B2B brand repositioning, our team is ready to deliver tangible results.
          </p>
        </div>

        <div class="space-y-3 sm:space-y-4 pt-1 sm:pt-2">
          {{-- Email Card --}}
          <div class="bg-white rounded-2xl p-4 sm:p-5 border border-gray-200/80 shadow-sm hover:border-brand-growthGreen/40 transition-all flex items-start gap-3.5 sm:gap-4">
            <div class="w-10 sm:w-11 h-10 sm:h-11 rounded-xl bg-brand-growthGreen/15 text-brand-growthGreen flex items-center justify-center shrink-0">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </div>
            <div>
              <div class="text-[11px] sm:text-xs font-semibold text-gray-400 uppercase tracking-wider mb-0.5">Email Us</div>
              <a href="mailto:{{ $contactEmail }}" class="text-xs sm:text-sm font-bold text-brand-midnightNavy hover:text-brand-growthGreen transition-colors break-all">
                {{ $contactEmail }}
              </a>
            </div>
          </div>

          {{-- Phone Card --}}
          <div class="bg-white rounded-2xl p-4 sm:p-5 border border-gray-200/80 shadow-sm hover:border-brand-growthGreen/40 transition-all flex items-start gap-3.5 sm:gap-4">
            <div class="w-10 sm:w-11 h-10 sm:h-11 rounded-xl bg-brand-growthGreen/15 text-brand-growthGreen flex items-center justify-center shrink-0">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
            </div>
            <div>
              <div class="text-[11px] sm:text-xs font-semibold text-gray-400 uppercase tracking-wider mb-0.5">Call Our Office</div>
              <a href="tel:{{ $contactPhone }}" class="text-xs sm:text-sm font-bold text-brand-midnightNavy hover:text-brand-growthGreen transition-colors">
                {{ $contactPhone }}
              </a>
            </div>
          </div>

          {{-- Location Card --}}
          <div class="bg-white rounded-2xl p-4 sm:p-5 border border-gray-200/80 shadow-sm hover:border-brand-growthGreen/40 transition-all flex items-start gap-3.5 sm:gap-4">
            <div class="w-10 sm:w-11 h-10 sm:h-11 rounded-xl bg-brand-growthGreen/15 text-brand-growthGreen flex items-center justify-center shrink-0">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <div>
              <div class="text-[11px] sm:text-xs font-semibold text-gray-400 uppercase tracking-wider mb-0.5">Agency Headquarters</div>
              <p class="text-xs sm:text-sm font-bold text-brand-midnightNavy">{{ $contactAddress }}</p>
            </div>
          </div>

          {{-- Hours Card --}}
          <div class="bg-white rounded-2xl p-4 sm:p-5 border border-gray-200/80 shadow-sm hover:border-brand-growthGreen/40 transition-all flex items-start gap-3.5 sm:gap-4">
            <div class="w-10 sm:w-11 h-10 sm:h-11 rounded-xl bg-brand-growthGreen/15 text-brand-growthGreen flex items-center justify-center shrink-0">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
              <div class="text-[11px] sm:text-xs font-semibold text-gray-400 uppercase tracking-wider mb-0.5">Working Hours</div>
              <p class="text-xs sm:text-sm font-bold text-brand-midnightNavy">{{ $businessHours }}</p>
            </div>
          </div>
        </div>

        {{-- SLA Guarantee --}}
        <div class="p-3.5 sm:p-4 rounded-xl bg-white border border-brand-growthGreen/20 flex items-center gap-3">
          <span class="w-6 h-6 rounded-full bg-brand-growthGreen text-white flex items-center justify-center text-xs font-bold shrink-0">&check;</span>
          <p class="text-xs text-brand-slateGrey font-medium">
            <strong class="text-brand-midnightNavy">Guaranteed Response:</strong> Our B2B strategy team replies within 24 business hours.
          </p>
        </div>
      </div>

      {{-- Contact Form (Right Column) --}}
      <div class="lg:col-span-7">
        <div class="bg-white rounded-2xl sm:rounded-3xl p-6 sm:p-8 md:p-12 shadow-xl border border-gray-100">
          <h3 class="font-display font-bold text-xl sm:text-2xl text-brand-midnightNavy mb-2">Request a Strategic Consultation</h3>
          <p class="text-xs sm:text-sm text-brand-slateGrey mb-6 sm:mb-8">
            Complete the form below and our leadership team will connect to outline an actionable growth strategy.
          </p>

          {{-- Success Flash Alert --}}
          @if (session('success'))
            <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-800 flex items-start gap-3">
              <svg class="w-5 h-5 text-green-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
              <div class="text-sm font-semibold">{{ session('success') }}</div>
            </div>
          @endif

          {{-- Validation Errors --}}
          @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800">
              <div class="text-sm font-bold mb-1">Please correct the following errors:</div>
              <ul class="list-disc pl-5 text-xs space-y-1">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <form action="{{ route('contact.submit') }}" method="POST" class="space-y-5">
            @csrf

            {{-- Full Name --}}
            <div>
              <label for="name" class="block text-xs font-bold uppercase tracking-wider text-brand-midnightNavy mb-1.5">
                Full Name <span class="text-red-500">*</span>
              </label>
              <input type="text" id="name" name="name" class="w-full bg-white border border-gray-200 focus:border-brand-growthGreen focus:ring-2 focus:ring-brand-growthGreen/20 rounded-xl px-4 py-3 text-sm text-brand-midnightNavy placeholder-gray-400 outline-none transition-all" value="{{ old('name') }}" required placeholder="e.g. Rajesh Patel">
            </div>

            {{-- Email & Phone --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
              <div>
                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-brand-midnightNavy mb-1.5">
                  Business Email <span class="text-red-500">*</span>
                </label>
                <input type="email" id="email" name="email" class="w-full bg-white border border-gray-200 focus:border-brand-growthGreen focus:ring-2 focus:ring-brand-growthGreen/20 rounded-xl px-4 py-3 text-sm text-brand-midnightNavy placeholder-gray-400 outline-none transition-all" value="{{ old('email') }}" required placeholder="rajesh@company.com">
              </div>

              <div>
                <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-brand-midnightNavy mb-1.5">
                  Phone Number
                </label>
                <input type="tel" id="phone" name="phone" class="w-full bg-white border border-gray-200 focus:border-brand-growthGreen focus:ring-2 focus:ring-brand-growthGreen/20 rounded-xl px-4 py-3 text-sm text-brand-midnightNavy placeholder-gray-400 outline-none transition-all" value="{{ old('phone') }}" placeholder="+91-97731 24586">
              </div>
            </div>

            {{-- Company & Service --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
              <div>
                <label for="company" class="block text-xs font-bold uppercase tracking-wider text-brand-midnightNavy mb-1.5">
                  Company / Organization
                </label>
                <input type="text" id="company" name="company" class="w-full bg-white border border-gray-200 focus:border-brand-growthGreen focus:ring-2 focus:ring-brand-growthGreen/20 rounded-xl px-4 py-3 text-sm text-brand-midnightNavy placeholder-gray-400 outline-none transition-all" value="{{ old('company') }}" placeholder="e.g. Apex Industrial Machinery">
              </div>

              <div>
                <label for="service" class="block text-xs font-bold uppercase tracking-wider text-brand-midnightNavy mb-1.5">
                  Service of Interest
                </label>
                <select id="service" name="service" class="w-full bg-white border border-gray-200 focus:border-brand-growthGreen focus:ring-2 focus:ring-brand-growthGreen/20 rounded-xl px-4 py-3 text-sm text-brand-midnightNavy outline-none transition-all">
                  <option value="">Select Service Area...</option>
                  <option value="corporate-website" {{ old('service') == 'corporate-website' ? 'selected' : '' }}>Corporate Website Development</option>
                  <option value="seo" {{ old('service') == 'seo' ? 'selected' : '' }}>Technical B2B SEO &amp; Organic Ranking</option>
                  <option value="branding" {{ old('service') == 'branding' ? 'selected' : '' }}>Brand Identity &amp; Positioning</option>
                  <option value="digital-marketing" {{ old('service') == 'digital-marketing' ? 'selected' : '' }}>Performance Digital Marketing</option>
                  <option value="custom-cms" {{ old('service') == 'custom-cms' ? 'selected' : '' }}>Custom CMS Engineering</option>
                </select>
              </div>
            </div>

            {{-- Message --}}
            <div>
              <label for="message" class="block text-xs font-bold uppercase tracking-wider text-brand-midnightNavy mb-1.5">
                Brief Description of Project <span class="text-red-500">*</span>
              </label>
              <textarea id="message" name="message" rows="5" class="w-full bg-white border border-gray-200 focus:border-brand-growthGreen focus:ring-2 focus:ring-brand-growthGreen/20 rounded-xl px-4 py-3 text-sm text-brand-midnightNavy placeholder-gray-400 outline-none transition-all" required placeholder="Tell us about your company, current challenges, and goals...">{{ old('message') }}</textarea>
            </div>

            {{-- Submit Button --}}
            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-brand-growthGreen hover:bg-brand-deepTeal text-white font-bold text-sm sm:text-base px-8 py-4 rounded-xl transition-all shadow-md hover:shadow-lg cursor-pointer">
              <span>Send Consultation Request</span>
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </button>

            <p class="text-center text-xs text-gray-400 pt-2">
              We respect your confidentiality. Your business data is protected and never shared with third parties.
            </p>
          </form>
        </div>
      </div>

    </div>
  </div>
</section>

{{-- Interactive Location Map Section --}}
<section class="pb-16 sm:pb-24 bg-[#F4F7F5]">
  <div class="max-w-[1200px] mx-auto px-4 sm:px-6">
    <div class="bg-white rounded-3xl p-4 sm:p-6 shadow-xl border border-gray-200/80">
      
      {{-- Map Header Bar --}}
      <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-4 sm:mb-6">
        <div>
          <span class="text-xs uppercase tracking-widest font-bold text-brand-growthGreen block mb-1">Our Location</span>
          <h3 class="font-display font-bold text-xl sm:text-2xl text-brand-midnightNavy">Visit Our Office</h3>
          <p class="text-xs sm:text-sm text-brand-slateGrey mt-0.5">{{ $contactAddress }}</p>
        </div>
        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($contactMapLocation ?: $contactAddress) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 bg-[#F4F7F5] hover:bg-brand-growthGreen hover:text-white text-brand-midnightNavy font-semibold text-xs sm:text-sm px-4 py-2.5 rounded-full transition-all border border-gray-200 shrink-0">
          <span>Open in Google Maps</span>
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
        </a>
      </div>

      {{-- Map Container --}}
      <div class="w-full h-[360px] sm:h-[420px] md:h-[460px] rounded-2xl overflow-hidden shadow-inner border border-gray-200/60 relative bg-gray-100">
        @if(!empty($contactMapIframe))
          @if(str_starts_with(trim($contactMapIframe), '<iframe'))
            <div class="w-full h-full [&>iframe]:w-full [&>iframe]:h-full [&>iframe]:rounded-2xl [&>iframe]:border-0">
              {!! $contactMapIframe !!}
            </div>
          @else
            <iframe 
              src="{{ trim($contactMapIframe) }}" 
              class="w-full h-full rounded-2xl border-0" 
              loading="lazy" 
              allowfullscreen 
              referrerpolicy="no-referrer-when-downgrade">
            </iframe>
          @endif
        @else
          <iframe 
            src="https://maps.google.com/maps?q={{ urlencode($contactMapLocation ?: $contactAddress) }}&t=&z=14&ie=UTF8&iwloc=&output=embed" 
            class="w-full h-full rounded-2xl border-0" 
            loading="lazy" 
            allowfullscreen 
            referrerpolicy="no-referrer-when-downgrade">
          </iframe>
        @endif
      </div>

    </div>
  </div>
</section>
@endsection
