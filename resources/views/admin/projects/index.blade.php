@extends('layouts.admin', ['pageTitle' => 'Portfolio Management'])

@section('content')
<div class="admin-page-header">
  <div>
    <h1 class="admin-page-title">Portfolio &amp; Case Studies</h1>
    <p class="admin-page-subtitle">Showcase client transformations, quantified results, and client testimonials.</p>
  </div>
  <div>
    <a href="{{ route('admin.projects.create') }}" class="btn btn-primary btn-sm">
      <span>+ Add New Case Study</span>
    </a>
  </div>
</div>

<div class="admin-card">
  <div class="admin-card-header">
    <div class="admin-card-title">All Case Studies ({{ $projects->total() }})</div>
  </div>
  <div class="admin-table-responsive">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Case Study Title</th>
          <th>Client Name</th>
          <th>Sector</th>
          <th>Key Metrics</th>
          <th>Status</th>
          <th style="width: 140px; text-align: right;">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($projects as $project)
          <tr>
            <td>
              <div style="font-weight: 600; color: var(--color-midnight-navy);">{{ $project->title }}</div>
              <div style="font-size: 0.75rem; color: var(--color-slate-grey);">/portfolio/{{ $project->slug }}</div>
            </td>
            <td style="font-weight: 500;">{{ $project->client_name }}</td>
            <td>
              <span class="badge badge-neutral">{{ $project->industry_slug ?? 'Industrial' }}</span>
            </td>
            <td>
              @if(!empty($project->metrics))
                <div style="display:flex; gap:0.35rem; flex-wrap:wrap;">
                  @foreach($project->metrics as $m)
                    <span class="badge badge-info" style="font-size:0.65rem;">{{ $m['label'] }}: {{ $m['value'] }}</span>
                  @endforeach
                </div>
              @else
                <span style="color: #94a3b8; font-size: 0.75rem;">—</span>
              @endif
            </td>
            <td>
              @if($project->is_published)
                <span class="badge badge-success">Published</span>
              @else
                <span class="badge badge-neutral">Draft</span>
              @endif
            </td>
            <td style="text-align: right;">
              <div class="table-actions">
                <a href="{{ route('portfolio.show', $project->slug) }}" target="_blank" class="btn-icon" title="View Public Page">
                  <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                </a>
                <a href="{{ route('admin.projects.edit', $project) }}" class="btn-icon" title="Edit Case Study">
                  <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                </a>
                <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this case study?');" style="display:inline;">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn-icon btn-icon-danger" title="Delete Case Study">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                  </button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" style="text-align: center; padding: 2rem; color: var(--color-slate-grey);">
              No case studies found. Click "+ Add New Case Study" to create one.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($projects->hasPages())
    <div style="padding: 1rem 1.5rem; border-top: 1px solid var(--color-border-light);">
      {{ $projects->links() }}
    </div>
  @endif
</div>
@endsection

