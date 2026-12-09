<?php

namespace Tests\Feature;

use App\Mail\AdminBrochureLeadNotification;
use App\Mail\BrochureDeliveryMail;
use App\Models\Booking;
use App\Models\BrochureLead;
use App\Models\BrochureLeadDownload;
use App\Models\Setting;
use App\Models\Tour;
use App\Models\TripPlan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class BrochureLeadManagementTest extends TestCase
{
    use RefreshDatabase;

    protected Tour $tour;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tour = Tour::create([
            'title' => 'Serengeti Migration Safari',
            'slug' => 'serengeti-migration-safari',
            'price' => 1500,
            'duration_days' => 5,
            'is_published' => true,
        ]);
    }

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'John Doe',
            'email' => 'johndoe@example.com',
            'language' => 'en',
            'marketing_consent' => false,
        ], $overrides);
    }

    public function test_visitor_submits_brochure_lead_and_receives_signed_download_and_email(): void
    {
        Mail::fake();

        $response = $this->postJson(route('tours.brochure-lead', $this->tour->slug), $this->validPayload([
            'phone' => '+255 700 000 000',
            'country' => 'Tanzania',
        ]));

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonStructure(['success', 'message', 'download_url', 'email_sent']);

        $downloadUrl = $response->json('download_url');
        $this->assertStringContainsString('signature=', $downloadUrl);
        $this->assertStringContainsString('expires=', $downloadUrl);

        $this->assertDatabaseHas('brochure_leads', [
            'email' => 'johndoe@example.com',
            'name' => 'John Doe',
            'phone' => '+255 700 000 000',
            'country' => 'Tanzania',
            'marketing_consent' => false,
            'status' => BrochureLead::STATUS_NEW,
            'download_count' => 1,
        ]);

        $this->assertDatabaseHas('brochure_lead_downloads', [
            'package_slug' => 'serengeti-migration-safari',
            'language' => 'en',
            'email_sent' => true,
        ]);

        Mail::assertSent(BrochureDeliveryMail::class, function ($mail) use ($downloadUrl) {
            return $mail->hasTo('johndoe@example.com')
                && $mail->packageTitle === 'Serengeti Migration Safari'
                && $mail->downloadUrl === $downloadUrl;
        });

        // The signed URL actually serves the PDF.
        $this->get($downloadUrl)
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_direct_download_without_a_valid_signature_is_forbidden(): void
    {
        $lead = BrochureLead::create([
            'name' => 'No Signature',
            'email' => 'nosig@example.com',
            'preferred_language' => 'en',
            'download_count' => 1,
        ]);

        BrochureLeadDownload::create([
            'brochure_lead_id' => $lead->id,
            'package_title' => $this->tour->title,
            'package_slug' => $this->tour->slug,
            'language' => 'en',
            'email_sent' => true,
        ]);

        $this->get(route('tours.download-pdf', ['slug' => $this->tour->slug]))
            ->assertForbidden();

        $this->get(route('tours.download-pdf', [
            'slug' => $this->tour->slug,
            'lead' => $lead->id,
            'brochure_lang' => 'en',
        ]))->assertForbidden();
    }

    public function test_expired_signed_download_url_is_rejected(): void
    {
        $lead = BrochureLead::create([
            'name' => 'Expired Link',
            'email' => 'expired@example.com',
            'preferred_language' => 'en',
            'download_count' => 1,
        ]);

        BrochureLeadDownload::create([
            'brochure_lead_id' => $lead->id,
            'package_title' => $this->tour->title,
            'package_slug' => $this->tour->slug,
            'language' => 'en',
            'email_sent' => true,
        ]);

        $expiredUrl = URL::temporarySignedRoute('tours.download-pdf', now()->subMinute(), [
            'slug' => $this->tour->slug,
            'lead' => $lead->id,
            'brochure_lang' => 'en',
        ]);

        $this->get($expiredUrl)->assertForbidden();
    }

    public function test_signed_link_cannot_be_replayed_for_another_package(): void
    {
        $secondTour = Tour::create([
            'title' => 'Kilimanjaro Summit Expedition',
            'slug' => 'kilimanjaro-summit-expedition',
            'price' => 2200,
            'duration_days' => 7,
            'is_published' => true,
        ]);

        $lead = BrochureLead::create([
            'name' => 'Wrong Package',
            'email' => 'wrong@example.com',
            'preferred_language' => 'en',
            'download_count' => 1,
        ]);

        BrochureLeadDownload::create([
            'brochure_lead_id' => $lead->id,
            'package_title' => $secondTour->title,
            'package_slug' => $secondTour->slug,
            'language' => 'en',
            'email_sent' => true,
        ]);

        $urlForOtherTour = URL::temporarySignedRoute('tours.download-pdf', now()->addHour(), [
            'slug' => $this->tour->slug,
            'lead' => $lead->id,
            'brochure_lang' => 'en',
        ]);

        $this->get($urlForOtherTour)->assertForbidden();
    }

    public function test_existing_quotation_customer_is_linked_when_requesting_a_brochure(): void
    {
        Mail::fake();

        $tripPlan = TripPlan::create([
            'name' => 'Alice Quote',
            'email' => 'alice@example.com',
            'token' => 'quote-token-12345',
            'status' => TripPlan::STATUS_NEW,
            'adults' => 2,
        ]);

        $this->postJson(route('tours.brochure-lead', $this->tour->slug), $this->validPayload([
            'name' => 'Alice Quote',
            'email' => 'alice@example.com',
        ]))->assertOk();

        $this->assertDatabaseHas('brochure_leads', [
            'email' => 'alice@example.com',
            'quotation_id' => $tripPlan->id,
            'status' => BrochureLead::STATUS_QUOTATION_SENT,
        ]);
    }

    public function test_existing_booking_customer_is_linked_when_requesting_a_brochure(): void
    {
        Mail::fake();

        $booking = Booking::create([
            'booking_reference' => 'TS-TEST-888',
            'token' => 'token-booking-888',
            'email' => 'bob@example.com',
            'first_name' => 'Bob',
            'last_name' => 'Traveler',
            'lead_traveler_name' => 'Bob Traveler',
            'phone' => '+255795482197',
            'tour_id' => $this->tour->id,
            'total_price' => 2000,
            'deposit_required' => 600,
            'status' => Booking::STATUS_CONFIRMED,
        ]);

        $this->postJson(route('tours.brochure-lead', $this->tour->slug), $this->validPayload([
            'name' => 'Bob Traveler',
            'email' => 'bob@example.com',
        ]))->assertOk();

        $this->assertDatabaseHas('brochure_leads', [
            'email' => 'bob@example.com',
            'booking_id' => $booking->id,
            'status' => BrochureLead::STATUS_BOOKED,
        ]);
    }

    public function test_multiple_package_requests_with_same_email_retains_history_and_avoids_duplicate_lead_record(): void
    {
        Mail::fake();

        $secondTour = Tour::create([
            'title' => 'Kilimanjaro Summit Expedition',
            'slug' => 'kilimanjaro-summit-expedition',
            'price' => 2200,
            'duration_days' => 7,
            'is_published' => true,
        ]);

        $this->postJson(route('tours.brochure-lead', $this->tour->slug), $this->validPayload([
            'name' => 'Charlie Smith',
            'email' => 'charlie@example.com',
        ]))->assertOk();

        $this->postJson(route('tours.brochure-lead', $secondTour->slug), $this->validPayload([
            'name' => 'Charlie Smith',
            'email' => 'charlie@example.com',
            'language' => 'sw',
        ]))->assertOk();

        $this->assertEquals(1, BrochureLead::where('email', 'charlie@example.com')->count());

        $lead = BrochureLead::where('email', 'charlie@example.com')->first();
        $this->assertEquals(2, $lead->download_count);
        $this->assertEquals(2, $lead->downloads()->count());

        $this->assertDatabaseHas('brochure_lead_downloads', [
            'brochure_lead_id' => $lead->id,
            'package_slug' => 'serengeti-migration-safari',
        ]);

        $this->assertDatabaseHas('brochure_lead_downloads', [
            'brochure_lead_id' => $lead->id,
            'package_slug' => 'kilimanjaro-summit-expedition',
            'language' => 'sw',
        ]);
    }

    public function test_brochure_lead_subsequently_books_and_records_are_linked(): void
    {
        Mail::fake();

        $this->postJson(route('tours.brochure-lead', $this->tour->slug), $this->validPayload([
            'name' => 'David Miller',
            'email' => 'david@example.com',
        ]))->assertOk();

        $lead = BrochureLead::where('email', 'david@example.com')->first();
        $this->assertEquals(BrochureLead::STATUS_NEW, $lead->status);
        $this->assertNull($lead->booking_id);

        $booking = Booking::create([
            'booking_reference' => 'TS-DAVID-100',
            'booking_token' => 'token-david-100',
            'email' => 'david@example.com',
            'first_name' => 'David',
            'last_name' => 'Miller',
            'lead_traveler_name' => 'David Miller',
            'phone' => '+255795482197',
            'tour_id' => $this->tour->id,
            'total_price' => 1500,
            'deposit_required' => 450,
            'status' => Booking::STATUS_PENDING,
        ]);

        $lead->refresh();
        $lead->update([
            'booking_id' => $booking->id,
            'status' => BrochureLead::STATUS_BOOKED,
        ]);

        $this->assertEquals($booking->id, $lead->booking_id);
        $this->assertEquals(BrochureLead::STATUS_BOOKED, $lead->status);
    }

    public function test_email_delivery_failure_retains_lead_record(): void
    {
        Mail::shouldReceive('to')->andThrow(new \Exception('SMTP Connection Error'));

        $response = $this->postJson(route('tours.brochure-lead', $this->tour->slug), $this->validPayload([
            'name' => 'Eva Green',
            'email' => 'eva@example.com',
        ]));

        $response->assertStatus(200);

        $this->assertDatabaseHas('brochure_leads', [
            'email' => 'eva@example.com',
            'name' => 'Eva Green',
        ]);

        $this->assertDatabaseHas('brochure_lead_downloads', [
            'package_slug' => 'serengeti-migration-safari',
            'email_sent' => false,
        ]);
    }

    public function test_language_is_optional_and_defaults_to_english(): void
    {
        Mail::fake();

        // Language is now optional — defaults to 'en' when omitted
        $payload = $this->validPayload();
        unset($payload['language']);

        $this->postJson(route('tours.brochure-lead', $this->tour->slug), $payload)
            ->assertOk();

        $this->assertDatabaseHas('brochure_leads', [
            'email' => 'johndoe@example.com',
            'preferred_language' => 'en',
        ]);

        // Invalid language values are still rejected
        $this->postJson(route('tours.brochure-lead', $this->tour->slug), $this->validPayload([
            'email' => 'another@example.com',
            'language' => 'fr',
        ]))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['language']);
    }

    public function test_email_only_submission_creates_lead_and_notifies_admin(): void
    {
        Mail::fake();

        $response = $this->postJson(route('tours.brochure-lead', $this->tour->slug), [
            'email' => 'simpleresident@example.com',
        ]);

        $response->assertStatus(200)
            ->assertJson(['success' => true])
            ->assertJsonStructure(['success', 'message', 'download_url', 'email_sent']);

        $this->assertDatabaseHas('brochure_leads', [
            'email' => 'simpleresident@example.com',
            'preferred_language' => 'en',
            'status' => BrochureLead::STATUS_NEW,
        ]);

        // Admin notification email is sent
        Mail::assertSent(AdminBrochureLeadNotification::class, function ($mail) {
            return $mail->customerEmail === 'simpleresident@example.com'
                && $mail->packageTitle === 'Serengeti Migration Safari';
        });

        // Customer brochure email is also sent
        Mail::assertSent(BrochureDeliveryMail::class);
    }

    public function test_honeypot_submission_is_silently_rejected_without_creating_a_lead(): void
    {
        Mail::fake();

        $this->postJson(route('tours.brochure-lead', $this->tour->slug), $this->validPayload([
            'email' => 'bot@example.com',
            'website' => 'https://spam.example',
        ]))
            ->assertOk()
            ->assertJson(['success' => true])
            ->assertJsonMissingPath('download_url');

        $this->assertSame(0, BrochureLead::count());
        Mail::assertNothingSent();
    }

    public function test_turnstile_challenge_is_enforced_when_configured(): void
    {
        Mail::fake();

        Setting::set('turnstile_site_key', 'test-site-key');
        Setting::set('turnstile_secret_key', 'test-secret-key');

        Http::fake([
            'challenges.cloudflare.com/*' => Http::response(['success' => true]),
        ]);

        $this->postJson(route('tours.brochure-lead', $this->tour->slug), $this->validPayload())
            ->assertStatus(422)
            ->assertJsonValidationErrors(['captcha']);

        $this->postJson(route('tours.brochure-lead', $this->tour->slug), $this->validPayload([
            'cf-turnstile-response' => 'valid-token',
        ]))->assertOk();

        Http::assertSent(function ($request) {
            return str_contains($request->url(), 'challenges.cloudflare.com/turnstile/v0/siteverify')
                && $request['secret'] === 'test-secret-key'
                && $request['response'] === 'valid-token';
        });

        $this->assertDatabaseHas('brochure_leads', [
            'email' => 'johndoe@example.com',
        ]);
    }

    public function test_admin_staff_can_view_and_manage_brochure_leads(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $lead = BrochureLead::create([
            'name' => 'Frank Staff',
            'email' => 'frank@example.com',
            'preferred_language' => 'en',
            'status' => BrochureLead::STATUS_NEW,
            'download_count' => 1,
        ]);

        BrochureLeadDownload::create([
            'brochure_lead_id' => $lead->id,
            'package_title' => 'Serengeti Migration Safari',
            'package_slug' => 'serengeti-migration-safari',
            'language' => 'en',
            'email_sent' => true,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.brochure-leads.index'));
        $response->assertStatus(200)
            ->assertSee('Frank Staff')
            ->assertSee('frank@example.com');

        $statusResponse = $this->actingAs($admin)->patch(route('admin.brochure-leads.update-status', $lead), [
            'status' => BrochureLead::STATUS_CONTACTED,
        ]);

        $statusResponse->assertRedirect();
        $this->assertDatabaseHas('brochure_leads', [
            'id' => $lead->id,
            'status' => BrochureLead::STATUS_CONTACTED,
        ]);

        $exportResponse = $this->actingAs($admin)->get(route('admin.brochure-leads.export'));
        $exportResponse->assertStatus(200)
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }
}
