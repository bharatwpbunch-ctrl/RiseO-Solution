@extends('layouts.frontend', [
  'metaTitle' => 'Case Studies & B2B Growth Portfolio | Rise O Solution',
  'metaDescription' => 'Explore measurable results and commercial ROI achieved by Rise O Solution for manufacturing, engineering, and B2B enterprises across India.'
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
      Proven Results &amp; ROI
    </div>
    <h1 class="font-display font-extrabold text-3xl sm:text-4xl md:text-5xl lg:text-6xl text-white tracking-tight leading-[1.18] sm:leading-[1.15] mb-4 sm:mb-6 max-w-4xl">
      Case Studies &amp; <span class="text-gradient">Proven Results.</span>
    </h1>
    <p class="text-sm sm:text-base md:text-lg text-gray-300 max-w-2xl leading-relaxed">
      Explore how our custom web engineering, technical B2B SEO, and repositioning strategies have delivered compounding commercial inquiries for industrial manufacturers across India.
    </p>
  </div>
</section>

{{-- Case Studies Grid --}}
<section class="py-14 sm:py-20 bg-brand-offWhite">
  <div class="max-w-[1200px] mx-auto px-4 sm:px-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8">
      @forelse($projects as $project)
        <div class="bg-white rounded-2xl sm:rounded-3xl p-6 sm:p-8 md:p-10 border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1 flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between gap-4 mb-4">
              <span class="bg-brand-growthGreen/10 text-brand-growthGreen border border-brand-growthGreen/20 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">
                {{ $project->client_name ?? 'Client Partner' }}
              </span>
              <span class="text-xs text-brand-slateGrey uppercase font-semibold tracking-wider">
                {{ ucwords(str_replace('-', ' ', $project->industry_slug ?? 'B2B')) }}
              </span>
            </div>

            <h3 class="font-display font-bold text-2xl text-brand-midnightNavy mb-3 leading-snug">
              <a href="{{ route('portfolio.show', $project->slug) }}" class="hover:text-brand-growthGreen transition-colors">
                {{ $project->title }}
              </a>
            </h3>

            <p class="text-sm text-brand-slateGrey mb-6 leading-relaxed">
              {{ $project->summary }}
            </p>

            @if(!empty($project->metrics) && is_array($project->metrics))
              <div class="grid grid-cols-2 gap-3 mb-6 bg-brand-offWhite p-4 rounded-2xl border border-gray-100">
                @foreach(array_slice($project->metrics, 0, 4) as $key => $metric)
                  @php
                    $label = is_array($metric) ? ($metric['label'] ?? $key) : $key;
                    $val = is_array($metric) ? ($metric['value'] ?? '') : $metric;
                  @endphp
                  <div>
                    <div class="text-xs text-brand-slateGrey font-medium capitalize">{{ str_replace('_', ' ', $label) }}</div>
                    <div class="font-display text-xl font-bold text-brand-growthGreen">{{ $val }}</div>
                  </div>
                @endforeach
              </div>
            @endif
          </div>

          <div class="pt-5 border-t border-gray-100">
            <a href="{{ route('portfolio.show', $project->slug) }}" class="inline-flex items-center gap-2 font-display font-bold text-sm text-brand-growthGreen hover:text-brand-deepTeal transition-colors group">
              Read Detailed Case Study
              <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
          </div>
        </div>
      @empty
        <div class="col-span-2 text-center py-16 bg-white rounded-2xl border border-gray-100 text-brand-slateGrey">
          <p>Portfolio case studies are being published. Check back soon.</p>
        </div>
      @endforelse
    </div>

    {{-- Bottom Trust Banner --}}
    <div class="mt-16 text-center bg-brand-darkBg text-white rounded-3xl p-10 md:p-14 border border-white/10 shadow-2xl">
      <span class="text-brand-limeGreen text-xs uppercase font-bold tracking-widest block mb-2">Verified Methodology</span>
      <h3 class="font-display font-bold text-2xl md:text-3xl text-white mb-4">Want similar commercial outcomes for your brand?</h3>
      <p class="text-white/70 text-sm max-w-xl mx-auto mb-8 leading-relaxed">
        Every case study began with a strategic analysis of market search intent and competitive gaps. We invite you to explore what's possible for your business.
      </p>
      <a href="{{ route('contact.index') }}" class="inline-flex items-center gap-2 bg-brand-limeGreen hover:bg-[#c2d733] text-brand-darkBg font-display font-bold text-sm px-8 py-4 rounded-full transition-all shadow-md">
        Schedule Free Discovery Call &rarr;
      </a>
    </div>
  </div>
</section>
@endsection
