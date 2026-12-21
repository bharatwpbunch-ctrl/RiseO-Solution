<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="robots" content="noindex, nofollow">

  <title>{{ $pageTitle ?? 'Admin' }} | Rise O Solution CMS</title>

  {{-- Favicon --}}
  <link rel="icon" type="image/png" href="{{ asset('assets/images/favicon.png') }}">

  {{-- Fonts --}}
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">

  {{-- Styles --}}
  <link rel="stylesheet" href="{{ asset('assets/css/variables.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/base.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/components.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
  @stack('styles')
</head>
<body>
  <div class="admin-shell">
    {{-- Sidebar --}}
    <x-admin.sidebar />

    {{-- Main Working Area --}}
    <div class="admin-main">
      {{-- Topbar --}}
      <x-admin.topbar :pageTitle="$pageTitle ?? 'Dashboard'" />

      {{-- Admin Content --}}
      <main class="admin-content" role="main">
        {{-- Flash Alerts --}}
        <x-frontend.alert />

        @yield('content')
      </main>
    </div>
  </div>

  {{-- Scripts --}}
  <script src="{{ asset('assets/js/admin.js') }}" defer></script>
  @stack('scripts')
</body>
</html>

