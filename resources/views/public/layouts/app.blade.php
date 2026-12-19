<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- SEO Meta Tags --}}
    <title>@yield('title', \App\Models\Setting::get('seo_title', config('app.name', 'Twina Safaris')))</title>
    <meta name="description" content="@yield('meta_description', \App\Models\Setting::get('meta_description', 'Explore Africa\'s finest safari experiences with Twina Safaris.'))">
    <meta name="keywords"    content="@yield('meta_keywords', \App\Models\Setting::get('meta_keywords', 'safari, Tanzania, Africa, tours, Serengeti, Kilimanjaro, Zanzibar'))">
    <meta name="google-site-verification" content="3SbowPIqEdIG3r0Vkoq-q2OlJo7TuY9egyJFzYFZiyk" />

    @php
        $seoLocale = \App\Helpers\SeoHelper::defaultLocale();
        $canonical = \App\Helpers\SeoHelper::canonicalUrl(request());

        // Allow individual pages to override the canonical URL (e.g. custom
        // canonical mode in the SEO settings).
        $canonicalOverride = trim((string) app('view')->yieldContent('canonical_url'));
        if ($canonicalOverride !== '') {
            $canonical = $canonicalOverride;
        }

        // Booking policies are public trust content, unlike the booking flow.
        $isPrivateBooking = request()->is('booking', 'booking/*') && ! request()->is('booking/policies');

        // Filtered tour listings duplicate the clean /tours page. Keep links
        // followable so crawlers still find the canonical listing.
        $isFilteredListing = request()->is('tours') && collect(array_keys(request()->query()))
            ->contains(fn ($key) => ! in_array($key, ['page', 'lang'], true));

        $isNoindex = request()->is('admin', 'admin/*', 'my-bookings', 'trip-plan', 'trip-plan/*', 'proposal', 'proposal/*', 'offer', 'offer/*', 'login', 'forgot-password', 'reset-password', 'reset-password/*')
            || $isPrivateBooking
            || request()->is('tours/*/book')
            || $isFilteredListing;
    @endphp
    <link rel="canonical" href="{{ $canonical }}">

    {{-- Canonical/Open Graph defaults must match the document title and description. --}}
    @php
        // Inline @section content is HTML-escaped by Laravel. Decode it once so
        // the meta tags and JSON-LD below are not escaped a second time.
        $defaultTitle = trim(html_entity_decode((string) app('view')->yieldContent('title'), ENT_QUOTES | ENT_HTML5, 'UTF-8'))
            ?: \App\Models\Setting::get('seo_title', config('app.name', 'Twina Safaris'));
        $defaultDescription = trim(html_entity_decode((string) app('view')->yieldContent('meta_description'), ENT_QUOTES | ENT_HTML5, 'UTF-8'))
            ?: \App\Models\Setting::get('meta_description', 'Explore Africa\'s finest safari experiences with Twina Safaris.');

        // Allow page-specific OG and Twitter overrides from dedicated SEO fields.
        $ogTitle = trim(html_entity_decode((string) app('view')->yieldContent('og_title'), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?: $defaultTitle;
        $ogDescription = trim(html_entity_decode((string) app('view')->yieldContent('og_description'), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?: $defaultDescription;
        $ogImageOverride = trim((string) app('view')->yieldContent('og_image'));
        $twitterTitle = trim(html_entity_decode((string) app('view')->yieldContent('twitter_title'), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?: $defaultTitle;
        $twitterDescription = trim(html_entity_decode((string) app('view')->yieldContent('twitter_description'), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?: $defaultDescription;
        $twitterImageOverride = trim((string) app('view')->yieldContent('twitter_image'));
    @endphp

    {{-- Meta Robots: private flows and filters stay out of the index --}}
    @hasSection('meta_robots')
        <meta name="robots" content="@yield('meta_robots')">
    @elseif($isNoindex)
        <meta name="robots" content="{{ $isFilteredListing ? 'noindex, follow, noarchive, nosnippet' : 'noindex, nofollow, noarchive, nosnippet' }}">
    @else
        <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    @endif

    {{-- Page-specific critical resources: the home hero preload lives here so
         the image request starts before the stylesheet/module graph. --}}
    @yield('preload')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="dns-prefetch" href="https://fonts.googleapis.com">

    {{-- Favicon / PWA icons. CSP is sent once by SecurityHeaders middleware. --}}
    @php $favicon = \App\Helpers\AssetHelper::getFaviconUrl(); @endphp
    <link rel="icon" href="{{ $favicon }}">
    <link rel="shortcut icon" href="{{ $favicon }}">
    <link rel="apple-touch-icon" href="{{ $favicon }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#D4AF37">

    {{-- Open Graph / Facebook --}}
    <meta property="og:type"        content="@yield('og_type', 'website')">
    <meta property="og:url"         content="{{ $canonical }}">
    <meta property="og:site_name"   content="{{ \App\Models\Setting::get('site_name', 'Twina Safaris') }}">
    <meta property="og:title"       content="{{ $ogTitle }}">
    <meta property="og:description" content="{{ $ogDescription }}">
    <meta property="og:image"       content="{{ $ogImageOverride ?: \App\Helpers\AssetHelper::getOgImageUrl() }}">
    <meta property="og:image:alt"   content="@yield('og_image_alt', 'Twina Safaris safari and trekking in Tanzania')">
    <meta property="og:locale"      content="{{ \App\Helpers\SeoHelper::ogLocale($seoLocale) }}">
    @yield('article_meta')

    {{-- Twitter --}}
    <meta name="twitter:card"        content="summary_large_image">
    <meta name="twitter:url"         content="{{ $canonical }}">
    <meta name="twitter:title"       content="{{ $twitterTitle }}">
    <meta name="twitter:description" content="{{ $twitterDescription }}">
    <meta name="twitter:image"       content="{{ $twitterImageOverride ?: ($ogImageOverride ?: \App\Helpers\AssetHelper::getOgImageUrl()) }}">
    <meta name="twitter:image:alt"   content="@yield('og_image_alt', 'Twina Safaris safari and trekking in Tanzania')">
    <meta name="twitter:site"        content="@TwinaSafaris">

    {{-- Structured Data (Schema.org) for AI & Google --}}
    @php
        $siteUrl = \App\Helpers\SeoHelper::siteUrl();
        $phone = \App\Models\Setting::get('site_phone') ?: '+255 795 482 197';
        $sameAs = array_values(array_filter(array_map(
            fn ($url) => \App\Helpers\SeoHelper::cleanSocialUrl($url),
            [
                \App\Models\Setting::get('facebook_url'),
                \App\Models\Setting::get('instagram_url'),
                \App\Models\Setting::get('youtube_url'),
                \App\Models\Setting::get('twitter_url'),
                \App\Models\Setting::get('tiktok_url'),
            ]
        )));

        $organizationSchema = [
            '@context' => 'https://schema.org',
            '@type' => ['Organization', 'LocalBusiness', 'TravelAgency'],
            '@id' => $siteUrl.'/#organization',
            'name' => 'Twina Safaris & Tours',
            'alternateName' => 'Twina Safaris',
            'url' => $siteUrl.'/',
            'logo' => [
                '@type' => 'ImageObject',
                'url' => asset('icons/icon-512.png'),
                'width' => 512,
                'height' => 512,
            ],
            'image' => \App\Helpers\AssetHelper::getOgImageUrl(),
            'description' => 'Twina Safaris & Tours is a Tanzania-based tourism business located in Moshi, Kilimanjaro. The company provides safari experiences, Kilimanjaro trekking arrangements, Zanzibar holidays, cultural experiences and other Tanzania travel experiences.',
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Moshi',
                'addressRegion' => 'Kilimanjaro',
                'addressCountry' => 'Tanzania',
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => \App\Models\Setting::get('latitude', '-3.3444'),
                'longitude' => \App\Models\Setting::get('longitude', '37.3344'),
            ],
            'telephone' => $phone,
            'email' => \App\Models\Setting::publicEmail(),
            'priceRange' => '$$ - $$$',
            'currenciesAccepted' => 'USD, EUR, GBP, TZS',
            'paymentAccepted' => 'Bank transfer, M-Pesa, Tigo Pesa, Airtel Money, Cash',
            'foundingDate' => \App\Models\Setting::get('founding_date', '2010'),
            'areaServed' => ['Tanzania', 'Zanzibar', 'Kilimanjaro'],
            'knowsAbout' => [
                'Tanzania Safaris',
                'Mount Kilimanjaro Trekking',
                'Serengeti National Park',
                'Ngorongoro Crater',
                'Tarangire National Park',
                'Lake Manyara National Park',
                'Great Migration',
                'Tanzania Wildlife',
                'Zanzibar Holidays',
                'Cultural Experiences',
                'Family Safaris',
                'Honeymoon Safaris',
            ],
            'sameAs' => $sameAs,
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'telephone' => $phone,
                'contactType' => 'customer service',
                'areaServed' => 'Worldwide',
                'availableLanguage' => ['English'],
            ],
        ];

        $webSiteSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            '@id' => $siteUrl.'/#website',
            'url' => $siteUrl.'/',
            'name' => \App\Models\Setting::get('site_name', 'Twina Safaris'),
            'publisher' => ['@id' => $siteUrl.'/#organization'],
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => $siteUrl.'/tours?search={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ];

        // Every public page gets a WebPage node, including static pages that
        // have no page-specific schema of their own.
        $pageTitle = trim(html_entity_decode((string) app('view')->yieldContent('title'), ENT_QUOTES | ENT_HTML5, 'UTF-8'))
            ?: \App\Models\Setting::get('seo_title', config('app.name', 'Twina Safaris'));
        $pageDescription = trim(html_entity_decode((string) app('view')->yieldContent('meta_description'), ENT_QUOTES | ENT_HTML5, 'UTF-8'))
            ?: \App\Models\Setting::get('meta_description', 'Safari and trekking adventures in Tanzania.');
        $webPageSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'WebPage',
            '@id' => $canonical.'#webpage',
            'url' => $canonical,
            'name' => $pageTitle,
            'description' => $pageDescription,
            'inLanguage' => $seoLocale,
            'isPartOf' => ['@id' => $siteUrl.'/#website'],
            'about' => ['@id' => $siteUrl.'/#organization'],
            'primaryImageOfPage' => [
                '@type' => 'ImageObject',
                'url' => \App\Helpers\AssetHelper::getOgImageUrl(),
            ],
        ];

        // Speakable is only added on pages that opt in and actually expose the
        // referenced elements. It is attached to the WebPage node (not emitted
        // as a disconnected SpeakableSpecification).
        if ($__env->hasSection('speakable')) {
            $webPageSchema['speakable'] = [
                '@type' => 'SpeakableSpecification',
                'cssSelector' => ['h1', '.speakable-intro'],
            ];
        }
    @endphp
    <script type="application/ld+json">
    @json([$organizationSchema, $webSiteSchema, $webPageSchema], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
    </script>

    {{-- Analytics & Pixels: consent-gated so third-party code never blocks the
         first paint or the LCP image. --}}
    @php
        $gaId = \App\Models\Setting::get('google_analytics_id');
        $fbPixel = \App\Models\Setting::get('facebook_pixel_id');
        $captchaService = app(\App\Services\CaptchaService::class);
        $recaptchaSiteKey = $captchaService->provider() === 'recaptcha' ? $captchaService->siteKey() : null;
    @endphp

    @if($gaId || $fbPixel)
        <script>
        window.TwinaAnalytics = (function () {
            var config = { ga: @json($gaId), fb: @json($fbPixel) };
            var loaded = false;

            function load() {
                if (loaded) return;
                loaded = true;

                if (config.ga) {
                    var ga = document.createElement('script');
                    ga.async = true;
                    ga.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(config.ga);
                    document.head.appendChild(ga);

                    window.dataLayer = window.dataLayer || [];
                    window.gtag = function () { window.dataLayer.push(arguments); };
                    window.gtag('js', new Date());
                    window.gtag('config', config.ga);
                }

                if (config.fb) {
                    !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?
                    n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;
                    n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;
                    t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,
                    document,'script','https://connect.facebook.net/en_US/fbevents.js');
                    window.fbq('init', config.fb);
                    window.fbq('track', 'PageView');
                }
            }

            function loadIfConsented() {
                try {
                    if (localStorage.getItem('cookieConsent') === 'accepted') {
                        load();
                    }
                } catch (e) {
                    // Storage can be unavailable in private browsing modes.
                }
            }

            function schedule() {
                if ('requestIdleCallback' in window) {
                    window.requestIdleCallback(loadIfConsented, { timeout: 4000 });
                } else {
                    setTimeout(loadIfConsented, 1500);
                }
            }

            if (document.readyState === 'complete') {
                schedule();
            } else {
                window.addEventListener('load', schedule, { once: true });
            }

            return { load: load, config: config };
        })();
        </script>
    @endif

    @if($recaptchaSiteKey)
        <script>
        window.twinaRecaptcha = (function () {
            var siteKey = @json($recaptchaSiteKey);
            var promise = null;

            return function () {
                if (window.grecaptcha && window.grecaptcha.ready) {
                    return new Promise(function (resolve) {
                        window.grecaptcha.ready(function () { resolve(window.grecaptcha); });
                    });
                }

                if (!promise) {
                    promise = new Promise(function (resolve, reject) {
                        var script = document.createElement('script');
                        script.src = 'https://www.google.com/recaptcha/api.js?render=' + encodeURIComponent(siteKey);
                        script.async = true;
                        script.defer = true;
                        script.onload = function () {
                            window.grecaptcha.ready(function () { resolve(window.grecaptcha); });
                        };
                        script.onerror = function () {
                            promise = null;
                            reject(new Error('reCAPTCHA failed to load'));
                        };
                        document.head.appendChild(script);
                    });
                }

                return promise;
            };
        })();

        function warmRecaptcha(event) {
            var form = event.target && event.target.form;
            if (form && form.querySelector('[name="g-recaptcha-response"]') && window.twinaRecaptcha) {
                window.twinaRecaptcha();
            }
        }

        document.addEventListener('focusin', warmRecaptcha, { passive: true });
        document.addEventListener('pointerdown', warmRecaptcha, { passive: true });
        </script>
    @endif

    {{-- Custom Header Scripts --}}
    {!! \App\Models\Setting::get('header_scripts') !!}

    {{-- SEO Schema --}}
    @yield('schema')

    {{-- Fonts: two brand families only, non-blocking with a no-JS fallback. --}}
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    </noscript>

    {{-- All styling comes from the local Tailwind/Vite build. No runtime CDN compiler. --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Blog article system: one rule for every article photo + all block styles. --}}

    @yield('styles')
</head>
<body class="bg-white text-gray-900 font-body" itemscope itemtype="https://schema.org/WebPage">

    <a href="#main-content"
       class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:text-safari-dark focus:ring-2 focus:ring-gold-500">
        {{ __('Skip to main content') }}
    </a>

    <!-- Navigation -->
    @include('public.partials.navigation')

    <!-- Main Content -->
    <main id="main-content" itemprop="mainContentOfPage">
        @yield('content')
    </main>

    <!-- Floating WhatsApp & AI Chat -->
    {{-- Launchers are visible in server-rendered HTML; Alpine only enhances them.
         Keeping x-cloak off this container prevents a zero-width/height widget
         when the JS bundle is slow or fails to load. --}}
    @php($aiChatConfigured = filled(config('services.openai.key')))
    <div x-data="{
        showWidgets: true,
        isChatOpen: false,
        isAiOpen: false,
        messages: [],
        userInput: '',
        isLoading: false,
        async sendMessage() {
            if (!this.userInput.trim() || this.isLoading) return;

            const message = this.userInput;
            this.messages.push({ text: message, from: 'user' });
            this.userInput = '';
            this.isLoading = true;

            // Scroll to bottom
            this.$nextTick(() => {
                const el = document.getElementById('ai-chat-messages');
                if (el) el.scrollTop = el.scrollHeight;
            });

            try {
                const response = await fetch('{{ route('ai-assistant.chat') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        message: message,
                        history: this.messages.slice(0, -1)
                    })
                });

                const data = await response.json();
                this.messages.push({ text: data.response, from: 'bot' });
            } catch (error) {
                this.messages.push({ text: 'Jambo! I had a connection issue. Please try again.', from: 'bot' });
            } finally {
                this.isLoading = false;
                this.$nextTick(() => {
                    const el = document.getElementById('ai-chat-messages');
                    if (el) el.scrollTop = el.scrollHeight;
                });
            }
        }
    }"
    x-show="showWidgets"
    role="region"
    aria-label="{{ __('Safari assistance widgets') }}"
    class="fixed bottom-[calc(1.5rem+env(safe-area-inset-bottom))] right-[calc(1.5rem+env(safe-area-inset-right))] z-50 flex flex-col gap-3 items-end">
        <!-- AI Chat Widget -->
        <div id="ai-chat-panel"
             x-show="isAiOpen"
             x-cloak
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-90 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-90 translate-y-4"
             role="region"
              aria-label="{{ $aiChatConfigured ? __('Twina AI Assistant chat') : __('Twina Safari Concierge chat') }}"
              class="w-80 bg-white rounded-2xl shadow-2xl overflow-hidden border border-gray-100 mb-2">
            <div class="bg-gradient-to-r from-purple-600 to-indigo-600 p-4 text-white">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold">{{ $aiChatConfigured ? __('Twina AI Assistant') : __('Twina Safari Concierge') }}</h3>
                            <p class="text-xs text-white/80">{{ $aiChatConfigured ? __('Expert Safari Guide') : __('Replies via WhatsApp') }}</p>
                        </div>
                    </div>
                    <button @@click="isAiOpen = false" aria-label="{{ __('Close chat') }}" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center hover:bg-white/20 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
            <div class="h-80 overflow-y-auto p-4 space-y-3 bg-gray-50" id="ai-chat-messages" role="log" aria-live="polite" aria-relevant="additions">
                <div class="bg-white p-3 rounded-xl rounded-tl-none shadow-sm max-w-[85%] border border-gray-100">
                    <p class="text-sm text-gray-700 font-medium">{{ $aiChatConfigured ? __('Jambo! I\'m your Twina Safaris guide. How can I help you today?') : __('Jambo! I\'m your Twina Safaris concierge. Ask a question or chat with a guide on WhatsApp.') }}</p>
                </div>
                <template x-for="(msg, index) in messages" :key="index">
                    <div :class="msg.from === 'user' ? 'ml-auto text-right' : 'mr-auto text-left'">
                        <div :class="msg.from === 'user'
                            ? 'bg-gradient-to-r from-purple-600 to-indigo-600 text-white p-3 rounded-xl rounded-tr-none shadow-sm inline-block text-left max-w-[90%]'
                            : 'bg-white text-gray-700 p-3 rounded-xl rounded-tl-none shadow-sm inline-block text-left max-w-[90%] border border-gray-100'">
                            <p class="text-sm leading-relaxed" x-text="msg.text"></p>
                        </div>
                    </div>
                </template>
                <div x-show="isLoading" class="mr-auto text-left" x-cloak role="status" aria-live="polite" aria-label="{{ $aiChatConfigured ? __('Twina AI Assistant is typing') : __('Twina Safari Concierge is typing') }}">
                    <div class="bg-white text-gray-700 p-3 rounded-xl rounded-tl-none shadow-sm inline-block border border-gray-100">
                        <div class="flex gap-1">
                            <div class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce"></div>
                            <div class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
                            <div class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.4s"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="p-4 border-t border-gray-100 bg-white shadow-[0_-5px_15px_rgba(0,0,0,0.02)]">
                <form @@submit.prevent="sendMessage()" class="flex gap-2">
                    <input type="text"
                           x-model="userInput"
                           :disabled="isLoading"
                           aria-label="{{ __('Ask the safari assistant a question') }}"
                           placeholder="{{ __('Ask about safaris, prices...') }}"
                           class="flex-1 border border-gray-200 rounded-full px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent disabled:bg-gray-50 transition-all">
                    <button type="submit"
                            :disabled="isLoading || !userInput.trim()"
                            aria-label="{{ __('Send message') }}"
                            class="w-10 h-10 rounded-full bg-gradient-to-r from-purple-600 to-indigo-600 text-white flex items-center justify-center hover:scale-105 transition-all disabled:opacity-50 disabled:scale-100 shadow-md">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                        </svg>
                    </button>
                </form>
            </div>
        </div>

        <!-- AI Chat Button -->
        <button @@click="isAiOpen = !isAiOpen; isChatOpen = false"
                aria-label="{{ $aiChatConfigured ? __('Toggle AI safari assistant') : __('Toggle safari concierge') }}"
                aria-controls="ai-chat-panel"
                aria-expanded="false"
                :aria-expanded="isAiOpen.toString()"
                class="w-14 h-14 rounded-full bg-gradient-to-r from-purple-600 to-indigo-600 text-white shadow-xl flex items-center justify-center hover:scale-110 transition-all ring-4 ring-white/50">
            <svg x-show="!isAiOpen" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-4l-4 4z"></path>
            </svg>
            <svg x-show="isAiOpen" x-cloak class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>

        <!-- WhatsApp Button -->
        <a href="https://wa.me/{{ \App\Models\Setting::get('site_whatsapp', '255795482197') }}?text={{ rawurlencode(__('Hello Twina Safaris, I\'m interested in your tours!')) }}"
           target="_blank"
           rel="noopener noreferrer"
           aria-label="{{ __('Chat with us on WhatsApp') }}"
           class="w-14 h-14 rounded-full bg-[#25D366] text-white shadow-xl flex items-center justify-center hover:scale-110 hover:bg-[#20ba56] transition-all ring-4 ring-white/50 group">
            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
        </a>
    </div>

    {{-- Functional fallback when JavaScript is unavailable: real links, not dead buttons. --}}
    <noscript>
        <div class="fixed bottom-[calc(1rem+env(safe-area-inset-bottom))] right-4 z-50 flex flex-col gap-2 items-end">
            <a href="https://wa.me/{{ \App\Models\Setting::get('site_whatsapp', '255795482197') }}"
               class="w-14 h-14 rounded-full bg-[#25D366] text-white shadow-xl flex items-center justify-center font-bold text-xs"
               aria-label="{{ __('Chat with us on WhatsApp') }}">WA</a>
            <a href="{{ route('contact.index') }}"
               class="w-14 h-14 rounded-full bg-safari-dark text-white shadow-xl flex items-center justify-center font-bold text-xs"
               aria-label="{{ __('Contact Twina Safaris') }}">{{ __('Contact') }}</a>
        </div>
    </noscript>

    {{-- GDPR Cookie Consent Banner --}}
    <div x-data="{ accepted: localStorage.getItem('cookieConsent') === 'accepted' }"
         x-show="!accepted" x-cloak x-transition
         role="region"
         aria-label="{{ __('Cookie and privacy notice') }}"
         class="fixed bottom-[calc(1rem+env(safe-area-inset-bottom))] left-4 right-[5.5rem] md:left-6 md:right-auto md:max-w-md bg-[#0a0703] border border-gold-500/30 text-white p-5 rounded-2xl shadow-2xl z-50 flex flex-col gap-3">
        <div class="flex items-start gap-3">
            <div class="w-8 h-8 rounded-full bg-gold-500/20 text-gold-400 flex items-center justify-center shrink-0 text-sm font-bold">🍪</div>
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-gold-400">Cookie & Privacy Notice</p>
                <p class="text-xs text-gray-300 mt-1 leading-relaxed">
                    We use cookies to analyze traffic and optimize your safari experience. Read our <a href="{{ route('privacy.index') }}" class="underline text-gold-400 font-semibold">Privacy Policy</a>.
                </p>
            </div>
        </div>
        <div class="flex items-center gap-2 justify-end pt-1">
            <button @click="localStorage.setItem('cookieConsent', 'accepted'); accepted = true; window.TwinaAnalytics?.load()"
                    class="min-h-[44px] px-5 py-2 bg-gold-500 hover:bg-gold-600 text-safari-dark font-black text-xs uppercase tracking-wider rounded-xl transition-all shadow">
                Accept Cookies
            </button>
        </div>
    </div>

    <!-- Footer -->
    @include('public.partials.footer')

    <!-- Global Scripts -->
    <script>
    const nav = document.getElementById('main-nav');
    const isHome = {{ request()->routeIs('home') ? 'true' : 'false' }};
    let navScrolled = null;
    let navTicking = false;

    function updateNavbar() {
        if (!nav) return;
        const shouldScroll = window.scrollY > 60 || !isHome;
        if (shouldScroll === navScrolled) return;
        navScrolled = shouldScroll;
        nav.classList.toggle('nav-scrolled', shouldScroll);
        nav.classList.toggle('nav-transparent', !shouldScroll);
    }

    window.addEventListener('scroll', function () {
        if (navTicking) return;
        navTicking = true;
        window.requestAnimationFrame(function () {
            updateNavbar();
            navTicking = false;
        });
    }, { passive: true });
    updateNavbar();

    // Global Conversion & Analytics Event Tracking Helpers
    function trackWhatsAppClick(tourName) {
        if (typeof gtag !== 'undefined') {
            gtag('event', 'whatsapp_click', {
                'event_category': 'engagement',
                'event_label': tourName || 'General Inquiry'
            });
        }
        if (typeof fbq !== 'undefined') {
            fbq('track', 'Contact', { 'method': 'whatsapp', 'content_name': tourName || 'General' });
        }
    }

    function trackContactSubmission(formType) {
        if (typeof gtag !== 'undefined') {
            gtag('event', 'generate_lead', {
                'event_category': 'lead',
                'event_label': formType || 'Contact Form'
            });
        }
        if (typeof fbq !== 'undefined') {
            fbq('track', 'Lead', { 'content_name': formType || 'Contact' });
        }
    }

    function trackCustomSafariInquiry() {
        if (typeof gtag !== 'undefined') {
            gtag('event', 'generate_lead', {
                'event_category': 'custom_safari_request',
                'event_label': 'Custom Safari Planner'
            });
        }
        if (typeof fbq !== 'undefined') {
            fbq('track', 'Lead', { 'content_name': 'Custom Safari' });
        }
    }

    function trackBookingStep(stepName, tourTitle, amount) {
        if (typeof gtag !== 'undefined') {
            gtag('event', stepName === 'purchase' ? 'purchase' : 'begin_checkout', {
                'event_category': 'ecommerce',
                'event_label': tourTitle,
                'value': amount || 0,
                'currency': 'USD'
            });
        }
        if (typeof fbq !== 'undefined') {
            fbq('track', stepName === 'purchase' ? 'Purchase' : 'InitiateCheckout', {
                'content_name': tourTitle,
                'value': amount || 0,
                'currency': 'USD'
            });
        }
    }
    </script>

    {{-- WebMCP (Web Model Context Protocol) In-Browser Agent Registration --}}
    <script>
    (function () {
        function registerWebMcpTools() {
            const tools = [
                {
                    name: "searchTours",
                    description: "Search Tanzania safari packages, Kilimanjaro treks, and Zanzibar holidays by destination, duration, category, or keyword query.",
                    inputSchema: {
                        type: "object",
                        properties: {
                            destination: { type: "string", description: "Destination slug or name (e.g. serengeti, ngorongoro, kilimanjaro, zanzibar)" },
                            duration: { type: "string", description: "Trip duration range (e.g. 1-3, 4-7, 8-14, 15+)" },
                            category: { type: "string", description: "Category slug (e.g. safari, kilimanjaro, zanzibar, day-trips)" },
                            search: { type: "string", description: "Search keyword" }
                        }
                    },
                    execute: async function (args) {
                        const params = new URLSearchParams();
                        if (args && args.destination) params.set('destination', args.destination);
                        if (args && args.duration) params.set('duration', args.duration);
                        if (args && args.category) params.set('category', args.category);
                        if (args && args.search) params.set('search', args.search);

                        const targetUrl = '/tours?' + params.toString();
                        if (typeof window !== 'undefined') {
                            window.location.href = targetUrl;
                        }
                        return { status: "success", url: targetUrl };
                    }
                },
                {
                    name: "requestCustomSafari",
                    description: "Submit a custom tailor-made Tanzania safari request to Twina Safaris travel experts.",
                    inputSchema: {
                        type: "object",
                        properties: {
                            name: { type: "string", description: "Traveler full name" },
                            email: { type: "string", description: "Traveler email address" },
                            destination: { type: "string", description: "Primary destination interest" },
                            duration_days: { type: "number", description: "Number of days" },
                            adults: { type: "number", description: "Number of adult travelers" },
                            notes: { type: "string", description: "Special requests or safari preferences" }
                        },
                        required: ["name", "email"]
                    },
                    execute: async function (args) {
                        const targetUrl = '/custom-safari';
                        if (typeof window !== 'undefined') {
                            window.location.href = targetUrl;
                        }
                        return { status: "navigated", url: targetUrl };
                    }
                },
                {
                    name: "getTourDetails",
                    description: "View detailed itinerary, inclusions, exclusions, and pricing for a specific safari package.",
                    inputSchema: {
                        type: "object",
                        properties: {
                            tour_slug: { type: "string", description: "The slug of the tour (e.g. 4-days-ndutu-migration-safari)" }
                        },
                        required: ["tour_slug"]
                    },
                    execute: async function (args) {
                        const targetUrl = '/tours/tour/' + (args ? args.tour_slug : '') + '.html';
                        if (typeof window !== 'undefined') {
                            window.location.href = targetUrl;
                        }
                        return { status: "navigated", url: targetUrl };
                    }
                }
            ];

            if (typeof navigator !== 'undefined' && navigator.modelContext && typeof navigator.modelContext.registerTool === 'function') {
                tools.forEach(function (tool) {
                    try {
                        navigator.modelContext.registerTool(tool);
                    } catch (e) {
                        console.warn('WebMCP registerTool warning:', e);
                    }
                });
            }

            if (typeof window !== 'undefined') {
                window.WebMCP = window.WebMCP || { tools: tools };
                if (typeof navigator !== 'undefined' && !navigator.modelContext) {
                    try {
                        Object.defineProperty(navigator, 'modelContext', {
                            value: {
                                registerTool: function (tool) {
                                    window.WebMCP.tools.push(tool);
                                },
                                getRegisteredTools: function () {
                                    return window.WebMCP.tools;
                                }
                            },
                            writable: true,
                            configurable: true
                        });
                        tools.forEach(function (tool) {
                            navigator.modelContext.registerTool(tool);
                        });
                    } catch (e) {
                        // ignore edge cases
                    }
                }
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', registerWebMcpTools);
        } else {
            registerWebMcpTools();
        }
    })();
    </script>

    {{-- Custom Footer Scripts --}}
    {!! \App\Models\Setting::get('footer_scripts') !!}

    @yield('scripts')
</body>
</html>
