@extends('layouts.frontend', [
  'metaTitle' => 'Industries We Serve | Manufacturing & B2B Specialization | Rise O Solution',
  'metaDescription' => 'Digital solutions tailored for manufacturing, industrial engineering, heavy machinery, chemical, and B2B enterprises across India.'
])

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
      Vertical Specialization
    </div>
    <h1 class="font-display font-extrabold text-3xl sm:text-4xl md:text-5xl lg:text-6xl text-white tracking-tight leading-[1.18] sm:leading-[1.15] mb-4 sm:mb-6 max-w-4xl">
      Industries <span class="text-gradient">We Empower.</span>
    </h1>
    <p class="text-sm sm:text-base md:text-lg text-gray-300 max-w-2xl leading-relaxed">
      Deep sector knowledge across machinery, manufacturing, precision engineering, chemicals, and B2B industrial ecosystems across India.
    </p>
  </div>
</section>

{{-- Industries Grid --}}
<section class="py-14 sm:py-20 bg-brand-offWhite">
  <div class="max-w-[1200px] mx-auto px-4 sm:px-6">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
      @forelse($industries as $industry)
        <div class="bg-white rounded-2xl p-6 sm:p-8 border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1 flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between gap-4 mb-4">
              @if($industry->badge_text)
                <span class="bg-brand-digitalBlue/10 text-brand-digitalBlue border border-brand-digitalBlue/20 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">
                  {{ $industry->badge_text }}
                </span>
              @endif
              <span class="text-xs text-brand-slateGrey font-semibold uppercase tracking-wider">Sector</span>
            </div>

            <h3 class="font-display font-bold text-xl text-brand-midnightNavy mb-3">
              <a href="{{ route('industries.show', $industry->slug) }}" class="hover:text-brand-growthGreen transition-colors">
                {{ $industry->name }}
              </a>
            </h3>

            <p class="text-sm text-brand-slateGrey mb-6 leading-relaxed">
              {{ $industry->excerpt }}
            </p>

            @if(!empty($industry->key_points) && is_array($industry->key_points))
              <div class="space-y-2 mb-6 pt-2">
                @foreach(array_slice($industry->key_points, 0, 3) as $point)
                  <div class="text-xs font-medium text-brand-midnightNavy flex items-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-brand-growthGreen shrink-0"></span>
                    <span>{{ $point }}</span>
                  </div>
                @endforeach
              </div>
            @endif
          </div>

          <div class="pt-5 border-t border-gray-100">
            <a href="{{ route('industries.show', $industry->slug) }}" class="inline-flex items-center gap-2 font-display font-bold text-sm text-brand-deepTeal hover:text-brand-growthGreen transition-colors group">
              Explore Industry Strategy
              <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
          </div>
        </div>
      @empty
        <div class="col-span-3 text-center py-16 bg-white rounded-2xl border border-gray-100 text-brand-slateGrey">
          <p>Industries directory is updating. Please visit again shortly.</p>
        </div>
      @endforelse
    </div>

    {{-- Industry Growth Stats Callout --}}
    <div class="mt-16 bg-brand-deepTeal text-white rounded-3xl p-8 md:p-14 border border-white/10 shadow-xl">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center md:text-left">
        <div class="border-b md:border-b-0 md:border-r border-white/10 pb-6 md:pb-0 md:pr-8">
          <div class="font-display font-extrabold text-4xl text-brand-limeGreen mb-2">94%</div>
          <p class="text-sm text-white/80 leading-relaxed">Of industrial procurement specialists perform comprehensive digital evaluations before issuing an RFQ.</p>
        </div>
        <div class="border-b md:border-b-0 md:border-r border-white/10 pb-6 md:pb-0 md:pr-8">
          <div class="font-display font-extrabold text-4xl text-brand-digitalBlue mb-2">3.2x</div>
          <p class="text-sm text-white/80 leading-relaxed">Average increase in qualified organic buyer inquiries achieved across our B2B industrial clients.</p>
        </div>
        <div>
          <div class="font-display font-extrabold text-4xl text-brand-limeGreen mb-2">100%</div>
          <p class="text-sm text-white/80 leading-relaxed">Engineered with custom Laravel backend and clean semantic HTML/CSS without bloated frontend dependencies.</p>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
