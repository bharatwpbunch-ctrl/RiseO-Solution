<!-- ==========================================
     HEADER & NAVIGATION (Responsive Mobile-Optimized)
=========================================== -->
@php
    $isLandingOnly = \App\Models\Setting::get('site_launch_mode', 'live') === 'landing_only' && !auth()->check();
    $navAboutHref = $isLandingOnly ? (request()->is('/') ? '#about' : route('home') . '#about') : route('about');
    $navServicesHref = $isLandingOnly ? (request()->is('/') ? '#services' : route('home') . '#services') : route('services.index');
    $navIndustriesHref = $isLandingOnly ? (request()->is('/') ? '#industries' : route('home') . '#industries') : route('industries.index');
    $navContactHref = $isLandingOnly ? (request()->is('/') ? '#contact' : route('home') . '#contact') : route('contact.index');
@endphp
<header id="site-header" class="absolute top-0 left-0 right-0 z-50 py-4 sm:py-6 transition-all duration-300 w-full max-w-full">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 flex items-center justify-between">
        
        <!-- Logo -->
        <a href="{{ route('home') }}" class="inline-flex items-center group focus:outline-none" aria-label="Rise O Solution Homepage">
            <img src="{{ asset('assets/images/logo.png') }}" alt="Rise O Solution" class="h-9 sm:h-11 md:h-14 w-auto object-contain transition-transform duration-200 group-hover:scale-[1.03]">
        </a>

        <!-- Desktop Nav -->
        <nav class="hidden lg:flex items-center gap-7 text-[14px] font-medium text-white/70">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors {{ request()->routeIs('home') ? 'text-white font-semibold' : '' }}">Home</a>
            <a href="{{ $navAboutHref }}" class="hover:text-white transition-colors {{ request()->routeIs('about') ? 'text-white font-semibold' : '' }}">About</a>
            
            <div class="relative group py-2">
                <a href="{{ $navServicesHref }}" class="flex items-center gap-1.5 hover:text-white transition-colors {{ request()->routeIs('services.*') ? 'text-white font-semibold' : '' }}">
                    <span>Services</span>
                    <svg class="w-3.5 h-3.5 text-white/50 group-hover:text-white group-hover:rotate-180 transition-transform duration-200 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </a>

                <!-- Services Dropdown Menu (Premium Agency Card) -->
                <div class="absolute top-full -left-4 pt-3 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-[60] pointer-events-none group-hover:pointer-events-auto" style="min-width: 320px; width: 320px;">
                    <div class="bg-[#0b1619]/98 backdrop-blur-xl rounded-2xl p-2.5 shadow-[0_20px_50px_rgba(0,0,0,0.6)] border border-white/10 ring-1 ring-black/40">
                        <div class="space-y-1">
                            <!-- 1. Branding & Identity -->
                            <a href="{{ route('services.show', 'branding-and-identity') }}" class="group/item flex items-center justify-between px-3.5 py-2.5 rounded-xl hover:bg-white/5 transition-all">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-[#142B35] border border-white/5 flex items-center justify-center text-brand-limeGreen group-hover/item:border-brand-limeGreen/40 transition-colors shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
                                    </div>
                                    <div>
                                        <p class="text-[13px] font-semibold text-white whitespace-nowrap group-hover/item:text-brand-limeGreen transition-colors">Branding &amp; Identity</p>
                                        <p class="text-[11px] text-gray-400 whitespace-nowrap">Strategy &amp; Visual Systems</p>
                                    </div>
                                </div>
                                <svg class="w-3.5 h-3.5 text-white/30 group-hover/item:text-brand-limeGreen group-hover/item:translate-x-0.5 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>

                            <!-- 2. Technical B2B SEO -->
                            <a href="{{ route('services.show', 'technical-seo-b2b') }}" class="group/item flex items-center justify-between px-3.5 py-2.5 rounded-xl hover:bg-white/5 transition-all">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-[#142B35] border border-white/5 flex items-center justify-center text-brand-limeGreen group-hover/item:border-brand-limeGreen/40 transition-colors shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                                    </div>
                                    <div>
                                        <p class="text-[13px] font-semibold text-white whitespace-nowrap group-hover/item:text-brand-limeGreen transition-colors">Technical B2B SEO</p>
                                        <p class="text-[11px] text-gray-400 whitespace-nowrap">Industrial Search &amp; RFQs</p>
                                    </div>
                                </div>
                                <svg class="w-3.5 h-3.5 text-white/30 group-hover/item:text-brand-limeGreen group-hover/item:translate-x-0.5 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>

                            <!-- 3. Digital Marketing -->
                            <a href="{{ route('services.show', 'digital-marketing') }}" class="group/item flex items-center justify-between px-3.5 py-2.5 rounded-xl hover:bg-white/5 transition-all">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-[#142B35] border border-white/5 flex items-center justify-center text-brand-limeGreen group-hover/item:border-brand-limeGreen/40 transition-colors shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                                    </div>
                                    <div>
                                        <p class="text-[13px] font-semibold text-white whitespace-nowrap group-hover/item:text-brand-limeGreen transition-colors">Digital Marketing</p>
                                        <p class="text-[11px] text-gray-400 whitespace-nowrap">Paid Media &amp; Lead Generation</p>
                                    </div>
                                </div>
                                <svg class="w-3.5 h-3.5 text-white/30 group-hover/item:text-brand-limeGreen group-hover/item:translate-x-0.5 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>

                            <!-- 4. Website Design & Dev -->
                            <a href="{{ route('services.show', 'corporate-website-development') }}" class="group/item flex items-center justify-between px-3.5 py-2.5 rounded-xl hover:bg-white/5 transition-all">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-[#142B35] border border-white/5 flex items-center justify-center text-brand-limeGreen group-hover/item:border-brand-limeGreen/40 transition-colors shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    </div>
                                    <div>
                                        <p class="text-[13px] font-semibold text-white whitespace-nowrap group-hover/item:text-brand-limeGreen transition-colors">Website Design &amp; Dev</p>
                                        <p class="text-[11px] text-gray-400 whitespace-nowrap">High-Speed Corporate Sites</p>
                                    </div>
                                </div>
                                <svg class="w-3.5 h-3.5 text-white/30 group-hover/item:text-brand-limeGreen group-hover/item:translate-x-0.5 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>

                            <!-- 5. Custom CMS Solutions -->
                            <a href="{{ route('services.show', 'custom-cms-solutions') }}" class="group/item flex items-center justify-between px-3.5 py-2.5 rounded-xl hover:bg-white/5 transition-all">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-[#142B35] border border-white/5 flex items-center justify-center text-brand-limeGreen group-hover/item:border-brand-limeGreen/40 transition-colors shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                                    </div>
                                    <div>
                                        <p class="text-[13px] font-semibold text-white whitespace-nowrap group-hover/item:text-brand-limeGreen transition-colors">Custom CMS Solutions</p>
                                        <p class="text-[11px] text-gray-400 whitespace-nowrap">Tailored Laravel CMS</p>
                                    </div>
                                </div>
                                <svg class="w-3.5 h-3.5 text-white/30 group-hover/item:text-brand-limeGreen group-hover/item:translate-x-0.5 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <a href="{{ $navIndustriesHref }}" class="hover:text-white transition-colors {{ request()->routeIs('industries.*') ? 'text-white font-semibold' : '' }}">Industries</a>
            <a href="{{ route('portfolio.index') }}" class="hover:text-white transition-colors {{ request()->routeIs('portfolio.*') ? 'text-white font-semibold' : '' }}">Case Studies</a>
            <a href="{{ route('blog.index') }}" class="hover:text-white transition-colors {{ request()->routeIs('blog.*') ? 'text-white font-semibold' : '' }}">Insights</a>
            <a href="{{ $navContactHref }}" class="hover:text-white transition-colors {{ request()->routeIs('contact.*') ? 'text-white font-semibold' : '' }}">Contact</a>
        </nav>

        <!-- CTA -->
        <div class="hidden lg:flex items-center">
            <a href="{{ $navContactHref }}" class="bg-[#198f84] hover:bg-[#157a71] text-white text-[13px] font-semibold pl-5 pr-2 py-2 rounded-full transition-all duration-300 flex items-center gap-3 group shadow-md hover:shadow-brand-growthGreen/20">
                Get Started
                <div class="bg-[#2ebcb0] w-7 h-7 rounded-full flex items-center justify-center">
                    <svg class="w-3.5 h-3.5 transform group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                </div>
            </a>
        </div>

        <!-- Mobile Toggle Button (Tap-friendly 44x44px target) -->
        <button id="mobile-menu-btn" type="button" class="lg:hidden w-11 h-11 rounded-xl bg-white/5 border border-white/10 hover:bg-white/10 active:scale-95 flex items-center justify-center text-white transition-all focus:outline-none focus:ring-2 focus:ring-[#1c988c]" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="mobile-drawer">
            <svg id="hamburger-icon" class="w-6 h-6 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
    </div>
</header>

<!-- ==========================================
     MOBILE DRAWER & BACKDROP OVERLAY
=========================================== -->
<!-- Backdrop Overlay -->
<div id="mobile-backdrop" class="fixed inset-0 bg-black/75 backdrop-blur-sm z-50 opacity-0 pointer-events-none transition-opacity duration-300 lg:hidden" aria-hidden="true"></div>

<!-- Slide-Over Drawer Container -->
<aside id="mobile-drawer" class="fixed top-0 right-0 bottom-0 w-full max-w-[340px] bg-[#07191D] border-l border-white/10 z-50 transform translate-x-full invisible pointer-events-none transition-transform duration-300 ease-out flex flex-col justify-between shadow-2xl overflow-y-auto no-scrollbar lg:hidden" aria-label="Mobile Navigation Drawer">
    
    <!-- Drawer Header -->
    <div class="p-6 border-b border-white/10 flex items-center justify-between">
        <a href="{{ route('home') }}" class="inline-flex items-center" aria-label="Rise O Solution Home">
            <img src="{{ asset('assets/images/logo.png') }}" alt="Rise O Solution" class="h-9 w-auto object-contain">
        </a>
        <button id="mobile-drawer-close" type="button" class="w-10 h-10 rounded-xl bg-white/5 border border-white/10 hover:bg-white/10 active:scale-95 flex items-center justify-center text-gray-400 hover:text-white transition-all focus:outline-none" aria-label="Close menu">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <!-- Drawer Navigation Links -->
    <div class="px-5 py-6 flex-1 flex flex-col gap-1.5 text-[15px] font-medium text-white/80 overflow-y-auto">
        
        <!-- Home Link -->
        <a href="{{ route('home') }}" class="mobile-nav-link flex items-center justify-between px-4 py-3 rounded-xl transition-colors {{ request()->routeIs('home') ? 'bg-white/10 text-white font-bold' : 'hover:bg-white/5 hover:text-white' }}">
            <span>Home</span>
            <svg class="w-4 h-4 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>

        <!-- About Link -->
        <a href="{{ $navAboutHref }}" class="mobile-nav-link flex items-center justify-between px-4 py-3 rounded-xl transition-colors {{ request()->routeIs('about') ? 'bg-white/10 text-white font-bold' : 'hover:bg-white/5 hover:text-white' }}">
            <span>About Us</span>
            <svg class="w-4 h-4 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>

        <!-- Services Accordion Item -->
        <div class="flex flex-col">
            <div class="flex items-center justify-between rounded-xl transition-colors {{ request()->routeIs('services.*') ? 'bg-white/10 text-white font-bold' : 'hover:bg-white/5 hover:text-white' }}">
                <a href="{{ $navServicesHref }}" class="mobile-nav-link flex-1 flex items-center gap-2 px-4 py-3 text-left">
                    <span>Services</span>
                    <span class="text-[10px] uppercase font-bold tracking-wider px-2 py-0.5 rounded-full bg-[#1c988c]/20 text-brand-limeGreen">5 Specializations</span>
                </a>
                <button id="mobile-services-accordion-btn" type="button" class="px-4 py-3 text-white/50 hover:text-white transition-colors focus:outline-none" aria-expanded="false" aria-label="Toggle Services submenu">
                    <svg id="mobile-services-chevron" class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
            </div>

            <!-- Services Sub-menu -->
            <div id="mobile-services-menu" class="hidden flex-col pl-4 pr-1 py-1 space-y-1 border-l-2 border-[#1c988c]/40 ml-4 mt-1">
                <a href="{{ route('services.show', 'branding-and-identity') }}" class="mobile-nav-link block px-3 py-2 rounded-lg text-xs text-white/70 hover:text-white hover:bg-white/5 transition-colors">
                    Branding &amp; Identity
                </a>
                <a href="{{ route('services.show', 'technical-seo-b2b') }}" class="mobile-nav-link block px-3 py-2 rounded-lg text-xs text-white/70 hover:text-white hover:bg-white/5 transition-colors">
                    Technical B2B SEO
                </a>
                <a href="{{ route('services.show', 'digital-marketing') }}" class="mobile-nav-link block px-3 py-2 rounded-lg text-xs text-white/70 hover:text-white hover:bg-white/5 transition-colors">
                    Digital Marketing
                </a>
                <a href="{{ route('services.show', 'corporate-website-development') }}" class="mobile-nav-link block px-3 py-2 rounded-lg text-xs text-white/70 hover:text-white hover:bg-white/5 transition-colors">
                    Website Design &amp; Dev
                </a>
                <a href="{{ route('services.show', 'custom-cms-solutions') }}" class="mobile-nav-link block px-3 py-2 rounded-lg text-xs text-white/70 hover:text-white hover:bg-white/5 transition-colors">
                    Custom CMS Solutions
                </a>
            </div>
        </div>

        <!-- Industries Link -->
        <a href="{{ $navIndustriesHref }}" class="mobile-nav-link flex items-center justify-between px-4 py-3 rounded-xl transition-colors {{ request()->routeIs('industries.*') ? 'bg-white/10 text-white font-bold' : 'hover:bg-white/5 hover:text-white' }}">
            <span>Industries We Serve</span>
            <svg class="w-4 h-4 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>

        <!-- Case Studies Link -->
        <a href="{{ route('portfolio.index') }}" class="mobile-nav-link flex items-center justify-between px-4 py-3 rounded-xl transition-colors {{ request()->routeIs('portfolio.*') ? 'bg-white/10 text-white font-bold' : 'hover:bg-white/5 hover:text-white' }}">
            <span>Case Studies</span>
            <svg class="w-4 h-4 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>

        <!-- Insights & Blog Link -->
        <a href="{{ route('blog.index') }}" class="mobile-nav-link flex items-center justify-between px-4 py-3 rounded-xl transition-colors {{ request()->routeIs('blog.*') ? 'bg-white/10 text-white font-bold' : 'hover:bg-white/5 hover:text-white' }}">
            <span>Insights &amp; Blog</span>
            <svg class="w-4 h-4 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>

        <!-- Contact Link -->
        <a href="{{ $navContactHref }}" class="mobile-nav-link flex items-center justify-between px-4 py-3 rounded-xl transition-colors {{ request()->routeIs('contact.*') ? 'bg-white/10 text-white font-bold' : 'hover:bg-white/5 hover:text-white' }}">
            <span>Contact Us</span>
            <svg class="w-4 h-4 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
    </div>

    <!-- Drawer Footer & CTA -->
    <div class="p-5 border-t border-white/10 bg-[#051316] space-y-4">
        <!-- CTA Button -->
        <a href="{{ route('contact.index') }}" class="mobile-nav-link w-full bg-[#198f84] hover:bg-[#157a71] text-white text-center py-3.5 px-4 rounded-full font-bold text-sm transition-all flex items-center justify-center gap-2 shadow-lg shadow-[#198f84]/20">
            <span>Get A Free Growth Consultation</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
        </a>

        <!-- Quick Contacts -->
        <div class="pt-2 text-xs text-white/60 space-y-2">
            <div class="flex items-center gap-2.5">
                <svg class="w-4 h-4 text-brand-limeGreen shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                <a href="tel:+919773124586" class="hover:text-white transition-colors">+91-97731 24586</a>
            </div>
            <div class="flex items-center gap-2.5">
                <svg class="w-4 h-4 text-brand-limeGreen shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                <a href="mailto:riseosolution@gmail.com" class="hover:text-white transition-colors">riseosolution@gmail.com</a>
            </div>
        </div>
    </div>
</aside>
