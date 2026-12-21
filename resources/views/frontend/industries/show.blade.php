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

  <div class="max-w-[1200px] mx-auto px-4 sm:px-6 relative z-20">
    <div class="mb-5 sm:mb-6">
      <a href="{{ route('industries.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-white/70 hover:text-brand-limeGreen transition-colors bg-[#111718] border border-white/10 rounded-full px-4 py-1.5">
        &larr; Back to All Industries
      </a>
    </div>

    <div class="flex items-center gap-3 mb-3 sm:mb-4">
      @if($industry?->badge_text)
        <span class="bg-brand-digitalBlue/20 text-brand-digitalBlue border border-brand-digitalBlue/30 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">
          {{ $industry->badge_text }}
        </span>
      @endif
      <span class="text-xs text-white/60 uppercase tracking-wider font-semibold">Industry Focus</span>
    </div>

    <h1 class="font-display font-extrabold text-3xl sm:text-4xl md:text-5xl lg:text-6xl text-white tracking-tight leading-[1.18] sm:leading-[1.15] mb-4 sm:mb-6 max-w-4xl">
      {{ $industry?->name ?? ucwords(str_replace('-', ' ', $slug)) }}
    </h1>
    <p class="text-sm sm:text-base md:text-lg text-gray-300 max-w-3xl leading-relaxed">
      {{ $industry?->excerpt ?? ('Tailored digital marketing, corporate web engineering, and commercial SEO solutions for ' . str_replace('-', ' ', $slug) . '.') }}
    </p>
  </div>
</section>

{{-- Detail Content Section --}}
<section class="py-14 sm:py-20 bg-brand-offWhite">
  <div class="max-w-[1200px] mx-auto px-4 sm:px-6">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">
      
      {{-- Main Content Column --}}
      <div class="lg:col-span-8">
        <div class="bg-white rounded-2xl sm:rounded-3xl p-6 sm:p-8 md:p-12 border border-gray-100 shadow-sm mb-6 sm:mb-8">
          <span class="text-xs uppercase font-bold tracking-widest text-brand-digitalBlue block mb-2">Market Insights</span>
          <h2 class="font-display font-bold text-xl sm:text-2xl md:text-3xl text-brand-midnightNavy mb-4 sm:mb-6">
            Industry Challenges &amp; Strategic Solutions
          </h2>

          <div class="space-y-4 text-sm sm:text-base text-brand-slateGrey leading-relaxed mb-6 sm:mb-8">
            @if($industry?->description)
              {!! nl2br(e($industry->description)) !!}
            @else
              <p>
                Enterprises in {{ ucwords(str_replace('-', ' ', $slug)) }} face lengthy, multi-stakeholder sales cycles, complex technical specifications, and intense procurement vetting.
              </p>
              <p>
                Our team architects dedicated corporate websites with structured product schemas, technical download hubs, and B2B SEO strategies that place your manufacturing prowess in front of high-intent buyers.
              </p>
            @endif
          </div>

          @if(!empty($industry?->key_points) && is_array($industry->key_points))
            <h3 class="font-display font-bold text-xl text-brand-midnightNavy mb-4 pt-4 border-t border-gray-100">
              Key Digital Growth Priorities
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-8">
              @foreach($industry->key_points as $point)
                <div class="flex items-center gap-3 p-3.5 rounded-xl bg-brand-offWhite border border-gray-100 text-sm font-semibold text-brand-midnightNavy">
                  <span class="w-5 h-5 rounded-full bg-brand-digitalBlue/20 text-brand-digitalBlue flex items-center justify-center text-xs shrink-0 font-bold">&bull;</span>
                  <span>{{ $point }}</span>
                </div>
              @endforeach
            </div>
          @endif

          <div class="pt-8 border-t border-gray-100 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
              <span class="text-xs text-brand-slateGrey block mb-0.5">Operate in this sector?</span>
              <p class="text-sm font-bold text-brand-midnightNavy">Get a confidential audit of your digital presence and search footprint.</p>
            </div>
            <a href="{{ route('contact.index') }}" class="bg-brand-deepTeal hover:bg-brand-growthGreen text-white font-semibold text-sm px-6 py-3 rounded-full transition-all inline-flex items-center gap-2 shrink-0">
              Request Industry Audit
            </a>
          </div>
        </div>
      </div>

      {{-- Sidebar Column --}}
      <div class="lg:col-span-4 space-y-6">
        <div class="bg-[#07191D] rounded-3xl p-8 text-white border border-white/10 shadow-xl relative overflow-hidden">
          <span class="text-brand-limeGreen text-xs font-bold uppercase tracking-wider block mb-2">B2B Lead Acquisition</span>
          <h3 class="font-display font-bold text-xl text-white mb-3">Elevate Your Procurement Inquiries</h3>
          <p class="text-sm text-gray-300 leading-relaxed mb-6">
            Position your manufacturing firm for higher-margin contracts with an authoritative website and high-ranking search visibility.
          </p>
          <a href="{{ route('contact.index') }}" class="w-full bg-brand-limeGreen hover:bg-[#c2d733] text-brand-darkBg font-bold text-sm py-3.5 px-6 rounded-full text-center block transition-all shadow-md">
            Speak With Strategist &rarr;
          </a>
        </div>

        @if(!empty($allIndustries) && $allIndustries->count() > 0)
          <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-sm">
            <h4 class="font-display font-bold text-sm uppercase tracking-wider text-brand-slateGrey mb-4">
              Other Sectors We Empower
            </h4>
            <div class="space-y-3">
              @foreach($allIndustries as $other)
                <a href="{{ route('industries.show', $other->slug) }}" class="block p-3.5 rounded-xl hover:bg-brand-offWhite transition-colors border border-transparent hover:border-gray-100">
                  <span class="text-xs font-bold text-brand-digitalBlue uppercase tracking-wider block mb-0.5">{{ $other->badge_text ?? 'Industry' }}</span>
                  <span class="text-sm font-bold text-brand-midnightNavy">{{ $other->name }}</span>
                </a>
              @endforeach
            </div>
          </div>
        @endif
      </div>

    </div>
  </div>
</section>
@endsection
