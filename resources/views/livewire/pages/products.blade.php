<div class="bg-white min-h-screen">
    <!-- Header -->
    <livewire:components.header :transparent="false" />

    <!-- Hero Section -->
    <livewire:components.hero :transparentHeader="false"
        imageUrl="https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?q=80&w=2070" imageAlt="YK Makina"
        badgeText="{{ __('products_hero_badge') }}" title="{{ __('products_hero_title') }}"
        highlight="{{ __('products_hero_title_highlight') }}" subtitle="{{ __('products_hero_subtitle') }}"
        description="{{ __('products_hero_desc') }}" />

    <!-- Main Content -->
    <section class="py-20">
        <div class="container mx-auto px-6">
            <div class="flex flex-col lg:flex-row gap-12">
                <!-- Sidebar -->
                <aside class="lg:w-80 flex-shrink-0">
                    <div class="lg:sticky lg:top-24 space-y-6">
                        <!-- Categories -->
                        <div class="bg-gray-50 rounded-lg p-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-6">{{ __('categories') ?? 'Kategoriler' }}
                            </h3>
                            <nav class="space-y-2">
                                @foreach ($categories as $slug => $cat)
                                    <a href="{{ route('products.category', $slug) }}" wire:navigate
                                        class="block w-full text-left px-4 py-3 rounded-lg transition-all group
                                       {{ ($activeSlug ?? '') === $slug ? 'bg-gray-900 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                                        <div class="flex items-center justify-between">
                                            <span class="font-medium text-sm">{{ $cat['title'] }}</span>
                                            <span
                                                class="text-xs {{ ($activeSlug ?? '') === $slug ? 'text-white/70' : 'text-gray-500' }}">
                                                {{ $cat['count'] }}
                                            </span>
                                        </div>
                                    </a>
                                @endforeach
                            </nav>
                        </div>

                        <!-- Contact Info -->
                        <div class="bg-gray-50 rounded-lg p-6">
                            <h4 class="font-bold text-gray-900 mb-4">{{ __('info_support') ?? 'Bilgi ve Destek' }}</h4>
                            <div class="space-y-3 text-sm">
                                <a href="tel:+902626589092"
                                    class="flex items-center text-gray-700 hover:text-gray-900 transition-colors">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                    +90 262 658 9092
                                </a>
                                <a href="mailto:info@ykmakina.com.tr"
                                    class="flex items-center text-gray-700 hover:text-gray-900 transition-colors">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                    info@ykmakina.com.tr
                                </a>
                            </div>
                        </div>
                    </div>
                </aside>

                <!-- Products Area -->
                <div class="flex-1">
                    <!-- Category Header -->
                    @if ($categoryModel && isset($categories[$activeSlug]))
                        <div class="mb-8">
                            <h2 class="text-3xl font-bold text-gray-900 mb-3">
                                {{ $categories[$activeSlug]['title'] }}
                            </h2>
                            <p class="text-gray-600">
                                {{ $categories[$activeSlug]['description'] }}
                            </p>
                        </div>
                    @endif

                    <!-- Products Count -->
                    <div class="flex items-center justify-between mb-8 pb-4 border-b border-gray-200">
                        <p class="text-gray-600">
                            <span class="font-semibold text-gray-900">{{ count($this->getFilteredProducts()) }}</span>
                            {{ __('products_listing') ?? 'ürün listeleniyor' }}
                        </p>
                    </div>

                    <!-- Products Grid -->
                    <div class="grid md:grid-cols-2 gap-6 lg:gap-8">
                        @foreach ($this->getFilteredProducts() as $product)
                        <a href="{{ localized_route('product.detail', $product['slug']) }}" wire:navigate
                                class="group relative bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 border border-gray-100">
                                <!-- Image Container with Overlay -->
                                <div
                                    class="aspect-[16/10] bg-gradient-to-br from-gray-50 to-gray-100 overflow-hidden relative">
                                    <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}"
                                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">

                                    <!-- Gradient Overlay -->
                                    <div
                                        class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/0 to-black/0 opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                                    </div>
                                </div>

                                <!-- Content -->
                                <div class="p-6 lg:p-8">
                                    <!-- Title -->
                                    <h3
                                        class="text-xl lg:text-2xl font-bold text-gray-900 mb-3 group-hover:text-blue-600 transition-colors duration-300">
                                        {{ $product['name'] }}
                                    </h3>

                                    <!-- Description -->
                                    <p class="text-gray-600 text-sm lg:text-base mb-6 line-clamp-2 leading-relaxed">
                                        {{ $product['short_description'] }}
                                    </p>

                                    <!-- CTA Button -->
                                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                                        <span
                                            class="text-sm font-semibold text-gray-900 group-hover:text-blue-600 transition-colors">
                                            {{ __('explore_product') ?? 'Ürünü İncele' }}
                                        </span>
                                        <div
                                            class="w-10 h-10 rounded-full bg-gray-100 group-hover:bg-blue-600 flex items-center justify-center transition-all duration-300 group-hover:scale-110">
                                            <svg class="w-5 h-5 text-gray-900 group-hover:text-white transition-colors"
                                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                    <!-- Empty State -->
                    @if (count($this->getFilteredProducts()) === 0)
                        <div class="text-center py-20">
                            <svg class="w-24 h-24 text-gray-300 mx-auto mb-6" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                            </svg>
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">
                                {{ __('no_products_found') ?? 'Bu kategoride ürün bulunamadı' }}</h3>
                            <p class="text-gray-600">
                                {{ __('select_another_category') ?? 'Lütfen başka bir kategori seçin' }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <livewire:components.footer />
</div>
