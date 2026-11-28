<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Mail\PaymentConfirmation;
use App\Models\AdminNotification;
use App\Models\Booking;
use App\Models\BookingPayment;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class PaymentController extends Controller
{
    private const MANUAL_GATEWAYS = ['bank_transfer', 'mpesa', 'tigopesa', 'airtelmoney'];

    private const CHECKOUT_TIMEOUT_SECONDS = 10;

    public function show($token)
    {
        $booking = Booking::where('token', $token)
            ->with(['tour', 'safari', 'payments' => fn ($q) => $q->latest()])
            ->firstOrFail();

        // Bank details from settings
        $bankDetails = [
            'bank_name' => Setting::get('bank_name', 'CRDB Bank Plc / NMB Bank'),
            'account_name' => Setting::get('bank_account_name', 'Twina Safaris Limited'),
            'account_number' => Setting::get('bank_account_number', '0150999888777'),
            'swift_code' => Setting::get('bank_swift_code', 'CORUTZTZ'),
            'branch' => Setting::get('bank_branch', 'Moshi Branch, Tanzania'),
        ];

        $mobileMoney = [
            'mpesa' => Setting::get('mpesa_number', '+255 795 482 197'),
            'tigopesa' => Setting::get('tigopesa_number', '+255 795 482 197'),
            'airtelmoney' => Setting::get('airtelmoney_number', '+255 795 482 197'),
        ];

        // A card option is only offered when the gateway is explicitly enabled
        // AND this booking has a real, server-computed deposit to collect.
        $cardPaymentsEnabled = $this->cardPaymentsEnabled()
            && (float) $booking->calculated_deposit_required > 0
            && ! in_array($booking->status, [Booking::STATUS_CANCELLED, Booking::STATUS_COMPLETED], true);

        return response()
            ->view('public.booking.payment', compact('booking', 'bankDetails', 'mobileMoney', 'cardPaymentsEnabled'))
            ->header('X-Robots-Tag', 'noindex, nofollow, noarchive, nosnippet');
    }

    public function processPayment(Request $request, $token)
    {
        $booking = Booking::where('token', $token)->firstOrFail();

        // The card gateway is never accepted unless its kill switch is on.
        $gateways = self::MANUAL_GATEWAYS;
        if ($this->cardPaymentsEnabled()) {
            $gateways[] = BookingPayment::GATEWAY_FLUTTERWAVE;
        }

        $validated = $request->validate([
            'gateway' => 'required|in:'.implode(',', $gateways),
            'payment_type' => 'required|in:deposit,balance,full',
            'payer_name' => 'nullable|string|max:255',
            'payer_email' => 'nullable|email|max:255',
            'transaction_notes' => 'nullable|string|max:1000',
        ]);

        if (in_array($booking->status, [Booking::STATUS_CANCELLED, Booking::STATUS_COMPLETED], true)) {
            return back()->with('error', 'This booking can no longer receive payments.');
        }

        // Amounts are always calculated on the server. Never trust a hidden
        // "amount" field from the browser.
        $totalPrice = (float) $booking->total_price;
        $paidTotal = (float) $booking->payments()
            ->where('status', BookingPayment::STATUS_COMPLETED)
            ->sum('amount');

        $amountDue = match ($validated['payment_type']) {
            'deposit' => max(0, (float) $booking->calculated_deposit_required - $paidTotal),
            'full', 'balance' => max(0, $totalPrice - $paidTotal),
        };

        if ($amountDue <= 0) {
            return back()->with('info', 'This booking is already fully paid. No further payment is required.');
        }

        if ($validated['gateway'] === BookingPayment::GATEWAY_FLUTTERWAVE) {
            return $this->startCardCheckout($booking, $validated, $amountDue);
        }

        // Avoid duplicate pending submissions from repeated clicks.
        $pendingExists = $booking->payments()
            ->where('status', BookingPayment::STATUS_PENDING)
            ->exists();

        if ($pendingExists) {
            return back()->with('info', 'A payment is already awaiting verification. Our team will confirm it shortly.');
        }

        $payment = BookingPayment::create([
            'booking_id' => $booking->id,
            'gateway' => $validated['gateway'],
            'payment_type' => $validated['payment_type'],
            'amount' => $amountDue,
            'currency' => $booking->currency ?? 'USD',
            'status' => BookingPayment::STATUS_PENDING,
            'payer_name' => $validated['payer_name'] ?? $booking->full_name,
            'payer_email' => $validated['payer_email'] ?? $booking->email,
            'notes' => 'Manual payment submitted by customer. Awaiting admin verification. Note: '
                .($validated['transaction_notes'] ?? 'N/A'),
        ]);

        try {
            AdminNotification::create([
                'type' => 'payment_submitted',
                'title' => 'Payment Submitted: '.$booking->booking_reference,
                'message' => "Customer {$booking->full_name} submitted a {$payment->gateway} payment of "
                    .$booking->currency_symbol.number_format($amountDue, 2)
                    ." for booking {$booking->booking_reference}.",
                'link' => route('admin.bookings.show', $booking),
                'is_read' => false,
            ]);
        } catch (Throwable $e) {
            Log::error('Failed creating payment admin notification: '.$e->getMessage());
        }

        return redirect()->route('booking.status', $booking->token)
            ->with('success', 'Your payment submission has been received! Our team will verify the transaction and update your booking status.');
    }

    /**
     * Create a Flutterwave hosted checkout link. The customer never enters
     * card details on our site and no card data is ever persisted here.
     */
    private function startCardCheckout(Booking $booking, array $validated, float $amountDue)
    {
        if ((float) $booking->calculated_deposit_required <= 0) {
            return back()->with('info', 'This booking does not have a deposit due. No card payment is required.');
        }

        $secretKey = (string) config('services.payments.flutterwave.secret_key');
        $webhookSecret = (string) config('services.payments.flutterwave.webhook_secret');

        if ($secretKey === '' || $webhookSecret === '') {
            Log::error('Card checkout attempted without gateway credentials', ['booking_id' => $booking->id]);

            return back()->with('error', 'Secure card payment is not configured. Please use a manual payment method.');
        }

        $pendingCardPayment = $booking->payments()
            ->where('gateway', BookingPayment::GATEWAY_FLUTTERWAVE)
            ->where('status', BookingPayment::STATUS_PENDING)
            ->exists();

        if ($pendingCardPayment) {
            return back()->with('info', 'A secure card payment is already in progress. Please complete it or contact us before starting another.');
        }

        $currency = strtoupper($booking->currency ?? 'USD');
        if (! in_array($currency, ['USD', 'EUR', 'GBP', 'TZS', 'KES', 'UGX'], true)) {
            $currency = 'USD';
        }

        $payment = BookingPayment::create([
            'booking_id' => $booking->id,
            'gateway' => BookingPayment::GATEWAY_FLUTTERWAVE,
            'payment_type' => $validated['payment_type'],
            'amount' => $amountDue,
            'currency' => $currency,
            'status' => BookingPayment::STATUS_PENDING,
            'payer_name' => $validated['payer_name'] ?? $booking->full_name,
            'payer_email' => $validated['payer_email'] ?? $booking->email,
            'notes' => 'Hosted card checkout initiated. Awaiting signed webhook confirmation.',
        ]);

        // transaction_reference is generated server-side and is the tx_ref we
        // give to the gateway. It is the idempotency key for the webhook.
        $txRef = $payment->transaction_reference;

        try {
            $response = Http::withToken($secretKey)
                ->acceptJson()
                ->connectTimeout(5)
                ->timeout(self::CHECKOUT_TIMEOUT_SECONDS)
                ->throw()
                ->post(rtrim((string) config('services.payments.flutterwave.api_url'), '/').'/payments', [
                    'tx_ref' => $txRef,
                    'amount' => round($amountDue, 2),
                    'currency' => $currency,
                    'redirect_url' => route('booking.status', $booking->token),
                    'payment_options' => 'card',
                    'customer' => [
                        'email' => $payment->payer_email ?: $booking->email,
                        'name' => $payment->payer_name ?: $booking->full_name,
                    ],
                    'customizations' => [
                        'title' => 'Twina Safaris - '.$booking->booking_reference,
                    ],
                    'meta' => [
                        'booking_reference' => $booking->booking_reference,
                        'payment_id' => $payment->id,
                        'payment_type' => $validated['payment_type'],
                    ],
                ]);

            $payload = $response->json();
            $link = is_array($payload) ? ($payload['data']['link'] ?? null) : null;

            if (! is_string($link) || ! str_starts_with($link, 'https://')) {
                throw new \RuntimeException('Gateway did not return a valid hosted checkout URL.');
            }

            $payment->update([
                'gateway_response' => [
                    'checkout' => [
                        'status' => (string) ($payload['status'] ?? ''),
                        'message' => (string) ($payload['message'] ?? ''),
                    ],
                ],
            ]);

            return redirect()->away($link);
        } catch (Throwable $e) {
            // Never log the Authorization header or secret key.
            Log::error('Flutterwave hosted checkout failed', [
                'booking_id' => $booking->id,
                'payment_id' => $payment->id,
                'error' => $e->getMessage(),
            ]);

            $payment->update([
                'status' => BookingPayment::STATUS_FAILED,
                'notes' => 'Hosted checkout could not be created. Customer can retry.',
            ]);

            return back()->with('error', 'We could not start secure card payment. Please try again or use a manual method.');
        }
    }

    /**
     * Public webhook: CSRF is exempted at the route level; authenticity is
     * established with the shared FLW_WEBHOOK_SECRET (verif-hash header).
     */
    public function webhook(Request $request)
    {
        // Do not process gateway data while the kill switch is off.
        if (! $this->cardPaymentsEnabled()) {
            return response('', 200);
        }

        $webhookSecret = (string) config('services.payments.flutterwave.webhook_secret');

        if ($webhookSecret === '' || ! $this->webhookSignatureIsValid($request, $webhookSecret)) {
            Log::warning('Rejected unsigned/invalid Flutterwave webhook');

            return response('Unauthorized', 401);
        }

        $payload = $request->json()->all();
        $event = is_array($payload) ? (string) ($payload['event'] ?? '') : '';
        $data = is_array($payload) ? ($payload['data'] ?? null) : null;

        if ($event !== 'charge.completed' || ! is_array($data)) {
            return response('', 200);
        }

        // Failed attempts are deliberately left pending so a later successful
        // attempt with the same tx_ref can still be confirmed.
        if (strtolower((string) ($data['status'] ?? '')) !== 'successful') {
            return response('', 200);
        }

        $txRef = (string) ($data['tx_ref'] ?? '');
        if ($txRef === '') {
            return response('', 200);
        }

        $bookingToNotify = null;

        try {
            DB::transaction(function () use ($data, $event, $payload, $txRef, &$bookingToNotify) {
                $payment = BookingPayment::where('transaction_reference', $txRef)
                    ->lockForUpdate()
                    ->first();

                // Unknown, non-card, or already-settled payments are ignored.
                // This is what makes webhook retries and duplicates harmless.
                if (! $payment || ! $payment->isCardPayment() || ! $payment->isPending()) {
                    return;
                }

                $amount = round((float) ($data['amount'] ?? 0), 2);
                if (abs($amount - (float) $payment->amount) > 0.01) {
                    Log::warning('Flutterwave webhook amount mismatch', ['payment_id' => $payment->id]);

                    return;
                }

                $currency = strtoupper((string) ($data['currency'] ?? ''));
                if ($currency !== '' && $currency !== strtoupper((string) $payment->currency)) {
                    Log::warning('Flutterwave webhook currency mismatch', ['payment_id' => $payment->id]);

                    return;
                }

                $gatewayReference = (string) ($data['flw_ref'] ?? $data['id'] ?? '');

                $payment->update([
                    'status' => BookingPayment::STATUS_COMPLETED,
                    'gateway_reference' => $gatewayReference !== '' ? $gatewayReference : null,
                    'gateway_response' => BookingPayment::sanitiseGatewayResponse($payload, $event),
                    'paid_at' => now(),
                    'notes' => 'Card payment confirmed by signed Flutterwave webhook.',
                ]);

                /** @var Booking $booking */
                $booking = Booking::whereKey($payment->booking_id)->lockForUpdate()->firstOrFail();

                $totalPaid = (float) $booking->payments()
                    ->where('status', BookingPayment::STATUS_COMPLETED)
                    ->sum('amount');

                $booking->deposit_paid = $totalPaid;
                $booking->balance_amount = max(0, (float) $booking->total_price - $totalPaid);

                if (! in_array($booking->status, [Booking::STATUS_CANCELLED, Booking::STATUS_COMPLETED], true)) {
                    if ($booking->balance_amount <= 0) {
                        $booking->payment_status = Booking::PAYMENT_FULLY_PAID;
                        $booking->status = Booking::STATUS_CONFIRMED;
                        $booking->confirmed_at = $booking->confirmed_at ?? now();
                    } else {
                        $booking->payment_status = Booking::PAYMENT_DEPOSIT_PAID;

                        if ($totalPaid >= $booking->calculated_deposit_required
                            && in_array($booking->status, [Booking::STATUS_PENDING, Booking::STATUS_APPROVED], true)) {
                            $booking->status = Booking::STATUS_DEPOSIT_PAID;
                        }
                    }
                }

                $booking->save();
                $bookingToNotify = $booking;
            });
        } catch (Throwable $e) {
            Log::error('Flutterwave webhook processing failed', ['error' => $e->getMessage()]);

            // A 5xx tells Flutterwave to retry; a 200 would lose the payment.
            return response('Webhook processing failed', 500);
        }

        // Side effects happen only once, after the payment has been committed.
        if ($bookingToNotify) {
            try {
                Mail::to($bookingToNotify->email)->send(new PaymentConfirmation($bookingToNotify));
            } catch (Throwable $e) {
                Log::error('Failed sending card payment confirmation: '.$e->getMessage());
            }

            try {
                AdminNotification::create([
                    'type' => 'payment_received',
                    'title' => 'Card Payment Received: '.$bookingToNotify->booking_reference,
                    'message' => 'A hosted card payment was confirmed by Flutterwave for booking '
                        .$bookingToNotify->booking_reference.'.',
                    'link' => route('admin.bookings.show', $bookingToNotify),
                    'is_read' => false,
                ]);
            } catch (Throwable $e) {
                Log::error('Failed creating card payment admin notification: '.$e->getMessage());
            }
        }

        // Flutterwave requires a 200 with no redirect.
        return response('', 200);
    }

    private function cardPaymentsEnabled(): bool
    {
        $enabled = filter_var(config('services.payments.card_enabled', false), FILTER_VALIDATE_BOOLEAN);

        return $enabled && config('services.payments.provider') === 'flutterwave';
    }

    /**
     * Flutterwave v3 sends the configured secret hash in the `verif-hash`
     * header. We also accept a SHA-256 digest of the configured value for
     * deployments where the dashboard hash is derived from the env secret.
     */
    private function webhookSignatureIsValid(Request $request, string $secret): bool
    {
        $provided = (string) ($request->header('verif-hash') ?? $request->header('X-FLW-Signature') ?? '');

        if ($provided === '') {
            return false;
        }

        return hash_equals($secret, $provided)
            || hash_equals(hash('sha256', $secret), $provided);
    }
}
