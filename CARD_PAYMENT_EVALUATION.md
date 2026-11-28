# Card Payment Evaluation — Tanzania Tour Operator

**Prepared:** 2026-11-28
**Scope:** Visa/Mastercard acceptance for a Tanzania-registered safari operator (Twina Safaris), with a conservative, disabled-by-default hosted checkout implementation.

## Research method and caveat

The `websearch` integration returned HTTP 402 (quota exhausted) for every query. Research was instead performed by fetching official provider documentation and pricing pages directly, plus DuckDuckGo HTML result pages for discovery. All figures below are as published on the access date; fees should be re-confirmed with the provider's commercial team before go-live.

## Decision

**Flutterwave hosted checkout (`POST /v3/payments`) is the primary option.** Pesapal is a credible local second option. PayPal is usable only as a secondary wallet/payment option with higher effective costs. **Stripe is not available to a Tanzania-registered merchant.**

**No live merchant credentials exist in this repository or environment.** Therefore card payments are **DISABLED BY DEFAULT** (`PAYMENT_CARD_ENABLED=false`) and the UI/endpoint refuse card traffic until the flag, provider, and keys are deliberately configured.

## Comparison

| Provider | Tanzania merchant eligibility (2026) | Settlement | Currencies | Published fees (Tanzania / relevant market) | Verification requirements | Verdict |
|---|---|---|---|---|---|---|
| **Flutterwave** | Yes. Dedicated Tanzania entity/site; footer states "Flutter Technology Limited is Registered with Bank of Tanzania"; local support contact. | Next day for local payments; international varies by region. International cards charged/settled in local currency by default. | 30+ currencies supported globally. | Local cards **4.8%**, local wallets/mobile money **2.5%**, international cards **4.8%**, excl. VAT. Bank transfer TZS 3,000; mobile money payouts TZS 500 / 1.5%. | KYB/KYC: Certificate of Incorporation, company tax certificate, certified MoA/AoA, director ID/passport, cancelled cheque or bank reference letter; business profile, physical address, verifiable website; operating licence where applicable. Test-mode only until documents are approved. | **Primary.** Hosted checkout, good local settlement, clean webhook/idempotency model. |
| **Pesapal** | Yes. Pesapal Tanzania Limited, Dar es Salaam; regulated by Bank of Tanzania. | Funds held in a trust account; settlement to a bank account **only in the country of registration**; up to **72 working hours (3 working days)** after withdrawal request. | TZS plus major international currencies; Visa, Mastercard, Amex and mobile money. | Per-transaction fee (published on request; a sample Tanzania merchant page shows a 3.5% surcharge — confirm contract rate). | Signed merchant agreement + certified incorporation docs, annual return/CR12 equivalent, bank details letter, tax PIN, board resolution, directors' ID/passport and tax PINs. API 3.0 JSON + IPN. | **Strong local alternative.** Slower, manual settlement; more onboarding paperwork. |
| **PayPal** | Tanzania is listed as a supported market/region on PayPal's current Tanzania merchant fee page. Business accounts are subject to application/approval. | Funds land in PayPal balance; withdrawal to a Tanzanian/US bank is a separate step and may incur fees (TZ withdrawals to US bank: 3.00%). No local TZ bank settlement product advertised. | 25 currencies; conversion spread applies (3.0%–4.0% for TZ conversions). | Domestic receiving (all other markets) **3.40% + fixed fee**; international receiving for TZ group **4.90% + fixed fee**; currency conversion 3.0%/4.0%; standard dispute $8; chargeback $10. Advanced Credit/Debit Card rate table lists Singapore only, not Tanzania. | Identity/business verification, bank/card linkage, case-by-case approval; merchant rate requires qualifying volume. | **Secondary only.** Higher effective cost, no local settlement, card acceptance mostly via PayPal wallet/guest checkout. |
| **Stripe** | **No.** Stripe's 2026 global availability list does not include Tanzania. Nearest options are Kenya/Ghana/Nigeria and Côte d'Ivoire via "Extended network" partners (Paystack), or a US entity through Stripe Atlas. | Not applicable to a Tanzanian entity. | Not applicable. | Not applicable. | Would require incorporation in a supported country plus cross-border banking/tax arrangements. | **Not recommended.** Avoid entity-shopping for a local tour operator. |

### Primary sources

- Flutterwave Tanzania home: https://flutterwave.com/tz/
- Flutterwave Tanzania pricing: https://flutterwave.com/tz/pricing
- Flutterwave Tanzania onboarding requirements: https://flutterwave.com/tz/support/my-account/onboarding-requirements-for-using-flutterwave-in-tanzania
- Flutterwave general requirements / KYC: https://flutterwave.com/tz/support/general/what-are-the-requirements-for-using-flutterwave
- Flutterwave hosted checkout guide: https://developer.flutterwave.com/docs/collections-inflow/flutterwave-standard
- Flutterwave hosted checkout API (`POST /v3/payments`): https://developer.flutterwave.com/api/charge/standard
- Flutterwave webhooks (signature, retries, idempotency): https://developer.flutterwave.com/docs/webhooks
- Pesapal Tanzania business FAQ (settlement, trust account): https://www.pesapal.com/tz/business/faqs
- Pesapal merchant document checklist: https://www.pesapal.com/support/business-account/what-documents-do-i-need-to-submit-with-contract
- Pesapal API 3.0 reference: https://developer.pesapal.com/how-to-integrate/e-commerce/api-30-json/api-reference
- PayPal Tanzania merchant fees (updated 28 Oct 2026): https://www.paypal.com/tz/business/paypal-business-fees
- PayPal supported currencies/countries overview: https://www.paypal.com/us/webapps/mpp/country-worldwide
- Stripe global availability: https://stripe.com/global

## Implemented design (production-safe by default)

1. **Kill switch.** `PAYMENT_CARD_ENABLED=false` and `PAYMENT_CARD_PROVIDER=flutterwave` in `config/services.php`. With the flag off: no card button, no card gateway accepted by the payment endpoint, webhook is acknowledged but ignored. Keys are read only from the environment; `.env.example` contains empty placeholders only, and no secret value is logged or stored in the repository.
2. **Hosted checkout only.** The existing payment form posts to `booking.payment.process`; selecting card sets `gateway=flutterwave`. The controller computes the amount from `Booking::calculated_deposit_required` (trusted `deposit_required` or `total_price × deposit_percentage`) minus already-completed payments. Any browser-supplied `amount` is ignored. A Flutterwave link is created with `Http::withToken(...)->connectTimeout(5)->timeout(10)->throw()` and `payment_options=card` (Visa/Mastercard). No PAN, CVV, expiry, or cardholder data enters our server.
3. **Webhook.** `POST /payments/webhook` is CSRF-exempt **per route** (Laravel 13 uses `PreventRequestForgery`, and this app has neither `app/Http/Middleware/VerifyCsrfToken.php` nor a registered `routes/api.php`; a route-level exception keeps the required `/payments/webhook` path). Authenticity uses `hash_equals()` on the `verif-hash` header against `FLW_WEBHOOK_SECRET` (a SHA-256 digest form is also accepted for dashboard configurations where the hash is derived). Non-`charge.completed` / non-successful events are ignored; failed attempts are left pending so a later success with the same `tx_ref` can settle.
4. **Idempotency.** The payment row is locked `FOR UPDATE` by `transaction_reference` (the `tx_ref`). Only a pending card payment whose amount and currency match the signed payload transitions to `completed`. Already-completed duplicates are acknowledged with `200` and no side effects. A unique index on `gateway_reference` backs this at the database layer. `gateway_response` stores only a whitelist of non-sensitive fields — card, customer, IP and device-fingerprint data are discarded.
5. **One confirmation.** Booking totals/status are updated inside the same transaction; the `PaymentConfirmation` email and admin notification are sent only after a real transition. Mail failures are logged but never block payment processing.
6. **Fail closed.** Missing keys, unknown `tx_ref`, mismatched amount/currency, or processing errors leave the payment pending and never confirm a booking. Processing errors return 500 so Flutterwave retries.

### File changes

- `app/Http/Controllers/Public/PaymentController.php` — card visibility, hosted checkout, webhook verification/settlement.
- `app/Models/BookingPayment.php` — card gateway constant, state helpers, sanitised gateway-response whitelist.
- `resources/views/public/booking/payment.blade.php` — conditional Visa/Mastercard option; manual methods unchanged.
- `config/services.php` — `payments` section only.
- `.env.example` — empty placeholders only.
- `routes/web.php` — webhook route only.
- `database/migrations/2026_11_28_000000_add_card_payment_idempotency_indexes.php` — new indexes.
- `tests/Feature/CardPaymentRemediationTest.php` — hermetic tests with `Http::preventStrayRequests()`; no real network calls.
- This document.

## Go-live checklist / blockers

- [ ] **Blocker:** no merchant account and no live keys. Complete Flutterwave Tanzania KYB (documents above), sign the merchant agreement, configure the webhook URL and secret hash in the dashboard.
- [ ] Verify the live webhook sends `verif-hash` and record whether the dashboard value is the raw secret or a SHA-256 digest; align `FLW_WEBHOOK_SECRET` accordingly.
- [ ] Confirm the merchant currency (`USD` vs `TZS`) and the 4.8% card fee + VAT with Flutterwave Tanzania before setting booking currency/pricing.
- [ ] Enable webhook retries in the dashboard and add a reconciliation job (poll `GET /v3/transactions/verify_by_reference` for pending card payments) — recommended by Flutterwave but intentionally not called from the webhook request path.
- [ ] Enable HTTPS/HSTS and ensure `redirect_url` uses the canonical production domain.
- [ ] Add card payments to the public refund/cancellation policy and staff training; chargebacks are not handled by this code.
- [ ] Only then set `PAYMENT_CARD_ENABLED=true`, `PAYMENT_CARD_PROVIDER=flutterwave`, and inject `FLW_PUBLIC_KEY` / `FLW_SECRET_KEY` / `FLW_WEBHOOK_SECRET` from the production secret store. Clear config cache after deployment.
