@extends('layouts.admin', ['pageTitle' => $post->exists ? 'Edit Article' : 'Write Article'])

@section('content')
<div class="admin-page-header">
  <div>
    <h1 class="admin-page-title">{{ $post->exists ? 'Edit: ' . $post->title : 'Write New Article' }}</h1>
    <p class="admin-page-subtitle">Publish technical B2B articles formatted for search engines and readers.</p>
  </div>
  <div>
    <a href="{{ route('admin.posts.index') }}" class="btn btn-outline btn-sm">
      &larr; Back to Articles
    </a>
  </div>
</div>

<div class="admin-card">
  <div class="admin-card-body">
    <form action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}" method="POST">
      @csrf
      @if($post->exists)
        @method('PUT')
      @endif

      <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
        {{-- Left Column --}}
        <div>
          <div class="form-group">
            <label class="form-label form-label-required" for="title">Article Title</label>
            <input type="text" id="title" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $post->title) }}" required placeholder="e.g. How to Improve Manufacturing Visibility Online">
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="form-group">
            <label class="form-label" for="slug">URL Slug</label>
            <input type="text" id="slug" name="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug', $post->slug) }}" placeholder="auto-generated from title if empty">
            @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="form-group">
            <label class="form-label form-label-required" for="excerpt">Article Excerpt</label>
            <textarea id="excerpt" name="excerpt" rows="3" class="form-control @error('excerpt') is-invalid @enderror" required placeholder="Short summary shown on blog feed and social cards...">{{ old('excerpt', $post->excerpt) }}</textarea>
            @error('excerpt') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="form-group">
            <label class="form-label form-label-required" for="content">Article Body Content (HTML / Text)</label>
            <textarea id="content" name="content" rows="12" class="form-control @error('content') is-invalid @enderror" required placeholder="Write or paste your article HTML content here...">{{ old('content', $post->content) }}</textarea>
            <div class="form-help">Clean semantic HTML (`&lt;p&gt;`, `&lt;h2&gt;`, `&lt;ul&gt;`, `&lt;blockquote&gt;`) rendered server-side for maximum SEO crawlability.</div>
            @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
        </div>

        {{-- Right Column --}}
        <div>
          <div style="background: var(--color-soft-offwhite); padding: 1.5rem; border-radius: var(--radius-lg); border: 1px solid var(--color-border-light); margin-bottom: 1.5rem;">
            <h4 style="font-size: 0.95rem; font-weight: 700; margin-bottom: 1rem; color: var(--color-midnight-navy);">Category &amp; Meta</h4>

            <div class="form-group">
              <label class="form-label" for="category_id">Category</label>
              <select id="category_id" name="category_id" class="form-control">
                <option value="">Select Category...</option>
                @foreach($categories as $category)
                  <option value="{{ $category->id }}" {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                  </option>
                @endforeach
              </select>
            </div>

            <div class="form-group">
              <label class="form-label" for="reading_time">Estimated Reading Time (Minutes)</label>
              <input type="number" id="reading_time" name="reading_time" class="form-control" value="{{ old('reading_time', $post->reading_time ?? 5) }}">
            </div>

            <div class="form-group">
              <label class="form-label" for="featured_image">Cover Image URL</label>
              <input type="text" id="featured_image" name="featured_image" class="form-control" value="{{ old('featured_image', $post->featured_image) }}" placeholder="https://images.unsplash.com/...">
            </div>

            <div class="form-group">
              <label class="form-check">
                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $post->is_featured) ? 'checked' : '' }}>
                <span style="font-size: var(--font-size-sm); font-weight: 500;">Featured Article</span>
              </label>
            </div>

            <div class="form-group">
              <label class="form-check">
                <input type="checkbox" name="is_published" value="1" {{ old('is_published', $post->is_published ?? true) ? 'checked' : '' }}>
                <span style="font-size: var(--font-size-sm); font-weight: 500;">Published &amp; Indexable</span>
              </label>
            </div>
          </div>

          {{-- Author Settings --}}
          <div style="background: var(--color-soft-offwhite); padding: 1.5rem; border-radius: var(--radius-lg); border: 1px solid var(--color-border-light); margin-bottom: 1.5rem;">
            <h4 style="font-size: 0.95rem; font-weight: 700; margin-bottom: 1rem; color: var(--color-midnight-navy);">Author Settings</h4>

            @if(!empty($authors) && $authors->count() > 0)
              <div class="form-group">
                <label class="form-label" for="author_id">Assigned Admin Account</label>
                <select id="author_id" name="author_id" class="form-control">
                  @foreach($authors as $user)
                    <option value="{{ $user->id }}" {{ old('author_id', $post->author_id ?? auth()->id()) == $user->id ? 'selected' : '' }}>
                      {{ $user->name }} ({{ $user->email }})
                    </option>
                  @endforeach
                </select>
              </div>
            @endif

            <div class="form-group">
              <label class="form-label" for="author_name">Custom Author Name (Optional)</label>
              <input type="text" id="author_name" name="author_name" class="form-control" value="{{ old('author_name', $post->author_name) }}" placeholder="e.g. Dhruv Gajera (leave blank to use account name)">
              <div class="form-help">Leave empty to use the assigned account or default author name.</div>
            </div>

            <div class="form-group">
              <label class="form-label" for="author_title">Author Title / Role</label>
              <input type="text" id="author_title" name="author_title" class="form-control" value="{{ old('author_title', $post->author_title) }}" placeholder="e.g. B2B Strategy &amp; Technical Marketing Director">
            </div>

            <div class="form-group">
              <label class="form-label" for="author_avatar">Author Photo URL</label>
              <input type="text" id="author_avatar" name="author_avatar" class="form-control" value="{{ old('author_avatar', $post->author_avatar) }}" placeholder="https://... or /assets/images/...">
            </div>
          </div>

          <div style="background: var(--color-soft-offwhite); padding: 1.5rem; border-radius: var(--radius-lg); border: 1px solid var(--color-border-light);">
            <h4 style="font-size: 0.95rem; font-weight: 700; margin-bottom: 1rem; color: var(--color-midnight-navy);">SEO Metadata</h4>

            <div class="form-group">
              <label class="form-label" for="meta_title">Custom Meta Title</label>
              <input type="text" id="meta_title" name="meta_title" class="form-control" value="{{ old('meta_title', $post->meta_title) }}">
            </div>

            <div class="form-group">
              <label class="form-label" for="meta_description">Custom Meta Description</label>
              <textarea id="meta_description" name="meta_description" rows="3" class="form-control">{{ old('meta_description', $post->meta_description) }}</textarea>
            </div>
          </div>
        </div>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary">
          <span>{{ $post->exists ? 'Update Article' : 'Publish Article' }}</span>
        </button>
        <a href="{{ route('admin.posts.index') }}" class="btn btn-outline">Cancel</a>
      </div>
    </form>
  </div>
</div>
@endsection

