@if(session('success'))
  <div class="alert alert-success" role="alert">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
    <div class="flex-1">{{ session('success') }}</div>
    <button type="button" data-alert-dismiss aria-label="Close notification" style="color: inherit; opacity: 0.7;">&times;</button>
  </div>
@endif

@if(session('error'))
  <div class="alert alert-danger" role="alert">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
    <div class="flex-1">{{ session('error') }}</div>
    <button type="button" data-alert-dismiss aria-label="Close notification" style="color: inherit; opacity: 0.7;">&times;</button>
  </div>
@endif

@if(session('warning'))
  <div class="alert alert-warning" role="alert">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
    <div class="flex-1">{{ session('warning') }}</div>
    <button type="button" data-alert-dismiss aria-label="Close notification" style="color: inherit; opacity: 0.7;">&times;</button>
  </div>
@endif

@if(session('info'))
  <div class="alert alert-info" role="alert">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
    <div class="flex-1">{{ session('info') }}</div>
    <button type="button" data-alert-dismiss aria-label="Close notification" style="color: inherit; opacity: 0.7;">&times;</button>
  </div>
@endif

