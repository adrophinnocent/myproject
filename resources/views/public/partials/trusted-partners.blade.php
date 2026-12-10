{{-- ========== OUR TRUSTED PARTNERS & ACCREDITATIONS ========== --}}
<section class="py-16 md:py-20 bg-stone-900 text-white relative overflow-hidden border-t border-stone-800">
    {{-- Decorative Background Subtle Gradient --}}
    <div class="absolute inset-0 bg-gradient-to-b from-stone-900 via-stone-900/90 to-stone-950 pointer-events-none"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6">
        {{-- Section Header --}}
        <div class="text-center max-w-3xl mx-auto mb-12">
            <span class="inline-block px-3.5 py-1 bg-amber-500/10 border border-amber-400/30 text-amber-400 text-xs font-bold uppercase tracking-widest rounded-full mb-3 shadow-xs">
                {{ __('Official Accreditations & Memberships') }}
            </span>
            <h2 class="font-display text-3xl sm:text-4xl md:text-5xl font-black text-white tracking-tight mb-4">
                {{ __('Our Trusted Partners') }}
            </h2>
            <p class="text-stone-300 text-sm md:text-base font-normal leading-relaxed">
                {{ __('This section showcases the recognized organizations, institutions and companies that Twina Safaris partners with or is registered with.') }}
            </p>
            <div class="w-16 h-1 bg-amber-500 mt-5 rounded-full mx-auto"></div>
        </div>

        {{-- Partners Grid (4 Columns) --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

            {{-- 1. TATO --}}
            <div class="group bg-stone-800/80 border border-stone-700/70 hover:border-amber-400/60 rounded-2xl p-6 transition-all duration-300 hover:-translate-y-1 shadow-lg flex flex-col justify-between">
                <div>
                    {{-- Partner Header: Official Logo Square Badge --}}
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-20 h-20 rounded-2xl bg-white p-2 shrink-0 shadow-md border border-stone-200 flex items-center justify-center group-hover:scale-105 transition-transform duration-300 overflow-hidden">
                            @if(file_exists(public_path('images/partners/tato.png')))
                                <img src="{{ asset('images/partners/tato.png') }}" alt="TATO Logo" class="w-full h-full object-contain">
                            @elseif(file_exists(public_path('images/partners/tato.webp')))
                                <img src="{{ asset('images/partners/tato.webp') }}" alt="TATO Logo" class="w-full h-full object-contain">
                            @else
                                {{-- Official Vector TATO Logo Artwork --}}
                                <svg viewBox="0 0 160 160" class="w-full h-full text-slate-900" fill="currentColor">
                                    {{-- Elephant & Giraffe Silhouette Artwork --}}
                                    <path d="M45,28 C48,22 55,18 64,18 C70,18 76,21 80,26 C82,24 85,20 88,18 C92,15 98,16 102,20 C105,24 105,30 102,34 L96,42 L108,42 C114,42 118,46 118,52 L118,72 L110,72 L110,54 L98,54 L98,82 L88,82 L88,54 L78,54 L78,82 L68,82 L68,50 C62,50 56,46 52,40 C48,46 42,50 34,50 L28,50 L28,82 L18,82 L18,42 C18,34 26,28 36,28 L45,28 Z" fill="#000000"/>
                                    {{-- Giraffe Neck & Head --}}
                                    <path d="M102,20 C105,14 112,12 118,15 C122,17 124,22 122,26 L112,50 L102,20 Z" fill="#000000"/>
                                    {{-- TATO Text --}}
                                    <text x="80" y="112" font-family="Arial, sans-serif" font-weight="900" font-size="32" text-anchor="middle" letter-spacing="1" fill="#000000">TATO</text>
                                    <text x="80" y="132" font-family="Arial, sans-serif" font-weight="700" font-size="9" text-anchor="middle" fill="#1e293b">TANZANIA ASSOCIATION</text>
                                    <text x="80" y="144" font-family="Arial, sans-serif" font-weight="700" font-size="8" text-anchor="middle" fill="#475569">OF TOUR OPERATORS</text>
                                </svg>
                            @endif
                        </div>
                        <div>
                            <span class="px-2.5 py-1 bg-amber-500/20 text-amber-300 font-black text-xs rounded-md border border-amber-400/30 tracking-wider inline-block">
                                TATO
                            </span>
                            <span class="block text-[11px] text-stone-400 font-bold uppercase tracking-wider mt-1.5">Tour Operators</span>
                        </div>
                    </div>

                    <h3 class="font-display font-bold text-white text-base md:text-lg mb-1.5 group-hover:text-amber-300 transition-colors leading-snug">
                        Tanzania Association of Tour Operators
                    </h3>
                    <p class="text-stone-300 text-xs sm:text-[13px] leading-relaxed font-normal">
                        The association of tour operators in Tanzania.
                    </p>
                </div>
                <div class="mt-5 pt-3 border-t border-stone-700/50 flex items-center justify-between text-[11px] font-bold text-amber-400/80">
                    <span class="flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>Registered Member</span>
                    </span>
                    <span class="text-stone-500 font-mono text-[10px]">TANZANIA</span>
                </div>
            </div>

            {{-- 2. TTB --}}
            <div class="group bg-stone-800/80 border border-stone-700/70 hover:border-amber-400/60 rounded-2xl p-6 transition-all duration-300 hover:-translate-y-1 shadow-lg flex flex-col justify-between">
                <div>
                    {{-- Partner Header: Official Logo Square Badge --}}
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-20 h-20 rounded-2xl bg-white p-2 shrink-0 shadow-md border border-stone-200 flex items-center justify-center group-hover:scale-105 transition-transform duration-300 overflow-hidden">
                            @if(file_exists(public_path('images/partners/ttb.png')))
                                <img src="{{ asset('images/partners/ttb.png') }}" alt="TTB Logo" class="w-full h-full object-contain">
                            @elseif(file_exists(public_path('images/partners/ttb.webp')))
                                <img src="{{ asset('images/partners/ttb.webp') }}" alt="TTB Logo" class="w-full h-full object-contain">
                            @else
                                {{-- Official Vector TTB Logo Artwork --}}
                                <svg viewBox="0 0 160 160" class="w-full h-full">
                                    {{-- Kilimanjaro Peak Blue Triangle --}}
                                    <path d="M20,80 L75,22 L110,60 L140,80 Z" fill="#1e3a8a"/>
                                    {{-- Snow Cap --}}
                                    <path d="M75,22 L85,36 L68,38 Z" fill="#ffffff"/>
                                    {{-- Yellow Dhow Sail --}}
                                    <path d="M75,32 L115,75 L75,75 Z" fill="#eab308"/>
                                    {{-- Giraffe & Palm Silhouette --}}
                                    <path d="M120,55 Q125,45 130,55 L135,78 L125,78 Z" fill="#d97706"/>
                                    {{-- Green Land Base --}}
                                    <path d="M15,82 L145,82 L145,88 L15,88 Z" fill="#15803d"/>
                                    {{-- TTB Text --}}
                                    <text x="80" y="112" font-family="'Georgia', serif" font-weight="900" font-size="18" text-anchor="middle" letter-spacing="1.5" fill="#1e3a8a">TANZANIA</text>
                                    <text x="80" y="132" font-family="Arial, sans-serif" font-weight="800" font-size="10" text-anchor="middle" letter-spacing="1" fill="#0f172a">TOURIST BOARD</text>
                                </svg>
                            @endif
                        </div>
                        <div>
                            <span class="px-2.5 py-1 bg-amber-500/20 text-amber-300 font-black text-xs rounded-md border border-amber-400/30 tracking-wider inline-block">
                                TTB
                            </span>
                            <span class="block text-[11px] text-stone-400 font-bold uppercase tracking-wider mt-1.5">Tourism Board</span>
                        </div>
                    </div>

                    <h3 class="font-display font-bold text-white text-base md:text-lg mb-1.5 group-hover:text-amber-300 transition-colors leading-snug">
                        Tanzania Tourist Board
                    </h3>
                    <p class="text-stone-300 text-xs sm:text-[13px] leading-relaxed font-normal">
                        Tanzania's national tourism board.
                    </p>
                </div>
                <div class="mt-5 pt-3 border-t border-stone-700/50 flex items-center justify-between text-[11px] font-bold text-amber-400/80">
                    <span class="flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>National Partner</span>
                    </span>
                    <span class="text-stone-500 font-mono text-[10px]">TANZANIA</span>
                </div>
            </div>

            {{-- 3. TANAPA --}}
            <div class="group bg-stone-800/80 border border-stone-700/70 hover:border-amber-400/60 rounded-2xl p-6 transition-all duration-300 hover:-translate-y-1 shadow-lg flex flex-col justify-between">
                <div>
                    {{-- Partner Header: Official Logo Square Badge --}}
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-20 h-20 rounded-2xl bg-white p-2 shrink-0 shadow-md border border-stone-200 flex items-center justify-center group-hover:scale-105 transition-transform duration-300 overflow-hidden">
                            @if(file_exists(public_path('images/partners/tanapa.png')))
                                <img src="{{ asset('images/partners/tanapa.png') }}" alt="TANAPA Logo" class="w-full h-full object-contain">
                            @elseif(file_exists(public_path('images/partners/tanapa.webp')))
                                <img src="{{ asset('images/partners/tanapa.webp') }}" alt="TANAPA Logo" class="w-full h-full object-contain">
                            @else
                                {{-- Official Vector TANAPA Logo Artwork --}}
                                <svg viewBox="0 0 160 160" class="w-full h-full">
                                    {{-- Outer Green Seal Ring --}}
                                    <circle cx="80" cy="72" r="56" fill="none" stroke="#14532d" stroke-width="8"/>
                                    <circle cx="80" cy="72" r="48" fill="#ffffff" stroke="#d97706" stroke-width="2"/>
                                    {{-- Top Arc Text --}}
                                    <text x="80" y="38" font-family="Arial, sans-serif" font-weight="900" font-size="8" text-anchor="middle" fill="#14532d" letter-spacing="1">HIFADHI ZA TAIFA</text>
                                    {{-- Jumping Orange Gazelle / Impala --}}
                                    <path d="M52,65 Q65,48 88,52 Q102,55 112,68 L102,72 Q92,62 80,60 Q65,58 55,70 Z" fill="#ea580c"/>
                                    {{-- Acacia Tree --}}
                                    <path d="M76,90 L84,90 L82,75 Q95,68 105,72 L65,72 Q75,68 78,75 Z" fill="#15803d"/>
                                    {{-- Bottom Gold Banner Ribbon --}}
                                    <path d="M25,122 L135,122 L125,142 L35,142 Z" fill="#d97706"/>
                                    <text x="80" y="135" font-family="Arial, sans-serif" font-weight="900" font-size="9" text-anchor="middle" fill="#ffffff" letter-spacing="0.5">TANZANIA NATIONAL PARKS</text>
                                </svg>
                            @endif
                        </div>
                        <div>
                            <span class="px-2.5 py-1 bg-amber-500/20 text-amber-300 font-black text-xs rounded-md border border-amber-400/30 tracking-wider inline-block">
                                TANAPA
                            </span>
                            <span class="block text-[11px] text-stone-400 font-bold uppercase tracking-wider mt-1.5">National Parks</span>
                        </div>
                    </div>

                    <h3 class="font-display font-bold text-white text-base md:text-lg mb-1.5 group-hover:text-amber-300 transition-colors leading-snug">
                        Tanzania National Parks
                    </h3>
                    <p class="text-stone-300 text-xs sm:text-[13px] leading-relaxed font-normal">
                        The authority that manages Tanzania's national parks.
                    </p>
                </div>
                <div class="mt-5 pt-3 border-t border-stone-700/50 flex items-center justify-between text-[11px] font-bold text-amber-400/80">
                    <span class="flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>Licensed Authority</span>
                    </span>
                    <span class="text-stone-500 font-mono text-[10px]">TANZANIA</span>
                </div>
            </div>

            {{-- 4. ZCT --}}
            <div class="group bg-stone-800/80 border border-stone-700/70 hover:border-amber-400/60 rounded-2xl p-6 transition-all duration-300 hover:-translate-y-1 shadow-lg flex flex-col justify-between">
                <div>
                    {{-- Partner Header: Official Logo Square Badge --}}
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-20 h-20 rounded-2xl bg-white p-2 shrink-0 shadow-md border border-stone-200 flex items-center justify-center group-hover:scale-105 transition-transform duration-300 overflow-hidden">
                            @if(file_exists(public_path('images/partners/zct.png')))
                                <img src="{{ asset('images/partners/zct.png') }}" alt="ZCT Logo" class="w-full h-full object-contain">
                            @elseif(file_exists(public_path('images/partners/zct.webp')))
                                <img src="{{ asset('images/partners/zct.webp') }}" alt="ZCT Logo" class="w-full h-full object-contain">
                            @else
                                {{-- Official Vector ZCT Logo Artwork --}}
                                <svg viewBox="0 0 160 160" class="w-full h-full">
                                    {{-- Outer Orange Rope Ring --}}
                                    <circle cx="80" cy="70" r="54" fill="none" stroke="#ea580c" stroke-width="6" stroke-dasharray="4,2"/>
                                    <circle cx="80" cy="70" r="48" fill="#38bdf8" stroke="#0284c7" stroke-width="2"/>
                                    {{-- Ocean & Sun --}}
                                    <circle cx="80" cy="65" r="14" fill="#f59e0b"/>
                                    <path d="M32,70 Q80,60 128,70 L128,118 L32,118 Z" fill="#0284c7"/>
                                    {{-- Dhow Boat & Palm Tree --}}
                                    <path d="M85,50 L105,75 L85,75 Z" fill="#ffffff"/>
                                    <path d="M48,82 Q42,65 52,52 Q58,65 52,82 Z" fill="#15803d"/>
                                    {{-- Top Arc Text --}}
                                    <text x="80" y="34" font-family="Arial, sans-serif" font-weight="900" font-size="7.5" text-anchor="middle" fill="#c2410c" letter-spacing="0.5">COMMISSION FOR TOURISM</text>
                                    {{-- Bottom Ribbon Banner --}}
                                    <path d="M30,122 L130,122 L120,140 L40,140 Z" fill="#ea580c"/>
                                    <text x="80" y="135" font-family="Arial, sans-serif" font-weight="900" font-size="9" text-anchor="middle" fill="#ffffff" letter-spacing="1">ZANZIBAR</text>
                                </svg>
                            @endif
                        </div>
                        <div>
                            <span class="px-2.5 py-1 bg-amber-500/20 text-amber-300 font-black text-xs rounded-md border border-amber-400/30 tracking-wider inline-block">
                                ZCT
                            </span>
                            <span class="block text-[11px] text-stone-400 font-bold uppercase tracking-wider mt-1.5">Zanzibar Tourism</span>
                        </div>
                    </div>

                    <h3 class="font-display font-bold text-white text-base md:text-lg mb-1.5 group-hover:text-amber-300 transition-colors leading-snug">
                        Zanzibar Commission for Tourism
                    </h3>
                    <p class="text-stone-300 text-xs sm:text-[13px] leading-relaxed font-normal">
                        Zanzibar's tourism institution.
                    </p>
                </div>
                <div class="mt-5 pt-3 border-t border-stone-700/50 flex items-center justify-between text-[11px] font-bold text-amber-400/80">
                    <span class="flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>Official Partner</span>
                    </span>
                    <span class="text-stone-500 font-mono text-[10px]">ZANZIBAR</span>
                </div>
            </div>

        </div>
    </div>
</section>
