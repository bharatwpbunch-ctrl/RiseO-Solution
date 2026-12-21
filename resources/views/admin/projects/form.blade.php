@extends('layouts.admin', ['pageTitle' => $project->exists ? 'Edit Case Study' : 'Create Case Study'])

@section('content')
<div class="admin-page-header">
  <div>
    <h1 class="admin-page-title">{{ $project->exists ? 'Edit: ' . $project->title : 'Create New Case Study' }}</h1>
    <p class="admin-page-subtitle">Document challenges, solutions, quantifiable metrics, and client reviews.</p>
  </div>
  <div>
    <a href="{{ route('admin.projects.index') }}" class="btn btn-outline btn-sm">
      &larr; Back to Portfolio
    </a>
  </div>
</div>

<div class="admin-card">
  <div class="admin-card-body">
    <form action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}" method="POST">
      @csrf
      @if($project->exists)
        @method('PUT')
      @endif

      <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
        {{-- Left Column --}}
        <div>
          <div class="form-group">
            <label class="form-label form-label-required" for="title">Case Study Title</label>
            <input type="text" id="title" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $project->title) }}" required placeholder="e.g. Industrial Machinery OEM Transformation">
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="form-group">
              <label class="form-label form-label-required" for="client_name">Client Company Name</label>
              <input type="text" id="client_name" name="client_name" class="form-control @error('client_name') is-invalid @enderror" value="{{ old('client_name', $project->client_name) }}" required placeholder="e.g. Apex Machinery Works">
              @error('client_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
              <label class="form-label" for="slug">URL Slug</label>
              <input type="text" id="slug" name="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug', $project->slug) }}" placeholder="auto-generated if empty">
              @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
          </div>

          <div class="form-group">
            <label class="form-label form-label-required" for="summary">Executive Summary</label>
            <textarea id="summary" name="summary" rows="3" class="form-control @error('summary') is-invalid @enderror" required placeholder="Brief summary of the transformation and impact...">{{ old('summary', $project->summary) }}</textarea>
            @error('summary') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="form-group">
            <label class="form-label" for="challenge">The Challenge</label>
            <textarea id="challenge" name="challenge" rows="4" class="form-control" placeholder="What problems did the client face prior to partnering with RiseO?">{{ old('challenge', $project->challenge) }}</textarea>
          </div>

          <div class="form-group">
            <label class="form-label" for="solution">Our Strategic Solution</label>
            <textarea id="solution" name="solution" rows="4" class="form-control" placeholder="What brand strategy, custom web architecture, or SEO systems were implemented?">{{ old('solution', $project->solution) }}</textarea>
          </div>

          <div class="form-group">
            <label class="form-label" for="results">Business Results &amp; Impact</label>
            <textarea id="results" name="results" rows="4" class="form-control" placeholder="Commercial revenue pipeline, search ranking improvements, and buyer growth...">{{ old('results', $project->results) }}</textarea>
          </div>

          {{-- Quantifiable Metrics Strip --}}
          <div style="background: #f8fafc; border: 1px solid var(--color-border-light); border-radius: var(--radius-lg); padding: 1.25rem; margin-top: 1.5rem;">
            <h4 style="font-size: 0.9rem; font-weight: 700; color: var(--color-midnight-navy); margin-bottom: 0.75rem;">Impact Metrics (Up to 3 Key Stats)</h4>
            @php
              $m1 = $project->metrics[0] ?? ['label' => '', 'value' => ''];
              $m2 = $project->metrics[1] ?? ['label' => '', 'value' => ''];
              $m3 = $project->metrics[2] ?? ['label' => '', 'value' => ''];
            @endphp
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; margin-bottom: 0.5rem;">
              <input type="text" name="metric1_label" class="form-control" placeholder="Metric 1 Label (e.g. Traffic Growth)" value="{{ old('metric1_label', $m1['label'] ?? '') }}">
              <input type="text" name="metric1_value" class="form-control" placeholder="Metric 1 Value (e.g. +320%)" value="{{ old('metric1_value', $m1['value'] ?? '') }}">
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; margin-bottom: 0.5rem;">
              <input type="text" name="metric2_label" class="form-control" placeholder="Metric 2 Label (e.g. Qualified RFQs)" value="{{ old('metric2_label', $m2['label'] ?? '') }}">
              <input type="text" name="metric2_value" class="form-control" placeholder="Metric 2 Value (e.g. +215%)" value="{{ old('metric2_value', $m2['value'] ?? '') }}">
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
              <input type="text" name="metric3_label" class="form-control" placeholder="Metric 3 Label (e.g. Target Keyword)" value="{{ old('metric3_label', $m3['label'] ?? '') }}">
              <input type="text" name="metric3_value" class="form-control" placeholder="Metric 3 Value (e.g. #1 Rank)" value="{{ old('metric3_value', $m3['value'] ?? '') }}">
            </div>
          </div>
        </div>

        {{-- Right Column --}}
        <div>
          <div style="background: var(--color-soft-offwhite); padding: 1.5rem; border-radius: var(--radius-lg); border: 1px solid var(--color-border-light); margin-bottom: 1.5rem;">
            <h4 style="font-size: 0.95rem; font-weight: 700; margin-bottom: 1rem; color: var(--color-midnight-navy);">Publishing Options</h4>

            <div class="form-group">
              <label class="form-label" for="thumbnail_image">Thumbnail Image URL</label>
              <input type="text" id="thumbnail_image" name="thumbnail_image" class="form-control" value="{{ old('thumbnail_image', $project->thumbnail_image) }}" placeholder="https://images.unsplash.com/...">
            </div>

            <div class="form-group">
              <label class="form-label" for="industry_slug">Associated Sector</label>
              <input type="text" id="industry_slug" name="industry_slug" class="form-control" value="{{ old('industry_slug', $project->industry_slug) }}" placeholder="e.g. engineering-machinery">
            </div>

            <div class="form-group">
              <label class="form-check">
                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $project->is_featured ?? true) ? 'checked' : '' }}>
                <span style="font-size: var(--font-size-sm); font-weight: 500;">Featured on Homepage Carousel</span>
              </label>
            </div>

            <div class="form-group">
              <label class="form-check">
                <input type="checkbox" name="is_published" value="1" {{ old('is_published', $project->is_published ?? true) ? 'checked' : '' }}>
                <span style="font-size: var(--font-size-sm); font-weight: 500;">Published &amp; Public</span>
              </label>
            </div>
          </div>

          <div style="background: var(--color-soft-offwhite); padding: 1.5rem; border-radius: var(--radius-lg); border: 1px solid var(--color-border-light); margin-bottom: 1.5rem;">
            <h4 style="font-size: 0.95rem; font-weight: 700; margin-bottom: 1rem; color: var(--color-midnight-navy);">Client Testimonial</h4>

            <div class="form-group">
              <label class="form-label" for="testimonial_quote">Quote</label>
              <textarea id="testimonial_quote" name="testimonial_quote" rows="3" class="form-control" placeholder="What the client said...">{{ old('testimonial_quote', $project->testimonial_quote) }}</textarea>
            </div>

            <div class="form-group">
              <label class="form-label" for="testimonial_author">Author &amp; Title</label>
              <input type="text" id="testimonial_author" name="testimonial_author" class="form-control" value="{{ old('testimonial_author', $project->testimonial_author) }}" placeholder="e.g. Rajesh Patel, MD at Apex Works">
            </div>
          </div>

          <div style="background: var(--color-soft-offwhite); padding: 1.5rem; border-radius: var(--radius-lg); border: 1px solid var(--color-border-light);">
            <h4 style="font-size: 0.95rem; font-weight: 700; margin-bottom: 1rem; color: var(--color-midnight-navy);">SEO Metadata</h4>

            <div class="form-group">
              <label class="form-label" for="meta_title">Custom Meta Title</label>
              <input type="text" id="meta_title" name="meta_title" class="form-control" value="{{ old('meta_title', $project->meta_title) }}">
            </div>

            <div class="form-group">
              <label class="form-label" for="meta_description">Custom Meta Description</label>
              <textarea id="meta_description" name="meta_description" rows="3" class="form-control">{{ old('meta_description', $project->meta_description) }}</textarea>
            </div>
          </div>
        </div>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary">
          <span>{{ $project->exists ? 'Update Case Study' : 'Publish Case Study' }}</span>
        </button>
        <a href="{{ route('admin.projects.index') }}" class="btn btn-outline">Cancel</a>
      </div>
    </form>
  </div>
</div>
@endsection

