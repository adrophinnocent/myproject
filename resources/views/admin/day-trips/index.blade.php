@extends('admin.layouts.app')

@section('title', 'Day Trips Management')
@section('page-title', 'Day Trips & Excursions')

@section('content')
<div class="space-y-6">
    {{-- Header Banner --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl border border-stone-200 shadow-sm">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/10 text-amber-800 text-xs font-bold uppercase tracking-wider mb-1">
                <span>☀️ Day Trips Engine</span>
            </div>
            <h1 class="text-2xl font-black text-stone-900 tracking-tight">Day Trips & Excursions</h1>
            <p class="text-xs text-stone-500 mt-1">Manage same-day tours (Cultural, Waterfalls, Hiking & Day Safaris) without hotel lodging.</p>
        </div>
        <div class="flex items-center gap-3 shrink-0">
            <a href="{{ route('admin.day-trips.create') }}" class="btn-gold px-6 py-3 rounded-2xl font-black text-xs uppercase tracking-wider shadow-md inline-flex items-center gap-2">
                <span>+ Add New Day Trip</span>
            </a>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-3xl border border-stone-200 shadow-xs">
            <span class="text-stone-400 text-[10px] font-bold uppercase tracking-wider block">Total Day Trips</span>
            <span class="text-2xl font-black text-stone-900 mt-1 block">{{ $totalTours }}</span>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-stone-200 shadow-xs">
            <span class="text-stone-400 text-[10px] font-bold uppercase tracking-wider block">Published Tours</span>
            <span class="text-2xl font-black text-emerald-700 mt-1 block">{{ $publishedCount }}</span>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-stone-200 shadow-xs">
            <span class="text-stone-400 text-[10px] font-bold uppercase tracking-wider block">Draft Tours</span>
            <span class="text-2xl font-black text-amber-700 mt-1 block">{{ $draftCount }}</span>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-stone-200 shadow-xs">
            <span class="text-stone-400 text-[10px] font-bold uppercase tracking-wider block">Average Selling Price</span>
            <span class="text-2xl font-black text-amber-800 mt-1 block">${{ number_format($avgPrice, 2) }}</span>
        </div>
    </div>

    {{-- Filters & Search --}}
    <div class="bg-white p-5 rounded-3xl border border-stone-200 shadow-xs">
        <form method="GET" action="{{ route('admin.day-trips.index') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3 text-xs">
            <div class="md:col-span-2">
                <label class="block text-[10px] font-bold uppercase tracking-wider text-stone-500 mb-1">Search Day Trip</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by title, location..." class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-2.5 font-semibold text-stone-800 outline-none focus:border-amber-500">
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-stone-500 mb-1">Status</label>
                <select name="status" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-2.5 font-semibold text-stone-800 outline-none focus:border-amber-500">
                    <option value="">All Statuses</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="w-full btn-gold py-2.5 px-4 rounded-xl font-black text-xs uppercase tracking-wider shadow-xs">
                    Search
                </button>
                @if(request()->anyFilled(['search', 'status']))
                    <a href="{{ route('admin.day-trips.index') }}" class="py-2.5 px-3 bg-stone-100 text-stone-700 font-bold rounded-xl hover:bg-stone-200 text-center">Reset</a>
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
    <div class="bg-white rounded-3xl border border-stone-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs text-stone-700">
                <thead>
                    <tr class="bg-stone-50 border-b border-stone-200 text-stone-500 uppercase font-black tracking-wider text-[10px]">
                        <th class="p-4">Tour Title</th>
                        <th class="p-4">Duration & Type</th>
                        <th class="p-4">Departure Location</th>
                        <th class="p-4 text-right">Adult Price (USD)</th>
                        <th class="p-4 text-right">🔒 Net Cost (USD)</th>
                        <th class="p-4 text-center">Status</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($tours as $t)
                    @php
                        $marginAmount = (float) $t->price - (float) ($t->net_cost ?? 0);
                        $marginPct = (float) $t->price > 0 ? round(($marginAmount / (float) $t->price) * 100, 1) : 0;
                    @endphp
                    <tr class="hover:bg-stone-50/70 transition-colors">
                        <td class="p-4">
                            <div class="font-bold text-stone-900 text-sm">{{ $t->title }}</div>
                            <div class="text-[10px] text-stone-400 font-mono">{{ $t->slug }}</div>
                        </td>
                        <td class="p-4 font-medium">
                            <span class="inline-block px-2.5 py-1 rounded-md text-[10px] font-bold uppercase bg-stone-100 text-stone-800">
                                {{ $t->duration_type === 'half_day' ? 'Half Day' : 'Full Day' }}
                            </span>
                        </td>
                        <td class="p-4 font-semibold text-stone-800">{{ $t->departure_location ?: 'Moshi / Arusha' }}</td>
                        <td class="p-4 text-right font-mono font-black text-stone-900 text-sm">${{ number_format($t->price, 2) }}</td>
                        <td class="p-4 text-right font-mono text-stone-600">
                            ${{ number_format((float) $t->net_cost, 2) }}
                            <span class="block text-[9px] font-bold {{ $marginPct < 20 ? 'text-rose-600' : 'text-emerald-700' }}">
                                Margin: {{ $marginPct }}%
                            </span>
                        </td>
                        <td class="p-4 text-center">
                            @if($t->is_published)
                                <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300 uppercase">Published</span>
                            @else
                                <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-300 uppercase">Draft</span>
                            @endif
                        </td>
                        <td class="p-4 text-right whitespace-nowrap">
                            <div class="flex items-center justify-end gap-1.5">
                                {{-- View Live Button --}}
                                <a href="{{ route('day-trips.show', $t->slug) }}" target="_blank" title="View Live"
                                   class="px-2.5 py-1.5 bg-stone-100 hover:bg-stone-200 text-stone-800 font-bold rounded-lg border border-stone-200 text-[11px]">
                                    View ↗
                                </a>

                                {{-- Edit Button --}}
                                <a href="{{ route('admin.day-trips.edit', $t->slug ?: $t->id) }}" title="Edit Tour"
                                   class="px-2.5 py-1.5 bg-stone-100 hover:bg-stone-200 text-stone-900 font-bold rounded-lg border border-stone-300 text-[11px]">
                                    Edit
                                </a>

                                {{-- Publish / Unpublish Toggle --}}
                                <form method="POST" action="{{ route('admin.day-trips.toggle-publish', $t) }}" class="inline">
                                    @csrf
                                    <button type="submit"
                                            class="px-2.5 py-1.5 rounded-lg font-bold text-[11px] border transition-colors {{ $t->is_published ? 'bg-amber-50 text-amber-900 border-amber-300 hover:bg-amber-100' : 'bg-emerald-50 text-emerald-900 border-emerald-300 hover:bg-emerald-100' }}">
                                        {{ $t->is_published ? 'Unpublish' : 'Publish' }}
                                    </button>
                                </form>

                                {{-- Duplicate Button --}}
                                <form method="POST" action="{{ route('admin.day-trips.duplicate', $t) }}" class="inline">
                                    @csrf
                                    <button type="submit" title="Duplicate Tour"
                                            class="px-2.5 py-1.5 bg-stone-100 hover:bg-stone-200 text-stone-800 font-bold rounded-lg border border-stone-200 text-[11px]">
                                        Copy
                                    </button>
                                </form>

                                {{-- Delete Button --}}
                                <form method="POST" action="{{ route('admin.day-trips.destroy', $t) }}" onsubmit="return confirm('Are you sure you want to delete this day trip?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Delete Tour"
                                            class="px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold rounded-lg border border-rose-200 text-[11px]">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-16 text-center text-stone-400 italic">No Day Trips found. Click "+ Add New Day Trip" to create one.</td>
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
