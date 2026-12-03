<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'invoice_number',
        'inquiry_id',
        'negotiation_id',
        'buyer_id',
        'exporter_id',
        'product_id',
        'quantity',
        'unit',
        'agreed_price',
        'total_price',
        'currency',
        'trade_terms',
        'payment_terms',
        'destination_country',
        'destination_port',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'agreed_price' => 'decimal:2',
            'total_price' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Order $order): void {
            $suffix = strtoupper(substr(uniqid(), -5));
            if (blank($order->order_number)) {
                $order->order_number = 'ORD-'.now()->format('Ymd').'-'.$suffix;
            }
            if (blank($order->invoice_number)) {
                $order->invoice_number = 'INV-'.now()->format('Ymd').'-'.$suffix;
            }
        });
    }

    public function inquiry(): BelongsTo
    {
        return $this->belongsTo(Inquiry::class);
    }

    public function negotiation(): BelongsTo
    {
        return $this->belongsTo(Negotiation::class);
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function exporter(): BelongsTo
    {
        return $this->belongsTo(Business::class, 'exporter_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(OrderDocument::class)->latest();
    }

    public function trackings(): HasMany
    {
        return $this->hasMany(ExportTracking::class)->orderByDesc('tracking_date')->orderByDesc('id');
    }

    public function latestTracking(): HasOne
    {
        return $this->hasOne(ExportTracking::class)->latestOfMany('tracking_date');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class)->latest();
    }

    public function verifiedPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->where('payment_status', 'verified');
    }

    public function canUploadPayment(): bool
    {
        if ($this->status !== 'pending_payment') {
            return false;
        }

        return ! $this->payments()
            ->whereIn('payment_status', ['waiting_verification', 'verified'])
            ->exists();
    }

    public function canBeProcessedByExporter(): bool
    {
        return in_array($this->status, ['processing', 'shipped'], true)
            && $this->verifiedPayment()->exists();
    }
}
