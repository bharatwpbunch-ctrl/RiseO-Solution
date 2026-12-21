<!-- ==========================================
     FOOTER (Responsive Mobile-Optimized)
=========================================== -->
@php
    $isLandingOnly = \App\Models\Setting::get('site_launch_mode', 'live') === 'landing_only' && !auth()->check();
    $footerAboutHref = $isLandingOnly ? (request()->is('/') ? '#about' : route('home') . '#about') : route('about');
    $footerServicesHref = $isLandingOnly ? (request()->is('/') ? '#services' : route('home') . '#services') : route('services.index');
    $footerContactHref = $isLandingOnly ? (request()->is('/') ? '#contact' : route('home') . '#contact') : route('contact.index');
@endphp
<footer class="bg-[#0b181e] pt-14 pb-8 sm:pt-20 sm:pb-10 text-white/60 border-t border-white/5 w-full max-w-full overflow-x-hidden">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6">
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 sm:gap-10 lg:gap-12 mb-12 sm:mb-16">
            
            <!-- Column 1: Brand -->
            <div class="sm:col-span-2 lg:col-span-1">
                <a href="{{ route('home') }}" class="inline-block mb-4 sm:mb-6 group focus:outline-none" aria-label="Rise O Solution Homepage">
                    <img src="{{ asset('assets/images/logo.png') }}" alt="Rise O Solution" class="h-10 sm:h-11 md:h-12 w-auto object-contain transition-transform duration-200 group-hover:scale-[1.03]">
                </a>
                <p class="text-[13px] sm:text-[14px] leading-relaxed mb-6 pr-2 max-w-sm">{{ $siteSettings['footer_about'] ?? 'Your modern digital growth partner. We build brands and accelerate growth for industrial and B2B businesses.' }}</p>
                <div class="flex items-center gap-3">
                    <a href="{{ $siteSettings['social_linkedin'] ?? 'https://linkedin.com/company/riseosolutions' }}" target="_blank" rel="noopener" aria-label="LinkedIn" class="w-10 h-10 rounded-full bg-white/5 border border-white/10 flex items-center justify-center text-white/60 hover:text-brand-limeGreen hover:bg-white/10 transition-colors">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                    </a>
                    <a href="{{ $siteSettings['social_facebook'] ?? 'https://facebook.com/riseosolution' }}" target="_blank" rel="noopener" aria-label="Facebook" class="w-10 h-10 rounded-full bg-white/5 border border-white/10 flex items-center justify-center text-white/60 hover:text-brand-limeGreen hover:bg-white/10 transition-colors">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                    <a href="{{ $siteSettings['social_instagram'] ?? 'https://instagram.com/riseosolutions' }}" target="_blank" rel="noopener" aria-label="Instagram" class="w-10 h-10 rounded-full bg-white/5 border border-white/10 flex items-center justify-center text-white/60 hover:text-brand-limeGreen hover:bg-white/10 transition-colors">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                </div>
            </div>

            <!-- Column 2: Quick Links -->
            <div>
                <h5 class="font-display font-bold text-white mb-4 sm:mb-6 uppercase tracking-wider text-[12px] sm:text-[13px]">Quick Links</h5>
                <ul class="space-y-2.5 sm:space-y-3 text-[13px] sm:text-[14px]">
                    <li><a href="{{ route('home') }}" class="hover:text-white transition-colors">Home</a></li>
                    <li><a href="{{ $footerAboutHref }}" class="hover:text-white transition-colors">About Us</a></li>
                    <li><a href="{{ route('portfolio.index') }}" class="hover:text-white transition-colors">Our Work</a></li>
                    <li><a href="{{ route('blog.index') }}" class="hover:text-white transition-colors">Insights</a></li>
                    <li><a href="{{ $footerContactHref }}" class="hover:text-white transition-colors">Contact</a></li>
                </ul>
            </div>

            <!-- Column 3: Services -->
            <div>
                <h5 class="font-display font-bold text-white mb-4 sm:mb-6 uppercase tracking-wider text-[12px] sm:text-[13px]">Our Services</h5>
                <ul class="space-y-2.5 sm:space-y-3 text-[13px] sm:text-[14px]">
                    <li><a href="{{ route('services.show', 'branding-and-identity') }}" class="hover:text-white transition-colors">Branding &amp; Identity</a></li>
                    <li><a href="{{ route('services.show', 'technical-seo-b2b') }}" class="hover:text-white transition-colors">SEO Services</a></li>
                    <li><a href="{{ route('services.show', 'digital-marketing') }}" class="hover:text-white transition-colors">Digital Marketing</a></li>
                    <li><a href="{{ route('services.show', 'corporate-website-development') }}" class="hover:text-white transition-colors">Website Design</a></li>
                    <li><a href="{{ route('services.show', 'custom-cms-solutions') }}" class="hover:text-white transition-colors">Custom CMS</a></li>
                </ul>
            </div>

            <!-- Column 4: Contact -->
            <div>
                <h5 class="font-display font-bold text-white mb-4 sm:mb-6 uppercase tracking-wider text-[12px] sm:text-[13px]">Contact Us</h5>
                <ul class="space-y-3 sm:space-y-4 text-[13px] sm:text-[14px]">
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-brand-growthGreen shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>{{ $siteSettings['contact_address'] ?? 'Vadodara, Gujarat, India (Verified Business Location)' }}</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-brand-growthGreen shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteSettings['contact_phone'] ?? '+919773124586') }}" class="hover:text-white transition-colors font-medium">{{ $siteSettings['contact_phone'] ?? '+91-97731 24586' }}</a>
                    </li>
                    <li class="flex items-center gap-3 mb-2">
                        <svg class="w-5 h-5 text-brand-growthGreen shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <a href="mailto:{{ $siteSettings['contact_email'] ?? 'riseosolution@gmail.com' }}" class="hover:text-white transition-colors font-medium break-all">{{ $siteSettings['contact_email'] ?? 'riseosolution@gmail.com' }}</a>
                    </li>
                </ul>
                <a href="{{ $footerContactHref }}" class="w-full sm:w-auto text-center inline-block mt-4 bg-brand-deepTeal text-white text-[12px] sm:text-[13px] font-bold uppercase tracking-wider px-5 py-3 rounded-full hover:bg-brand-growthGreen transition-colors shadow-sm">Business Enquiry</a>
            </div>

        </div>

        <!-- Bottom Footer -->
        <div class="border-t border-brand-slateGrey/20 pt-6 sm:pt-8 text-center text-xs sm:text-[13px] text-white/50">
            <p>&copy; 2026 Rise O Solution. All rights reserved.</p>
        </div>
    </div>
</footer>
