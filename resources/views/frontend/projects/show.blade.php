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
      <a href="{{ route('portfolio.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-white/70 hover:text-brand-limeGreen transition-colors bg-[#111718] border border-white/10 rounded-full px-4 py-1.5">
        &larr; Back to All Case Studies
      </a>
    </div>

    <div class="flex items-center gap-3 mb-3 sm:mb-4">
      <span class="bg-brand-growthGreen/20 text-brand-limeGreen border border-brand-growthGreen/30 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">
        {{ $project?->client_name ?? 'Client Partner' }}
      </span>
      <span class="text-xs text-white/60 uppercase tracking-wider font-semibold">
        {{ ucwords(str_replace('-', ' ', $project?->industry_slug ?? 'Industrial')) }}
      </span>
    </div>

    <h1 class="font-display font-extrabold text-3xl sm:text-4xl md:text-5xl lg:text-6xl text-white tracking-tight leading-[1.18] sm:leading-[1.15] mb-4 sm:mb-6 max-w-4xl">
      {{ $project?->title ?? ucwords(str_replace('-', ' ', $slug)) }}
    </h1>
    <p class="text-sm sm:text-base md:text-lg text-gray-300 max-w-3xl leading-relaxed">
      {{ $project?->summary ?? 'Comprehensive case study demonstrating measurable organic search and lead generation growth.' }}
    </p>
  </div>
</section>

{{-- Case Study Narrative --}}
<section class="py-14 sm:py-20 bg-brand-offWhite">
  <div class="max-w-[1200px] mx-auto px-4 sm:px-6">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">
      
      {{-- Narrative Column --}}
      <div class="lg:col-span-8 space-y-6 sm:space-y-8">
        {{-- Challenge --}}
        <div class="bg-white rounded-2xl sm:rounded-3xl p-6 sm:p-8 md:p-12 border border-gray-100 shadow-sm">
          <span class="text-xs uppercase font-bold tracking-widest text-brand-slateGrey block mb-2">Phase 01</span>
          <h2 class="font-display font-bold text-2xl sm:text-3xl text-brand-midnightNavy mb-4">
            The Commercial Challenge
          </h2>
          <div class="space-y-4 text-base text-brand-slateGrey leading-relaxed">
            @if($project?->challenge)
              {!! nl2br(e($project->challenge)) !!}
            @else
              <p>The client operated with an outdated online footprint that failed to showcase technical manufacturing capabilities, leading to lost procurement opportunities and dependence on third-party aggregators.</p>
            @endif
          </div>
        </div>

        {{-- Solution --}}
        <div class="bg-white rounded-3xl p-8 md:p-12 border border-gray-100 shadow-sm">
          <span class="text-xs uppercase font-bold tracking-widest text-brand-growthGreen block mb-2">Phase 02</span>
          <h2 class="font-display font-bold text-2xl sm:text-3xl text-brand-midnightNavy mb-4">
            RiseO Strategic Solution
          </h2>
          <div class="space-y-4 text-base text-brand-slateGrey leading-relaxed">
            @if($project?->solution)
              {!! nl2br(e($project->solution)) !!}
            @else
              <p>We engineered a bespoke, high-performance website on modern Laravel architecture, structured high-intent product schemas, and executed a targeted B2B SEO strategy aligned with procurement search intent.</p>
            @endif
          </div>
        </div>

        {{-- Results --}}
        <div class="bg-white rounded-3xl p-8 md:p-12 border border-gray-100 shadow-sm">
          <span class="text-xs uppercase font-bold tracking-widest text-brand-digitalBlue block mb-2">Phase 03</span>
          <h2 class="font-display font-bold text-2xl sm:text-3xl text-brand-midnightNavy mb-4">
            Measurable Business Impact
          </h2>
          <div class="space-y-4 text-base text-brand-slateGrey leading-relaxed mb-6">
            @if($project?->results)
              {!! nl2br(e($project->results)) !!}
            @else
              <p>The client achieved first-page search rankings across top export keywords, leading to an immediate surge in direct commercial inquiries and reduced cost-per-lead.</p>
            @endif
          </div>

          @if(!empty($project?->testimonial_quote))
            <blockquote class="bg-brand-offWhite p-6 rounded-2xl border-l-4 border-brand-growthGreen text-brand-midnightNavy text-sm md:text-base italic leading-relaxed">
              "{{ $project->testimonial_quote }}"
              @if(!empty($project->testimonial_author))
                <footer class="mt-3 text-xs font-bold text-brand-slateGrey not-italic uppercase tracking-wider">
                  &mdash; {{ $project->testimonial_author }}
                </footer>
              @endif
            </blockquote>
          @endif
        </div>
      </div>

      {{-- Sidebar Column --}}
      <div class="lg:col-span-4 space-y-6">
        {{-- Metrics Highlights --}}
        @if(!empty($project?->metrics) && is_array($project->metrics))
          <div class="bg-[#07191D] rounded-3xl p-8 text-white border border-white/10 shadow-xl">
            <span class="text-brand-limeGreen text-xs uppercase font-bold tracking-wider block mb-4">Key Performance Metrics</span>
            <div class="space-y-5">
              @foreach($project->metrics as $metricName => $val)
                @php
                  $label = is_array($val) ? ($val['label'] ?? $metricName) : $metricName;
                  $displayVal = is_array($val) ? ($val['value'] ?? '') : $val;
                @endphp
                <div class="border-b border-white/10 pb-4 last:border-0 last:pb-0">
                  <div class="text-xs text-gray-400 capitalize mb-1">{{ str_replace('_', ' ', $label) }}</div>
                  <div class="font-display text-3xl font-extrabold text-brand-limeGreen">{{ $displayVal }}</div>
                </div>
              @endforeach
            </div>
          </div>
        @endif

        {{-- Next Project Callout --}}
        <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-sm">
          <h4 class="font-display font-bold text-lg text-brand-midnightNavy mb-2">Want to replicate these outcomes?</h4>
          <p class="text-xs text-brand-slateGrey leading-relaxed mb-6">
            Our team will perform a comprehensive gap analysis of your current website, competitors, and commercial keywords.
          </p>
          <a href="{{ route('contact.index') }}" class="w-full bg-brand-deepTeal hover:bg-brand-growthGreen text-white font-semibold text-sm py-3.5 px-6 rounded-full text-center block transition-all shadow-md">
            Inquire About Your Project &rarr;
          </a>
        </div>

        {{-- Related Projects --}}
        @if(!empty($relatedProjects) && $relatedProjects->count() > 0)
          <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-sm">
            <h4 class="font-display font-bold text-xs uppercase tracking-wider text-brand-slateGrey mb-4">Related Case Studies</h4>
            <div class="space-y-3">
              @foreach($relatedProjects as $rel)
                <a href="{{ route('portfolio.show', $rel->slug) }}" class="block p-3.5 rounded-xl hover:bg-brand-offWhite transition-colors border border-transparent hover:border-gray-100">
                  <span class="text-xs font-bold text-brand-growthGreen block mb-0.5">{{ $rel->client_name }}</span>
                  <span class="text-sm font-bold text-brand-midnightNavy">{{ $rel->title }}</span>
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
