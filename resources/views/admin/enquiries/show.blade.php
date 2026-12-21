@extends('layouts.admin', ['pageTitle' => 'Enquiry from ' . $enquiry->name])

@section('content')
<div class="admin-page-header">
  <div>
    <h1 class="admin-page-title">Enquiry from {{ $enquiry->name }}</h1>
    <p class="admin-page-subtitle">Submitted on {{ $enquiry->created_at->format('M d, Y \a\t h:i A') }}</p>
  </div>
  <div>
    <a href="{{ route('admin.enquiries.index') }}" class="btn btn-outline btn-sm">
      &larr; Back to Enquiries
    </a>
  </div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
  {{-- Left: Message Content & Details --}}
  <div>
    <div class="admin-card">
      <div class="admin-card-header">
        <div class="admin-card-title">Message Details</div>
        <span class="badge {{ $enquiry->status === 'new' ? 'badge-warning' : ($enquiry->status === 'qualified' ? 'badge-success' : 'badge-neutral') }}">
          {{ strtoupper($enquiry->status) }}
        </span>
      </div>
      <div class="admin-card-body">
        <div style="background: var(--color-soft-offwhite); border: 1px solid var(--color-border-light); border-radius: var(--radius-lg); padding: 1.5rem; margin-bottom: 1.5rem; font-size: var(--font-size-base); line-height: 1.7; color: #1e293b; white-space: pre-wrap;">{{ $enquiry->message }}</div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; border-top: 1px solid var(--color-border-light); pt-4;">
          <div>
            <div style="font-size: 0.75rem; color: var(--color-slate-grey); text-transform: uppercase;">Service Requested</div>
            <div style="font-weight: 600; color: var(--color-midnight-navy); margin-top: 0.25rem;">{{ $enquiry->service_requested ?? 'General Consultation' }}</div>
          </div>
          <div>
            <div style="font-size: 0.75rem; color: var(--color-slate-grey); text-transform: uppercase;">Budget Range</div>
            <div style="font-weight: 600; color: var(--color-midnight-navy); margin-top: 0.25rem;">{{ $enquiry->budget_range ?? 'Not specified' }}</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Right: Contact Info & Status Updater --}}
  <div>
    <div class="admin-card">
      <div class="admin-card-header">
        <div class="admin-card-title">Lead Information</div>
      </div>
      <div class="admin-card-body">
        <div style="margin-bottom: 1rem;">
          <div style="font-size: 0.75rem; color: var(--color-slate-grey); text-transform: uppercase;">Full Name</div>
          <div style="font-weight: 700; font-size: 1.05rem; color: var(--color-midnight-navy);">{{ $enquiry->name }}</div>
        </div>

        <div style="margin-bottom: 1rem;">
          <div style="font-size: 0.75rem; color: var(--color-slate-grey); text-transform: uppercase;">Company</div>
          <div style="font-weight: 600; color: #334155;">{{ $enquiry->company ?? '—' }}</div>
        </div>

        <div style="margin-bottom: 1rem;">
          <div style="font-size: 0.75rem; color: var(--color-slate-grey); text-transform: uppercase;">Email Address</div>
          <div><a href="mailto:{{ $enquiry->email }}" class="text-primary" style="font-weight: 600;">{{ $enquiry->email }}</a></div>
        </div>

        @if($enquiry->phone)
          <div style="margin-bottom: 1rem;">
            <div style="font-size: 0.75rem; color: var(--color-slate-grey); text-transform: uppercase;">Phone Number</div>
            <div><a href="tel:{{ $enquiry->phone }}" style="font-weight: 600; color: #334155;">{{ $enquiry->phone }}</a></div>
          </div>
        @endif

        <div style="border-top: 1px solid var(--color-border-light); padding-top: 1rem; margin-top: 1rem;">
          <div style="font-size: 0.75rem; color: var(--color-slate-grey);">IP Address: {{ $enquiry->ip_address ?? '—' }}</div>
        </div>
      </div>
    </div>

    {{-- Status Update Form --}}
    <div class="admin-card">
      <div class="admin-card-header">
        <div class="admin-card-title">Workflow &amp; Notes</div>
      </div>
      <div class="admin-card-body">
        <form action="{{ route('admin.enquiries.update', $enquiry) }}" method="POST">
          @csrf
          @method('PUT')

          <div class="form-group">
            <label class="form-label" for="status">Lead Status</label>
            <select id="status" name="status" class="form-control">
              <option value="new" {{ $enquiry->status === 'new' ? 'selected' : '' }}>New Lead</option>
              <option value="contacted" {{ $enquiry->status === 'contacted' ? 'selected' : '' }}>Contacted / Discovery Call</option>
              <option value="qualified" {{ $enquiry->status === 'qualified' ? 'selected' : '' }}>Qualified Opportunity</option>
              <option value="closed" {{ $enquiry->status === 'closed' ? 'selected' : '' }}>Closed</option>
            </select>
          </div>

          <div class="form-group">
            <label class="form-label" for="admin_notes">Internal Admin Notes</label>
            <textarea id="admin_notes" name="admin_notes" rows="4" class="form-control" placeholder="Add notes regarding follow-up calls, requirements, quote sent...">{{ old('admin_notes', $enquiry->admin_notes) }}</textarea>
          </div>

          <button type="submit" class="btn btn-primary btn-block">
            <span>Update Lead Status</span>
          </button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

