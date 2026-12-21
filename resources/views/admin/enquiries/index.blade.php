@extends('layouts.admin', ['pageTitle' => 'Enquiries & Leads'])

@section('content')
<div class="admin-page-header">
  <div>
    <h1 class="admin-page-title">Client Enquiries &amp; Leads</h1>
    <p class="admin-page-subtitle">Track incoming business proposals, RFQ inquiries, and consultation requests.</p>
  </div>
</div>

{{-- Status Filter Pills --}}
<div style="display:flex; gap:0.5rem; margin-bottom:1.5rem; flex-wrap:wrap;">
  <a href="{{ route('admin.enquiries.index') }}" class="badge {{ !request('status') ? 'badge-neutral' : 'badge-neutral' }}" style="{{ !request('status') ? 'background:var(--color-midnight-navy); color:#fff;' : '' }} padding:0.4rem 0.85rem; font-size:0.8rem; text-decoration:none;">
    All ({{ $counts['total'] }})
  </a>
  <a href="{{ route('admin.enquiries.index', ['status' => 'new']) }}" class="badge badge-warning" style="{{ request('status') === 'new' ? 'background:#d97706; color:#fff;' : '' }} padding:0.4rem 0.85rem; font-size:0.8rem; text-decoration:none;">
    New ({{ $counts['new'] }})
  </a>
  <a href="{{ route('admin.enquiries.index', ['status' => 'contacted']) }}" class="badge badge-info" style="{{ request('status') === 'contacted' ? 'background:#0284c7; color:#fff;' : '' }} padding:0.4rem 0.85rem; font-size:0.8rem; text-decoration:none;">
    Contacted ({{ $counts['contacted'] }})
  </a>
  <a href="{{ route('admin.enquiries.index', ['status' => 'qualified']) }}" class="badge badge-success" style="{{ request('status') === 'qualified' ? 'background:#059669; color:#fff;' : '' }} padding:0.4rem 0.85rem; font-size:0.8rem; text-decoration:none;">
    Qualified ({{ $counts['qualified'] }})
  </a>
  <a href="{{ route('admin.enquiries.index', ['status' => 'closed']) }}" class="badge badge-neutral" style="{{ request('status') === 'closed' ? 'background:#475569; color:#fff;' : '' }} padding:0.4rem 0.85rem; font-size:0.8rem; text-decoration:none;">
    Closed ({{ $counts['closed'] }})
  </a>
</div>

<div class="admin-card">
  <div class="admin-card-header">
    <div class="admin-card-title">Enquiry List ({{ $enquiries->total() }})</div>
    <form action="{{ route('admin.enquiries.index') }}" method="GET" style="display:flex; gap:0.5rem;">
      @if(request('status'))
        <input type="hidden" name="status" value="{{ request('status') }}">
      @endif
      <input type="text" name="search" class="form-control" placeholder="Search by name, email, company..." value="{{ request('search') }}" style="width:260px; padding:0.4rem 0.75rem; font-size:0.8rem;">
      <button type="submit" class="btn btn-primary btn-sm">Search</button>
    </form>
  </div>
  <div class="admin-table-responsive">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Date</th>
          <th>Lead Contact</th>
          <th>Company</th>
          <th>Service Interest</th>
          <th>Status</th>
          <th style="width: 120px; text-align: right;">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($enquiries as $enquiry)
          <tr>
            <td style="font-size: 0.8rem; color: var(--color-slate-grey);">
              {{ $enquiry->created_at->format('M d, Y') }}
              <div style="font-size: 0.7rem; color: #94a3b8;">{{ $enquiry->created_at->format('h:i A') }}</div>
            </td>
            <td>
              <div style="font-weight: 600; color: var(--color-midnight-navy);">{{ $enquiry->name }}</div>
              <div style="font-size: 0.75rem; color: var(--color-slate-grey);">
                <a href="mailto:{{ $enquiry->email }}" style="color:inherit;">{{ $enquiry->email }}</a>
                @if($enquiry->phone) &bull; {{ $enquiry->phone }} @endif
              </div>
            </td>
            <td>
              <span style="font-weight: 500; color: #334155;">{{ $enquiry->company ?? '—' }}</span>
            </td>
            <td>
              <span class="badge badge-neutral">{{ $enquiry->service_requested ?? 'General Inquiry' }}</span>
            </td>
            <td>
              @if($enquiry->status === 'new')
                <span class="badge badge-warning">New Lead</span>
              @elseif($enquiry->status === 'contacted')
                <span class="badge badge-info">Contacted</span>
              @elseif($enquiry->status === 'qualified')
                <span class="badge badge-success">Qualified</span>
              @else
                <span class="badge badge-neutral">Closed</span>
              @endif
            </td>
            <td style="text-align: right;">
              <div class="table-actions">
                <a href="{{ route('admin.enquiries.show', $enquiry) }}" class="btn-icon" title="View Enquiry Details">
                  <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </a>
                <form action="{{ route('admin.enquiries.destroy', $enquiry) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this enquiry record?');" style="display:inline;">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn-icon btn-icon-danger" title="Delete Record">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                  </button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" style="text-align: center; padding: 2.5rem; color: var(--color-slate-grey);">
              No enquiries found matching your filter criteria.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($enquiries->hasPages())
    <div style="padding: 1rem 1.5rem; border-top: 1px solid var(--color-border-light);">
      {{ $enquiries->links() }}
    </div>
  @endif
</div>
@endsection

