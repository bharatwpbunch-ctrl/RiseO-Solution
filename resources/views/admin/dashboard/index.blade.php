@extends('layouts.admin', ['pageTitle' => 'Dashboard Overview'])

@section('content')
<div class="admin-page-header">
  <div>
    <h1 class="admin-page-title">Admin Dashboard</h1>
    <p class="admin-page-subtitle">Dashboard Overview &bull; Welcome back, {{ $currentUser->name }} &bull; Rise O Solution Content Management Portal</p>
  </div>
  <div class="flex items-center gap-3">
    <a href="{{ route('home') }}" target="_blank" class="btn btn-outline btn-sm">
      <span>View Public Site</span>
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
    </a>
    <a href="{{ route('admin.posts.create') }}" class="btn btn-primary btn-sm">
      <span>+ New Article</span>
    </a>
  </div>
</div>

{{-- Top Row: Core CMS Counters --}}
<div class="grid grid-cols-4 mb-8">
  <div class="metric-card">
    <div>
      <div class="metric-label">Services</div>
      <div class="metric-value">{{ $stats['total_services'] }}</div>
      <div class="text-xs text-muted mt-1"><a href="{{ route('admin.services.index') }}" class="text-primary">Manage Services &rarr;</a></div>
    </div>
    <div class="metric-icon-wrap icon-teal">&#9881;</div>
  </div>

  <div class="metric-card">
    <div>
      <div class="metric-label">Industries</div>
      <div class="metric-value">{{ $stats['total_industries'] }}</div>
      <div class="text-xs text-muted mt-1"><a href="{{ route('admin.industries.index') }}" class="text-primary">Manage Sectors &rarr;</a></div>
    </div>
    <div class="metric-icon-wrap icon-growth">&#9874;</div>
  </div>

  <div class="metric-card">
    <div>
      <div class="metric-label">Case Studies</div>
      <div class="metric-value">{{ $stats['total_projects'] }}</div>
      <div class="text-xs text-muted mt-1"><a href="{{ route('admin.projects.index') }}" class="text-primary">Manage Portfolio &rarr;</a></div>
    </div>
    <div class="metric-icon-wrap icon-blue">&#9733;</div>
  </div>

  <div class="metric-card">
    <div>
      <div class="metric-label">Enquiries</div>
      <div class="metric-value flex items-center gap-2">
        <span>{{ $stats['total_enquiries'] }}</span>
        @if($stats['new_enquiries'] > 0)
          <span class="badge badge-accent text-xs">{{ $stats['new_enquiries'] }} New</span>
        @endif
      </div>
      <div class="text-xs text-muted mt-1"><a href="{{ route('admin.enquiries.index') }}" class="text-primary">View Inquiries &rarr;</a></div>
    </div>
    <div class="metric-icon-wrap icon-amber">&#9993;</div>
  </div>
</div>

{{-- Bottom Row: Recent Enquiries & System Architecture --}}
<div class="grid grid-cols-2 gap-8">
  {{-- Recent Inquiries --}}
  <div class="card">
    <div class="card-header flex items-center justify-between">
      <h3 class="text-lg font-bold">Recent Leads &amp; Inquiries</h3>
      <a href="{{ route('admin.enquiries.index') }}" class="text-xs font-semibold text-primary">View All ({{ $stats['total_enquiries'] }})</a>
    </div>
    <div class="card-body">
      @if($recentEnquiries->isNotEmpty())
        <div class="table-responsive">
          <table class="table">
            <thead>
              <tr>
                <th>Lead</th>
                <th>Company</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @foreach($recentEnquiries as $lead)
                <tr>
                  <td>
                    <span class="font-semibold">{{ $lead->name }}</span>
                    <div class="text-xs text-muted">{{ $lead->email }}</div>
                  </td>
                  <td>{{ $lead->company ?? '—' }}</td>
                  <td>
                    <span class="badge {{ $lead->status === 'new' ? 'badge-accent' : ($lead->status === 'qualified' ? 'badge-primary' : 'badge-secondary') }}">
                      {{ ucfirst($lead->status) }}
                    </span>
                  </td>
                  <td>
                    <a href="{{ route('admin.enquiries.show', $lead->id) }}" class="btn btn-outline btn-sm py-1 px-2 text-xs">
                      View
                    </a>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @else
        <p class="text-sm text-muted">No client inquiries received yet.</p>
      @endif
    </div>
  </div>

  {{-- Quick CMS Controls & System Info --}}
  <div class="card">
    <div class="card-header flex items-center justify-between">
      <h3 class="text-lg font-bold">System Status &amp; Controls</h3>
      <span class="badge badge-primary">{{ $stats['system_status'] }}</span>
    </div>
    <div class="card-body space-y-4">
      <div class="p-4 bg-brand-offWhite rounded-xl border border-gray-100 flex items-center justify-between">
        <div>
          <div class="text-sm font-bold text-brand-midnightNavy">Site Settings &amp; Technical SEO</div>
          <div class="text-xs text-muted">Manage global meta tags, contact info, and branding.</div>
        </div>
        <a href="{{ route('admin.settings.index') }}" class="btn btn-outline btn-sm">Edit Settings</a>
      </div>

      <div class="p-4 bg-brand-offWhite rounded-xl border border-gray-100 flex items-center justify-between">
        <div>
          <div class="text-sm font-bold text-brand-midnightNavy">Publish Strategic Article</div>
          <div class="text-xs text-muted">Add technical insights or industrial guides to the blog.</div>
        </div>
        <a href="{{ route('admin.posts.create') }}" class="btn btn-primary btn-sm">+ Add Post</a>
      </div>

      <div class="pt-4 border-t border-gray-100 text-xs text-muted flex items-center justify-between">
        <span>Framework: Laravel {{ $stats['laravel_version'] }} &bull; PHP {{ $stats['php_version'] }}</span>
        <span>Admins: {{ $stats['active_admins'] }} Active</span>
      </div>
    </div>
  </div>
</div>
@endsection
