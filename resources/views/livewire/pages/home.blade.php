<div>
    <!-- Header Component -->
    <livewire:components.header :transparent="true" />

    <!-- Hero Section with Slider -->
    <!-- Hero Section with Slider -->
    <div class="relative h-screen overflow-hidden" x-data="{
        currentSlide: 0,
        slides: @js($slides ?? []),
        autoPlay: null,

        init() {
            // hiç slide yoksa autoplay başlatma
            if (!this.slides.length) return;
            this.startAutoPlay();
        },

        changeSlide(index) {
            if (!this.slides.length) return;
            this.currentSlide = index;
            this.resetAutoPlay();
        },

        nextSlide() {
            if (!this.slides.length) return;
            this.currentSlide = (this.currentSlide + 1) % this.slides.length;
            this.resetAutoPlay();
        },

        prevSlide() {
            if (!this.slides.length) return;
            this.currentSlide = (this.currentSlide - 1 + this.slides.length) % this.slides.length;
            this.resetAutoPlay();
        },

        startAutoPlay() {
            this.autoPlay = setInterval(() => this.nextSlide(), 5000);
        },

        resetAutoPlay() {
            clearInterval(this.autoPlay);
            this.startAutoPlay();
        }
    }">
        <!-- Background Images -->
        <template x-for="(slide, index) in slides" :key="index">
            <div class="absolute inset-0 transition-opacity duration-700"
                :class="currentSlide === index ? 'opacity-100' : 'opacity-0'"
                :style="`background-image: url('${slide.image}'); background-size: cover; background-position: center;`">
                <div class="absolute inset-0 bg-black/70"></div>
            </div>
        </template>

        <!-- Empty state (opsiyonel) -->
        <div x-show="!slides.length" class="absolute inset-0 bg-gray-900">
            <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/65 to-black/10"></div>
        </div>

        <!-- Hero Content -->
        <div class="relative z-10 container mx-auto px-6 h-full flex items-center justify-center">
            <div class="max-w-5xl text-center">

                <template x-for="(slide, index) in slides" :key="index">
                    <div class="transition-all duration-700"
                        :class="currentSlide === index ? 'opacity-100 translate-y-0' :
                            'opacity-0 translate-y-6 absolute left-0 right-0'">
                        <!-- Badge (DB) -->
                        <div class="flex justify-center mb-4" x-show="slide.badge">
                            <p class="text-blue-300 text-xs lg:text-sm uppercase tracking-[0.28em] font-semibold px-4 py-2 rounded-full bg-white/10 border border-white/10"
                                x-text="slide.badge"></p>
                        </div>

                        <!-- Title (DB) -->
                        <h1 class="text-white text-4xl lg:text-6xl font-bold leading-[1.1] mb-8" x-text="slide.title">
                        </h1>

                        <!-- Trust Line (istersen DB’ye de bağlarız) -->
                        <p class="text-white/80 text-sm lg:text-base mb-10">
                            ISO standartlarında üretim • Yerinde keşif • Proje teslim garantisi
                        </p>

                        <!-- CTA Button (DB) -->
                        <div class="flex items-center justify-center">
                            <a :href="slide.button_url || '#hizmetler'"
                                class="group inline-flex items-center justify-center gap-2 px-12 py-4 text-base font-bold tracking-wider rounded-xl bg-white text-gray-900 shadow-xl hover:shadow-2xl hover:scale-105 transition-all duration-300">
                                <span x-text="slide.button_text || '{{ __('explore') ?? 'Keşfedin' }}'"></span>
                                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </template>

                <!-- Eğer hiç slide yoksa içerik -->
                <div x-show="!slides.length" class="text-white">
                    <h1 class="text-3xl lg:text-5xl font-bold mb-6">Slider bulunamadı</h1>
                    <p class="text-white/80">Panelden en az 1 adet aktif slider ekleyin.</p>
                </div>

            </div>
        </div>

        <!-- Slide Navigation Dots -->
        <div x-show="slides.length > 1" class="absolute right-12 top-1/2 transform -translate-y-1/2 z-20 space-y-8">
            <template x-for="(slide, index) in slides" :key="index">
                <button @click="changeSlide(index)" class="group flex items-center space-x-4">
                    <span
                        class="text-white text-sm font-medium transition-opacity duration-300"
                        x-text="'0' + (index + 1)"></span>
                    <div class="flex flex-col items-center space-y-2">
                        <div class="w-px bg-white/30 transition-all duration-500"
                            :class="currentSlide === index ? 'h-12' : 'h-6'"></div>
                        <div class="w-2 h-2 rounded-full transition-all duration-300"
                            :class="currentSlide === index ? 'bg-white scale-150' : 'bg-white/50 hover:bg-white/80'">
                        </div>
                    </div>
                </button>
            </template>
        </div>

        <!-- Progress Bar -->
        <div x-show="slides.length" class="absolute bottom-0 left-0 right-0 h-1 bg-white/20 z-20">
            <div class="h-full bg-blue-500 transition-all duration-700"
                :style="`width: ${((currentSlide + 1) / slides.length) * 100}%`"></div>
        </div>
    </div>


    <!-- Stats Section -->
    <div class="bg-white py-20" x-data="{
        stats: @js([['number' => 0, 'target' => 20, 'label' => __('service') ?? 'Hizmet'], ['number' => 0, 'target' => 50, 'label' => __('expert') ?? 'Uzman'], ['number' => 0, 'target' => 15, 'label' => __('years_experience') ?? 'Yıl Tecrübe'], ['number' => 0, 'target' => 500, 'label' => __('completed_project') ?? 'Tamamlanan Proje']]),
        animated: false,
        animateStats() {
            if (this.animated) return;
            this.animated = true;

            this.stats.forEach((stat) => {
                const duration = 2000;
                const steps = 60;
                const increment = stat.target / steps;
                const stepTime = duration / steps;
                let current = 0;

                const timer = setInterval(() => {
                    current += increment;
                    if (current >= stat.target) {
                        stat.number = stat.target;
                        clearInterval(timer);
                    } else {
                        stat.number = Math.floor(current);
                    }
                }, stepTime);
            });
        }
    }" x-intersect:enter.once="animateStats()">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-4 gap-8">
                <template x-for="(stat, index) in stats" :key="index">
                    <div class="relative group text-center" :class="{ 'border-l border-gray-200': index > 0 }">
                        <div class="absolute inset-0 flex items-center justify-center">
                            <span
                                class="text-[180px] font-black text-gray-100 leading-none select-none transition-all duration-300"
                                x-text="stat.number"></span>
                        </div>
                        <div class="relative z-10 py-16">
                            <div class="text-gray-900 text-xl font-bold mb-2" x-text="stat.label"></div>
                            <div class="w-12 h-1 bg-blue-500 mx-auto group-hover:w-20 transition-all"></div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <!-- About -->
    <section id="hakkimizda" class="py-24 bg-white overflow-hidden">
        <div class="container mx-auto px-6">
            <div class="grid lg:grid-cols-2 gap-20 items-center">
                <!-- Left Side - Images -->
                <div class="order-2 lg:order-1 relative">
                    <div class="relative z-10">
                        <div class="aspect-[4/5] rounded-2xl overflow-hidden shadow-2xl">
                            <img src="https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?q=80&w=2070"
                                alt="YK Makina Fabrika" class="w-full h-full object-cover">
                        </div>
                    </div>

                    <div class="absolute -bottom-10 -right-10 w-2/3 z-20">
                        <div class="aspect-[4/3] rounded-2xl overflow-hidden shadow-2xl border-8 border-white">
                            <img src="https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?q=80&w=2070"
                                alt="YK Makina Ekip" class="w-full h-full object-cover">
                        </div>
                    </div>

                    <div class="absolute -top-8 -left-8 w-32 h-32 bg-blue-500/10 rounded-full -z-10"></div>
                    <div class="absolute -bottom-16 left-1/4 w-24 h-24 bg-purple-500/10 rounded-full -z-10"></div>

                    <div class="absolute top-8 -left-8 z-30">
                        <div class="relative">
                            <div
                                class="w-32 h-32 bg-gradient-to-br from-blue-600 to-blue-700 rounded-full flex flex-col items-center justify-center shadow-2xl">
                                <div class="text-4xl font-bold text-white">10+</div>
                                <div class="text-xs text-blue-100 uppercase tracking-wider">{{ __('years') }}</div>
                            </div>
                            <div class="absolute inset-0 border-4 border-blue-300/30 rounded-full animate-spin"
                                style="animation-duration: 8s;"></div>
                            <div class="absolute inset-2 border-2 border-dashed border-blue-400/40 rounded-full animate-spin"
                                style="animation-duration: 12s; animation-direction: reverse;"></div>
                        </div>
                    </div>
                </div>

                <!-- Right Side - Content -->
                <div class="order-1 lg:order-2">
                    <div class="inline-flex items-center space-x-2 px-4 py-2 bg-blue-50 rounded-full mb-6">
                        <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                        <span
                            class="text-blue-700 text-sm font-semibold uppercase tracking-wider">{{ __('about_badge') }}</span>
                    </div>

                    <h2 class="text-5xl lg:text-6xl font-bold text-gray-900 mb-6 leading-tight">
                        {{ __('about_title') }}
                        <span class="text-blue-600">{{ __('about_title_highlight') }}</span>
                    </h2>

                    <p class="text-lg text-gray-600 mb-6 leading-relaxed">
                        {{ __('about_desc_1') }}
                    </p>

                    <p class="text-lg text-gray-600 mb-8 leading-relaxed">
                        {{ __('about_desc_2') }}
                    </p>

                    <div class="space-y-4 mb-8">
                        <div class="flex items-start space-x-4">
                            <div
                                class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                                <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900 mb-1">{{ __('international_quality') }}</h3>
                                <p class="text-gray-600">{{ __('international_quality_desc') }}</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <div
                                class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                                <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900 mb-1">{{ __('turnkey_projects') }}</h3>
                                <p class="text-gray-600">{{ __('turnkey_projects_desc') }}</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <div
                                class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                                <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900 mb-1">{{ __('technical_support_247') }}</h3>
                                <p class="text-gray-600">{{ __('technical_support_247_desc') }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-4">

                        <a href="/hakkimizda"
                            class="px-8 py-4 bg-gray-900 text-white font-semibold rounded-lg hover:bg-gray-800 transition-all duration-300 inline-flex items-center space-x-2">
                            <span>{{ __('more_info') }}</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>


                        <a href="/hakkimizda"
                            class="px-8 py-4 text-gray-900 font-semibold hover:text-blue-600 transition-colors inline-flex items-center space-x-2 group">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span>{{ __('our_certificates') }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="hizmetler" class="py-24 bg-gray-50" x-data="{
        currentIndex: 0,
        totalServices: 6,
        get servicesPerView() {
            return window.innerWidth < 768 ? 1 : 3;
        },
        get maxIndex() {
            return this.totalServices - this.servicesPerView;
        },
        get offset() {
            const cardWidth = 100 / this.servicesPerView;
            return -(this.currentIndex * cardWidth);
        },
        next() {
            if (this.currentIndex < this.maxIndex) {
                this.currentIndex++;
            }
        },
        prev() {
            if (this.currentIndex > 0) {
                this.currentIndex--;
            }
        },
        handleResize() {
            if (this.currentIndex > this.maxIndex) {
                this.currentIndex = this.maxIndex;
            }
        }
    }" x-init="window.addEventListener('resize', () => handleResize())">
        <div class="container mx-auto px-6">
            <div class="mb-12">
                <span class="text-gray-500 text-sm uppercase tracking-[0.3em] font-semibold mb-4 block">
                    {{ __('expertise_areas') }}
                </span>

                <!-- Mobilde alt alta, desktop'ta yan yana -->
                <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6">
                    <h2 class="text-3xl md:text-5xl font-bold text-gray-900">{{ __('services_title') }}</h2>

                    <div class="hidden md:flex items-center space-x-3">
                        <button @click="prev()"
                            class="w-12 h-12 rounded-full border-2 border-gray-300 hover:border-gray-900 hover:bg-gray-900 hover:text-white transition-all flex items-center justify-center"
                            :class="{ 'opacity-50 cursor-not-allowed': currentIndex === 0 }">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>
                        <button @click="next()"
                            class="w-12 h-12 rounded-full border-2 border-gray-300 hover:border-gray-900 hover:bg-gray-900 hover:text-white transition-all flex items-center justify-center"
                            :class="{ 'opacity-50 cursor-not-allowed': currentIndex === maxIndex }">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            <div class="max-w-3xl mb-12">
                <p class="text-gray-600 text-lg leading-relaxed">
                    {{ __('services_desc') }}
                </p>
            </div>

            <div class="flex md:hidden items-center justify-end space-x-3 mb-4">
                <button @click="prev()"
                    class="w-12 h-12 rounded-full border-2 border-gray-300 hover:border-gray-900 hover:bg-gray-900 hover:text-white transition-all flex items-center justify-center"
                    :class="{ 'opacity-50 cursor-not-allowed': currentIndex === 0 }">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>
                <button @click="next()"
                    class="w-12 h-12 rounded-full border-2 border-gray-300 hover:border-gray-900 hover:bg-gray-900 hover:text-white transition-all flex items-center justify-center"
                    :class="{ 'opacity-50 cursor-not-allowed': currentIndex === maxIndex }">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>

            <div class="relative overflow-hidden">
                <div class="flex transition-transform duration-700 ease-out"
                    :style="`transform: translateX(${offset}%)`">
                    <div class="w-full md:w-1/3 flex-shrink-0 px-3">
                        <div class="group relative h-[500px] rounded-2xl overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1581094271901-8022df4466f9?q=80&w=2070"
                                alt="Mixing Equipment"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent">
                            </div>
                            <div class="absolute bottom-0 left-0 right-0 p-8">
                                <h3 class="text-white text-2xl font-bold mb-2">Karıştırma ve Proses Ekipmanları</h3>
                            </div>
                        </div>
                    </div>

                    <div class="w-full md:w-1/3 flex-shrink-0 px-3">
                        <div class="group relative h-[500px] rounded-2xl overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?q=80&w=2070"
                                alt="Storage Systems"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent">
                            </div>
                            <div class="absolute bottom-0 left-0 right-0 p-8">
                                <h3 class="text-white text-2xl font-bold mb-2">Depolama ve Tank Sistemleri</h3>
                            </div>
                        </div>
                    </div>

                    <div class="w-full md:w-1/3 flex-shrink-0 px-3">
                        <div class="group relative h-[500px] rounded-2xl overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1587293852726-70cdb56c2866?q=80&w=2070"
                                alt="Heat Transfer"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent">
                            </div>
                            <div class="absolute bottom-0 left-0 right-0 p-8">
                                <h3 class="text-white text-2xl font-bold mb-2">Isı Transferi ve Enerji Sistemleri</h3>
                            </div>
                        </div>
                    </div>

                    <div class="w-full md:w-1/3 flex-shrink-0 px-3">
                        <div class="group relative h-[500px] rounded-2xl overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?q=80&w=2070"
                                alt="Engineering"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent">
                            </div>
                            <div class="absolute bottom-0 left-0 right-0 p-8">
                                <h3 class="text-white text-2xl font-bold mb-2">Proje ve Mühendislik</h3>
                            </div>
                        </div>
                    </div>

                    <div class="w-full md:w-1/3 flex-shrink-0 px-3">
                        <div class="group relative h-[500px] rounded-2xl overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?q=80&w=2070"
                                alt="Maintenance"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent">
                            </div>
                            <div class="absolute bottom-0 left-0 right-0 p-8">
                                <h3 class="text-white text-2xl font-bold mb-2">Bakım ve Onarım</h3>
                            </div>
                        </div>
                    </div>

                    <div class="w-full md:w-1/3 flex-shrink-0 px-3">
                        <div class="group relative h-[500px] rounded-2xl overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1565008576549-57569a49371d?q=80&w=2070"
                                alt="Automation"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent">
                            </div>
                            <div class="absolute bottom-0 left-0 right-0 p-8">
                                <h3 class="text-white text-2xl font-bold mb-2">Otomasyon Sistemleri</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 bg-white">
        <div class="container mx-auto px-6">
            <div class="grid lg:grid-cols-2 gap-16 items-start">
                <div class="lg:sticky lg:top-24">
                    <span
                        class="text-gray-500 text-sm uppercase tracking-[0.3em] font-semibold mb-4 block">{{ __('faq_badge') }}</span>
                    <h2 class="text-5xl font-bold text-gray-900 mb-8">{{ __('faq_title') }}</h2>
                    <p class="text-gray-600 text-lg leading-relaxed mb-8">
                        {{ __('faq_desc') }}
                    </p>
                    <a href="/iletisim"
                        class="bg-gray-900 hover:bg-gray-800 text-white px-8 py-4 font-bold transition rounded-lg inline-block">
                        {{ __('contact_us_cta') }}
                    </a>
                </div>

                <div class="space-y-4"
                x-data="{ activeAccordion: null }"
            >
                @forelse(($faqItems ?? []) as $i => $item)
                    <div class="border border-gray-200 rounded-xl overflow-hidden">
                        <button
                            @click="activeAccordion = activeAccordion === {{ $i }} ? null : {{ $i }}"
                            class="w-full flex items-center justify-between p-6 text-left hover:bg-gray-50 transition"
                        >
                            <span class="text-xl font-bold text-gray-900 pr-8">
                                {{ $item['q'] }}
                            </span>
                            <svg
                                class="w-6 h-6 text-gray-400 transform transition-transform duration-300 flex-shrink-0"
                                :class="{ 'rotate-180': activeAccordion === {{ $i }} }"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div x-show="activeAccordion === {{ $i }}" x-collapse class="border-t border-gray-100">
                            <div class="p-6 text-gray-600 leading-relaxed">
                                {{ $item['a'] }}
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="border border-gray-200 rounded-xl p-6 text-gray-600">
                        FAQ bulunamadı. Panelden ekleyin.
                    </div>
                @endforelse
            </div>
            </div>
        </div>
    </section>
    <!-- CTA Section -->
    <section class="py-24 bg-white border-y border-gray-200">
        <div class="container mx-auto px-6">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div>
                    <h2 class="text-5xl font-bold text-gray-900 mb-6">
                        {{ __('cta_title') }}
                    </h2>
                    <p class="text-lg text-gray-600 mb-8">
                        {{ __('cta_desc') }}
                    </p>
                    <div class="flex items-center space-x-8 text-sm text-gray-500">
                        <div class="flex items-center space-x-2">
                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span>{{ __('free_consultation') }}</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span>{{ __('response_24h') }}</span>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 p-10 rounded-2xl border border-gray-200">
                    <div class="space-y-4">

                        <a href="/iletisim"
                            class="block w-full px-8 py-4 bg-gray-900 text-white text-center font-semibold rounded-lg hover:bg-gray-800 transition-colors">
                            {{ __('get_free_quote') }}
                        </a>

                        <a href="tel:+902626589092"
                            class="block w-full px-8 py-4 border-2 border-gray-300 text-gray-900 text-center font-semibold rounded-lg hover:border-gray-900 transition-colors">
                            +90 262 658 9092
                        </a>

                        <p class="text-center text-sm text-gray-500 pt-4">
                            {{ __('or_email') }} <a href="mailto:info@ykmakina.com.tr"
                                class="text-gray-900 font-medium hover:underline">info@ykmakina.com.tr</a>
                            {{ __('email_us') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Footer Component -->
    <livewire:components.footer />
</div>
