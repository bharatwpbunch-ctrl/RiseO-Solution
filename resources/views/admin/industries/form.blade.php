@extends('layouts.admin', ['pageTitle' => $industry->exists ? 'Edit Industry' : 'Create Industry'])

@section('content')
<div class="admin-page-header">
  <div>
    <h1 class="admin-page-title">{{ $industry->exists ? 'Edit Industry: ' . $industry->name : 'Create New Industry Vertical' }}</h1>
    <p class="admin-page-subtitle">Configure industry messaging, imagery, capability tags, and SEO tags.</p>
  </div>
  <div>
    <a href="{{ route('admin.industries.index') }}" class="btn btn-outline btn-sm">
      &larr; Back to Industries
    </a>
  </div>
</div>

<div class="admin-card">
  <div class="admin-card-body">
    <form action="{{ $industry->exists ? route('admin.industries.update', $industry) : route('admin.industries.store') }}" method="POST">
      @csrf
      @if($industry->exists)
        @method('PUT')
      @endif

      <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
        {{-- Left Column --}}
        <div>
          <div class="form-group">
            <label class="form-label form-label-required" for="name">Industry Name</label>
            <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $industry->name) }}" required placeholder="e.g. Manufacturing & Heavy Industrial">
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="form-group">
            <label class="form-label" for="slug">URL Slug (leave empty to auto-generate)</label>
            <input type="text" id="slug" name="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug', $industry->slug) }}" placeholder="e.g. manufacturing-industrial">
            @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="form-group">
            <label class="form-label" for="image_url">High-Resolution Image URL</label>
            <input type="text" id="image_url" name="image_url" class="form-control @error('image_url') is-invalid @enderror" value="{{ old('image_url', $industry->image_url) }}" placeholder="https://images.unsplash.com/... or /assets/images/...">
            <div class="form-help">Displayed in the Bento Grid with a dark-teal gradient overlay.</div>
            @error('image_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="form-group">
            <label class="form-label form-label-required" for="excerpt">Short Excerpt (Displayed on Bento Cards)</label>
            <textarea id="excerpt" name="excerpt" rows="3" class="form-control @error('excerpt') is-invalid @enderror" required placeholder="B2B growth proposition for this industry...">{{ old('excerpt', $industry->excerpt) }}</textarea>
            @error('excerpt') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="form-group">
            <label class="form-label" for="description">Full Description</label>
            <textarea id="description" name="description" rows="6" class="form-control @error('description') is-invalid @enderror" placeholder="In-depth sector overview and challenges...">{{ old('description', $industry->description) }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="form-group">
            <label class="form-label" for="key_points">Key Capability Badges (One per line or comma-separated)</label>
            <textarea id="key_points" name="key_points" rows="4" class="form-control" placeholder="CNC Machining&#10;Fabrication&#10;Capital Goods&#10;OEM Supply">{{ old('key_points', is_array($industry->key_points) ? implode("\n", $industry->key_points) : '') }}</textarea>
            <div class="form-help">Pill badges shown on the card to demonstrate sector depth.</div>
          </div>
        </div>

        {{-- Right Column --}}
        <div>
          <div style="background: var(--color-soft-offwhite); padding: 1.5rem; border-radius: var(--radius-lg); border: 1px solid var(--color-border-light); margin-bottom: 1.5rem;">
            <h4 style="font-size: 0.95rem; font-weight: 700; margin-bottom: 1rem; color: var(--color-midnight-navy);">Status &amp; Badge</h4>

            <div class="form-group">
              <label class="form-label" for="badge_text">Eyebrow Badge Text</label>
              <input type="text" id="badge_text" name="badge_text" class="form-control" value="{{ old('badge_text', $industry->badge_text) }}" placeholder="e.g. PRIMARY FOCUS">
            </div>

            <div class="form-group">
              <label class="form-label" for="sort_order">Display Sort Order</label>
              <input type="number" id="sort_order" name="sort_order" class="form-control" value="{{ old('sort_order', $industry->sort_order ?? 0) }}">
            </div>

            <div class="form-group">
              <label class="form-check">
                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $industry->is_featured ?? true) ? 'checked' : '' }}>
                <span style="font-size: var(--font-size-sm); font-weight: 500;">Featured on Homepage</span>
              </label>
            </div>

            <div class="form-group">
              <label class="form-check">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $industry->is_active ?? true) ? 'checked' : '' }}>
                <span style="font-size: var(--font-size-sm); font-weight: 500;">Active / Published</span>
              </label>
            </div>
          </div>

          <div style="background: var(--color-soft-offwhite); padding: 1.5rem; border-radius: var(--radius-lg); border: 1px solid var(--color-border-light);">
            <h4 style="font-size: 0.95rem; font-weight: 700; margin-bottom: 1rem; color: var(--color-midnight-navy);">SEO Metadata</h4>

            <div class="form-group">
              <label class="form-label" for="meta_title">Custom Meta Title</label>
              <input type="text" id="meta_title" name="meta_title" class="form-control" value="{{ old('meta_title', $industry->meta_title) }}" placeholder="Default generated if empty">
            </div>

            <div class="form-group">
              <label class="form-label" for="meta_description">Custom Meta Description</label>
              <textarea id="meta_description" name="meta_description" rows="3" class="form-control" placeholder="Search engine description...">{{ old('meta_description', $industry->meta_description) }}</textarea>
            </div>
          </div>
        </div>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary">
          <span>{{ $industry->exists ? 'Update Industry' : 'Publish Industry' }}</span>
        </button>
        <a href="{{ route('admin.industries.index') }}" class="btn btn-outline">Cancel</a>
      </div>
    </form>
  </div>
</div>
@endsection

