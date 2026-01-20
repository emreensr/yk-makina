<div class="bg-white">
    <!-- Header -->
    <livewire:components.header :transparent="false" />

    <!-- Breadcrumb -->
    <div class="bg-gray-50 py-6">
        <div class="container mx-auto px-6">
            <nav class="flex items-center space-x-2 text-sm">
                <a href="{{ localized_route('home') }}" wire:navigate class="text-gray-500 hover:text-gray-900">
                    {{ __('home') }}
                </a>
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
                <a href="{{ localized_route('products') }}" wire:navigate class="text-gray-500 hover:text-gray-900">
                    {{ __('products') }}
                </a>
                @if ($product['category_name'])
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                    <a href="{{ localized_route('products.category', $product['category_slug']) }}" wire:navigate
                        class="text-gray-500 hover:text-gray-900">
                        {{ $product['category_name'] }}
                    </a>
                @endif
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
                <span class="text-gray-900 font-medium">{{ $product['name'] }}</span>
            </nav>
        </div>
    </div>

    <!-- Product Detail Section -->
    <section class="py-16">
        <div class="container mx-auto px-6">
            <div class="grid lg:grid-cols-2 gap-16">
                <!-- Left: Image Gallery -->
                <div class="space-y-6" x-data="{
                    activeImage: '{{ $product['image'] ?? '' }}',
                    currentIndex: 0,
                    images: @js($product['gallery'] ?? []),
                    get totalImages() {
                        return this.images.length;
                    },
                    nextImage() {
                        if (this.totalImages > 0) {
                            this.currentIndex = (this.currentIndex + 1) % this.totalImages;
                            this.activeImage = this.images[this.currentIndex];
                        }
                    },
                    prevImage() {
                        if (this.totalImages > 0) {
                            this.currentIndex = (this.currentIndex - 1 + this.totalImages) % this.totalImages;
                            this.activeImage = this.images[this.currentIndex];
                        }
                    },
                    selectImage(index) {
                        this.currentIndex = index;
                        this.activeImage = this.images[index];
                    }
                }">
                    <!-- Main Image Container -->
                    <div class="relative group">
                        <div
                            class="aspect-[4/3] rounded-3xl overflow-hidden bg-gradient-to-br from-gray-100 to-gray-200 shadow-2xl relative">
                            <img :src="activeImage" alt="{{ $product['name'] }}"
                                class="w-full h-full object-cover transition-transform duration-500">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/20 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            </div>
                        </div>

                        <!-- Navigation Arrows -->
                        @if (count($product['gallery'] ?? []) > 1)
                            <div class="absolute inset-0 flex items-center justify-between px-4 pointer-events-none">
                                <button @click="prevImage()"
                                    class="pointer-events-auto w-12 h-12 rounded-full bg-white/90 backdrop-blur-sm shadow-xl hover:bg-white hover:scale-110 transition-all duration-300 flex items-center justify-center opacity-0 group-hover:opacity-100">
                                    <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 19l-7-7 7-7" />
                                    </svg>
                                </button>
                                <button @click="nextImage()"
                                    class="pointer-events-auto w-12 h-12 rounded-full bg-white/90 backdrop-blur-sm shadow-xl hover:bg-white hover:scale-110 transition-all duration-300 flex items-center justify-center opacity-0 group-hover:opacity-100">
                                    <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </button>
                            </div>

                            <!-- Image Counter -->
                            <div
                                class="absolute bottom-4 left-1/2 transform -translate-x-1/2 bg-black/70 backdrop-blur-sm text-white px-4 py-2 rounded-full text-sm font-medium opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <span x-text="currentIndex + 1"></span> / <span x-text="totalImages"></span>
                            </div>
                        @endif
                    </div>

                    <!-- Thumbnail Gallery -->
                    @if (count($product['gallery'] ?? []) > 1)
                        <div class="grid grid-cols-4 gap-3">
                            @foreach ($product['gallery'] as $index => $image)
                                <button @click="selectImage({{ $index }})"
                                    :class="currentIndex === {{ $index }} ?
                                        'ring-2 ring-blue-600 ring-offset-2 scale-95' :
                                        'ring-1 ring-gray-200 hover:ring-blue-400'"
                                    class="relative aspect-square rounded-xl overflow-hidden transition-all duration-300 group/thumb">
                                    <img src="{{ $image }}" alt="Thumbnail {{ $index + 1 }}"
                                        class="w-full h-full object-cover group-hover/thumb:scale-110 transition-transform duration-500">
                                    <div x-show="currentIndex === {{ $index }}"
                                        class="absolute inset-0 bg-blue-600/20 backdrop-blur-[1px] flex items-center justify-center">
                                        <div
                                            class="w-8 h-8 bg-white rounded-full flex items-center justify-center shadow-lg">
                                            <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Right: Product Info -->
                <div class="space-y-8">
                    <!-- Badge & Title -->
                    <div>
                        <div
                            class="inline-flex items-center space-x-2 px-3 py-1 bg-blue-50 text-blue-700 rounded-full text-sm font-semibold mb-4">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                            <span>{{ $product['category_name'] ?? __('featured_product') }}</span>
                        </div>

                        <h1 class="text-3xl lg:text-4xl xl:text-5xl font-bold text-gray-900 mb-4">
                            {{ $product['name'] }}
                        </h1>

                        @if ($product['short_description'])
                            <p class="text-lg lg:text-xl text-gray-600 leading-relaxed">
                                {{ $product['short_description'] }}
                            </p>
                        @endif
                    </div>

                    <!-- Description -->
                    @if ($product['long_description'])
                        <div class="prose prose-lg max-w-none">
                            <p class="text-gray-700 leading-relaxed">
                                {{ $product['long_description'] }}
                            </p>
                        </div>
                    @endif

                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4 pt-4">
                        <a href="{{ route('contact') }}" wire:navigate
                            class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-8 rounded-xl text-center transition-all shadow-lg hover:shadow-xl inline-flex items-center justify-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                            <span>{{ __('request_quote') ?? 'Teklif İste' }}</span>
                        </a>

                        <a href="tel:+902626589092"
                            class="flex-1 bg-gray-900 hover:bg-gray-800 text-white font-bold py-4 px-8 rounded-xl text-center transition-all inline-flex items-center justify-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <span>{{ __('call_now') ?? 'Hemen Ara' }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Tabs Section -->
    @if (count($product['features'] ?? []) > 0 ||
            count($product['specifications'] ?? []) > 0 ||
            count($product['applications'] ?? []) > 0)
        <section class="py-16 bg-gray-50">
            <div class="container mx-auto px-6">
                @php
                    // İlk dolu tab'ı bul
$firstTab =
    count($product['features'] ?? []) > 0
        ? 'features'
        : (count($product['specifications'] ?? []) > 0
            ? 'specs'
            : 'applications');
                @endphp

                <div x-data="{ activeTab: '{{ $firstTab }}' }" class="max-w-6xl mx-auto">
                    <!-- Tab Headers -->
                    <div
                        class="flex flex-nowrap overflow-x-auto -mx-6 px-6 border-b border-gray-200 mb-8
                        gap-2 sm:gap-0
                        [&::-webkit-scrollbar]:hidden [-ms-overflow-style:none] [scrollbar-width:none]">
                        @if (count($product['features'] ?? []) > 0)
                            <button @click="activeTab = 'features'"
                                :class="activeTab === 'features' ? 'border-blue-600 text-blue-600' :
                                    'border-transparent text-gray-500 hover:text-gray-700'"
                                class="px-4 sm:px-6 py-4 font-semibold border-b-2 transition-colors text-sm sm:text-base">
                                {{ __('features') ?? 'Özellikler' }}
                            </button>
                        @endif
                        @if (count($product['specifications'] ?? []) > 0)
                            <button @click="activeTab = 'specs'"
                                :class="activeTab === 'specs' ? 'border-blue-600 text-blue-600' :
                                    'border-transparent text-gray-500 hover:text-gray-700'"
                                class="px-4 sm:px-6 py-4 font-semibold border-b-2 transition-colors text-sm sm:text-base">
                                {{ __('specifications') ?? 'Teknik Özellikler' }}
                            </button>
                        @endif
                        @if (count($product['applications'] ?? []) > 0)
                            <button @click="activeTab = 'applications'"
                                :class="activeTab === 'applications' ? 'border-blue-600 text-blue-600' :
                                    'border-transparent text-gray-500 hover:text-gray-700'"
                                class="px-4 sm:px-6 py-4 font-semibold border-b-2 transition-colors text-sm sm:text-base">
                                {{ __('applications') ?? 'Uygulama Alanları' }}
                            </button>
                        @endif
                    </div>

                    <!-- Tab Contents -->
                    <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm min-h-[200px]">
                        <!-- Features Tab -->
                        @if (count($product['features'] ?? []) > 0)
                            <div x-show="activeTab === 'features'" x-cloak>
                                <div class="grid sm:grid-cols-2 gap-4">
                                    @foreach ($product['features'] as $feature)
                                        <div class="flex items-start space-x-3">
                                            <svg class="w-6 h-6 text-green-500 flex-shrink-0 mt-0.5"
                                                fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            <span class="text-gray-700">{{ $feature }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Specifications Tab -->
                        @if (count($product['specifications'] ?? []) > 0)
                            <div x-show="activeTab === 'specs'" x-cloak>
                                <dl class="grid sm:grid-cols-2 gap-6">
                                    @foreach ($product['specifications'] as $label => $value)
                                        <div class="border-b border-gray-100 pb-4">
                                            <dt class="text-sm text-gray-500 mb-2">{{ $label }}</dt>
                                            <dd class="text-lg font-semibold text-gray-900">{{ $value }}</dd>
                                        </div>
                                    @endforeach
                                </dl>
                            </div>
                        @endif

                        <!-- Applications Tab -->
                        @if (count($product['applications'] ?? []) > 0)
                            <div x-show="activeTab === 'applications'" x-cloak>
                                <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-4">
                                    @foreach ($product['applications'] as $application)
                                        <div class="bg-blue-50 rounded-xl p-4 text-center">
                                            <div class="text-blue-700 font-semibold">{{ $application }}</div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- Related Products -->
    @if (count($relatedProducts) > 0)
        <section class="py-16">
            <div class="container mx-auto px-6">
                <div class="mb-12">
                    <h2 class="text-2xl lg:text-3xl font-bold text-gray-900 mb-4">
                        {{ __('related_products') ?? 'İlgili Ürünler' }}
                    </h2>
                    <p class="text-gray-600">{{ __('related_products_desc') ?? 'Benzer ürünlerimize göz atın' }}</p>
                </div>

                <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-6 lg:gap-8">
                    @foreach ($relatedProducts as $related)
                        <a href="{{ route('product.detail', $related['slug']) }}" wire:navigate
                            class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100">
                            <div class="aspect-[4/3] overflow-hidden bg-gray-100">
                                @if ($related['image'])
                                    <img src="{{ $related['image'] }}" alt="{{ $related['name'] }}"
                                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-gray-200">
                                        <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            <div class="p-6">
                                <h3
                                    class="text-lg lg:text-xl font-bold text-gray-900 mb-2 group-hover:text-blue-600 transition-colors">
                                    {{ $related['name'] }}
                                </h3>
                                @if ($related['short_description'])
                                    <p class="text-gray-600 text-sm line-clamp-2">
                                        {{ $related['short_description'] }}
                                    </p>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Footer -->
    <livewire:components.footer />
</div>
