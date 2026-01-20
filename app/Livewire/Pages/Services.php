<?php

namespace App\Livewire\Pages;

use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Hizmetlerimiz - YK Makina')]
class Services extends Component
{
    public array $services = [];

    public function mount(): void
    {
        $locale = app()->getLocale();
        $fallback = 'tr';

        $records = Category::query()
            ->where('is_active', true)
            ->orderBy('order')
            ->get();

        $this->services = $records->map(function (Category $c) use ($locale, $fallback) {
            // highlights: [{tr:"...", en:"..."}, ...]
            $features = collect($c->highlights ?? [])
                ->map(function ($item) use ($locale, $fallback) {
                    if (is_array($item)) {
                        return $item[$locale] ?? $item[$fallback] ?? data_get($item, 'tr') ?? null;
                    }
                    return null;
                })
                ->filter()
                ->values()
                ->all();

            return [
                'id' => $c->id, // badge numarası için istersen loop index de kullanabilirsin
                'slug' => $c->slug,
                'title' => method_exists($c, 'trans') ? ($c->trans('title') ?? '') : (data_get($c->title, $locale) ?? data_get($c->title, $fallback) ?? ''),
                'description' => method_exists($c, 'trans') ? ($c->trans('summary') ?? '') : (data_get($c->summary, $locale) ?? data_get($c->summary, $fallback) ?? ''),
                'image' => $c->image ? Storage::disk('public')->url($c->image) : null,
                'features' => $features,
            ];
        })->values()->all();
    }

    public function render()
    {
        return view('livewire.pages.services');
    }
}
