<?php

namespace App\Livewire\Pages;

use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class ProductDetail extends Component
{
    public array $product = [];
    public array $relatedProducts = [];

    public function mount(string $slug): void
    {
        $productModel = Product::query()
            ->where('slug', $slug)
            ->where('is_active', 1)
            ->with([
                'category',
                'images' => fn($q) => $q->orderBy('order'),
                'features' => fn($q) => $q->orderBy('order'),
                'specs' => fn($q) => $q->orderBy('order'),
                'applicationAreas' => fn($q) => $q->orderBy('order'),
            ])
            ->firstOrFail();

        $this->product = $this->formatProduct($productModel);
        $this->relatedProducts = $this->getRelatedProducts($productModel);
    }

    protected function formatProduct(Product $p): array
    {
        $locale = app()->getLocale();

        // Gallery images
        $gallery = $p->images->map(fn($img) => Storage::disk('public')->url($img->path))->toArray();

        // Features
        $fallback = 'tr';

        $features = $p->features
            ->map(function ($f) use ($locale, $fallback) {
                $raw = $f->text ?? null; // <-- doğru alan

                if (is_array($raw)) {
                    return $raw[$locale] ?? $raw[$fallback] ?? '';
                }

                return (string) ($raw ?? '');
            })
            ->filter(fn ($v) => filled(trim($v)))
            ->values()
            ->all();

        // Specifications
        $specs = $p->specs->mapWithKeys(fn($s) => [
            $s->trans('label') ?? '' => $s->trans('value') ?? ''
        ])->toArray();

        // Application Areas
        $applications = $p->applicationAreas->map(fn($a) => $a->trans('title') ?? '')->filter()->toArray();

        return [
            'id' => $p->id,
            'slug' => $p->slug,
            'name' => $p->trans('title') ?? '',
            'short_description' => $p->trans('subtitle') ?? '',
            'long_description' => $p->trans('description') ?? '',
            'image' => $gallery[0] ?? null,
            'gallery' => $gallery,
            'features' => $features,
            'specifications' => $specs,
            'applications' => $applications,
            'category_slug' => $p->category?->slug,
            'category_name' => $p->category?->trans('title') ?? '',
        ];
    }

    protected function getRelatedProducts(Product $currentProduct): array
    {
        if (!$currentProduct->category_id) {
            return [];
        }

        return Product::query()
            ->where('category_id', $currentProduct->category_id)
            ->where('id', '!=', $currentProduct->id)
            ->where('is_active', 1)
            ->with(['coverImage', 'images'])
            ->orderByDesc('is_featured')
            ->orderBy('order')
            ->limit(3)
            ->get()
            ->map(fn(Product $p) => [
                'id' => $p->id,
                'slug' => $p->slug,
                'name' => $p->trans('title') ?? '',
                'short_description' => $p->trans('subtitle') ?? '',
                'image' => $p->cover_image_url,
            ])
            ->toArray();
    }

    public function getTitle(): string
    {
        return ($this->product['name'] ?? 'Ürün') . ' - YK Makina';
    }

    public function render()
    {
        return view('livewire.pages.product-detail')
            ->title($this->getTitle());
    }
}
