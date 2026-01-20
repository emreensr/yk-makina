<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'title', 'slug', 'summary', 'image', 'highlights', 'order', 'is_active',
    ];

    protected $casts = [
        'title' => 'array',
        'summary' => 'array',
        'highlights' => 'array',
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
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
