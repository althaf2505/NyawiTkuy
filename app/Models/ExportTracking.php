<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExportTracking extends Model
{
    protected $fillable = [
        'order_id',
        'updated_by',
        'status',
        'location',
        'carrier',
        'tracking_reference',
        'estimated_arrival',
        'description',
        'tracking_date',
    ];

    protected function casts(): array
    {
        return [
            'estimated_arrival' => 'date',
            'tracking_date' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
