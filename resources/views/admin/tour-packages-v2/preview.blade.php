@extends('admin.layouts.app')

@section('title', 'V2 Package Preview - ' . $tour->title)
@section('page-title', 'V2 Package Preview')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="glass-card p-6 border-l-4 border-amber-500 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-widest bg-amber-500/20 text-amber-300 border border-amber-400/30">V2 Preview</span>
            <h2 class="font-serif text-2xl font-bold text-white mt-1">{{ $tour->title }}</h2>
            <p class="text-xs text-slate-400 mt-1">Slug: <code class="text-amber-300">{{ $tour->slug }}</code> · Status: <span class="font-bold text-emerald-400">{{ $tour->is_published ? 'Published' : 'Draft' }}</span></p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('admin.tour-packages-v2.edit', $tour) }}" class="btn-gold px-4 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider">Edit in Builder V2</a>
            <a href="{{ route('admin.tour-packages-v2.index') }}" class="px-4 py-2.5 rounded-xl border border-white/15 text-slate-300 hover:text-white text-xs font-bold">Back to List</a>
        </div>
    </div>

    <div class="glass-card p-6 space-y-6 text-slate-200">
        <div>
            <h3 class="font-serif text-xl text-amber-300">Package Overview</h3>
            <p class="text-sm mt-2 text-slate-300 leading-relaxed">{{ $tour->short_description ?: 'No short description entered.' }}</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 pt-4 border-t border-white/10 text-xs">
            <div>
                <span class="block text-[10px] font-black uppercase text-slate-400 tracking-wider">Duration</span>
                <span class="font-bold text-white">{{ $tour->duration_days }} Days / {{ $tour->duration_nights ?: max(0, $tour->duration_days - 1) }} Nights</span>
            </div>
            <div>
                <span class="block text-[10px] font-black uppercase text-slate-400 tracking-wider">From Price</span>
                <span class="font-bold text-amber-300">${{ number_format((float) $tour->price, 2) }}</span>
            </div>
            <div>
                <span class="block text-[10px] font-black uppercase text-slate-400 tracking-wider">Category</span>
                <span class="font-bold text-white">{{ $tour->category?->name ?? 'Safari' }}</span>
            </div>
            <div>
                <span class="block text-[10px] font-black uppercase text-slate-400 tracking-wider">Destination</span>
                <span class="font-bold text-white">{{ $tour->destination?->name ?? 'Tanzania' }}</span>
            </div>
        </div>

        @if(!empty($tour->itinerary))
            <div class="pt-6 border-t border-white/10 space-y-4">
                <h3 class="font-serif text-xl text-amber-300">Day-by-Day Itinerary</h3>
                <div class="space-y-3">
                    @foreach((array) $tour->itinerary as $idx => $day)
                        <div class="p-4 rounded-xl border border-white/10 bg-[#061812]/60">
                            <div class="font-bold text-amber-200 text-sm">Day {{ $idx + 1 }}: {{ $day['title'] ?? '' }}</div>
                            <p class="text-xs text-slate-300 mt-1 leading-relaxed">{{ $day['description'] ?? '' }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
