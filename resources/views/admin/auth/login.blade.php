<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>Admin Sign In | Rise O Solution CMS</title>

  {{-- Favicon --}}
  <link rel="icon" type="image/png" href="{{ asset('assets/images/favicon.png') }}">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('assets/css/variables.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/base.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/components.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body class="admin-login-body">
  <div class="login-card">
    <div class="login-header text-center">
      <a href="{{ route('home') }}" style="display:inline-block; margin-bottom:1.25rem;">
        <img src="{{ asset('assets/images/logo-dark.png') }}" alt="RiseO Solution" style="height:44px; width:auto; margin:0 auto; display:block;">
      </a>
      <h1 class="text-xl font-bold" style="color:var(--color-midnight-navy);">Sign in to Admin</h1>
      <p class="text-sm text-muted mt-1">Authorized personnel and growth team only</p>
    </div>

    {{-- Feedback Alerts --}}
    <x-frontend.alert />

    @if ($errors->any())
      <div class="alert alert-danger" role="alert">
        <ul style="margin: 0; padding-left: 1rem; list-style: disc;">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    {{-- Login Form --}}
    <form action="{{ route('admin.login.submit') }}" method="POST" autocomplete="off">
      @csrf

      <div class="form-group">
        <label for="email" class="form-label">Email Address</label>
        <input 
          type="email" 
          id="email" 
          name="email" 
          value="{{ old('email') }}" 
          class="form-control" 
          required 
          autofocus 
          placeholder="riseosolution@gmail.com"
        >
      </div>

      <div class="form-group">
        <label for="password" class="form-label">Password</label>
        <input 
          type="password" 
          id="password" 
          name="password" 
          class="form-control" 
          required 
          placeholder="••••••••••••"
        >
      </div>

      <div class="flex items-center justify-between mb-6">
        <label class="flex items-center gap-2 text-sm text-muted" style="cursor: pointer;">
          <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
          <span>Remember this device</span>
        </label>
      </div>

      <button type="submit" class="btn btn-primary btn-block btn-lg">
        <span>Sign In to Dashboard</span>
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
      </button>
    </form>

    <div class="text-center mt-6">
      <a href="{{ route('home') }}" class="text-xs text-muted" style="text-decoration:none;">
        &larr; Return to public website
      </a>
    </div>
  </div>
</body>
</html>

