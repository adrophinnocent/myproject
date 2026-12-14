<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\BrochureDeliveryMail;
use App\Models\BrochureLead;
use App\Models\BrochureLeadDownload;
use App\Models\Safari;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class BrochureLeadController extends Controller
{
    public function index(Request $request)
    {
        $this->assertSchemaReady();

        $query = BrochureLead::with(['downloads', 'booking', 'quotation']);

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('downloads', function ($dq) use ($search) {
                        $dq->where('package_title', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('language')) {
            $query->where('preferred_language', $request->language);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $leads = $query->latest()->paginate(20)->withQueryString();
        $statuses = BrochureLead::$statuses;

        return view('admin.brochure-leads.index', compact('leads', 'statuses'));
    }

    public function show(BrochureLead $brochureLead)
    {
        $brochureLead->load(['downloads.tour', 'downloads.safari', 'booking', 'quotation']);
        $statuses = BrochureLead::$statuses;

        return view('admin.brochure-leads.show', compact('brochureLead', 'statuses'));
    }

    public function updateStatus(Request $request, BrochureLead $brochureLead)
    {
        $validated = $request->validate([
            'status' => 'required|string|in:'.implode(',', array_keys(BrochureLead::$statuses)),
        ]);

        $brochureLead->update(['status' => $validated['status']]);

        return back()->with('success', __('Lead status updated to :status', ['status' => BrochureLead::$statuses[$validated['status']]]));
    }

    public function resendBrochure(Request $request, BrochureLead $brochureLead, BrochureLeadDownload $download)
    {
        if ($download->brochure_lead_id !== $brochureLead->id) {
            abort(404);
        }

        $tour = $download->tour ?: $download->safari;
        $pdfContent = null;
        $pdfFilename = 'Twina-Safaris-Brochure-'.Str::slug($download->package_title).'.pdf';

        if ($tour) {
            try {
                $pdf = Pdf::loadView('emails.itinerary-pdf', [
                    'booking' => $brochureLead->booking,
                    'tripPlan' => $brochureLead->quotation,
                    'tour' => $tour,
                ])->setOption('isRemoteEnabled', true)->setOption('isHtml5ParserEnabled', true);

                $pdfContent = $pdf->output();
            } catch (\Exception $e) {
                Log::error('PDF resend generation error: '.$e->getMessage());
            }
        }

        try {
            $packageUrl = route('tours.index');
            if ($tour) {
                $packageUrl = route('tours.show', [
                    'type' => $tour instanceof Safari ? 'safari' : 'tour',
                    'slug' => $tour->slug,
                ]);
            }

            $downloadUrl = $tour
                ? URL::temporarySignedRoute('tours.download-pdf', now()->addHours(24), [
                    'slug' => $tour->slug,
                    'lead' => $brochureLead->id,
                    'brochure_lang' => $download->language ?: 'en',
                ])
                : null;

            Mail::to($brochureLead->email)->send(new BrochureDeliveryMail(
                customerName: $brochureLead->name,
                packageTitle: $download->package_title,
                packageUrl: $packageUrl,
                language: $download->language ?: 'en',
                pdfContent: $pdfContent,
                pdfFilename: $pdfFilename,
                downloadUrl: $downloadUrl
            ));

            $download->update([
                'email_sent' => true,
                'email_sent_at' => now(),
                'email_error' => null,
            ]);

            return back()->with('success', __('Brochure email resent successfully to :email', ['email' => $brochureLead->email]));
        } catch (\Exception $e) {
            $download->update([
                'email_sent' => false,
                'email_error' => $e->getMessage(),
            ]);

            return back()->with('error', __('Email delivery failed: :error', ['error' => $e->getMessage()]));
        }
    }

    public function export(Request $request)
    {
        $this->assertSchemaReady();

        $query = BrochureLead::with(['downloads', 'booking', 'quotation']);

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $leads = $query->latest()->get();

        $filename = 'brochure_leads_export_'.now()->format('Y_m_d_His').'.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($leads) {
            $file = fopen('php://output', 'w');
            fputcsv($file, [
                'ID',
                'Customer Name',
                'Email Address',
                'Phone',
                'Country',
                'Preferred Language',
                'Status',
                'Total Downloads',
                'Latest Package Requested',
                'Marketing Consent',
                'Marketing Consent Date',
                'Has Booked / Quoted',
                'Linked Booking Ref',
                'Request Date',
            ]);

            foreach ($leads as $lead) {
                fputcsv($file, [
                    $lead->id,
                    $lead->name,
                    $lead->email,
                    $lead->phone ?: 'N/A',
                    $lead->country ?: 'N/A',
                    strtoupper($lead->preferred_language ?? 'EN'),
                    BrochureLead::$statuses[$lead->status] ?? $lead->status,
                    $lead->download_count,
                    $lead->latest_package_title,
                    $lead->marketing_consent ? 'Yes' : 'No',
                    $lead->marketing_consent_at ? $lead->marketing_consent_at->format('Y-m-d H:i') : 'N/A',
                    $lead->booking ? 'Booked' : ($lead->quotation ? 'Quoted' : 'Enquiry Only'),
                    $lead->booking ? $lead->booking->booking_reference : 'N/A',
                    $lead->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function assertSchemaReady(): void
    {
        $requiredTables = ['brochure_leads', 'brochure_lead_downloads'];
        $missingTables = array_values(array_filter(
            $requiredTables,
            fn ($table) => ! Schema::hasTable($table)
        ));

        if ($missingTables !== []) {
            Log::error('Brochure lead request blocked because required database tables are missing.', [
                'tables' => $missingTables,
            ]);
            abort(503, 'Brochure lead management is unavailable because required application updates are incomplete.');
        }
    }
}
