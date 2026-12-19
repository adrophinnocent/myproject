@extends('public.layouts.app')

@section('title', 'Plan My Trip - ' . config('app.name'))

@section('content')
<div class="max-w-4xl mx-auto px-4 pt-32 pb-12">
    <div class="text-center mb-12">
        <h1 class="font-display text-4xl md:text-5xl font-bold text-gray-900 mb-4">{{ __('Plan Your Dream Safari') }}</h1>
        <p class="text-gray-600 text-lg max-w-2xl mx-auto">{{ __('Tell us your dates, preferred parks and budget. We will use the details below to prepare a tailor-made Tanzania itinerary.') }}</p>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 rounded-xl p-6 mb-8 text-center">
            <div class="text-green-600 font-semibold text-lg">{{ __(session('success')) }}</div>
        </div>
    @endif

    <form action="{{ route('trip-plan.store') }}" method="POST" class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8" toolname="planSafariTrip" tooldescription="Submit a comprehensive trip planning request for a Tanzania safari, including preferred destinations, travel style, and budget.">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div>
                <label class="block text-sm font-semibold text-gray-800 mb-2">{{ __('Full Name') }} *</label>
                <input type="text" name="name" aria-label="{{ __('Full Name') }}" value="{{ old('name') }}" required class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-gold-500 focus:border-gold-500 outline-none">
                @error('name')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-800 mb-2">{{ __('Email Address') }} *</label>
                <input type="email" name="email" aria-label="{{ __('Email Address') }}" value="{{ old('email') }}" required class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-gold-500 focus:border-gold-500 outline-none">
                @error('email')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-800 mb-2">{{ __('Phone Number') }}</label>
                <input type="text" name="phone" aria-label="{{ __('Phone Number') }}" value="{{ old('phone') }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-gold-500 focus:border-gold-500 outline-none">
                @error('phone')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-800 mb-2">{{ __('Nationality') }} *</label>
                <select name="nationality" aria-label="{{ __('Nationality') }}" required class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-gold-500 focus:border-gold-500 outline-none appearance-none bg-white">
                    <option value="">{{ __('Select your country...') }}</option>
                    <option value="United States" {{ old('nationality') == 'United States' ? 'selected' : '' }}>🇺🇸 United States</option>
                    <option value="United Kingdom" {{ old('nationality') == 'United Kingdom' ? 'selected' : '' }}>🇬🇧 United Kingdom</option>
                    <option value="Germany" {{ old('nationality') == 'Germany' ? 'selected' : '' }}>🇩🇪 Germany</option>
                    <option value="France" {{ old('nationality') == 'France' ? 'selected' : '' }}>🇫🇷 France</option>
                    <option value="Italy" {{ old('nationality') == 'Italy' ? 'selected' : '' }}>🇮🇹 Italy</option>
                    <option value="Netherlands" {{ old('nationality') == 'Netherlands' ? 'selected' : '' }}>🇳🇱 Netherlands</option>
                    <option value="Canada" {{ old('nationality') == 'Canada' ? 'selected' : '' }}>🇨🇦 Canada</option>
                    <option value="Australia" {{ old('nationality') == 'Australia' ? 'selected' : '' }}>🇦🇺 Australia</option>
                    <option value="Spain" {{ old('nationality') == 'Spain' ? 'selected' : '' }}>🇪🇸 Spain</option>
                    <option value="Switzerland" {{ old('nationality') == 'Switzerland' ? 'selected' : '' }}>🇨🇭 Switzerland</option>
                    <option value="China" {{ old('nationality') == 'China' ? 'selected' : '' }}>🇨🇳 China</option>
                    <option value="Israel" {{ old('nationality') == 'Israel' ? 'selected' : '' }}>🇮🇱 Israel</option>
                    <option value="Tanzania" {{ old('nationality') == 'Tanzania' ? 'selected' : '' }}>🇹🇿 Tanzania</option>
                    <option value="Kenya" {{ old('nationality') == 'Kenya' ? 'selected' : '' }}>🇰🇪 Kenya</option>
                    <option value="Uganda" {{ old('nationality') == 'Uganda' ? 'selected' : '' }}>🇺🇬 Uganda</option>
                    <option value="Rwanda" {{ old('nationality') == 'Rwanda' ? 'selected' : '' }}>🇷🇼 Rwanda</option>
                    <option value="South Africa">{{ __('South Africa') }}</option>
                    <option value="India">{{ __('India') }}</option>
                    <option value="United Arab Emirates">{{ __('UAE') }}</option>
                    <option value="Sweden">{{ __('Sweden') }}</option>
                    <option value="Norway">{{ __('Norway') }}</option>
                    <option value="Denmark">{{ __('Denmark') }}</option>
                    <option value="Belgium">{{ __('Belgium') }}</option>
                    <option value="Poland">{{ __('Poland') }}</option>
                    <option value="Russia">{{ __('Russia') }}</option>
                    <option value="Brazil">{{ __('Brazil') }}</option>
                    <option value="Other">{{ __('Other...') }}</option>
                </select>
                @error('nationality')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="mb-8">
            <label class="block text-sm font-semibold text-gray-800 mb-3">{{ __('Preferred Destinations') }}</label>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                @foreach($destinations as $destination)
                    <label class="flex items-center gap-2 p-3 border border-gray-200 rounded-xl cursor-pointer hover:border-gold-500 transition">
                        <input type="checkbox" name="destination_ids[]" aria-label="{{ $destination->translate('name') }}" value="{{ $destination->id }}" {{ in_array($destination->id, old('destination_ids', [])) ? 'checked' : '' }} class="w-4 h-4 text-gold-600">
                        <span class="text-sm text-gray-700">{{ $destination->translate('name') }}</span>
                    </label>
                @endforeach
            </div>
            @error('destination_ids')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div>
                <label class="block text-sm font-semibold text-gray-800 mb-2">{{ __('Travel Style') }}</label>
                <select name="travel_style" aria-label="{{ __('Travel Style') }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-gold-500 focus:border-gold-500 outline-none">
                    <option value="">{{ __('Select...') }}</option>
                    <option value="luxury" {{ old('travel_style') == 'luxury' ? 'selected' : '' }}>{{ __('Luxury') }}</option>
                    <option value="mid-range" {{ old('travel_style') == 'mid-range' ? 'selected' : '' }}>{{ __('Mid-Range') }}</option>
                    <option value="budget" {{ old('travel_style') == 'budget' ? 'selected' : '' }}>{{ __('Budget') }}</option>
                    <option value="adventure" {{ old('travel_style') == 'adventure' ? 'selected' : '' }}>{{ __('Adventure') }}</option>
                </select>
                @error('travel_style')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-800 mb-2">{{ __('Budget Range (per person)') }}</label>
                <select name="budget_range" aria-label="{{ __('Budget Range (per person)') }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-gold-500 focus:border-gold-500 outline-none">
                    <option value="">{{ __('Select...') }}</option>
                    <option value="under-2000" {{ old('budget_range') == 'under-2000' ? 'selected' : '' }}>{{ __('Under $2,000') }}</option>
                    <option value="2000-4000" {{ old('budget_range') == '2000-4000' ? 'selected' : '' }}>$2,000 - $4,000</option>
                    <option value="4000-6000" {{ old('budget_range') == '4000-6000' ? 'selected' : '' }}>$4,000 - $6,000</option>
                    <option value="over-6000" {{ old('budget_range') == 'over-6000' ? 'selected' : '' }}>{{ __('Over $6,000') }}</option>
                </select>
                @error('budget_range')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div>
                <label class="block text-sm font-semibold text-gray-800 mb-2">{{ __('Trip Duration') }}</label>
                <select name="duration" aria-label="{{ __('Trip Duration') }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-gold-500 focus:border-gold-500 outline-none">
                    <option value="">{{ __('Select...') }}</option>
                    <option value="3-5" {{ old('duration') == '3-5' ? 'selected' : '' }}>3-5 {{ __('Days') }}</option>
                    <option value="6-8" {{ old('duration') == '6-8' ? 'selected' : '' }}>6-8 {{ __('Days') }}</option>
                    <option value="9-12" {{ old('duration') == '9-12' ? 'selected' : '' }}>9-12 {{ __('Days') }}</option>
                    <option value="13+" {{ old('duration') == '13+' ? 'selected' : '' }}>13+ {{ __('Days') }}</option>
                </select>
                @error('duration')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-800 mb-2">{{ __('Accommodation Level') }}</label>
                <select name="accommodation_level" aria-label="{{ __('Accommodation Level') }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-gold-500 focus:border-gold-500 outline-none">
                    <option value="">{{ __('Select...') }}</option>
                    <option value="5-star" {{ old('accommodation_level') == '5-star' ? 'selected' : '' }}>5 {{ __('Star') }}</option>
                    <option value="4-star" {{ old('accommodation_level') == '4-star' ? 'selected' : '' }}>4 {{ __('Star') }}</option>
                    <option value="tented-camp" {{ old('accommodation_level') == 'tented-camp' ? 'selected' : '' }}>{{ __('Tented Camp') }}</option>
                    <option value="budget" {{ old('accommodation_level') == 'budget' ? 'selected' : '' }}>{{ __('Budget') }}</option>
                </select>
                @error('accommodation_level')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="mb-8">
            <label class="block text-sm font-semibold text-gray-800 mb-3">{{ __('Interests') }}</label>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                @php $interests = ['Wildlife', 'Bird Watching', 'Cultural', 'Hiking', 'Beach', 'Photography', 'Family', 'Luxury']; @endphp
                @foreach($interests as $interest)
                    <label class="flex items-center gap-2 p-3 border border-gray-200 rounded-xl cursor-pointer hover:border-gold-500 transition">
                        <input type="checkbox" name="interests[]" aria-label="{{ __($interest) }}" value="{{ strtolower($interest) }}" {{ in_array(strtolower($interest), old('interests', [])) ? 'checked' : '' }} class="w-4 h-4 text-gold-600">
                        <span class="text-sm text-gray-700">{{ __($interest) }}</span>
                    </label>
                @endforeach
            </div>
            @error('interests')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div>
                <label class="block text-sm font-semibold text-gray-800 mb-2">{{ __('Preferred Travel Date') }}</label>
                <input type="date" name="travel_date" aria-label="{{ __('Preferred Travel Date') }}" value="{{ old('travel_date') }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-gold-500 focus:border-gold-500 outline-none">
                @error('travel_date')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-800 mb-2">{{ __('Adults') }} *</label>
                <input type="number" name="adults" aria-label="{{ __('Adults') }}" value="{{ old('adults', 1) }}" min="1" required class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-gold-500 focus:border-gold-500 outline-none">
                @error('adults')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-800 mb-2">{{ __('Children') }}</label>
                <input type="number" name="children" aria-label="{{ __('Children') }}" value="{{ old('children', 0) }}" min="0" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-gold-500 focus:border-gold-500 outline-none">
                @error('children')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="mb-8">
            <label class="block text-sm font-semibold text-gray-800 mb-2">{{ __('Additional Information') }}</label>
            <textarea name="message" aria-label="{{ __('Additional Information') }}" rows="5" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-gold-500 focus:border-gold-500 outline-none">{{ old('message') }}</textarea>
            @error('message')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
        </div>

        <button type="submit" class="w-full btn-gold py-4 rounded-xl font-bold text-lg">
            {{ __('Send My Trip Request') }}
        </button>
    </form>

    {{-- ========== EXPLORE TANZANIA WONDERS SECTION ========== --}}
    <div class="mt-32 pt-20 border-t border-gray-100">
        <div class="bg-safari-dark rounded-[3rem] p-12 md:p-20 relative overflow-hidden text-center shadow-2xl">
            {{-- Background Elements --}}
            <div class="absolute inset-0 opacity-10">
                <img src="{{ \App\Helpers\AssetHelper::getBannerUrl('kilimanjaro_bg') }}" width="1920" height="1080" class="w-full h-full object-cover" alt="" loading="lazy" decoding="async">
            </div>
            <div class="absolute inset-0 bg-gradient-to-br from-amber-900/40 via-transparent to-slate-900/40"></div>

            <div class="relative z-10 max-w-3xl mx-auto">
                <span class="inline-block text-gold-400 text-sm font-black uppercase tracking-[0.3em] mb-6">{{ __('After having planned your trip') }}</span>
                <h2 class="font-display text-4xl md:text-6xl text-white font-bold mb-8 leading-tight">
                    {{ __('Explore') }} <span class="italic text-gold-500">{{ __('Tanzania\'s Wonders') }}</span>
                </h2>
                <p class="text-gray-300 text-lg md:text-xl leading-relaxed mb-12 font-light">
                    {{ __('From the vast plains of the Serengeti and the iconic Ngorongoro Crater to the majestic peaks of Mount Kilimanjaro and Zanzibar\'s pristine white-sand beaches. Your adventure of a lifetime is just one click away.') }}
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center gap-6">
                    <a href="{{ route('tours.index') }}" class="btn-gold px-12 py-5 rounded-full text-lg font-black shadow-2xl transition-all hover:scale-105 min-w-[220px]">
                        {{ __('View Tours') }}
                    </a>
                    <a href="{{ route('tours.index') }}" class="bg-white/10 backdrop-blur-md border border-white/20 text-white hover:bg-white hover:text-safari-dark px-12 py-5 rounded-full text-lg font-black transition-all min-w-[220px]">
                        {{ __('Browse Tanzania Safari Packages') }}
                    </a>
                </div>
            </div>
        </div>

        {{-- Show some featured packages if available --}}
        @if(isset($inspiringTours) && $inspiringTours->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-16">
                @foreach($inspiringTours as $tour)
                    @php
                        $rawTitle = $tour->translate('title') ?: $tour->title;
                        $titleStr = \App\Helpers\AssetHelper::asString($rawTitle);

                        $rawDesc = $tour->translate('short_description') ?: $tour->short_description;
                        $descStr = \App\Helpers\AssetHelper::asString($rawDesc);
                    @endphp
                    <a href="{{ route('tours.show', ['type' => $tour->item_type ?? 'tour', 'slug' => $tour->slug ?? 'default']) }}"
                       class="group relative block w-full rounded-lg overflow-hidden shadow-md hover:shadow-2xl transition-all duration-500 h-64 bg-stone-900 border border-stone-800/50">

                        {{-- Background Cover Image with Zoom Effect --}}
                        <img src="{{ $tour->featured_image_url }}"
                             width="800" height="450"
                             alt="{{ $titleStr }}"
                             class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out"
                             loading="lazy" decoding="async">

                        {{-- Dark Overlay Gradient for Readable Text --}}
                        <div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/50 to-black/20 group-hover:from-black/90 transition-all pointer-events-none"></div>

                        {{-- Price Tag Badge at TOP RIGHT --}}
                        <div class="absolute top-2.5 right-2.5 z-10">
                            <span class="inline-block bg-[#f8b218] text-stone-950 font-black text-xs px-2.5 py-1 rounded shadow-md uppercase tracking-wider">
                                From {{ $tour->display_price_formatted }}*
                            </span>
                        </div>

                        {{-- Centered Text Content (Title & Subtitle) --}}
                        <div class="absolute inset-x-0 bottom-0 top-0 p-4 pb-5 flex flex-col justify-end items-center text-center z-10 pointer-events-none">
                            <h3 class="font-black text-white text-sm md:text-base leading-tight uppercase tracking-tight group-hover:text-amber-300 transition-colors drop-shadow-md max-w-[90%]">
                                {{ $titleStr }}
                            </h3>
                            @if($descStr)
                            <p class="text-stone-200 text-xs font-normal leading-snug line-clamp-2 max-w-[92%] mt-1 drop-shadow-xs">
                                {{ $descStr }}
                            </p>
                            @endif
                        </div>

                        {{-- White Circle Arrow Button at Bottom Right --}}
                        <div class="absolute bottom-2.5 right-2.5 w-8 h-8 rounded-full bg-white text-stone-950 flex items-center justify-center shrink-0 shadow-lg group-hover:scale-110 group-hover:bg-[#f8b218] transition-all duration-300 z-10">
                            <svg class="w-4 h-4 text-stone-950" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
