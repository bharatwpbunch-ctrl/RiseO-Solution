@extends('layouts.frontend')

@push('schema')
<script type="application/ld+json">
{!! json_encode([
  '@context' => 'https://schema.org',
  '@type' => 'BlogPosting',
  'headline' => $post?->title ?? ucwords(str_replace('-', ' ', $slug)),
  'description' => $post?->excerpt ?? 'Actionable digital marketing and SEO analysis for B2B enterprises.',
  'datePublished' => optional($post?->published_at ?? $post?->created_at)->toIso8601String(),
  'dateModified' => optional($post?->updated_at)->toIso8601String(),
  'author' => [
    '@type' => 'Person',
    'name' => $post?->author?->name ?? 'Dhruv Gajera',
  ],
  'publisher' => [
    '@type' => 'Organization',
    'name' => 'Rise O Solution',
    'logo' => [
      '@type' => 'ImageObject',
      'url' => asset('assets/images/logo.png'),
    ],
  ],
  'mainEntityOfPage' => [
    '@type' => 'WebPage',
    '@id' => url()->current(),
  ],
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endpush

@push('styles')
<style>
/* Scoped Typography for Article Body */
.article-content {
    font-size: 17px;
    line-height: 1.85;
    color: #4a5e66;
}
.article-content h2 {
    font-family: 'Manrope', sans-serif;
    font-weight: 800;
    font-size: clamp(1.5rem, 3vw, 1.875rem);
    line-height: 1.3;
    color: #142B35;
    margin-top: 2.75rem;
    margin-bottom: 1rem;
    letter-spacing: -0.02em;
    scroll-margin-top: 110px;
}
.article-content h3 {
    font-family: 'Manrope', sans-serif;
    font-weight: 700;
    font-size: clamp(1.25rem, 2.5vw, 1.5rem);
    line-height: 1.35;
    color: #142B35;
    margin-top: 2rem;
    margin-bottom: 0.75rem;
    letter-spacing: -0.01em;
    scroll-margin-top: 110px;
}
.article-content p {
    margin-bottom: 1.5rem;
    line-height: 1.85;
}
.article-content ul, .article-content ol {
    margin-bottom: 1.75rem;
    padding-left: 1.5rem;
}
.article-content ul {
    list-style-type: disc;
}
.article-content ol {
    list-style-type: decimal;
}
.article-content li {
    margin-bottom: 0.6rem;
    line-height: 1.75;
}
.article-content strong {
    font-weight: 700;
    color: #142B35;
}
.article-content a {
    color: #248C36;
    text-decoration: underline;
    text-underline-offset: 3px;
    transition: color 0.2s ease;
}
.article-content a:hover {
    color: #073F40;
}
.article-content blockquote {
    border-left: 4px solid #248C36;
    background: #F4F7F5;
    padding: 1.25rem 1.75rem;
    border-radius: 0 1rem 1rem 0;
    margin: 2rem 0;
    font-style: italic;
    color: #142B35;
}
.article-content img {
    border-radius: 1rem;
    margin: 2rem 0;
    width: 100%;
    object-fit: cover;
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
}
/* Table of Contents Active Indicator */
.toc-link.active {
    color: #248C36 !important;
    font-weight: 700 !important;
    border-left-color: #248C36 !important;
}

/* Sticky Share Bar & Sidebar Enhancement */
@media (min-width: 768px) {
    .blog-sticky-share {
        position: -webkit-sticky !important;
        position: sticky !important;
        top: 7rem !important;
    }
}
@media (min-width: 1024px) {
    .blog-sticky-sidebar {
        position: -webkit-sticky !important;
        position: sticky !important;
        top: 7rem !important;
    }
}
</style>
@endpush

@section('content')
<article>
  {{-- ==========================================
       HERO BANNER (Artonest Reference Design)
  =========================================== --}}
  <header class="relative bg-[#070b0c] pt-36 pb-20 md:pt-44 md:pb-28 border-b border-white/10 overflow-hidden z-10">
    <!-- Hero Background Image (Exact Match) -->
    <div class="absolute inset-0 bg-cover bg-center bg-no-repeat pointer-events-none -z-10" style="background-image: url('{{ asset('assets/images/hero-bg.jpg') }}');"></div>
    <div class="absolute inset-0 bg-gradient-to-b from-[#070b0c]/70 via-[#070b0c]/40 to-[#070b0c] pointer-events-none -z-10"></div>
    <!-- Smooth Bottom Gradient to prevent severed background image arcs -->
    <div class="absolute inset-x-0 bottom-0 h-36 bg-gradient-to-t from-[#070b0c] via-[#070b0c]/80 to-transparent pointer-events-none -z-10"></div>

    <!-- Ambient Radial Light Beam Background -->
    <div class="absolute top-0 right-1/4 w-[500px] h-[500px] bg-brand-deepTeal/25 rounded-full blur-[140px] pointer-events-none -z-10"></div>
    <div class="absolute bottom-0 left-1/4 w-[450px] h-[450px] bg-brand-growthGreen/15 rounded-full blur-[140px] pointer-events-none -z-10"></div>

    <div class="max-w-[1240px] mx-auto px-6 relative z-20">
      <!-- Breadcrumb -->
      <nav class="flex items-center gap-2 text-xs uppercase tracking-widest text-gray-400 font-semibold mb-6">
        <a href="{{ route('blog.index') }}" class="hover:text-white transition-colors">ALL BLOG POSTS</a>
        @if($post?->category)
          <span>/</span>
          <a href="{{ route('blog.category', $post->category->slug) }}" class="text-gray-300 hover:text-brand-limeGreen transition-colors">
            {{ $post->category->name }}
          </a>
        @else
          <span>/</span>
          <span class="text-gray-300">INSIGHTS</span>
        @endif
      </nav>

      <!-- Giant Article Title -->
      <h1 class="font-display font-extrabold text-3xl sm:text-4xl md:text-5xl lg:text-[54px] text-white tracking-tight leading-[1.18] max-w-4xl">
        {{ $post?->title ?? ucwords(str_replace('-', ' ', $slug)) }}
      </h1>
    </div>
  </header>

  {{-- ==========================================
       AUTHOR & DATE META STRIP
  =========================================== --}}
  <div class="bg-white border-b border-gray-200/80 py-4 relative z-20">
    <div class="max-w-[1240px] mx-auto px-6 flex items-center justify-between">
      <!-- Author Profile -->
      <div class="flex items-center gap-3">
        <div class="w-11 h-11 rounded-full overflow-hidden bg-brand-deepTeal text-white font-bold flex items-center justify-center shrink-0 border border-gray-200">
          <img src="{{ $post?->author_display_avatar ?? 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=120&h=120&q=80' }}" alt="{{ $post?->author_display_name ?? 'RiseO Author' }}" class="w-full h-full object-cover">
        </div>
        <div>
          <div class="font-bold text-sm sm:text-base text-brand-midnightNavy leading-tight">
            {{ $post?->author_display_name ?? 'RiseO Author' }}
          </div>
          <div class="text-xs text-gray-400 font-medium">Author</div>
        </div>
      </div>

      <!-- Publication Date -->
      <div class="text-xs sm:text-sm text-gray-500 font-medium">
        {{ $post?->published_at ? $post->published_at->format('j F') : now()->format('j F') }}
      </div>
    </div>
  </div>

  {{-- ==========================================
       MAIN ARTICLE & SIDEBAR (3-Column Layout)
  =========================================== --}}
  <section class="bg-white py-12 md:py-16 text-brand-midnightNavy">
    <div class="max-w-[1240px] mx-auto px-6 flex flex-col lg:flex-row items-start gap-8 lg:gap-14 relative">

      {{-- 1. LEFT STICKY SHARE BAR (Desktop) --}}
      <aside class="hidden md:flex flex-col items-center gap-3 sticky top-28 self-start w-12 shrink-0 blog-sticky-share">
        <span class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider mb-1">Share</span>

        <!-- LinkedIn -->
        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}" target="_blank" rel="noopener" aria-label="Share on LinkedIn" class="w-10 h-10 rounded-xl bg-gray-50 hover:bg-[#0077b5] text-gray-500 hover:text-white border border-gray-200/80 flex items-center justify-center transition-all shadow-sm hover:shadow" title="Share on LinkedIn">
          <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
        </a>

        <!-- Facebook -->
        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" rel="noopener" aria-label="Share on Facebook" class="w-10 h-10 rounded-xl bg-gray-50 hover:bg-[#1877f2] text-gray-500 hover:text-white border border-gray-200/80 flex items-center justify-center transition-all shadow-sm hover:shadow" title="Share on Facebook">
          <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M22.675 0h-21.35c-.732 0-1.325.593-1.325 1.325v21.351c0 .731.593 1.324 1.325 1.324h11.495v-9.294h-3.128v-3.622h3.128v-2.671c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12v9.293h6.116c.73 0 1.323-.593 1.323-1.325v-21.35c0-.732-.593-1.325-1.325-1.325z"/></svg>
        </a>

        <!-- X (Twitter) -->
        <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($post?->title ?? 'Strategic Article') }}" target="_blank" rel="noopener" aria-label="Share on X" class="w-10 h-10 rounded-xl bg-gray-50 hover:bg-black text-gray-500 hover:text-white border border-gray-200/80 flex items-center justify-center transition-all shadow-sm hover:shadow" title="Share on X">
          <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
        </a>

        <!-- Copy Link Button -->
        <button id="copy-article-link" aria-label="Copy Article Link" class="w-10 h-10 rounded-xl bg-gray-50 hover:bg-brand-growthGreen text-gray-500 hover:text-white border border-gray-200/80 flex items-center justify-center transition-all shadow-sm hover:shadow cursor-pointer relative" title="Copy Link">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
          <span id="copy-tooltip" class="absolute left-full ml-2 px-2 py-1 bg-black text-white text-[10px] rounded font-semibold whitespace-nowrap opacity-0 pointer-events-none transition-opacity">Copied!</span>
        </button>
      </aside>

      {{-- 2. CENTER ARTICLE BODY --}}
      <main class="flex-1 min-w-0 max-w-[760px] w-full">
        <!-- Mobile Share Pill Bar (Visible on mobile/tablet, hidden on md+) -->
        <div class="md:hidden flex items-center justify-between gap-2 p-3 rounded-2xl bg-[#F4F7F5] border border-gray-200/80 mb-6">
          <span class="text-xs font-bold text-gray-500 uppercase tracking-wider pl-1">Share</span>
          <div class="flex items-center gap-2">
            <!-- WhatsApp -->
            <a href="https://api.whatsapp.com/send?text={{ urlencode(($post?->title ?? 'Strategic Article') . ' ' . url()->current()) }}" target="_blank" rel="noopener" aria-label="Share on WhatsApp" class="w-9 h-9 rounded-xl bg-[#25D366] text-white flex items-center justify-center shadow-sm">
              <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
            </a>
            <!-- LinkedIn -->
            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}" target="_blank" rel="noopener" aria-label="Share on LinkedIn" class="w-9 h-9 rounded-xl bg-[#0077b5] text-white flex items-center justify-center shadow-sm">
              <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
            </a>
            <!-- X / Twitter -->
            <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($post?->title ?? 'Strategic Article') }}" target="_blank" rel="noopener" aria-label="Share on X" class="w-9 h-9 rounded-xl bg-black text-white flex items-center justify-center shadow-sm">
              <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
            </a>
            <!-- Copy Link -->
            <button onclick="navigator.clipboard.writeText(window.location.href); alert('Link copied to clipboard!');" aria-label="Copy Article Link" class="w-9 h-9 rounded-xl bg-white text-gray-700 border border-gray-300 flex items-center justify-center shadow-sm">
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
            </button>
          </div>
        </div>

        <!-- Lead Excerpt Paragraph -->
        @if($post?->excerpt)
          <div class="text-base sm:text-lg md:text-[20px] font-normal text-brand-midnightNavy leading-[1.75] mb-6 sm:mb-8">
            {!! nl2br(e($post->excerpt)) !!}
          </div>
        @endif

        <hr class="border-gray-200/80 mb-8 sm:mb-10">

        <!-- Rich Article Content -->
        <div id="article-body" class="article-content">
          @if($post?->content)
            {!! $post->content !!}
          @else
            <h2>The State of B2B Growth in 2026</h2>
            <p>
              In 2026, digital visibility has become a core driver of corporate and industrial growth. B2B leaders and engineering executives now rely on precision digital search architectures to generate qualified procurement opportunities.
            </p>
            <h2>Key Capabilities Transforming the Industry</h2>
            <p>
              Modern procurement managers perform exhaustive technical vetting online before submitting an RFQ. Building distinct technical authority and page speed directly drives high-value inbound contracts.
            </p>
          @endif
        </div>

        <!-- Mobile Share Row -->
        <div class="mt-12 pt-6 border-t border-gray-100 flex items-center gap-3 md:hidden">
          <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Share:</span>
          <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}" target="_blank" rel="noopener" class="w-9 h-9 rounded-lg bg-gray-100 text-gray-600 flex items-center justify-center">
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
          </a>
          <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}" target="_blank" rel="noopener" class="w-9 h-9 rounded-lg bg-gray-100 text-gray-600 flex items-center justify-center">
            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
          </a>
        </div>

        <!-- Author Callout Box -->
        <div class="mt-14 p-8 rounded-3xl bg-[#F4F7F5] border border-gray-200/80 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
          <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-full overflow-hidden bg-brand-deepTeal text-brand-limeGreen font-bold flex items-center justify-center font-display text-xl shrink-0 border-2 border-white shadow-sm">
              <img src="{{ $post?->author_display_avatar ?? 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=120&h=120&q=80' }}" alt="{{ $post?->author_display_name ?? 'RiseO Author' }}" class="w-full h-full object-cover">
            </div>
            <div>
              <div class="text-base font-bold text-brand-midnightNavy">{{ $post?->author_display_name ?? 'RiseO Author' }}</div>
              <div class="text-xs text-gray-500 font-medium">{{ $post?->author_display_title ?? 'B2B Strategy & Technical Marketing Director' }}</div>
            </div>
          </div>

          <a href="{{ \App\Models\Setting::get('blog_author_connect_url', route('contact.index')) }}" class="inline-flex items-center gap-2 bg-brand-growthGreen hover:bg-brand-deepTeal text-white font-bold text-xs uppercase tracking-wider px-5 py-3 rounded-full transition-all shadow-sm hover:shadow shrink-0">
            <span>Connect with Author</span>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
          </a>
        </div>
      </main>

      {{-- 3. RIGHT STICKY SIDEBAR (Table of Contents & CTA) --}}
      <aside class="w-full lg:w-80 shrink-0 lg:sticky lg:top-28 self-start space-y-6 blog-sticky-sidebar">
        
        <!-- Table of contents Card -->
        <div class="bg-white rounded-2xl p-6 border border-gray-200/80 shadow-sm">
          <h3 class="font-display font-bold text-base text-brand-midnightNavy mb-4 tracking-tight">
            Table of contents
          </h3>

          <nav id="toc-nav" class="space-y-1.5 text-xs sm:text-[13px] text-gray-600 font-medium border-l border-gray-100">
            <!-- Dynamically populated via Vanilla JavaScript -->
          </nav>
        </div>

        <!-- Reading Progress & Time Indicator -->
        <div class="space-y-3">
          <!-- Green Scroll Progress Bar -->
          <div class="w-full h-1 bg-gray-100 rounded-full overflow-hidden">
            <div id="read-progress-bar" class="h-full bg-brand-growthGreen w-0 transition-all duration-150"></div>
          </div>

          <!-- Reading Time -->
          <div class="flex items-center gap-1.5 text-xs font-bold text-gray-500 uppercase tracking-wider">
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>{{ $post?->reading_time ?? 8 }} MIN READ</span>
          </div>
        </div>

        <!-- Solid Black Action Button (REQUEST A QUOTE) -->
        <a href="{{ route('contact.index') }}" class="block w-full bg-[#111718] hover:bg-brand-growthGreen text-white text-xs font-bold uppercase tracking-widest py-4 px-6 rounded-xl text-center transition-all duration-300 shadow-md hover:shadow-xl cursor-pointer">
          REQUEST A QUOTE
        </a>

        <!-- Quick Consultation Advisory Card -->
        <div class="p-5 rounded-2xl bg-[#F4F7F5] border border-gray-200/70">
          <div class="text-xs font-bold uppercase tracking-wider text-brand-growthGreen mb-1">Commercial Growth</div>
          <h4 class="font-bold text-sm text-brand-midnightNavy mb-2">Need Help Executing This Strategy?</h4>
          <p class="text-xs text-brand-slateGrey mb-4 leading-relaxed">
            Our specialized engineers and strategists help B2B enterprises outrank competitors and capture high-intent RFQs.
          </p>
          <a href="{{ route('contact.index') }}" class="inline-flex items-center gap-1 text-xs font-bold text-brand-deepTeal hover:text-brand-growthGreen transition-colors">
            <span>Schedule Discovery Call</span>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
          </a>
        </div>
      </aside>

    </div>
  </section>

  {{-- ==========================================
       RELATED STRATEGIC ARTICLES
  =========================================== --}}
  @if(!empty($relatedPosts) && $relatedPosts->count() > 0)
    <section class="py-20 bg-[#F4F7F5] border-t border-gray-200/80">
      <div class="max-w-[1240px] mx-auto px-6">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12">
          <div>
            <span class="text-xs uppercase tracking-widest font-bold text-brand-growthGreen mb-2 block">Further Reading</span>
            <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-brand-midnightNavy">Related Strategic Articles</h2>
          </div>
          <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-brand-deepTeal hover:text-brand-growthGreen transition-colors">
            <span>View All Insights</span>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
          </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
          @foreach($relatedPosts as $rel)
            <article class="bg-white rounded-3xl p-6 border border-gray-200/80 hover:border-brand-growthGreen/50 shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1 flex flex-col justify-between">
              <div>
                <a href="{{ route('blog.show', $rel->slug) }}" class="block rounded-2xl overflow-hidden aspect-[16/10] mb-5 bg-gray-100 img-zoom-container">
                  <img src="{{ $rel->featured_image ?? 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=800&q=80' }}" alt="{{ $rel->title }}" class="w-full h-full object-cover img-zoom transition-transform duration-500 hover:scale-105" loading="lazy">
                </a>
                <span class="text-[11px] font-bold uppercase tracking-wider text-brand-growthGreen block mb-2">{{ $rel->category?->name ?? 'Insight' }}</span>
                <h3 class="font-display font-bold text-base sm:text-lg text-brand-midnightNavy mb-2 hover:text-brand-growthGreen transition-colors leading-snug">
                  <a href="{{ route('blog.show', $rel->slug) }}">
                    {{ $rel->title }}
                  </a>
                </h3>
                <p class="text-xs sm:text-sm text-brand-slateGrey line-clamp-3 leading-relaxed mb-4">{{ $rel->excerpt }}</p>
              </div>
              <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                <a href="{{ route('blog.show', $rel->slug) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-brand-deepTeal hover:text-brand-growthGreen transition-colors">
                  <span>Read Article</span>
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
                <span class="text-[11px] text-gray-400 font-medium">{{ $rel->reading_time ?? 5 }} min</span>
              </div>
            </article>
          @endforeach
        </div>
      </div>
    </section>
  @endif
</article>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    // 1. DYNAMIC TABLE OF CONTENTS GENERATION & SCROLLSPY
    const articleBody = document.getElementById('article-body');
    const tocNav = document.getElementById('toc-nav');
    const progressBar = document.getElementById('read-progress-bar');

    if (articleBody && tocNav) {
        const headings = articleBody.querySelectorAll('h2');

        if (headings.length > 0) {
            headings.forEach(function (heading, index) {
                // Ensure heading has an ID
                if (!heading.id) {
                    heading.id = 'heading-' + (index + 1);
                }

                // Create TOC Link
                const link = document.createElement('a');
                link.href = '#' + heading.id;
                link.className = 'toc-link block py-1.5 px-3 border-l-2 border-transparent text-gray-600 hover:text-[#248C36] transition-all leading-snug';
                link.textContent = (index + 1) + '. ' + heading.textContent.trim();

                // Smooth scroll with header offset
                link.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.getElementById(heading.id);
                    if (target) {
                        const topOffset = target.getBoundingClientRect().top + window.scrollY - 100;
                        window.scrollTo({ top: topOffset, behavior: 'smooth' });
                    }
                });

                tocNav.appendChild(link);
            });

            // Scrollspy with IntersectionObserver or Scroll Listener
            const tocLinks = tocNav.querySelectorAll('.toc-link');

            const highlightToc = () => {
                let currentId = '';
                const scrollPos = window.scrollY + 130;

                headings.forEach(function (heading) {
                    const top = heading.getBoundingClientRect().top + window.scrollY;
                    if (scrollPos >= top) {
                        currentId = heading.id;
                    }
                });

                tocLinks.forEach(function (link) {
                    if (currentId && link.getAttribute('href') === '#' + currentId) {
                        link.classList.add('active');
                    } else {
                        link.classList.remove('active');
                    }
                });
            };

            window.addEventListener('scroll', highlightToc, { passive: true });
            highlightToc();
        } else {
            // Fallback message if no h2 headings
            const emptyNotice = document.createElement('div');
            emptyNotice.className = 'text-xs text-gray-400 italic py-2 pl-3';
            emptyNotice.textContent = '1. Overview & Key Insights';
            tocNav.appendChild(emptyNotice);
        }
    }

    // 2. READING PROGRESS BAR
    if (progressBar && articleBody) {
        const updateProgress = () => {
            const articleRect = articleBody.getBoundingClientRect();
            const articleTop = articleRect.top + window.scrollY;
            const articleHeight = articleRect.height;
            const windowHeight = window.innerHeight;

            const scrollDistance = window.scrollY - articleTop;
            const totalScrollable = articleHeight - windowHeight;

            let percentage = 0;
            if (totalScrollable > 0) {
                percentage = Math.min(100, Math.max(0, (scrollDistance / totalScrollable) * 100));
            } else if (scrollDistance > 0) {
                percentage = 100;
            }

            progressBar.style.width = percentage + '%';
        };

        window.addEventListener('scroll', updateProgress, { passive: true });
        updateProgress();
    }

    // 3. COPY LINK TO CLIPBOARD
    const copyBtn = document.getElementById('copy-article-link');
    const tooltip = document.getElementById('copy-tooltip');

    if (copyBtn && tooltip) {
        copyBtn.addEventListener('click', function () {
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(window.location.href).then(function () {
                    showTooltip();
                }).catch(function () {
                    fallbackCopy();
                });
            } else {
                fallbackCopy();
            }
        });

        function fallbackCopy() {
            const tempInput = document.createElement('input');
            tempInput.value = window.location.href;
            document.body.appendChild(tempInput);
            tempInput.select();
            document.execCommand('copy');
            document.body.removeChild(tempInput);
            showTooltip();
        }

        function showTooltip() {
            tooltip.style.opacity = '1';
            setTimeout(function () {
                tooltip.style.opacity = '0';
            }, 2000);
        }
    }
});
</script>
@endpush
