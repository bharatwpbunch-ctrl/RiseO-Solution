<header class="admin-topbar">
  <div class="admin-breadcrumb">
    <span style="color:var(--color-slate-grey);">RiseO Admin</span>
    <span>/</span>
    <span class="admin-breadcrumb-active">{{ $pageTitle ?? 'Dashboard' }}</span>
  </div>

  <div class="admin-topbar-actions">
    <a href="{{ route('admin.profile.edit') }}" class="admin-user-pill" style="text-decoration: none;" title="Edit Admin Profile & Author Info">
      <div class="admin-avatar">
        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
      </div>
      <div style="line-height: 1.2;">
        <div style="font-size: var(--font-size-xs); font-weight: 700; color: var(--color-midnight-navy);">
          {{ auth()->user()->name ?? 'Administrator' }}
        </div>
        <div style="font-size: 0.65rem; color: var(--color-slate-grey); text-transform: uppercase;">
          {{ auth()->user()->roles->first()->name ?? 'Admin' }}
        </div>
      </div>
    </a>

    {{-- Safe Logout Form --}}
    <form action="{{ route('admin.logout') }}" method="POST" style="margin: 0;">
      @csrf
      <button type="submit" class="btn btn-outline btn-sm" style="padding: 0.4rem 0.85rem; font-size: var(--font-size-xs);" title="Sign out of Admin Portal">
        <span>Logout</span>
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
      </button>
    </form>
  </div>
</header>

