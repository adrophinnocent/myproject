@extends('public.layouts.app')

@php
    $postTitle = \App\Helpers\AssetHelper::asString($post->translate('title') ?: $post->title);
    $seoTitle = \App\Helpers\SeoHelper::pageTitle($post->meta_title ?: $postTitle ?: 'Twina Safaris Travel Journal');
    $seoDescription = \App\Helpers\SeoHelper::contentDescription(
        $post->meta_description ?: $post->excerpt,
        sprintf('Read %s in the Twina Safaris travel journal: practical Tanzania safari and Kilimanjaro planning advice from local experts.', $postTitle)
    );

    $canonicalUrl = \App\Helpers\SeoHelper::canonicalUrl(request());
    $siteUrl = \App\Helpers\SeoHelper::siteUrl();
    $publishedAt = optional($post->published_at)->toIso8601String() ?: optional($post->created_at)->toIso8601String();
    $modifiedAt = optional($post->updated_at)->toIso8601String() ?: $publishedAt;

    $authorKey = strtolower(trim((string) ($post->author?->name)));
    $isIndividualAuthor = $authorKey !== ''
        && ! str_contains($authorKey, 'admin')
        && ! in_array($authorKey, ['twina safaris', 'twina safaris team'], true);
    $authorName = $isIndividualAuthor ? $post->author->name : 'Twina Safaris Team';
    $excerpt = $post->translate('excerpt') ?: $post->excerpt;

    $authorSchema = $isIndividualAuthor ? [
        '@type' => 'Person',
        '@id' => $canonicalUrl.'#author',
        'name' => $authorName,
    ] : [
        '@type' => 'Organization',
        '@id' => $siteUrl.'/#team',
        'name' => 'Twina Safaris Team',
        'url' => route('about'),
        'parentOrganization' => ['@id' => $siteUrl.'/#organization'],
        'description' => 'Twina Safaris Team is a Tanzania-based tourism team located in Moshi, Kilimanjaro. We publish helpful travel guides, Tanzania safari information, Kilimanjaro trekking insights, destination guides and practical travel advice to help visitors plan memorable experiences in Tanzania.',
    ];

    $blogSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BlogPosting',
        '@id' => $canonicalUrl.'#blogposting',
        'headline' => trim(strip_tags((string) ($post->translate('title') ?: $post->title ?: ''))),
        'description' => $seoDescription,
        'image' => [
            '@type' => 'ImageObject',
            'url' => $post->featured_image_url,
            'width' => 1200,
            'height' => 800,
        ],
        'author' => $authorSchema,
        'publisher' => ['@id' => $siteUrl.'/#organization'],
        'datePublished' => $publishedAt,
        'dateModified' => $modifiedAt,
        'inLanguage' => str_replace('_', '-', app()->getLocale()),
        'mainEntityOfPage' => $canonicalUrl,
        'url' => $canonicalUrl,
    ];
    if (! empty($post->tags)) {
        $blogSchema['keywords'] = implode(', ', (array) $post->tags);
    }

    // Genuine FAQ blocks in the article body are mirrored into FAQPage schema.
    // The visible <details> elements are the single source of truth.
    $faqSchema = null;
    $articleSource = (string) $post->translate('content');
    if (preg_match_all(
        '/<details[^>]*class="[^"]*article-faq[^"]*"[^>]*>\s*<summary[^>]*>(.*?)<\/summary>\s*<div[^>]*class="[^"]*article-faq-answer[^"]*"[^>]*>(.*?)<\/div>\s*<\/details>/is',
        $articleSource,
        $faqMatches,
        PREG_SET_ORDER
    )) {
        $faqItems = [];
        foreach ($faqMatches as $match) {
            $question = trim(html_entity_decode(strip_tags($match[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            $answer = trim(html_entity_decode(strip_tags($match[2]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            if ($question !== '' && $answer !== '') {
                $faqItems[] = [
                    '@type' => 'Question',
                    'name' => $question,
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => $answer,
                    ],
                ];
            }
        }
        if (count($faqItems) >= 2) {
            $faqSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => $faqItems,
            ];
        }
    }

    // Short, factual summaries shown near the top of the article. They are
    // written per post so no sentence is generated or padded automatically.
    $glanceBySlug = [
        'christmas-new-year-safari-tanzania-2026-2027' => [
            'Christmas 2026 and New Year 2027 fall on Fridays, giving a natural long-break window.',
            'The southern Serengeti is usually green and holds the arriving migration herds in December.',
            'Calving begins in January and peaks from mid-January to the end of February.',
            'Festive lodges and Ndutu camps fill early; book as far ahead as possible.',
            'A Zanzibar beach extension is a straightforward finish via a short domestic flight.',
        ],
        'best-time-to-visit-serengeti' => [
            'June to October is the main dry season for general game viewing.',
            'January and February bring calving and predator action around Ndutu and the southern plains.',
            'November to March is greener and often better value, with short showers.',
            'March to May is the long-rains period; some camps close and tracks can be difficult.',
            'The northern Serengeti is the classic area for Mara River crossings from July to September.',
        ],
        'kilimanjaro-trekking-tips' => [
            'Choose a longer route where possible; eight or nine days acclimatise better than five or six.',
            'Walk slowly, drink regularly and report headaches or nausea to your guide immediately.',
            'Train with a loaded daypack on long hikes, including sustained descents.',
            'Pack layers for hot, cold and wet conditions in a single day.',
            'Fair crew pay, sensible porter loads and established trails are part of a responsible climb.',
        ],
        'zanzibar-spice-island' => [
            'Stone Town rewards slow exploration with a local guide.',
            'Spice-farm visits usually include a guided walk and a chance to taste seasonal spices.',
            'Swahili breakfasts, coconut curries and fresh seafood are part of the island experience.',
            'A dhow sunset trip or an early market visit adds context beyond the beach.',
            'Zanzibar combines naturally with a northern-circuit safari on one itinerary.',
        ],
    ];
    $glance = $glanceBySlug[$post->slug] ?? [];

    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        '@id' => $canonicalUrl.'#breadcrumb',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => __('Home'), 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => __('Travel Journal'), 'item' => route('blog.index')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => trim(strip_tags((string) ($post->translate('title') ?: $post->title ?: '')))],
        ],
    ];
@endphp
@section('title', \Illuminate\Support\Str::limit($seoTitle, 60, ''))
@section('meta_description', $seoDescription)
@section('meta_keywords', implode(', ', (array) ($post->tags ?? [])))
@section('og_image', $post->featured_image_url)
@section('og_type', 'article')
@if($excerpt)
@section('speakable', 'true')
@endif

@section('article_meta')
<meta property="article:published_time" content="{{ $publishedAt }}">
<meta property="article:modified_time" content="{{ $modifiedAt }}">
<meta property="article:author" content="{{ $authorName }}">
@endsection

@section('schema')
<script type="application/ld+json">@json($blogSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)</script>
<script type="application/ld+json">@json($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)</script>
@if($faqSchema)
<script type="application/ld+json">@json($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)</script>
@endif
@endsection

@section('content')
<article class="bg-white article-page" itemscope itemtype="https://schema.org/BlogPosting">
    <meta itemprop="headline" content="{{ $post->translate('title') }}">
    <meta itemprop="datePublished" content="{{ $publishedAt }}">
    <meta itemprop="author" content="{{ $authorName }}">

    {{-- 1. Full-width hero, 3:2, cropped and capped at 620px on desktop --}}
    <figure class="article-hero w-full m-0 p-0 border-none">
        <div class="ph relative aspect-[3/2] w-full max-h-[620px] bg-stone-200 overflow-hidden rounded-none border-none p-0">
            <nav aria-label="{{ __('Breadcrumb') }}" class="absolute top-28 left-4 z-10 flex flex-wrap items-center gap-2 bg-white/85 px-3 py-2 rounded-lg text-xs text-stone-700 font-semibold shadow-sm">
                <a href="{{ route('home') }}" class="hover:text-[#8A6D0B]">{{ __('Home') }}</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('blog.index') }}" class="hover:text-[#8A6D0B]">{{ __('Travel Journal') }}</a>
                <span aria-hidden="true">/</span>
                <span class="text-stone-900" aria-current="page">{{ $post->translate('title') }}</span>
            </nav>
            <img src="{{ $post->featured_image_url }}"
                 srcset="{{ \App\Helpers\AssetHelper::responsiveSrcsetFromUrl($post->featured_image_url, 1600) }}"
                 sizes="(max-width: 768px) 100vw, 1200px"
                 width="1200" height="800"
                 alt="{{ $post->translate('title') }} - Twina Safaris travel article"
                 class="w-full h-full object-cover rounded-none border-none p-0 shadow-none"
                 loading="eager"
                 fetchpriority="high"
                 decoding="async">
        </div>
        @if($post->hero_caption)
            <figcaption class="max-w-4xl mx-auto px-4 py-3 text-xs italic font-medium text-stone-500 text-center">
                {{ $post->hero_caption }}
            </figcaption>
        @endif
    </figure>

    {{-- 2. Title block --}}
    <header class="max-w-3xl mx-auto px-4 pt-12 pb-10 text-center">
        <div class="flex items-center justify-center gap-3 text-[11px] font-black uppercase tracking-[.16em] mb-5">
            <span class="px-3 py-1 rounded-full bg-[#f6eedb] text-[#8A6D0B] border border-[#e8dfcf]">
                {{ __($post->category->name ?? 'Safari Journal') }}
            </span>
            <span class="text-stone-300">•</span>
            <span class="text-stone-500">{{ $post->reading_time }}</span>
        </div>

        <h1 class="font-display text-4xl md:text-6xl font-bold text-[#0d2818] leading-[1.08] tracking-tight">
            {{ $post->translate('title') }}
        </h1>

        @if($excerpt)
            <p class="speakable-intro mt-6 text-lg md:text-xl text-stone-600 font-serif-title italic leading-relaxed">
                {{ $excerpt }}
            </p>
        @endif

        <div class="mt-8 flex items-center justify-center gap-3">
            <span class="w-10 h-10 rounded-full bg-[#f6eedb] text-[#8A6D0B] font-black flex items-center justify-center font-display text-lg">
                {{ substr($authorName, 0, 1) }}
            </span>
            <div class="text-left">
                <p class="text-xs font-black text-stone-800">{{ $authorName }}</p>
                <p class="text-[10px] font-bold uppercase tracking-wider text-stone-400">
                    {{ $post->published_at ? $post->published_at->format('F d, Y') : $post->created_at->format('F d, Y') }}
                </p>
            </div>
        </div>

        @if(!empty($post->tags))
            <div class="flex flex-wrap justify-center gap-2 mt-6">
                @foreach((array) $post->tags as $tag)
                    <span class="px-2.5 py-1 rounded-full border border-[#e8dfcf] bg-[#fcfaf7] text-[#8A6D0B] text-[10px] font-bold uppercase tracking-wider">#{{ $tag }}</span>
                @endforeach
            </div>
        @endif
    </header>

    @if($glance !== [])
        <aside class="max-w-[760px] mx-auto px-4 mb-12" aria-labelledby="glance-heading">
            <div class="rounded-[1.5rem] border border-[#e8dfcf] bg-[#fcfaf7] p-6 md:p-8">
                <h2 id="glance-heading" class="font-display text-2xl font-bold text-[#0d2818] mb-4">At a Glance</h2>
                <ul class="space-y-3 text-sm text-stone-700 leading-relaxed">
                    @foreach($glance as $point)
                        <li class="flex gap-3">
                            <span class="text-[#8A6D0B] font-black shrink-0" aria-hidden="true">•</span>
                            <span>{{ $point }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </aside>
    @endif

    {{-- 3. Centred 760px body --}}
    @php
        $articleContent = (string) $post->translate('content');
        // Editor uploads are normalised to 3:2. Older content may omit intrinsic
        // dimensions, which causes layout shifts before the image loads.
        $articleContent = preg_replace_callback('/<img\b[^>]*>/i', static function (array $matches): string {
            $tag = $matches[0];
            if (! preg_match('/\bwidth\s*=/i', $tag)) {
                return preg_replace('/\s*\/?>$/', ' width="1200" height="800"$0', $tag) ?? $tag;
            }
            if (! preg_match('/\bheight\s*=/i', $tag)) {
                return preg_replace('/\s*\/?>$/', ' height="800"$0', $tag) ?? $tag;
            }

            return $tag;
        }, $articleContent) ?? $articleContent;
    @endphp
    <div class="max-w-[760px] mx-auto px-4 pb-16">
        <div class="article-body" itemprop="articleBody">
            {!! $articleContent !!}
        </div>

        {{-- Share --}}
        <div class="mt-14 pt-8 border-t border-stone-200 flex flex-col sm:flex-row items-center justify-between gap-5">
            <span class="text-[11px] font-black uppercase tracking-widest text-stone-400">{{ __('Share this story') }}</span>
            <div class="flex gap-2">
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ url()->current() }}" target="_blank" rel="noopener" aria-label="Share on Facebook" class="w-10 h-10 rounded-full border border-stone-200 flex items-center justify-center text-stone-500 hover:text-white hover:bg-[#1877F2] hover:border-[#1877F2] transition-all">
                    <svg class="w-4 h-4" aria-hidden="true" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12.073-12-12.073s-12 5.446-12 12.073c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.469h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                </a>
                <a href="https://twitter.com/intent/tweet?url={{ url()->current() }}&text={{ urlencode($post->translate('title')) }}" target="_blank" rel="noopener" aria-label="Share on X" class="w-10 h-10 rounded-full border border-stone-200 flex items-center justify-center text-stone-500 hover:text-white hover:bg-black hover:border-black transition-all">
                    <svg class="w-4 h-4" aria-hidden="true" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.25h-6.657l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                </a>
            </div>
        </div>

        {{-- End-of-article CTA box --}}
        <div class="article-cta mt-12">
            <h2>{{ __('Ready for Adventure?') }}</h2>
            <p>{{ __('Let our local experts plan the safari you have been dreaming about.') }}</p>
            <a class="btn-gold" href="{{ route('tours.index') }}">{{ __('Browse Tanzania Safari Packages') }}</a>
        </div>

        {{-- Author box --}}
        <div class="mt-10 rounded-[1.5rem] border border-[#e8dfcf] bg-[#fcfaf7] p-6 md:p-8 flex flex-col sm:flex-row items-center gap-5">
            <div class="w-16 h-16 shrink-0 rounded-full bg-[#f6eedb] text-[#8A6D0B] font-black flex items-center justify-center font-display text-2xl shadow-sm">
                🦅
            </div>
            <div class="text-center sm:text-left">
                <span class="text-[10px] font-black uppercase tracking-widest text-[#8A6D0B] block mb-0.5">{{ __('Article Author') }}</span>
                <p class="font-display text-lg font-bold text-stone-900 leading-snug">{{ $authorName }}</p>
                <p class="text-xs text-stone-600 mt-1 leading-relaxed font-medium">
                    {{ $isIndividualAuthor
                        ? __('Tanzania travel specialist and guide writer at Twina Safaris.')
                        : __('Twina Safaris Team is a Tanzania-based tourism team located in Moshi, Kilimanjaro. We publish helpful travel guides, Tanzania safari information, Kilimanjaro trekking insights, destination guides and practical travel advice to help visitors plan memorable experiences in Tanzania.') }}
                </p>
            </div>
        </div>
    </div>

    {{-- 4. More to Read --}}
    @if(isset($relatedPosts) && $relatedPosts->count() > 0)
        <section class="bg-[#fcfaf7] py-16 border-t border-stone-200">
            <div class="max-w-6xl mx-auto px-4">
                <div class="flex items-center gap-4 mb-9">
                    <h2 class="font-display text-3xl font-bold text-[#0d2818]">{{ __('More to Read') }}</h2>
                    <div class="h-px flex-1 bg-stone-200"></div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">
                    @foreach($relatedPosts as $rel)
                        <a href="{{ route('blog.show', $rel->slug) }}" class="group bg-white rounded-[1.5rem] overflow-hidden border border-[#e8dfcf] hover:border-[#D4AF37]/60 hover:shadow-xl transition-all duration-300">
                            <div class="overflow-hidden bg-stone-900">
                                <img src="{{ $rel->featured_image_url }}"
                                     width="600" height="400"
                                     alt="{{ $rel->translate('title') }}"
                                     class="more-read-image w-full group-hover:scale-105 transition-transform duration-700"
                                     loading="lazy" decoding="async">
                            </div>
                            <div class="p-5">
                                <h3 class="font-display text-lg font-bold text-stone-900 leading-snug group-hover:text-[#8A6D0B] transition-colors line-clamp-2">
                                    {{ $rel->translate('title') }}
                                </h3>
                                <p class="mt-3 text-[10px] font-black uppercase tracking-widest text-stone-400">
                                    {{ $rel->published_at ? $rel->published_at->format('M d, Y') : '' }}
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</article>

<script>
    // Older articles may contain images without a caption, lazy loading or alt text.
    // The 3:2 crop itself is handled by the one global CSS rule in the site layout.
    document.querySelectorAll('.article-body img').forEach(function (img) {
        if (!img.hasAttribute('loading')) img.setAttribute('loading', 'lazy');
        if (!img.hasAttribute('alt')) img.setAttribute('alt', @js($post->translate('title')));

        var figure = img.closest('figure');
        if (!figure) {
            figure = document.createElement('figure');
            img.parentNode.insertBefore(figure, img);
            figure.appendChild(img);
        }
        if (!figure.querySelector('figcaption')) {
            var caption = document.createElement('figcaption');
            caption.textContent = img.getAttribute('alt') || @js($post->translate('title'));
            figure.appendChild(caption);
        }
    });
</script>

{{-- Newsletter Section --}}
<section class="bg-[#fcfaf7] py-24 border-t border-gray-100">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <span class="text-gold-600 text-xs font-black uppercase tracking-[0.4em] mb-4 block">Newsletter</span>
        <h2 class="font-display text-4xl md:text-5xl font-bold text-gray-900 mb-6">{{ __('Never miss a story') }}</h2>
        <p class="text-gray-500 mb-12 max-w-xl mx-auto text-lg">{{ __('Get the latest safari tips, wildlife news, and exclusive offers delivered to your inbox.') }}</p>
        <form action="{{ route('newsletter.subscribe') }}" method="POST" class="flex flex-col sm:flex-row gap-4 max-w-lg mx-auto">
            @csrf
            <input type="email" name="email" aria-label="{{ __('Email address for the newsletter') }}" required placeholder="{{ __('Email address') }}" class="flex-1 bg-white border border-gray-200 rounded-2xl px-6 py-5 focus:outline-none focus:ring-2 focus:ring-gold-500/20 focus:border-gold-500 transition-all shadow-sm">
            <button class="btn-gold px-10 py-5 rounded-2xl font-black uppercase tracking-widest text-xs shadow-xl">{{ __('Subscribe') }}</button>
        </form>
    </div>
</section>
@endsection
