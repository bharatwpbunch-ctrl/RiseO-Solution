@extends('layouts.admin', ['pageTitle' => 'Blog Management'])

@section('content')
<div class="admin-page-header">
  <div>
    <h1 class="admin-page-title">Blog Articles &amp; Insights</h1>
    <p class="admin-page-subtitle">Publish technical SEO guides, branding insights, and industrial growth articles.</p>
  </div>
  <div>
    <a href="{{ route('admin.posts.create') }}" class="btn btn-primary btn-sm">
      <span>+ Write New Article</span>
    </a>
  </div>
</div>

<div class="admin-card">
  <div class="admin-card-header">
    <div class="admin-card-title">All Articles ({{ $posts->total() }})</div>
  </div>
  <div class="admin-table-responsive">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Article Title</th>
          <th>Category</th>
          <th>Author</th>
          <th>Views</th>
          <th>Status</th>
          <th style="width: 140px; text-align: right;">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($posts as $post)
          <tr>
            <td>
              <div style="font-weight: 600; color: var(--color-midnight-navy);">{{ $post->title }}</div>
              <div style="font-size: 0.75rem; color: var(--color-slate-grey);">/blog/{{ $post->slug }}</div>
            </td>
            <td>
              <span class="badge badge-info">{{ $post->category?->name ?? 'Uncategorized' }}</span>
            </td>
            <td>
              <span style="font-size: var(--font-size-sm); color: #475569;">{{ $post->author?->name ?? 'RiseO Team' }}</span>
            </td>
            <td>
              <span style="font-size: var(--font-size-sm); font-weight: 600; color: var(--color-deep-teal);">{{ number_format($post->views_count) }}</span>
            </td>
            <td>
              @if($post->is_published)
                <span class="badge badge-success">Published</span>
              @else
                <span class="badge badge-neutral">Draft</span>
              @endif
            </td>
            <td style="text-align: right;">
              <div class="table-actions">
                <a href="{{ route('blog.show', $post->slug) }}" target="_blank" class="btn-icon" title="View Public Article">
                  <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                </a>
                <a href="{{ route('admin.posts.edit', $post) }}" class="btn-icon" title="Edit Article">
                  <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                </a>
                <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this article?');" style="display:inline;">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn-icon btn-icon-danger" title="Delete Article">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                  </button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" style="text-align: center; padding: 2rem; color: var(--color-slate-grey);">
              No blog articles found. Click "+ Write New Article" to create one.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($posts->hasPages())
    <div style="padding: 1rem 1.5rem; border-top: 1px solid var(--color-border-light);">
      {{ $posts->links() }}
    </div>
  @endif
</div>
@endsection

