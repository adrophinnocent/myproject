<?php

namespace Tests\Feature;

use App\Mail\PaymentConfirmation;
use App\Models\Booking;
use App\Models\BookingPayment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class CardPaymentRemediationTest extends TestCase
{
    use RefreshDatabase;

    private const WEBHOOK_SECRET = 'test-webhook-secret';

    private const CHECKOUT_LINK = 'https://checkout.flutterwave.com/v3/hosted/pay/flwlnk-test123';

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();

        // Every test must be hermetic: an unmocked HTTP call is a failure.
        Http::preventStrayRequests();
    }

    private function enableCardGateway(): void
    {
        config([
            'services.payments.card_enabled' => true,
            'services.payments.provider' => 'flutterwave',
            'services.payments.flutterwave.public_key' => 'FLWPUBK-test-public',
            'services.payments.flutterwave.secret_key' => 'FLWSECK-test-secret',
            'services.payments.flutterwave.webhook_secret' => self::WEBHOOK_SECRET,
        ]);
    }

    private function makeBooking(array $attributes = []): Booking
    {
        return Booking::create(array_merge([
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'jane@example.com',
            'phone' => '+255700000000',
            'number_of_adults' => 2,
            'number_of_children' => 0,
            'travel_date' => now()->addDays(30)->format('Y-m-d'),
            'total_price' => 1000,
            'deposit_required' => 300,
            'deposit_paid' => 0,
            'balance_amount' => 700,
            'status' => Booking::STATUS_APPROVED,
            'payment_status' => Booking::PAYMENT_UNPAID,
        ], $attributes));
    }

    private function webhookPayload(array $overrides = []): array
    {
        return array_merge([
            'event' => 'charge.completed',
            'event.type' => 'CARD_TRANSACTION',
            'data' => [
                'id' => 285959875,
                'tx_ref' => 'TXN-TESTCARD01',
                'flw_ref' => 'TWN/FLW270177170',
                'amount' => 300,
                'currency' => 'USD',
                'charged_amount' => 300,
                'status' => 'successful',
                'payment_type' => 'card',
                'created_at' => '2026-11-28T10:00:00.000Z',
                'processor_response' => 'Approved by Financial Institution',
                // Must never be persisted:
                'card' => ['first_6digits' => '123456', 'last_4digits' => '7889'],
                'customer' => ['email' => 'jane@example.com'],
                'ip' => '197.210.64.96',
                'device_fingerprint' => 'secret-fingerprint',
            ],
        ], $overrides);
    }

    private function makePendingCardPayment(Booking $booking): BookingPayment
    {
        return BookingPayment::create([
            'booking_id' => $booking->id,
            'transaction_reference' => 'TXN-TESTCARD01',
            'gateway' => BookingPayment::GATEWAY_FLUTTERWAVE,
            'payment_type' => 'deposit',
            'amount' => 300,
            'currency' => 'USD',
            'status' => BookingPayment::STATUS_PENDING,
            'payer_name' => $booking->full_name,
            'payer_email' => $booking->email,
        ]);
    }

    public function test_card_option_is_hidden_when_gateway_is_disabled_by_default(): void
    {
        config(['services.payments.card_enabled' => false]);
        $booking = $this->makeBooking();

        $response = $this->get(route('booking.payment', $booking->token));

        $response->assertOk();
        $response->assertDontSee('Pay by Card');
        $response->assertDontSee('Secure Card Checkout');
        $response->assertSee('Direct Bank Transfer');
        $response->assertSee('M-Pesa');
        $response->assertSee('Tigo Pesa');
        $response->assertSee('Airtel Money');

        // The disabled gateway must not be reachable by forging the form.
        $this->post(route('booking.payment.process', $booking->token), [
            'gateway' => 'flutterwave',
            'payment_type' => 'deposit',
        ])->assertSessionHasErrors('gateway');

        $this->assertDatabaseCount('booking_payments', 0);
    }

    public function test_enabling_gateway_shows_card_option_only_with_a_valid_deposit(): void
    {
        $this->enableCardGateway();

        $valid = $this->makeBooking();
        $this->get(route('booking.payment', $valid->token))
            ->assertOk()
            ->assertSee('Pay by Card');

        $noDeposit = $this->makeBooking(['deposit_required' => 0, 'total_price' => 0]);
        $this->get(route('booking.payment', $noDeposit->token))
            ->assertOk()
            ->assertDontSee('Pay by Card');
    }

    public function test_hosted_checkout_uses_the_trusted_server_deposit_amount(): void
    {
        $this->enableCardGateway();
        $booking = $this->makeBooking();

        Http::fake([
            'https://api.flutterwave.com/v3/payments' => Http::response([
                'status' => 'success',
                'message' => 'Hosted Link',
                'data' => ['link' => self::CHECKOUT_LINK],
            ], 200),
        ]);

        // A malicious browser sends amount=1; it must be ignored entirely.
        $response = $this->post(route('booking.payment.process', $booking->token), [
            'gateway' => 'flutterwave',
            'payment_type' => 'deposit',
            'amount' => 1,
            'payer_name' => 'Jane Doe',
            'payer_email' => 'jane@example.com',
        ]);

        $response->assertRedirect(self::CHECKOUT_LINK);

        $this->assertDatabaseHas('booking_payments', [
            'booking_id' => $booking->id,
            'gateway' => 'flutterwave',
            'payment_type' => 'deposit',
            'amount' => 300,
            'currency' => 'USD',
            'status' => BookingPayment::STATUS_PENDING,
        ]);

        $payment = BookingPayment::where('booking_id', $booking->id)->firstOrFail();

        Http::assertSent(function (ClientRequest $request) use ($payment): bool {
            $data = $request->data();

            return $request->url() === 'https://api.flutterwave.com/v3/payments'
                && $request->hasHeader('Authorization', 'Bearer FLWSECK-test-secret')
                && ($data['amount'] ?? null) === 300.0
                && ($data['currency'] ?? null) === 'USD'
                && ($data['tx_ref'] ?? null) === $payment->transaction_reference
                && ($data['payment_options'] ?? null) === 'card'
                && ! array_key_exists('card_number', $data)
                && ! array_key_exists('amount_from_client', $data);
        });
    }

    public function test_webhook_with_invalid_signature_is_rejected(): void
    {
        $this->enableCardGateway();
        $booking = $this->makeBooking();
        $payment = $this->makePendingCardPayment($booking);

        $this->postJson(route('payments.webhook'), $this->webhookPayload(), [
            'verif-hash' => 'not-the-secret',
        ])->assertUnauthorized();

        $this->postJson(route('payments.webhook'), $this->webhookPayload())
            ->assertUnauthorized();

        $this->assertSame(BookingPayment::STATUS_PENDING, $payment->refresh()->status);
        $this->assertNull($payment->paid_at);
        Mail::assertNothingSent();
    }

    public function test_valid_webhook_completes_the_payment_once_and_is_idempotent(): void
    {
        $this->enableCardGateway();
        $booking = $this->makeBooking();
        $payment = $this->makePendingCardPayment($booking);

        $payload = $this->webhookPayload();
        $headers = ['verif-hash' => self::WEBHOOK_SECRET];

        $this->postJson(route('payments.webhook'), $payload, $headers)->assertOk();
        $this->postJson(route('payments.webhook'), $payload, $headers)->assertOk();
        $this->postJson(route('payments.webhook'), $payload, $headers)->assertOk();

        $payment->refresh();
        $this->assertSame(BookingPayment::STATUS_COMPLETED, $payment->status);
        $this->assertNotNull($payment->paid_at);
        $this->assertSame('TWN/FLW270177170', $payment->gateway_reference);

        // Only whitelisted, non-sensitive gateway fields are stored.
        $responseData = $payment->gateway_response;
        $this->assertSame('charge.completed', $responseData['event']);
        $this->assertArrayHasKey('id', $responseData['data']);
        $this->assertArrayNotHasKey('card', $responseData['data']);
        $this->assertArrayNotHasKey('customer', $responseData['data']);
        $this->assertArrayNotHasKey('device_fingerprint', $responseData['data']);

        $this->assertDatabaseCount('booking_payments', 1);

        $booking->refresh();
        $this->assertEquals(300, (float) $booking->deposit_paid);
        $this->assertEquals(700, (float) $booking->balance_amount);
        $this->assertSame(Booking::STATUS_DEPOSIT_PAID, $booking->status);
        $this->assertSame(Booking::PAYMENT_DEPOSIT_PAID, $booking->payment_status);

        // One payment transition means exactly one confirmation email.
        Mail::assertSent(PaymentConfirmation::class, 1);
    }

    public function test_webhook_for_a_different_amount_does_not_complete_the_payment(): void
    {
        $this->enableCardGateway();
        $booking = $this->makeBooking();
        $payment = $this->makePendingCardPayment($booking);

        $payload = $this->webhookPayload();
        $payload['data']['amount'] = 1;

        $this->postJson(route('payments.webhook'), $payload, [
            'verif-hash' => self::WEBHOOK_SECRET,
        ])->assertOk();

        $this->assertSame(BookingPayment::STATUS_PENDING, $payment->refresh()->status);
        Mail::assertNothingSent();
    }
}
