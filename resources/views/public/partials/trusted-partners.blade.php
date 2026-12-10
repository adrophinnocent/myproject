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
                    {{-- Partner Header: Logo Profile + Abbreviation --}}
                    <div class="flex items-center gap-3.5 mb-4">
                        {{-- Circular Profile Logo Avatar --}}
                        <div class="w-14 h-14 rounded-full bg-gradient-to-tr from-emerald-600 via-amber-500 to-amber-300 p-0.5 shadow-md shrink-0 flex items-center justify-center group-hover:scale-105 transition-transform duration-300">
                            <div class="w-full h-full rounded-full bg-white flex items-center justify-center overflow-hidden p-1.5">
                                @if(file_exists(public_path('images/partners/tato.png')))
                                    <img src="{{ asset('images/partners/tato.png') }}" alt="TATO Logo" class="w-full h-full object-contain">
                                @elseif(file_exists(public_path('images/partners/tato.webp')))
                                    <img src="{{ asset('images/partners/tato.webp') }}" alt="TATO Logo" class="w-full h-full object-contain">
                                @else
                                    {{-- Custom TATO Emblem Icon --}}
                                    <div class="w-full h-full rounded-full bg-emerald-900/90 text-amber-400 flex flex-col items-center justify-center text-center p-1">
                                        <svg class="w-5 h-5 text-amber-400 fill-current mb-0.5" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 1.944A11.954 11.954 0 012.166 5C2.056 5.649 2 6.319 2 7c0 5.225 3.34 9.67 8 11.317C14.66 16.67 18 12.225 18 7c0-.682-.057-1.35-.166-2A11.954 11.954 0 0110 1.944zM11 14a1 1 0 11-2 0 1 1 0 012 0zm0-7a1 1 0 10-2 0v3a1 1 0 102 0V7z" clip-rule="evenodd"/></svg>
                                        <span class="text-[9px] font-black tracking-tighter text-amber-300 uppercase leading-none">TATO</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div>
                            <span class="px-2.5 py-0.5 bg-amber-500/20 text-amber-300 font-black text-xs rounded-md border border-amber-400/30 tracking-wider inline-block">
                                TATO
                            </span>
                            <span class="block text-[11px] text-stone-400 font-bold uppercase tracking-wider mt-1">Tour Operators</span>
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
                    {{-- Partner Header: Logo Profile + Abbreviation --}}
                    <div class="flex items-center gap-3.5 mb-4">
                        {{-- Circular Profile Logo Avatar --}}
                        <div class="w-14 h-14 rounded-full bg-gradient-to-tr from-blue-600 via-emerald-500 to-amber-300 p-0.5 shadow-md shrink-0 flex items-center justify-center group-hover:scale-105 transition-transform duration-300">
                            <div class="w-full h-full rounded-full bg-white flex items-center justify-center overflow-hidden p-1.5">
                                @if(file_exists(public_path('images/partners/ttb.png')))
                                    <img src="{{ asset('images/partners/ttb.png') }}" alt="TTB Logo" class="w-full h-full object-contain">
                                @elseif(file_exists(public_path('images/partners/ttb.webp')))
                                    <img src="{{ asset('images/partners/ttb.webp') }}" alt="TTB Logo" class="w-full h-full object-contain">
                                @else
                                    {{-- Custom TTB Emblem Icon --}}
                                    <div class="w-full h-full rounded-full bg-sky-950 text-amber-400 flex flex-col items-center justify-center text-center p-1">
                                        <svg class="w-5 h-5 text-amber-400 fill-current mb-0.5" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l1.293 1.293a1 1 0 001.414-1.414l-7-7z"/></svg>
                                        <span class="text-[9px] font-black tracking-tighter text-amber-300 uppercase leading-none">TTB</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div>
                            <span class="px-2.5 py-0.5 bg-amber-500/20 text-amber-300 font-black text-xs rounded-md border border-amber-400/30 tracking-wider inline-block">
                                TTB
                            </span>
                            <span class="block text-[11px] text-stone-400 font-bold uppercase tracking-wider mt-1">Tourism Board</span>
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
                    {{-- Partner Header: Logo Profile + Abbreviation --}}
                    <div class="flex items-center gap-3.5 mb-4">
                        {{-- Circular Profile Logo Avatar --}}
                        <div class="w-14 h-14 rounded-full bg-gradient-to-tr from-emerald-700 via-green-600 to-amber-300 p-0.5 shadow-md shrink-0 flex items-center justify-center group-hover:scale-105 transition-transform duration-300">
                            <div class="w-full h-full rounded-full bg-white flex items-center justify-center overflow-hidden p-1.5">
                                @if(file_exists(public_path('images/partners/tanapa.png')))
                                    <img src="{{ asset('images/partners/tanapa.png') }}" alt="TANAPA Logo" class="w-full h-full object-contain">
                                @elseif(file_exists(public_path('images/partners/tanapa.webp')))
                                    <img src="{{ asset('images/partners/tanapa.webp') }}" alt="TANAPA Logo" class="w-full h-full object-contain">
                                @else
                                    {{-- Custom TANAPA Emblem Icon --}}
                                    <div class="w-full h-full rounded-full bg-emerald-950 text-amber-400 flex flex-col items-center justify-center text-center p-1">
                                        <svg class="w-5 h-5 text-amber-400 fill-current mb-0.5" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.316 3.051a1 1 0 01.633 1.265l-4 12a1 1 0 11-1.898-.632l4-12a1 1 0 011.265-.633zM5.707 6.293a1 1 0 010 1.414L3.414 10l2.293 2.293a1 1 0 01-1.414 1.414l-3-3a1 1 0 010-1.414l3-3a1 1 0 011.414 0zm8.586 0a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 01-1.414-1.414L16.586 10l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                                        <span class="text-[8px] font-black tracking-tighter text-amber-300 uppercase leading-none">TANAPA</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div>
                            <span class="px-2.5 py-0.5 bg-amber-500/20 text-amber-300 font-black text-xs rounded-md border border-amber-400/30 tracking-wider inline-block">
                                TANAPA
                            </span>
                            <span class="block text-[11px] text-stone-400 font-bold uppercase tracking-wider mt-1">National Parks</span>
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
                    {{-- Partner Header: Logo Profile + Abbreviation --}}
                    <div class="flex items-center gap-3.5 mb-4">
                        {{-- Circular Profile Logo Avatar --}}
                        <div class="w-14 h-14 rounded-full bg-gradient-to-tr from-cyan-600 via-teal-500 to-amber-300 p-0.5 shadow-md shrink-0 flex items-center justify-center group-hover:scale-105 transition-transform duration-300">
                            <div class="w-full h-full rounded-full bg-white flex items-center justify-center overflow-hidden p-1.5">
                                @if(file_exists(public_path('images/partners/zct.png')))
                                    <img src="{{ asset('images/partners/zct.png') }}" alt="ZCT Logo" class="w-full h-full object-contain">
                                @elseif(file_exists(public_path('images/partners/zct.webp')))
                                    <img src="{{ asset('images/partners/zct.webp') }}" alt="ZCT Logo" class="w-full h-full object-contain">
                                @else
                                    {{-- Custom ZCT Emblem Icon --}}
                                    <div class="w-full h-full rounded-full bg-teal-950 text-amber-400 flex flex-col items-center justify-center text-center p-1">
                                        <svg class="w-5 h-5 text-amber-400 fill-current mb-0.5" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM4.332 8.027a6.012 6.012 0 011.912-2.706C6.512 5.73 6.974 6 7.5 6A1.5 1.5 0 019 7.5V8a2 2 0 002 2h.5a1.5 1.5 0 011.5 1.5v1.5a.5.5 0 01-.5.5h-2a.5.5 0 01-.5-.5V12a1 1 0 00-1-1h-1a1 1 0 00-1 1v1a1 1 0 01-1 1 1 1 0 00-1 1v.068a6.002 6.002 0 01-2.168-4.041z" clip-rule="evenodd"/></svg>
                                        <span class="text-[9px] font-black tracking-tighter text-amber-300 uppercase leading-none">ZCT</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div>
                            <span class="px-2.5 py-0.5 bg-amber-500/20 text-amber-300 font-black text-xs rounded-md border border-amber-400/30 tracking-wider inline-block">
                                ZCT
                            </span>
                            <span class="block text-[11px] text-stone-400 font-bold uppercase tracking-wider mt-1">Zanzibar Tourism</span>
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
