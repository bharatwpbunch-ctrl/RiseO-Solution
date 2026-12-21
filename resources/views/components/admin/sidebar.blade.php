<aside class="admin-sidebar" role="navigation" aria-label="CMS Navigation">
  <div class="admin-sidebar-header">
    <a href="{{ route('admin.dashboard') }}" class="brand-logo" style="text-decoration:none; display:flex; align-items:center;">
      <img src="{{ asset('assets/images/logo.png') }}" alt="RiseO Solution" style="height:32px; width:auto; max-width:140px; object-fit:contain;">
    </a>
  </div>

  <nav class="admin-sidebar-menu">
    {{-- Main Overview --}}
    <div class="admin-menu-heading">Overview</div>
    <div class="admin-nav-item">
      <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard', 'admin.root') ? 'active' : '' }}">
        <span class="admin-nav-icon">&#9638;</span>
        <span>Dashboard</span>
      </a>
    </div>

    {{-- Content Architecture --}}
    <div class="admin-menu-heading">Content &amp; Structure</div>
    <div class="admin-nav-item">
      <a href="{{ route('admin.pages.index') }}" class="admin-nav-link {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}">
        <span class="admin-nav-icon">&#9634;</span>
        <span>Pages &amp; Sections</span>
      </a>
    </div>
    <div class="admin-nav-item">
      <a href="{{ route('admin.services.index') }}" class="admin-nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
        <span class="admin-nav-icon">&#9881;</span>
        <span>Services</span>
      </a>
    </div>
    <div class="admin-nav-item">
      <a href="{{ route('admin.industries.index') }}" class="admin-nav-link {{ request()->routeIs('admin.industries.*') ? 'active' : '' }}">
        <span class="admin-nav-icon">&#9874;</span>
        <span>Industries</span>
      </a>
    </div>
    <div class="admin-nav-item">
      <a href="{{ route('admin.projects.index') }}" class="admin-nav-link {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">
        <span class="admin-nav-icon">&#9733;</span>
        <span>Portfolio / Cases</span>
      </a>
    </div>

    {{-- Blog & Publishing --}}
    <div class="admin-menu-heading">Publishing</div>
    <div class="admin-nav-item">
      <a href="{{ route('admin.posts.index') }}" class="admin-nav-link {{ request()->routeIs('admin.posts.*') ? 'active' : '' }}">
        <span class="admin-nav-icon">&#9998;</span>
        <span>Blog Articles</span>
      </a>
    </div>

    {{-- Media & Inquiries --}}
    <div class="admin-menu-heading">Media &amp; Leads</div>
    <div class="admin-nav-item">
      <a href="{{ route('admin.media.index') }}" class="admin-nav-link {{ request()->routeIs('admin.media.*') ? 'active' : '' }}">
        <span class="admin-nav-icon">&#128444;</span>
        <span>Media Library</span>
      </a>
    </div>
    <div class="admin-nav-item">
      <a href="{{ route('admin.enquiries.index') }}" class="admin-nav-link {{ request()->routeIs('admin.enquiries.*') ? 'active' : '' }}">
        <span class="admin-nav-icon">&#9993;</span>
        <span>Enquiries &amp; Leads</span>
      </a>
    </div>

    {{-- System Configuration --}}
    <div class="admin-menu-heading">Settings &amp; Users</div>
    <div class="admin-nav-item">
      <a href="{{ route('admin.profile.edit') }}" class="admin-nav-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
        <span class="admin-nav-icon">&#128100;</span>
        <span>My Profile &amp; Author</span>
      </a>
    </div>
    <div class="admin-nav-item">
      <a href="{{ route('admin.settings.index') }}" class="admin-nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
        <span class="admin-nav-icon">&#9881;</span>
        <span>Site Settings &amp; SEO</span>
      </a>
    </div>
    <div class="admin-nav-item">
      <a href="{{ route('admin.users.index') }}" class="admin-nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
        <span class="admin-nav-icon">&#128101;</span>
        <span>Users &amp; Roles</span>
      </a>
    </div>
    <div class="admin-nav-item">
      <a href="{{ route('admin.logs.index') }}" class="admin-nav-link {{ request()->routeIs('admin.logs.*') ? 'active' : '' }}">
        <span class="admin-nav-icon">&#128220;</span>
        <span>Activity Logs</span>
      </a>
    </div>
  </nav>

  <div class="admin-sidebar-footer">
    <a href="{{ route('home') }}" target="_blank" class="btn btn-outline-white btn-sm btn-block" style="font-size:0.75rem; border-color: rgba(255,255,255,0.15);">
      <span>View Public Site</span>
      <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
    </a>
  </div>
</aside>

