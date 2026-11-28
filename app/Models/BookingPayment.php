<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class BookingPayment extends Model
{
    use HasFactory;

    const STATUS_PENDING = 'pending';

    const STATUS_COMPLETED = 'completed';

    const STATUS_FAILED = 'failed';

    const STATUS_REFUNDED = 'refunded';

    public const GATEWAY_FLUTTERWAVE = 'flutterwave';

    /**
     * Fields from a gateway payload that are safe to persist. Card details,
     * customer PII, IPs and device fingerprints are deliberately excluded.
     */
    private const SAFE_GATEWAY_RESPONSE_KEYS = [
        'id',
        'tx_ref',
        'flw_ref',
        'amount',
        'currency',
        'status',
        'payment_type',
        'created_at',
        'processor_response',
    ];

    protected $fillable = [
        'booking_id',
        'transaction_reference',
        'gateway',
        'payment_type',
        'amount',
        'currency',
        'status',
        'payer_name',
        'payer_email',
        'gateway_reference',
        'gateway_response',
        'notes',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'gateway_response' => 'array',
            'paid_at' => 'datetime',
        ];
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($payment) {
            if (empty($payment->transaction_reference)) {
                $payment->transaction_reference = 'TXN-'.strtoupper(Str::random(10));
            }
        });
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    public function isCardPayment(): bool
    {
        return $this->gateway === self::GATEWAY_FLUTTERWAVE;
    }

    /**
     * Keep only non-sensitive gateway fields for audit/debugging. Never store
     * raw card data or the full webhook body.
     */
    public static function sanitiseGatewayResponse(array $payload, string $event = ''): array
    {
        $data = is_array($payload['data'] ?? null) ? $payload['data'] : [];

        $safe = [];
        foreach (self::SAFE_GATEWAY_RESPONSE_KEYS as $key) {
            if (array_key_exists($key, $data) && ! is_array($data[$key])) {
                $safe[$key] = is_scalar($data[$key]) ? (string) $data[$key] : null;
            }
        }

        return [
            'event' => $event !== '' ? $event : (string) ($payload['event'] ?? ''),
            'data' => $safe,
        ];
    }
}
