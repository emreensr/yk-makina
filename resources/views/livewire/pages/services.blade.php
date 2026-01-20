<div>
    <livewire:components.header :transparent="false" />

    <livewire:components.hero
        :transparentHeader="false"
        badgeText="{{ __('services') }}"
        title="{{ __('industrial_solutions') }}"
        highlight="{{ __('expert_services') }}"
        description="{{ __('services_hero_desc') }}"
    />

    <section class="py-32 bg-white">
        <div class="container mx-auto px-6">
            <div class="space-y-32">
                @foreach($services as $index => $service)
                    <div class="grid lg:grid-cols-2 gap-16 items-center">
                        {{-- Image --}}
                        <div class="relative group {{ $index % 2 !== 0 ? 'lg:order-2' : '' }}">
                            <div class="aspect-[4/3] rounded-[32px] overflow-hidden shadow-2xl">
                                <img
                                    src="{{ $service['image'] ?? 'https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?q=80&w=2070' }}"
                                    alt="{{ $service['title'] }}"
                                    class="w-full h-full object-cover rounded-[32px] group-hover:scale-110 transition-transform duration-700"
                                >
                                <div class="absolute inset-0 rounded-[32px] bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                            </div>

                            {{-- Number Badge --}}
                            <div class="absolute -top-6 -left-6 w-20 h-20 bg-gradient-to-br from-blue-600 to-blue-700 rounded-2xl flex items-center justify-center shadow-xl transform rotate-12 group-hover:rotate-0 transition-transform">
                                <span class="text-4xl font-bold text-white">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            </div>
                        </div>

                        {{-- Content --}}
                        <div class="{{ $index % 2 !== 0 ? 'lg:order-1' : '' }}">
                            <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-6 leading-tight">
                                {{ $service['title'] }}
                            </h2>

                            <p class="text-lg text-gray-600 mb-8 leading-relaxed">
                                {{ $service['description'] }}
                            </p>

                            @if(!empty($service['features']))
                                <div class="grid grid-cols-2 gap-4 mb-8">
                                    @foreach($service['features'] as $feature)
                                        <div class="flex items-center space-x-3">
                                            <div class="flex-shrink-0 w-6 h-6 bg-green-100 rounded-full flex items-center justify-center">
                                                <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                                </svg>
                                            </div>
                                            <span class="text-gray-700">{{ $feature }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <div class="flex flex-wrap items-center gap-4">
                                <a href="{{ app()->getLocale() === 'en'
                                    ? route('products.category.en', $service['slug'])
                                    : route('products.category', $service['slug']) }}"
                                    wire:navigate
                                    class="inline-flex items-center space-x-2 px-8 py-4 bg-gray-900 hover:bg-gray-800 text-white font-semibold rounded-lg transition-all duration-300 shadow-lg hover:shadow-xl group">
                                    <span>{{ __('detailed_info') ?? 'Detaylı Bilgi' }}</span>
                                    <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                    </svg>
                                </a>

                                <a href="{{ app()->getLocale() === 'en' ? route('contact.en') : route('contact') }}"
                                    wire:navigate
                                    class="inline-flex items-center space-x-2 px-8 py-4 border-2 border-gray-300 hover:border-gray-900 text-gray-900 font-semibold rounded-lg transition-all duration-300">
                                    <span>{{ __('get_quote') ?? 'Teklif Alın' }}</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach

                @if(empty($services))
                    <div class="text-center py-24 text-gray-500">
                        Henüz yayınlanmış kategori bulunmuyor.
                    </div>
                @endif
            </div>
        </div>
    </section>

    <livewire:components.footer />
</div>
