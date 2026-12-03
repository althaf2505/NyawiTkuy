<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Business extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'business_name',
        'slug',
        'address',
        'country',
        'business_type',
        'legal_number',
        'business_email',
        'business_phone',
        'website',
        'description',
        'logo',
        'verification_status',
        'rejection_reason',
        'verified_by',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'verified_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Business $business): void {
            if (blank($business->slug)) {
                $base = Str::slug($business->business_name) ?: 'exporter';
                $slug = $base;
                $suffix = 1;
                while (static::withTrashed()->where('slug', $slug)->exists()) {
                    $slug = $base.'-'.$suffix++;
                }
                $business->slug = $slug;
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'exporter_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class, 'business_id');
    }

    public function inquiries(): HasMany
    {
        return $this->hasMany(Inquiry::class, 'exporter_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'exporter_id');
    }

    public function scopeApproved(Builder $query): Builder
    {
<<<<<<< HEAD
<<<<<<< HEAD
        return $query->where('verification_status', 'approved');
=======
        return $query->where('verification_status', 'approved')
            ->whereHas('user', fn (Builder $q) => $q->where('status', 'approved'));
>>>>>>> 5b37df9 (Perbaikan)
=======
        return $query->where('verification_status', 'approved')
            ->whereHas('user', fn (Builder $q) => $q->where('status', 'approved'));
>>>>>>> e97a005 (update penampilan)
    }

    public function isApproved(): bool
    {
<<<<<<< HEAD
<<<<<<< HEAD
        return $this->verification_status === 'approved';
=======
        return $this->verification_status === 'approved'
            && $this->user !== null
            && $this->user->status === 'approved';
>>>>>>> 5b37df9 (Perbaikan)
=======
        return $this->verification_status === 'approved'
            && $this->user !== null
            && $this->user->status === 'approved';
>>>>>>> e97a005 (update penampilan)
    }

    public function getLogoUrlAttribute(): ?string
    {
        if (! $this->logo) {
            return null;
        }

        if (str_starts_with($this->logo, 'http')) {
            return $this->logo;
        }

        return asset('storage/'.$this->logo);
    }
}
