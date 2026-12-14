@extends('admin.layouts.app')

@section('title', 'Tour Packages V2')
@section('page-title', 'Tour Packages Builder V2')

@section('content')
<div class="space-y-8">
    {{-- Header Banner --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 glass-card p-6 bg-gradient-to-r from-[#0d2818] via-[#061812] to-[#0d2818]">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-widest bg-amber-500/20 text-amber-300 border border-amber-400/30">V2 Builder</span>
                <span class="text-xs text-slate-400">Twina Safaris Admin</span>
            </div>
            <h2 class="font-serif text-2xl font-bold text-white">Tour Packages & Excursions</h2>
            <p class="text-xs text-slate-400 mt-1">Manage, build, and publish 17-section tour packages with real-time SEO scoring.</p>
        </div>
        <a href="{{ route('admin.tour-packages-v2.create') }}" class="btn-gold px-5 py-3 rounded-xl font-black text-xs uppercase tracking-widest flex items-center justify-center gap-2 shadow-lg shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Create Package V2</span>
        </a>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="glass-card p-5 border-l-4 border-amber-500">
            <p class="text-[10px] font-black uppercase text-slate-400 tracking-widest">Total Packages</p>
            <p class="text-3xl font-black text-white mt-1">{{ $stats['total'] }}</p>
        </div>
        <div class="glass-card p-5 border-l-4 border-emerald-500">
            <p class="text-[10px] font-black uppercase text-slate-400 tracking-widest">Published Live</p>
            <p class="text-3xl font-black text-emerald-400 mt-1">{{ $stats['published'] }}</p>
        </div>
        <div class="glass-card p-5 border-l-4 border-amber-400">
            <p class="text-[10px] font-black uppercase text-slate-400 tracking-widest">Draft Packages</p>
            <p class="text-3xl font-black text-amber-300 mt-1">{{ $stats['drafts'] }}</p>
        </div>
        <div class="glass-card p-5 border-l-4 border-sky-500">
            <p class="text-[10px] font-black uppercase text-slate-400 tracking-widest">Featured Packages</p>
            <p class="text-3xl font-black text-sky-300 mt-1">{{ $stats['featured'] }}</p>
        </div>
    </div>

    {{-- Filters & Search --}}
    <div class="glass-card p-5">
        <form method="GET" action="{{ route('admin.tour-packages-v2.index') }}" class="grid grid-cols-1 sm:grid-cols-3 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-[10px] font-black uppercase tracking-wider text-amber-300/80 mb-1">Search</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Title, slug or operator..." class="w-full rounded-xl border border-white/10 bg-[#061812] px-3.5 py-2 text-xs text-slate-100 placeholder-slate-500 focus:border-amber-400 focus:outline-none">
            </div>
            <div>
                <label class="block text-[10px] font-black uppercase tracking-wider text-amber-300/80 mb-1">Status</label>
                <select name="status" class="w-full rounded-xl border border-white/10 bg-[#061812] px-3.5 py-2 text-xs text-slate-100 focus:border-amber-400 focus:outline-none">
                    <option value="">All Statuses</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-black uppercase tracking-wider text-amber-300/80 mb-1">Category</label>
                <select name="category_id" class="w-full rounded-xl border border-white/10 bg-[#061812] px-3.5 py-2 text-xs text-slate-100 focus:border-amber-400 focus:outline-none">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="w-full py-2 px-4 bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs uppercase tracking-wider rounded-xl transition-all">Filter</button>
                <a href="{{ route('admin.tour-packages-v2.index') }}" class="py-2 px-3 bg-white/10 hover:bg-white/20 text-slate-300 text-xs font-bold rounded-xl transition-all">Clear</a>
            </div>
        </form>
    </div>

    {{-- Package Table --}}
    <div class="glass-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-white/[0.04] border-b border-white/10 text-amber-300/80 text-[10px] font-black uppercase tracking-widest">
                        <th class="p-4">Package Title</th>
                        <th class="p-4">Category</th>
                        <th class="p-4">Duration</th>
                        <th class="p-4">From Price</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10 text-slate-200">
                    @forelse($packages as $pkg)
                        <tr class="hover:bg-white/[0.02] transition-colors">
                            <td class="p-4">
                                <div class="font-bold text-sm text-white">{{ $pkg->title }}</div>
                                <div class="text-[10px] text-slate-400 font-mono mt-0.5">{{ $pkg->slug }}</div>
                            </td>
                            <td class="p-4">
                                <span class="px-2 py-0.5 rounded-lg bg-white/5 border border-white/10 text-slate-300 text-[11px]">{{ $pkg->category?->name ?? $pkg->tour_type ?? 'Unassigned' }}</span>
                            </td>
                            <td class="p-4 font-mono">
                                {{ $pkg->duration_days }} Days / {{ $pkg->duration_nights ?: max(0, $pkg->duration_days - 1) }} Nights
                            </td>
                            <td class="p-4 font-bold text-amber-300">
                                ${{ number_format((float) $pkg->price, 2) }}
                            </td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider {{ $pkg->is_published ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' : 'bg-amber-500/20 text-amber-300 border border-amber-500/30' }}">
                                    {{ $pkg->is_published ? 'Published' : 'Draft' }}
                                </span>
                            </td>
                            <td class="p-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.tour-packages-v2.edit', ['tour' => $pkg->slug ?: $pkg->id]) }}" class="px-3 py-1.5 rounded-lg bg-amber-500/20 hover:bg-amber-500/30 border border-amber-400/30 text-amber-300 font-bold text-[11px] transition-all">Edit V2</a>
                                    <form method="POST" action="{{ route('admin.tour-packages-v2.toggle-publish', ['tour' => $pkg->slug ?: $pkg->id]) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg border border-white/15 text-slate-300 hover:text-white text-[11px] font-bold">
                                            {{ $pkg->is_published ? 'Unpublish' : 'Publish' }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.tour-packages-v2.duplicate', ['tour' => $pkg->slug ?: $pkg->id]) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg border border-white/15 text-slate-300 hover:text-white text-[11px] font-bold">Duplicate</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.tour-packages-v2.destroy', ['tour' => $pkg->slug ?: $pkg->id]) }}" class="inline" onsubmit="return confirm('Delete this package permanently?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg border border-red-500/30 bg-red-500/10 text-red-300 hover:bg-red-500/20 text-[11px] font-bold">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-slate-400">
                                No packages found. Click <a href="{{ route('admin.tour-packages-v2.create') }}" class="text-amber-300 underline font-bold">Create Package V2</a> to build your first 17-section tour package.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($packages->hasPages())
            <div class="p-4 border-t border-white/10">
                {{ $packages->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
