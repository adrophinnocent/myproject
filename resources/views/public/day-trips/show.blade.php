@php
    $canonicalUrl = \App\Helpers\SeoHelper::canonicalUrl(request());
    $siteUrl = \App\Helpers\SeoHelper::siteUrl();
    $speakableSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'SpeakableSpecification',
        'cssSelector' => ['h1', '.speakable-intro'],
    ];
@endphp

@section('schema')
<script type="application/ld+json">@json($speakableSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)</script>
@endsection

@section('content')
<div class="bg-stone-50 border-b border-stone-200/80 pt-28 md:pt-32 pb-8">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <span class="text-xs font-black uppercase tracking-widest text-amber-700 block mb-1">DAY TRIP EXCURSION</span>
                <h1 class="font-display text-3xl md:text-4xl font-black text-stone-900 leading-tight">{{ $dayTrip->title }}</h1>
                <p class="text-xs md:text-sm text-stone-500 font-medium mt-1 speakable-intro">📍 Departing from <strong>{{ $dayTrip->departure_location ?: 'Moshi / Arusha' }}</strong> • {{ $dayTrip->duration_type === 'half_day' ? 'Half Day' : 'Full Day' }} ({{ $dayTrip->start_time }} - {{ $dayTrip->end_time }}) • {{ $dayTrip->short_description }}</p>
            </div>
            <div class="text-right">
                <span class="text-2xl md:text-3xl font-black text-amber-600 font-display">${{ number_format($dayTrip->price, 0) }}</span>
                <span class="text-[10px] uppercase font-bold text-stone-400 block">per person</span>
            </div>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-12" x-data="{
    adults: 2,
    children: 0,
    infants: 0,
    selectedExtras: [],
    loading: false,
    quote: @js($initialQuote),
    updateQuote() {
        this.loading = true;
        fetch('{{ route('day-trips.quote', $dayTrip->slug) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                adults: this.adults,
                children: this.children,
                infants: this.infants,
                extras: this.selectedExtras
            })
        })
        .then(r => r.json())
        .then(data => {
            this.loading = false;
            if (data.success) {
                this.quote = data.quote;
            }
        })
        .catch(() => this.loading = false);
    }
}">
    <div class="flex flex-col lg:flex-row gap-12">
        {{-- Left Main Column --}}
        <div class="flex-1 space-y-10">
            {{-- Overview --}}
            <div class="bg-white rounded-3xl p-6 md:p-8 border border-stone-200/80 shadow-sm space-y-4">
                <h2 class="font-display text-2xl font-bold text-stone-900">Overview</h2>
                <p class="text-stone-600 text-sm md:text-base leading-relaxed font-medium">{{ $dayTrip->description }}</p>
            </div>

            {{-- Group Tier Discounts Card --}}
            @if($dayTrip->priceTiers->count() > 0)
            <div class="bg-amber-50/60 border border-amber-200 rounded-3xl p-6 shadow-xs space-y-3">
                <span class="text-[10px] font-black uppercase tracking-wider text-amber-800 block">GROUP TIER DISCOUNTS</span>
                <h3 class="font-display text-xl font-bold text-stone-900">Travel together and save more!</h3>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                    @foreach($dayTrip->priceTiers as $pt)
                    <div class="bg-white p-3 rounded-2xl border border-amber-200 text-center shadow-2xs">
                        <span class="text-stone-500 font-semibold block text-[10px]">{{ $pt->min_people }} - {{ $pt->max_people }} Guests</span>
                        <span class="text-amber-800 font-black text-sm block mt-0.5">{{ $pt->discount_percent }}% OFF</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Itinerary Timeline --}}
            @if($dayTrip->itineraryStops->count() > 0)
            <div class="space-y-4">
                <h2 class="font-display text-2xl font-bold text-stone-900">Day Trip Schedule</h2>
                <div class="space-y-4">
                    @foreach($dayTrip->itineraryStops as $stop)
                    <div class="p-5 bg-white border border-stone-200/80 rounded-2xl shadow-xs flex items-start gap-4">
                        <span class="bg-amber-500/10 text-amber-800 font-black text-xs px-3 py-1.5 rounded-xl shrink-0 mt-0.5">
                            {{ $stop->time ?: 'Stop ' . $loop->iteration }}
                        </span>
                        <div>
                            <h3 class="font-bold text-stone-900 text-sm sm:text-base">{{ $stop->title }}</h3>
                            <p class="text-stone-600 text-xs sm:text-sm leading-relaxed mt-1 font-medium">{{ $stop->description }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Inclusions & Exclusions --}}
            @if($dayTrip->inclusionItems->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-emerald-50/60 border border-emerald-200 rounded-3xl p-6 space-y-3">
                    <h3 class="font-bold text-emerald-900 text-sm uppercase tracking-wider">What's Included</h3>
                    <ul class="space-y-2 text-xs font-medium text-stone-700">
                        @foreach($dayTrip->inclusionItems->where('type', 'include') as $inc)
                            <li class="flex items-center gap-2">
                                <span class="text-emerald-600 font-bold">✓</span>
                                <span>{{ $inc->text }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="bg-rose-50/60 border border-rose-200 rounded-3xl p-6 space-y-3">
                    <h3 class="font-bold text-rose-900 text-sm uppercase tracking-wider">What's Excluded</h3>
                    <ul class="space-y-2 text-xs font-medium text-stone-700">
                        @foreach($dayTrip->inclusionItems->where('type', 'exclude') as $exc)
                            <li class="flex items-center gap-2">
                                <span class="text-rose-600 font-bold">✕</span>
                                <span>{{ $exc->text }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif
        </div>

        {{-- Right Sidebar Quote & Booking Card --}}
        <aside class="lg:w-96 shrink-0">
            <div class="sticky top-28 bg-white rounded-3xl p-6 border border-stone-200/90 shadow-lg space-y-6">
                <div>
                    <span class="text-xs font-bold text-stone-400 uppercase tracking-wider block mb-1">REAL-TIME ESTIMATE</span>
                    <span class="text-3xl font-black text-amber-600 font-display">$<span x-text="quote.total"></span></span>
                    <span class="text-xs text-stone-500 font-semibold block">Total for <span x-text="quote.headcount"></span> guests</span>
                </div>

                {{-- Interactive Guest Counter --}}
                <div class="space-y-3 text-xs">
                    <div>
                        <label class="block font-bold text-stone-700 uppercase mb-1">Adults (12+ yrs)</label>
                        <select x-model.number="adults" @change="updateQuote()" class="w-full bg-stone-50 border border-stone-300 rounded-xl p-2.5 font-bold">
                            @for($i=1; $i<=15; $i++)
                                <option value="{{ $i }}">{{ $i }} {{ $i === 1 ? 'Adult' : 'Adults' }}</option>
                            @endfor
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-stone-700 uppercase mb-1">Children (3-11 yrs)</label>
                        <select x-model.number="children" @change="updateQuote()" class="w-full bg-stone-50 border border-stone-300 rounded-xl p-2.5 font-bold">
                            @for($i=0; $i<=10; $i++)
                                <option value="{{ $i }}">{{ $i }} {{ $i === 1 ? 'Child' : 'Children' }}</option>
                            @endfor
                        </select>
                    </div>
                </div>

                {{-- Tier Applied Notice --}}
                <div x-show="quote.discount_percent > 0" class="p-3 bg-amber-100/70 border border-amber-300 rounded-xl text-xs font-bold text-amber-900">
                    🎉 Group Discount Applied: <span x-text="quote.discount_percent + '% OFF'"></span>
                </div>

                {{-- Extras Checkboxes --}}
                @if($dayTrip->extraAddons->count() > 0)
                <div class="space-y-2 text-xs">
                    <span class="font-bold text-stone-800 uppercase block">Optional Extras</span>
                    @foreach($dayTrip->extraAddons as $ext)
                    <label class="flex items-center justify-between p-2 rounded-lg border border-stone-200 bg-stone-50 cursor-pointer">
                        <div class="flex items-center gap-2">
                            <input type="checkbox" value="{{ $ext->id }}" x-model="selectedExtras" @change="updateQuote()" class="w-4 h-4 text-amber-600 rounded">
                            <span class="font-medium text-stone-800">{{ $ext->name }}</span>
                        </div>
                        <span class="font-bold text-amber-800">+${{ number_format($ext->price, 0) }}</span>
                    </label>
                    @endforeach
                </div>
                @endif

                {{-- Booking CTA Button: carries the selected extras into the
                     booking form so the quote and the checkout agree. --}}
                <a :href="'{{ route('booking.create', $dayTrip->slug) }}' + (selectedExtras.length ? '?extras[]=' + selectedExtras.join('&extras[]=') : '')" class="btn-gold w-full block text-center py-4 rounded-2xl font-black text-sm uppercase tracking-wider shadow-md">
                    Book This Day Trip
                </a>

                <p class="text-[10px] text-stone-400 text-center italic">Deposit today: $<span x-text="quote.deposit_due"></span> (30%)</p>
            </div>
        </aside>
    </div>
</div>
@endsection
