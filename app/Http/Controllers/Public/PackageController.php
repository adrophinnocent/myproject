<?php

namespace App\Http\Controllers\Public;

use App\Helpers\LocaleHelper;
use App\Http\Controllers\Controller;
use App\Models\Safari;
use App\Models\Tour;
use App\Models\TourPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class PackageController extends Controller
{
    public function show(Request $request, $type, $tourSlug, $packageSlug)
    {
        $tour = $this->publishedTour($type, $tourSlug) ?? abort(404);

        $package = TourPackage::where(function ($query) use ($tour) {
            if ($tour instanceof Tour) {
                $query->where('tour_id', $tour->id);
            } else {
                $query->where('safari_id', $tour->id);
            }
        })
            ->where('slug', str_replace('.html', '', $packageSlug))
            ->where('is_published', true)
            ->where('is_active', true)
            ->with(['translations', 'itineraryDays.accommodation', 'itineraryDays.roomType', 'itineraryDays.translations', 'roomOptions.roomType', 'departures'])
            ->firstOrFail();

        $tour->load(['category', 'destination', 'translations']);

        $availableLocales = $package->availableTranslationLocales();
        $locale = (string) $request->query('lang', session('locale', LocaleHelper::defaultLocale()));
        if (! in_array($locale, $availableLocales, true)) {
            $locale = LocaleHelper::defaultLocale();
        }

        App::setLocale($locale);

        return view('public.packages.show', compact('tour', 'package', 'availableLocales', 'locale'));
    }

    private function publishedTour(string $type, string $slug): ?object
    {
        $slug = str_replace('.html', '', $slug);

        return match (strtolower($type)) {
            'safari' => Safari::where('slug', $slug)->where('is_published', true)->first(),
            default => Tour::where('slug', $slug)->where('is_published', true)->first(),
        };
    }
}
