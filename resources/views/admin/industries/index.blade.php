@extends('layouts.admin', ['pageTitle' => 'Industries Management'])

@section('content')
<div class="admin-page-header">
  <div>
    <h1 class="admin-page-title">Industries Management</h1>
    <p class="admin-page-subtitle">Configure industry sectors, bento card highlights, and key B2B focus capabilities.</p>
  </div>
  <div>
    <a href="{{ route('admin.industries.create') }}" class="btn btn-primary btn-sm">
      <span>+ Add New Industry</span>
    </a>
  </div>
</div>

<div class="admin-card">
  <div class="admin-card-header">
    <div class="admin-card-title">All Industries ({{ $industries->total() }})</div>
  </div>
  <div class="admin-table-responsive">
    <table class="admin-table">
      <thead>
        <tr>
          <th style="width: 50px;">Order</th>
          <th>Industry Vertical</th>
          <th>Badge</th>
          <th>Key Focus Points</th>
          <th>Status</th>
          <th style="width: 140px; text-align: right;">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($industries as $industry)
          <tr>
            <td style="font-weight: 600; color: var(--color-slate-grey);">{{ $industry->sort_order }}</td>
            <td>
              <div style="font-weight: 600; color: var(--color-midnight-navy);">{{ $industry->name }}</div>
              <div style="font-size: 0.75rem; color: var(--color-slate-grey);">/industries/{{ $industry->slug }}</div>
            </td>
            <td>
              @if($industry->badge_text)
                <span class="badge badge-info">{{ $industry->badge_text }}</span>
              @else
                <span style="color: #94a3b8; font-size: 0.75rem;">—</span>
              @endif
            </td>
            <td>
              @if(!empty($industry->key_points))
                <div style="display:flex; flex-wrap:wrap; gap:0.25rem;">
                  @foreach(array_slice($industry->key_points, 0, 3) as $point)
                    <span class="badge badge-neutral" style="font-size:0.65rem;">{{ $point }}</span>
                  @endforeach
                  @if(count($industry->key_points) > 3)
                    <span style="font-size:0.65rem; color:var(--color-slate-grey); align-self:center;">+{{ count($industry->key_points) - 3 }}</span>
                  @endif
                </div>
              @else
                <span style="color: #94a3b8; font-size: 0.75rem;">—</span>
              @endif
            </td>
            <td>
              @if($industry->is_active)
                <span class="badge badge-success">Active</span>
              @else
                <span class="badge badge-neutral">Inactive</span>
              @endif
            </td>
            <td style="text-align: right;">
              <div class="table-actions">
                <a href="{{ route('industries.show', $industry->slug) }}" target="_blank" class="btn-icon" title="View Public Page">
                  <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                </a>
                <a href="{{ route('admin.industries.edit', $industry) }}" class="btn-icon" title="Edit Industry">
                  <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                </a>
                <form action="{{ route('admin.industries.destroy', $industry) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this industry?');" style="display:inline;">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn-icon btn-icon-danger" title="Delete Industry">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                  </button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" style="text-align: center; padding: 2rem; color: var(--color-slate-grey);">
              No industry verticals found. Click "+ Add New Industry" to create one.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($industries->hasPages())
    <div style="padding: 1rem 1.5rem; border-top: 1px solid var(--color-border-light);">
      {{ $industries->links() }}
    </div>
  @endif
</div>
@endsection

