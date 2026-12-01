@extends('admin.layouts.app')

@section('title', 'Day Trips Management')

@section('content')
<div class="space-y-6">
    {{-- Header Banner --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-stone-200 shadow-sm">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/10 text-amber-700 text-xs font-bold uppercase tracking-wider mb-1">
                <span>☀️ Day Trips Engine</span>
            </div>
            <h1 class="text-2xl font-black text-stone-900 tracking-tight">Day Trips & Excursions</h1>
            <p class="text-xs text-stone-500 mt-1">Manage same-day tours (Cultural, Waterfalls, Hiking & Day Safaris) without lodging.</p>
        </div>
        <div class="flex items-center gap-3 shrink-0">
            <a href="{{ route('admin.day-trips.create') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-stone-950 font-black px-5 py-3 rounded-xl text-xs uppercase tracking-wider shadow-md transition-all hover:scale-105">
                <span>+ Ongeza Day Trip Mpya</span>
            </a>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-sm">
            <span class="text-stone-400 text-[10px] font-bold uppercase tracking-wider block">Jumla ya Day Trips</span>
            <span class="text-2xl font-black text-stone-900 mt-1 block">{{ $totalTours }}</span>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-sm">
            <span class="text-stone-400 text-[10px] font-bold uppercase tracking-wider block">Zilizochapishwa (Published)</span>
            <span class="text-2xl font-black text-emerald-700 mt-1 block">{{ $publishedCount }}</span>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-sm">
            <span class="text-stone-400 text-[10px] font-bold uppercase tracking-wider block">Muswada (Drafts)</span>
            <span class="text-2xl font-black text-amber-700 mt-1 block">{{ $draftCount }}</span>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-sm">
            <span class="text-stone-400 text-[10px] font-bold uppercase tracking-wider block">Bei ya Wastani</span>
            <span class="text-2xl font-black text-amber-800 mt-1 block">${{ number_format($avgPrice, 2) }}</span>
        </div>
    </div>

    {{-- Filters & Search --}}
    <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-sm">
        <form method="GET" action="{{ route('admin.day-trips.index') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3">
            <div class="md:col-span-2">
                <label class="block text-[10px] font-bold uppercase tracking-wider text-stone-500 mb-1">Tafuta Day Trip</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Jina la tour au eneo..." class="w-full bg-stone-50 border border-stone-300 rounded-xl px-3.5 py-2 text-xs focus:ring-2 focus:ring-amber-500 outline-none">
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-stone-500 mb-1">Hali (Status)</label>
                <select name="status" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-3.5 py-2 text-xs focus:ring-2 focus:ring-amber-500 outline-none">
                    <option value="">Hali Zote</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published (Zilizochapishwa)</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft (Muswada)</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="w-full bg-stone-800 hover:bg-stone-900 text-white font-bold py-2 px-4 rounded-xl text-xs uppercase tracking-wider transition-colors shadow-xs">
                    Tafuta
                </button>
                @if(request()->anyFilled(['search', 'status']))
                    <a href="{{ route('admin.day-trips.index') }}" class="py-2 px-3 bg-stone-200 text-stone-700 font-bold rounded-xl text-xs hover:bg-stone-300">Reset</a>
                @endif
            </div>
        </form>
    </div>

    {{-- Alert Messages --}}
    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-xs font-bold flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- Table --}}
    <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-stone-100 border-b border-stone-200 text-stone-700 uppercase font-black tracking-wider text-[10px]">
                        <th class="p-3.5">Jina la Tour</th>
                        <th class="p-3.5">Aina / Muda</th>
                        <th class="p-3.5">Mahali pa Kuanzia</th>
                        <th class="p-3.5 text-right">Bei (Adult)</th>
                        <th class="p-3.5 text-right">Net Cost (Cost)</th>
                        <th class="p-3.5 text-center">Hali</th>
                        <th class="p-3.5 text-right">Vitendo</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($tours as $t)
                    @php
                        $marginAmount = (float) $t->price - (float) ($t->net_cost ?? 0);
                        $marginPct = (float) $t->price > 0 ? round(($marginAmount / (float) $t->price) * 100, 1) : 0;
                    @endphp
                    <tr class="hover:bg-stone-50/80 transition-colors">
                        <td class="p-3.5">
                            <div class="font-bold text-stone-900 text-sm">{{ $t->title }}</div>
                            <div class="text-[10px] text-stone-400 font-mono">{{ $t->slug }}</div>
                        </td>
                        <td class="p-3.5 font-medium text-stone-700">
                            <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-amber-100 text-amber-900">
                                {{ $t->duration_type === 'half_day' ? 'Nusu Siku' : 'Siku Nzima' }}
                            </span>
                        </td>
                        <td class="p-3.5 font-semibold text-stone-800">{{ $t->departure_location ?: 'Moshi / Arusha' }}</td>
                        <td class="p-3.5 text-right font-black text-amber-800 text-sm">${{ number_format($t->price, 2) }}</td>
                        <td class="p-3.5 text-right font-mono text-stone-600">
                            ${{ number_format((float) $t->net_cost, 2) }}
                            <span class="block text-[9px] font-bold {{ $marginPct < 20 ? 'text-rose-600' : 'text-emerald-700' }}">
                                Margin: {{ $marginPct }}%
                            </span>
                        </td>
                        <td class="p-3.5 text-center">
                            @if($t->is_published)
                                <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">Published</span>
                            @else
                                <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-300">Draft</span>
                            @endif
                        </td>
                        <td class="p-3.5 text-right whitespace-nowrap space-x-1">
                            <a href="{{ route('admin.day-trips.edit', $t) }}" class="inline-flex items-center gap-1 bg-stone-100 hover:bg-stone-200 text-stone-900 font-bold px-3 py-1.5 rounded-lg border border-stone-300">
                                Hariri (Edit)
                            </a>
                            <form method="POST" action="{{ route('admin.day-trips.duplicate', $t) }}" class="inline-block">
                                @csrf
                                <button type="submit" class="bg-amber-50 hover:bg-amber-100 text-amber-900 font-bold px-2.5 py-1.5 rounded-lg border border-amber-300">
                                    Duplicate
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-12 text-center text-stone-400 italic">Hakuna Day Trips zilizopatikana.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($tours->hasPages())
        <div class="p-4 border-t border-stone-200 bg-stone-50">
            {{ $tours->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
