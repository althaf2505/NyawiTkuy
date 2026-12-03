<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'exporter_id',
        'category_id',
        'name',
        'slug',
        'sku',
        'description',
        'specifications',
        'image',
        'origin_country',
        'price',
        'currency',
        'price_unit',
        'moq',
        'production_capacity',
        'packaging',
        'target_countries',
        'verification_status',
        'rejection_reason',
        'verified_by',
        'verified_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'specifications' => 'array',
            'price' => 'decimal:2',
            'moq' => 'decimal:2',
            'production_capacity' => 'decimal:2',
            'verified_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Product $product): void {
            if (blank($product->slug)) {
                $base = Str::slug($product->name) ?: 'product';
                $slug = $base;
                $suffix = 1;
                while (static::withTrashed()->where('slug', $slug)->exists()) {
                    $slug = $base.'-'.$suffix++;
                }
                $product->slug = $slug;
            }
        });
    }

    public function exporter(): BelongsTo
    {
        return $this->belongsTo(Business::class, 'exporter_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class, 'product_id');
    }

    public function inquiries(): HasMany
    {
        return $this->hasMany(Inquiry::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Publicly visible catalog scope:
<<<<<<< HEAD
<<<<<<< HEAD
     * Exporter business must be approved, and product must be approved & active.
=======
     * Exporter user & business must be approved, category active, and product approved & active.
>>>>>>> 5b37df9 (Perbaikan)
=======
     * Exporter user & business must be approved, category active, and product approved & active.
>>>>>>> e97a005 (update penampilan)
     */
    public function scopeCatalogVisible(Builder $query): Builder
    {
        return $query->where('verification_status', 'approved')
            ->where('status', 'approved')
<<<<<<< HEAD
<<<<<<< HEAD
            ->whereHas('exporter', fn (Builder $q) => $q->where('verification_status', 'approved'));
=======
=======
>>>>>>> e97a005 (update penampilan)
            ->whereHas('category', fn (Builder $q) => $q->where('is_active', true))
            ->whereHas('exporter', fn (Builder $q) => $q
                ->where('verification_status', 'approved')
                ->whereHas('user', fn (Builder $uq) => $uq->where('status', 'approved')));
<<<<<<< HEAD
>>>>>>> 5b37df9 (Perbaikan)
=======
>>>>>>> e97a005 (update penampilan)
    }

    public function isCatalogVisible(): bool
    {
        return $this->verification_status === 'approved'
            && $this->status === 'approved'
<<<<<<< HEAD
<<<<<<< HEAD
=======
            && $this->category !== null
            && $this->category->is_active
>>>>>>> 5b37df9 (Perbaikan)
=======
            && $this->category !== null
            && $this->category->is_active
>>>>>>> e97a005 (update penampilan)
            && $this->exporter !== null
            && $this->exporter->isApproved();
    }

    public function getFormattedPriceAttribute(): string
    {
        return $this->currency.' '.number_format((float) $this->price, 2);
    }

    public function getImageUrlAttribute(): string
    {
        if (! $this->image) {
            return asset('images/products/crude-palm-oil.jpg');
        }

        if (str_starts_with($this->image, 'http')) {
            return $this->image;
        }

        if (str_starts_with($this->image, 'images/')) {
            return asset($this->image);
        }

        return asset('storage/'.$this->image);
    }
}
