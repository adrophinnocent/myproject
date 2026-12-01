@extends('public.layouts.app')

@section('title', 'Tanzania Day Trips & Excursions — Twina Safaris')
@section('meta_description', 'Book official Tanzania day trips from Moshi & Arusha: Materuni Waterfalls, Chemka Hot Springs, Kilimanjaro Day Hike, Tarangire & Lake Manyara safaris.')

@section('content')
<div class="bg-stone-50 border-b border-stone-200/80 pt-28 md:pt-32 pb-12">
    <div class="max-w-7xl mx-auto px-4">
        <div class="max-w-3xl">
            <span class="text-xs font-black uppercase tracking-widest text-amber-700 block mb-2">SAME-DAY ADVENTURES</span>
            <h1 class="font-display text-4xl md:text-5xl font-black text-stone-900 leading-tight">Tanzania Day Trips & Excursions</h1>
            <p class="text-stone-600 text-sm md:text-base mt-2 font-medium">Explore waterfalls, geothermal hot springs, Mount Kilimanjaro hikes, and wildlife safaris departing daily from Moshi and Arusha.</p>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-12">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($dayTrips as $dt)
        <div class="bg-white border border-stone-200/90 rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between group">
            <div>
                <div class="h-56 bg-stone-900 relative overflow-hidden">
                    <a href="{{ route('day-trips.show', $dt->slug) }}">
                        <img src="{{ $dt->featured_image_url }}" alt="{{ $dt->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" loading="lazy">
                    </a>
                    <span class="absolute top-4 left-4 bg-black/75 backdrop-blur-md text-amber-400 font-bold text-[10px] uppercase tracking-wider px-3 py-1 rounded-full border border-white/20">
                        {{ $dt->duration_type === 'half_day' ? 'Half Day' : 'Full Day' }}
                    </span>
                    <span class="absolute bottom-4 right-4 bg-amber-500 text-stone-950 font-black text-sm px-3 py-1 rounded-xl shadow-md">
                        From ${{ number_format($dt->price, 0) }}
                    </span>
                </div>

                <div class="p-6 space-y-3">
                    <h3 class="font-display text-xl font-bold text-stone-900 group-hover:text-amber-700 transition-colors leading-snug">
                        <a href="{{ route('day-trips.show', $dt->slug) }}">{{ $dt->title }}</a>
                    </h3>
                    <p class="text-xs text-stone-600 line-clamp-2 leading-relaxed font-medium">{{ $dt->short_description }}</p>
                </div>
            </div>

            <div class="p-6 pt-0 border-t border-stone-100 flex items-center justify-between">
                <span class="text-[11px] text-stone-500 font-bold">📍 {{ $dt->departure_location ?: 'Moshi / Arusha' }}</span>
                <a href="{{ route('day-trips.show', $dt->slug) }}" class="btn-gold px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-wider shadow-xs">
                    View Details
                </a>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
