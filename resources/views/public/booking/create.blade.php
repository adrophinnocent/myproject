@php
    $countries = [
        "Afghanistan", "Albania", "Algeria", "Andorra", "Angola", "Antigua and Barbuda", "Argentina", "Armenia", "Australia", "Austria", "Azerbaijan",
        "Bahamas", "Bahrain", "Bangladesh", "Barbados", "Belarus", "Belgium", "Belize", "Benin", "Bhutan", "Bolivia", "Bosnia and Herzegovina", "Botswana", "Brazil", "Brunei", "Bulgaria", "Burkina Faso", "Burundi",
        "Cabo Verde", "Cambodia", "Cameroon", "Canada", "Central African Republic", "Chad", "Chile", "China", "Colombia", "Comoros", "Congo", "Costa Rica", "Croatia", "Cuba", "Cyprus", "Czech Republic",
        "Denmark", "Djibouti", "Dominica", "Dominican Republic",
        "Ecuador", "Egypt", "El Salvador", "Equatorial Guinea", "Eritrea", "Estonia", "Eswatini", "Ethiopia",
        "Fiji", "Finland", "France",
        "Gabon", "Gambia", "Georgia", "Germany", "Ghana", "Greece", "Grenada", "Guatemalan", "Guinea", "Guinea-Bissau", "Guyana",
        "Haiti", "Honduras", "Hungary",
        "Iceland", "India", "Indonesia", "Iran", "Iraq", "Ireland", "Israel", "Italy",
        "Jamaica", "Japan", "Jordan",
        "Kazakhstan", "Kenya", "Kiribati", "Kuwait", "Kyrgyzstan",
        "Laos", "Latvia", "Lebanon", "Lesotho", "Liberia", "Libya", "Liechtenstein", "Lithuania", "Luxembourg",
        "Madagascar", "Malawi", "Malaysia", "Maldives", "Mali", "Malta", "Mexico", "Monaco", "Mongolia", "Morocco", "Mozambique", "Myanmar",
        "Namibia", "Nepal", "Netherlands", "New Zealand", "Nigeria", "Norway",
        "Oman",
        "Pakistan", "Palestine", "Panama", "Paraguay", "Peru", "Philippines", "Poland", "Portugal",
        "Qatar",
        "Romania", "Russia", "Rwanda",
        "Saudi Arabia", "Senegal", "Singapore", "South Africa", "Spain", "Sri Lanka", "Sweden", "Switzerland",
        "Tanzania", "Thailand", "Tunisia", "Turkey",
        "Uganda", "Ukraine", "United Arab Emirates", "United Kingdom", "United States", "Uruguay", "Uzbekistan",
        "Vatican City", "Venezuela", "Vietnam",
        "Yemen",
        "Zambia", "Zimbabwe"
    ];
@endphp

@extends('public.layouts.app')

@section('title', 'Book ' . $tour->title . ' - Twina Safaris')

@section('content')
<div class="bg-gray-50 min-h-screen py-12 pb-32 lg:pb-12">
    <div class="max-w-7xl mx-auto px-4">
        {{-- Breadcrumbs --}}
        <nav aria-label="{{ __('Breadcrumb') }}" class="flex mb-8 text-sm text-gray-500 font-medium uppercase tracking-widest">
            <a href="{{ route('home') }}" class="hover:text-gold-600 transition-colors">{{ __('Home') }}</a>
            <span class="mx-3 text-gray-300" aria-hidden="true">/</span>
            <a href="{{ route('tours.index') }}" class="hover:text-gold-600 transition-colors">{{ __('Tours') }}</a>
            <span class="mx-3 text-gray-300" aria-hidden="true">/</span>
            <span class="text-gray-900" aria-current="page">{{ __('Booking Confirmation') }}</span>
        </nav>

        {{-- One Alpine component owns the estimate so the form controls and the
             sticky price summary always read the same live state. --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12" @pickup-updated="pickupPoint = $event.detail.name" x-data="{
                step: 1,
                goToStep(n) { if (n >= 1 && n <= 3) this.step = n; },
                nextStep() { this.step = Math.min(3, this.step + 1); window.scrollTo({ top: 0, behavior: 'smooth' }); },
                prevStep() { this.step = Math.max(1, this.step - 1); window.scrollTo({ top: 0, behavior: 'smooth' }); },
                adults: {{ old('number_of_adults', 1) }},
                children: {{ old('number_of_children', 0) }},
                childAges: @js($initialChildAges),
                tourPrice: {{ $estimateAdultPrice }},
                fallbackPricing: @js($fallbackPricing),
                depositPct: {{ $depositPercentage }},
                pickupPoint: @js($selectedPickupLocation),
                selectedPackageId: {{ !empty($selectedPackageId) ? (int) $selectedPackageId : 'null' }},
                selectedRoomTypeId: {{ !empty($selectedRoomTypeId) ? (int) $selectedRoomTypeId : 'null' }},
                packageOptions: @js($packageOptions),
                roomSupplements: @js($roomSupplements),
                // TourRadar-style room allocation: one line per room type.
                roomSelections: {},
                transferRequested: {{ old('airport_transfer') ? 'true' : 'false' }},
                arrivalDate: '{{ old('arrival_date') }}',
                arrivalNights: {{ max(0, (int) old('arrival_nights', 0)) }},
                selectedExtrasQty: @js($initialExtrasQty),
                arrivalAccommodation: {{ old('arrival_accommodation') ? 'true' : 'false' }},
                extrasList: @js($extras),
                symbol: '{{ $symbol }}',
                decimals: {{ $decimals }},
                // ---- Pickup details ----
                pickupType: @js($bookingPickupType),
                pickupHotelName: '{{ old('pickup_hotel_name') }}',
                pickupHotelAddress: '{{ old('pickup_hotel_address') }}',
                pickupAirportName: '{{ old('pickup_airport_name') }}',
                pickupFlightNumber: '{{ old('pickup_flight_number') }}',
                pickupFlightArrivalDate: '{{ old('pickup_flight_arrival_date') }}',
                pickupFlightArrivalTime: '{{ old('pickup_flight_arrival_time') }}',
                pickupOtherName: '{{ old('pickup_other_name') }}',
                pickupOtherAddress: '{{ old('pickup_other_address') }}',
                pickupConfig: @js($pickupConfig),
                get pickupTypeLabel() {
                    const labels = {
                        'hotel_pickup': '{{ __('Hotel Pickup') }}',
                        'airport_pickup': '{{ __('Airport Pickup') }}',
                        'twina_office': '{{ __('Twina Safaris Office') }}',
                        'designated_meeting_point': '{{ __('Designated Meeting Point') }}',
                        'custom_location': '{{ __('Other Location') }}',
                        'own_transport': '{{ __('Own Transport') }}',
                    };
                    return labels[this.pickupType] || this.pickupType;
                },
                get pickupLocationDetail() {
                    const cfg = this.pickupConfig || {};
                    if (this.pickupType === 'hotel_pickup') return this.pickupHotelName || __('Hotel lobby');
                    if (this.pickupType === 'airport_pickup') return this.pickupAirportName || __('Airport');
                    if (this.pickupType === 'twina_office') return __('Twina Safaris Office');
                    if (this.pickupType === 'designated_meeting_point') return cfg.default_meeting_point_name || __('Meeting point');
                    if (this.pickupType === 'custom_location') return this.pickupOtherName || __('Custom location');
                    if (this.pickupType === 'own_transport') return cfg.default_meeting_point_name || __('Own arrangement');
                    return __('Not selected');
                },
                init() {
                    this.$watch('children', value => this.syncChildAges(value));
                    this.syncChildAges(this.children);
                },
                syncChildAges(count) {
                    const total = Math.max(0, parseInt(count || 0));
                    const ages = (this.childAges || []).slice(0, total);
                    while (ages.length < total) ages.push('');
                    this.childAges = ages;
                },
                money(amount) {
                    return this.symbol + Number(amount || 0).toLocaleString('en-US', {
                        minimumFractionDigits: this.decimals,
                        maximumFractionDigits: this.decimals
                    });
                },
                get totalGuests() { return Math.max(1, (parseInt(this.adults || 0) + parseInt(this.children || 0))); },
                get activePackage() {
                    return (this.packageOptions || []).find(p => String(p.id) === String(this.selectedPackageId)) || null;
                },
                get activePricing() { return (this.activePackage && this.activePackage.pricing) || this.fallbackPricing || {}; },
                get activeAdultPrice() { return this.activePackage ? parseFloat(this.activePackage.adult_price || 0) : this.tourPrice; },
                get childBrackets() { return (this.activePricing.child_pricing && this.activePricing.child_pricing.brackets) || []; },
                get childPricingConfigured() {
                    return !!(this.activePricing.child_pricing && this.activePricing.child_pricing.enabled && this.childBrackets.length);
                },
                get childPricingMissing() { return parseInt(this.children || 0) > 0 && !this.childPricingConfigured; },
                childAgeOptions() {
                    const ages = {};
                    this.childBrackets.forEach(bracket => {
                        for (let age = bracket.min_age; age <= bracket.max_age; age++) ages[age] = age;
                    });
                    return Object.keys(ages).map(Number).sort((a, b) => a - b);
                },
                bracketForAge(age) {
                    if (age === '' || age === null || age === undefined) return null;
                    const value = parseInt(age);
                    if (Number.isNaN(value)) return null;
                    return this.childBrackets.find(bracket => value >= bracket.min_age && value <= bracket.max_age) || null;
                },
                childLine(age) {
                    const bracket = this.bracketForAge(age);
                    if (!bracket) return null;
                    const price = bracket.pricing_type === 'percentage'
                        ? (this.activeAdultPrice * parseFloat(bracket.value || 0)) / 100
                        : parseFloat(bracket.value || 0);
                    const rounded = Math.max(0, Math.round(price * 100) / 100);
                    return { age: parseInt(age), price: rounded, paying: rounded > 0 };
                },
                get childLines() {
                    return (this.childAges || []).map(age => this.childLine(age));
                },
                get childSubtotal() {
                    return this.childLines.reduce((sum, line) => sum + (line ? line.price : 0), 0);
                },
                get payingChildren() {
                    return this.childLines.filter(line => line && line.paying).length;
                },
                get childPricingIncomplete() {
                    return parseInt(this.children || 0) > 0 && (this.childPricingMissing || this.childLines.some(line => !line));
                },
                get adultSubtotal() { return parseInt(this.adults || 0) * this.activeAdultPrice; },
                get payingTravelers() { return parseInt(this.adults || 0) + this.payingChildren; },
                get groupDiscountEnabled() { return !!(this.activePricing.group_discount && this.activePricing.group_discount.enabled); },
                get groupTiers() { return (this.activePricing.group_discount && this.activePricing.group_discount.tiers) || []; },
                get groupTier() {
                    if (!this.groupDiscountEnabled) return null;
                    return this.groupTiers.find(tier =>
                        this.payingTravelers >= tier.min_travelers
                        && (tier.max_travelers === null || this.payingTravelers <= tier.max_travelers)
                    ) || null;
                },
                get groupDiscountPercentage() { return this.groupTier ? parseFloat(this.groupTier.discount_percent || 0) : 0; },
                get groupDiscountCombinesChildren() {
                    return !!(this.activePricing.group_discount && this.activePricing.group_discount.combines);
                },
                get groupDiscountAmount() {
                    const base = this.adultSubtotal + (this.groupDiscountCombinesChildren ? this.childSubtotal : 0);
                    return Math.max(0, (base * this.groupDiscountPercentage) / 100);
                },
                get travelerTotal() {
                    return Math.max(0, this.adultSubtotal + this.childSubtotal - this.groupDiscountAmount);
                },
                // ---- Room allocation (TourRadar-style) ----
                get activeRoomOptions() {
                    return (this.activePackage && this.activePackage.room_options) || [];
                },
                get allocationUsed() { return this.activeRoomOptions.length > 0; },
                roomSelection(id) {
                    return this.roomSelections[String(id)] || { room_count: 0, adults: 0, children: 0 };
                },
                setRoomCount(id, count) {
                    const key = String(id);
                    const sel = this.roomSelection(id);
                    this.roomSelections = Object.assign({}, this.roomSelections, {
                        [key]: { room_count: Math.max(0, parseInt(count || 0)), adults: sel.adults, children: sel.children }
                    });
                },
                setRoomAdults(id, count) {
                    const key = String(id);
                    const sel = this.roomSelection(id);
                    this.roomSelections = Object.assign({}, this.roomSelections, {
                        [key]: { room_count: sel.room_count, adults: Math.max(0, parseInt(count || 0)), children: sel.children }
                    });
                },
                setRoomChildren(id, count) {
                    const key = String(id);
                    const sel = this.roomSelection(id);
                    this.roomSelections = Object.assign({}, this.roomSelections, {
                        [key]: { room_count: sel.room_count, adults: sel.adults, children: Math.max(0, parseInt(count || 0)) }
                    });
                },
                allocatedAdults() {
                    return this.activeRoomOptions.reduce((sum, o) => sum + this.roomSelection(o.room_type_id).adults, 0);
                },
                allocatedChildren() {
                    return this.activeRoomOptions.reduce((sum, o) => sum + this.roomSelection(o.room_type_id).children, 0);
                },
                get remainingAdults() { return Math.max(0, parseInt(this.adults || 0) - this.allocatedAdults()); },
                get remainingChildren() { return Math.max(0, parseInt(this.children || 0) - this.allocatedChildren()); },
                get roomAllocationComplete() { return this.remainingAdults === 0 && this.remainingChildren === 0; },
                get roomAllocationInvalid() {
                    return this.activeRoomOptions.some(o => this.roomOccupancyError(o));
                },
                roomOccupancyError(option) {
                    const sel = this.roomSelection(option.room_type_id);
                    if (sel.room_count <= 0) return false;
                    const total = sel.adults + sel.children;
                    if (total <= 0) return true;
                    const max = parseInt(option.max_occupancy || 2) * sel.room_count;
                    if (total > max) return true;
                    if (sel.children > 0 && option.child_sharing_allowed === false) return true;
                    if (sel.children > 0 && option.child_sharing_allowed == null
                        && this.activePackage.room_sharing_rule === 'separate_room' && sel.adults > 0) return true;
                    return false;
                },
                roomLineSupplement(option) {
                    const sel = this.roomSelection(option.room_type_id);
                    if (sel.room_count <= 0) return 0;
                    const basis = option.supplement_basis || 'per_person';
                    if (basis === 'per_room') return parseFloat(option.supplement_price || 0) * sel.room_count;
                    if (basis === 'per_booking') return parseFloat(option.supplement_price || 0);
                    return (sel.adults * parseFloat(option.supplement_price || 0))
                        + (sel.children * parseFloat(option.child_supplement_price || 0));
                },
                get roomAllocationTotal() {
                    return this.activeRoomOptions.reduce((sum, o) => sum + this.roomLineSupplement(o), 0);
                },
                get roomSupplement() {
                    if (this.allocationUsed) return this.roomAllocationTotal;
                    if (!this.selectedRoomTypeId) return 0;
                    const pkg = this.activePackage;
                    if (pkg && Object.prototype.hasOwnProperty.call(pkg.room_supplements || {}, this.selectedRoomTypeId)) {
                        return parseFloat((pkg.room_supplements || {})[this.selectedRoomTypeId] || 0);
                    }
                    return parseFloat((this.roomSupplements || {})[this.selectedRoomTypeId] || 0);
                },
                // ---- Airport transfer ----
                get transferDetails() {
                    return (this.activePackage && this.activePackage.transfer) ? this.activePackage.transfer : null;
                },
                get transferCost() {
                    const details = this.transferDetails;
                    if (!details || !this.transferRequested) return 0;
                    if (details.mode !== 'optional') return 0;
                    const price = parseFloat(details.price || 0);
                    return details.unit === 'per_person' ? price * this.totalGuests : price;
                },
                get baseCost() { return this.adultSubtotal + this.childSubtotal; },
                get arrivalAccommodationDetails() {
                    return (this.activePackage && this.activePackage.arrival_accommodation)
                        ? this.activePackage.arrival_accommodation
                        : null;
                },
                get arrivalNightsSelectable() {
                    const details = this.arrivalAccommodationDetails;
                    return !!(details && (details.mode === 'separate' || details.mode === 'included'));
                },
                allocatedRoomCount() {
                    if (!this.allocationUsed) return 1;
                    return this.activeRoomOptions.reduce((sum, o) => sum + this.roomSelection(o.room_type_id).room_count, 0);
                },
                get arrivalAccommodationCost() {
                    const details = this.arrivalAccommodationDetails;
                    if (!details || this.arrivalNights <= 0) return 0;
                    if (details.mode !== 'separate') return 0;
                    const price = parseFloat(details.price || 0);
                    const base = details.unit === 'stay' ? price : price * this.arrivalNights;
                    if (details.basis === 'per_person') return base * this.totalGuests;
                    if (details.basis === 'per_room') return base * this.allocatedRoomCount();
                    return base;
                },
                findExtra(id) {
                    return (this.extrasList || []).find(e => String(e.id) === String(id) || e.name === id) || null;
                },
                extraChildUnitPrice(ext) {
                    const adult = parseFloat((ext && ext.price) || 0);
                    const mode = (ext && ext.child_pricing_mode) || 'inherit';
                    const value = parseFloat((ext && ext.child_price) || 0);

                    if (mode === 'free') return 0;
                    if (mode === 'fixed') return Math.max(0, value);
                    if (mode === 'percentage') return Math.max(0, (adult * Math.min(100, Math.max(0, value))) / 100);

                    return adult;
                },
                defaultExtraQty(id) {
                    const ext = this.findExtra(id);
                    return (ext && ext.price_type === 'per_group') ? 1 : this.totalGuests;
                },
                toggleExtraById(id) {
                    const key = String(id);
                    const curr = parseInt((this.selectedExtrasQty && this.selectedExtrasQty[key]) || 0);
                    const nextQty = curr > 0 ? 0 : this.defaultExtraQty(id);
                    this.selectedExtrasQty = Object.assign({}, this.selectedExtrasQty, { [key]: nextQty });
                },
                setExtraQty(id, val) {
                    const key = String(id);
                    const qty = parseInt(val || 0);
                    this.selectedExtrasQty = Object.assign({}, this.selectedExtrasQty, { [key]: qty });
                },
                isExtraSelected(id) {
                    const key = String(id);
                    return parseInt((this.selectedExtrasQty && this.selectedExtrasQty[key]) || 0) > 0;
                },
                getExtraQty(id) {
                    const key = String(id);
                    return parseInt((this.selectedExtrasQty && this.selectedExtrasQty[key]) || 1);
                },
                get selectedExtraLines() {
                    return Object.keys(this.selectedExtrasQty || {})
                        .map(key => {
                            const qty = parseInt(this.selectedExtrasQty[key] || 0);
                            const ext = qty > 0 ? this.findExtra(key) : null;
                            if (!ext) return null;

                            const price = parseFloat(ext.price || 0);
                            const perGroup = ['per_group', 'per_booking'].includes(ext.price_type || 'per_person');
                            const chargeQty = perGroup ? 1 : Math.min(qty, this.totalGuests);
                            const adultUnits = perGroup ? 0 : Math.min(chargeQty, parseInt(this.adults || 0));
                            const childUnits = perGroup ? 0 : Math.max(0, chargeQty - adultUnits);
                            const childPrice = this.extraChildUnitPrice(ext);
                            const lineTotal = perGroup
                                ? price
                                : (adultUnits * price) + (childUnits * childPrice);

                            return {
                                id: key,
                                name: ext.name || ext.title || '',
                                detail: perGroup
                                    ? '{{ addslashes(__('per Group')) }}'
                                    : (qty + ' × ' + this.money(price)),
                                lineTotal: lineTotal
                            };
                        })
                        .filter(Boolean);
                },
                get extrasCost() {
                    return this.selectedExtraLines.reduce((sum, line) => sum + line.lineTotal, 0);
                },
                get countSelectedExtras() { return this.selectedExtraLines.length; },
                get totalPrice() { return this.travelerTotal + this.roomSupplement + this.extrasCost + this.arrivalAccommodationCost + this.transferCost + (this.pickupConfig && this.pickupConfig.pickup_fee ? parseFloat(this.pickupConfig.pickup_fee) : 0); },
                get depositRequired() { return (this.totalPrice * this.depositPct) / 100; },
                get balanceDue() { return Math.max(0, this.totalPrice - this.depositRequired); }
            }">
            {{-- Left Side: Booking Form --}}
            <div class="lg:col-span-8">
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="bg-safari-dark p-8 text-white">
                        <h1 class="font-display text-3xl font-bold mb-2">{{ __('Finalize Your Booking') }}</h1>
                        <p class="text-white/60">{{ __('Complete the details below to secure your Tanzanian adventure.') }}</p>
                    </div>

                    <form action="{{ route('booking.store', $tour->slug) }}" method="POST" class="p-8">
                        @csrf
                        <input type="hidden" name="tier" value="{{ $selectedTierId }}">

                        {{-- Progress indicator. Each control is a labelled button;
                             the active step is announced to assistive tech. --}}
                        <nav aria-label="{{ __('Booking progress') }}" class="mb-10">
                            <ol class="flex flex-wrap gap-3">
                                <li class="flex-1">
                                    <button type="button" @click="goToStep(1)" aria-label="{{ __('Go to step 1: Trip details') }}"
                                            :aria-current="step === 1 ? 'step' : null"
                                            class="w-full flex items-center gap-2 px-3 py-2 rounded-xl border text-xs font-bold transition-colors"
                                            :class="step === 1 ? 'border-gold-500 bg-gold-50 text-gold-700' : 'border-gray-200 text-gray-500 hover:border-gold-300'">
                                        <span class="w-8 h-8 shrink-0 rounded-full bg-gold-100 text-gold-600 flex items-center justify-center text-sm font-bold" aria-hidden="true">1</span>
                                        <span>{{ __('Trip Details') }}</span>
                                    </button>
                                </li>
                                <li class="flex-1">
                                    <button type="button" @click="goToStep(2)" aria-label="{{ __('Go to step 2: Customer information') }}"
                                            :aria-current="step === 2 ? 'step' : null"
                                            class="w-full flex items-center gap-2 px-3 py-2 rounded-xl border text-xs font-bold transition-colors"
                                            :class="step === 2 ? 'border-gold-500 bg-gold-50 text-gold-700' : 'border-gray-200 text-gray-500 hover:border-gold-300'">
                                        <span class="w-8 h-8 shrink-0 rounded-full bg-gold-100 text-gold-600 flex items-center justify-center text-sm font-bold" aria-hidden="true">2</span>
                                        <span>{{ __('Customer Information') }}</span>
                                    </button>
                                </li>
                                <li class="flex-1">
                                    <button type="button" @click="goToStep(3)" aria-label="{{ __('Go to step 3: Summary and payment') }}"
                                            :aria-current="step === 3 ? 'step' : null"
                                            class="w-full flex items-center gap-2 px-3 py-2 rounded-xl border text-xs font-bold transition-colors"
                                            :class="step === 3 ? 'border-gold-500 bg-gold-50 text-gold-700' : 'border-gray-200 text-gray-500 hover:border-gold-300'">
                                        <span class="w-8 h-8 shrink-0 rounded-full bg-gold-100 text-gold-600 flex items-center justify-center text-sm font-bold" aria-hidden="true">3</span>
                                        <span>{{ __('Summary & Payment') }}</span>
                                    </button>
                                </li>
                            </ol>
                            <span class="sr-only" aria-live="polite" x-text="'{{ __('Step') }} ' + step + ' / 3'"></span>
                        </nav>

                        {{-- STEP 1: TRIP DETAILS. x-show (not x-if) keeps every field
                             in the DOM so values survive step navigation. --}}
                        <div x-show="step === 1" class="space-y-10">

                        {{-- Travel dates & guests --}}
                        <div class="mb-10">
                            <h2 class="text-lg font-bold text-gray-900 mb-6">{{ __('Travel Dates & Guests') }}</h2>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div>
                                    <label for="travel_date" class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">{{ __('Travel Date') }}</label>
                                    <input id="travel_date" type="date" name="travel_date" required min="{{ date('Y-m-d', strtotime('+1 day')) }}" value="{{ old('travel_date') }}" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3.5 focus:outline-none focus:ring-2 focus:ring-gold-500/20 focus:border-gold-500 transition-all">
                                </div>
                                <div>
                                    <label for="number_of_adults" class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">{{ __('No. of Adults') }}</label>
                                    <input id="number_of_adults" type="number" name="number_of_adults" required min="1" x-model="adults" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3.5 focus:outline-none focus:ring-2 focus:ring-gold-500/20 focus:border-gold-500 transition-all">
                                </div>
                                <div>
                                    <label for="number_of_children" class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">{{ __('No. of Children') }}</label>
                                    <input id="number_of_children" type="number" name="number_of_children" min="0" x-model="children" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3.5 focus:outline-none focus:ring-2 focus:ring-gold-500/20 focus:border-gold-500 transition-all">
                                </div>
                            </div>

                            {{-- One age selector per child. Each age is priced from the
                                 package's trusted bracket configuration. --}}
                            <template x-if="parseInt(children || 0) > 0">
                                <div class="mt-6 rounded-2xl border border-gray-200 bg-gray-50/70 p-5">
                                    <p class="text-xs font-bold text-gray-600 uppercase tracking-widest mb-3">{{ __('Child ages') }}</p>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <template x-for="(age, index) in childAges" :key="index">
                                            <div>
                                                <label :for="'child_age_' + index" class="block text-[11px] font-bold text-gray-500 mb-1" x-text="'{{ __('Child') }} ' + (index + 1)"></label>
                                                <select :id="'child_age_' + index" :name="'children_ages[' + index + ']'" x-model="childAges[index]"
                                                        class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-gold-500/20 focus:border-gold-500">
                                                    <option value="">{{ __('Select age') }}</option>
                                                    <template x-for="option in childAgeOptions()" :key="option">
                                                        <option :value="option" x-text="option + ' {{ __('years') }}'"></option>
                                                    </template>
                                                </select>
                                                <p class="mt-1 text-[11px] font-semibold"
                                                   :class="childLine(age) ? 'text-emerald-700' : 'text-amber-700'"
                                                   x-text="childLine(age) ? money(childLine(age).price) : (childPricingMissing ? '{{ __('Pricing not configured') }}' : '{{ __('Select an age') }}')"></p>
                                            </div>
                                        </template>
                                    </div>
                                    <p x-show="childPricingMissing" x-cloak class="mt-3 text-xs font-semibold text-amber-800 leading-relaxed">
                                        {{ __('Child pricing has not been configured for this package. Please contact our administrator before booking so we can confirm the correct child rate.') }}
                                    </p>
                                    <p x-show="!childPricingMissing && childPricingIncomplete" x-cloak class="mt-3 text-xs font-semibold text-amber-800 leading-relaxed">
                                        {{ __('Select an age for every child. If an age has no configured rate, please contact our administrator.') }}
                                    </p>
                                    @error('children_ages')<p class="mt-2 text-xs font-semibold text-red-600">{{ $message }}</p>@enderror
                                    @error('children_ages.*')<p class="mt-2 text-xs font-semibold text-red-600">{{ $message }}</p>@enderror
                                </div>
                            </template>

                            {{-- Group discount rules are configured by the administrator;
                                 the table is informational and never per-person pricing. --}}
                            <div x-show="groupDiscountEnabled && groupTiers.length" x-cloak class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-2 rounded-2xl border border-emerald-200 bg-emerald-50/60 p-4">
                                <p class="sm:col-span-2 text-xs font-black uppercase tracking-widest text-emerald-800">{{ __('Group discount') }}</p>
                                <template x-for="tier in groupTiers" :key="tier.min_travelers + '-' + (tier.max_travelers || 'plus')">
                                    <div class="flex items-center justify-between rounded-lg bg-white/80 border border-emerald-100 px-3 py-2 text-xs">
                                        <span class="font-semibold text-gray-700" x-text="tier.max_travelers === null
                                            ? tier.min_travelers + '+ {{ __('travelers') }}'
                                            : (tier.min_travelers === tier.max_travelers
                                                ? tier.min_travelers + ' {{ __('traveler') }}'
                                                : tier.min_travelers + '-' + tier.max_travelers + ' {{ __('travelers') }}')"></span>
                                        <span class="font-black text-emerald-800" x-text="Number(tier.discount_percent).toFixed(0) + '%'"></span>
                                    </div>
                                </template>
                                <p class="sm:col-span-2 text-[11px] font-medium text-emerald-900/80">
                                    <span x-show="!groupDiscountCombinesChildren">{{ __('Only paying travelers count toward the group size. The discount is applied once to the adult subtotal after child pricing.') }}</span>
                                    <span x-show="groupDiscountCombinesChildren">{{ __('Only paying travelers count toward the group size. The discount is applied once to the adult and paying child subtotals after child pricing.') }}</span>
                                </p>
                            </div>
                        </div>

                        {{-- Accommodation package & room type --}}
                        @if(isset($packages) && count($packages) > 0)
                        <div class="mb-10 pt-4 border-t border-gray-100">
                            <h2 class="text-lg font-bold text-gray-900 mb-6">{{ __('Select Accommodation Package') }}</h2>

                            @if($selectedTier && $tierDisplayPrice)
                                <div class="mb-6 rounded-2xl border border-amber-300 bg-amber-50/70 px-5 py-4 text-sm text-amber-900">
                                    <span class="block text-[10px] font-black uppercase tracking-widest text-amber-700">{{ __('Selected accommodation level') }}</span>
                                    <span class="font-bold">{{ $selectedTier['name'] ?? '' }}</span>
                                    <span class="ml-2 font-black">{{ $tierDisplayPrice }} / {{ __('person') }}</span>
                                    <span class="block text-xs mt-1 text-amber-800">{{ __('This price is used for the booking total and deposit below.') }}</span>
                                </div>
                            @endif

                            <div class="grid grid-cols-1 gap-4 mb-6">
                                @foreach($packages as $pkg)
                                <label class="relative flex flex-col p-6 rounded-2xl border-2 cursor-pointer transition-all shadow-xs"
                                       :class="selectedPackageId == {{ $pkg->id }} ? 'border-amber-500 bg-amber-50/20' : 'border-gray-200 bg-white hover:border-gray-300'">
                                    <div class="flex items-center justify-between mb-2">
                                        <div class="flex items-center gap-3">
                                            <input type="radio" name="tour_package_id" aria-label="{{ $pkg->name }}" value="{{ $pkg->id }}" x-model="selectedPackageId" class="w-5 h-5 text-amber-600 focus:ring-amber-500">
                                            <span class="font-bold text-gray-900 text-base">{{ $pkg->name }}</span>
                                        </div>
                                        <span class="font-black text-amber-700 text-lg">{{ $tierDisplayPrice ?: $pkg->formatted_selling_price }} / person</span>
                                    </div>

                                    @if($pkg->description)
                                    <p class="text-xs text-gray-600 mb-4 pl-8">{{ $pkg->description }}</p>
                                    @endif

                                    {{-- Nightly Hotel Breakdown --}}
                                    @if($pkg->itineraryDays->count() > 0)
                                    <div class="pl-8 pt-3 border-t border-gray-100 grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs text-stone-700">
                                        @foreach($pkg->itineraryDays as $day)
                                        <div class="flex items-start gap-2 bg-white/80 p-2 rounded-lg border border-gray-100">
                                            <span class="font-bold text-amber-800 shrink-0">Day {{ $day->day_number }}:</span>
                                            <span class="truncate font-semibold">{{ $day->accommodation->name ?? 'Standard Lodge' }}</span>
                                        </div>
                                        @endforeach
                                    </div>
                                    @endif
                                </label>
                                @endforeach
                            </div>

                            {{-- Fixed departure selection --}}
                            @foreach($packages as $pkg)
                                @if(\Illuminate\Support\Facades\Schema::hasTable('package_departures') && $pkg->relationLoaded('departures') && $pkg->departures->count() > 0)
                                    <div x-show="String(selectedPackageId) === '{{ $pkg->id }}'" x-cloak class="mb-6">
                                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">{{ __('Select Departure') }}</label>
                                        <select name="package_departure_id" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3.5">
                                            <option value="">{{ __('Choose a departure') }}</option>
                                            @foreach($pkg->departures as $departure)
                                                @if($departure->is_active && ! $departure->isSoldOut())
                                                    <option value="{{ $departure->id }}" @selected((string) old('package_departure_id') === (string) $departure->id)>
                                                        {{ $departure->start_date->format('d M Y') }}@if($departure->end_date) - {{ $departure->end_date->format('d M Y') }}@endif
                                                        ({{ $departure->seats_remaining }} {{ __('seats left') }})
                                                    </option>
                                                @endif
                                            @endforeach
                                        </select>
                                        @error('package_departure_id')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                                    </div>
                                @endif
                            @endforeach

                            {{-- Room allocation (TourRadar-style): packages that define
                                 room options get a full traveller-to-room step. --}}
                            <div x-show="allocationUsed" x-cloak class="space-y-4 pt-4 border-t border-gray-100">
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">{{ __('Choose Your Rooms') }}</label>
                                    <p class="text-xs text-stone-500 mb-4">{{ __('Allocate every traveler to a room. Room supplements are added on top of the per-person price.') }}</p>
                                </div>

                                <div class="space-y-4">
                                    <template x-for="option in activeRoomOptions" :key="option.room_type_id">
                                        <div class="rounded-2xl border p-5 transition-colors"
                                             :class="roomOccupancyError(option) ? 'border-red-300 bg-red-50/40' : 'border-gray-200 bg-white'">
                                            <div class="flex flex-wrap items-start justify-between gap-3">
                                                <div>
                                                    <span class="font-bold text-gray-900" x-text="option.name"></span>
                                                    <span class="block text-[11px] text-gray-500 font-semibold" x-text="'{{ __('Max') }} ' + option.max_occupancy + ' {{ __('guests per room') }}'"></span>
                                                    <p x-show="option.occupancy_notes" x-cloak class="text-[11px] text-stone-500 mt-1" x-text="option.occupancy_notes"></p>
                                                </div>
                                                <span x-show="roomLineSupplement(option) > 0" x-cloak
                                                      class="text-sm font-black text-amber-700"
                                                      x-text="'+' + money(roomLineSupplement(option))"></span>
                                            </div>

                                            <div class="grid grid-cols-3 gap-3 mt-4">
                                                <div>
                                                    <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-1" x-text="'{{ __('Rooms') }}'"></label>
                                                    <input type="number" min="0" max="10"
                                                           :value="roomSelection(option.room_type_id).room_count"
                                                           @input="setRoomCount(option.room_type_id, $event.target.value)"
                                                           aria-label="Number of rooms"
                                                           class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2.5 text-sm font-bold focus:outline-none focus:ring-2 focus:ring-gold-500/20 focus:border-gold-500">
                                                </div>
                                                <div>
                                                    <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-1" x-text="'{{ __('Adults') }}'"></label>
                                                    <input type="number" min="0" :max="adults"
                                                           :value="roomSelection(option.room_type_id).adults"
                                                           @input="setRoomAdults(option.room_type_id, $event.target.value)"
                                                           aria-label="Adults in this room type"
                                                           class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2.5 text-sm font-bold focus:outline-none focus:ring-2 focus:ring-gold-500/20 focus:border-gold-500">
                                                </div>
                                                <div>
                                                    <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-1" x-text="'{{ __('Children') }}'"></label>
                                                    <input type="number" min="0" :max="children"
                                                           :value="roomSelection(option.room_type_id).children"
                                                           @input="setRoomChildren(option.room_type_id, $event.target.value)"
                                                           aria-label="Children in this room type"
                                                           class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2.5 text-sm font-bold focus:outline-none focus:ring-2 focus:ring-gold-500/20 focus:border-gold-500">
                                                </div>
                                            </div>

                                            <template x-if="roomSelection(option.room_type_id).room_count > 0">
                                                <div>
                                                    <input type="hidden" :name="'room_selections[' + option.room_type_id + '][room_type_id]'" :value="option.room_type_id">
                                                    <input type="hidden" :name="'room_selections[' + option.room_type_id + '][room_count]'" :value="roomSelection(option.room_type_id).room_count">
                                                    <input type="hidden" :name="'room_selections[' + option.room_type_id + '][adults]'" :value="roomSelection(option.room_type_id).adults">
                                                    <input type="hidden" :name="'room_selections[' + option.room_type_id + '][children]'" :value="roomSelection(option.room_type_id).children">
                                                </div>
                                            </template>

                                            <p x-show="roomOccupancyError(option)" x-cloak class="mt-3 text-xs font-semibold text-red-700">
                                                {{ __('This allocation exceeds the room capacity or the package child policy.') }}
                                            </p>
                                        </div>
                                    </template>
                                </div>

                                <div class="rounded-xl border px-4 py-3 text-sm font-semibold"
                                     :class="roomAllocationComplete ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-amber-200 bg-amber-50 text-amber-800'">
                                    <span x-show="remainingAdults > 0" x-text="remainingAdults + ' {{ __('adult(s) still need a room') }}'"></span>
                                    <span x-show="remainingAdults > 0 && remainingChildren > 0"> · </span>
                                    <span x-show="remainingChildren > 0" x-text="remainingChildren + ' {{ __('child(ren) still need a room') }}'"></span>
                                    <span x-show="roomAllocationComplete">{{ __('All travelers have been allocated.') }}</span>
                                </div>
                            </div>

                            {{-- Legacy single room preference for tours/packages
                                 without configured room options. --}}
                            @if(isset($roomTypes) && count($roomTypes) > 0)
                            <div x-show="!allocationUsed" class="space-y-3">
                                <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">{{ __('Room Preference') }}</label>
                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                    @foreach($roomTypes as $rt)
                                    <label class="p-4 rounded-xl border cursor-pointer transition-all flex flex-col justify-between"
                                           :class="selectedRoomTypeId == {{ $rt->id }} ? 'border-amber-500 bg-amber-50/30 font-bold' : 'border-gray-200 bg-gray-50'">
                                        <div class="flex justify-between items-center mb-1">
                                            <span class="text-xs text-gray-900 font-bold">{{ $rt->name }}</span>
                                            <input type="radio" name="room_type_id" aria-label="{{ $rt->name }}" value="{{ $rt->id }}" x-model="selectedRoomTypeId" class="w-4 h-4 text-amber-600 focus:ring-amber-500">
                                        </div>
                                        <span class="text-[10px] text-gray-500">Max {{ $rt->max_occupants }} Guests</span>
                                    </label>
                                    @endforeach
                                </div>
                            </div>
                            @endif
                        </div>
                        @endif

                        {{-- Optional extras (cards share the live price state) --}}
                        @if(!empty($tour->extras) && is_array($tour->extras) && count($tour->extras) > 0)
                        <div class="mb-10 pt-4 border-t border-gray-100">
                            <div class="flex items-center justify-between mb-6">
                                <div>
                                    <h2 class="text-xl font-black text-gray-900 font-display tracking-tight">{{ __('Add optional extras') }}</h2>
                                    <p class="text-xs text-stone-500 font-medium mt-0.5">{{ __('Select add-ons to customize your safari experience.') }}</p>
                                </div>

                                <span class="text-xs font-bold text-amber-800 bg-amber-50 px-3 py-1 rounded-full border border-amber-200"
                                      x-show="countSelectedExtras > 0"
                                      x-text="countSelectedExtras + ' Extra(s) Selected (+ ' + symbol + Number(extrasCost).toFixed(decimals) + ')'">
                                </span>
                            </div>

                            <div class="space-y-4">
                                @foreach($extras as $eIndex => $ext)
                                    @php
                                        $extId = $ext['id'] ?? 'ext_' . $eIndex;
                                        $exName = is_array($ext) ? ($ext['name'] ?? $ext['title'] ?? '') : $ext;
                                        $exDesc = is_array($ext) ? ($ext['description'] ?? '') : '';
                                        $exPrice = (float)($ext['price'] ?? 0);
                                        $exType = is_array($ext) ? ($ext['price_type'] ?? 'per_person') : 'per_person';
                                        $unitLabel = ($exType === 'per_group') ? __('per Group') : __('per Traveler');
                                    @endphp
                                    @if(!empty($exName))
                                    <div x-data="{ expanded: false }"
                                         class="p-5 rounded-2xl border transition-all duration-200 shadow-2xs"
                                         :class="isExtraSelected('{{ $extId }}') ? 'bg-amber-50/80 border-amber-500 ring-2 ring-amber-500/20 shadow-md' : 'bg-white border-stone-200 hover:border-amber-400/60'">

                                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                                            {{-- Left Checkbox & Text --}}
                                            <div class="flex items-start gap-3.5 flex-1">
                                                {{-- Hidden input for form submission --}}
                                                <input type="hidden"
                                                       name="selected_extras_qty[{{ $extId }}]"
                                                       :value="isExtraSelected('{{ $extId }}') ? getExtraQty('{{ $extId }}') : 0">

                                                <button type="button"
                                                        @click="toggleExtraById('{{ $extId }}')"
                                                        class="mt-0.5 min-w-[44px] min-h-[44px] rounded-lg border flex items-center justify-center transition-all shrink-0 cursor-pointer"
                                                        :class="isExtraSelected('{{ $extId }}') ? 'bg-amber-500 border-amber-600 text-stone-950 font-black shadow-xs' : 'bg-stone-100 border-stone-300 text-transparent hover:border-amber-400'">
                                                    ✓
                                                </button>

                                                <div class="space-y-1">
                                                    <div class="flex items-center gap-2">
                                                        <button type="button" class="inline-flex min-h-[44px] items-center font-bold text-stone-900 text-base leading-snug text-left cursor-pointer hover:text-amber-800 transition-colors" @click="toggleExtraById('{{ $extId }}')">
                                                            {{ $exName }}
                                                        </button>
                                                        <span x-show="isExtraSelected('{{ $extId }}')" class="text-[9px] font-black uppercase px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 border border-emerald-300">
                                                            ✓ Added
                                                        </span>
                                                    </div>

                                                    @if(!empty($exDesc))
                                                        <div class="text-xs text-stone-600 leading-relaxed font-normal">
                                                            <template x-if="!expanded && '{{ addslashes($exDesc) }}'.length > 130">
                                                                <span>
                                                                    {{ Str::limit($exDesc, 130) }}
                                                                    <button type="button" @click="expanded = true" class="inline-flex min-h-[44px] items-center text-amber-800 hover:underline font-bold ml-1 cursor-pointer">Read more</button>
                                                                </span>
                                                            </template>
                                                            <template x-if="expanded || '{{ addslashes($exDesc) }}'.length <= 130">
                                                                <span>
                                                                    {{ $exDesc }}
                                                                    <button type="button" x-show="expanded && '{{ addslashes($exDesc) }}'.length > 130" @click="expanded = false" class="inline-flex min-h-[44px] items-center text-amber-800 hover:underline font-bold ml-1 cursor-pointer">Show less</button>
                                                                </span>
                                                            </template>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>

                                            {{-- Right Price & Selection Controls --}}
                                            <div class="flex flex-wrap items-center justify-between md:justify-end gap-3 shrink-0 border-t md:border-t-0 border-stone-100 pt-3 md:pt-0">
                                                <div class="text-left md:text-right">
                                                    <div class="text-base sm:text-lg font-black text-stone-900">{{ $symbol }}{{ number_format($exPrice, $decimals) }}</div>
                                                    <div class="text-[10px] font-bold text-stone-500 uppercase tracking-wider">{{ $unitLabel }}</div>
                                                </div>

                                                {{-- Quantity Selector (per-person extras only) --}}
                                                @if($exType === 'per_group')
                                                    <span x-show="isExtraSelected('{{ $extId }}')" class="text-[10px] font-black uppercase text-emerald-800 bg-emerald-50 border border-emerald-200 px-3 py-2 rounded-xl">1 {{ __('Group') }}</span>
                                                @else
                                                <div x-show="isExtraSelected('{{ $extId }}')" class="flex items-center gap-2">
                                                    <select aria-label="{{ __('Quantity for') }} {{ $exName }}" :value="getExtraQty('{{ $extId }}')"
                                                            @change="setExtraQty('{{ $extId }}', $event.target.value)"
                                                            class="bg-white border border-amber-400 rounded-xl px-3 py-2 text-xs font-black text-stone-900 outline-none focus:ring-2 focus:ring-amber-500 shadow-2xs">
                                                        <template x-for="n in totalGuests" :key="n">
                                                            <option :value="n" x-text="n + ' ' + (n > 1 ? '{{ __("Travelers") }}' : '{{ __("Traveler") }}')"></option>
                                                        </template>
                                                    </select>
                                                </div>
                                                @endif

                                                {{-- Select/Add Toggle Button --}}
                                                <button type="button"
                                                        @click="toggleExtraById('{{ $extId }}')"
                                                        class="min-h-[44px] px-4 py-2.5 rounded-xl font-black text-xs uppercase tracking-wider transition-all cursor-pointer shadow-2xs flex items-center gap-1.5"
                                                        :class="isExtraSelected('{{ $extId }}') ? 'bg-amber-500 text-stone-950 hover:bg-amber-600' : 'bg-stone-900 hover:bg-stone-800 text-amber-400'">
                                                    <span x-text="isExtraSelected('{{ $extId }}') ? '✓ Selected' : '+ Add Extra'"></span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <div class="mb-10" x-show="arrivalAccommodationDetails" x-cloak>
                            <h2 class="text-lg font-bold text-gray-900 mb-4">{{ __('Arrival accommodation') }}</h2>
                            <template x-if="arrivalAccommodationDetails">
                                <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-2xs">
                                    <p class="text-sm font-bold text-stone-900" x-text="arrivalAccommodationDetails.label"></p>

                                    <template x-if="arrivalAccommodationDetails.mode === 'included'">
                                        <p class="mt-2 text-xs font-semibold text-emerald-700">{{ __('Included in this package.') }}</p>
                                    </template>

                                    <template x-if="arrivalAccommodationDetails.mode === 'not_included'">
                                        <p class="mt-2 text-xs font-semibold text-stone-500">{{ __('Not included. Your consultant can arrange it separately.') }}</p>
                                    </template>

                                    {{-- Arrival date is optional: Day 1 (the tour start
                                         date) is always supported. An earlier date
                                         simply selects pre-tour nights. --}}
                                    <template x-if="arrivalNightsSelectable">
                                        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div>
                                                <label for="arrival_date" class="block text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-1">{{ __('Arrival date (optional)') }}</label>
                                                <input id="arrival_date" type="date" name="arrival_date" x-model="arrivalDate"
                                                       :max="new Date().toISOString().split('T')[0]"
                                                       class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/20 focus:border-gold-500">
                                                <p class="mt-1 text-[11px] text-stone-500">{{ __('Leave empty to arrive on the tour\'s first day.') }}</p>
                                            </div>
                                            <div>
                                                <label for="arrival_nights" class="block text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-1">{{ __('Pre-tour nights') }}</label>
                                                <select id="arrival_nights" x-model.number="arrivalNights" @change="arrivalAccommodation = arrivalNights > 0"
                                                        class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/20 focus:border-gold-500">
                                                    <option :value="0">{{ __('0 — arrive on Day 1') }}</option>
                                                    <template x-for="n in 14" :key="n">
                                                        <option :value="n" x-text="n + ' {{ __('night(s) before the tour') }}'"></option>
                                                    </template>
                                                </select>
                                                <input type="hidden" name="arrival_nights" :value="arrivalNights">
                                            </div>
                                        </div>
                                    </template>

                                    <template x-if="arrivalAccommodationDetails.mode === 'separate' && arrivalNights > 0">
                                        <div class="mt-4 rounded-xl bg-amber-50 border border-amber-200 px-4 py-3 flex items-center justify-between">
                                            <span class="text-xs font-semibold text-amber-900">
                                                <span x-text="arrivalNights"></span> × <span class="font-black" x-text="money(arrivalAccommodationDetails.price)"></span>
                                                <span x-show="arrivalAccommodationDetails.unit === 'night'">{{ __('per night') }}</span>
                                            </span>
                                            <span class="text-sm font-black text-amber-800" x-text="money(arrivalAccommodationCost)"></span>
                                        </div>
                                    </template>

                                    <template x-if="arrivalAccommodationDetails.mode === 'separate' && arrivalNights > 0 && arrivalAccommodationCost <= 0">
                                        <p class="mt-3 text-xs font-semibold text-amber-800">
                                            {{ __('The pre-tour night price has not been configured. Our consultant will confirm it with you.') }}
                                        </p>
                                    </template>
                                </div>
                            </template>
                        </div>

                        {{-- Airport transfer: included / optional / not included. --}}
                        <div class="mb-10" x-show="transferDetails" x-cloak>
                            <h2 class="text-lg font-bold text-gray-900 mb-4">{{ __('Airport transfer') }}</h2>
                            <template x-if="transferDetails">
                                <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-2xs">
                                    <p class="text-sm font-bold text-stone-900" x-text="transferDetails.label"></p>

                                    <template x-if="transferDetails.mode === 'included'">
                                        <p class="mt-2 text-xs font-semibold text-emerald-700">{{ __('Included in this package.') }}</p>
                                    </template>

                                    <template x-if="transferDetails.mode === 'not_included'">
                                        <p class="mt-2 text-xs font-semibold text-stone-500">{{ __('Not included. Your consultant can arrange it separately.') }}</p>
                                    </template>

                                    <template x-if="transferDetails.mode === 'optional'">
                                        <label class="mt-3 flex items-start gap-3 cursor-pointer">
                                            <input type="checkbox" name="airport_transfer" value="1" x-model="transferRequested"
                                                   class="mt-0.5 w-4 h-4 rounded border-stone-300 text-amber-600 focus:ring-amber-500">
                                            <span class="text-xs text-stone-600">
                                                {{ __('Add airport transfer to my booking') }}
                                                <strong class="text-stone-900" x-text="money(transferDetails.price)"></strong>
                                                <span x-show="transferDetails.unit === 'per_person'">{{ __('per person') }}</span>
                                                <span x-show="transferDetails.unit === 'per_group'">{{ __('per group') }}</span>
                                            </span>
                                        </label>
                                    </template>

                                    <template x-if="transferDetails.mode === 'optional' && transferRequested && transferDetails.price <= 0">
                                        <p class="mt-3 text-xs font-semibold text-amber-800">
                                            {{ __('The transfer price has not been configured. Our consultant will confirm it with you.') }}
                                        </p>
                                    </template>
                                </div>
                            </template>
                        </div>

                        <div class="mb-10">
                            <h2 class="text-lg font-bold text-gray-900 mb-6">{{ __('Where would you like us to pick you up?') }}</h2>
                            <p class="text-sm text-gray-600 mb-6">{{ __('Select your preferred pickup arrangement. The options shown depend on what this tour supports.') }}</p>

                            <div x-data="{
                                pickupType: @js($bookingPickupType ?? $selectedPickupLocation === null ? '' : (str_contains(strtolower($selectedPickupLocation), 'airport') ? 'airport_pickup' : 'hotel_pickup')),
                                showHotel: false,
                                showAirport: false,
                                showOther: false,
                                showMeeting: false,
                                showOwn: false,
                                pickupOptions: @js($pickupConfig['options'] ?? []),
                                defaultMeetingPoint: @js($pickupConfig['default_meeting_point_name'] ?? null),
                                meetingPointAddress: @js($pickupConfig['meeting_point_address'] ?? null),
                                meetingPointMapUrl: @js($pickupConfig['meeting_point_google_maps_url'] ?? null),
                                pickupFee: @js($pickupConfig['pickup_fee'] ?? 0),
                                pickupPricingType: @js($pickupConfig['pickup_pricing_type'] ?? 'included'),
                                pickupAreaName: @js($pickupConfig['pickup_area_name'] ?? null),
                                pickupTimeInfo: @js($pickupConfig['pickup_time_info'] ?? null),
                                init() {
                                    // Determine initial type from preselected location name.
                                    const name = (this.pickupType || '').toLowerCase();
                                    if (name.includes('airport')) this.pickupType = 'airport_pickup';
                                    else if (name.includes('hotel')) this.pickupType = 'hotel_pickup';
                                    else if (name.includes('own') || name.includes('transport')) this.pickupType = 'own_transport';
                                    else if (name.includes('meeting')) this.pickupType = 'designated_meeting_point';
                                    else this.pickupType = this.pickupOptions[0] || 'hotel_pickup';
                                },
                                get typeLabel() {
                                    const labels = {
                                        'hotel_pickup': '{{ __('Hotel Pickup') }}',
                                        'airport_pickup': '{{ __('Airport Pickup') }}',
                                        'twina_office': '{{ __('Twina Safaris Office') }}',
                                        'designated_meeting_point': '{{ __('Designated Meeting Point') }}',
                                        'custom_location': '{{ __('Other Location') }}',
                                        'own_transport': '{{ __('I Will Arrange My Own Transport') }}',
                                    };
                                    return labels[this.pickupType] || this.pickupType;
                                },
                                get isCustom() {
                                    return this.pickupType === 'custom_location';
                                },
                                get isOwn() {
                                    return this.pickupType === 'own_transport';
                                },
                                get isMeeting() {
                                    return this.pickupType === 'designated_meeting_point';
                                },
                                get showFeeLine() {
                                    return this.pickupPricingType === 'additional_charge' || this.pickupPricingType === 'area_based_free_or_charge';
                                }
                            }">
                                {{-- Selection Grid --}}
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    {{-- Hotel Pickup --}}
                                    <label
                                        :class="['relative flex flex-col p-6 bg-white border-2 border-gray-100 rounded-[2rem] cursor-pointer hover:border-gold-500 transition-all has-[:checked]:border-gold-500 has-[:checked]:bg-gold-50/20 group shadow-sm', { 'border-amber-500 bg-amber-50/20': pickupType === 'hotel_pickup' }]"
                                        @click="pickupType = 'hotel_pickup'"
                                    >
                                        <input type="radio" name="pickup_type" value="hotel_pickup"
                                               :checked="pickupType === 'hotel_pickup'" class="absolute top-4 right-4 w-5 h-5 text-gold-600 border-gray-300 focus:ring-gold-500">
                                        <div class="w-12 h-12 bg-gray-100 rounded-2xl flex items-center justify-center text-2xl group-hover:scale-110 transition-transform mb-4">🏨</div>
                                        <span class="block font-black text-gray-900 text-xs uppercase tracking-widest leading-tight">{{ __('Hotel Pickup') }}</span>
                                        <span class="block text-[10px] text-gray-500 mt-1">{{ __('From your hotel or lodge') }}</span>
                                    </label>

                                    {{-- Airport Pickup --}}
                                    <label
                                        :class="['relative flex flex-col p-6 bg-white border-2 border-gray-100 rounded-[2rem] cursor-pointer hover:border-gold-500 transition-all has-[:checked]:border-gold-500 has-[:checked]:bg-gold-50/20 group shadow-sm', { 'border-amber-500 bg-amber-50/20': pickupType === 'airport_pickup' }]"
                                        @click="pickupType = 'airport_pickup'"
                                    >
                                        <input type="radio" name="pickup_type" value="airport_pickup"
                                               :checked="pickupType === 'airport_pickup'" class="absolute top-4 right-4 w-5 h-5 text-gold-600 border-gray-300 focus:ring-gold-500">
                                        <div class="w-12 h-12 bg-gray-100 rounded-2xl flex items-center justify-center text-2xl group-hover:scale-110 transition-transform mb-4">✈️</div>
                                        <span class="block font-black text-gray-900 text-xs uppercase tracking-widest leading-tight">{{ __('Airport Pickup') }}</span>
                                        <span class="block text-[10px] text-gray-500 mt-1">{{ __('Flight details & arrival') }}</span>
                                    </label>

                                    {{-- Twina Safaris Office --}}
                                    <label
                                        :class="['relative flex flex-col p-6 bg-white border-2 border-gray-100 rounded-[2rem] cursor-pointer hover:border-gold-500 transition-all has-[:checked]:border-gold-500 has-[:checked]:bg-gold-50/20 group shadow-sm', { 'border-amber-500 bg-amber-50/20': pickupType === 'twina_office' }]"
                                        @click="pickupType = 'twina_office'"
                                    >
                                        <input type="radio" name="pickup_type" value="twina_office"
                                               :checked="pickupType === 'twina_office'" class="absolute top-4 right-4 w-5 h-5 text-gold-600 border-gray-300 focus:ring-gold-500">
                                        <div class="w-12 h-12 bg-gray-100 rounded-2xl flex items-center justify-center text-2xl group-hover:scale-110 transition-transform mb-4">🏢</div>
                                        <span class="block font-black text-gray-900 text-xs uppercase tracking-widest leading-tight">{{ __('Twina Safaris Office') }}</span>
                                        <span class="block text-[10px] text-gray-500 mt-1">{{ __('Meet at our office') }}</span>
                                    </label>

                                    {{-- Designated Meeting Point --}}
                                    <label
                                        :class="['relative flex flex-col p-6 bg-white border-2 border-gray-100 rounded-[2rem] cursor-pointer hover:border-gold-500 transition-all has-[:checked]:border-gold-500 has-[:checked]:bg-gold-50/20 group shadow-sm', { 'border-amber-500 bg-amber-50/20': pickupType === 'designated_meeting_point' }]"
                                        @click="pickupType = 'designated_meeting_point'"
                                    >
                                        <input type="radio" name="pickup_type" value="designated_meeting_point"
                                               :checked="pickupType === 'designated_meeting_point'" class="absolute top-4 right-4 w-5 h-5 text-gold-600 border-gray-300 focus:ring-gold-500">
                                        <div class="w-12 h-12 bg-gray-100 rounded-2xl flex items-center justify-center text-2xl group-hover:scale-110 transition-transform mb-4">📍</div>
                                        <span class="block font-black text-gray-900 text-xs uppercase tracking-widest leading-tight">{{ __('Designated Meeting Point') }}</span>
                                        <span class="block text-[10px] text-gray-500 mt-1">{{ __('Configured by Twina Safaris') }}</span>
                                    </label>

                                    {{-- Other Location --}}
                                    <label
                                        :class="['relative flex flex-col p-6 bg-white border-2 border-gray-100 rounded-[2rem] cursor-pointer hover:border-gold-500 transition-all has-[:checked]:border-gold-500 has-[:checked]:bg-gold-50/20 group shadow-sm', { 'border-amber-500 bg-amber-50/20': pickupType === 'custom_location' }]"
                                        @click="pickupType = 'custom_location'"
                                    >
                                        <input type="radio" name="pickup_type" value="custom_location"
                                               :checked="pickupType === 'custom_location'" class="absolute top-4 right-4 w-5 h-5 text-gold-600 border-gray-300 focus:ring-gold-500">
                                        <div class="w-12 h-12 bg-gray-100 rounded-2xl flex items-center justify-center text-2xl group-hover:scale-110 transition-transform mb-4">📌</div>
                                        <span class="block font-black text-gray-900 text-xs uppercase tracking-widest leading-tight">{{ __('Other Location') }}</span>
                                        <span class="block text-[10px] text-gray-500 mt-1">{{ __('Custom pickup address') }}</span>
                                    </label>

                                    {{-- Own Transport --}}
                                    <label
                                        :class="['relative flex flex-col p-6 bg-white border-2 border-gray-100 rounded-[2rem] cursor-pointer hover:border-gold-500 transition-all has-[:checked]:border-gold-500 has-[:checked]:bg-gold-50/20 group shadow-sm', { 'border-amber-500 bg-amber-50/20': pickupType === 'own_transport' }]"
                                        @click="pickupType = 'own_transport'"
                                    >
                                        <input type="radio" name="pickup_type" value="own_transport"
                                               :checked="pickupType === 'own_transport'" class="absolute top-4 right-4 w-5 h-5 text-gold-600 border-gray-300 focus:ring-gold-500">
                                        <div class="w-12 h-12 bg-gray-100 rounded-2xl flex items-center justify-center text-2xl group-hover:scale-110 transition-transform mb-4">🚗</div>
                                        <span class="block font-black text-gray-900 text-xs uppercase tracking-widest leading-tight">{{ __('I Will Arrange My Own Transport') }}</span>
                                        <span class="block text-[10px] text-gray-500 mt-1">{{ __('No pickup needed') }}</span>
                                    </label>

                                    {{-- Configured Pickup Locations (from Tour settings) --}}
                                    @if(is_array($tour->pickup_locations) && count($tour->pickup_locations) > 0)
                                        @foreach($tour->pickup_locations as $pl)
                                        <label
                                            :class="['relative flex flex-col p-6 bg-white border-2 border-gray-100 rounded-[2rem] cursor-pointer hover:border-gold-500 transition-all has-[:checked]:border-gold-500 has-[:checked]:bg-gold-50/20 group shadow-sm', { 'border-amber-500 bg-amber-50/20': pickupType === '{{ $pl['name'] }}' }]"
                                            @click="pickupType = '{{ $pl['name'] }}'"
                                        >
                                            <input type="radio" name="pickup_type" value="{{ $pl['name'] }}"
                                                   :checked="pickupType === '{{ $pl['name'] }}'" class="absolute top-4 right-4 w-5 h-5 text-gold-600 border-gray-300 focus:ring-gold-500">
                                            <div class="w-12 h-12 bg-gray-100 rounded-2xl flex items-center justify-center text-2xl group-hover:scale-110 transition-transform mb-4">📍</div>
                                            <span class="block font-black text-gray-900 text-xs uppercase tracking-widest leading-tight">{{ __($pl['name']) }}</span>
                                            <span class="block text-[10px] text-gray-500 mt-1">{{ __('Configured pickup point') }}</span>
                                        </label>
                                        @endforeach
                                    @endif
                                    {{-- Hidden field preserved for backward compatibility --}}
                                    <input type="hidden" name="pickup_location" :value="pickupType">
                                </div>

                                {{-- Hotel Pickup Fields --}}
                                <div x-show="pickupType === 'hotel_pickup'" x-cloak class="mt-8 space-y-4 rounded-2xl border border-amber-100 bg-amber-50 p-6">
                                    <h3 class="text-sm font-black text-amber-900 uppercase tracking-wider mb-4 flex items-center gap-2">
                                        <span>🏨</span> {{ __('Hotel Pickup Details') }}
                                    </h3>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">{{ __('Hotel Name') }}</label>
                                            <input type="text" name="pickup_hotel_name" value="{{ old('pickup_hotel_name') }}" placeholder="{{ __('e.g. Mount Meru Hotel') }}" class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">{{ __('Hotel Address or Location') }}</label>
                                            <input type="text" name="pickup_hotel_address" value="{{ old('pickup_hotel_address') }}" placeholder="{{ __('e.g. Plot 12, Boma Road, Arusha') }}" class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">{{ __('Google Maps Link (optional)') }}</label>
                                            <input type="text" name="pickup_hotel_google_maps_url" value="{{ old('pickup_hotel_google_maps_url') }}" placeholder="{{ __('https://maps.google.com/?q=...') }}" class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                                        </div>
                                    </div>
                                </div>

                                {{-- Airport Pickup Fields --}}
                                <div x-show="pickupType === 'airport_pickup'" x-cloak class="mt-8 space-y-4 rounded-2xl border border-amber-100 bg-amber-50 p-6">
                                    <h3 class="text-sm font-black text-amber-900 uppercase tracking-wider mb-4 flex items-center gap-2">
                                        <span>✈️</span> {{ __('Airport Pickup Details') }}
                                    </h3>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">{{ __('Airport Name') }}</label>
                                            <input type="text" name="pickup_airport_name" value="{{ old('pickup_airport_name') }}" placeholder="{{ __('e.g. Kilimanjaro International Airport (JRO)') }}" class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">{{ __('Flight Number') }}</label>
                                            <input type="text" name="pickup_flight_number" value="{{ old('pickup_flight_number') }}" placeholder="{{ __('e.g. QT 123') }}" class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">{{ __('Arrival Date') }}</label>
                                            <input type="date" name="pickup_flight_arrival_date" value="{{ old('pickup_flight_arrival_date') }}" class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">{{ __('Arrival Time') }}</label>
                                            <input type="text" name="pickup_flight_arrival_time" value="{{ old('pickup_flight_arrival_time') }}" placeholder="{{ __('e.g. 14:30') }}" class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                                        </div>
                                        <div class="md:col-span-2">
                                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">{{ __('Transfer To') }}</label>
                                            <div class="grid grid-cols-2 gap-4">
                                                <label class="flex items-center gap-2 p-3 border border-gray-200 rounded-xl cursor-pointer">
                                                    <input type="radio" name="pickup_flight_transfer_type" value="hotel" {{ old('pickup_flight_transfer_type') === 'hotel' ? 'checked' : '' }} class="w-4 h-4 text-gold-600 rounded">
                                                    <span class="text-sm font-medium text-gray-700">{{ __('Transfer to my hotel first') }}</span>
                                                </label>
                                                <label class="flex items-center gap-2 p-3 border border-gray-200 rounded-xl cursor-pointer">
                                                    <input type="radio" name="pickup_flight_transfer_type" value="tour_start" {{ old('pickup_flight_transfer_type') === 'tour_start' ? 'checked' : '' }} class="w-4 h-4 text-gold-600 rounded">
                                                    <span class="text-sm font-medium text-gray-700">{{ __('Direct transfer to tour start') }}</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Other Location Fields --}}
                                <div x-show="pickupType === 'custom_location'" x-cloak class="mt-8 space-y-4 rounded-2xl border border-amber-100 bg-amber-50 p-6">
                                    <h3 class="text-sm font-black text-amber-900 uppercase tracking-wider mb-4 flex items-center gap-2">
                                        <span>📌</span> {{ __('Custom Pickup Location') }}
                                    </h3>
                                    <p class="text-xs text-amber-700 mb-4">{{ __('Custom pickup locations are subject to Twina Safaris confirmation. We will verify accessibility before confirming your booking.') }}</p>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">{{ __('Pickup Address') }}</label>
                                            <textarea name="pickup_other_address" rows="2" value="{{ old('pickup_other_address') }}" placeholder="{{ __('e.g. My residence, Plot 45, Arusha') }}" class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">{{ old('pickup_other_address') }}</textarea>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">{{ __('Location Name') }}</label>
                                            <input type="text" name="pickup_other_name" value="{{ old('pickup_other_name') }}" placeholder="{{ __('e.g. John\'s Residence') }}" class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">{{ __('Google Maps Link or GPS Coordinates (optional)') }}</label>
                                            <input type="text" name="pickup_other_google_maps_url" value="{{ old('pickup_other_google_maps_url') }}" placeholder="{{ __('https://maps.google.com/?q=-3.36,36.68') }}" class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                                        </div>
                                    </div>
                                </div>

                                {{-- Designated Meeting Point --}}
                                <div x-show="pickupType === 'designated_meeting_point'" x-cloak class="mt-8 space-y-4 rounded-2xl border border-emerald-100 bg-emerald-50 p-6">
                                    <h3 class="text-sm font-black text-emerald-900 uppercase tracking-wider mb-2 flex items-center gap-2">
                                        <span>📍</span> {{ __('Designated Meeting Point') }}
                                    </h3>
                                    <div class="space-y-3">
                                        <div class="bg-white p-4 rounded-xl border border-gray-100">
                                            <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">{{ __('Meeting Point') }}</p>
                                            <p class="text-sm text-gray-900 font-medium" x-text="defaultMeetingPoint || '{{ __('Configured by administrator') }}'">{{ $pickupConfig['default_meeting_point_name'] ?? 'Not configured' }}</p>
                                        </div>
                                        <div x-show="meetingPointAddress" class="bg-white p-4 rounded-xl border border-gray-100">
                                            <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">{{ __('Address') }}</p>
                                            <p class="text-sm text-gray-700" x-text="meetingPointAddress"></p>
                                        </div>
                                        <div x-show="meetingPointMapUrl" class="bg-white p-4 rounded-xl border border-gray-100">
                                            <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">{{ __('Google Maps Location') }}</p>
                                            <a :href="meetingPointMapUrl" target="_blank" class="text-xs text-amber-600 underline hover:text-amber-800">{{ __('View on Google Maps') }}</a>
                                        </div>
                                    </div>
                                </div>

                                {{-- Own Transport --}}
                                <div x-show="pickupType === 'own_transport'" x-cloak class="mt-8 space-y-4 rounded-2xl border border-emerald-100 bg-emerald-50 p-6">
                                    <h3 class="text-sm font-black text-emerald-900 uppercase tracking-wider mb-2 flex items-center gap-2">
                                        <span>🚗</span> {{ __('Guest Arranges Own Transport') }}
                                    </h3>
                                    <div class="space-y-3">
                                        <div class="bg-white p-4 rounded-xl border border-gray-100">
                                            <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">{{ __('Meeting Point') }}</p>
                                            <p class="text-sm text-gray-900 font-medium" x-text="defaultMeetingPoint || '{{ __('Will be confirmed by Twina Safaris') }}'">{{ $pickupConfig['default_meeting_point_name'] ?? 'To be confirmed' }}</p>
                                        </div>
                                        <div x-show="pickupTimeInfo" class="bg-white p-4 rounded-xl border border-gray-100">
                                            <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">{{ __('Meeting Time') }}</p>
                                            <p class="text-sm text-gray-700" x-text="pickupTimeInfo"></p>
                                        </div>
                                        <p class="text-xs text-emerald-700">{{ __('You are responsible for your own transport to the meeting point. Twina will confirm the time and location.') }}</p>
                                    </div>
                                </div>

                                {{-- Pickup Fee Display --}}
                                <div x-show="showFeeLine && pickupFee > 0" x-cloak class="mt-6 rounded-xl border border-amber-200 bg-amber-50 p-4">
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs font-bold text-amber-800 uppercase tracking-wider">{{ __('Pickup Service Fee') }}</span>
                                        <span class="text-sm font-bold text-amber-900">{{ $symbol }}<span x-text="pickupFee.toFixed(2)"></span></span>
                                    </div>
                                    <p class="mt-1 text-[10px] text-amber-700">{{ __('Added to your booking total before confirmation.') }}</p>
                                </div>

                                {{-- Special requests / flight details (retained for backward compat) --}}
                                <div>
                                    <label for="special_requests" class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">{{ __('Special Requests / Additional Details') }}</label>
                                    <textarea id="special_requests" name="special_requests" rows="3" placeholder="{{ __('e.g. Flight number, Arrival time, Hotel name, or any special pickup instructions...') }}" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3.5 focus:outline-none focus:ring-2 focus:ring-gold-500/20 focus:border-gold-500 transition-all">{{ old('special_requests') }}</textarea>
                                    <p class="mt-1 text-[10px] text-gray-400">{{ __('Share flight numbers, hotel names, or any access details for your driver.') }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end pt-4">
                            <button type="button" @click="nextStep()" class="btn-gold px-8 py-3 rounded-2xl font-bold">{{ __('Continue to Customer Information') }}</button>
                        </div>
                        </div>{{-- /STEP 1 --}}

                        {{-- STEP 2: CUSTOMER INFORMATION --}}
                        <div x-show="step === 2" class="space-y-10">
                            <div>
                                <h2 class="text-lg font-bold text-gray-900 mb-6">{{ __('Personal Information') }}</h2>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label for="first_name" class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">{{ __('First Name') }}</label>
                                        <input id="first_name" type="text" name="first_name" required value="{{ old('first_name') }}" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3.5 focus:outline-none focus:ring-2 focus:ring-gold-500/20 focus:border-gold-500 transition-all">
                                    </div>
                                    <div>
                                        <label for="last_name" class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">{{ __('Last Name') }}</label>
                                        <input id="last_name" type="text" name="last_name" required value="{{ old('last_name') }}" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3.5 focus:outline-none focus:ring-2 focus:ring-gold-500/20 focus:border-gold-500 transition-all">
                                    </div>
                                    <div>
                                        <label for="email" class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">{{ __('Email Address') }}</label>
                                        <input id="email" type="email" name="email" required value="{{ old('email') }}" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3.5 focus:outline-none focus:ring-2 focus:ring-gold-500/20 focus:border-gold-500 transition-all">
                                    </div>
                                    <div>
                                        <label for="phone" class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">{{ __('Phone Number') }}</label>
                                        <input id="phone" type="tel" name="phone" required value="{{ old('phone') }}" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3.5 focus:outline-none focus:ring-2 focus:ring-gold-500/20 focus:border-gold-500 transition-all">
                                    </div>
                                    <div class="md:col-span-2" x-data="{
                                        open: false,
                                        search: '{{ old('nationality') }}',
                                        countries: @js($countries),
                                        get filteredCountries() {
                                            if (this.search === '') return this.countries;
                                            return this.countries.filter(item => {
                                                return item.toLowerCase().includes(this.search.toLowerCase())
                                            })
                                        },
                                        select(val) {
                                            this.search = val;
                                            this.open = false;
                                        }
                                    }">
                                        <label for="country" class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">{{ __('Nationality') }}</label>
                                        <div class="relative">
                                            <input type="text"
                                                   name="nationality"
                                                   id="country"
                                                   required
                                                   x-model="search"
                                                   @focus="open = true"
                                                   @click.away="open = false"
                                                   @keydown.escape="open = false"
                                                   placeholder="{{ __('Select your country...') }}"
                                                   class="w-full bg-gray-50 border border-gray-200 rounded-xl pl-4 pr-12 py-3.5 focus:outline-none focus:ring-2 focus:ring-gold-500/20 focus:border-gold-500 transition-all">

                                            <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-gray-400">
                                                <svg class="w-5 h-5 transition-transform duration-200" aria-hidden="true" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                </svg>
                                            </div>

                                            <div x-show="open"
                                                 x-cloak
                                                 x-transition:enter="transition ease-out duration-100"
                                                 x-transition:enter-start="opacity-0 scale-95"
                                                 x-transition:enter-end="opacity-100 scale-100"
                                                 class="absolute z-50 mt-2 w-full bg-white border border-gray-100 rounded-2xl shadow-2xl max-h-60 overflow-y-auto">
                                                <template x-for="country in filteredCountries" :key="country">
                                                    <button type="button"
                                                            @click="select(country)"
                                                            class="w-full text-left px-6 py-3 text-sm text-gray-700 hover:bg-gold-50 hover:text-gold-700 transition-colors border-b border-gray-50 last:border-0"
                                                            x-text="country">
                                                    </button>
                                                </template>
                                                <div x-show="filteredCountries.length === 0" class="px-6 py-4 text-sm text-gray-400 italic">
                                                    {{ __('No matches? Feel free to type manually...') }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="flex justify-between pt-4">
                                <button type="button" @click="prevStep()" class="px-8 py-3 rounded-2xl font-bold border border-gray-200 text-gray-600 hover:border-gold-500">{{ __('Back to Trip Details') }}</button>
                                <button type="button" @click="nextStep()" class="btn-gold px-8 py-3 rounded-2xl font-bold">{{ __('Continue to Summary') }}</button>
                            </div>
                            </div>{{-- /STEP 2 --}}

                        {{-- STEP 3: SUMMARY + PAYMENT + SUBMIT --}}
                        <div x-show="step === 3" class="space-y-10">
                            <div class="mb-10">
                                <h2 class="text-lg font-bold text-gray-900 mb-6">{{ __('Review Your Booking') }}</h2>
                                <dl class="rounded-2xl bg-gray-50 border border-gray-100 divide-y divide-gray-100 text-sm">
                                    <div class="flex justify-between gap-4 px-5 py-3">
                                        <dt class="text-gray-500 font-medium">{{ __('Travel Date') }}</dt>
                                        <dd class="font-bold text-gray-900">{{ old('travel_date', __('To be selected')) }}</dd>
                                    </div>
                                    <div class="flex justify-between gap-4 px-5 py-3">
                                        <dt class="text-gray-500 font-medium">{{ __('Guests') }}</dt>
                                        <dd class="font-bold text-gray-900" x-text="adults + ' {{ __('Adults') }}, ' + children + ' {{ __('Children') }}'">{{ old('number_of_adults', 1) }} {{ __('Adults') }}, {{ old('number_of_children', 0) }} {{ __('Children') }}</dd>
                                    </div>
                                    <template x-if="parseInt(children || 0) > 0">
                                        <div class="flex justify-between gap-4 px-5 py-3">
                                            <dt class="text-gray-500 font-medium">{{ __('Child ages') }}</dt>
                                            <dd class="font-bold text-gray-900 text-right" x-text="childAges.map((age, index) => (age === '' ? '{{ __('Not selected') }}' : age)).join(', ')"></dd>
                                        </div>
                                    </template>
                                    <template x-if="allocationUsed">
                                        <div class="px-5 py-3">
                                            <dt class="text-gray-500 font-medium mb-2">{{ __('Rooms') }}</dt>
                                            <dd class="space-y-1">
                                                <template x-for="option in activeRoomOptions" :key="'review-' + option.room_type_id">
                                                    <div x-show="roomSelection(option.room_type_id).room_count > 0" class="flex justify-between text-xs text-gray-700">
                                                        <span x-text="roomSelection(option.room_type_id).room_count + 'x ' + option.name"></span>
                                                        <span class="font-bold" x-text="money(roomLineSupplement(option))"></span>
                                                    </div>
                                                </template>
                                            </dd>
                                        </div>
                                    </template>
                                    <template x-if="arrivalNights > 0">
                                        <div class="flex justify-between gap-4 px-5 py-3">
                                            <dt class="text-gray-500 font-medium">{{ __('Pre-tour nights') }}</dt>
                                            <dd class="font-bold text-gray-900" x-text="arrivalNights + ' (' + money(arrivalAccommodationCost) + ')'"></dd>
                                        </div>
                                    </template>
                                    <template x-if="transferRequested && transferDetails && transferDetails.mode === 'optional'">
                                        <div class="flex justify-between gap-4 px-5 py-3">
                                            <dt class="text-gray-500 font-medium">{{ __('Airport transfer') }}</dt>
                                            <dd class="font-bold text-gray-900" x-text="money(transferCost)"></dd>
                                        </div>
                                    </template>
                                    <div class="flex justify-between gap-4 px-5 py-3">
                                        <dt class="text-gray-500 font-medium">{{ __('Pickup Type') }}</dt>
                                        <dd class="font-bold text-gray-900" x-text="pickupTypeLabel">{{ __('Hotel Pickup') }}</dd>
                                    </div>
                                    <div class="flex justify-between gap-4 px-5 py-3">
                                        <dt class="text-gray-500 font-medium">{{ __('Pickup Location') }}</dt>
                                        <dd class="font-bold text-gray-900" x-text="pickupLocationDetail">{{ $selectedPickupLocation }}</dd>
                                    </div>
                                    <div class="flex justify-between gap-4 px-5 py-3">
                                        <dt class="text-gray-500 font-medium">{{ __('Adult subtotal') }}</dt>
                                        <dd class="font-bold text-gray-900" x-text="money(adultSubtotal)"></dd>
                                    </div>
                                    <template x-if="parseInt(children || 0) > 0">
                                        <div class="flex justify-between gap-4 px-5 py-3">
                                            <dt class="text-gray-500 font-medium">{{ __('Child subtotal') }}</dt>
                                            <dd class="font-bold text-gray-900" x-text="money(childSubtotal)"></dd>
                                        </div>
                                    </template>
                                    <template x-if="groupDiscountAmount > 0">
                                        <div class="flex justify-between gap-4 px-5 py-3 text-emerald-800">
                                            <dt class="font-semibold">{{ __('Group discount') }} (<span x-text="Number(groupDiscountPercentage).toFixed(0)"></span>%)</dt>
                                            <dd class="font-bold" x-text="'-' + money(groupDiscountAmount)"></dd>
                                        </div>
                                    </template>
                                    <div class="flex justify-between gap-4 px-5 py-3">
                                        <dt class="text-gray-500 font-medium">{{ __('Estimated Total') }}</dt>
                                        <dd class="font-bold text-gray-900" x-text="money(totalPrice)">{{ $symbol }}{{ number_format($initialTotal, $decimals) }}</dd>
                                    </div>
                                    <div class="flex justify-between gap-4 px-5 py-3">
                                        <dt class="text-gray-500 font-medium">{{ __('Deposit Required') }} ({{ $depositPercentage }}%)</dt>
                                        <dd class="font-bold text-amber-700" x-text="money(depositRequired)">{{ $symbol }}{{ number_format($initialDeposit, $decimals) }}</dd>
                                    </div>
                                </dl>
                                <div class="mt-4 rounded-2xl border border-gold-100 bg-gold-50/50 px-5 py-4 text-xs text-gray-700 leading-relaxed space-y-2">
                                    <p><strong class="font-bold text-gray-900">{{ __('Airport pickup:') }}</strong> {{ __('Share your flight number and arrival time in Special Requests; your driver will meet you at the airport arrivals hall.') }}</p>
                                    <p><strong class="font-bold text-gray-900">{{ __('Hotel pickup:') }}</strong> {{ __('Add your hotel name and room number in Special Requests; pickup is from the hotel lobby on the morning of the tour.') }}</p>
                                </div>
                            </div>

                            <div class="mb-10">
                                <h2 class="text-lg font-bold text-gray-900 mb-6">{{ __('Payment Method') }}</h2>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <label class="relative flex items-center gap-4 p-5 border border-gray-200 rounded-2xl cursor-pointer hover:border-gold-500 transition-all bg-gray-50 has-[:checked]:border-gold-500 has-[:checked]:bg-gold-50/30">
                                    <input type="radio" name="payment_method" aria-label="{{ __('Direct Bank Transfer') }}" value="bank_transfer" required {{ old('payment_method', 'bank_transfer') == 'bank_transfer' ? 'checked' : '' }} class="w-5 h-5 text-gold-600 border-gray-300 focus:ring-gold-500">
                                    <div>
                                        <span class="block font-bold text-gray-900">{{ __('Direct Bank Transfer') }}</span>
                                        <span class="text-xs text-gray-500 font-medium uppercase tracking-tighter italic">{{ __('SWIFT / International Wire') }}</span>
                                    </div>
                                </label>
                                <label class="relative flex items-center gap-4 p-5 border border-gray-200 rounded-2xl cursor-pointer hover:border-gold-500 transition-all bg-gray-50 has-[:checked]:border-gold-500 has-[:checked]:bg-gold-50/30">
                                    <input type="radio" name="payment_method" aria-label="M-Pesa" value="mpesa" {{ old('payment_method') == 'mpesa' ? 'checked' : '' }} class="w-5 h-5 text-gold-600 border-gray-300 focus:ring-gold-500">
                                    <div>
                                        <span class="block font-bold text-gray-900">{{ __('M-Pesa') }}</span>
                                        <span class="text-xs text-gray-500 font-medium uppercase tracking-tighter italic">{{ __('Vodacom Tanzania') }}</span>
                                    </div>
                                </label>
                                <label class="relative flex items-center gap-4 p-5 border border-gray-200 rounded-2xl cursor-pointer hover:border-gold-500 transition-all bg-gray-50 has-[:checked]:border-gold-500 has-[:checked]:bg-gold-50/30">
                                    <input type="radio" name="payment_method" aria-label="Tigo Pesa" value="tigopesa" {{ old('payment_method') == 'tigopesa' ? 'checked' : '' }} class="w-5 h-5 text-gold-600 border-gray-300 focus:ring-gold-500">
                                    <div>
                                        <span class="block font-bold text-gray-900">{{ __('Tigo Pesa') }}</span>
                                        <span class="text-xs text-gray-500 font-medium uppercase tracking-tighter italic">{{ __('Tigo Tanzania') }}</span>
                                    </div>
                                </label>
                                <label class="relative flex items-center gap-4 p-5 border border-gray-200 rounded-2xl cursor-pointer hover:border-gold-500 transition-all bg-gray-50 has-[:checked]:border-gold-500 has-[:checked]:bg-gold-50/30">
                                    <input type="radio" name="payment_method" aria-label="Airtel Money" value="airtelmoney" {{ old('payment_method') == 'airtelmoney' ? 'checked' : '' }} class="w-5 h-5 text-gold-600 border-gray-300 focus:ring-gold-500">
                                    <div>
                                        <span class="block font-bold text-gray-900">{{ __('Airtel Money') }}</span>
                                        <span class="text-xs text-gray-500 font-medium uppercase tracking-tighter italic">{{ __('Airtel Tanzania') }}</span>
                                    </div>
                                </label>
                            </div>
                            <p class="text-[11px] text-gray-500 mt-3 leading-relaxed">
                                {{ __('Payment is completed manually after your booking is approved. Our team will send you the payment instructions and verify your transaction.') }}
                            </p>
                        </div>

                        <div class="pt-6 border-t border-gray-100">
                            <div class="flex items-start gap-3 mb-6">
                                <input type="checkbox" aria-label="{{ __('I agree to the terms and cancellation policy') }}" required class="mt-1 w-4 h-4 text-gold-600 rounded border-gray-300">
                                <p class="text-xs text-gray-500 leading-relaxed font-medium uppercase tracking-tighter">
                                    {{ __('I agree to the') }} <a href="{{ route('terms.index') }}" target="_blank" class="text-gold-600 underline">{{ __('Terms and Conditions') }}</a> {{ __('and') }} <a href="{{ route('booking.policies') }}" target="_blank" class="text-gold-600 underline">{{ __('Cancellation Policy') }}</a> {{ __('of Twina Safaris. I understand that my booking is subject to availability and will be confirmed via email.') }}
                                </p>
                            </div>
                            <div class="flex flex-col sm:flex-row gap-4">
                                <button type="button" @click="prevStep()" class="px-8 py-5 rounded-2xl font-bold border border-gray-200 text-gray-600 hover:border-gold-500">{{ __('Back to Customer Information') }}</button>
                                <button type="submit" :disabled="childPricingIncomplete || (allocationUsed && (!roomAllocationComplete || roomAllocationInvalid))" class="flex-1 btn-gold py-5 rounded-2xl font-bold text-lg shadow-xl shadow-gold-500/20 disabled:opacity-50 disabled:cursor-not-allowed">
                                    {{ __('Submit Booking Request') }}
                                </button>
                            </div>
                        </div>
                        </div>{{-- /STEP 3 --}}
                    </form>
                </div>
            </div>

            {{-- Right Side: Tour Summary --}}
            <div class="lg:col-span-4">
                <div class="sticky top-24 space-y-6">
                    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden p-8">
                        <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                            {{ __('Tour Summary') }}
                        </h2>

                        <div class="flex gap-4 mb-8">
                            <div class="w-24 h-24 rounded-2xl overflow-hidden shrink-0">
                                <img src="{{ $tour->featured_image_url }}" width="240" height="240" alt="{{ $tour->translate('title') }}" class="w-full h-full object-cover" loading="lazy" decoding="async">
                            </div>
                            <div>
                                <span class="text-[10px] font-bold text-gold-600 uppercase tracking-widest">{{ __($tour->category->name ?? 'Safari') }}</span>
                                <h3 class="font-display font-bold text-gray-900 leading-tight">{{ $tour->translate('title') }}</h3>
                                <p class="text-xs text-gray-400 font-bold uppercase tracking-widest mt-1">{{ $tour->destination?->translate('name') ?? __('Tanzania') }}</p>
                            </div>
                        </div>

                        <div class="space-y-4 pb-6 border-b border-gray-100">
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-500 font-medium">{{ __('Duration') }}</span>
                                <span class="text-gray-900 font-bold">{{ $tour->duration_days }} {{ __('Days') }} / {{ $tour->duration_nights }} {{ __('Nights') }}</span>
                            </div>
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-500 font-medium">{{ __('Price per person') }}</span>
                                <span class="text-gray-900 font-bold" x-text="money(activeAdultPrice)">{{ $tour->display_price_formatted }}</span>
                            </div>
                            @if(!empty($selectedTier['name']))
                            <div class="flex justify-between items-center text-xs text-amber-800 font-semibold">
                                <span class="text-gray-500 font-medium">{{ __('Accommodation Level') }}</span>
                                <span class="text-right">{{ $selectedTier['name'] }}</span>
                            </div>
                            @endif
                        </div>

                        <div class="py-6 border-t border-b border-gray-100 space-y-3">
                            <div class="flex justify-between items-center text-sm text-gray-600 font-medium">
                                <span>
                                    {{ __('Adult subtotal') }}
                                    (<span x-text="adults"></span> × <span x-text="money(activeAdultPrice)"></span>)
                                </span>
                                <span class="font-bold text-gray-900" x-text="money(adultSubtotal)"></span>
                            </div>

                            <template x-if="parseInt(children || 0) > 0">
                                <div class="space-y-2">
                                    <template x-for="(age, index) in childAges" :key="'summary-' + index">
                                        <div class="flex justify-between items-center text-xs text-stone-600 font-medium">
                                            <span x-text="'{{ __('Child') }} ' + (index + 1) + (age !== '' ? ' ({{ __('age') }} ' + age + ')' : '')"></span>
                                            <span class="font-bold text-stone-700" x-text="childLine(age) ? money(childLine(age).price) : '{{ __('Not configured') }}'"></span>
                                        </div>
                                    </template>
                                    <div x-show="!childPricingConfigured" class="rounded-xl bg-amber-50 border border-amber-200 px-3 py-2 text-[11px] font-semibold text-amber-800 leading-relaxed">
                                        {{ __('Child pricing has not been configured for this package. Please contact our administrator before booking.') }}
                                    </div>
                                    <div class="flex justify-between items-center text-sm text-gray-600 font-medium pt-1">
                                        <span>{{ __('Child subtotal') }}</span>
                                        <span class="font-bold text-gray-900" x-text="money(childSubtotal)"></span>
                                    </div>
                                </div>
                            </template>

                            <div x-show="groupDiscountAmount > 0" class="flex justify-between items-center text-sm text-emerald-800 font-semibold">
                                <span>{{ __('Group discount') }} (<span x-text="Number(groupDiscountPercentage).toFixed(0)"></span>%)</span>
                                <span class="font-bold" x-text="'-' + money(groupDiscountAmount)"></span>
                            </div>
                            <div x-show="groupDiscountAmount > 0" class="text-[11px] text-emerald-800/80 font-medium pl-0.5">
                                {{ __('Group size') }}: <span x-text="payingTravelers"></span> {{ __('paying travelers') }}
                            </div>

                            <div x-show="roomSupplement > 0" class="flex justify-between items-center text-sm text-stone-600 font-medium">
                                <span>{{ __('Room Supplement') }}</span>
                                <span class="font-bold text-stone-700" x-text="money(roomSupplement)"></span>
                            </div>
                            <div x-show="arrivalAccommodationCost > 0" class="flex justify-between items-center text-sm text-stone-600 font-medium">
                                <span>
                                    <span x-text="arrivalAccommodationDetails ? arrivalAccommodationDetails.label : '{{ __('Arrival accommodation') }}'"></span>
                                    <span class="text-stone-400" x-text="' (' + arrivalNights + '×)'"></span>
                                </span>
                                <span class="font-bold text-stone-700" x-text="money(arrivalAccommodationCost)"></span>
                            </div>
                            <div x-show="transferCost > 0" class="flex justify-between items-center text-sm text-stone-600 font-medium">
                                <span>{{ __('Airport transfer') }}</span>
                                <span class="font-bold text-stone-700" x-text="money(transferCost)"></span>
                            </div>
                            <div x-show="pickupConfig && pickupConfig.pickup_fee > 0 && (pickupConfig.pickup_pricing_type === 'additional_charge' || pickupConfig.pickup_pricing_type === 'area_based_free_or_charge')" class="flex justify-between items-center text-sm text-amber-800 font-medium">
                                <span>{{ __('Pickup service fee') }}</span>
                                <span class="font-bold text-amber-900" x-text="'+' + symbol + Number(pickupConfig.pickup_fee || 0).toFixed(2)"></span>
                            </div>
                            <div x-show="countSelectedExtras > 0" class="flex justify-between items-center text-sm text-amber-800 font-medium">
                                <span>{{ __('Selected Extras') }} (<span x-text="countSelectedExtras"></span>)</span>
                                <span class="font-bold text-amber-800" x-text="'+' + money(extrasCost)"></span>
                            </div>

                            {{-- Itemised add-ons, shown as soon as a guest adds an extra. --}}
                            <template x-if="countSelectedExtras > 0">
                                <div class="rounded-xl bg-amber-50/60 border border-amber-100 px-3 py-2.5 space-y-2">
                                    <template x-for="line in selectedExtraLines" :key="line.id">
                                        <div class="flex items-start justify-between gap-3 text-[11px] text-amber-900">
                                            <span class="font-semibold leading-snug">
                                                <span x-text="line.name"></span>
                                                <span class="block text-[10px] font-bold text-stone-400" x-text="line.detail"></span>
                                            </span>
                                            <span class="font-bold shrink-0" x-text="money(line.lineTotal)"></span>
                                        </div>
                                    </template>
                                </div>
                            </template>

                            <div class="flex justify-between items-center pt-2">
                                <span class="text-base font-bold text-gray-900">{{ __('Estimated Total') }}</span>
                                <span class="text-2xl font-display font-bold text-gold-600" x-text="money(totalPrice)">{{ $tour->display_price_formatted }}</span>
                            </div>
                            <div class="flex justify-between items-center text-xs text-stone-500 pt-1 font-medium">
                                <span>{{ __('Deposit Required') }} (<span x-text="depositPct">{{ $depositPercentage }}</span>%)</span>
                                <span class="font-bold text-amber-700" x-text="money(depositRequired)">{{ $symbol }}{{ number_format($initialDeposit, $decimals) }}</span>
                            </div>
                            <div class="flex justify-between items-center text-xs text-stone-500 font-medium">
                                <span>{{ __('Remaining Balance') }} ({{ 100 - $depositPercentage }}% · {{ __('65 days before departure') }})</span>
                                <span class="font-bold text-stone-700" x-text="money(balanceDue)">{{ $symbol }}{{ number_format($initialBalance, $decimals) }}</span>
                            </div>
                        </div>

                        <div class="bg-gold-50 p-4 rounded-2xl flex items-start gap-3">
                            <div class="text-gold-600">
                                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <p class="text-xs text-gray-700 leading-relaxed font-medium uppercase tracking-tighter">
                                {{ __('After clicking confirm, you\'ll receive instructions on how to complete your deposit payment via your chosen method.') }}
                            </p>
                        </div>
                    </div>

                    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 text-center">
                        <p class="text-xs text-gray-400 font-bold uppercase tracking-widest mb-4">{{ __('Need help booking?') }}</p>
                        <a href="tel:{{ \App\Models\Setting::get('site_phone', '+255795482197') }}" class="text-lg font-bold text-gray-900 hover:text-gold-600 transition-colors flex items-center justify-center gap-2">
                            {{ \App\Models\Setting::get('site_phone', '+255 795 482 197') }}
                        </a>
                    </div>
                </div>
            </div>

            {{-- Sticky mobile price bar: extras and tier changes are visible immediately. --}}
            <div class="lg:hidden fixed bottom-0 left-0 right-0 z-40 bg-white/95 backdrop-blur border-t border-gold-500/30 shadow-2xl px-4 py-3 pr-20 flex items-center justify-between gap-3">
                <div>
                    <span class="block text-[10px] font-black uppercase tracking-wider text-stone-500">
                        {{ __('Estimated Total') }} <span x-text="countSelectedExtras > 0 ? '(+' + countSelectedExtras + ')' : ''"></span>
                    </span>
                    <span class="text-xl font-black text-gold-600" x-text="money(totalPrice)">{{ $symbol }}{{ number_format($initialTotal, $decimals) }}</span>
                </div>
                <div class="text-right">
                    <span class="block text-[10px] font-black uppercase tracking-wider text-stone-500">{{ __('Deposit') }} (<span x-text="depositPct">{{ $depositPercentage }}</span>%)</span>
                    <span class="text-sm font-bold text-amber-700" x-text="money(depositRequired)">{{ $symbol }}{{ number_format($initialDeposit, $decimals) }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
