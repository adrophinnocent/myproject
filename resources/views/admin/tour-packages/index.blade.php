@extends('admin.layouts.app')

@section('title', 'Guest Packages')
@section('page-title', 'Guest Packages')

@section('content')
<div class="space-y-6" x-data="{ filterOpen: true }">
    {{-- Header --}}
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <p class="text-[10px] font-black uppercase tracking-[0.3em] text-amber-400/80 mb-1">Product Catalogue</p>
            <h2 class="font-serif text-3xl font-bold text-white">Guest Packages</h2>
            <p class="text-sm text-slate-400 mt-1 max-w-2xl">
                Create complete sellable holiday packages on top of your tours and safaris. Blank content inherits from the parent Tour, while overrides take priority.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <button type="button" @click="filterOpen = !filterOpen" class="neo-btn px-4 py-2.5 rounded-xl text-[11px] font-black uppercase tracking-wider inline-flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                Filters
            </button>
            <a href="{{ route('admin.tour-packages.create') }}" class="btn-gold px-5 py-2.5 rounded-xl font-black text-[11px] uppercase tracking-wider inline-flex items-center gap-2 shadow-lg">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                Create Package
            </a>
        </div>
    </div>

    {{-- Summary cards --}}
    <div class="grid grid-cols-2 xl:grid-cols-4 gap-4">
        @foreach([
            ['label' => 'Total Packages', 'value' => $stats['total'], 'tone' => 'text-white'],
            ['label' => 'Published', 'value' => $stats['published'], 'tone' => 'text-emerald-300'],
            ['label' => 'Drafts', 'value' => $stats['drafts'], 'tone' => 'text-amber-300'],
            ['label' => 'Featured', 'value' => $stats['featured'], 'tone' => 'text-amber-200'],
        ] as $card)
            <div class="glass-card p-5">
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ $card['label'] }}</p>
                <p class="font-serif text-3xl font-bold mt-1 {{ $card['tone'] }}">{{ $card['value'] }}</p>
            </div>
        @endforeach
    </div>

    @if(session('error'))
        <div class="p-4 rounded-2xl bg-rose-950/70 border border-rose-500/40 text-rose-200 text-xs font-bold flex items-start gap-3">
            <span class="text-rose-400 text-base leading-none">!</span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- Filters --}}
    <div x-show="filterOpen" x-cloak class="glass-card p-5">
        <form action="{{ route('admin.tour-packages.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-3">
            <div class="xl:col-span-2">
                <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1.5">Search</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Package name, slug or tagline"
                       class="w-full rounded-xl border border-white/10 bg-[#061812] px-4 py-2.5 text-xs text-white placeholder-slate-500 focus:border-amber-400 focus:outline-none">
            </div>

            <div>
                <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1.5">Parent type</label>
                <select name="parent_type" class="w-full rounded-xl border border-white/10 bg-[#061812] px-4 py-2.5 text-xs text-white focus:border-amber-400 focus:outline-none">
                    <option value="">All parents</option>
                    <option value="tour" @selected(request('parent_type') === 'tour')>Tours</option>
                    <option value="safari" @selected(request('parent_type') === 'safari')>Safaris</option>
                </select>
            </div>

            <div>
                <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1.5">Publication</label>
                <select name="status" class="w-full rounded-xl border border-white/10 bg-[#061812] px-4 py-2.5 text-xs text-white focus:border-amber-400 focus:outline-none">
                    <option value="">All statuses</option>
                    <option value="published" @selected(request('status') === 'published')>Published</option>
                    <option value="draft" @selected(request('status') === 'draft')>Draft</option>
                </select>
            </div>

            <div>
                <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1.5">Tour</label>
                <select name="tour_id" class="w-full rounded-xl border border-white/10 bg-[#061812] px-4 py-2.5 text-xs text-white focus:border-amber-400 focus:outline-none">
                    <option value="">All tours</option>
                    @foreach($tours as $t)
                        <option value="{{ $t->id }}" @selected((string) request('tour_id') === (string) $t->id)>{{ $t->title }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1.5">Safari</label>
                <select name="safari_id" class="w-full rounded-xl border border-white/10 bg-[#061812] px-4 py-2.5 text-xs text-white focus:border-amber-400 focus:outline-none">
                    <option value="">All safaris</option>
                    @foreach($safaris as $s)
                        <option value="{{ $s->id }}" @selected((string) request('safari_id') === (string) $s->id)>{{ $s->title }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1.5">Featured</label>
                <select name="featured" class="w-full rounded-xl border border-white/10 bg-[#061812] px-4 py-2.5 text-xs text-white focus:border-amber-400 focus:outline-none">
                    <option value="">All packages</option>
                    <option value="featured" @selected(request('featured') === 'featured')>Featured only</option>
                    <option value="standard" @selected(request('featured') === 'standard')>Not featured</option>
                </select>
            </div>

            <div>
                <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1.5">Sort</label>
                <select name="sort" class="w-full rounded-xl border border-white/10 bg-[#061812] px-4 py-2.5 text-xs text-white focus:border-amber-400 focus:outline-none">
                    <option value="sort_order" @selected(request('sort', 'sort_order') === 'sort_order')>Display order</option>
                    <option value="name" @selected(request('sort') === 'name')>Name A–Z</option>
                    <option value="price_high" @selected(request('sort') === 'price_high')>Price high to low</option>
                    <option value="price_low" @selected(request('sort') === 'price_low')>Price low to high</option>
                    <option value="newest" @selected(request('sort') === 'newest')>Newest first</option>
                    <option value="oldest" @selected(request('sort') === 'oldest')>Oldest first</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="btn-gold px-5 py-2.5 rounded-xl font-black text-[11px] uppercase tracking-wider">Apply</button>
                <a href="{{ route('admin.tour-packages.index') }}" class="px-5 py-2.5 rounded-xl border border-white/15 text-slate-300 hover:text-white hover:border-amber-400/50 text-[11px] font-bold">Reset</a>
            </div>
        </form>
    </div>

    {{-- Reorder form (inputs in the table use the form attribute) --}}
    <form id="package-order-form" method="POST" action="{{ route('admin.tour-packages.reorder') }}">
        @csrf
    </form>

    {{-- Listing --}}
    <div class="glass-card overflow-hidden">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-5 py-4 border-b border-white/10">
            <div>
                <h3 class="font-serif text-xl font-bold text-white">All packages</h3>
                <p class="text-[11px] text-slate-400 mt-0.5">{{ $packages->total() }} package{{ $packages->total() === 1 ? '' : 's' }} found</p>
            </div>
            <button type="submit" form="package-order-form" class="neo-btn px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-wider">
                Save display order
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1100px] text-left text-xs">
                <thead class="bg-[#051610]/80 border-b border-white/10 text-[10px] font-black uppercase tracking-widest text-slate-400">
                    <tr>
                        <th class="px-4 py-3.5 w-16">Order</th>
                        <th class="px-4 py-3.5">Package</th>
                        <th class="px-4 py-3.5">Parent</th>
                        <th class="px-4 py-3.5">Price</th>
                        <th class="px-4 py-3.5">Content</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5">Featured</th>
                        <th class="px-4 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($packages as $pkg)
                        @php
                            $cover = $pkg->cover_image ? $pkg->imageUrl($pkg->cover_image) : null;
                            $parentTitle = $pkg->tour?->title ?? $pkg->safari?->title;
                            $parentType = $pkg->safari_id ? 'Safari' : 'Tour';
                        @endphp
                        <tr class="align-top hover:bg-white/[0.03] transition-colors">
                            <td class="px-4 py-4">
                                <input type="number" min="0" form="package-order-form" name="sort_order[{{ $pkg->id }}]"
                                       value="{{ old('sort_order.'.$pkg->id, $pkg->sort_order) }}"
                                       class="w-16 rounded-lg border border-white/10 bg-[#061812] px-2 py-1.5 text-center text-xs font-bold text-amber-300 focus:border-amber-400 focus:outline-none"
                                       aria-label="Display order for {{ $pkg->name }}">
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex items-start gap-3">
                                    <div class="w-14 h-14 rounded-xl overflow-hidden bg-[#0b2b21] border border-white/10 shrink-0 flex items-center justify-center">
                                        @if($cover)
                                            <img src="{{ $cover }}" alt="" class="w-full h-full object-cover">
                                        @else
                                            <svg class="w-6 h-6 text-amber-400/60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-bold text-sm text-white truncate max-w-[260px]">{{ $pkg->name }}</p>
                                        <p class="text-[10px] text-slate-500 font-mono truncate max-w-[260px]">/{{ $pkg->slug }}</p>
                                        @if($pkg->tagline)
                                            <p class="text-[11px] text-slate-400 line-clamp-1 mt-0.5">{{ $pkg->tagline }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                @if($parentTitle)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $parentType === 'Safari' ? 'bg-sky-500/10 text-sky-300 border-sky-400/25' : 'bg-amber-500/10 text-amber-300 border-amber-400/25' }}">
                                        {{ $parentType }}
                                    </span>
                                    <p class="text-[11px] text-slate-300 mt-1.5 max-w-[190px] leading-snug">{{ $parentTitle }}</p>
                                @else
                                    <span class="text-rose-300 text-[11px] font-bold">No parent assigned</span>
                                @endif
                            </td>
                            <td class="px-4 py-4">
                                <p class="font-mono font-bold text-sm text-white">{{ $pkg->formatted_selling_price }}</p>
                                @if((float) $pkg->selling_price <= 0)
                                    <p class="text-[10px] text-amber-400/80 mt-1">Inherited / not set</p>
                                @endif
                            </td>
                            <td class="px-4 py-4 text-[11px] text-slate-300 space-y-1">
                                <p><span class="text-slate-500">Itinerary:</span> {{ $pkg->itinerary_days_count }} day{{ $pkg->itinerary_days_count === 1 ? '' : 's' }}</p>
                                <p><span class="text-slate-500">Translations:</span> {{ max(0, $pkg->translations_count ?? 0) }}</p>
                            </td>
                            <td class="px-4 py-4">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider {{ $pkg->is_published ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-400/30' : 'bg-slate-500/10 text-slate-300 border border-slate-400/20' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $pkg->is_published ? 'bg-emerald-400' : 'bg-slate-400' }}"></span>
                                    {{ $pkg->is_published ? 'Published' : 'Draft' }}
                                </span>
                                @if(! $pkg->is_active)
                                    <p class="text-[10px] text-rose-300 mt-1.5">Disabled</p>
                                @endif
                                @if($pkg->published_at)
                                    <p class="text-[10px] text-slate-500 mt-1">{{ $pkg->published_at->format('M j, Y') }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-4">
                                <form method="POST" action="{{ route('admin.tour-packages.toggle-feature', $pkg) }}">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg border text-[10px] font-black uppercase tracking-wider transition-colors {{ $pkg->is_featured ? 'bg-amber-500/20 text-amber-200 border-amber-400/40 hover:bg-amber-500/30' : 'bg-transparent text-slate-400 border-white/10 hover:text-amber-300 hover:border-amber-400/40' }}">
                                        <svg class="w-3.5 h-3.5" fill="{{ $pkg->is_featured ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.196-1.538-1.117l1.518-4.675a1 1 0 00-.363-1.118L2.98 10.1c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                                        {{ $pkg->is_featured ? 'Featured' : 'Set featured' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex flex-wrap items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.tour-packages.preview', $pkg) }}" target="_blank"
                                       class="px-2.5 py-1.5 rounded-lg bg-white/5 hover:bg-white/10 text-slate-200 text-[10px] font-bold border border-white/10" title="Preview package">Preview</a>
                                    <a href="{{ route('admin.tour-packages.edit', $pkg) }}"
                                       class="px-2.5 py-1.5 rounded-lg bg-amber-500/15 hover:bg-amber-500/25 text-amber-200 text-[10px] font-bold border border-amber-400/30">Edit</a>
                                    <form method="POST" action="{{ route('admin.tour-packages.duplicate', $pkg) }}">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-white/5 hover:bg-white/10 text-slate-200 text-[10px] font-bold border border-white/10" title="Duplicate as a draft">Duplicate</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.tour-packages.toggle-publish', $pkg) }}">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg text-[10px] font-bold border {{ $pkg->is_published ? 'bg-slate-500/10 text-slate-300 border-white/10 hover:text-amber-300' : 'bg-emerald-500/15 text-emerald-200 border-emerald-400/30 hover:bg-emerald-500/25' }}">
                                            {{ $pkg->is_published ? 'Unpublish' : 'Publish' }}
                                        </button>
                                    </form>
                                    @if($pkg->bookings_count > 0)
                                        <span class="px-2.5 py-1.5 rounded-lg bg-white/5 text-slate-500 text-[10px] font-bold border border-white/5 cursor-not-allowed" title="This package is referenced by {{ $pkg->bookings_count }} booking(s) and cannot be deleted. Unpublish it instead.">
                                            Protected
                                        </span>
                                    @else
                                        <form method="POST" action="{{ route('admin.tour-packages.destroy', $pkg) }}"
                                              onsubmit="return confirm('Delete “{{ addslashes($pkg->name) }}”? This permanently removes the package, its itinerary and translations. This cannot be undone.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-rose-500/10 hover:bg-rose-500/20 text-rose-300 text-[10px] font-bold border border-rose-400/20">Delete</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-20 text-center">
                                <div class="mx-auto w-16 h-16 rounded-2xl bg-amber-500/10 border border-amber-400/20 flex items-center justify-center mb-4">
                                    <svg class="w-8 h-8 text-amber-400/70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                </div>
                                <p class="font-serif text-xl text-white">No guest packages found</p>
                                <p class="text-xs text-slate-400 mt-1">
                                    {{ request()->hasAny(['search', 'status', 'tour_id', 'safari_id', 'featured']) ? 'Try clearing the filters, or create a new package.' : 'Create your first complete guest package.' }}
                                </p>
                                <a href="{{ route('admin.tour-packages.create') }}" class="btn-gold inline-flex mt-5 px-5 py-2.5 rounded-xl font-black text-[11px] uppercase tracking-wider">Create Package</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($packages->hasPages())
            <div class="px-5 py-4 border-t border-white/10">
                {{ $packages->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
