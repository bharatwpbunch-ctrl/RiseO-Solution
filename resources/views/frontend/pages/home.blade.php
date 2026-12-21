@extends('layouts.frontend')

@section('content')
@if($homeSections['hero'] ?? true)
<!-- ==========================================
     SECTION 01 — HERO (Exact Match)
=========================================== -->
<section class="relative w-full max-w-full min-h-[100svh] md:min-h-screen bg-[#070b0c] flex flex-col justify-center md:justify-start pt-20 xs:pt-24 sm:pt-28 md:pt-32 pb-12 xs:pb-14 sm:pb-16 md:pb-20 overflow-hidden z-10" style="min-height: 100vh; min-height: 100svh;">
    
    <!-- Desktop Hero Background (Original 100% Exact Artwork & Gradient Match) -->
    <div class="hidden md:block absolute inset-0 pointer-events-none -z-10">
        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat" style="background-image: url('{{ asset('assets/images/hero-bg.jpg') }}');"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-[#070b0c]/50 via-transparent to-[#070b0c]/90"></div>
    </div>

    <!-- Mobile-Only Hero Background (Full-Height Cohesive Glow Across Top & Bottom) -->
    <div class="md:hidden absolute inset-0 pointer-events-none -z-10 overflow-hidden">
        <!-- Full-height background artwork covering 100% of mobile section height -->
        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat opacity-85" style="background-image: url('{{ asset('assets/images/hero-bg.jpg') }}');"></div>
        
        <!-- Full-height ambient aura covering both top and bottom halves evenly -->
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_120%_90%_at_50%_50%,rgba(28,152,140,0.32)_0%,rgba(7,63,64,0.2)_55%,transparent_90%)]"></div>

        <!-- Upper ambient glow behind headline -->
        <div class="absolute top-[22%] left-1/2 -translate-x-1/2 -translate-y-1/2 w-[340px] h-[300px] bg-[#1c988c]/30 rounded-full blur-[65px]"></div>
        
        <!-- Lower ambient glow behind CTA and Partner Strip (illuminates the bottom half) -->
        <div class="absolute bottom-[10%] left-1/2 -translate-x-1/2 w-[360px] h-[320px] bg-[#248c36]/28 rounded-full blur-[70px]"></div>
        
        <!-- Soft corner accent glows -->
        <div class="absolute top-0 right-0 w-52 h-52 bg-[#1c988c]/20 rounded-full blur-[60px]"></div>
        <div class="absolute bottom-0 left-0 w-60 h-60 bg-[#1c988c]/20 rounded-full blur-[65px]"></div>
        <div class="absolute bottom-0 right-0 w-60 h-60 bg-[#248c36]/20 rounded-full blur-[65px]"></div>

        <!-- Gentle top & bottom vignette -->
        <div class="absolute inset-0 bg-gradient-to-b from-[#070b0c]/30 via-transparent to-[#070b0c]/70"></div>
    </div>

    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 w-full max-w-full relative z-20 flex flex-col items-center my-auto md:my-0 mt-1 sm:mt-6 md:mt-12">
        
        <!-- Growth Partner Badge -->
        <div class="inline-flex items-center gap-2 bg-[#111718]/90 border border-white/10 rounded-full px-4 py-1.5 mb-5 sm:mb-8 shadow-sm">
            <span class="w-2 h-2 rounded-full bg-brand-limeGreen animate-pulse"></span>
            <span class="text-brand-limeGreen font-semibold text-[12px] sm:text-[13px]">Your Growth Partner</span>
            <span class="text-white/30 text-xs">|</span>
            <span class="text-gray-300 font-medium text-[12px] sm:text-[13px]">Digital Excellence</span>
        </div>
        
        <!-- Headline Area with Floating Tags -->
        <div class="relative max-w-4xl mx-auto text-center mb-5 sm:mb-8">
            
            <!-- Left Floating Tag (Hidden on mobile < sm to eliminate horizontal overflow) -->
            <div class="hidden sm:flex absolute -left-6 md:-left-20 lg:-left-24 top-0 rotate-[-8deg] items-center gap-1.5 select-none pointer-events-none z-20">
                <div class="border border-[#e67026]/50 bg-[#161a1b]/90 backdrop-blur-sm text-[#e67026] text-[10px] md:text-[11px] font-bold px-3 py-1.5 rounded-full whitespace-nowrap shadow-[0_0_15px_rgba(230,112,38,0.2)]">
                    Marketing Expert
                </div>
                <svg class="w-4 h-4 text-[#e67026] fill-current drop-shadow-[0_2px_8px_rgba(230,112,38,0.5)] transform -scale-x-100" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M4 2l12 12-4.5 1 3.5 7-3 1.5-3.5-7L4 18V2z"/>
                </svg>
            </div>

            <!-- Right Floating Tag (Hidden on mobile < sm to eliminate horizontal overflow) -->
            <div class="hidden sm:flex absolute -right-6 md:-right-16 lg:-right-20 top-4 rotate-[8deg] items-center gap-1.5 select-none pointer-events-none z-20">
                <svg class="w-4 h-4 text-[#d9b83b] fill-current drop-shadow-[0_2px_8px_rgba(217,184,59,0.5)]" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M4 2l12 12-4.5 1 3.5 7-3 1.5-3.5-7L4 18V2z"/>
                </svg>
                <div class="border border-[#d9b83b]/50 bg-[#161a1b]/90 backdrop-blur-sm text-[#d9b83b] text-[10px] md:text-[11px] font-bold px-3 py-1.5 rounded-full whitespace-nowrap shadow-[0_0_15px_rgba(217,184,59,0.2)]">
                    360° Digital Growth
                </div>
            </div>

            <h1 class="font-display text-[28px] xs:text-[32px] sm:text-[44px] md:text-[54px] lg:text-[64px] font-bold text-white leading-[1.2] sm:leading-[1.15] tracking-tight">
                Drive Smart Revenue<br class="hidden sm:inline"> Growth for Your Business<br class="hidden sm:inline"> with <span class="text-gradient">Rise O Solution</span>
            </h1>
        </div>
        
        <p class="text-[14px] sm:text-[15px] md:text-[17px] text-gray-300 max-w-2xl mx-auto text-center leading-relaxed mb-5 sm:mb-8 md:mb-10 px-2">
            From strategic marketing to powerful digital experiences, we help ambitious businesses attract customers, build authority and turn opportunities into measurable growth.
        </p>
        
        <!-- CTA Buttons -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-3 mb-5 sm:mb-10 md:mb-16 w-full sm:w-auto px-4 sm:px-0">
            <a href="{{ route('contact.index') }}" class="w-full sm:w-auto bg-white hover:bg-gray-100 text-black text-[14px] font-bold px-8 py-3.5 rounded-full text-center transition-colors shadow-lg shadow-white/10">
                Get A Free Growth Consultation
            </a>
            <a href="{{ route('contact.index') }}" aria-label="Contact Us" class="hidden sm:flex bg-white hover:bg-gray-100 text-black w-12 h-12 rounded-full items-center justify-center transition-colors shadow-lg shadow-white/10">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        <!-- Bento Grid / Cards Section (Desktop & Tablet only; hidden on mobile for clean hero art visibility) -->
        <div class="w-full max-w-[1050px] mx-auto grid grid-cols-1 md:grid-cols-12 gap-4">
            
            <!-- Left Card: Digital Marketing & Growth (Hidden on Mobile) -->
            <div class="hidden md:flex md:col-span-4 bg-[#101416] border border-white/5 rounded-[24px] sm:rounded-[28px] p-6 sm:p-8 flex-col justify-between min-h-[260px] md:h-[290px]">
                <div class="w-13 h-13 w-[52px] h-[52px] rounded-2xl bg-gradient-to-br from-[#182124] to-[#0e1719] flex items-center justify-center text-brand-limeGreen mb-5 shadow-lg border border-brand-growthGreen/40">
                    <!-- Icon: Trending Up -->
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.3" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                </div>
                <div>
                    <h3 class="text-white text-[22px] sm:text-[24px] font-extrabold leading-[1.2] mb-3">Digital Marketing &amp;<br>Growth</h3>
                    <p class="text-brand-limeGreen text-[14px] sm:text-[15px] font-bold mb-1.5 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-brand-limeGreen animate-pulse"></span>
                        <span>Strategy &amp; Execution</span>
                    </p>
                    <p class="text-gray-300 text-[13px] leading-relaxed font-medium">SEO, Paid Ads, Social Media &amp; Lead Generation</p>
                </div>
            </div>

            <!-- Middle Column: Metrics (Hidden on Mobile) -->
            <div class="hidden md:grid md:col-span-4 grid-cols-1 sm:grid-cols-2 md:grid-cols-1 md:grid-rows-2 gap-4 min-h-[260px] md:h-[290px]">
                <!-- Top Metric -->
                <div class="bg-[#101416] border border-white/5 rounded-[24px] sm:rounded-[28px] flex flex-col items-center justify-center p-6">
                    <h4 class="text-white text-[32px] font-bold leading-none mb-1">150+</h4>
                    <p class="text-gray-400 text-[13px] mb-3">happy Client</p>
                    <div class="flex -space-x-3">
                        <img class="w-8 h-8 rounded-full border-[3px] border-[#101416] object-cover" src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=64&h=64&q=80" alt="User">
                        <div class="w-8 h-8 rounded-full border-[3px] border-[#101416] bg-[#e6b95b]"></div>
                        <img class="w-8 h-8 rounded-full border-[3px] border-[#101416] object-cover" src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?auto=format&fit=crop&w=64&h=64&q=80" alt="User">
                    </div>
                </div>
                <!-- Bottom Metric -->
                <div class="bg-[#101416] border border-white/5 rounded-[24px] sm:rounded-[28px] flex flex-col items-center justify-center p-6">
                    <h4 class="text-white text-[32px] font-bold leading-none mb-3">500+</h4>
                    <div class="border border-[#1c988c]/40 rounded px-3 py-1.5">
                        <span class="text-[#1c988c] text-[11px] uppercase tracking-wider font-semibold">[ Projects ]</span>
                    </div>
                </div>
            </div>

            <!-- Right Card: Graphic Interface (Hidden on Mobile) -->
            <div class="hidden md:flex md:col-span-4 bg-[#101416] border border-white/5 rounded-[24px] sm:rounded-[28px] p-6 sm:p-8 min-h-[260px] md:h-[290px] overflow-hidden relative flex-col">
                <div class="relative z-10 mb-6">
                    <h3 class="text-white text-[19px] sm:text-[21px] font-extrabold mb-2 leading-[1.25] tracking-tight">Your Business. Our Digital Strategy.</h3>
                    <p class="text-gray-300 text-[13px] sm:text-[13.5px] leading-relaxed max-w-[270px] font-medium">Every touchpoint is an opportunity to grow your brand.</p>
                </div>
                
                <!-- Abstract Graphical Elements -->
                <div class="absolute bottom-[-10px] right-[-10px] w-[240px] h-[180px]">
                    <!-- Glowing Center -->
                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-14 h-14 bg-[#1c988c] rounded-full shadow-[0_0_30px_rgba(28,152,140,0.6)] flex items-center justify-center z-10">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                    </div>
                    
                    <!-- Marketing Pill -->
                    <div class="absolute top-[20px] left-[10px] bg-[#1a2024] rounded-full px-4 py-1.5 flex items-center gap-2 transform -rotate-[35deg] border border-white/5">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-400"></span>
                        <span class="text-gray-300 text-[10px] font-semibold">Marketing</span>
                    </div>
                    
                    <!-- Advertise Pill -->
                    <div class="absolute top-[10px] right-[20px] rounded-full px-4 py-1.5 flex items-center gap-2 transform rotate-[15deg] border border-[#1c988c]">
                        <span class="text-[#1c988c] text-[10px] font-semibold">Advertise</span>
                    </div>

                    <!-- Organic Pill -->
                    <div class="absolute bottom-[25px] left-[30px] bg-[#1a2024] rounded-full px-4 py-1.5 flex items-center gap-2 transform rotate-[75deg] border border-white/5">
                        <span class="w-1.5 h-1.5 rounded-full bg-green-400"></span>
                        <span class="text-gray-300 text-[10px] font-semibold">Organic</span>
                    </div>

                    <!-- Brand Development Pill -->
                    <div class="absolute bottom-[20px] right-[10px] bg-[#162124] rounded-full px-4 py-2 flex items-center gap-2 transform rotate-[20deg] border border-brand-growthGreen/60 shadow-xl">
                        <span class="w-2 h-2 rounded-full bg-brand-limeGreen"></span>
                        <span class="text-brand-limeGreen text-[11px] sm:text-[12px] font-bold tracking-tight">Brand Development</span>
                    </div>
                </div>
            </div>

            <!-- Bottom Capabilities Strip -->
            <div class="w-full md:col-span-12 bg-[#101416]/95 backdrop-blur-xl border border-white/10 rounded-[20px] sm:rounded-[24px] py-4 sm:py-5 px-4 sm:px-8 flex flex-wrap justify-center md:justify-around items-center gap-5 sm:gap-8 mt-1 sm:mt-2 shadow-xl shadow-black/50">
                
                <!-- Performance Marketing -->
                <div class="flex items-center gap-3.5">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#248c36] to-[#1c988c] flex items-center justify-center text-white shrink-0 shadow-[0_0_18px_rgba(36,140,54,0.7)] ring-1 ring-white/30">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <span class="text-white font-bold text-[14px] sm:text-[15px] tracking-tight">Performance Marketing</span>
                </div>

                <!-- Search & Display Advertising -->
                <div class="flex items-center gap-3.5">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#2583b7] to-[#106292] flex items-center justify-center text-white shrink-0 shadow-[0_0_18px_rgba(37,131,183,0.7)] ring-1 ring-white/30">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <span class="text-white font-bold text-[14px] sm:text-[15px] tracking-tight">Search &amp; Display Advertising</span>
                </div>

                <!-- Audience & Search Growth -->
                <div class="flex items-center gap-3.5">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#10b981] to-[#047857] flex items-center justify-center text-white shrink-0 shadow-[0_0_18px_rgba(16,185,129,0.7)] ring-1 ring-white/30">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    </div>
                    <span class="text-white font-bold text-[14px] sm:text-[15px] tracking-tight">Audience &amp; Search Growth</span>
                </div>

            </div>
        </div>

    </div>
</section>
@endif


@if($homeSections['about'] ?? true)
<!-- ==========================================
     SECTION 03 — ABOUT RISE O SOLUTION
=========================================== -->
<section id="about" class="py-24 bg-brand-offWhite relative overflow-hidden w-full max-w-full">
    <div class="max-w-container mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            
            <div>
                <h2 class="font-display font-extrabold text-[34px] sm:text-[40px] md:text-[46px] text-brand-midnightNavy leading-[1.15] mb-6">
                    Helping Businesses Rise<br class="hidden sm:inline"> in the Digital World.
                </h2>
                
                <p class="text-[16px] sm:text-[17px] text-brand-slateGrey mb-4 leading-relaxed">
                    Most agencies start with a channel: <strong class="font-semibold text-brand-midnightNavy">“Let’s run ads.”</strong> We start by asking <strong class="font-semibold italic text-brand-midnightNavy">“what does your business need to achieve in next 12 months?”</strong>
                </p>

                <p class="text-[15px] sm:text-[16px] text-brand-slateGrey mb-6 leading-relaxed">
                    For an industrial or B2B business it’s rarely “more clicks” you want. You want better quality leads, shorter sales cycles, and greater confidence from distributors or to become known within a new market. All of our decisions around branding, SEO, content, paid media and website development are based on this.
                </p>

                <ul class="space-y-3.5 mb-8">
                    <li class="flex items-start gap-3">
                        <div class="mt-1 w-6 h-6 rounded-full bg-brand-growthGreen/10 flex items-center justify-center text-brand-growthGreen shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span class="text-brand-midnightNavy font-medium text-[15px] sm:text-[16px]">Goal orientated.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="mt-1 w-6 h-6 rounded-full bg-brand-growthGreen/10 flex items-center justify-center text-brand-growthGreen shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span class="text-brand-midnightNavy font-medium text-[15px] sm:text-[16px]">Deep knowledge of long B2B sales cycles and technical products.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="mt-1 w-6 h-6 rounded-full bg-brand-growthGreen/10 flex items-center justify-center text-brand-growthGreen shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span class="text-brand-midnightNavy font-medium text-[15px] sm:text-[16px]">Single team to manage your brand, search, paid media and website.</span>
                    </li>
                </ul>

                <a href="{{ ($isLandingOnly ?? false) ? '#contact' : route('about') }}" class="inline-flex items-center gap-2 font-display font-bold text-[16px] text-brand-deepTeal hover:text-brand-growthGreen transition-colors group">
                    Learn More About Us
                    <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>

            <!-- Visual Composition -->
            <div class="relative group">
                <!-- Ambient Glow behind visual -->
                <div class="absolute -top-10 -right-10 w-72 h-72 bg-brand-growthGreen/15 rounded-full blur-[90px] pointer-events-none"></div>
                <div class="absolute -bottom-10 -left-10 w-72 h-72 bg-[#1c988c]/15 rounded-full blur-[90px] pointer-events-none"></div>
                
                <div class="relative rounded-[24px] overflow-hidden shadow-[0_25px_60px_-15px_rgba(7,63,64,0.25)] border border-brand-slateGrey/15 img-zoom-container bg-[#07191D]">
                    <img src="{{ asset('assets/images/about-growth-mockup.png') }}" alt="Google Search #1 B2B Manufacturing SEO Ranking" class="w-full h-auto object-cover img-zoom">
                </div>
            </div>

        </div>
    </div>
</section>
@endif


@if($homeSections['services'] ?? true)
<!-- ==========================================
     SECTION 04 — OUR SERVICES
=========================================== -->
<section id="services" class="py-24 bg-white relative overflow-hidden w-full max-w-full">
    <div class="max-w-[1150px] mx-auto px-6">
        <div class="text-center max-w-4xl mx-auto mb-16">
            <h2 class="font-display font-extrabold text-[32px] sm:text-[38px] md:text-[44px] text-[#1a2b33] leading-tight mb-4 text-balance [text-wrap:balance]">Everything Your Business Needs to Grow.</h2>
            <p class="text-[16px] text-gray-500 leading-relaxed max-w-2xl mx-auto">From building a recognizable brand to driving digital visibility, we deliver integrated solutions that support your business at every stage.</p>
        </div>

        <!-- Tabs Interactive Container -->
        <div class="bg-[#48726A] rounded-[20px] p-3 sm:p-4 flex flex-col md:flex-row gap-3 sm:gap-4">
            
            <!-- Left Column: Tab Navigation (Horizontal swipeable pills on mobile, vertical stack on desktop) -->
            <div class="flex flex-row md:flex-col overflow-x-auto no-scrollbar gap-2 sm:gap-3 w-full md:w-[320px] shrink-0 pb-1 md:pb-0">
                @foreach($services as $index => $service)
                    <button type="button" class="service-tab-btn {{ $loop->first ? 'bg-[#17312D] text-white' : 'bg-white text-[#1a2b33]' }} shrink-0 md:shrink md:w-full text-left rounded-xl px-4 py-3 sm:px-5 sm:py-4 flex items-center gap-2.5 sm:gap-3 font-semibold text-xs sm:text-sm md:text-base whitespace-nowrap md:whitespace-normal transition-colors shadow-sm" data-target="tab-{{ $loop->iteration }}">
                        <svg class="w-4 sm:w-5 h-4 sm:h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            {!! $service->icon_svg ?? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>' !!}
                        </svg>
                        <span>{{ $service->title }}</span>
                    </button>
                @endforeach
            </div>

            <!-- Right Column: Tab Content Area -->
            <div class="bg-white rounded-[16px] flex-1 p-6 sm:p-8 md:p-12 relative min-h-[300px] md:min-h-[380px] shadow-sm">
                @foreach($services as $index => $service)
                    <div id="tab-{{ $loop->iteration }}" class="service-content {{ $loop->first ? 'block' : 'hidden' }} animate-[fadeIn_0.3s_ease-out]">
                        <div class="flex justify-between items-start mb-4 sm:mb-6">
                            <h3 class="font-display text-[22px] sm:text-[28px] md:text-[32px] font-bold text-[#1a2b33]">{{ $service->title }}</h3>
                            <span class="text-[11px] sm:text-[12px] font-bold text-gray-300 uppercase tracking-widest mt-1 sm:mt-2 hidden sm:block">{{ $service->badge_text ?? ('Service 0' . $loop->iteration) }}</span>
                        </div>
                        <p class="text-gray-500 mb-6 sm:mb-8 max-w-2xl text-[14px] sm:text-[15px] leading-relaxed">{{ $service->excerpt }}</p>
                        @if(!empty($service->features))
                            <div class="flex flex-wrap gap-2 sm:gap-2.5 mb-8 sm:mb-12">
                                @foreach($service->features as $feature)
                                    <span class="border border-gray-200 text-gray-600 text-[11px] sm:text-[12px] font-medium px-3 sm:px-4 py-1.5 sm:py-2 rounded-md">{{ $feature }}</span>
                                @endforeach
                            </div>
                        @endif
                        <a href="{{ route('services.show', $service->slug) }}" class="inline-flex items-center gap-2 text-[#087F75] font-semibold text-[14px] sm:text-[15px] hover:text-[#065c55] transition-colors">
                            Explore Service <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mt-16 text-center">
            <p class="text-[#1a2b33] font-bold text-[17px] mb-4">Have a Project in Mind? Let's Discuss.</p>
            <a href="{{ route('contact.index') }}" class="inline-block bg-[#1C2C35] hover:bg-[#132128] text-white font-medium px-8 py-3.5 rounded-full transition-colors">Contact Our Team</a>
        </div>
    </div>
</section>
@endif


@if($homeSections['industries'] ?? true)
<!-- ==========================================
     SECTION 05 — INDUSTRIES WE EMPOWER
=========================================== -->
<section id="industries" class="py-24 bg-gradient-to-b from-[#0c242a] via-[#081e23] to-[#07191d] relative overflow-hidden z-10 border-t border-white/10 w-full max-w-full">
    <!-- Atmospheric Ambient Glows & Subtle Grid -->
    <div class="absolute inset-0 bg-grid-pattern opacity-30 pointer-events-none -z-10"></div>
    <div class="absolute top-0 right-[-10%] w-[700px] h-[700px] bg-[radial-gradient(circle_at_center,rgba(28,152,140,0.22)_0%,transparent_65%)] pointer-events-none -z-10"></div>
    <div class="absolute bottom-[-10%] left-[-10%] w-[650px] h-[650px] bg-[radial-gradient(circle_at_center,rgba(36,140,54,0.22)_0%,transparent_65%)] pointer-events-none -z-10"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[850px] h-[500px] bg-[radial-gradient(ellipse_at_center,rgba(7,63,64,0.35)_0%,transparent_70%)] pointer-events-none -z-10"></div>

    <div class="max-w-[1150px] mx-auto px-6 relative z-20">
        
        <!-- Section Header -->
        <div class="text-center max-w-3xl mx-auto mb-16">
            <div class="inline-flex items-center gap-2.5 border border-brand-growthGreen/40 bg-brand-growthGreen/15 backdrop-blur-md rounded-full px-4 py-1.5 mb-5 shadow-[0_0_25px_rgba(36,140,54,0.25)]">
                <span class="w-2 h-2 rounded-full bg-brand-limeGreen animate-pulse"></span>
                <span class="text-brand-limeGreen text-[11px] font-bold tracking-wider uppercase">Industries We Empower</span>
            </div>
            <h2 class="font-display font-extrabold text-[34px] sm:text-[42px] md:text-[48px] text-white leading-tight mb-4 tracking-tight [text-wrap:balance]">
                Digital Growth for the Industries That Build India.
            </h2>
            <p class="text-[16px] text-gray-200 leading-relaxed max-w-2xl mx-auto">
                We engineer specialized digital infrastructure for engineering, manufacturing, and industrial enterprises with complex products and long sales cycles.
            </p>
        </div>

        <!-- Bento Grid Layout: 2 Rows with Perfect Symmetry -->
        <div class="space-y-4">
            
            <!-- Top Row: Flagship Hero (7 cols) + Capex Duo (5 cols) -->
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                
                <!-- Flagship Card: Manufacturing & Heavy Industrial (7 cols) -->
                <a href="{{ route('industries.show', 'manufacturing-industrial') }}" class="md:col-span-7 bg-[#0d282e]/90 border border-white/15 hover:border-brand-limeGreen/60 rounded-[28px] overflow-hidden relative group cursor-pointer h-[460px] img-zoom-container flex flex-col justify-between p-8 md:p-10 transition-all duration-500 shadow-[0_20px_50px_rgba(0,0,0,0.35)] hover:shadow-[0_25px_60px_rgba(28,152,140,0.3)] ring-1 ring-white/10">
                    <img src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1200&q=80" alt="Manufacturing &amp; Industrial" class="absolute inset-0 w-full h-full object-cover img-zoom opacity-70 group-hover:opacity-85 transition-all duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#07191D]/95 via-[#07191D]/55 to-transparent"></div>

                    <!-- Top Bar inside Card -->
                    <div class="relative z-10 flex justify-between items-start">
                        <div class="inline-flex items-center gap-2 border border-brand-growthGreen/50 bg-[#07191D]/90 backdrop-blur-md text-brand-limeGreen text-[11px] font-bold px-3.5 py-1.5 rounded-full shadow-md">
                            <span class="w-1.5 h-1.5 rounded-full bg-brand-limeGreen"></span>
                            PRIMARY FOCUS
                        </div>
                        <div class="w-11 h-11 rounded-full bg-white/15 backdrop-blur-md border border-white/25 flex items-center justify-center text-white group-hover:bg-brand-growthGreen group-hover:border-brand-growthGreen transition-all duration-300 shadow-lg group-hover:scale-105">
                            <svg class="w-5 h-5 transform -rotate-45 group-hover:rotate-0 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </div>
                    </div>

                    <!-- Bottom Content inside Card -->
                    <div class="relative z-10">
                        <h3 class="font-display font-bold text-[30px] md:text-[38px] text-white mb-3 leading-tight tracking-tight drop-shadow-sm">
                            Manufacturing &amp; Heavy Industrial
                        </h3>
                        <p class="text-gray-200 text-[15px] max-w-lg leading-relaxed mb-5">
                            Driving brand authority, technical SEO, and high-value RFQ buyer inquiries for India's leading manufacturers and OEM exporters.
                        </p>
                        
                        <!-- Capability Badges -->
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-[11px] font-medium text-white bg-white/15 backdrop-blur-md px-3.5 py-1 rounded-full border border-white/20 shadow-sm">CNC Machining</span>
                            <span class="text-[11px] font-medium text-white bg-white/15 backdrop-blur-md px-3.5 py-1 rounded-full border border-white/20 shadow-sm">Fabrication</span>
                            <span class="text-[11px] font-medium text-white bg-white/15 backdrop-blur-md px-3.5 py-1 rounded-full border border-white/20 shadow-sm">Capital Goods</span>
                        </div>
                    </div>
                </a>

                <!-- Right Column Duo (5 cols, 2 cards perfectly matched to 460px) -->
                <div class="md:col-span-5 flex flex-col gap-4 h-auto md:h-[460px]">
                    
                    <!-- Card 2: Engineering & Machinery -->
                    <a href="{{ route('industries.show', 'engineering-machinery') }}" class="flex-1 bg-[#0d282e]/90 border border-white/15 hover:border-brand-limeGreen/60 rounded-[28px] overflow-hidden relative group cursor-pointer img-zoom-container flex flex-col justify-between p-7 transition-all duration-500 shadow-md hover:shadow-[0_15px_35px_rgba(28,152,140,0.25)] ring-1 ring-white/10">
                        <img src="https://images.unsplash.com/photo-1581092580497-e0d23cbdf1dc?auto=format&fit=crop&w=800&q=80" alt="Engineering &amp; Machinery" class="absolute inset-0 w-full h-full object-cover img-zoom opacity-65 group-hover:opacity-80 transition-all duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#07191D]/95 via-[#07191D]/55 to-transparent"></div>

                        <div class="relative z-10 flex justify-between items-start">
                            <span class="border border-white/20 bg-[#07191D]/85 backdrop-blur-md text-gray-200 text-[10px] font-bold tracking-wider px-3 py-1 rounded-full uppercase shadow-sm">
                                Capex &amp; Machinery
                            </span>
                            <div class="w-9 h-9 rounded-full bg-white/15 backdrop-blur-md border border-white/25 flex items-center justify-center text-white group-hover:bg-brand-growthGreen group-hover:border-brand-growthGreen transition-all duration-300">
                                <svg class="w-4 h-4 transform -rotate-45 group-hover:rotate-0 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </div>
                        </div>

                        <div class="relative z-10">
                            <h3 class="font-display font-bold text-[22px] text-white mb-1.5 leading-snug">
                                Engineering &amp; Machinery
                            </h3>
                            <p class="text-gray-200 text-[13px] leading-relaxed mb-3">
                                Technical specifications, 3D interactive catalogs, and buyer acquisition for equipment makers.
                            </p>
                            <span class="inline-flex items-center gap-1.5 text-brand-limeGreen text-[12px] font-bold group-hover:gap-2.5 transition-all">
                                Explore Industry <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </span>
                        </div>
                    </a>

                    <!-- Card 3: Chemical & Pharmaceuticals -->
                    <a href="{{ route('industries.show', 'chemical-pharma') }}" class="flex-1 bg-[#0d282e]/90 border border-white/15 hover:border-brand-limeGreen/60 rounded-[28px] overflow-hidden relative group cursor-pointer img-zoom-container flex flex-col justify-between p-7 transition-all duration-500 shadow-md hover:shadow-[0_15px_35px_rgba(28,152,140,0.25)] ring-1 ring-white/10">
                        <img src="https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?auto=format&fit=crop&w=800&q=80" alt="Chemical &amp; Pharmaceuticals" class="absolute inset-0 w-full h-full object-cover img-zoom opacity-65 group-hover:opacity-80 transition-all duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#07191D]/95 via-[#07191D]/55 to-transparent"></div>

                        <div class="relative z-10 flex justify-between items-start">
                            <span class="border border-white/20 bg-[#07191D]/85 backdrop-blur-md text-gray-200 text-[10px] font-bold tracking-wider px-3 py-1 rounded-full uppercase shadow-sm">
                                Process Industries
                            </span>
                            <div class="w-9 h-9 rounded-full bg-white/15 backdrop-blur-md border border-white/25 flex items-center justify-center text-white group-hover:bg-brand-growthGreen group-hover:border-brand-growthGreen transition-all duration-300">
                                <svg class="w-4 h-4 transform -rotate-45 group-hover:rotate-0 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </div>
                        </div>

                        <div class="relative z-10">
                            <h3 class="font-display font-bold text-[22px] text-white mb-1.5 leading-snug">
                                Chemical &amp; Pharmaceuticals
                            </h3>
                            <p class="text-gray-200 text-[13px] leading-relaxed mb-3">
                                Global export compliance, technical data sheets (TDS/COA), and specialized chemical SEO.
                            </p>
                            <span class="inline-flex items-center gap-1.5 text-brand-limeGreen text-[12px] font-bold group-hover:gap-2.5 transition-all">
                                Explore Industry <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </span>
                        </div>
                    </a>

                </div>

            </div>

            <!-- Bottom Row: 3 Symmetrical Cards (Equal 4-4-4 Columns, 280px height) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                
                <!-- Card 4: Construction Materials & Infrastructure -->
                <a href="{{ route('industries.show', 'construction-materials') }}" class="bg-[#0d282e]/90 border border-white/15 hover:border-brand-limeGreen/60 rounded-[28px] overflow-hidden relative group cursor-pointer img-zoom-container flex flex-col justify-between p-7 h-[280px] transition-all duration-500 shadow-md hover:shadow-[0_15px_35px_rgba(28,152,140,0.25)] ring-1 ring-white/10">
                    <img src="https://images.unsplash.com/photo-1541888946425-d0fbb186f5f7?auto=format&fit=crop&w=800&q=80" alt="Construction Materials" class="absolute inset-0 w-full h-full object-cover img-zoom opacity-60 group-hover:opacity-75 transition-all duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#07191D]/95 via-[#07191D]/55 to-transparent"></div>

                    <div class="relative z-10 flex justify-between items-start">
                        <span class="border border-white/20 bg-[#07191D]/85 backdrop-blur-md text-gray-200 text-[10px] font-bold tracking-wider px-3 py-1 rounded-full uppercase shadow-sm">
                            Infrastructure
                        </span>
                        <div class="w-9 h-9 rounded-full bg-white/15 backdrop-blur-md border border-white/25 flex items-center justify-center text-white group-hover:bg-brand-growthGreen group-hover:border-brand-growthGreen transition-all duration-300">
                            <svg class="w-4 h-4 transform -rotate-45 group-hover:rotate-0 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </div>
                    </div>

                    <div class="relative z-10">
                        <h3 class="font-display font-bold text-[22px] text-white mb-1.5 leading-snug">
                            Construction &amp; Infrastructure
                        </h3>
                        <p class="text-gray-200 text-[13px] leading-relaxed mb-3">
                            Digital catalogs and dealer-locator networks for cement, steel, pipes, and precast infrastructure.
                        </p>
                        <span class="inline-flex items-center gap-1.5 text-brand-limeGreen text-[12px] font-bold group-hover:gap-2.5 transition-all">
                            Explore Industry <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </span>
                    </div>
                </a>

                <!-- Card 5: Automotive & Precision Components -->
                <a href="{{ route('industries.show', 'automotive-ancillaries') }}" class="bg-[#0d282e]/90 border border-white/15 hover:border-brand-limeGreen/60 rounded-[28px] overflow-hidden relative group cursor-pointer img-zoom-container flex flex-col justify-between p-7 h-[280px] transition-all duration-500 shadow-md hover:shadow-[0_15px_35px_rgba(28,152,140,0.25)] ring-1 ring-white/10">
                    <img src="https://images.unsplash.com/photo-1619642751034-765dfdf7c58e?auto=format&fit=crop&w=800&q=80" alt="Automotive Components" class="absolute inset-0 w-full h-full object-cover img-zoom opacity-60 group-hover:opacity-75 transition-all duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#07191D]/95 via-[#07191D]/55 to-transparent"></div>

                    <div class="relative z-10 flex justify-between items-start">
                        <span class="border border-white/20 bg-[#07191D]/85 backdrop-blur-md text-gray-200 text-[10px] font-bold tracking-wider px-3 py-1 rounded-full uppercase shadow-sm">
                            Automotive &amp; OEM
                        </span>
                        <div class="w-9 h-9 rounded-full bg-white/15 backdrop-blur-md border border-white/25 flex items-center justify-center text-white group-hover:bg-brand-growthGreen group-hover:border-brand-growthGreen transition-all duration-300">
                            <svg class="w-4 h-4 transform -rotate-45 group-hover:rotate-0 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </div>
                    </div>

                    <div class="relative z-10">
                        <h3 class="font-display font-bold text-[22px] text-white mb-1.5 leading-snug">
                            Automotive &amp; Ancillaries
                        </h3>
                        <p class="text-gray-200 text-[13px] leading-relaxed mb-3">
                            Tier-1/Tier-2 supplier positioning, OEM credibility, and international export catalogs.
                        </p>
                        <span class="inline-flex items-center gap-1.5 text-brand-limeGreen text-[12px] font-bold group-hover:gap-2.5 transition-all">
                            Explore Industry <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </span>
                    </div>
                </a>

                <!-- Card 6: Electrical & Industrial Automation -->
                <a href="{{ route('industries.show', 'electrical-automation') }}" class="bg-[#0d282e]/90 border border-white/15 hover:border-brand-limeGreen/60 rounded-[28px] overflow-hidden relative group cursor-pointer img-zoom-container flex flex-col justify-between p-7 h-[280px] transition-all duration-500 shadow-md hover:shadow-[0_15px_35px_rgba(28,152,140,0.25)] ring-1 ring-white/10">
                    <img src="https://images.unsplash.com/photo-1508873696983-2df5703bc20d?auto=format&fit=crop&w=800&q=80" alt="Electrical &amp; Automation" class="absolute inset-0 w-full h-full object-cover img-zoom opacity-60 group-hover:opacity-75 transition-all duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#07191D]/95 via-[#07191D]/55 to-transparent"></div>

                    <div class="relative z-10 flex justify-between items-start">
                        <span class="border border-white/20 bg-[#07191D]/85 backdrop-blur-md text-gray-200 text-[10px] font-bold tracking-wider px-3 py-1 rounded-full uppercase shadow-sm">
                            Power &amp; Automation
                        </span>
                        <div class="w-9 h-9 rounded-full bg-white/15 backdrop-blur-md border border-white/25 flex items-center justify-center text-white group-hover:bg-brand-growthGreen group-hover:border-brand-growthGreen transition-all duration-300">
                            <svg class="w-4 h-4 transform -rotate-45 group-hover:rotate-0 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </div>
                    </div>

                    <div class="relative z-10">
                        <h3 class="font-display font-bold text-[22px] text-white mb-1.5 leading-snug">
                            Electrical &amp; Automation
                        </h3>
                        <p class="text-gray-200 text-[13px] leading-relaxed mb-3">
                            High-intent lead generation for switchgears, PLC panels, robotics, and smart energy systems.
                        </p>
                        <span class="inline-flex items-center gap-1.5 text-brand-limeGreen text-[12px] font-bold group-hover:gap-2.5 transition-all">
                            Explore Industry <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </span>
                    </div>
                </a>

            </div>

        </div>

    </div>
</section>
@endif


@if($homeSections['process'] ?? true)
<!-- ==========================================
     SECTION 06 — WHY CHOOSE RISE O SOLUTION
=========================================== -->
<section class="py-24 bg-[#f8fafa] border-t border-brand-slateGrey/10 relative overflow-hidden w-full max-w-full">
    <div class="max-w-[1200px] mx-auto px-6">
        
        <div class="text-center max-w-3xl mx-auto mb-16">
            <!-- Eyebrow Tag -->
            <div class="inline-flex items-center gap-2 border border-[#1c988c]/30 bg-[#1c988c]/10 rounded-full px-4 py-1.5 mb-5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#087F75]"></span>
                <span class="text-[#087F75] text-[11px] font-bold tracking-wider uppercase">Why Choose Rise O Solution?</span>
            </div>
            <h2 class="font-display font-extrabold text-[36px] md:text-[46px] text-[#1a2b33] leading-tight mb-4 tracking-tight">More than Marketing.<br>A Strategic Partner in Your Growth.</h2>
            <p class="text-[16px] text-gray-500 leading-relaxed max-w-2xl mx-auto">We bring strategy, creativity and performance together to help grow your brand and engage your audience.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
            
            <!-- Feature 01 -->
            <div class="bg-white border border-gray-100 rounded-[24px] p-8 shadow-sm hover:shadow-xl hover:-translate-y-1.5 hover:border-[#1c988c]/30 transition-all duration-300 group cursor-default">
                <div class="w-14 h-14 rounded-[18px] bg-[#1c988c]/10 flex items-center justify-center text-[#1c988c] mb-6 group-hover:bg-[#1c988c] group-hover:text-white transition-colors duration-300 shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h4 class="font-display font-bold text-[22px] text-[#1a2b33] mb-3 leading-tight">Strategy-Led<br>Marketing</h4>
                <p class="text-[15px] text-gray-500 leading-relaxed">We ensure all your marketing efforts match your business goals, audience needs and market opportunities to give you a strategic plan for growth.</p>
            </div>
            
            <!-- Feature 02 -->
            <div class="bg-white border border-gray-100 rounded-[24px] p-8 shadow-sm hover:shadow-xl hover:-translate-y-1.5 hover:border-[#1c988c]/30 transition-all duration-300 group cursor-default">
                <div class="w-14 h-14 rounded-[18px] bg-[#1c988c]/10 flex items-center justify-center text-[#1c988c] mb-6 group-hover:bg-[#1c988c] group-hover:text-white transition-colors duration-300 shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                    </svg>
                </div>
                <h4 class="font-display font-bold text-[22px] text-[#1a2b33] mb-3 leading-tight">Brand Story<br>Telling</h4>
                <p class="text-[15px] text-gray-500 leading-relaxed">We create engaging brand stories and messaging to make sure your brand is communicating its value, engaging your audience and increasing brand awareness.</p>
            </div>

            <!-- Feature 03 -->
            <div class="bg-white border border-gray-100 rounded-[24px] p-8 shadow-sm hover:shadow-xl hover:-translate-y-1.5 hover:border-[#1c988c]/30 transition-all duration-300 group cursor-default">
                <div class="w-14 h-14 rounded-[18px] bg-[#1c988c]/10 flex items-center justify-center text-[#1c988c] mb-6 group-hover:bg-[#1c988c] group-hover:text-white transition-colors duration-300 shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"></path>
                    </svg>
                </div>
                <h4 class="font-display font-bold text-[22px] text-[#1a2b33] mb-3 leading-tight">Integrated Digital<br>Marketing</h4>
                <p class="text-[15px] text-gray-500 leading-relaxed">We can provide branding, SEO, content marketing, paid media, social media and web development to give you an integrated digital presence.</p>
            </div>

            <!-- Feature 04 -->
            <div class="bg-white border border-gray-100 rounded-[24px] p-8 shadow-sm hover:shadow-xl hover:-translate-y-1.5 hover:border-[#1c988c]/30 transition-all duration-300 group cursor-default">
                <div class="w-14 h-14 rounded-[18px] bg-[#1c988c]/10 flex items-center justify-center text-[#1c988c] mb-6 group-hover:bg-[#1c988c] group-hover:text-white transition-colors duration-300 shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
                <h4 class="font-display font-bold text-[22px] text-[#1a2b33] mb-3 leading-tight">Data-Driven<br>Approach</h4>
                <p class="text-[15px] text-gray-500 leading-relaxed">We use data, analytics and ongoing optimization to increase the performance of your campaigns, increasing conversions and providing marketing opportunities.</p>
            </div>

            <!-- Feature 05 -->
            <div class="bg-white border border-gray-100 rounded-[24px] p-8 shadow-sm hover:shadow-xl hover:-translate-y-1.5 hover:border-[#1c988c]/30 transition-all duration-300 group cursor-default">
                <div class="w-14 h-14 rounded-[18px] bg-[#1c988c]/10 flex items-center justify-center text-[#1c988c] mb-6 group-hover:bg-[#1c988c] group-hover:text-white transition-colors duration-300 shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
                <h4 class="font-display font-bold text-[22px] text-[#1a2b33] mb-3 leading-tight">Transparent<br>Partnership</h4>
                <p class="text-[15px] text-gray-500 leading-relaxed">We ensure all our communication is transparent; we work collaboratively with you to set realistic expectations and provide actionable insights.</p>
            </div>

            <!-- Feature 06 -->
            <div class="bg-white border border-gray-100 rounded-[24px] p-8 shadow-sm hover:shadow-xl hover:-translate-y-1.5 hover:border-[#1c988c]/30 transition-all duration-300 group cursor-default">
                <div class="w-14 h-14 rounded-[18px] bg-[#1c988c]/10 flex items-center justify-center text-[#1c988c] mb-6 group-hover:bg-[#1c988c] group-hover:text-white transition-colors duration-300 shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                </div>
                <h4 class="font-display font-bold text-[22px] text-[#1a2b33] mb-3 leading-tight">Focused on<br>Sustainable Growth</h4>
                <p class="text-[15px] text-gray-500 leading-relaxed">We create strategies to increase brand authority, improve digital presence, attract quality audiences and drive sustainable growth for your business.</p>
            </div>

        </div>
    </div>
</section>
@endif


@if($homeSections['proof'] ?? true)
<!-- ==========================================
     SECTION 07 — CASE STUDIES
=========================================== -->
<section id="work" class="py-24 bg-brand-offWhite relative overflow-hidden w-full max-w-full">
    <div class="max-w-[1200px] mx-auto px-6">
        <!-- Centered Header matching reference -->
        <div class="text-center max-w-2xl mx-auto mb-16">
            <h2 class="font-display font-extrabold text-[36px] md:text-[44px] text-brand-midnightNavy mb-4">Results That Speak</h2>
            <p class="text-[16px] text-brand-slateGrey">Explore how strategic branding, digital experiences, and performance-focused marketing generate measurable B2B growth.</p>
        </div>

        <!-- Carousel Wrapper -->
        <div class="relative max-w-[1050px] mx-auto">
            
            <!-- Navigation Arrows (Positioned safely inside/on margin so they never overflow on mobile) -->
            <button type="button" id="cs-prev" aria-label="Previous Case Study" class="absolute left-2 sm:-left-4 md:-ml-12 top-1/2 -translate-y-1/2 w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-[#1a2b33] text-white flex items-center justify-center hover:bg-[#1c988c] transition-colors shadow-[0_4px_15px_rgba(0,0,0,0.15)] z-20">
                <svg class="w-5 h-5 sm:w-6 sm:h-6 pr-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
            </button>
            
            <button type="button" id="cs-next" aria-label="Next Case Study" class="absolute right-2 sm:-right-4 md:-mr-12 top-1/2 -translate-y-1/2 w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-[#1c988c] text-white flex items-center justify-center hover:bg-[#157a71] transition-colors shadow-[0_4px_15px_rgba(28,152,140,0.3)] z-20">
                <svg class="w-5 h-5 sm:w-6 sm:h-6 pl-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
            </button>

            <!-- Slides Container -->
            <div id="cs-slider-container" class="relative z-10 px-1 sm:px-4 md:px-0">
                
                <!-- Slide 1 -->
                <div class="cs-slide flex flex-col md:flex-row bg-white rounded-[24px] sm:rounded-[28px] md:rounded-[32px] p-3 md:p-4 shadow-[0_15px_50px_rgba(0,0,0,0.04)] border border-gray-100 animate-[fadeIn_0.5s_ease-out]">
                    <!-- Left: Mockup/Image -->
                    <div class="w-full md:w-[45%] bg-[#F4F7F5] rounded-[18px] sm:rounded-[24px] overflow-hidden relative h-[190px] sm:h-[240px] md:h-auto img-zoom-container">
                        <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=800&q=80" alt="Dashboard Mockup" class="absolute inset-0 w-full h-full object-cover img-zoom">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                        <div class="absolute bottom-4 sm:bottom-6 left-4 sm:left-6 right-4 sm:right-6">
                            <h4 class="font-display font-bold text-white text-[18px] sm:text-[24px] leading-tight drop-shadow-md">Industrial Manufacturing<br>Lead &amp; SEO Growth Story</h4>
                        </div>
                    </div>
                    
                    <!-- Right: Content & Stats -->
                    <div class="w-full md:w-[55%] p-4 sm:p-6 md:p-10 flex flex-col justify-center">
                        <span class="text-[9px] sm:text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2 sm:mb-3 block">Performance Marketing Success Story</span>
                        <h3 class="font-display text-[20px] sm:text-[26px] md:text-[32px] font-bold text-brand-midnightNavy leading-[1.25] mb-6 sm:mb-8">
                            Turning Industrial Visibility Into High-Value Conversions
                        </h3>
                        
                        <!-- Metric Cards matching reference -->
                        <div class="grid grid-cols-3 gap-2 sm:gap-3 md:gap-4 mb-6 sm:mb-10">
                            <!-- Metric 1 -->
                            <div class="bg-[#f8fafa] rounded-[14px] sm:rounded-[16px] p-2.5 sm:p-4 text-center border border-gray-100">
                                <div class="font-display font-extrabold text-[18px] sm:text-[24px] md:text-[28px] text-[#1a2b33]">84K+</div>
                                <div class="w-8 sm:w-10 h-0.5 bg-[#1c988c] mx-auto my-1.5 sm:my-2.5 rounded-full"></div>
                                <div class="text-[8px] sm:text-[9px] md:text-[10px] text-gray-500 font-bold uppercase tracking-wider">Impressions Gained</div>
                            </div>
                            <!-- Metric 2 -->
                            <div class="bg-[#f8fafa] rounded-[14px] sm:rounded-[16px] p-2.5 sm:p-4 text-center border border-gray-100">
                                <div class="font-display font-extrabold text-[18px] sm:text-[24px] md:text-[28px] text-[#1a2b33]">150+</div>
                                <div class="w-8 sm:w-10 h-0.5 bg-[#1c988c] mx-auto my-1.5 sm:my-2.5 rounded-full"></div>
                                <div class="text-[8px] sm:text-[9px] md:text-[10px] text-gray-500 font-bold uppercase tracking-wider">Leads in 2 Months</div>
                            </div>
                            <!-- Metric 3 -->
                            <div class="bg-[#f8fafa] rounded-[14px] sm:rounded-[16px] p-2.5 sm:p-4 text-center border border-gray-100">
                                <div class="font-display font-extrabold text-[18px] sm:text-[24px] md:text-[28px] text-[#1a2b33]">88%</div>
                                <div class="w-8 sm:w-10 h-0.5 bg-[#1c988c] mx-auto my-1.5 sm:my-2.5 rounded-full"></div>
                                <div class="text-[8px] sm:text-[9px] md:text-[10px] text-gray-500 font-bold uppercase tracking-wider">Decrease In CPL</div>
                            </div>
                        </div>
                        
                        <div>
                            <a href="{{ route('portfolio.show', 'industrial-lead-growth-story') }}" class="w-full sm:w-auto inline-block text-center bg-[#1c988c] hover:bg-[#157a71] text-white text-[13px] sm:text-[14px] font-bold px-6 sm:px-8 py-3 sm:py-3.5 rounded-full transition-colors shadow-[0_4px_15px_rgba(28,152,140,0.25)]">
                                Explore Case Study
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Slide 2 -->
                <div class="cs-slide hidden flex-col md:flex-row bg-white rounded-[24px] sm:rounded-[28px] md:rounded-[32px] p-3 md:p-4 shadow-[0_15px_50px_rgba(0,0,0,0.04)] border border-gray-100 animate-[fadeIn_0.5s_ease-out]">
                    <div class="w-full md:w-[45%] bg-[#F4F7F5] rounded-[18px] sm:rounded-[24px] overflow-hidden relative h-[190px] sm:h-[240px] md:h-auto img-zoom-container">
                        <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=800&q=80" alt="Dashboard Mockup" class="absolute inset-0 w-full h-full object-cover img-zoom">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                        <div class="absolute bottom-4 sm:bottom-6 left-4 sm:left-6 right-4 sm:right-6">
                            <h4 class="font-display font-bold text-white text-[18px] sm:text-[24px] leading-tight drop-shadow-md">Heavy Machinery<br>Organic Traffic Scaling</h4>
                        </div>
                    </div>
                    
                    <div class="w-full md:w-[55%] p-4 sm:p-6 md:p-10 flex flex-col justify-center">
                        <span class="text-[9px] sm:text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2 sm:mb-3 block">SEO &amp; Organic Growth Story</span>
                        <h3 class="font-display text-[20px] sm:text-[26px] md:text-[32px] font-bold text-brand-midnightNavy leading-[1.25] mb-6 sm:mb-8">
                            Dominating Search Rankings for Core Equipment Keywords
                        </h3>
                        
                        <div class="grid grid-cols-3 gap-2 sm:gap-3 md:gap-4 mb-6 sm:mb-10">
                            <div class="bg-[#f8fafa] rounded-[14px] sm:rounded-[16px] p-2.5 sm:p-4 text-center border border-gray-100">
                                <div class="font-display font-extrabold text-[18px] sm:text-[24px] md:text-[28px] text-[#1a2b33]">210%</div>
                                <div class="w-8 sm:w-10 h-0.5 bg-[#1c988c] mx-auto my-1.5 sm:my-2.5 rounded-full"></div>
                                <div class="text-[8px] sm:text-[9px] md:text-[10px] text-gray-500 font-bold uppercase tracking-wider">Traffic Increase</div>
                            </div>
                            <div class="bg-[#f8fafa] rounded-[14px] sm:rounded-[16px] p-2.5 sm:p-4 text-center border border-gray-100">
                                <div class="font-display font-extrabold text-[18px] sm:text-[24px] md:text-[28px] text-[#1a2b33]">#1</div>
                                <div class="w-8 sm:w-10 h-0.5 bg-[#1c988c] mx-auto my-1.5 sm:my-2.5 rounded-full"></div>
                                <div class="text-[8px] sm:text-[9px] md:text-[10px] text-gray-500 font-bold uppercase tracking-wider">Keyword Rankings</div>
                            </div>
                            <div class="bg-[#f8fafa] rounded-[14px] sm:rounded-[16px] p-2.5 sm:p-4 text-center border border-gray-100">
                                <div class="font-display font-extrabold text-[18px] sm:text-[24px] md:text-[28px] text-[#1a2b33]">3x</div>
                                <div class="w-8 sm:w-10 h-0.5 bg-[#1c988c] mx-auto my-1.5 sm:my-2.5 rounded-full"></div>
                                <div class="text-[8px] sm:text-[9px] md:text-[10px] text-gray-500 font-bold uppercase tracking-wider">Monthly Enquiries</div>
                            </div>
                        </div>
                        
                        <div>
                            <a href="{{ route('portfolio.show', 'machinery-seo-growth') }}" class="w-full sm:w-auto inline-block text-center bg-[#1c988c] hover:bg-[#157a71] text-white text-[13px] sm:text-[14px] font-bold px-6 sm:px-8 py-3 sm:py-3.5 rounded-full transition-colors shadow-[0_4px_15px_rgba(28,152,140,0.25)]">
                                Explore Case Study
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Slide 3 -->
                <div class="cs-slide hidden flex-col md:flex-row bg-white rounded-[24px] sm:rounded-[28px] md:rounded-[32px] p-3 md:p-4 shadow-[0_15px_50px_rgba(0,0,0,0.04)] border border-gray-100 animate-[fadeIn_0.5s_ease-out]">
                    <div class="w-full md:w-[45%] bg-[#F4F7F5] rounded-[18px] sm:rounded-[24px] overflow-hidden relative h-[190px] sm:h-[240px] md:h-auto img-zoom-container">
                        <img src="https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=800&q=80" alt="Dashboard Mockup" class="absolute inset-0 w-full h-full object-cover img-zoom">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                        <div class="absolute bottom-4 sm:bottom-6 left-4 sm:left-6 right-4 sm:right-6">
                            <h4 class="font-display font-bold text-white text-[18px] sm:text-[24px] leading-tight drop-shadow-md">B2B Distributor<br>Digital Transformation</h4>
                        </div>
                    </div>
                    
                    <div class="w-full md:w-[55%] p-4 sm:p-6 md:p-10 flex flex-col justify-center">
                        <span class="text-[9px] sm:text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2 sm:mb-3 block">Web Dev &amp; Digital Strategy</span>
                        <h3 class="font-display text-[20px] sm:text-[26px] md:text-[32px] font-bold text-brand-midnightNavy leading-[1.25] mb-6 sm:mb-8">
                            Revamping a Legacy Brand into a Digital Lead Generator
                        </h3>
                        
                        <div class="grid grid-cols-3 gap-2 sm:gap-3 md:gap-4 mb-6 sm:mb-10">
                            <div class="bg-[#f8fafa] rounded-[14px] sm:rounded-[16px] p-2.5 sm:p-4 text-center border border-gray-100">
                                <div class="font-display font-extrabold text-[18px] sm:text-[24px] md:text-[28px] text-[#1a2b33]">0.8s</div>
                                <div class="w-8 sm:w-10 h-0.5 bg-[#1c988c] mx-auto my-1.5 sm:my-2.5 rounded-full"></div>
                                <div class="text-[8px] sm:text-[9px] md:text-[10px] text-gray-500 font-bold uppercase tracking-wider">Page Load Time</div>
                            </div>
                            <div class="bg-[#f8fafa] rounded-[14px] sm:rounded-[16px] p-2.5 sm:p-4 text-center border border-gray-100">
                                <div class="font-display font-extrabold text-[18px] sm:text-[24px] md:text-[28px] text-[#1a2b33]">65%</div>
                                <div class="w-8 sm:w-10 h-0.5 bg-[#1c988c] mx-auto my-1.5 sm:my-2.5 rounded-full"></div>
                                <div class="text-[8px] sm:text-[9px] md:text-[10px] text-gray-500 font-bold uppercase tracking-wider">Bounce Drop</div>
                            </div>
                            <div class="bg-[#f8fafa] rounded-[14px] sm:rounded-[16px] p-2.5 sm:p-4 text-center border border-gray-100">
                                <div class="font-display font-extrabold text-[18px] sm:text-[24px] md:text-[28px] text-[#1a2b33]">$2M</div>
                                <div class="w-8 sm:w-10 h-0.5 bg-[#1c988c] mx-auto my-1.5 sm:my-2.5 rounded-full"></div>
                                <div class="text-[8px] sm:text-[9px] md:text-[10px] text-gray-500 font-bold uppercase tracking-wider">Pipeline Gen</div>
                            </div>
                        </div>
                        
                        <div>
                            <a href="{{ route('portfolio.show', 'b2b-distributor-transformation') }}" class="w-full sm:w-auto inline-block text-center bg-[#1c988c] hover:bg-[#157a71] text-white text-[13px] sm:text-[14px] font-bold px-6 sm:px-8 py-3 sm:py-3.5 rounded-full transition-colors shadow-[0_4px_15px_rgba(28,152,140,0.25)]">
                                Explore Case Study
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endif


@if($homeSections['testimonials'] ?? true)
<!-- ==========================================
     SECTION 08 — TRUSTED CLIENTS & TESTIMONIALS
=========================================== -->
<section class="py-24 bg-[#070b0c] border-y border-white/5 relative overflow-hidden z-10 w-full max-w-full">
    <!-- Ambient Glow -->
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-[400px] bg-[radial-gradient(ellipse_at_top,rgba(28,152,140,0.08)_0%,transparent_70%)] pointer-events-none -z-10"></div>
    
    <div class="max-w-[1200px] mx-auto px-6 relative z-10">
        
        <!-- Headline Area -->
        <div class="text-center mb-12">
            <div class="inline-flex items-center gap-2 border border-[#1c988c]/40 bg-[#1c988c]/10 rounded-full px-4 py-1.5 mb-5 shadow-[0_0_15px_rgba(28,152,140,0.15)]">
                <span class="w-1.5 h-1.5 rounded-full bg-[#1c988c]"></span>
                <span class="text-[#1c988c] text-[11px] font-bold tracking-wider uppercase">Client Experiences</span>
            </div>
            <h2 class="font-display font-extrabold text-[36px] md:text-[46px] text-white mb-4 leading-tight tracking-tight">Trusted by Industry Leaders.<br>Driven by Real Results.</h2>
        </div>

        <!-- Trusted Client Logos Strip -->
        <div class="flex flex-wrap justify-center items-center gap-10 md:gap-20 mb-20 border-y border-white/5 py-8 opacity-60">
            <!-- Logo 1 -->
            <div class="flex items-center gap-2 grayscale hover:grayscale-0 transition-all duration-300 cursor-default">
                <svg class="w-8 h-8 text-white" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
                <span class="font-display font-bold text-xl text-white tracking-tight">Structura</span>
            </div>
            <!-- Logo 2 -->
            <div class="flex items-center gap-2 grayscale hover:grayscale-0 transition-all duration-300 cursor-default">
                <svg class="w-8 h-8 text-white" viewBox="0 0 24 24" fill="currentColor"><path d="M12 22C6.477 22 2 17.523 2 12S6.477 2 12 2s10 4.477 10 10-4.477 10-10 10zm-1-11v6h2v-6h-2zm0-4v2h2V7h-2z"/></svg>
                <span class="font-display font-bold text-xl text-white tracking-tight">NexIndus</span>
            </div>
            <!-- Logo 3 -->
            <div class="flex items-center gap-2 grayscale hover:grayscale-0 transition-all duration-300 cursor-default">
                <svg class="w-8 h-8 text-white" viewBox="0 0 24 24" fill="currentColor"><path d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z"/></svg>
                <span class="font-display font-bold text-xl text-white tracking-tight">AeroForge</span>
            </div>
            <!-- Logo 4 -->
            <div class="flex items-center gap-2 grayscale hover:grayscale-0 transition-all duration-300 cursor-default">
                <svg class="w-8 h-8 text-white" viewBox="0 0 24 24" fill="currentColor"><path d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                <span class="font-display font-bold text-xl text-white tracking-tight">VoltMetrix</span>
            </div>
            <!-- Logo 5 -->
            <div class="flex items-center gap-2 grayscale hover:grayscale-0 transition-all duration-300 cursor-default hidden md:flex">
                <svg class="w-8 h-8 text-white" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2L1 21h22L12 2zm0 3.83L19.17 19H4.83L12 5.83z"/></svg>
                <span class="font-display font-bold text-xl text-white tracking-tight">ApexBuild</span>
            </div>
        </div>

        <!-- Testimonials Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($testimonials as $t)
                <div class="bg-[#101416] rounded-[24px] p-8 border border-white/5 relative overflow-hidden group hover:border-[#1c988c]/30 transition-colors duration-300 flex flex-col justify-between">
                    <div class="absolute -top-4 -right-2 text-[120px] text-white/[0.03] font-serif leading-none rotate-12 group-hover:text-white/[0.05] transition-colors pointer-events-none">"</div>
                    
                    <div>
                        <!-- Star Rating -->
                        <div class="flex gap-1 mb-6 text-[#1c988c]">
                            @for($i = 0; $i < ($t->rating ?? 5); $i++)
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                            @endfor
                        </div>
                        
                        <p class="text-gray-300 text-[15px] leading-relaxed mb-8 relative z-10">
                            "{{ $t->quote }}"
                        </p>
                    </div>
                    
                    <div class="flex items-center gap-4 mt-auto border-t border-white/5 pt-6">
                        <img src="{{ $t->avatar_url ?? 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=100&q=80' }}" alt="{{ $t->client_name }}" class="w-12 h-12 rounded-full border border-white/10 object-cover">
                        <div>
                            <h5 class="font-display font-bold text-white text-[15px] leading-tight">{{ $t->client_name }}</h5>
                            <p class="text-[12px] text-[#1c988c] font-semibold mt-0.5">{{ $t->client_position ? $t->client_position . ', ' : '' }}{{ $t->company_name }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <!-- Fallback Testimonials -->
                <div class="bg-[#101416] rounded-[24px] p-8 border border-white/5 relative overflow-hidden group hover:border-[#1c988c]/30 transition-colors duration-300">
                    <div class="absolute -top-4 -right-2 text-[120px] text-white/[0.03] font-serif leading-none rotate-12 group-hover:text-white/[0.05] transition-colors pointer-events-none">"</div>
                    <div class="flex gap-1 mb-6 text-[#1c988c]">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                    </div>
                    <p class="text-gray-300 text-[15px] leading-relaxed mb-8 relative z-10">
                        "RiseO entirely redefined our digital presence. Their strategy directly impacted our B2B lead generation pipeline within the first quarter."
                    </p>
                    <div class="flex items-center gap-4 mt-auto border-t border-white/5 pt-6">
                        <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=100&q=80" alt="Client" class="w-12 h-12 rounded-full border border-white/10 object-cover">
                        <div>
                            <h5 class="font-display font-bold text-white text-[15px] leading-tight">Rajesh Mehta</h5>
                            <p class="text-[12px] text-[#1c988c] font-semibold mt-0.5">Director, Structura Steel</p>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>

        </div>
    </div>
</section>
@endif


@if($homeSections['blog'] ?? true)
<!-- ==========================================
     SECTION 09 — INSIGHTS & RESOURCES
=========================================== -->
<section id="insights" class="py-24 bg-white border-t border-brand-slateGrey/10 relative overflow-hidden w-full max-w-full">
    <div class="max-w-[1200px] mx-auto px-6">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-14">
            <div class="max-w-2xl">
                <span class="inline-block text-xs uppercase tracking-widest font-bold text-brand-growthGreen mb-3">Insights &amp; Resources</span>
                <h2 class="font-display font-extrabold text-[32px] md:text-[42px] text-brand-midnightNavy tracking-tight leading-tight mb-3">Insights to Help Your Business Stay Ahead.</h2>
                <p class="text-base sm:text-lg text-brand-slateGrey leading-relaxed">Explore practical insights, technical SEO breakdowns, and actionable digital growth strategies for B2B enterprises.</p>
            </div>
            <a href="{{ ($isLandingOnly ?? false) ? '#contact' : route('blog.index') }}" class="hidden md:inline-flex items-center gap-2 bg-[#F4F7F5] hover:bg-brand-midnightNavy text-brand-midnightNavy hover:text-white border border-gray-200 font-bold text-xs uppercase tracking-wider px-6 py-3.5 rounded-full transition-all shrink-0 shadow-sm hover:shadow-md">
                <span>Explore All Insights</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse($posts as $post)
                <article class="group bg-white rounded-3xl p-6 border border-gray-200/80 hover:border-brand-growthGreen/50 shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1 flex flex-col justify-between h-full">
                    <div>
                        <!-- Image with direct article link -->
                        <a href="{{ ($isLandingOnly ?? false) ? '#contact' : route('blog.show', $post->slug) }}" class="block rounded-2xl overflow-hidden aspect-[16/10] mb-5 bg-gray-100 relative img-zoom-container">
                            <img src="{{ $post->featured_image ?? 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=800&q=80' }}" alt="{{ $post->title }}" class="w-full h-full object-cover img-zoom transition-transform duration-500 group-hover:scale-105" loading="lazy">
                            @if($post->category)
                                <span class="absolute top-3 left-3 bg-[#07191D]/85 backdrop-blur-md text-brand-limeGreen border border-white/10 px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider">
                                    {{ $post->category->name }}
                                </span>
                            @endif
                        </a>

                        <!-- Meta Row -->
                        <div class="flex items-center gap-2 text-xs text-gray-500 mb-3">
                            <span class="font-medium">{{ $post->published_at ? $post->published_at->format('M d, Y') : now()->format('M d, Y') }}</span>
                            <span>&bull;</span>
                            <span class="font-medium">{{ $post->reading_time ?? 5 }} min read</span>
                        </div>

                        <!-- Article Title with direct link -->
                        <h3 class="font-display font-bold text-lg sm:text-xl text-brand-midnightNavy leading-snug mb-3 group-hover:text-brand-growthGreen transition-colors">
                            <a href="{{ ($isLandingOnly ?? false) ? '#contact' : route('blog.show', $post->slug) }}">
                                {{ $post->title }}
                            </a>
                        </h3>

                        <!-- Excerpt -->
                        <p class="text-xs sm:text-sm text-brand-slateGrey line-clamp-3 leading-relaxed mb-6">
                            {{ $post->excerpt }}
                        </p>
                    </div>

                    <!-- Footer Link -->
                    <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                        <a href="{{ ($isLandingOnly ?? false) ? '#contact' : route('blog.show', $post->slug) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-brand-deepTeal group-hover:text-brand-growthGreen transition-colors">
                            <span>Read Full Article</span>
                            <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                        <span class="text-[11px] text-gray-400 font-medium">{{ number_format($post->views_count ?? 1) }} views</span>
                    </div>
                </article>
            @empty
                <div class="col-span-3 text-center py-12 bg-brand-offWhite rounded-3xl border border-gray-200">
                    <p class="text-brand-slateGrey text-sm mb-4">No published insights found yet.</p>
                    <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-2 bg-brand-growthGreen text-white font-bold text-xs px-6 py-3 rounded-full hover:bg-brand-deepTeal transition-all">Visit Insights Directory</a>
                </div>
            @endforelse
        </div>

        <!-- Mobile Link -->
        <div class="mt-10 text-center md:hidden">
            <a href="{{ ($isLandingOnly ?? false) ? '#contact' : route('blog.index') }}" class="inline-flex items-center justify-center gap-2 bg-[#F4F7F5] text-brand-midnightNavy border border-gray-200 font-bold text-xs uppercase tracking-wider px-6 py-3.5 rounded-full hover:bg-brand-midnightNavy hover:text-white transition-colors">
                <span>Explore All Insights</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>
    </div>
</section>
@endif


@if($homeSections['cta'] ?? true)
<!-- ==========================================
     SECTION 11 — FINAL CALL TO ACTION
=========================================== -->
<section id="contact" class="py-20 sm:py-28 md:py-32 bg-brand-midnightNavy relative overflow-hidden text-center w-full max-w-full">
    
    <!-- Abstract background elements -->
    <div class="absolute top-[-20%] left-[20%] w-[60%] h-[140%] bg-brand-deepTeal/50 blur-[120px] rounded-full pointer-events-none"></div>
    <div class="absolute bottom-[-20%] right-[10%] w-[40%] h-[100%] bg-brand-growthGreen/20 blur-[100px] rounded-full pointer-events-none"></div>
    
    <!-- RiseO Logo abstract motif -->
    <svg class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] opacity-[0.03] pointer-events-none text-white" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
        <circle cx="22" cy="22" r="15" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-dasharray="78 22" />
        <path d="M13 31L33 11" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
    </svg>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 relative z-10">
        <h2 class="font-display font-extrabold text-[28px] sm:text-[42px] md:text-[56px] text-white leading-[1.15] mb-4 sm:mb-6">
            Ready to Take Your Business to the Next Level?
        </h2>
        <p class="text-[15px] sm:text-[18px] text-white/70 mb-8 sm:mb-10 max-w-2xl mx-auto leading-relaxed">
            Let's build a stronger brand, improve your digital visibility, and create new, measurable opportunities for your business.
        </p>
        
        <div class="flex flex-col sm:flex-row items-center justify-center gap-3.5 sm:gap-4 w-full">
            <a href="mailto:riseosolution@gmail.com" class="w-full sm:w-auto bg-gradient-growth hover:shadow-lg hover:shadow-brand-growthGreen/30 text-white font-bold text-[15px] sm:text-[16px] px-8 py-3.5 sm:py-4 rounded-full text-center transition-all duration-300">
                Let's Start a Conversation
            </a>
            <a href="tel:+919773124586" class="w-full sm:w-auto bg-white/5 hover:bg-white/10 border border-white/10 text-white font-semibold text-[15px] sm:text-[16px] px-8 py-3.5 sm:py-4 rounded-full transition-colors flex items-center justify-center gap-2">
                <span>Call Our Team</span>
                <svg class="w-4 h-4 text-brand-limeGreen" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
            </a>
        </div>
    </div>
</section>
@endif

@endsection
