@extends('public.layouts.app')
@php
    $albumName = trim(strip_tags((string) ($album->translate('name') ?: $album->name ?: 'Twina Safaris Photo Gallery')));
    $seoTitle = \Illuminate\Support\Str::limit($albumName.' Photo Gallery | Twina Safaris', 60, '');

    // Placeholder text such as "sdfgh" is not a description: never publish it
    // as metadata. Fall back to a short, honest line based on the collection.
    $realDescription = (string) preg_replace('/\s+/u', ' ', trim(strip_tags((string) ($album->translate('description') ?: $album->description ?: ''))));
    if (mb_strlen($realDescription) < 20 || ! str_contains($realDescription, ' ')) {
        $realDescription = 'Wildlife and landscape photographs from a Tanzania safari';
    }
    $seoDescription = \Illuminate\Support\Str::limit($albumName.': '.$realDescription, 158, '');
@endphp
@section('title', $seoTitle)
@section('meta_description', $seoDescription)

@php
    $firstImage = $album->publishedImages->first();
    $cover = $album->cover_url ?: $firstImage?->image_url;
    $coverAlt = $album->cover_url
        ? ($album->cover_alt_text ?: $albumName.' photo gallery cover')
        : ($firstImage?->alt_text ?: $albumName.' safari photograph');
@endphp
@if($cover)
    @section('og_image', $cover)
    @section('og_image_alt', $coverAlt)
@endif

@php
    $canonicalUrl = \App\Helpers\SeoHelper::canonicalUrl(request());
    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        '@id' => $canonicalUrl.'#breadcrumb',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => __('Home'), 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => __('Photo Gallery'), 'item' => route('gallery.index')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => trim(strip_tags((string) ($album->translate('name') ?: $album->name)))],
        ],
    ];
@endphp

@section('schema')
<script type="application/ld+json">@json($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)</script>
@endsection

@section('content')
{{-- Extra CSS for Lightbox --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" />

{{-- Hero Section --}}
<div class="relative pt-32 pb-20 bg-safari-dark">
    <div class="absolute inset-0 z-0">
        @if($cover)
            <img src="{{ $cover }}"
             srcset="{{ \App\Helpers\AssetHelper::responsiveSrcsetFromUrl($cover) }}"
             sizes="100vw"
             width="1920" height="1080"
             alt="{{ $coverAlt }}"
             class="w-full h-full object-cover opacity-30"
             loading="eager" fetchpriority="high" decoding="async">
        @endif
        <div class="absolute inset-0 bg-gradient-to-t from-safari-dark to-transparent"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 w-full text-center md:text-left">
        <nav aria-label="{{ __('Breadcrumb') }}" class="flex flex-wrap items-center justify-center md:justify-start gap-2 text-xs text-gray-400 mb-4 font-semibold">
            <a href="{{ route('home') }}" class="hover:text-gold-400">{{ __('Home') }}</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('gallery.index') }}" class="hover:text-gold-400">{{ __('Photo Gallery') }}</a>
            <span aria-hidden="true">/</span>
            <span class="text-white" aria-current="page">{{ $album->translate('name') }}</span>
        </nav>
        <a href="{{ route('gallery.index') }}" class="inline-flex items-center gap-2 text-gold-400 hover:text-white transition-colors mb-6 font-black uppercase tracking-widest text-[10px]">
            <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            {{ __('Back to Collections') }}
        </a>
        <h1 class="font-display text-4xl md:text-7xl text-white font-black leading-tight mb-4 tracking-tighter">{{ $album->translate('name') }}</h1>
        @if($album->translate('description'))
            <p class="text-gray-300 max-w-3xl text-lg leading-relaxed font-light">{{ $album->translate('description') }}</p>
        @endif
    </div>
</div>

{{-- Gallery Grid --}}
<div class="max-w-7xl mx-auto px-4 py-24 bg-white min-h-[500px]">
    @php $allImages = $album->publishedImages; @endphp

    @if($allImages->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-10">
            @foreach($allImages as $image)
                <div class="space-y-4">
                    <a href="{{ $image->image_url }}"
                       class="glightbox group block relative rounded-[2.5rem] overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-700 bg-gray-50 border border-gray-100"
                       data-gallery="gallery-{{ $album->id }}"
                       data-title="{{ $image->alt_text ?: $image->caption ?: ($albumName.' gallery photograph') }}">

                        <div class="relative pb-[125%] w-full h-0">
                            <img src="{{ $image->image_url }}"
                                 srcset="{{ \App\Helpers\AssetHelper::responsiveSrcsetFromUrl($image->image_url) }}"
                                 sizes="(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 33vw"
                                 width="800" height="1000"
                                 alt="{{ $image->alt_text ?: $image->caption ?: ($albumName.' gallery photograph') }}"
                                 class="absolute inset-0 w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110"
                                 loading="lazy" decoding="async">
                        </div>

                        {{-- Hover Indicator --}}
                        <div class="absolute inset-0 bg-safari-dark/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                            <div class="w-14 h-14 rounded-full bg-gold-500 flex items-center justify-center text-safari-dark shadow-2xl transform scale-50 group-hover:scale-100 transition-transform duration-500">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                        </div>
                    </a>
                    @if($image->caption)
                        <p class="text-[10px] text-gray-400 font-black uppercase tracking-widest text-center px-4 leading-relaxed">{{ __($image->caption) }}</p>
                    @endif
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-40 bg-gray-50 rounded-[4rem] border-2 border-dashed border-gray-200">
            <div class="text-9xl mb-10 grayscale opacity-20">📸</div>
            <h2 class="font-display text-3xl font-black text-gray-800">{{ __('No photos in this collection yet') }}</h2>
            <p class="text-gray-500 mt-4 max-w-md mx-auto">{{ __('This album does not have any published photographs yet. Explore the other collections for wildlife and landscape images from our Tanzania safaris.') }}</p>
            <a href="{{ route('gallery.index') }}" class="btn-gold inline-block mt-12 px-10 py-5 rounded-full text-xs font-black uppercase tracking-widest shadow-xl">{{ __('Explore Other Collections') }}</a>
        </div>
    @endif
</div>

{{-- Footer CTA --}}
<div class="bg-safari-dark py-20">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h2 class="font-display text-3xl text-white font-bold mb-4">{{ __('Capture your own story') }}</h2>
        <p class="text-gray-400 mb-10">{{ __('Experience the magic of Tanzania and become part of our visual journey.') }}</p>
        <a href="{{ route('custom-safari.create') }}" class="btn-gold px-12 py-5 rounded-full text-sm font-black uppercase tracking-widest">{{ __('Design a Custom Tanzania Safari') }}</a>
    </div>
</div>

{{-- Lightbox JS --}}
<script src="https://cdn.jsdelivr.net/gh/mcstudios/glightbox/dist/js/glightbox.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const lightbox = GLightbox({
            selector: '.glightbox',
            touchNavigation: true,
            loop: true,
            zoomable: true,
            openEffect: 'zoom',
            closeEffect: 'fade'
        });
    });
</script>
@endsection
