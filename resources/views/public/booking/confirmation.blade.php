@extends('public.layouts.app')

@section('title', 'Booking Confirmation - ' . $booking->booking_reference)

@section('content')
<div class="bg-[#fcfaf7] min-h-screen py-16">
    <div class="max-w-4xl mx-auto px-4">

        {{-- Success Banner --}}
        <div class="bg-[#0a0703] text-white rounded-3xl p-8 md:p-12 mb-8 shadow-2xl relative overflow-hidden">
            <div class="relative z-10">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-amber-500/20 border border-amber-500/40 rounded-full text-amber-400 font-black text-xs uppercase tracking-widest mb-6">
                    <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                    {{ __('BOOKING REQUEST RECEIVED') }}
                </div>

                <h1 class="font-display text-3xl md:text-5xl font-bold text-white mb-4">
                    {{ __('Asante!') }} {{ $booking->first_name }}, {{ __('Your Adventure Begins Here.') }}
                </h1>

                <p class="text-stone-300 text-sm md:text-base leading-relaxed max-w-2xl mb-8">
                    {{ __('We have received your booking request for') }} <strong class="text-white font-bold">{{ $booking->bookable_item->title ?? 'your safari' }}</strong>.
                    {{ __('Our team is reviewing lodge availability and vehicle arrangements for your travel dates.') }}
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-6 border-t border-stone-800">
                    <div>
                        <span class="block text-[10px] text-stone-400 uppercase font-black tracking-widest mb-1">{{ __('Booking Ref') }}</span>
                        <span class="font-mono text-xl font-bold text-amber-400">{{ $booking->booking_reference }}</span>
                    </div>
                    <div>
                        <span class="block text-[10px] text-stone-400 uppercase font-black tracking-widest mb-1">{{ __('Status') }}</span>
                        {!! $booking->status_badge !!}
                    </div>
                    <div>
                        <span class="block text-[10px] text-stone-400 uppercase font-black tracking-widest mb-1">{{ __('Travel Date') }}</span>
                        <span class="font-bold text-white text-base">{{ $booking->travel_date ? $booking->travel_date->format('d M Y') : 'To be confirmed' }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Main Booking Summary Card --}}
        <div class="bg-white rounded-3xl p-8 border border-stone-200 shadow-sm space-y-8 mb-8">

            {{-- Tour Overview --}}
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6 pb-8 border-b border-stone-100">
                <div class="w-24 h-24 rounded-2xl overflow-hidden bg-stone-900 shrink-0">
                    <img src="{{ $booking->bookable_item->featured_image_url ?? asset('images/banners/hero_fallback.webp') }}"
                         width="240" height="240"
                         alt="{{ $booking->bookable_item->title ?? 'Tanzania safari' }}"
                         class="w-full h-full object-cover"
                         loading="lazy" decoding="async">
                </div>
                <div class="flex-1">
                    <span class="text-xs font-black text-amber-600 uppercase tracking-widest block mb-1">
                        {{ $booking->bookable_item->category->name ?? 'Safari Package' }}
                    </span>
                    <h2 class="font-display text-2xl font-bold text-stone-900 mb-2">
                        {{ $booking->bookable_item->title ?? 'Custom Safari' }}
                    </h2>
                    <p class="text-xs text-stone-500 font-medium mb-3">
                        {{ $booking->number_of_adults }} {{ __('Adults') }}, {{ $booking->number_of_children }} {{ __('Children') }} •
                        {{ __('Pickup') }}: @php
                            $pt = $booking->pickup_type ?? null;
                            $pl = null;
                            if ($pt === 'hotel_pickup') $pl = $booking->pickup_hotel_name ?? __('Hotel');
                            elseif ($pt === 'airport_pickup') $pl = $booking->pickup_airport_name ?? __('Airport');
                            elseif ($pt === 'twina_office') $pl = __('Twina Safaris Office');
                            elseif ($pt === 'designated_meeting_point') $pl = $booking->tour->default_meeting_point_name ?? __('Meeting point');
                            elseif ($pt === 'custom_location') $pl = $booking->pickup_other_name ?? __('Custom location');
                            elseif ($pt === 'own_transport') $pl = __('Own transport');
                            else $pl = $booking->accommodation_preference ?: __('Arusha / Moshi');
                        @endphp
                        {{ $pl }}
                    </p>

                    @if(!empty($booking->selected_accommodation_tier) && is_array($booking->selected_accommodation_tier))
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs font-bold">
                        <span>🏨 Tier: {{ $booking->selected_accommodation_tier['name'] ?? 'Custom' }}</span>
                        <span>(${{ number_format($booking->selected_accommodation_tier['price'] ?? 0) }} / person)</span>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Selected Extras Breakdown --}}
            @if(!empty($booking->selected_extras) && is_array($booking->selected_extras) && count($booking->selected_extras) > 0)
            <div>
                <h3 class="font-display text-xl font-bold text-stone-900 mb-4">{{ __('Selected Optional Extras') }}</h3>
                <div class="bg-stone-50 rounded-2xl p-6 border border-stone-200/80 space-y-3 text-sm">
                    @foreach($booking->selected_extras as $extra)
                        @php
                            $eName = $extra['name'] ?? 'Extra';
                            $eTotal = $extra['item_total'] ?? $extra['price'] ?? 0;
                            $eType = $extra['price_type'] ?? 'per_person';
                        @endphp
                        <div class="flex justify-between items-center text-stone-700">
                            <span>• {{ $eName }} ({{ $eType === 'per_group' ? 'Fixed Group' : 'Per Person' }})</span>
                            <span class="font-bold text-stone-900">+{{ $booking->currency_symbol }}{{ number_format($eTotal, 2) }}</span>
                        </div>
                    @endforeach
                    <div class="flex justify-between items-center text-amber-800 pt-2 border-t border-stone-200 font-bold">
                        <span>{{ __('Extras Subtotal') }}</span>
                        <span>+{{ $booking->currency_symbol }}{{ number_format($booking->extras_total, 2) }}</span>
                    </div>
                </div>
            </div>
            @endif

            {{-- Financial Breakdown --}}
            <div>
                <h3 class="font-display text-xl font-bold text-stone-900 mb-4">{{ __('Financial Summary') }}</h3>
                <div class="bg-stone-50 rounded-2xl p-6 border border-stone-200/80 space-y-3 text-sm">
                    @if($booking->adult_subtotal !== null)
                        @php
                            $breakdown = is_array($booking->pricing_breakdown) ? $booking->pricing_breakdown : [];
                            $childPricing = is_array($breakdown['children'] ?? null) ? $breakdown['children'] : [];
                        @endphp
                        <div class="flex justify-between items-center text-stone-700">
                            <span>{{ __('Adult subtotal') }} ({{ $booking->number_of_adults }} × {{ $booking->currency_symbol }}{{ number_format((float) ($breakdown['adult_unit_price'] ?? 0), 2) }})</span>
                            <span class="font-bold text-stone-900">{{ $booking->currency_symbol }}{{ number_format((float) $booking->adult_subtotal, 2) }}</span>
                        </div>
                        @if($booking->number_of_children > 0)
                            <div class="space-y-1.5 rounded-xl bg-white/70 border border-stone-200/60 px-3 py-2.5">
                                @foreach($childPricing as $index => $child)
                                    <div class="flex justify-between items-center text-xs text-stone-600">
                                        <span>{{ __('Child') }} {{ $index + 1 }} ({{ __('age') }} {{ $child['age'] ?? ($booking->children_ages[$index] ?? '?') }})</span>
                                        <span class="font-semibold text-stone-800">{{ $booking->currency_symbol }}{{ number_format((float) ($child['price'] ?? 0), 2) }}</span>
                                    </div>
                                @endforeach
                                <div class="flex justify-between items-center text-xs text-stone-700 pt-2 border-t border-stone-200/70 font-semibold">
                                    <span>{{ __('Child subtotal') }}</span>
                                    <span>{{ $booking->currency_symbol }}{{ number_format((float) $booking->child_subtotal, 2) }}</span>
                                </div>
                            </div>
                        @endif
                        @if((float) $booking->group_discount_amount > 0)
                            <div class="flex justify-between items-center text-emerald-800">
                                <span>{{ __('Group discount') }} ({{ rtrim(rtrim(number_format((float) $booking->group_discount_percentage, 2, '.', ''), '0'), '.') }}%)</span>
                                <span class="font-bold">−{{ $booking->currency_symbol }}{{ number_format((float) $booking->group_discount_amount, 2) }}</span>
                            </div>
                        @endif
                        @if((float) $booking->room_supplement_amount > 0)
                            <div class="flex justify-between items-center text-stone-700">
                                <span>{{ __('Room supplement') }}</span>
                                <span class="font-semibold">{{ $booking->currency_symbol }}{{ number_format((float) $booking->room_supplement_amount, 2) }}</span>
                            </div>
                        @endif
                        @if(is_array($booking->room_selections) && count($booking->room_selections) > 0)
                            <div class="space-y-1 rounded-xl bg-white/70 border border-stone-200/60 px-3 py-2.5 text-xs text-stone-600">
                                <span class="block font-bold text-stone-700">{{ __('Rooms') }}</span>
                                @foreach($booking->room_selections as $selection)
                                    <div class="flex justify-between">
                                        <span>{{ $selection['room_count'] ?? 1 }}× {{ $selection['room_type_name'] ?? __('Room') }} ({{ $selection['adults'] ?? 0 }} {{ __('adults') }} · {{ $selection['children'] ?? 0 }} {{ __('children') }})</span>
                                        <span class="font-semibold text-stone-800">{{ $booking->currency_symbol }}{{ number_format((float) ($selection['supplement_total'] ?? 0), 2) }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                        @if((float) $booking->arrival_accommodation_amount > 0)
                            <div class="flex justify-between items-center text-stone-700">
                                <span>{{ __('Pre-tour accommodation') }} ({{ (int) $booking->arrival_nights }} {{ __('night(s)') }})</span>
                                <span class="font-semibold">{{ $booking->currency_symbol }}{{ number_format((float) $booking->arrival_accommodation_amount, 2) }}</span>
                            </div>
                        @endif
                        @if((float) $booking->airport_transfer_amount > 0)
                            <div class="flex justify-between items-center text-stone-700">
                                <span>{{ $booking->airport_transfer_label ?: __('Airport transfer') }}</span>
                                <span class="font-semibold">{{ $booking->currency_symbol }}{{ number_format((float) $booking->airport_transfer_amount, 2) }}</span>
                            </div>
                        @endif
                        @if((float) $booking->pickup_fee_charged > 0)
                            <div class="flex justify-between items-center text-stone-700">
                                <span>{{ __('Pickup service fee') }}</span>
                                <span class="font-semibold">{{ $booking->currency_symbol }}{{ number_format((float) $booking->pickup_fee_charged, 2) }}</span>
                            </div>
                        @endif
                    @endif
                    <div class="flex justify-between items-center text-stone-700">
                        <span>{{ __('Estimated Total Price') }}</span>
                        <span class="font-bold text-stone-900 text-base">{{ $booking->formatted_total_price }}</span>
                    </div>
                    <div class="flex justify-between items-center text-stone-700">
                        <span>{{ __('Deposit Required') }} ({{ number_format($booking->deposit_percentage, 0) }}%)</span>
                        <span class="font-bold text-amber-700 text-base">{{ $booking->formatted_deposit_required }}</span>
                    </div>
                    <div class="flex justify-between items-center text-stone-700 pt-3 border-t border-stone-200">
                        <span>{{ __('Remaining Balance') }} (Due 65 days before departure)</span>
                        <span class="font-bold text-stone-800 text-base">{{ $booking->formatted_balance_amount }}</span>
                    </div>
                </div>
            </div>

            {{-- Pickup Details Card --}}
            @if($booking->pickup_type)
            <div>
                <h3 class="font-display text-xl font-bold text-stone-900 mb-4">{{ __('Your Pickup Arrangement') }}</h3>
                <div class="bg-stone-50 rounded-2xl p-6 border border-stone-200/80 space-y-4 text-sm">
                    <div class="flex justify-between items-center text-stone-700">
                        <span class="font-medium">{{ __('Pickup Type') }}</span>
                        <span class="font-bold text-stone-900">{{ ucfirst(str_replace('_', ' ', $booking->pickup_type)) }}</span>
                    </div>
                    @if($booking->pickup_hotel_name)
                    <div class="flex justify-between items-center text-stone-700">
                        <span class="font-medium">{{ __('Hotel') }}</span>
                        <span class="font-bold text-stone-900">{{ $booking->pickup_hotel_name }}</span>
                    </div>
                    <div class="flex justify-between items-center text-stone-700">
                        <span class="font-medium">{{ __('Address') }}</span>
                        <span class="font-bold text-stone-900">{{ $booking->pickup_hotel_address }}</span>
                    </div>
                    @endif
                    @if($booking->pickup_airport_name)
                    <div class="flex justify-between items-center text-stone-700">
                        <span class="font-medium">{{ __('Airport') }}</span>
                        <span class="font-bold text-stone-900">{{ $booking->pickup_airport_name }}</span>
                    </div>
                    <div class="flex justify-between items-center text-stone-700">
                        <span class="font-medium">{{ __('Flight') }}</span>
                        <span class="font-bold text-stone-900">{{ $booking->pickup_flight_number }}</span>
                    </div>
                    <div class="flex justify-between items-center text-stone-700">
                        <span class="font-medium">{{ __('Arrival') }}</span>
                        <span class="font-bold text-stone-900">{{ $booking->pickup_flight_arrival_date }} {{ $booking->pickup_flight_arrival_time }}</span>
                    </div>
                    @endif
                    @if($booking->pickup_other_name)
                    <div class="flex justify-between items-center text-stone-700">
                        <span class="font-medium">{{ __('Location') }}</span>
                        <span class="font-bold text-stone-900">{{ $booking->pickup_other_name }}</span>
                    </div>
                    <div class="flex justify-between items-center text-stone-700">
                        <span class="font-medium">{{ __('Address') }}</span>
                        <span class="font-bold text-stone-900">{{ $booking->pickup_other_address }}</span>
                    </div>
                    @endif
                    @if($booking->pickup_time_confirmed)
                    <div class="flex justify-between items-center text-stone-700">
                        <span class="font-medium">{{ __('Confirmed Pickup Time') }}</span>
                        <span class="font-bold text-stone-900">{{ $booking->pickup_time_confirmed }}</span>
                    </div>
                    @endif
                    @if($booking->dropoff_location_name)
                    <div class="flex justify-between items-center text-stone-700">
                        <span class="font-medium">{{ __('Drop-off Location') }}</span>
                        <span class="font-bold text-stone-900">{{ $booking->dropoff_location_name }}</span>
                    </div>
                    @endif
                    @if($booking->pickup_instructions_confirmed)
                    <div class="flex justify-between items-center text-stone-700">
                        <span class="font-medium">{{ __('Instructions') }}</span>
                        <span class="font-bold text-stone-900">{{ $booking->pickup_instructions_confirmed }}</span>
                    </div>
                    @endif
                    @if($booking->pickup_status)
                    <div class="flex justify-between items-center text-stone-700">
                        <span class="font-medium">{{ __('Status') }}</span>
                        <span class="font-bold text-sm px-2 py-1 rounded-full
                            {{ $booking->pickup_status === 'confirmed' ? 'bg-emerald-100 text-emerald-800' : ($booking->pickup_status === 'rejected' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800') }}">
                            {{ ucfirst($booking->pickup_status) }}
                        </span>
                    </div>
                    @endif
                    @if($booking->pickup_status !== 'confirmed')
                    <p class="text-[10px] text-amber-700 font-medium bg-amber-50 p-2 rounded-lg">
                        {{ __('Your pickup request will be confirmed by our team once vehicle and guide availability are verified.') }}
                    </p>
                    @endif
                </div>
            </div>
            @endif

            {{-- Next Steps --}}
            <div class="space-y-4">
                <h3 class="font-display text-xl font-bold text-stone-900">{{ __('What Happens Next?') }}</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                    <div class="p-5 bg-stone-50 rounded-2xl border border-stone-200/60">
                        <div class="w-8 h-8 rounded-full bg-amber-100 text-amber-800 font-black flex items-center justify-center mb-3 text-sm">1</div>
                        <h4 class="font-bold text-stone-900 mb-1">{{ __('Availability Check') }}</h4>
                        <p class="text-stone-500 leading-relaxed">{{ __('Our specialists check hotel, park permits & guide schedules.') }}</p>
                    </div>
                    <div class="p-5 bg-stone-50 rounded-2xl border border-stone-200/60">
                        <div class="w-8 h-8 rounded-full bg-amber-100 text-amber-800 font-black flex items-center justify-center mb-3 text-sm">2</div>
                        <h4 class="font-bold text-stone-900 mb-1">{{ __('Deposit Payment Link') }}</h4>
                        <p class="text-stone-500 leading-relaxed">{{ __('Once approved, you receive an email & WhatsApp with secure deposit link.') }}</p>
                    </div>
                    <div class="p-5 bg-stone-50 rounded-2xl border border-stone-200/60">
                        <div class="w-8 h-8 rounded-full bg-amber-100 text-amber-800 font-black flex items-center justify-center mb-3 text-sm">3</div>
                        <h4 class="font-bold text-stone-900 mb-1">{{ __('Final Confirmation') }}</h4>
                        <p class="text-stone-500 leading-relaxed">{{ __('Upon deposit payment, your official PDF voucher and receipt are issued.') }}</p>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex flex-col sm:flex-row gap-4 pt-4 border-t border-stone-100">
                <a href="{{ route('booking.status', $booking->token) }}"
                   class="btn-gold flex-1 text-center py-4 rounded-2xl font-black text-xs uppercase tracking-widest shadow-md">
                    {{ __('Track Booking Status') }}
                </a>

                <a href="{{ route('booking.download', $booking->token) }}"
                   class="px-8 py-4 bg-stone-100 hover:bg-stone-200 text-stone-800 rounded-2xl font-bold text-xs uppercase tracking-wider text-center transition-colors">
                    {{ __('Download PDF Request') }}
                </a>
            </div>

        </div>

        {{-- Assistance Note --}}
        <div class="text-center text-xs text-stone-500 font-medium">
            <p>{{ __('Questions about your booking?') }} {{ __('Email us at') }} <a href="mailto:twinasafaris@gmail.com" class="text-amber-700 font-bold underline">twinasafaris@gmail.com</a> {{ __('or WhatsApp') }} <a href="https://wa.me/255795482197" class="text-amber-700 font-bold underline">+255 795 482 197</a></p>
        </div>

    </div>
</div>
@endsection
