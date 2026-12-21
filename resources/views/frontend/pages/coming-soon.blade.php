@extends('layouts.frontend', [
  'metaTitle' => $metaTitle ?? 'Platform Launch Coming Soon | Rise O Solution',
  'metaDescription' => $metaDescription ?? 'Rise O Solution is preparing to launch our full enterprise digital platform. Explore our primary capabilities or consult directly with our team.',
  'hideHeader' => true,
  'hideFooter' => true,
])

@section('content')
<div class="min-h-screen bg-[#07191D] text-white flex flex-col justify-between relative overflow-hidden">
  
  {{-- Ambient Glowing Background Gradients --}}
  <div class="absolute -top-40 -left-40 w-96 h-96 bg-brand-deepTeal/20 rounded-full blur-[140px] pointer-events-none"></div>
  <div class="absolute top-1/3 -right-40 w-96 h-96 bg-brand-growthGreen/20 rounded-full blur-[140px] pointer-events-none"></div>
  <div class="absolute -bottom-40 left-1/3 w-96 h-96 bg-brand-limeGreen/10 rounded-full blur-[140px] pointer-events-none"></div>

  {{-- Dedicated Top Navigation Bar --}}
  <header class="relative z-20 border-b border-white/10 bg-[#07191D]/80 backdrop-blur-md py-4 sm:py-5">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 flex items-center justify-between">
      
      {{-- Logo --}}
      <a href="{{ route('home') }}" class="inline-flex items-center group">
        <img src="{{ asset('assets/images/logo.png') }}" alt="Rise O Solution" class="h-9 sm:h-11 w-auto object-contain transition-transform duration-200 group-hover:scale-[1.02]">
      </a>

      {{-- Header Actions --}}
      <div class="flex items-center gap-3 sm:gap-4">
        {{-- Status Pill --}}
        <div class="hidden sm:inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/5 border border-white/10 text-xs font-semibold text-brand-limeGreen">
          <span class="w-2 h-2 rounded-full bg-brand-limeGreen animate-pulse"></span>
          <span>Official Launch Imminent</span>
        </div>

        {{-- Button to Home Landing Page --}}
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 bg-gradient-growth hover:shadow-lg hover:shadow-brand-growthGreen/30 text-white text-xs sm:text-sm font-bold px-4 sm:px-5 py-2.5 rounded-full transition-all">
          <span>Explore Live Landing Page</span>
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </a>
      </div>

    </div>
  </header>

  {{-- Main Hero & Content --}}
  <main class="relative z-10 py-12 sm:py-16 md:py-20 flex-grow flex items-center">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 w-full">
      
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
        
        {{-- Left Column: Announcement & Countdown --}}
        <div class="lg:col-span-7 text-center lg:text-left">
          
          {{-- Notice if redirected from an inner page --}}
          @if($fromLabel)
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-brand-deepTeal/20 border border-brand-deepTeal/40 text-brand-limeGreen text-xs font-semibold mb-6 animate-fade-in">
              <svg class="w-4 h-4 text-brand-limeGreen shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
              <span>{{ $fromLabel }} is launching in the next phase!</span>
            </div>
          @else
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/5 border border-white/10 text-brand-limeGreen text-xs font-bold uppercase tracking-wider mb-6">
              <span class="w-2 h-2 rounded-full bg-brand-limeGreen animate-pulse"></span>
              Platform Launch in Progress
            </div>
          @endif

          <h1 class="font-display font-extrabold text-3xl sm:text-4xl md:text-5xl text-white tracking-tight leading-tight mb-5">
            {{ $title }}
          </h1>

          <p class="text-base sm:text-lg text-gray-300 leading-relaxed max-w-2xl mx-auto lg:mx-0 mb-8 sm:mb-10">
            {{ $subtitle }}
          </p>

          {{-- Countdown Timer --}}
          <div class="mb-10">
            <div class="text-xs font-bold uppercase tracking-widest text-brand-limeGreen mb-3">Launch Countdown</div>
            <div class="grid grid-cols-4 gap-2 sm:gap-3 max-w-md mx-auto lg:mx-0" id="coming-soon-timer" data-target="{{ $targetDate }}">
              <div class="bg-white/5 backdrop-blur-md border border-white/10 rounded-2xl p-3 sm:p-4 text-center">
                <span class="block font-display font-extrabold text-2xl sm:text-3xl text-white" id="timer-days">--</span>
                <span class="text-[10px] sm:text-xs uppercase tracking-wider text-gray-400 font-medium">Days</span>
              </div>
              <div class="bg-white/5 backdrop-blur-md border border-white/10 rounded-2xl p-3 sm:p-4 text-center">
                <span class="block font-display font-extrabold text-2xl sm:text-3xl text-white" id="timer-hours">--</span>
                <span class="text-[10px] sm:text-xs uppercase tracking-wider text-gray-400 font-medium">Hours</span>
              </div>
              <div class="bg-white/5 backdrop-blur-md border border-white/10 rounded-2xl p-3 sm:p-4 text-center">
                <span class="block font-display font-extrabold text-2xl sm:text-3xl text-white" id="timer-minutes">--</span>
                <span class="text-[10px] sm:text-xs uppercase tracking-wider text-gray-400 font-medium">Minutes</span>
              </div>
              <div class="bg-white/5 backdrop-blur-md border border-white/10 rounded-2xl p-3 sm:p-4 text-center">
                <span class="block font-display font-extrabold text-2xl sm:text-3xl text-brand-limeGreen" id="timer-seconds">--</span>
                <span class="text-[10px] sm:text-xs uppercase tracking-wider text-gray-400 font-medium">Seconds</span>
              </div>
            </div>
          </div>

          {{-- Launch Milestone Framework --}}
          <div class="space-y-3 max-w-lg mx-auto lg:mx-0 pt-2 border-t border-white/10">
            <div class="flex items-center justify-between text-xs sm:text-sm py-1.5">
              <span class="flex items-center gap-2 text-gray-300">
                <span class="w-2.5 h-2.5 rounded-full bg-brand-growthGreen"></span>
                <span>Main Landing Page &amp; Brand Systems</span>
              </span>
              <span class="text-brand-growthGreen font-bold uppercase text-[11px] bg-brand-growthGreen/10 px-2.5 py-0.5 rounded-full">Live Now</span>
            </div>

            <div class="flex items-center justify-between text-xs sm:text-sm py-1.5">
              <span class="flex items-center gap-2 text-gray-300">
                <span class="w-2.5 h-2.5 rounded-full bg-brand-limeGreen animate-pulse"></span>
                <span>Specialized Technical Portals &amp; SEO Tools</span>
              </span>
              <span class="text-brand-limeGreen font-bold uppercase text-[11px] bg-brand-limeGreen/10 px-2.5 py-0.5 rounded-full">Final Quality Audit</span>
            </div>

            <div class="flex items-center justify-between text-xs sm:text-sm py-1.5">
              <span class="flex items-center gap-2 text-gray-400">
                <span class="w-2.5 h-2.5 rounded-full bg-gray-500"></span>
                <span>Interactive Enterprise Inbound RFQ Engine</span>
              </span>
              <span class="text-gray-400 font-medium uppercase text-[11px] bg-white/5 px-2.5 py-0.5 rounded-full">Next Rollout</span>
            </div>
          </div>

        </div>

        {{-- Right Column: Instant Consultation & Lead Capture Box --}}
        <div class="lg:col-span-5">
          <div class="bg-[#0B1E22] rounded-3xl p-6 sm:p-8 border border-white/10 shadow-2xl relative overflow-hidden">
            <div class="absolute top-0 right-0 w-40 h-40 bg-brand-growthGreen/10 rounded-full blur-[60px] pointer-events-none"></div>

            <div class="mb-6">
              <span class="text-xs font-bold uppercase tracking-wider text-brand-limeGreen block mb-1">Direct Procurement &amp; Inquiries</span>
              <h3 class="font-display font-extrabold text-xl sm:text-2xl text-white">Need Immediate Assistance?</h3>
              <p class="text-xs sm:text-sm text-gray-300 mt-1">Our technical growth team is active. Share your project requirements for an expedited response within 4 business hours.</p>
            </div>

            <form action="{{ route('contact.submit') }}" method="POST" class="space-y-4">
              @csrf
              <input type="hidden" name="service" value="Coming Soon Early Access / Direct Consultation">

              <div>
                <label for="cs_name" class="block text-xs font-semibold text-gray-300 mb-1">Your Full Name <span class="text-brand-limeGreen">*</span></label>
                <input type="text" id="cs_name" name="name" required class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 text-sm focus:outline-none focus:border-brand-growthGreen transition-colors" placeholder="e.g. Rajesh Sharma">
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                  <label for="cs_email" class="block text-xs font-semibold text-gray-300 mb-1">Work Email <span class="text-brand-limeGreen">*</span></label>
                  <input type="email" id="cs_email" name="email" required class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 text-sm focus:outline-none focus:border-brand-growthGreen transition-colors" placeholder="rajesh@company.com">
                </div>
                <div>
                  <label for="cs_phone" class="block text-xs font-semibold text-gray-300 mb-1">Phone / WhatsApp <span class="text-brand-limeGreen">*</span></label>
                  <input type="tel" id="cs_phone" name="phone" required class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 text-sm focus:outline-none focus:border-brand-growthGreen transition-colors" placeholder="+91-97731 24586">
                </div>
              </div>

              <div>
                <label for="cs_company" class="block text-xs font-semibold text-gray-300 mb-1">Company / OEM Name</label>
                <input type="text" id="cs_company" name="company" class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 text-sm focus:outline-none focus:border-brand-growthGreen transition-colors" placeholder="e.g. Apex Precision Tools Ltd.">
              </div>

              <div>
                <label for="cs_message" class="block text-xs font-semibold text-gray-300 mb-1">Project Scope or Inquiries <span class="text-brand-limeGreen">*</span></label>
                <textarea id="cs_message" name="message" rows="3" required class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 text-sm focus:outline-none focus:border-brand-growthGreen transition-colors" placeholder="Describe your branding, SEO, or website requirements..."></textarea>
              </div>

              <button type="submit" class="w-full bg-gradient-growth hover:shadow-lg hover:shadow-brand-growthGreen/30 text-white font-bold text-sm py-3.5 rounded-xl transition-all flex items-center justify-center gap-2">
                <span>Submit Priority Inquiry</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
              </button>
            </form>

            <div class="mt-5 pt-4 border-t border-white/10 flex items-center justify-between text-xs text-gray-400">
              <span>Direct Phone: <a href="tel:+919773124586" class="text-white hover:text-brand-limeGreen font-semibold">+91-97731 24586</a></span>
              <span><a href="mailto:riseosolution@gmail.com" class="text-white hover:text-brand-limeGreen font-semibold">Email Us</a></span>
            </div>

          </div>
        </div>

      </div>

    </div>
  </main>

  {{-- Clean Footer Strip --}}
  <footer class="relative z-20 border-t border-white/10 bg-[#07191D]/90 py-6 text-center">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 text-xs text-gray-400">
      &copy; 2026 Rise O Solution. All rights reserved.
    </div>
  </footer>

</div>
@endsection

@push('scripts')
<script>
  (function() {
    const timerContainer = document.getElementById('coming-soon-timer');
    if (!timerContainer) return;

    const rawTarget = timerContainer.getAttribute('data-target') || '2026-12-01';
    let targetDate = new Date(rawTarget).getTime();
    if (isNaN(targetDate) || targetDate < Date.now()) {
      // Default to 14 days from now if past or invalid
      targetDate = Date.now() + (14 * 24 * 60 * 60 * 1000);
    }

    function updateTimer() {
      const now = Date.now();
      const distance = targetDate - now;

      if (distance < 0) {
        document.getElementById('timer-days').innerText = '00';
        document.getElementById('timer-hours').innerText = '00';
        document.getElementById('timer-minutes').innerText = '00';
        document.getElementById('timer-seconds').innerText = '00';
        return;
      }

      const days = Math.floor(distance / (1000 * 60 * 60 * 24));
      const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
      const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
      const seconds = Math.floor((distance % (1000 * 60)) / 1000);

      document.getElementById('timer-days').innerText = String(days).padStart(2, '0');
      document.getElementById('timer-hours').innerText = String(hours).padStart(2, '0');
      document.getElementById('timer-minutes').innerText = String(minutes).padStart(2, '0');
      document.getElementById('timer-seconds').innerText = String(seconds).padStart(2, '0');
    }

    updateTimer();
    setInterval(updateTimer, 1000);
  })();
</script>
@endpush

