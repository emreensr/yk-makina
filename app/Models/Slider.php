<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Slider extends Model
{
    protected $fillable = [
        'badge',
        'title',
        'subtitle',
        'button_text',
        'button_url',
        'image',
        'order',
        'is_active',
    ];

    protected $casts = [
        'badge' => 'array',
        'title' => 'array',
        'subtitle' => 'array',
        'button_text' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Aktif sliderları sıralı getir
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('order');
    }

    /**
     * Image URL accessor
     */
    public function getImageUrlAttribute(): string
    {
        return asset('storage/' . $this->image);
    }

    /**
     * Belirli bir dilde çevirisini getir, yoksa fallback
     */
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
