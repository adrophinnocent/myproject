@extends('admin.layouts.app')

@push('admin-head')
<meta name="robots" content="noindex, nofollow, noarchive, nosnippet">
@endpush

@section('title', 'Admin Draft Preview')

@section('content')
<div class="max-w-6xl mx-auto py-8 space-y-8">
    <div class="bg-amber-500/15 border border-amber-400/40 rounded-xl p-5">
        <p class="text-amber-200 font-black uppercase tracking-widest text-xs mb-2">DRAFT PREVIEW — NOT PUBLISHED</p>
        <h1 class="font-serif text-3xl font-bold text-white">{{ $tour->title }}</h1>
        <p class="text-sm text-emerald-100/80 mt-2">Slug: <code>{{ $tour->slug }}</code> · Status: <strong>{{ $tour->is_published ? 'Published' : 'Draft' }}</strong></p>
        <div class="mt-4 flex flex-wrap gap-3">
            <a href="{{ route('admin.tours.edit', $tour) }}" class="px-4 py-2 rounded-lg bg-[#D4AF37] text-[#1a1209] font-bold text-xs uppercase tracking-widest">Edit this draft</a>
            <a href="{{ route('admin.tours.index') }}" class="px-4 py-2 rounded-lg border border-emerald-200/30 text-emerald-100 font-bold text-xs uppercase tracking-widest">Back to tours</a>
        </div>
    </div>

    {{-- Pricing and accommodation tiers --}}
    <section class="glass-panel rounded-xl p-6">
        <h2 class="font-serif text-2xl text-[#D4AF37] mb-4">Accommodation tiers &amp; pricing</h2>
        <p class="text-sm text-emerald-100/80 mb-4">{{ $tour->price_note }}</p>
        @php($tiers = is_array($tour->accommodation_options) ? $tour->accommodation_options : [])
        @if($tiers === [])
            <p class="text-sm text-amber-200">No accommodation tiers stored yet.</p>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse min-w-[760px]">
                <thead>
                    <tr class="text-emerald-100/60 uppercase tracking-wider border-b border-emerald-200/20">
                        <th class="p-3">Option</th>
                        <th class="p-3">Price</th>
                        <th class="p-3">Arrival Day</th>
                        <th class="p-3">Day 1</th>
                        <th class="p-3">Day 2</th>
                        <th class="p-3">Day 3</th>
                        <th class="p-3">Image</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-emerald-200/10">
                    @foreach($tiers as $tier)
                    <tr>
                        <td class="p-3 font-bold text-white">{{ $tier['name'] ?? '' }}</td>
                        <td class="p-3 text-[#D4AF37] font-bold">${{ number_format((float) ($tier['price'] ?? 0)) }}</td>
                        <td class="p-3">{{ $tier['hotels']['day_0'] ?? '—' }}</td>
                        <td class="p-3">{{ $tier['hotels']['day_1'] ?? '—' }}</td>
                        <td class="p-3">{{ $tier['hotels']['day_2'] ?? '—' }}</td>
                        <td class="p-3">{{ $tier['hotels']['day_3'] ?? '—' }}</td>
                        <td class="p-3">
                            @if(!empty($tier['image']))
                                <img src="{{ $tier['image'] }}" alt="Tier image" class="h-12 w-16 object-cover rounded">
                            @else
                                <span class="text-amber-200/70">None</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </section>

    {{-- Descriptions and translations --}}
    <section class="glass-panel rounded-xl p-6">
        <h2 class="font-serif text-2xl text-[#D4AF37] mb-4">Descriptions &amp; translations</h2>
        <p class="text-xs text-emerald-100/60 uppercase tracking-widest mb-2">English</p>
        <p class="text-sm text-emerald-50 mb-6">{!! $tour->description !!}</p>
        @foreach($tour->translations as $translation)
        <div class="mb-6 border-t border-emerald-200/10 pt-4">
            <p class="text-xs text-emerald-100/60 uppercase tracking-widest mb-2">{{ strtoupper($translation->locale) }} — {{ $translation->title }}</p>
            <p class="text-sm text-emerald-50">{{ $translation->short_description }}</p>
            <div class="text-sm text-emerald-50 mt-2">{!! $translation->description !!}</div>
            @if(is_array($translation->inclusions) && $translation->inclusions !== [])
                <p class="mt-3 text-xs text-emerald-100/60">Inclusions: {{ implode(' · ', $translation->inclusions) }}</p>
            @endif
        </div>
        @endforeach
    </section>

    {{-- Content sections --}}
    <section class="glass-panel rounded-xl p-6 grid md:grid-cols-2 gap-8">
        <div>
            <h2 class="font-serif text-xl text-[#D4AF37] mb-3">Highlights</h2>
            <ul class="list-disc list-inside text-sm text-emerald-50 space-y-1">
                @foreach((array) $tour->highlights as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>
            <h2 class="font-serif text-xl text-[#D4AF37] mt-6 mb-3">Included</h2>
            <ul class="list-disc list-inside text-sm text-emerald-50 space-y-1">
                @foreach((array) $tour->inclusions as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>
            <h2 class="font-serif text-xl text-[#D4AF37] mt-6 mb-3">Excluded</h2>
            <ul class="list-disc list-inside text-sm text-emerald-50 space-y-1">
                @foreach((array) $tour->exclusions as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>
        </div>
        <div>
            <h2 class="font-serif text-xl text-[#D4AF37] mb-3">Itinerary</h2>
            @foreach((array) $tour->itinerary as $day)
                <div class="mb-4">
                    <p class="text-sm font-bold text-white">{{ $day['title'] ?? '' }}</p>
                    <p class="text-xs text-emerald-50/80">{!! $day['description'] ?? '' !!}</p>
                </div>
            @endforeach
            <p class="text-xs text-amber-200 mt-4">Itinerary is not yet finalized. Do not treat this as a confirmed route.</p>
            <h2 class="font-serif text-xl text-[#D4AF37] mt-6 mb-3">FAQs</h2>
            @foreach((array) $tour->faqs as $faq)
                <div class="mb-3">
                    <p class="text-sm font-bold text-white">{{ is_array($faq) ? ($faq['question'] ?? '') : $faq }}</p>
                    @if(is_array($faq))
                        <p class="text-xs text-emerald-50/80">{!! $faq['answer'] ?? '' !!}</p>
                    @endif
                </div>
            @endforeach
        </div>
    </section>

    {{-- Images --}}
    <section class="glass-panel rounded-xl p-6">
        <h2 class="font-serif text-2xl text-[#D4AF37] mb-4">Images</h2>
        @if($tour->featured_image_url)
            <img src="{{ $tour->featured_image_url }}" alt="Featured image" class="max-h-64 rounded-lg mb-4">
        @else
            <p class="text-sm text-amber-200">No featured image uploaded.</p>
        @endif
        <div class="grid grid-cols-4 gap-3">
            @foreach($tour->images as $image)
                <img src="{{ asset('storage/'.$image->image_path) }}" alt="Gallery image" class="h-24 w-full object-cover rounded">
            @endforeach
        </div>
    </section>
</div>
@endsection
