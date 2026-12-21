@extends('layouts.frontend', [
  'metaTitle' => 'Insights & Growth Articles | Rise O Solution Blog',
  'metaDescription' => 'Actionable insights on B2B digital marketing, technical SEO, corporate web engineering, and brand strategy for industrial leaders.'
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

  <div class="max-w-[1200px] mx-auto px-4 sm:px-6 relative z-20 text-center">
    <div class="inline-flex items-center gap-2 bg-[#111718] border border-white/10 rounded-full px-4 py-1.5 text-xs font-semibold text-brand-limeGreen mb-6">
      Strategic Insights &amp; Knowledge
    </div>
    <h1 class="font-display font-extrabold text-3xl sm:text-4xl md:text-5xl lg:text-6xl text-white tracking-tight leading-[1.18] sm:leading-[1.15] mb-4 sm:mb-6 max-w-4xl mx-auto">
      Insights &amp; <span class="text-gradient">Industry Intelligence.</span>
    </h1>
    <p class="text-sm sm:text-base md:text-lg text-gray-300 max-w-2xl mx-auto leading-relaxed mb-6 sm:mb-8">
      Definitive guides, tactical playbooks, and strategic analysis on B2B SEO, corporate website engineering, and brand positioning for manufacturing executives.
    </p>

    {{-- Category Filter Pills (Horizontal swipe on mobile, wrapped on desktop) --}}
    @if(!empty($categories) && $categories->count() > 0)
      <div class="flex overflow-x-auto no-scrollbar sm:flex-wrap items-center justify-start sm:justify-center gap-2 pb-2 sm:pb-0">
        <a href="{{ route('blog.index') }}" class="shrink-0 px-4 sm:px-5 py-2 rounded-full text-xs font-bold uppercase tracking-wider transition-all {{ empty($categorySlug) ? 'bg-brand-growthGreen text-white shadow-md' : 'bg-white/10 text-white/80 hover:bg-white/20' }}">
          All Articles
        </a>
        @foreach($categories as $cat)
          <a href="{{ route('blog.category', $cat->slug) }}" class="shrink-0 px-4 sm:px-5 py-2 rounded-full text-xs font-bold uppercase tracking-wider transition-all {{ (!empty($categorySlug) && $categorySlug === $cat->slug) ? 'bg-brand-growthGreen text-white shadow-md' : 'bg-white/10 text-white/80 hover:bg-white/20' }}">
            {{ $cat->name }}
          </a>
        @endforeach
      </div>
    @endif
  </div>
</section>

{{-- Articles Grid --}}
<section class="py-14 sm:py-20 bg-brand-offWhite">
  <div class="max-w-[1200px] mx-auto px-4 sm:px-6">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
      @forelse($posts as $post)
        <article class="group bg-white rounded-3xl p-6 border border-gray-200/80 hover:border-brand-growthGreen/50 shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1 flex flex-col justify-between h-full">
          <div>
            <!-- Image with direct article link -->
            <a href="{{ route('blog.show', $post->slug) }}" class="block rounded-2xl overflow-hidden aspect-[16/10] mb-5 bg-gray-100 relative img-zoom-container">
              <img src="{{ $post->featured_image ?? 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=800&q=80' }}" alt="{{ $post->title }}" class="w-full h-full object-cover img-zoom transition-transform duration-500 group-hover:scale-105" loading="lazy">
              @if($post->category)
                <span class="absolute top-3 left-3 bg-[#07191D]/85 backdrop-blur-md text-brand-limeGreen border border-white/10 px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider">
                  {{ $post->category->name }}
                </span>
              @endif
            </a>

            <!-- Meta Row -->
            <div class="flex items-center gap-2 text-xs text-gray-500 mb-3">
              <span class="font-medium">{{ $post->published_at ? $post->published_at->format('M d, Y') : now()->format('M d, Y') }}</span>
              <span>&bull;</span>
              <span class="font-medium">{{ $post->reading_time ?? 5 }} min read</span>
            </div>

            <!-- Article Title with direct link -->
            <h3 class="font-display font-bold text-lg sm:text-xl text-brand-midnightNavy leading-snug mb-3 group-hover:text-brand-growthGreen transition-colors">
              <a href="{{ route('blog.show', $post->slug) }}">
                {{ $post->title }}
              </a>
            </h3>

            <!-- Excerpt -->
            <p class="text-xs sm:text-sm text-brand-slateGrey line-clamp-3 leading-relaxed mb-6">
              {{ $post->excerpt }}
            </p>
          </div>

          <!-- Footer Link -->
          <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
            <a href="{{ route('blog.show', $post->slug) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-brand-deepTeal group-hover:text-brand-growthGreen transition-colors">
              <span>Read Full Article</span>
              <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
            <span class="text-[11px] text-gray-400 font-medium">{{ number_format($post->views_count ?? 1) }} views</span>
          </div>
        </article>
      @empty
        <div class="col-span-3 text-center py-16 bg-white rounded-3xl border border-gray-100 text-brand-slateGrey">
          <p>No articles found under this category. Please check back shortly.</p>
        </div>
      @endforelse
    </div>

    {{-- Pagination Links --}}
    @if($posts->hasPages())
      <div class="mt-14 flex justify-center">
        {{ $posts->links() }}
      </div>
    @endif
  </div>
</section>
@endsection
