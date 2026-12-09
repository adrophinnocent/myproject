@extends('admin.layouts.app')

@section('title', 'Brochure Leads & Enquiries')

@section('content')
<div class="space-y-6">
    {{-- Header Banner --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-stone-200 shadow-sm">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/10 text-amber-700 text-xs font-bold uppercase tracking-wider mb-1">
                <span>📄 Lead Capture System</span>
            </div>
            <h1 class="text-2xl font-black text-stone-900 tracking-tight">Brochure Leads & Downloads</h1>
            <p class="text-xs text-stone-500 mt-1">Manage customer enquiry leads, package interest history, and email delivery status.</p>
        </div>
        <div class="flex items-center gap-3 shrink-0">
            <a href="{{ route('admin.brochure-leads.export', request()->query()) }}" class="inline-flex items-center gap-2 bg-stone-100 hover:bg-stone-200 text-stone-800 font-bold px-4 py-2.5 rounded-xl text-xs transition-all border border-stone-300">
                <svg class="w-4 h-4 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Export CSV</span>
            </a>
        </div>
    </div>

    {{-- Summary Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-sm">
            <p class="text-[10px] font-bold uppercase tracking-wider text-stone-500 mb-1">Total Requests</p>
            <p class="text-2xl font-black text-stone-900">{{ $leads->total() }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-sm">
            <p class="text-[10px] font-bold uppercase tracking-wider text-stone-500 mb-1">New Leads</p>
            <p class="text-2xl font-black text-amber-700">{{ $leads->where('status', 'new')->count() }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-sm">
            <p class="text-[10px] font-bold uppercase tracking-wider text-stone-500 mb-1">Booked</p>
            <p class="text-2xl font-black text-emerald-700">{{ $leads->where('status', 'booked')->count() }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-sm">
            <p class="text-[10px] font-bold uppercase tracking-wider text-stone-500 mb-1">This Page</p>
            <p class="text-2xl font-black text-stone-700">{{ $leads->count() }}</p>
        </div>
    </div>

    {{-- Filters & Search --}}
    <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-sm">
        <form method="GET" action="{{ route('admin.brochure-leads.index') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-7 gap-3">
            {{-- Search --}}
            <div class="md:col-span-2">
                <label class="block text-[10px] font-bold uppercase tracking-wider text-stone-500 mb-1">Search Email or Package</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Email, package..." class="w-full bg-stone-50 border border-stone-300 rounded-xl px-3.5 py-2 text-xs focus:ring-2 focus:ring-amber-500 outline-none">
            </div>

            {{-- Status Filter --}}
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-stone-500 mb-1">Lead Status</label>
                <select name="status" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-3.5 py-2 text-xs focus:ring-2 focus:ring-amber-500 outline-none">
                    <option value="">All Statuses</option>
                    @foreach($statuses as $key => $label)
                        <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Date From --}}
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-stone-500 mb-1">Date From</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-3.5 py-2 text-xs focus:ring-2 focus:ring-amber-500 outline-none">
            </div>

            {{-- Date To --}}
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-stone-500 mb-1">Date To</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-3.5 py-2 text-xs focus:ring-2 focus:ring-amber-500 outline-none">
            </div>

            {{-- Filter Button --}}
            <div class="flex items-end gap-2">
                <button type="submit" class="w-full bg-amber-600 hover:bg-amber-700 text-white font-bold py-2 px-4 rounded-xl text-xs uppercase tracking-wider transition-colors shadow-xs">
                    Filter
                </button>
                @if(request()->anyFilled(['search', 'status', 'date_from', 'date_to']))
                    <a href="{{ route('admin.brochure-leads.index') }}" class="py-2 px-3 bg-stone-200 text-stone-700 font-bold rounded-xl text-xs hover:bg-stone-300 transition-colors">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Alert Messages --}}
    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-xs font-bold flex items-center gap-2 shadow-xs">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- Leads Table --}}
    <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-stone-100 border-b border-stone-200 text-stone-700 uppercase font-black tracking-wider text-[10px]">
                        <th class="p-3.5">Email Address</th>
                        <th class="p-3.5">Package Requested</th>
                        <th class="p-3.5 text-center">Downloads</th>
                        <th class="p-3.5">Status</th>
                        <th class="p-3.5">Linked Booking / Quote</th>
                        <th class="p-3.5">Submission Date</th>
                        <th class="p-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($leads as $lead)
                    @php
                        $latestDl = $lead->downloads->first();
                        $statusBadgeClass = match($lead->status) {
                            'booked' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                            'quotation_sent' => 'bg-blue-100 text-blue-800 border-blue-300',
                            'interested' => 'bg-amber-100 text-amber-900 border-amber-300',
                            'contacted' => 'bg-purple-100 text-purple-800 border-purple-300',
                            'not_interested' => 'bg-stone-200 text-stone-700 border-stone-300',
                            default => 'bg-amber-500/10 text-amber-700 border-amber-300',
                        };
                    @endphp
                    <tr class="hover:bg-stone-50/80 transition-colors">
                        {{-- Email --}}
                        <td class="p-3.5">
                            <div class="font-bold text-stone-900 font-mono text-[12px]">{{ $lead->email }}</div>
                            @if($lead->name)
                                <div class="text-[10px] text-stone-500">{{ $lead->name }}</div>
                            @endif
                        </td>

                        {{-- Package --}}
                        <td class="p-3.5 font-semibold text-stone-800 max-w-xs truncate">
                            {{ $latestDl ? $latestDl->package_title : 'N/A' }}
                        </td>

                        {{-- Downloads count --}}
                        <td class="p-3.5 text-center">
                            <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-amber-100 text-amber-900 font-black text-[11px]">
                                {{ $lead->download_count }}
                            </span>
                        </td>

                        {{-- Status dropdown form --}}
                        <td class="p-3.5">
                            <form method="POST" action="{{ route('admin.brochure-leads.update-status', $lead) }}" class="inline-block">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()" class="text-[11px] font-bold px-2 py-1 rounded-lg border {{ $statusBadgeClass }} outline-none cursor-pointer">
                                    @foreach($statuses as $val => $lbl)
                                        <option value="{{ $val }}" {{ $lead->status === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>

                        {{-- Linked Booking or Quote --}}
                        <td class="p-3.5">
                            @if($lead->booking)
                                <a href="{{ route('admin.bookings.show', $lead->booking) }}" class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2 py-1 rounded-md border border-emerald-200 hover:underline">
                                    <span>🛒 {{ $lead->booking->booking_reference }}</span>
                                </a>
                            @elseif($lead->quotation)
                                <a href="{{ route('admin.trip-plans.show', $lead->quotation) }}" class="inline-flex items-center gap-1 text-[11px] font-bold text-blue-700 bg-blue-50 px-2 py-1 rounded-md border border-blue-200 hover:underline">
                                    <span>📋 Quote #{{ $lead->quotation->id }}</span>
                                </a>
                            @else
                                <span class="text-stone-400 italic text-[11px]">No booking yet</span>
                            @endif
                        </td>

                        {{-- Request Date --}}
                        <td class="p-3.5 text-stone-500 text-[11px] whitespace-nowrap">
                            {{ $lead->created_at->format('M d, Y') }}
                            <span class="block text-[9px] text-stone-400">{{ $lead->created_at->format('H:i') }}</span>
                        </td>

                        {{-- Actions --}}
                        <td class="p-3.5 text-right whitespace-nowrap">
                            <a href="{{ route('admin.brochure-leads.show', $lead) }}" class="inline-flex items-center gap-1 bg-amber-50 hover:bg-amber-100 text-amber-800 font-bold px-3 py-1.5 rounded-lg border border-amber-200 transition-colors">
                                View History
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-12 text-center text-stone-400 italic">
                            No brochure leads found matching your criteria.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($leads->hasPages())
        <div class="p-4 border-t border-stone-200 bg-stone-50">
            {{ $leads->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
