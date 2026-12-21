@extends('layouts.admin', ['pageTitle' => $service->exists ? 'Edit Service' : 'Create Service'])

@section('content')
<div class="admin-page-header">
  <div>
    <h1 class="admin-page-title">{{ $service->exists ? 'Edit Service: ' . $service->title : 'Create New Service' }}</h1>
    <p class="admin-page-subtitle">Configure service details, capabilities, and SEO metadata.</p>
  </div>
  <div>
    <a href="{{ route('admin.services.index') }}" class="btn btn-outline btn-sm">
      &larr; Back to Services
    </a>
  </div>
</div>

<div class="admin-card">
  <div class="admin-card-body">
    <form action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}" method="POST">
      @csrf
      @if($service->exists)
        @method('PUT')
      @endif

      <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
        {{-- Left Column: Main Fields --}}
        <div>
          <div class="form-group">
            <label class="form-label form-label-required" for="title">Service Title</label>
            <input type="text" id="title" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $service->title) }}" required placeholder="e.g. Corporate Website Development">
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="form-group">
            <label class="form-label" for="slug">URL Slug (leave empty to auto-generate)</label>
            <input type="text" id="slug" name="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug', $service->slug) }}" placeholder="e.g. corporate-website-development">
            @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="form-group">
            <label class="form-label form-label-required" for="excerpt">Short Excerpt (Displayed on Cards & Tabs)</label>
            <textarea id="excerpt" name="excerpt" rows="3" class="form-control @error('excerpt') is-invalid @enderror" required placeholder="Concise overview of the service...">{{ old('excerpt', $service->excerpt) }}</textarea>
            @error('excerpt') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="form-group">
            <label class="form-label" for="description">Full Description</label>
            <textarea id="description" name="description" rows="6" class="form-control @error('description') is-invalid @enderror" placeholder="Detailed service description...">{{ old('description', $service->description) }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="form-group">
            <label class="form-label" for="features">Capabilities &amp; Features (One per line or comma-separated)</label>
            <textarea id="features" name="features" rows="4" class="form-control" placeholder="Corporate Brand Strategy&#10;B2B Market Positioning&#10;Visual Identity &amp; Logo Systems">{{ old('features', is_array($service->features) ? implode("\n", $service->features) : '') }}</textarea>
            <div class="form-help">These display as pill badges inside the interactive service tabs.</div>
          </div>
        </div>

        {{-- Right Column: Settings & SEO --}}
        <div>
          <div style="background: var(--color-soft-offwhite); padding: 1.5rem; border-radius: var(--radius-lg); border: 1px solid var(--color-border-light); margin-bottom: 1.5rem;">
            <h4 style="font-size: 0.95rem; font-weight: 700; margin-bottom: 1rem; color: var(--color-midnight-navy);">Status &amp; Order</h4>

            <div class="form-group">
              <label class="form-label" for="badge_text">Eyebrow Badge Text</label>
              <input type="text" id="badge_text" name="badge_text" class="form-control" value="{{ old('badge_text', $service->badge_text) }}" placeholder="e.g. SERVICE 01">
            </div>

            <div class="form-group">
              <label class="form-label" for="sort_order">Display Sort Order</label>
              <input type="number" id="sort_order" name="sort_order" class="form-control" value="{{ old('sort_order', $service->sort_order ?? 0) }}">
            </div>

            <div class="form-group">
              <label class="form-check">
                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $service->is_featured ?? true) ? 'checked' : '' }}>
                <span style="font-size: var(--font-size-sm); font-weight: 500;">Featured on Homepage</span>
              </label>
            </div>

            <div class="form-group">
              <label class="form-check">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $service->is_active ?? true) ? 'checked' : '' }}>
                <span style="font-size: var(--font-size-sm); font-weight: 500;">Active / Published</span>
              </label>
            </div>
          </div>

          <div style="background: var(--color-soft-offwhite); padding: 1.5rem; border-radius: var(--radius-lg); border: 1px solid var(--color-border-light);">
            <h4 style="font-size: 0.95rem; font-weight: 700; margin-bottom: 1rem; color: var(--color-midnight-navy);">SEO Metadata</h4>

            <div class="form-group">
              <label class="form-label" for="meta_title">Custom Meta Title</label>
              <input type="text" id="meta_title" name="meta_title" class="form-control" value="{{ old('meta_title', $service->meta_title) }}" placeholder="Default generated if empty">
            </div>

            <div class="form-group">
              <label class="form-label" for="meta_description">Custom Meta Description</label>
              <textarea id="meta_description" name="meta_description" rows="3" class="form-control" placeholder="Search engine description...">{{ old('meta_description', $service->meta_description) }}</textarea>
            </div>
          </div>
        </div>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary">
          <span>{{ $service->exists ? 'Update Service' : 'Publish Service' }}</span>
        </button>
        <a href="{{ route('admin.services.index') }}" class="btn btn-outline">Cancel</a>
      </div>
    </form>
  </div>
</div>
@endsection

