@extends('public.layouts.app')

@php
    $seoTitle = \App\Helpers\SeoHelper::pageTitle($package->getMetaTitle() ?: $package->translate('name') ?: $tour->title);
    $description = $package->getShortDescription() ?: $package->getDescription() ?: $tour->short_description;
@endphp

@section('title', $seoTitle)
@section('meta_description', $description)

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10">
    <nav class="text-sm text-gray-500 mb-6">
        <a href="{{ route('home') }}" class="hover:text-gold-600">{{ __('Home') }}</a>
        <span class="mx-2">/</span>
        <a href="{{ route('tours.show', ['type' => $tour instanceof \App\Models\Safari ? 'safari' : 'tour', 'slug' => $tour->slug]) }}" class="hover:text-gold-600">{{ $tour->title }}</a>
        <span class="mx-2">/</span>
        <span class="text-gray-900">{{ $package->translate('name') }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-6">
            @if(count($package->getImageUrls()) > 0)
                <img src="{{ $package->getImageUrls()[0] }}" alt="{{ $package->translate('name') }}" class="w-full h-80 object-cover rounded-3xl shadow">
            @endif

            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $package->translate('name') }}</h1>
                @if($package->getTagline())
                    <p class="text-lg text-amber-700 mt-2">{{ $package->getTagline() }}</p>
                @endif
                @if($package->getDescription())
                    <div class="prose mt-4 text-gray-700">{!! $package->getDescription() !!}</div>
                @endif
            </div>

            @if($package->getHighlights())
                <div>
                    <h2 class="text-xl font-bold mb-2">{{ __('Highlights') }}</h2>
                    <ul class="list-disc pl-5 text-gray-700">
                        @foreach($package->getHighlights() as $highlight)
                            <li>{{ $highlight }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if($package->getInclusions())
                <div>
                    <h2 class="text-xl font-bold mb-2">{{ __('Inclusions') }}</h2>
                    <ul class="list-disc pl-5 text-gray-700">
                        @foreach($package->getInclusions() as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if($package->getExclusions())
                <div>
                    <h2 class="text-xl font-bold mb-2">{{ __('Exclusions') }}</h2>
                    <ul class="list-disc pl-5 text-gray-700">
                        @foreach($package->getExclusions() as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if($package->getItinerary())
                <div>
                    <h2 class="text-xl font-bold mb-2">{{ __('Itinerary') }}</h2>
                    <div class="space-y-4">
                        @foreach($package->getItinerary() as $day)
                            <div class="border rounded-2xl p-4 bg-white shadow-sm">
                                <h3 class="font-bold text-gray-900">Day {{ $day['day_number'] ?? '' }}: {{ $day['title'] ?? '' }}</h3>
                                @if(!empty($day['description']))
                                    <p class="text-gray-700 mt-1">{{ $day['description'] }}</p>
                                @endif
                                @if(!empty($day['accommodation']['name'] ?? null))
                                    <p class="text-sm text-amber-700 mt-2">{{ __('Accommodation') }}: {{ $day['accommodation']['name'] }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($package->getFaqs())
                <div>
                    <h2 class="text-xl font-bold mb-2">{{ __('FAQs') }}</h2>
                    <div class="space-y-3">
                        @foreach($package->getFaqs() as $faq)
                            <div class="border rounded-xl p-4 bg-white">
                                <p class="font-bold text-gray-900">{{ $faq['question'] ?? '' }}</p>
                                <p class="text-gray-700 mt-1">{{ $faq['answer'] ?? '' }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="space-y-4">
            <div class="bg-white rounded-3xl p-6 shadow border">
                <p class="text-sm text-gray-500">{{ __('From') }}</p>
                <p class="text-3xl font-black text-amber-700">{{ \App\Helpers\Currency::format($package->getPrice()) }} / {{ __('person') }}</p>
                @if($package->getDurationDays())
                    <p class="text-sm text-gray-600 mt-2">{{ $package->getDurationDays() }} {{ __('days') }}</p>
                @endif
                @if($package->getComfortLevel())
                    <p class="text-sm text-gray-600">{{ ucfirst($package->getComfortLevel()) }}</p>
                @endif
                <a href="{{ route('booking.create', ['slug' => $tour->slug, 'tour_package_id' => $package->id]) }}" class="btn-gold block text-center mt-4 py-3 rounded-xl font-bold">
                    {{ __('Book this package') }}
                </a>
            </div>

            @if(\Illuminate\Support\Facades\Schema::hasTable('package_departures') && $package->relationLoaded('departures') && $package->departures->count() > 0)
                <div class="bg-white rounded-3xl p-6 shadow border">
                    <h2 class="text-lg font-bold mb-3">{{ __('Fixed departures') }}</h2>
                    <ul class="space-y-2 text-sm">
                        @foreach($package->departures as $departure)
                            <li class="flex justify-between">
                                <span>{{ $departure->start_date->format('d M Y') }}@if($departure->end_date) - {{ $departure->end_date->format('d M Y') }}@endif</span>
                                <span class="{{ $departure->isSoldOut() ? 'text-red-600' : 'text-emerald-600' }}">
                                    {{ $departure->isSoldOut() ? __('Sold out') : $departure->seats_remaining.' '.__('seats left') }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(count($availableLocales) > 1)
                <div class="bg-white rounded-3xl p-6 shadow border">
                    <h2 class="text-sm font-bold mb-2">{{ __('Languages') }}</h2>
                    <div class="flex flex-wrap gap-2">
                        @foreach($availableLocales as $loc)
                            <a href="{{ route('packages.show', ['type' => $tour instanceof \App\Models\Safari ? 'safari' : 'tour', 'tour' => $tour->slug, 'package' => $package->slug]) }}?lang={{ $loc }}"
                               class="px-3 py-1 rounded-full border text-xs {{ app()->getLocale() === $loc ? 'bg-amber-500 text-white border-amber-500' : 'border-gray-300' }}">
                                {{ \App\Helpers\LocaleHelper::label($loc) }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
