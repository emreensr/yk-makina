<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $fillable = [
        'question',
        'answer',
        'order',
        'is_active',
    ];

    protected $casts = [
        'question' => 'array',
        'answer' => 'array',
        'order' => 'integer',
        'is_active' => 'boolean',
    ];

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
