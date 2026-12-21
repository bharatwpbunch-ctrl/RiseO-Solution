@extends('layouts.frontend', [
  'metaTitle' => '404 - Page Not Found | Rise O Solution',
  'metaDescription' => 'The page you are looking for does not exist or has been relocated.',
  'metaRobots' => 'noindex, nofollow'
])

@section('content')
<section class="relative bg-[#070b0c] min-h-[85vh] flex items-center justify-center pt-32 pb-20 md:pt-40 md:pb-28 border-b border-white/5 overflow-hidden z-10">
  <!-- Hero Background Image (Exact Match) -->
  <div class="absolute inset-0 bg-cover bg-center bg-no-repeat pointer-events-none -z-10" style="background-image: url('{{ asset('assets/images/hero-bg.jpg') }}');"></div>
  <div class="absolute inset-0 bg-gradient-to-b from-[#070b0c]/70 via-[#070b0c]/40 to-[#070b0c] pointer-events-none -z-10"></div>
  <!-- Smooth Bottom Gradient to prevent severed background image arcs -->
  <div class="absolute inset-x-0 bottom-0 h-36 bg-gradient-to-t from-[#070b0c] via-[#070b0c]/80 to-transparent pointer-events-none -z-10"></div>

  <div class="absolute top-1/4 right-1/4 w-96 h-96 bg-brand-deepTeal/20 rounded-full blur-[120px] pointer-events-none -z-10"></div>
  <div class="absolute bottom-1/4 left-1/4 w-96 h-96 bg-brand-growthGreen/15 rounded-full blur-[120px] pointer-events-none -z-10"></div>

  <div class="max-w-[750px] mx-auto px-6 relative z-20 text-center">
    <div class="inline-flex items-center gap-2 bg-[#111718] border border-white/10 rounded-full px-4 py-1.5 text-xs font-semibold text-brand-limeGreen mb-6">
      HTTP 404 &bull; Resource Relocated
    </div>

    <div class="font-display font-black text-7xl sm:text-8xl md:text-9xl text-transparent bg-clip-text bg-gradient-to-b from-white via-brand-limeGreen/60 to-brand-deepTeal/20 tracking-tighter leading-none mb-4 select-none">
      404
    </div>

    <h1 class="font-display font-extrabold text-3xl sm:text-4xl md:text-5xl text-white tracking-tight leading-tight mb-6">
      Page <span class="text-gradient">Not Found.</span>
    </h1>

    <p class="text-base sm:text-lg text-gray-300 max-w-xl mx-auto leading-relaxed mb-10">
      The link you followed may be outdated, mistyped, or the page has been restructured. Let us guide you back to our core solutions.
    </p>

    <div class="flex flex-wrap items-center justify-center gap-4">
      <a href="{{ route('home') }}" class="inline-flex items-center gap-2 bg-brand-growthGreen hover:bg-brand-deepTeal text-white font-bold text-sm sm:text-base px-8 py-3.5 rounded-full transition-all shadow-lg hover:shadow-xl">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
        <span>Return to Homepage</span>
      </a>

      <a href="{{ route('services.index') }}" class="inline-flex items-center gap-2 bg-white/5 hover:bg-white/10 text-white border border-white/15 font-semibold text-sm sm:text-base px-6 py-3.5 rounded-full transition-all">
        <span>Explore Services</span>
      </a>

      <a href="{{ route('contact.index') }}" class="inline-flex items-center gap-2 bg-white/5 hover:bg-white/10 text-gray-300 hover:text-white border border-white/10 font-semibold text-sm sm:text-base px-6 py-3.5 rounded-full transition-all">
        <span>Contact Us</span>
      </a>
    </div>
  </div>
</section>
@endsection
