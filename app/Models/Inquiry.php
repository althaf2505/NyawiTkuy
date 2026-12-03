<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Inquiry extends Model
{
    protected $fillable = [
        'inquiry_number',
        'buyer_id',
        'exporter_id',
        'product_id',
        'quantity',
        'unit',
        'destination_country',
        'destination_port',
        'message',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Inquiry $inquiry): void {
            if (blank($inquiry->inquiry_number)) {
                $inquiry->inquiry_number = 'INQ-'.now()->format('Ymd').'-'.strtoupper(substr(uniqid(), -5));
            }
        });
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

    public function negotiations(): HasMany
    {
        return $this->hasMany(Negotiation::class)->orderBy('version');
    }

    public function latestNegotiation(): HasOne
    {
        return $this->hasOne(Negotiation::class)->latestOfMany('version');
    }

    public function order(): HasOne
    {
        return $this->hasOne(Order::class);
    }

    public function isOpenForOffer(): bool
    {
        return in_array($this->status, ['pending', 'responded', 'negotiating'], true)
            && ! $this->order()->exists();
    }
}
