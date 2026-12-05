<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Guarded([])]
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'base_price' => 'integer',
            'sell_unit_qty' => 'float',
            'sell_rounding' => 'float',
            'moq' => 'float',
            'weight_kg' => 'float',
            'min_stock' => 'float',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function baseUnit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'base_unit_id');
    }

    public function sellUnit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'sell_unit_id');
    }

    public function productSpecs(): HasMany
    {
        return $this->hasMany(ProductSpec::class);
    }

    public function specs(): HasMany
    {
        return $this->productSpecs();
    }

    public function priceTiers(): HasMany
    {
        return $this->hasMany(PriceTier::class);
    }

    public function stocks(): HasMany
    {
        return $this->hasMany(Stock::class);
    }

    public function certifications(): BelongsToMany
    {
        return $this->belongsToMany(Certification::class, 'product_certifications');
    }

    public function inquiryItems(): HasMany
    {
        return $this->hasMany(InquiryItem::class);
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    public function imageUrl(): ?string
    {
        return $this->image_path ? Storage::url($this->image_path) : $this->image;
    }

    public function badgeToneClasses(): string
    {
        return match ($this->badge_tone) {
            'success' => 'bg-tertiary-container text-on-tertiary-container',
            'info' => 'bg-tertiary-fixed text-on-tertiary-fixed',
            'primary' => 'bg-primary-fixed text-on-primary-fixed',
            'promo' => 'bg-secondary-container text-on-secondary-container',
            default => 'bg-surface-container-highest text-on-surface-variant',
        };
    }
}
