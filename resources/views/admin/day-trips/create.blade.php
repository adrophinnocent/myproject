@extends('admin.layouts.app')

@section('title', 'Ongeza Day Trip Mpya')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.day-trips.index') }}" class="text-xs font-bold text-stone-500 hover:text-stone-900">
            ← Rudi Kwenye Orodha ya Day Trips
        </a>
    </div>

    <div class="bg-white rounded-2xl p-6 md:p-8 border border-stone-200 shadow-sm space-y-6">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-amber-700 block mb-1">Hatua ya 1 ya 9</span>
            <h1 class="text-2xl font-black text-stone-900">Anzisha Day Trip Mpya</h1>
            <p class="text-xs text-stone-500 mt-1">Jaza taarifa za msingi kwanza. Baadaye utawezesha tabs zote 9 za programu, bei, na picha.</p>
        </div>

        @if($errors->any())
            <div class="p-4 bg-red-50 border border-red-200 text-red-800 rounded-xl text-xs space-y-1">
                @foreach($errors->all() as $err)
                    <p>• {{ $err }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.day-trips.store') }}" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Jina la Tour (Tour Title) *</label>
                    <input type="text" name="title" value="{{ old('title') }}" required placeholder="Mfano: Materuni Waterfalls & Coffee Tour" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-2.5 text-sm font-semibold outline-none focus:ring-2 focus:ring-amber-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Aina ya Muda (Duration Type) *</label>
                    <select name="duration_type" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-2.5 text-xs font-bold outline-none">
                        <option value="full_day" {{ old('duration_type') === 'full_day' ? 'selected' : '' }}>Siku Nzima (Full Day)</option>
                        <option value="half_day" {{ old('duration_type') === 'half_day' ? 'selected' : '' }}>Nusu Siku (Half Day)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Bei ya Mtu Mzima (Adult Price - USD) *</label>
                    <input type="number" step="0.01" name="price" value="{{ old('price', 65) }}" required class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-2.5 text-sm font-bold outline-none focus:ring-2 focus:ring-amber-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Net Cost kwa Admin (USD)</label>
                    <input type="number" step="0.01" name="net_cost" value="{{ old('net_cost', 38) }}" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-2.5 text-sm font-bold text-stone-800 outline-none focus:ring-2 focus:ring-amber-500">
                    <p class="text-[10px] text-stone-400 mt-1 italic">Cost ya ndani ya kutengeneza tour. Haionekani kamwe kwa mgeni.</p>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-stone-700 uppercase tracking-wider mb-1">Njia ya Kuhesabu Bei (Pricing Mode)</label>
                    <select name="pricing_mode" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-2.5 text-xs font-bold outline-none">
                        <option value="per_person" {{ old('pricing_mode') === 'per_person' ? 'selected' : '' }}>Kwa Kila Mtu (Per Person)</option>
                        <option value="group" {{ old('pricing_mode') === 'group' ? 'selected' : '' }}>Kwa Gari Zima (Per Vehicle Group)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-stone-700 uppercase tracking-wider mb-1">Muda wa Kuanza (Start Time)</label>
                    <input type="text" name="start_time" value="{{ old('start_time', '08:30 AM') }}" placeholder="08:30 AM" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-2.5 text-xs font-semibold outline-none">
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-stone-700 uppercase tracking-wider mb-1">Mahali pa Kuchukuliwa (Departure Location)</label>
                    <input type="text" name="departure_location" value="{{ old('departure_location', 'Moshi / Arusha') }}" placeholder="Moshi / Arusha" class="w-full bg-stone-50 border border-stone-300 rounded-xl px-4 py-2.5 text-xs font-semibold outline-none">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Maelezo Mafupi (Short Description)</label>
                <textarea name="short_description" rows="3" class="w-full bg-stone-50 border border-stone-300 rounded-xl p-3 text-xs font-medium outline-none" placeholder="Maelezo yatakayoonekana kwenye kadi ya tour..."></textarea>
            </div>

            <div class="pt-4 border-t border-stone-100 flex justify-end">
                <button type="submit" class="bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-stone-950 font-black px-8 py-3.5 rounded-xl text-xs uppercase tracking-widest shadow-md transition-all hover:scale-105">
                    Hifadhi na Endelea Kwenye Editor (Tabs 9) →
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
