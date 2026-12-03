@extends('admin.layouts.app')

@section('title', 'Add New Day Trip')
@section('page-title', 'Create Day Trip Excursion')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.day-trips.index') }}" class="text-xs font-bold text-stone-500 hover:text-stone-900 flex items-center gap-1">
            ← Return to Day Trips List
        </a>
    </div>

    <div class="bg-white rounded-3xl p-6 md:p-8 border border-stone-200 shadow-sm space-y-6">
        <div class="border-b border-stone-100 pb-4">
            <span class="text-xs font-black uppercase tracking-wider text-amber-700 block mb-1">Step 1 of 9 • Basic Information</span>
            <h1 class="text-2xl font-black text-stone-900">Create New Day Trip</h1>
            <p class="text-xs text-stone-500 mt-1">Enter basic tour details to initialize the day trip excursion. You can complete all 9 steps in the editor afterwards.</p>
        </div>

        @if($errors->any())
            <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl text-xs space-y-1 font-bold">
                @foreach($errors->all() as $err)
                    <p>• {{ $err }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.day-trips.store') }}" enctype="multipart/form-data" class="space-y-6 text-xs">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Tour Title --}}
                <div class="md:col-span-2">
                    <label class="block font-bold text-stone-700 uppercase tracking-wider mb-2">Tour Title *</label>
                    <input type="text" name="title" value="{{ old('title') }}" required placeholder="e.g. Materuni Waterfalls & Coffee Tour" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-3 text-sm font-semibold outline-none focus:border-amber-500 focus:bg-white transition-all">
                    @error('title') <span class="text-rose-600 font-bold block mt-1">{{ $message }}</span> @enderror
                </div>

                {{-- Duration Type --}}
                <div>
                    <label class="block font-bold text-stone-700 uppercase tracking-wider mb-2">Duration Type *</label>
                    <select name="duration_type" required class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-3 font-bold outline-none focus:border-amber-500">
                        <option value="full_day" {{ old('duration_type') === 'full_day' ? 'selected' : '' }}>Full Day</option>
                        <option value="half_day" {{ old('duration_type') === 'half_day' ? 'selected' : '' }}>Half Day</option>
                    </select>
                    @error('duration_type') <span class="text-rose-600 font-bold block mt-1">{{ $message }}</span> @enderror
                </div>

                {{-- Adult Price (USD) --}}
                <div>
                    <label class="block font-bold text-stone-700 uppercase tracking-wider mb-2">Adult Price (USD) *</label>
                    <input type="number" step="0.01" name="price" value="{{ old('price', 65) }}" required placeholder="65.00" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-3 text-sm font-black text-amber-900 outline-none focus:border-amber-500">
                    @error('price') <span class="text-rose-600 font-bold block mt-1">{{ $message }}</span> @enderror
                </div>

                {{-- Net Cost (USD) - Internal Admin Only --}}
                <div class="p-4 bg-emerald-50/60 border border-emerald-200 rounded-2xl space-y-1">
                    <label class="block font-bold text-emerald-950 uppercase tracking-wider text-xs">🔒 Net Cost (USD) *</label>
                    <input type="number" step="0.01" name="net_cost" value="{{ old('net_cost', 38) }}" required placeholder="38.00" class="w-full bg-white border border-emerald-300 rounded-xl px-4 py-2.5 text-sm font-bold text-emerald-900 outline-none">
                    <p class="text-[10px] text-emerald-700 font-medium italic">* Internal operator cost only. Never shown to website guests, booking forms, vouchers, customer emails, or APIs.</p>
                    @error('net_cost') <span class="text-rose-600 font-bold block mt-1">{{ $message }}</span> @enderror
                </div>

                {{-- Pricing Mode --}}
                <div>
                    <label class="block font-bold text-stone-700 uppercase tracking-wider mb-2">Pricing Mode *</label>
                    <select name="pricing_mode" required class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-3 font-bold outline-none focus:border-amber-500">
                        <option value="per_person" {{ old('pricing_mode') === 'per_person' ? 'selected' : '' }}>Per Person</option>
                        <option value="group" {{ old('pricing_mode') === 'group' ? 'selected' : '' }}>Per Vehicle / Group</option>
                    </select>
                    @error('pricing_mode') <span class="text-rose-600 font-bold block mt-1">{{ $message }}</span> @enderror
                </div>

                {{-- Start Time --}}
                <div>
                    <label class="block font-bold text-stone-700 uppercase tracking-wider mb-2">Start Time</label>
                    <input type="text" name="start_time" value="{{ old('start_time', '08:30 AM') }}" placeholder="e.g. 08:30 AM" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-3 font-semibold outline-none focus:border-amber-500">
                    @error('start_time') <span class="text-rose-600 font-bold block mt-1">{{ $message }}</span> @enderror
                </div>

                {{-- Departure Location --}}
                <div>
                    <label class="block font-bold text-stone-700 uppercase tracking-wider mb-2">Departure Location</label>
                    <input type="text" name="departure_location" value="{{ old('departure_location', 'Moshi / Arusha') }}" placeholder="e.g. Moshi / Arusha Hotel Pickup" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-3 font-semibold outline-none focus:border-amber-500">
                    @error('departure_location') <span class="text-rose-600 font-bold block mt-1">{{ $message }}</span> @enderror
                </div>

                {{-- Confirmation Mode --}}
                <div>
                    <label class="block font-bold text-stone-700 uppercase tracking-wider mb-2">Confirmation Mode *</label>
                    <select name="confirmation_mode" required class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-3 font-bold outline-none focus:border-amber-500">
                        <option value="instant" {{ old('confirmation_mode', 'instant') === 'instant' ? 'selected' : '' }}>Instant Confirmation</option>
                        <option value="request" {{ old('confirmation_mode') === 'request' ? 'selected' : '' }}>On Request</option>
                    </select>
                    @error('confirmation_mode') <span class="text-rose-600 font-bold block mt-1">{{ $message }}</span> @enderror
                </div>
            </div>

            {{-- Short Description --}}
            <div>
                <label class="block font-bold text-stone-700 uppercase tracking-wider mb-2">Short Description</label>
                <textarea name="short_description" rows="3" class="w-full bg-stone-50 border border-stone-300 rounded-xl p-4 font-medium outline-none focus:border-amber-500" placeholder="Brief summary of the day trip highlights for card preview..."></textarea>
                @error('short_description') <span class="text-rose-600 font-bold block mt-1">{{ $message }}</span> @enderror
            </div>

            {{-- Action Button --}}
            <div class="pt-6 border-t border-stone-100 flex justify-end">
                <button type="submit" class="btn-gold px-8 py-3.5 rounded-2xl font-black text-xs uppercase tracking-widest shadow-md inline-flex items-center gap-2">
                    <span>Save & Continue (To 9-Step Editor) →</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
