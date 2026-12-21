@extends('layouts.admin', ['pageTitle' => 'Edit Home Page Sections'])

@section('content')
<div class="admin-page-header">
  <div>
    <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.25rem;">
      <a href="{{ route('admin.pages.index') }}" style="color: #64748b; font-size: 0.85rem; text-decoration: none;">&larr; Pages Directory</a>
    </div>
    <h1 class="admin-page-title">Home Page Modular Sections &amp; Visibility</h1>
    <p class="admin-page-subtitle">Temporarily enable or disable specific sections on the live landing page for your website launch.</p>
  </div>
  <div style="display: flex; align-items: center; gap: 0.75rem;">
    <a href="{{ route('home') }}" target="_blank" class="btn btn-outline">
      <span>Preview Live Home Page ↗</span>
    </a>
  </div>
</div>

<form action="{{ route('admin.pages.home.update') }}" method="POST">
  @csrf
  @method('PUT')

  {{-- Launch Mode Notice --}}
  @if($launchMode === 'landing_only')
    <div style="background: #fefce8; border: 1px solid #fef08a; border-left: 4px solid #eab308; padding: 1rem 1.25rem; border-radius: 10px; margin-bottom: 1.5rem;">
      <strong style="color: #854d0e; font-size: 0.95rem;">🟡 Soft Launch Notice (Landing Page Only Active)</strong>
      <p style="margin: 0.25rem 0 0; color: #a16207; font-size: 0.85rem; line-height: 1.5;">
        Since <strong>Landing Page Only</strong> mode is active, your public visitors only see this Home page. If any section (e.g., Blog or Testimonials) is not ready yet, uncheck the box below to temporarily hide it from public visitors.
      </p>
    </div>
  @endif

  <div class="admin-card">
    <div class="admin-card-header" style="display: flex; align-items: center; justify-content: space-between;">
      <div>
        <div class="admin-card-title">Home Page Sections (10 Modules)</div>
        <div class="admin-card-subtitle">Uncheck any section you want to temporarily hide from the live site</div>
      </div>
      <div>
        <button type="submit" class="btn btn-primary">
          <span>Save Changes</span>
        </button>
      </div>
    </div>

    <div class="admin-card-body" style="padding: 0;">
      <div style="display: flex; flex-direction: column; divide-y divide-gray-200;">
        @foreach($sections as $key => $section)
          <div style="padding: 1.25rem 1.5rem; border-bottom: 1px solid #f1f5f9; display: flex; align-items: flex-start; justify-content: space-between; gap: 1.5rem; background: {{ $section['enabled'] ? '#ffffff' : '#f8fafc' }}; transition: background 0.2s;">
            
            <div style="display: flex; align-items: flex-start; gap: 1rem; flex: 1;">
              {{-- Toggle Checkbox --}}
              <div style="padding-top: 0.2rem;">
                <input 
                  type="checkbox" 
                  name="section_{{ $key }}" 
                  id="section_{{ $key }}" 
                  value="1" 
                  {{ $section['enabled'] ? 'checked' : '' }}
                  style="width: 1.25rem; height: 1.25rem; cursor: pointer; accent-color: #248c36;"
                  {{ !$section['removable'] ? 'disabled title="Core section required for conversion"' : '' }}
                >
                {{-- Hidden input for disabled required sections --}}
                @if(!$section['removable'])
                  <input type="hidden" name="section_{{ $key }}" value="1">
                @endif
              </div>

              <div>
                <label for="section_{{ $key }}" style="font-weight: 700; color: #0f172a; font-size: 1rem; cursor: pointer; display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.25rem;">
                  <span>{{ $section['name'] }}</span>
                  @if($section['anchor'])
                    <code style="font-size: 0.75rem; background: #f1f5f9; color: #475569; padding: 0.15rem 0.4rem; border-radius: 4px;">{{ $section['anchor'] }}</code>
                  @endif
                  @if(!$section['removable'])
                    <span style="font-size: 0.7rem; color: #64748b; font-weight: normal; background: #e2e8f0; padding: 0.1rem 0.4rem; border-radius: 4px;">Core Conversion Section</span>
                  @endif
                </label>

                <p style="margin: 0; font-size: 0.85rem; color: #64748b; line-height: 1.45;">
                  {{ $section['description'] }}
                </p>
              </div>
            </div>

            {{-- Status Badge --}}
            <div style="text-align: right; shrink-0;">
              @if($section['enabled'])
                <span class="badge" style="background: #dcfce7; color: #166534; font-weight: 700; font-size: 0.75rem; padding: 0.3rem 0.7rem; border-radius: 9999px;">
                  🟢 Visible (Active)
                </span>
              @else
                <span class="badge" style="background: #fee2e2; color: #991b1b; font-weight: 700; font-size: 0.75rem; padding: 0.3rem 0.7rem; border-radius: 9999px;">
                  🔴 Hidden (Disabled)
                </span>
              @endif
            </div>

          </div>
        @endforeach
      </div>
    </div>

    <div class="admin-card-footer" style="padding: 1.25rem 1.5rem; background: #f8fafc; border-top: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between;">
      <span style="font-size: 0.85rem; color: #64748b;">
        Changes take effect immediately upon saving.
      </span>
      <button type="submit" class="btn btn-primary">
        <span>Save Section Visibility</span>
      </button>
    </div>
  </div>
</form>
@endsection

