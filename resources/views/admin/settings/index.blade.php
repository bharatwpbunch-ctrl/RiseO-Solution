@extends('layouts.admin', ['pageTitle' => 'Site Settings & SEO'])

@section('content')
<div class="admin-page-header">
  <div>
    <h1 class="admin-page-title">Site Settings &amp; Global SEO</h1>
    <p class="admin-page-subtitle">Configure agency contact details, social links, footer copy, and default search meta tags.</p>
  </div>
</div>

<form action="{{ route('admin.settings.update') }}" method="POST">
  @csrf
  @method('PUT')

  {{-- Website Launch & Visibility Control Card --}}
  <div class="admin-card" style="margin-bottom: 2rem; border-left: 4px solid #248c36;">
    <div class="admin-card-header" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
      <div>
        <div class="admin-card-title" style="font-size: 1.15rem; display: flex; items-center; gap: 0.5rem;">
          <span>🚀 Website Launch &amp; Visibility Mode</span>
          @if(($settings['site_launch_mode'] ?? 'live') === 'landing_only')
            <span class="badge" style="background: #eab308; color: #1c1917; font-weight: 700; font-size: 0.75rem; padding: 0.25rem 0.6rem; border-radius: 9999px;">LANDING PAGE ONLY ACTIVE</span>
          @elseif(($settings['site_launch_mode'] ?? 'live') === 'coming_soon')
            <span class="badge" style="background: #3b82f6; color: #ffffff; font-weight: 700; font-size: 0.75rem; padding: 0.25rem 0.6rem; border-radius: 9999px;">FULL COMING SOON ACTIVE</span>
          @else
            <span class="badge" style="background: #22c55e; color: #ffffff; font-weight: 700; font-size: 0.75rem; padding: 0.25rem 0.6rem; border-radius: 9999px;">FULL WEBSITE LIVE</span>
          @endif
        </div>
        <p class="admin-card-subtitle" style="margin: 0.25rem 0 0; font-size: 0.85rem; color: #64748b;">
          Control which portions of the website are visible to the public during your official go-live date.
        </p>
      </div>

      <div style="display: flex; align-items: center; gap: 0.75rem;">
        <a href="{{ route('coming-soon') }}" target="_blank" class="btn btn-outline" style="font-size: 0.8rem; padding: 0.4rem 0.8rem; text-decoration: none;">
          <span>Preview Coming Soon ↗</span>
        </a>
        <a href="{{ route('home') }}" target="_blank" class="btn btn-outline" style="font-size: 0.8rem; padding: 0.4rem 0.8rem; text-decoration: none;">
          <span>Preview Landing Page ↗</span>
        </a>
      </div>
    </div>

    <div class="admin-card-body">
      {{-- Mode Selector Cards --}}
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">
        
        {{-- Mode 1: Live (Full Website) --}}
        <label style="display: block; cursor: pointer; border: 2px solid {{ ($settings['site_launch_mode'] ?? 'live') === 'live' ? '#22c55e' : '#e2e8f0' }}; border-radius: 12px; padding: 1.25rem; background: {{ ($settings['site_launch_mode'] ?? 'live') === 'live' ? '#f0fdf4' : '#ffffff' }}; transition: all 0.2s;">
          <div style="display: flex; align-items: flex-start; gap: 0.75rem;">
            <input type="radio" name="site_launch_mode" value="live" {{ old('site_launch_mode', $settings['site_launch_mode'] ?? 'live') === 'live' ? 'checked' : '' }} style="margin-top: 0.25rem;">
            <div>
              <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.25rem;">
                <strong style="color: #0f172a; font-size: 0.95rem;">🟢 Live (Full Website)</strong>
              </div>
              <p style="margin: 0; font-size: 0.82rem; color: #64748b; line-height: 1.4;">
                All pages (Home, About, Services, Industries, Portfolio, Blog, Contact) are live and fully visible to everyone.
              </p>
            </div>
          </div>
        </label>

        {{-- Mode 2: Landing Page Only (Soft Launch) --}}
        <label style="display: block; cursor: pointer; border: 2px solid {{ ($settings['site_launch_mode'] ?? 'live') === 'landing_only' ? '#eab308' : '#e2e8f0' }}; border-radius: 12px; padding: 1.25rem; background: {{ ($settings['site_launch_mode'] ?? 'live') === 'landing_only' ? '#fefce8' : '#ffffff' }}; transition: all 0.2s;">
          <div style="display: flex; align-items: flex-start; gap: 0.75rem;">
            <input type="radio" name="site_launch_mode" value="landing_only" {{ old('site_launch_mode', $settings['site_launch_mode'] ?? 'live') === 'landing_only' ? 'checked' : '' }} style="margin-top: 0.25rem;">
            <div>
              <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.25rem;">
                <strong style="color: #0f172a; font-size: 0.95rem;">🟡 Landing Page Only (Recommended Launch)</strong>
              </div>
              <p style="margin: 0; font-size: 0.82rem; color: #64748b; line-height: 1.4;">
                <strong>Only Home page is live.</strong> Inner pages redirect public visitors to Coming Soon. <em>Logged-in admins can still browse and edit all inner pages in the background!</em>
              </p>
            </div>
          </div>
        </label>

        {{-- Mode 3: Full Coming Soon --}}
        <label style="display: block; cursor: pointer; border: 2px solid {{ ($settings['site_launch_mode'] ?? 'live') === 'coming_soon' ? '#3b82f6' : '#e2e8f0' }}; border-radius: 12px; padding: 1.25rem; background: {{ ($settings['site_launch_mode'] ?? 'live') === 'coming_soon' ? '#eff6ff' : '#ffffff' }}; transition: all 0.2s;">
          <div style="display: flex; align-items: flex-start; gap: 0.75rem;">
            <input type="radio" name="site_launch_mode" value="coming_soon" {{ old('site_launch_mode', $settings['site_launch_mode'] ?? 'live') === 'coming_soon' ? 'checked' : '' }} style="margin-top: 0.25rem;">
            <div>
              <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.25rem;">
                <strong style="color: #0f172a; font-size: 0.95rem;">🔵 Full Coming Soon Mode</strong>
              </div>
              <p style="margin: 0; font-size: 0.82rem; color: #64748b; line-height: 1.4;">
                All public traffic goes directly to the Coming Soon page. Only the /admin portal is accessible for team logins.
              </p>
            </div>
          </div>
        </label>

      </div>

      {{-- Coming Soon Customization Fields --}}
      <div style="border-top: 1px solid #e2e8f0; padding-top: 1.25rem;">
        <div style="font-weight: 700; font-size: 0.9rem; color: #0f172a; margin-bottom: 0.75rem;">
          Coming Soon Page Customization
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1rem;">
          <div class="form-group">
            <label class="form-label" for="coming_soon_title">Coming Soon Headline</label>
            <input type="text" id="coming_soon_title" name="coming_soon_title" class="form-control" value="{{ old('coming_soon_title', $settings['coming_soon_title']) }}" placeholder="We're Putting the Finishing Touches on Our Digital Platform">
          </div>

          <div class="form-group">
            <label class="form-label" for="coming_soon_launch_date">Target Launch Date (Countdown)</label>
            <input type="date" id="coming_soon_launch_date" name="coming_soon_launch_date" class="form-control" value="{{ old('coming_soon_launch_date', $settings['coming_soon_launch_date']) }}">
          </div>
        </div>

        <div class="form-group" style="margin-bottom: 0;">
          <label class="form-label" for="coming_soon_subtitle">Announcement / Subtitle Message</label>
          <textarea id="coming_soon_subtitle" name="coming_soon_subtitle" class="form-control" rows="2" placeholder="Describe the upcoming release...">{{ old('coming_soon_subtitle', $settings['coming_soon_subtitle']) }}</textarea>
        </div>
      </div>

    </div>
  </div>

  <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
    {{-- Left Column: General & Contact --}}
    <div>
      {{-- General Branding --}}
      <div class="admin-card">
        <div class="admin-card-header">
          <div class="admin-card-title">Brand Identity</div>
        </div>
        <div class="admin-card-body">
          <div class="form-group">
            <label class="form-label form-label-required" for="site_name">Agency Name</label>
            <input type="text" id="site_name" name="site_name" class="form-control @error('site_name') is-invalid @enderror" value="{{ old('site_name', $settings['site_name']) }}" required>
            @error('site_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="form-group">
            <label class="form-label form-label-required" for="site_tagline">Official Tagline</label>
            <input type="text" id="site_tagline" name="site_tagline" class="form-control @error('site_tagline') is-invalid @enderror" value="{{ old('site_tagline', $settings['site_tagline']) }}" required>
            @error('site_tagline') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="form-group">
            <label class="form-label" for="site_core_message">Core Positioning Message</label>
            <input type="text" id="site_core_message" name="site_core_message" class="form-control" value="{{ old('site_core_message', $settings['site_core_message']) }}">
          </div>
        </div>
      </div>

      {{-- Contact Information --}}
      <div class="admin-card">
        <div class="admin-card-header">
          <div class="admin-card-title">Contact &amp; Location Details</div>
        </div>
        <div class="admin-card-body">
          <div class="form-group">
            <label class="form-label form-label-required" for="contact_email">Public Email</label>
            <input type="email" id="contact_email" name="contact_email" class="form-control @error('contact_email') is-invalid @enderror" value="{{ old('contact_email', $settings['contact_email']) }}" required>
            @error('contact_email') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="form-group">
            <label class="form-label form-label-required" for="contact_phone">Primary Phone</label>
            <input type="text" id="contact_phone" name="contact_phone" class="form-control @error('contact_phone') is-invalid @enderror" value="{{ old('contact_phone', $settings['contact_phone']) }}" required>
            @error('contact_phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="form-group">
            <label class="form-label form-label-required" for="contact_address">Headquarters Address</label>
            <input type="text" id="contact_address" name="contact_address" class="form-control @error('contact_address') is-invalid @enderror" value="{{ old('contact_address', $settings['contact_address']) }}" required>
            @error('contact_address') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="form-group">
            <label class="form-label" for="contact_map_location">Google Map Location / Landmark</label>
            <input type="text" id="contact_map_location" name="contact_map_location" class="form-control" value="{{ old('contact_map_location', $settings['contact_map_location'] ?? 'Vadodara, Gujarat, India') }}" placeholder="e.g. Vadodara, Gujarat, India or specific street/landmark">
            <div class="form-help" style="font-size: 0.8rem; color: #64748b; margin-top: 0.35rem;">Enter city, office address, or landmark to display on the interactive Google Map on the Contact page.</div>
          </div>

          <div class="form-group">
            <label class="form-label" for="contact_map_iframe">Custom Google Maps Embed Code / URL (Optional)</label>
            <input type="text" id="contact_map_iframe" name="contact_map_iframe" class="form-control" value="{{ old('contact_map_iframe', $settings['contact_map_iframe'] ?? '') }}" placeholder="Optional: paste custom Google Maps embed URL or &lt;iframe...&gt;">
            <div class="form-help" style="font-size: 0.8rem; color: #64748b; margin-top: 0.35rem;">Leave empty to automatically generate from the location above.</div>
          </div>

          <div class="form-group">
            <label class="form-label" for="business_hours">Operating Hours</label>
            <input type="text" id="business_hours" name="business_hours" class="form-control" value="{{ old('business_hours', $settings['business_hours']) }}">
          </div>
        </div>
      </div>
    </div>

    {{-- Right Column: Social & Global SEO --}}
    <div>
      {{-- SEO Metadata Defaults --}}
      <div class="admin-card">
        <div class="admin-card-header">
          <div class="admin-card-title">Default SEO Metadata</div>
        </div>
        <div class="admin-card-body">
          <div class="form-group">
            <label class="form-label form-label-required" for="meta_title_default">Default Meta Title</label>
            <input type="text" id="meta_title_default" name="meta_title_default" class="form-control @error('meta_title_default') is-invalid @enderror" value="{{ old('meta_title_default', $settings['meta_title_default']) }}" required>
            @error('meta_title_default') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="form-group">
            <label class="form-label form-label-required" for="meta_description_default">Default Meta Description</label>
            <textarea id="meta_description_default" name="meta_description_default" rows="3" class="form-control @error('meta_description_default') is-invalid @enderror" required>{{ old('meta_description_default', $settings['meta_description_default']) }}</textarea>
            @error('meta_description_default') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="form-group">
            <label class="form-label form-label-required" for="site_robots">Search Engine Indexing (Robots Meta)</label>
            <select id="site_robots" name="site_robots" class="form-control @error('site_robots') is-invalid @enderror" required>
              <option value="noindex, nofollow" {{ old('site_robots', $settings['site_robots'] ?? 'noindex, nofollow') === 'noindex, nofollow' ? 'selected' : '' }}>
                🔴 noindex, nofollow (Block search engine indexing — Staging / Pre-launch)
              </option>
              <option value="index, follow" {{ old('site_robots', $settings['site_robots'] ?? 'noindex, nofollow') === 'index, follow' ? 'selected' : '' }}>
                🟢 index, follow (Allow search engine indexing — Public Live Launch)
              </option>
            </select>
            <div class="form-help" style="font-size: 0.8rem; color: #64748b; margin-top: 0.35rem;">
              Controls the &lt;meta name="robots"&gt; tag across all website pages.
            </div>
            @error('site_robots') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="form-group">
            <label class="form-label" for="footer_about">Footer About Agency Summary</label>
            <textarea id="footer_about" name="footer_about" rows="3" class="form-control">{{ old('footer_about', $settings['footer_about']) }}</textarea>
          </div>

          <div class="form-group">
            <label class="form-label" for="footer_copyright">Footer Copyright Line</label>
            <input type="text" id="footer_copyright" name="footer_copyright" class="form-control" value="{{ old('footer_copyright', $settings['footer_copyright']) }}">
          </div>
        </div>
      </div>

      {{-- Social Media Links --}}
      <div class="admin-card">
        <div class="admin-card-header">
          <div class="admin-card-title">Social Media Profiles</div>
        </div>
        <div class="admin-card-body">
          <div class="form-group">
            <label class="form-label" for="social_linkedin">LinkedIn URL</label>
            <input type="url" id="social_linkedin" name="social_linkedin" class="form-control" value="{{ old('social_linkedin', $settings['social_linkedin']) }}" placeholder="https://linkedin.com/company/...">
          </div>

          <div class="form-group">
            <label class="form-label" for="social_facebook">Facebook URL</label>
            <input type="url" id="social_facebook" name="social_facebook" class="form-control" value="{{ old('social_facebook', $settings['social_facebook'] ?? '') }}" placeholder="https://facebook.com/...">
          </div>

          <div class="form-group">
            <label class="form-label" for="social_twitter">X / Twitter URL</label>
            <input type="url" id="social_twitter" name="social_twitter" class="form-control" value="{{ old('social_twitter', $settings['social_twitter']) }}" placeholder="https://x.com/...">
          </div>

          <div class="form-group">
            <label class="form-label" for="social_instagram">Instagram URL</label>
            <input type="url" id="social_instagram" name="social_instagram" class="form-control" value="{{ old('social_instagram', $settings['social_instagram']) }}" placeholder="https://instagram.com/...">
          </div>
        </div>
      </div>

      {{-- Blog Author Defaults --}}
      <div class="admin-card">
        <div class="admin-card-header">
          <div class="admin-card-title">Default Blog Author Profile</div>
        </div>
        <div class="admin-card-body">
          <div class="form-group">
            <label class="form-label" for="blog_author_default_name">Author Full Name</label>
            <input type="text" id="blog_author_default_name" name="blog_author_default_name" class="form-control" value="{{ old('blog_author_default_name', $settings['blog_author_default_name']) }}" placeholder="e.g. Dhruv Gajera">
            <div class="form-help">Default author displayed on all articles unless specifically overridden on the article.</div>
          </div>

          <div class="form-group">
            <label class="form-label" for="blog_author_default_title">Author Title / Designation</label>
            <input type="text" id="blog_author_default_title" name="blog_author_default_title" class="form-control" value="{{ old('blog_author_default_title', $settings['blog_author_default_title']) }}" placeholder="e.g. B2B Strategy &amp; Technical Marketing Director">
          </div>

          <div class="form-group">
            <label class="form-label" for="blog_author_default_avatar">Author Avatar Photo URL</label>
            <input type="text" id="blog_author_default_avatar" name="blog_author_default_avatar" class="form-control" value="{{ old('blog_author_default_avatar', $settings['blog_author_default_avatar']) }}" placeholder="https://... or /assets/images/...">
          </div>

          <div class="form-group">
            <label class="form-label" for="blog_author_connect_url">Author Connect / Booking Link</label>
            <input type="text" id="blog_author_connect_url" name="blog_author_connect_url" class="form-control" value="{{ old('blog_author_connect_url', $settings['blog_author_connect_url']) }}" placeholder="/contact or booking link">
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="form-actions" style="margin-top: 1rem;">
    <button type="submit" class="btn btn-primary">
      <span>Save All Settings</span>
    </button>
  </div>
</form>
@endsection

