@extends('admin.layouts.app')

@section('title', 'Lead Details - ' . $brochureLead->name)

@section('content')
<div class="space-y-6 max-w-5xl mx-auto">
    {{-- Back Link & Title --}}
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.brochure-leads.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-stone-600 hover:text-amber-600 transition-colors">
            <span>← Back to Brochure Leads</span>
        </a>
        <div class="text-right">
            <span class="text-xs text-stone-400">Lead ID: #{{ $brochureLead->id }}</span>
        </div>
    </div>

    {{-- Main Lead Info Card --}}
    <div class="bg-white rounded-2xl p-6 border border-stone-200 shadow-sm space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-stone-100">
            <div>
                <h1 class="text-2xl font-black text-stone-900">{{ $brochureLead->name }}</h1>
                <p class="text-xs font-mono text-amber-700 mt-0.5">{{ $brochureLead->email }}</p>
                @if($brochureLead->phone || $brochureLead->country)
                    <p class="text-xs text-stone-500 mt-1">
                        {{ $brochureLead->phone ?: '' }}
                        @if($brochureLead->phone && $brochureLead->country) · @endif
                        {{ $brochureLead->country ?: '' }}
                    </p>
                @endif
            </div>
            <div class="flex items-center gap-3">
                <form method="POST" action="{{ route('admin.brochure-leads.update-status', $brochureLead) }}">
                    @csrf
                    @method('PATCH')
                    <label class="block text-[10px] font-bold uppercase text-stone-400 mb-0.5">Update Lead Status</label>
                    <select name="status" onchange="this.form.submit()" class="text-xs font-bold px-3 py-1.5 rounded-xl border border-amber-300 bg-amber-50 text-amber-900 outline-none cursor-pointer">
                        @foreach($statuses as $val => $lbl)
                            <option value="{{ $val }}" {{ $brochureLead->status === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 text-xs">
            <div>
                <span class="text-stone-400 font-bold uppercase block text-[10px]">Total Brochure Downloads</span>
                <span class="text-xl font-black text-stone-900 mt-0.5 block">{{ $brochureLead->download_count }}</span>
            </div>
            <div>
                <span class="text-stone-400 font-bold uppercase block text-[10px]">Preferred Language</span>
                <span class="text-sm font-bold text-stone-800 mt-0.5 block uppercase">{{ $brochureLead->preferred_language ?: 'EN' }}</span>
            </div>
            <div>
                <span class="text-stone-400 font-bold uppercase block text-[10px]">Marketing Consent</span>
                <span class="text-sm font-bold mt-0.5 block {{ $brochureLead->marketing_consent ? 'text-emerald-700' : 'text-stone-500' }}">
                    {{ $brochureLead->marketing_consent ? 'Opted In (' . ($brochureLead->marketing_consent_at ? $brochureLead->marketing_consent_at->format('M d, Y') : 'Yes') . ')' : 'No Consent' }}
                </span>
            </div>
        </div>

        {{-- Linked Customer Record --}}
        @if($brochureLead->booking || $brochureLead->quotation)
            <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl flex items-center justify-between text-xs">
                <div>
                    <span class="font-bold text-emerald-900 block">Linked Customer Record Found!</span>
                    @if($brochureLead->booking)
                        <span class="text-emerald-800">Booking Ref: <strong>{{ $brochureLead->booking->booking_reference }}</strong> ({{ $brochureLead->booking->formatted_total_price }})</span>
                    @elseif($brochureLead->quotation)
                        <span class="text-emerald-800">Quotation ID: <strong>#{{ $brochureLead->quotation->id }}</strong> ({{ $brochureLead->quotation->title ?? 'Custom Trip' }})</span>
                    @endif
                </div>
                @if($brochureLead->booking)
                    <a href="{{ route('admin.bookings.show', $brochureLead->booking) }}" class="bg-emerald-700 text-white font-bold px-3 py-1.5 rounded-lg text-xs hover:bg-emerald-800 transition-colors">
                        View Booking
                    </a>
                @elseif($brochureLead->quotation)
                    <a href="{{ route('admin.trip-plans.show', $brochureLead->quotation) }}" class="bg-blue-700 text-white font-bold px-3 py-1.5 rounded-lg text-xs hover:bg-blue-800 transition-colors">
                        View Quotation
                    </a>
                @endif
            </div>
        @endif
    </div>

    {{-- Package Interest & Download History --}}
    <div class="bg-white rounded-2xl p-6 border border-stone-200 shadow-sm space-y-4">
        <h2 class="text-lg font-bold text-stone-900 border-b border-stone-100 pb-3">Package Interest & Download History</h2>

        <div class="space-y-3">
            @foreach($brochureLead->downloads as $dl)
                <div class="p-4 rounded-xl border border-stone-200 bg-stone-50/60 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="font-black text-stone-900 text-sm">{{ $dl->package_title }}</span>
                            <span class="text-[10px] uppercase font-bold px-2 py-0.5 rounded bg-stone-200 text-stone-800">
                                {{ strtoupper($dl->language) }}
                            </span>
                        </div>
                        <div class="text-stone-500 text-[11px] flex items-center gap-3">
                            <span>Requested: {{ $dl->created_at->format('M d, Y H:i') }}</span>
                            @if($dl->download_ip)
                                <span>IP: {{ $dl->download_ip }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center gap-3 shrink-0">
                        {{-- Email Delivery Status Badge --}}
                        @if($dl->email_sent)
                            <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 bg-emerald-100 px-2.5 py-1 rounded-lg border border-emerald-300">
                                ✓ Email Delivered
                            </span>
                        @else
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center gap-1 text-[11px] font-bold text-red-700 bg-red-100 px-2.5 py-1 rounded-lg border border-red-300" title="{{ $dl->email_error }}">
                                    ✕ Email Failed
                                </span>
                                <form method="POST" action="{{ route('admin.brochure-leads.resend', ['brochureLead' => $brochureLead->id, 'download' => $dl->id]) }}">
                                    @csrf
                                    <button type="submit" class="bg-amber-600 hover:bg-amber-700 text-white font-bold px-3 py-1.5 rounded-lg text-xs transition-colors">
                                        Retry Email
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
