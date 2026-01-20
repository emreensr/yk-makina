<?php

namespace App\Livewire\Pages;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Ürünler - YK Makina')]
class Products extends Component
{
    public ?Category $categoryModel = null;

    public array $categories = [];

    public function mount(?Category $category = null): void
    {
        $this->categoryModel = $category;

        $cats = Category::query()
            ->where('is_active', 1)
            ->orderBy('order')
            ->get();

        $this->categories = $cats->mapWithKeys(function (Category $c) {
            $count = Product::query()
                ->where('category_id', $c->id)
                ->where('is_active', 1)
                ->count();

            return [
                $c->slug => [
                    'id' => $c->id,
                    'slug' => $c->slug,
                    'title' => method_exists($c, 'trans') ? ($c->trans('title') ?? $c->slug) : $c->slug,
                    'description' => method_exists($c, 'trans') ? ($c->trans('description') ?? '') : '',
                    'count' => $count,
                ],
            ];
        })->toArray();

        // Eğer route'tan category gelmediyse ilk aktif kategori
        if (!$this->categoryModel) {
            $first = $cats->first();
            $this->categoryModel = $first ?: null;
        }
    }

    public function getFilteredProducts(): array
    {
        if (!$this->categoryModel) return [];

        return Product::query()
            ->where('category_id', $this->categoryModel->id)
            ->where('is_active', 1)
            ->with([
                'coverImage:id,product_id,path,is_cover,order',
                'images:id,product_id,path,is_cover,order',
            ])
            ->orderByDesc('is_featured')
            ->orderBy('order')
            ->get()
            ->map(function (Product $p) {
                return [
                    'id' => $p->id,
                    'slug' => $p->slug,
                    'name' => method_exists($p, 'trans') ? ($p->trans('title') ?? '') : '',
                    'short_description' => method_exists($p, 'trans')
                        ? ($p->trans('short_description') ?? ($p->trans('description') ?? ''))
                        : '',
                    'image' => $p->cover_image_url,
                    'featured' => (bool) $p->is_featured,
                ];
            })
            ->values()
            ->all();
    }

    public function render()
    {
        return view('livewire.pages.products', [
            'activeSlug' => $this->categoryModel?->slug,
        ]);
    }
}
