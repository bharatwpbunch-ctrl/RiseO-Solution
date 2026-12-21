@extends('layouts.admin', ['pageTitle' => 'Admin Profile'])

@section('content')
<div class="admin-page-header">
  <div>
    <h1 class="admin-page-title">Admin Profile &amp; Author Identity</h1>
    <p class="admin-page-subtitle">Manage your administrator account name, credentials, and default author persona across the blog.</p>
  </div>
</div>

<div class="admin-card" style="max-w: 800px;">
  <div class="admin-card-body">
    <form action="{{ route('admin.profile.update') }}" method="POST">
      @csrf
      @method('PUT')

      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
        {{-- Account & Author Information --}}
        <div>
          <h4 style="font-size: 0.95rem; font-weight: 700; margin-bottom: 1rem; color: var(--color-midnight-navy);">Personal &amp; Author Identity</h4>

          <div class="form-group">
            <label class="form-label form-label-required" for="name">Author / Administrator Name</label>
            <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required placeholder="e.g. Dhruv Gajera">
            <div class="form-help">This name is displayed as the author on all blog posts assigned to your account.</div>
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="form-group">
            <label class="form-label form-label-required" for="email">Email Address</label>
            <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="form-group">
            <label class="form-label" for="phone">Phone Number</label>
            <input type="text" id="phone" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone) }}" placeholder="+91 ...">
            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="form-group">
            <label class="form-label" for="avatar">Profile Avatar URL</label>
            <input type="text" id="avatar" name="avatar" class="form-control @error('avatar') is-invalid @enderror" value="{{ old('avatar', $user->avatar) }}" placeholder="https://... or /assets/images/...">
            @error('avatar') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
        </div>

        {{-- Security / Password --}}
        <div>
          <h4 style="font-size: 0.95rem; font-weight: 700; margin-bottom: 1rem; color: var(--color-midnight-navy);">Security &amp; Password</h4>
          <p style="font-size: var(--font-size-xs); color: var(--color-slate-grey); margin-bottom: 1.25rem;">Leave password fields blank to keep your current password unchanged.</p>

          <div class="form-group">
            <label class="form-label" for="password">New Password</label>
            <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Min. 8 characters">
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="form-group">
            <label class="form-label" for="password_confirmation">Confirm New Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Repeat new password">
          </div>
        </div>
      </div>

      <div class="form-actions" style="margin-top: 1.5rem; border-top: 1px solid var(--color-border-light); padding-top: 1.25rem;">
        <button type="submit" class="btn btn-primary">
          <span>Save Profile Changes</span>
        </button>
      </div>
    </form>
  </div>
</div>
@endsection

