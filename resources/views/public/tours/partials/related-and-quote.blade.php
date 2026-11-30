{{--
  Opt-in enhancement for a single package (see Setting::tour_enhancements_slugs).
  Uses existing public routes only; no new controller or table. Nothing here is
  rendered for other tours unless their slug is added to the opt-in setting.
--}}
<div class="pt-8 border-t border-stone-200/80 mb-10 space-y-10">
    <section aria-labelledby="quotation-heading">
        <h2 id="quotation-heading" class="font-display text-2xl md:text-3xl font-black text-stone-900 border-b-2 border-[#b8920d] pb-3 mb-4">
            {{ __('Request a quotation') }}
        </h2>
        <p class="text-sm text-stone-600 leading-relaxed mb-5">
            {{ __('Tell us your travel dates and group size and we will send a written quotation for your selected accommodation option.') }}
        </p>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('custom-safari.create') }}"
               class="inline-flex min-h-[44px] items-center rounded-full bg-[#b8920d] px-6 py-3 text-xs font-black uppercase tracking-widest text-stone-950 transition hover:bg-[#d3a90f]">
                {{ __('Request a quote') }}
            </a>
            <a href="{{ route('trip-plan.index') }}"
               class="inline-flex min-h-[44px] items-center rounded-full border border-[#b8920d] px-6 py-3 text-xs font-black uppercase tracking-widest text-amber-800 transition hover:bg-amber-50">
                {{ __('Plan my trip') }}
            </a>
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', \App\Models\Setting::get('site_whatsapp', '255795482197')) }}?text={{ rawurlencode(__('Please send a quotation for: ').$tour->title) }}"
               target="_blank"
               rel="noopener noreferrer"
               class="inline-flex min-h-[44px] items-center rounded-full border border-stone-300 px-6 py-3 text-xs font-black uppercase tracking-widest text-stone-700 transition hover:bg-stone-50">
                {{ __('Ask on WhatsApp') }}
            </a>
        </div>
    </section>

    @if(isset($relatedTours) && $relatedTours->isNotEmpty())
    <section aria-labelledby="related-heading">
        <h2 id="related-heading" class="font-display text-2xl md:text-3xl font-black text-stone-900 border-b-2 border-[#b8920d] pb-3 mb-5">
            {{ __('More safaris you may like') }}
        </h2>
        <div class="grid gap-4 sm:grid-cols-2">
            @foreach($relatedTours as $related)
            <a href="{{ route('tours.show', ['type' => 'tour', 'slug' => $related->slug]) }}"
               class="group flex gap-4 rounded-2xl border border-[#e8dfcf] bg-white p-3 transition hover:border-[#b8920d]">
                @if(! empty($related->featured_image_url))
                <img src="{{ $related->featured_image_url }}"
                     alt="{{ $related->translate('title') }}"
                     width="96" height="96" loading="lazy" decoding="async"
                     class="h-24 w-24 shrink-0 rounded-xl object-cover">
                @endif
                <span class="flex flex-col justify-center">
                    <span class="text-sm font-bold text-stone-900 group-hover:text-amber-800 leading-snug">
                        {{ $related->translate('title') }}
                    </span>
                    <span class="mt-1 text-xs font-semibold text-stone-500">
                        {{ $related->duration_text }} {{ __('·') }} {{ $related->category?->name }}
                    </span>
                </span>
            </a>
            @endforeach
        </div>
    </section>
    @endif
</div>
