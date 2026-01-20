<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'title', 'slug', 'subtitle', 'description',
        'is_featured', 'order', 'is_active',
    ];

    protected $casts = [
        'title' => 'array',
        'subtitle' => 'array',
        'description' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('order');
    }

    public function features(): HasMany
    {
        return $this->hasMany(ProductFeature::class)->orderBy('order');
    }

    public function specs(): HasMany
    {
        return $this->hasMany(ProductSpec::class)->orderBy('order');
    }

    public function applicationAreas(): HasMany
    {
        return $this->hasMany(ProductApplicationArea::class)->orderBy('order');
    }

    public function coverImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)->where('is_cover', true);
    }

    public function getCoverImageUrlAttribute(): ?string
    {
        $path = $this->coverImage?->path ?: $this->images->first()?->path;

        return $path ? Storage::disk('public')->url($path) : null;
    }

    public function getTranslation(string $field, ?string $locale = null, ?string $fallback = 'tr'): ?string
    {
        $locale = $locale ?? app()->getLocale();
        $value = $this->{$field};

        if (!is_array($value)) {
            return $value;
        }

        return $value[$locale] ?? $value[$fallback] ?? null;
    }

    /**
     * Tüm çok dilli alanlar için kolay erişim
     */
    public function trans(string $field, ?string $locale = null): ?string
    {
        return $this->getTranslation($field, $locale);
    }
}
