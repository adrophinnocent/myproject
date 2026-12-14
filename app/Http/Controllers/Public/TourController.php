<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Mail\AdminBrochureLeadNotification;
use App\Mail\BrochureDeliveryMail;
use App\Models\Booking;
use App\Models\BrochureLead;
use App\Models\BrochureLeadDownload;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Faq;
use App\Models\NewsletterSubscriber;
use App\Models\Safari;
use App\Models\Tour;
use App\Models\TripPlan;
use App\Services\CaptchaService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class TourController extends Controller
{
    public function index(Request $request)
    {
        try {
            // This view is a duplicate of /destinations and was only reachable via
            // a query string. Send it to the canonical page instead of indexing it.
            if ($request->query('view') === 'destinations') {
                $query = $request->query();
                unset($query['view']);

                return redirect()->to('/destinations'.($query ? '?'.http_build_query($query) : ''), 301);
            }

            $hasSafarisTable = Schema::hasTable('safaris');

            $tourEager = ['category', 'destination'];
            if (Schema::hasTable('tour_route_stops')) {
                $tourEager[] = 'routeStops';
            }

            $tourQuery = Tour::where('is_published', true)
                ->with($tourEager)
                ->withAvg('reviews as reviews_avg_rating', 'rating')
                ->withCount('reviews as reviews_count');
            $safariQuery = $hasSafarisTable ? Safari::where('is_published', true)
                ->with(['category', 'destination'])
                ->withAvg('reviews as reviews_avg_rating', 'rating')
                ->withCount('reviews as reviews_count') : null;

            // Helper to apply filters to both queries
            $applyFilters = function ($query) use ($request) {
                if (! $query) {
                    return null;
                }
                $isTour = $query->getModel() instanceof Tour;

                // 1. Search using fields shared by both models and their model-specific type fields.
                if ($request->search) {
                    $searchTerm = $request->search;
                    $query->where(function ($q) use ($searchTerm, $isTour) {
                        $q->where('title', 'LIKE', "%{$searchTerm}%")
                            ->orWhere('short_description', 'LIKE', "%{$searchTerm}%")
                            ->orWhere('description', 'LIKE', "%{$searchTerm}%");

                        if ($isTour) {
                            $q->orWhere('tour_type_enum', 'LIKE', "%{$searchTerm}%")
                                ->orWhere('category_label', 'LIKE', "%{$searchTerm}%");
                        } else {
                            $q->orWhere('safari_type', 'LIKE', "%{$searchTerm}%");
                        }

                        $q->orWhereHas('category', function ($subQ) use ($searchTerm) {
                            $subQ->where('name', 'LIKE', "%{$searchTerm}%")
                                ->orWhere('slug', 'LIKE', "%{$searchTerm}%");
                        })->orWhereHas('destination', function ($subQ) use ($searchTerm) {
                            $subQ->where('name', 'LIKE', "%{$searchTerm}%")
                                ->orWhere('slug', 'LIKE', "%{$searchTerm}%");
                        });
                    });
                }

                // 2. Type filter uses the model's own type column.
                if ($request->filled('type')) {
                    $types = is_array($request->type) ? $request->type : [$request->type];
                    $types = array_filter($types);
                    if (! empty($types)) {
                        $query->where(function ($q) use ($types, $isTour) {
                            if ($isTour) {
                                $q->whereIn('tour_type_enum', $types)
                                    ->orWhereIn('tour_type', $types);
                            } else {
                                $q->whereIn('safari_type', $types);
                            }
                        });
                    }
                }

                // 3. Destination filter uses tours' JSON ids and both models' destination relation.
                if ($request->filled('destination')) {
                    $destParam = is_array($request->destination) ? $request->destination : [$request->destination];
                    $destIds = array_filter($destParam, 'is_numeric');
                    $destSlugs = array_values(array_filter($destParam, fn ($v) => ! is_numeric($v)));

                    if (! empty($destIds) || ! empty($destSlugs)) {
                        $query->where(function ($q) use ($destIds, $destSlugs, $isTour) {
                            if (! empty($destIds)) {
                                $q->whereIn('destination_id', $destIds);
                            }
                            if (! empty($destSlugs)) {
                                $q->orWhereHas('destination', function ($subQ) use ($destSlugs) {
                                    $subQ->whereIn('slug', $destSlugs);
                                });
                            }
                            // Only tours have the multi-destination JSON column.
                            if ($isTour) {
                                foreach ($destIds as $id) {
                                    $q->orWhereJsonContains('destinations', (int) $id);
                                }
                            }
                            foreach ($destSlugs as $slug) {
                                // Need to join destinations table to check by slug in JSON
                                $q->orWhereHas('destination', function ($subQ) use ($slug) {
                                    $subQ->where('slug', $slug);
                                });
                            }
                        });
                    }
                }

                // 4. Category filter (legacy support)
                $categoryParam = $request->category ?? $request->tour_type;
                if (! empty($categoryParam)) {
                    if (is_array($categoryParam)) {
                        $query->whereHas('category', function ($q) use ($categoryParam) {
                            $q->whereIn('slug', $categoryParam)->orWhereIn('id', array_filter($categoryParam, 'is_numeric'));
                        });
                    } elseif (is_numeric($categoryParam)) {
                        $query->where('category_id', $categoryParam);
                    } else {
                        $query->whereHas('category', function ($q) use ($categoryParam) {
                            $q->where('slug', $categoryParam);
                        });
                    }
                }

                // 5. Duration filter
                if ($request->filled('duration')) {
                    $duration = $request->duration;
                    if ($duration === '1-5') {
                        $query->where('duration_days', '<=', 5);
                    } elseif ($duration === '6-7') {
                        $query->whereBetween('duration_days', [6, 7]);
                    } elseif ($duration === '8+') {
                        $query->where('duration_days', '>=', 8);
                    }
                }

                // 6. Difficulty filter
                if ($request->filled('difficulty')) {
                    $difficulty = $request->difficulty;
                    // The newer difficulty column exists only on tours.
                    $query->where(function ($q) use ($difficulty, $isTour) {
                        $q->where('difficulty_level', $difficulty);
                        if ($isTour) {
                            $q->orWhere('difficulty', $difficulty);
                        }
                    });
                }

                return $query;
            };

            $tourQuery = $applyFilters($tourQuery);
            $safariQuery = $safariQuery ? $applyFilters($safariQuery) : null;

            // Fetch all and merge
            $tours = $tourQuery ? $tourQuery->get()->map(function ($t) {
                $t->item_type = 'tour';

                return $t;
            }) : collect();

            $safaris = $safariQuery ? $safariQuery->get()->map(function ($s) {
                $s->item_type = 'safari';

                return $s;
            }) : collect();

            $combined = $tours->concat($safaris);

            // 7. Sort By
            switch ($request->sort) {
                case 'price_asc':
                    $combined = $combined->sortBy('price');
                    break;
                case 'price_desc':
                    $combined = $combined->sortByDesc('price');
                    break;
                case 'duration':
                    $combined = $combined->sortBy('duration_days');
                    break;
                case 'best_rated':
                    $combined = $combined->sortByDesc(function ($item) {
                        return (float) ($item->average_rating ?? 0);
                    })->values();
                    break;
                default:
                    $combined = $combined->sortByDesc('is_featured')->values();
            }

            // Manual Pagination
            $page = max(1, (int) $request->get('page', 1));
            $perPage = 9;
            $paginatedItems = new LengthAwarePaginator(
                $combined->forPage($page, $perPage),
                $combined->count(),
                $perPage,
                $page,
                ['path' => $request->url(), 'query' => $request->query()]
            );

            $tours = $paginatedItems;

            // Get categories and destinations for filters (from database, not hardcoded)
            $categories = Schema::hasColumn('categories', 'is_active')
                ? Category::where('is_active', true)->orderBy('name')->get()
                : Category::orderBy('name')->get();
            $destinations = Schema::hasColumn('destinations', 'is_active')
                ? Destination::where('is_active', true)->orderBy('name')->get()
                : Destination::orderBy('name')->get();

            // Get distinct tour types from database for filter
            $tourTypes = Tour::where('is_published', true)
                ->whereNotNull('tour_type_enum')
                ->distinct()
                ->pluck('tour_type_enum')
                ->filter()
                ->values();

            return view('public.tours.index', compact('tours', 'categories', 'destinations', 'tourTypes'));
        } catch (\Throwable $e) {
            Log::error('Public TourController index error: '.$e->getMessage(), ['exception' => $e]);

            // Absolute fail-safe fallback: render basic published tours without filters
            $tours = Tour::where('is_published', true)->latest()->paginate(9);
            $categories = Category::all();
            $destinations = Destination::all();
            $tourTypes = collect();

            return view('public.tours.index', compact('tours', 'categories', 'destinations', 'tourTypes'));
        }
    }

    public function show(Request $request, $type, $slug = null)
    {
        // If slug is null, it means we only got one parameter (e.g. /tours/serengeti.html)
        if ($slug === null) {
            $slug = str_replace('.html', '', $type);
        } else {
            $slug = str_replace('.html', '', $slug);
        }

        $tour = $this->publishedTour($slug);

        // Fallback for Chemka, Materuni, and Day Trips requested under /tours route
        if (! $tour) {
            if (str_contains($slug, 'chemka') || str_contains($slug, 'kikuletwa') || str_contains($slug, 'materuni') || str_contains($slug, 'waterfall') || str_contains($slug, 'coffee')) {
                $dayTrip = Tour::where('slug', 'like', "%{$slug}%")
                    ->orWhere('title', 'like', '%'.str_replace('-', '%', $slug).'%')
                    ->orWhere('slug', 'like', '%materuni%')
                    ->first();

                if ($dayTrip) {
                    return redirect()->route('day-trips.show', $dayTrip->slug, 301);
                }
            }
            abort(404);
        }

        if ($tour instanceof Tour && ($tour->tour_type === 'day_trip' || $tour->tour_type === 'day-trip' || $tour->package_type === 'day_trip' || ($tour->tour_type_enum === 'day_trip' && (int) $tour->duration_days === 1 && (int) $tour->duration_nights === 0))) {
            return redirect()->route('day-trips.show', $tour->slug, 301);
        }

        $preferredType = $this->tourType($tour);

        // Any /tours/{wrong-type}/... URL must 301 to the real model type,
        // otherwise the same itinerary is indexable under multiple URLs.
        if ($type !== $preferredType) {
            $target = route('tours.show', ['type' => $preferredType, 'slug' => $slug]);

            return redirect()->to($target.($request->getQueryString() ? '?'.$request->getQueryString() : ''), 301);
        }

        $request->attributes->set('seo_tour_type', $preferredType);

        $relations = ['category', 'destination', 'images', 'translations', 'reviews' => function ($q) {
            $q->where('is_approved', true)->latest();
        }];

        if ($tour instanceof Tour && Schema::hasTable('tour_route_stops')) {
            $relations[] = 'routeStops';
        }

        $tour->load($relations);

        // Tour's aggregate accessors now reuse the loaded reviews relation.
        // Safari's model is outside this change's scope, so preload the two
        // aggregates once instead of letting the view trigger six queries.
        if ($tour instanceof Safari) {
            $tour->loadCount('reviews')->loadAvg('reviews', 'rating');
        }

        // Kept for view compatibility; currently unused by public.tours.show.
        $relatedTours = Tour::where('is_published', true)
            ->where('id', '!=', $tour->id)
            ->where(function ($q) use ($tour) {
                $q->where('category_id', $tour->category_id)
                    ->orWhere('destination_id', $tour->destination_id);
            })
            ->with(['translations'])
            ->take(4)
            ->get();

        $publishedFaqs = collect();
        try {
            if (Schema::hasColumn('faqs', 'tour_id')) {
                $publishedFaqs = Faq::where('is_active', true)
                    ->where(function ($q) use ($tour) {
                        if ($tour instanceof Tour) {
                            $q->where('tour_id', $tour->id);
                        }
                        if (! empty($tour->destination_id)) {
                            $q->orWhere('destination_id', $tour->destination_id);
                        }
                        if (! empty($tour->category_id)) {
                            $q->orWhere('category_id', $tour->category_id);
                        }
                    })
                    ->orderBy('order')
                    ->get();
            } else {
                $publishedFaqs = Faq::where('is_active', true)->orderBy('order')->get();
            }
        } catch (\Throwable $e) {
        }

        return view('public.tours.show', compact('tour', 'relatedTours', 'publishedFaqs'));
    }

    public function showItinerary(Request $request, $slug)
    {
        $cleanSlug = str_replace('.html', '', $slug);
        $tour = $this->publishedTour($cleanSlug) ?? abort(404);

        // The itineraries prefix is a legacy alias. Make it a real redirect so
        // Google consolidates ranking signals on the preferred /tours URL.
        $target = route('tours.show', [
            'type' => $this->tourType($tour),
            'slug' => $cleanSlug,
        ]);

        return redirect()->to($target.($request->getQueryString() ? '?'.$request->getQueryString() : ''), 301);
    }

    private function publishedTour(string $slug): ?object
    {
        $cleanSlug = str_replace('.html', '', $slug);

        $tour = Safari::where('slug', $cleanSlug)->first()
            ?? Tour::where('slug', $cleanSlug)->first();

        if (! $tour) {
            return null;
        }

        if (! $tour->is_published && (! auth()->check() || ! auth()->user()?->is_admin)) {
            return null;
        }

        return $tour;
    }

    private function tourType(object $tour): string
    {
        return $tour instanceof Safari ? 'safari' : 'tour';
    }

    public function captureBrochureLead(Request $request, $slug)
    {
        $cleanSlug = str_replace('.html', '', $slug);
        $tour = $this->publishedTour($cleanSlug) ?? abort(404);

        // Honeypot: real visitors never see or fill this field. Pretend the
        // request succeeded so bots do not learn which field caught them, but
        // never create a lead, send email, or return a download link.
        if (filled($request->input('website'))) {
            Log::info('Brochure honeypot triggered', ['ip' => $request->ip()]);

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => __('Thank you. Your brochure request has been received.'),
                ]);
            }

            return redirect()->route('tours.show', [
                'type' => $this->tourType($tour),
                'slug' => $tour->slug,
            ]);
        }

        $validated = $request->validate([
            'email' => 'required|email|max:255',
            'name' => 'nullable|string|max:255',
            'language' => 'nullable|string|in:en,sw',
            'phone' => 'nullable|string|max:50',
            'country' => 'nullable|string|max:100',
            'marketing_consent' => 'nullable|boolean',
        ]);

        // Captcha is only enforced when a provider is explicitly configured.
        // verify() returns true automatically when no captcha keys are set.
        if (! app(CaptchaService::class)->verify($request)) {
            $message = __('Please complete the security check and try again.');

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                    'errors' => ['captcha' => [$message]],
                ], 422);
            }

            return back()->withErrors(['captcha' => $message])->withInput();
        }

        $email = strtolower(trim($validated['email']));
        $name = trim((string) ($validated['name'] ?? ''));
        $language = strtolower($validated['language'] ?? 'en');
        $phone = filled($validated['phone'] ?? null) ? trim((string) $validated['phone']) : null;
        $country = filled($validated['country'] ?? null) ? trim((string) $validated['country']) : null;
        $marketingConsent = (bool) ($validated['marketing_consent'] ?? false);

        // Check for matching booking or quotation
        $booking = Booking::where('email', $email)->latest()->first();
        $quotation = TripPlan::where('email', $email)->latest()->first();

        // 1. Retrieve or Create Brochure Lead (prevents duplicate lead records)
        $lead = BrochureLead::where('email', $email)->first();

        if ($lead) {
            $lead->name = $name ?: $lead->name;
            $lead->phone = $phone ?: $lead->phone;
            $lead->country = $country ?: $lead->country;
            $lead->download_count = $lead->download_count + 1;
            $lead->last_download_at = now();
            $lead->preferred_language = $language;

            if ($marketingConsent) {
                $lead->marketing_consent = true;
                $lead->marketing_consent_at = now();
            }

            if ($booking) {
                $lead->booking_id = $booking->id;
                $lead->status = BrochureLead::STATUS_BOOKED;
            } elseif ($quotation) {
                $lead->quotation_id = $quotation->id;
                if ($lead->status === BrochureLead::STATUS_NEW) {
                    $lead->status = BrochureLead::STATUS_QUOTATION_SENT;
                }
            }

            $lead->save();
        } else {
            $initialStatus = BrochureLead::STATUS_NEW;
            if ($booking) {
                $initialStatus = BrochureLead::STATUS_BOOKED;
            } elseif ($quotation) {
                $initialStatus = BrochureLead::STATUS_QUOTATION_SENT;
            }

            $lead = BrochureLead::create([
                'email' => $email,
                'name' => $name,
                'phone' => $phone,
                'country' => $country,
                'preferred_language' => $language,
                'marketing_consent' => $marketingConsent,
                'marketing_consent_at' => $marketingConsent ? now() : null,
                'status' => $initialStatus,
                'download_count' => 1,
                'last_download_at' => now(),
                'booking_id' => $booking?->id,
                'quotation_id' => $quotation?->id,
            ]);
        }

        // 2. Register Marketing Consent if requested
        if ($marketingConsent && Schema::hasTable('newsletter_subscribers')) {
            NewsletterSubscriber::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'is_active' => true,
                    'marketing_consent_at' => now(),
                ]
            );
        }

        // 3. Generate PDF
        $pdfContent = null;
        $pdfFilename = 'Twina-Safaris-Brochure-'.Str::slug($tour->title).'.pdf';
        try {
            $pdf = Pdf::loadView('emails.itinerary-pdf', [
                'booking' => $booking,
                'tripPlan' => $quotation,
                'tour' => $tour,
            ])->setOption('isRemoteEnabled', true)->setOption('isHtml5ParserEnabled', true);

            $pdfContent = $pdf->output();
        } catch (\Exception $e) {
            Log::error('PDF generation error for brochure lead: '.$e->getMessage());
        }

        // The direct download is only reachable through this expiring,
        // tamper-proof URL. The old public slug/lead_id/email bypass is gone.
        $downloadUrl = URL::temporarySignedRoute(
            'tours.download-pdf',
            now()->addHours(24),
            [
                'slug' => $tour->slug,
                'lead' => $lead->id,
                // Do not use "lang": SetLocale treats it as a UI preference
                // and would redirect, invalidating the signature.
                'brochure_lang' => $language,
            ]
        );

        // 4. Send Email & Track Success / Failure
        $emailSent = false;
        $emailError = null;
        try {
            $packageUrl = route('tours.show', [
                'type' => $this->tourType($tour),
                'slug' => $tour->slug,
            ]);

            Mail::to($email)->send(new BrochureDeliveryMail(
                customerName: $name,
                packageTitle: $tour->title,
                packageUrl: $packageUrl,
                language: $language,
                pdfContent: $pdfContent,
                pdfFilename: $pdfFilename,
                downloadUrl: $downloadUrl
            ));

            $emailSent = true;
        } catch (\Exception $e) {
            $emailError = $e->getMessage();
            Log::error('Brochure email delivery failed: '.$emailError);
        }

        // 5. Record Download Log Entry
        BrochureLeadDownload::create([
            'brochure_lead_id' => $lead->id,
            'tour_id' => $tour instanceof Tour ? $tour->id : null,
            'safari_id' => $tour instanceof Safari ? $tour->id : null,
            'package_title' => $tour->title,
            'package_slug' => $tour->slug,
            'language' => $language,
            'booking_id' => $booking?->id,
            'quotation_id' => $quotation?->id,
            'email_sent' => $emailSent,
            'email_sent_at' => $emailSent ? now() : null,
            'email_error' => $emailError,
            'download_ip' => $request->ip(),
        ]);

        // 6. Send Admin Notification
        try {
            $adminEmail = \App\Models\Setting::publicEmail();
            Mail::to($adminEmail)->send(new AdminBrochureLeadNotification(
                customerEmail: $email,
                packageTitle: $tour->title,
                packageUrl: $packageUrl ?? route('tours.show', [
                    'type' => $this->tourType($tour),
                    'slug' => $tour->slug,
                ]),
                downloadUrl: $downloadUrl,
            ));
        } catch (\Exception $e) {
            Log::error('Admin brochure lead notification failed: '.$e->getMessage());
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $emailSent
                    ? __('Brochure sent to your email! Your download is starting...')
                    : __('Brochure created! Your download is starting...'),
                'download_url' => $downloadUrl,
                'email_sent' => $emailSent,
            ]);
        }

        return redirect()->to($downloadUrl);
    }

    /**
     * Download a brochure only through the expiring signed URL issued after a
     * successful lead capture. The signature binds the tour slug, lead and
     * language, so neither the lead id nor the slug can be guessed or reused
     * after the link expires.
     */
    public function downloadPdf(Request $request, $slug)
    {
        $cleanSlug = str_replace('.html', '', $slug);
        $tour = $this->publishedTour($cleanSlug) ?? abort(404);

        $lead = BrochureLead::find($request->integer('lead'));

        if (! $lead) {
            abort(403);
        }

        $language = strtolower((string) $request->query('brochure_lang', $lead->preferred_language ?: 'en'));
        if (! in_array($language, ['en', 'sw'], true)) {
            $language = 'en';
        }

        // A signed link is only valid for a package this lead actually
        // requested. This stops a valid signature for one brochure being
        // replayed against an unrelated tour.
        $requestedPackage = $lead->downloads()
            ->where('package_slug', $tour->slug)
            ->exists();

        if (! $requestedPackage) {
            abort(403);
        }

        try {
            $pdf = Pdf::loadView('emails.itinerary-pdf', [
                'booking' => $lead->booking,
                'tripPlan' => $lead->quotation,
                'tour' => $tour,
            ])->setOption('isRemoteEnabled', true)->setOption('isHtml5ParserEnabled', true);

            $filename = 'Tour-Brochure-'.Str::slug($tour->title).'.pdf';

            return response($pdf->output(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            ]);
        } catch (\Exception $e) {
            Log::error('Tour PDF Brochure Generation failed: '.$e->getMessage());

            return back()->with('error', 'Sorry, we could not generate the PDF brochure at this moment.');
        }
    }
}
