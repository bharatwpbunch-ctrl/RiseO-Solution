@extends('layouts.admin', ['pageTitle' => $moduleTitle ?? 'Module'])

@section('content')
<div class="admin-page-header">
  <div>
    <h1 class="admin-page-title">{{ $moduleTitle }}</h1>
    <p class="admin-page-subtitle">Scheduled for Stage {{ $stage ?? 5 }} Implementation</p>
  </div>
</div>

<div class="card" style="max-width: 720px;">
  <div class="card-header flex items-center justify-between">
    <h3 class="text-base font-bold">Planned CMS Module</h3>
    <span class="badge badge-primary">Stage {{ $stage ?? 5 }}</span>
  </div>
  <div class="card-body">
    <p class="text-sm mb-4">
      The foundation route architecture and navigation link for <strong>{{ $moduleTitle }}</strong> have been successfully registered in the RiseO admin routing tables.
    </p>
    <p class="text-sm text-muted">
      In accordance with the phased development workflow, full CRUD interfaces and database models for this module will be created during its dedicated implementation stage.
    </p>
    <div class="mt-6">
      <a href="{{ route('admin.dashboard') }}" class="btn btn-outline btn-sm">
        &larr; Back to Dashboard Overview
      </a>
    </div>
  </div>
</div>
@endsection

