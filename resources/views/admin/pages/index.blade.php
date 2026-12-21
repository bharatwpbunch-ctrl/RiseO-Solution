@extends('layouts.admin', ['pageTitle' => 'Pages & Sections'])

@section('content')
<div class="admin-page-header">
  <div>
    <h1 class="admin-page-title">Website Pages &amp; Modular Sections</h1>
    <p class="admin-page-subtitle">Manage pages, customize the live landing page, and temporarily toggle sections on or off for launch.</p>
  </div>
  <div>
    <a href="{{ route('admin.pages.home.edit') }}" class="btn btn-primary">
      <span>⚙️ Configure Home Page Sections</span>
    </a>
  </div>
</div>

{{-- Launch Mode Alert Ribbon --}}
@if(\App\Models\Setting::get('site_launch_mode', 'live') === 'landing_only')
  <div style="background: #fefce8; border: 1px solid #fef08a; border-left: 4px solid #eab308; padding: 1rem 1.25rem; border-radius: 10px; margin-bottom: 1.5rem; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
    <div>
      <strong style="color: #854d0e; font-size: 0.95rem;">🟡 Landing Page Only Mode Active</strong>
      <p style="margin: 0.25rem 0 0; color: #a16207; font-size: 0.85rem;">
        Only the <strong>Home Page</strong> is visible to public visitors. Inner pages currently redirect visitors to the Coming Soon page. You can customize which sections appear on the homepage below.
      </p>
    </div>
    <a href="{{ route('admin.settings.index') }}" class="btn btn-outline" style="font-size: 0.8rem; padding: 0.4rem 0.8rem;">Change in Settings &rarr;</a>
  </div>
@endif

{{-- Core Pages Overview Card --}}
<div class="admin-card">
  <div class="admin-card-header" style="display: flex; align-items: center; justify-content: space-between;">
    <div>
      <div class="admin-card-title">Website Pages Directory</div>
      <div class="admin-card-subtitle">Overview of site pages and their launch status</div>
    </div>
  </div>

  <div class="admin-card-body" style="padding: 0;">
    <div class="table-responsive">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Page Title</th>
            <th>Public URL</th>
            <th>Modular Sections</th>
            <th>Launch Visibility</th>
            <th style="text-align: right;">Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach($pages as $page)
            <tr>
              <td>
                <div style="font-weight: 700; color: #0f172a; font-size: 0.95rem;">{{ $page['title'] }}</div>
                <div style="font-size: 0.8rem; color: #64748b;">{{ $page['description'] }}</div>
              </td>
              <td>
                <a href="{{ $page['url'] }}" target="_blank" style="color: #198f84; font-size: 0.85rem; text-decoration: none; display: inline-flex; items-center; gap: 0.25rem;">
                  <span>/{{ $page['slug'] === 'home' ? '' : $page['slug'] }}</span>
                  <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                </a>
              </td>
              <td>
                @if($page['slug'] === 'home')
                  <span class="badge" style="background: #e0f2fe; color: #0369a1; font-weight: 600; font-size: 0.75rem; padding: 0.25rem 0.5rem; border-radius: 6px;">
                    {{ $page['active_sections'] }} / {{ $page['sections_count'] }} Sections Active
                  </span>
                @else
                  <span style="font-size: 0.85rem; color: #64748b;">{{ $page['sections_count'] }} Sections</span>
                @endif
              </td>
              <td>
                @if(str_contains($page['status'], 'Hidden'))
                  <span class="badge" style="background: #fef3c7; color: #92400e; font-weight: 700; font-size: 0.75rem; padding: 0.25rem 0.6rem; border-radius: 9999px;">
                    {{ $page['status'] }}
                  </span>
                @else
                  <span class="badge" style="background: #dcfce7; color: #166534; font-weight: 700; font-size: 0.75rem; padding: 0.25rem 0.6rem; border-radius: 9999px;">
                    🟢 Live
                  </span>
                @endif
              </td>
              <td style="text-align: right;">
                @if($page['edit_route'])
                  <a href="{{ $page['edit_route'] }}" class="btn btn-outline" style="font-size: 0.8rem; padding: 0.35rem 0.75rem;">
                    @if($page['slug'] === 'home')
                      <span>⚙️ Edit Sections</span>
                    @else
                      <span>Manage Content</span>
                    @endif
                  </a>
                @else
                  <span style="font-size: 0.8rem; color: #94a3b8;">Locked Layout</span>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection

