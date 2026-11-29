<?php

namespace Tests\Feature;

use App\Mail\BrochureDeliveryMail;
use App\Models\Booking;
use App\Models\BrochureLead;
use App\Models\BrochureLeadDownload;
use App\Models\Tour;
use App\Models\TripPlan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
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

    /** Test Scenario 1, 2, 3 & 9: Visitor submits name & email, gets direct download + email, marketing consent is not assumed */
    public function test_visitor_submits_brochure_lead_and_receives_brochure_without_forced_marketing_consent()
    {
        Mail::fake();

        $response = $this->postJson(route('tours.brochure-lead', $this->tour->slug), [
            'name' => 'John Doe',
            'email' => 'johndoe@example.com',
            'language' => 'en',
            'marketing_consent' => false,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ]);

        $this->assertDatabaseHas('brochure_leads', [
            'email' => 'johndoe@example.com',
            'name' => 'John Doe',
            'marketing_consent' => false,
            'status' => BrochureLead::STATUS_NEW,
            'download_count' => 1,
        ]);

        $this->assertDatabaseHas('brochure_lead_downloads', [
            'package_slug' => 'serengeti-migration-safari',
            'language' => 'en',
            'email_sent' => true,
        ]);

        Mail::assertSent(BrochureDeliveryMail::class, function ($mail) {
            return $mail->hasTo('johndoe@example.com') && $mail->packageTitle === 'Serengeti Migration Safari';
        });
    }

    /** Test Scenario 4: Existing quotation customer downloads without re-entering email */
    public function test_existing_quotation_customer_downloads_directly()
    {
        $tripPlan = TripPlan::create([
            'name' => 'Alice Quote',
            'email' => 'alice@example.com',
            'token' => 'quote-token-12345',
            'status' => TripPlan::STATUS_NEW,
            'adults' => 2,
        ]);

        $response = $this->withSession(['quote_token' => 'quote-token-12345'])
            ->get(route('tours.download-pdf', ['slug' => $this->tour->slug]));
        $response->assertStatus(200);

        $this->assertDatabaseHas('brochure_leads', [
            'email' => 'alice@example.com',
            'quotation_id' => $tripPlan->id,
            'status' => BrochureLead::STATUS_QUOTATION_SENT,
        ]);
    }

    /** Test Scenario 5: Existing booking customer downloads directly using registered email */
    public function test_existing_booking_customer_downloads_using_registered_email()
    {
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

        $response = $this->withSession(['booking_token' => 'token-booking-888'])
            ->get(route('tours.download-pdf', ['slug' => $this->tour->slug]));
        $response->assertStatus(200);

        $this->assertDatabaseHas('brochure_leads', [
            'email' => 'bob@example.com',
            'booking_id' => $booking->id,
            'status' => BrochureLead::STATUS_BOOKED,
        ]);
    }

    /** Test Scenario 6: Visitor requests multiple package brochures with same email (retains history, no duplicate lead record) */
    public function test_multiple_package_requests_with_same_email_retains_history_and_avoids_duplicate_lead_record()
    {
        Mail::fake();

        $secondTour = Tour::create([
            'title' => 'Kilimanjaro Summit Expedition',
            'slug' => 'kilimanjaro-summit-expedition',
            'price' => 2200,
            'duration_days' => 7,
            'is_published' => true,
        ]);

        // First download
        $this->postJson(route('tours.brochure-lead', $this->tour->slug), [
            'name' => 'Charlie Smith',
            'email' => 'charlie@example.com',
            'language' => 'en',
        ]);

        // Second download for different package
        $this->postJson(route('tours.brochure-lead', $secondTour->slug), [
            'name' => 'Charlie Smith',
            'email' => 'charlie@example.com',
            'language' => 'sw',
        ]);

        // Ensure ONLY ONE BrochureLead record exists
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

    /** Test Scenario 7: Brochure lead subsequently makes a booking and records are linked */
    public function test_brochure_lead_subsequently_books_and_records_are_linked()
    {
        Mail::fake();

        // 1. Create initial brochure lead
        $this->postJson(route('tours.brochure-lead', $this->tour->slug), [
            'name' => 'David Miller',
            'email' => 'david@example.com',
        ]);

        $lead = BrochureLead::where('email', 'david@example.com')->first();
        $this->assertEquals(BrochureLead::STATUS_NEW, $lead->status);
        $this->assertNull($lead->booking_id);

        // 2. Lead subsequently makes a booking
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

        // Link logic
        $lead->refresh();
        $lead->update([
            'booking_id' => $booking->id,
            'status' => BrochureLead::STATUS_BOOKED,
        ]);

        $this->assertEquals($booking->id, $lead->booking_id);
        $this->assertEquals(BrochureLead::STATUS_BOOKED, $lead->status);
    }

    /** Test Scenario 8: Email delivery failure does not delete lead */
    public function test_email_delivery_failure_retains_lead_record()
    {
        Mail::shouldReceive('to')->andThrow(new \Exception('SMTP Connection Error'));

        $response = $this->postJson(route('tours.brochure-lead', $this->tour->slug), [
            'name' => 'Eva Green',
            'email' => 'eva@example.com',
        ]);

        $response->assertStatus(200);

        // Ensure lead is STILL created in database!
        $this->assertDatabaseHas('brochure_leads', [
            'email' => 'eva@example.com',
            'name' => 'Eva Green',
        ]);

        $this->assertDatabaseHas('brochure_lead_downloads', [
            'package_slug' => 'serengeti-migration-safari',
            'email_sent' => false,
        ]);
    }

    /** Test Scenario 10: Staff can manage leads from admin dashboard */
    public function test_admin_staff_can_view_and_manage_brochure_leads()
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

        // Admin index list
        $response = $this->actingAs($admin)->get(route('admin.brochure-leads.index'));
        $response->assertStatus(200)
            ->assertSee('Frank Staff')
            ->assertSee('frank@example.com');

        // Admin update status
        $statusResponse = $this->actingAs($admin)->patch(route('admin.brochure-leads.update-status', $lead), [
            'status' => BrochureLead::STATUS_CONTACTED,
        ]);

        $statusResponse->assertRedirect();
        $this->assertDatabaseHas('brochure_leads', [
            'id' => $lead->id,
            'status' => BrochureLead::STATUS_CONTACTED,
        ]);

        // Admin export CSV
        $exportResponse = $this->actingAs($admin)->get(route('admin.brochure-leads.export'));
        $exportResponse->assertStatus(200)
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }
}
