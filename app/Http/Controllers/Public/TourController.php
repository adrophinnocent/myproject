<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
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
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class TourController extends Controller
{
    public function index(Request $request)
    {
        // This view is a duplicate of /destinations and was only reachable via
        // a query string. Send it to the canonical page instead of indexing it.
        if ($request->query('view') === 'destinations') {
            $query = $request->query();
            unset($query['view']);

            return redirect()->to('/destinations'.($query ? '?'.http_build_query($query) : ''), 301);
        }

        $tourQuery = Tour::where('is_published', true)->with(['category', 'destination']);
        $safariQuery = Safari::where('is_published', true)->with(['category', 'destination']);

        // The tour_type slug check used to run inside the closure, i.e. twice
        // (once per model query). Resolve it once; the filter itself is unchanged.
        $tourTypeIsDestination = $request->tour_type && ! is_numeric($request->tour_type)
            ? Destination::where('slug', $request->tour_type)->exists()
            : false;

        // Helper to apply filters to both queries
        $applyFilters = function ($query) use ($request, $tourTypeIsDestination) {
            if ($request->search) {
                $query->where(function ($q) use ($request) {
                    $q->where('title', 'LIKE', "%{$request->search}%")
                        ->orWhere('short_description', 'LIKE', "%{$request->search}%")
                        ->orWhere('description', 'LIKE', "%{$request->search}%");
                });
            }

            if ($request->destination) {
                if (is_numeric($request->destination)) {
                    $query->where('destination_id', $request->destination);
                } else {
                    $query->whereHas('destination', function ($q) use ($request) {
                        $q->where('slug', $request->destination);
                    });
                }
            }

            $categoryParam = $request->category ?? $request->tour_type;
            if ($categoryParam) {
                if (is_numeric($categoryParam)) {
                    $query->where('category_id', $categoryParam);
                } else {
                    $query->whereHas('category', function ($q) use ($categoryParam) {
                        $q->where('slug', $categoryParam);
                    });
                }
            }

            // Special handling for 'tour_type' if it refers to a destination
            if ($tourTypeIsDestination) {
                $query->whereHas('destination', function ($q) use ($request) {
                    $q->where('slug', $request->tour_type);
                });
            }

            if ($request->difficulty) {
                $query->where('difficulty_level', $request->difficulty);
            }

            if ($request->duration) {
                [$min, $max] = explode('-', $request->duration) + [1 => 999];
                if ($max === '+') {
                    $query->where('duration_days', '>=', $min);
                } else {
                    $query->whereBetween('duration_days', [(int) $min, (int) $max]);
                }
            }

            return $query;
        };

        $tourQuery = $applyFilters($tourQuery);
        $safariQuery = $applyFilters($safariQuery);

        // Fetch all and merge
        $tours = $tourQuery->get()->map(function ($t) {
            $t->item_type = 'tour';

            return $t;
        });
        $safaris = $safariQuery->get()->map(function ($s) {
            $s->item_type = 'safari';

            return $s;
        });

        $combined = $tours->concat($safaris);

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
            case 'newest':
                $combined = $combined->sortByDesc('created_at');
                break;
            default:
                $combined = $combined->sortByDesc('is_featured')->values();
        }

        // Manual Pagination
        $page = $request->get('page', 1);
        $perPage = 9;
        $paginatedItems = new LengthAwarePaginator(
            $combined->forPage($page, $perPage),
            $combined->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $tours = $paginatedItems;
        $categories = Category::where('is_active', true)->get();
        $destinations = Destination::where('is_active', true)->get();

        return view('public.tours.index', compact('tours', 'categories', 'destinations'));
    }

    public function show(Request $request, $type, $slug = null)
    {
        // If slug is null, it means we only got one parameter (e.g. /tours/serengeti.html)
        if ($slug === null) {
            $slug = str_replace('.html', '', $type);
        } else {
            $slug = str_replace('.html', '', $slug);
        }

        $tour = $this->publishedTour($slug) ?? abort(404);
        $preferredType = $this->tourType($tour);

        // Any /tours/{wrong-type}/... URL must 301 to the real model type,
        // otherwise the same itinerary is indexable under multiple URLs.
        if ($type !== $preferredType) {
            $target = route('tours.show', ['type' => $preferredType, 'slug' => $slug]);

            return redirect()->to($target.($request->getQueryString() ? '?'.$request->getQueryString() : ''), 301);
        }

        $request->attributes->set('seo_tour_type', $preferredType);

        $tour->load(['category', 'destination', 'images', 'translations', 'reviews' => function ($q) {
            $q->where('is_approved', true)->latest();
        }]);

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
        return Safari::where('slug', $slug)->where('is_published', true)->first()
            ?? Tour::where('slug', $slug)->where('is_published', true)->first();
    }

    private function tourType(object $tour): string
    {
        return $tour instanceof Safari ? 'safari' : 'tour';
    }

    public function captureBrochureLead(Request $request, $slug)
    {
        $cleanSlug = str_replace('.html', '', $slug);
        $tour = $this->publishedTour($cleanSlug) ?? abort(404);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'language' => 'nullable|string|in:en,sw',
            'marketing_consent' => 'nullable|boolean',
        ]);

        $email = strtolower(trim($validated['email']));
        $name = trim($validated['name']);
        $language = strtolower($validated['language'] ?? App::getLocale() ?? 'en');
        if (! in_array($language, ['en', 'sw'], true)) {
            $language = 'en';
        }
        $marketingConsent = (bool) ($validated['marketing_consent'] ?? false);

        // Check for matching booking or quotation
        $booking = Booking::where('email', $email)->latest()->first();
        $quotation = TripPlan::where('email', $email)->latest()->first();

        // 1. Retrieve or Create Brochure Lead (prevents duplicate lead records)
        $lead = BrochureLead::where('email', $email)->first();

        if ($lead) {
            $lead->name = $name ?: $lead->name;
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
                pdfFilename: $pdfFilename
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

        $directDownloadUrl = route('tours.download-pdf', [
            'slug' => $tour->slug,
            'lead_id' => $lead->id,
            'lang' => $language,
        ]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $emailSent
                    ? __('Brochure sent to your email! Direct download starting...')
                    : __('Brochure created! Direct download starting...'),
                'download_url' => $directDownloadUrl,
                'email_sent' => $emailSent,
            ]);
        }

        return redirect()->to($directDownloadUrl);
    }

    public function downloadPdf(Request $request, $slug)
    {
        $cleanSlug = str_replace('.html', '', $slug);
        $tour = $this->publishedTour($cleanSlug) ?? abort(404);

        $booking = null;
        $quotation = null;
        $lead = null;

        // Check if existing booking is in session or request
        $bookingToken = $request->query('booking_token') ?: $request->query('token') ?: session('booking_token');
        if ($bookingToken) {
            $booking = Booking::where('token', $bookingToken)->orWhere('booking_reference', $bookingToken)->first();
        }

        // Check if existing quote is in session or request
        $quoteToken = $request->query('quote_token') ?: session('quote_token');
        if ($quoteToken) {
            $quotation = TripPlan::where('token', $quoteToken)->first();
        }

        // Check lead_id or email in request
        if ($request->query('lead_id')) {
            $lead = BrochureLead::find($request->query('lead_id'));
        } elseif ($request->query('email')) {
            $lead = BrochureLead::where('email', strtolower($request->query('email')))->first();
        }

        // Section A: If customer has existing booking or quote
        if (! $booking && ! $quotation && $lead) {
            $booking = $lead->booking;
            $quotation = $lead->quotation;
        }

        // Auto-record download for existing customer/booking/quote without forcing form
        if ($booking || $quotation) {
            $custEmail = $booking ? $booking->email : $quotation->email;
            $custName = $booking ? $booking->lead_traveler_name : $quotation->name;

            if ($custEmail) {
                $existingLead = BrochureLead::firstOrCreate(
                    ['email' => strtolower($custEmail)],
                    [
                        'name' => $custName ?: 'Valued Customer',
                        'preferred_language' => $request->query('lang', 'en'),
                        'status' => $booking ? BrochureLead::STATUS_BOOKED : BrochureLead::STATUS_QUOTATION_SENT,
                        'download_count' => 1,
                        'last_download_at' => now(),
                        'booking_id' => $booking?->id,
                        'quotation_id' => $quotation?->id,
                    ]
                );

                if (! $existingLead->wasRecentlyCreated) {
                    $existingLead->increment('download_count');
                    $existingLead->update([
                        'last_download_at' => now(),
                        'booking_id' => $booking?->id ?: $existingLead->booking_id,
                        'quotation_id' => $quotation?->id ?: $existingLead->quotation_id,
                    ]);
                }

                BrochureLeadDownload::create([
                    'brochure_lead_id' => $existingLead->id,
                    'tour_id' => $tour instanceof Tour ? $tour->id : null,
                    'safari_id' => $tour instanceof Safari ? $tour->id : null,
                    'package_title' => $tour->title,
                    'package_slug' => $tour->slug,
                    'language' => $request->query('lang', 'en'),
                    'booking_id' => $booking?->id,
                    'quotation_id' => $quotation?->id,
                    'email_sent' => true,
                    'email_sent_at' => now(),
                    'download_ip' => $request->ip(),
                ]);
            }
        }

        try {
            $pdf = Pdf::loadView('emails.itinerary-pdf', [
                'booking' => $booking,
                'tripPlan' => $quotation,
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
