<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth overflow-x-hidden max-w-full">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover, maximum-scale=5.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  {{-- Dynamic SEO Metadata --}}
  <title>{{ $metaTitle ?? 'Rise O Solution | Build Your Brand. Accelerate Your Growth.' }}</title>
  <meta name="description" content="{{ $metaDescription ?? 'Rise O Solution is a modern branding, marketing, and digital growth agency helping manufacturing, industrial, and B2B businesses scale across India.' }}">
  <meta name="robots" content="{{ $metaRobots ?? ($siteSettings['site_robots'] ?? 'noindex, nofollow') }}">
  <link rel="canonical" href="{{ $canonicalUrl ?? url()->current() }}">

  {{-- Open Graph / Facebook --}}
  <meta property="og:type" content="{{ $ogType ?? 'website' }}">
  <meta property="og:site_name" content="Rise O Solution">
  <meta property="og:title" content="{{ $metaTitle ?? 'Rise O Solution | Build Your Brand. Accelerate Your Growth.' }}">
  <meta property="og:description" content="{{ $metaDescription ?? 'Modern branding, digital marketing, technical SEO, and website development for manufacturing, industrial, and B2B businesses.' }}">
  <meta property="og:url" content="{{ url()->current() }}">
  <meta property="og:image" content="{{ $ogImage ?? asset('assets/images/og-riseo-share.jpg') }}">

  {{-- Twitter Cards --}}
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="{{ $metaTitle ?? 'Rise O Solution' }}">
  <meta name="twitter:description" content="{{ $metaDescription ?? 'Modern branding, digital marketing, technical SEO, and website development for manufacturing, industrial, and B2B businesses.' }}">
  <meta name="twitter:image" content="{{ $ogImage ?? asset('assets/images/og-riseo-share.jpg') }}">

  {{-- Google Fonts: Manrope & Inter --}}
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">

  {{-- Favicon & Brand Icons --}}
  <link rel="icon" type="image/png" href="{{ asset('assets/images/favicon.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('assets/images/favicon.png') }}">

  {{-- Traditional CSS3 Stylesheet Architecture --}}
  <link rel="stylesheet" href="{{ asset('assets/css/frontend.css') }}?v={{ file_exists(public_path('assets/css/frontend.css')) ? filemtime(public_path('assets/css/frontend.css')) : time() }}">

  {{-- Structured Data / JSON-LD --}}
  <script type="application/ld+json">
  {!! json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
      [
        '@type' => 'Organization',
        '@id' => url('/') . '#organization',
        'name' => 'Rise O Solution',
        'url' => url('/'),
        'logo' => asset('assets/images/logo.png'),
        'description' => 'Branding, Digital Marketing, SEO & Website Development Agency for Manufacturing and B2B Enterprises.',
        'slogan' => 'Build Your Brand. Accelerate Your Growth.',
        'address' => [
          '@type' => 'PostalAddress',
          'addressLocality' => 'Vadodara',
          'addressRegion' => 'Gujarat',
          'addressCountry' => 'IN',
        ],
        'contactPoint' => [
          '@type' => 'ContactPoint',
          'telephone' => '+91-97731-24586',
          'contactType' => 'customer service',
          'email' => 'riseosolution@gmail.com',
          'areaServed' => 'IN',
        ],
      ],
      [
        '@type' => 'WebSite',
        '@id' => url('/') . '#website',
        'url' => url('/'),
        'name' => 'Rise O Solution',
        'publisher' => [
          '@id' => url('/') . '#organization',
        ],
      ],
    ],
  ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
  </script>
  @stack('styles')
  @stack('schema')
</head>
<body class="font-sans antialiased text-[#142B35] bg-[#070b0c] selection:bg-brand-growthGreen selection:text-white w-full max-w-full min-h-screen relative overflow-x-hidden">

  {{-- Admin Launch Mode Preview Banner --}}
  @if($isAdminLaunchPreview ?? false)
    <div class="bg-gradient-to-r from-amber-400 via-amber-300 to-amber-400 text-slate-950 font-semibold text-xs py-2 px-4 text-center sticky top-0 z-[100] shadow-md flex items-center justify-center gap-2">
      <span class="inline-block w-2 h-2 rounded-full bg-slate-900 animate-ping"></span>
      <span><strong>Admin Preview:</strong> Launch Mode is set to <strong>{{ strtoupper(str_replace('_', ' ', $currentLaunchMode ?? 'landing_only')) }}</strong>. Inner pages are hidden from public visitors.</span>
      <a href="{{ route('admin.settings.index') }}" class="underline hover:text-black font-bold ml-2">Change in Settings &rarr;</a>
    </div>
  @endif

  {{-- Header Component --}}
  @unless($hideHeader ?? false)
    <x-frontend.header />
  @endunless

  {{-- Main Content --}}
  <main id="main-content" role="main" class="w-full max-w-full overflow-x-hidden">
    {{-- Flash Alerts --}}
    @if(session('success') || session('error') || session('warning') || session('info'))
      <div class="max-w-[1200px] mx-auto px-6 pt-24">
        @if(session('success'))
          <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 p-4 rounded-xl shadow-sm mb-4 flex items-center justify-between">
            <span>{{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900">&times;</button>
          </div>
        @endif
        @if(session('error'))
          <div class="bg-rose-50 border-l-4 border-rose-500 text-rose-800 p-4 rounded-xl shadow-sm mb-4 flex items-center justify-between">
            <span>{{ session('error') }}</span>
            <button onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-900">&times;</button>
          </div>
        @endif
      </div>
    @endif

    @yield('content')
  </main>

  {{-- Footer Component --}}
  @unless($hideFooter ?? false)
    <x-frontend.footer />
  @endunless

  {{-- Vanilla JavaScript --}}
  <script src="{{ asset('assets/js/main.js') }}?v={{ file_exists(public_path('assets/js/main.js')) ? filemtime(public_path('assets/js/main.js')) : time() }}" defer></script>
  @stack('scripts')
</body>
</html>
