<nav class="z-50 transition-all duration-300"
:class="[
    {{ $transparent ? 'true' : 'false' }} ? 'fixed top-0 left-0 right-0' : 'relative',
    {{ $transparent ? 'true' : 'false' }} && scrolled ? 'py-5 bg-gray-900/95 backdrop-blur-md shadow-lg shadow-black/10 border-b border-white/5' :
    {{ $transparent ? 'true' : 'false' }} ? 'py-6 bg-transparent' : 'py-4 bg-gray-900'
]"
    x-data="{
        transparent: {{ $transparent ? 'true' : 'false' }},
        mobileMenuOpen: false,
        scrolled: false,
        currentRoute: '{{ $currentRoute }}',
        init() {
            if (this.transparent) {
                window.addEventListener('scroll', () => {
                    this.scrolled = window.scrollY > 100;
                });
            }
        }
    }">
    <div class="container mx-auto px-6">
        <div class="flex items-center justify-between">
            <!-- Logo -->
            <div class="flex items-center space-x-3 flex-1">
                <a href="{{ $this->getHref('home') }}" wire:navigate>
                    <img src="/images/logo.png" alt="YK Makina Logo" class="h-8 md:h-12 w-auto">
                </a>
            </div>

            <!-- Desktop Menu - Centered -->
            <div class="hidden lg:flex items-center space-x-10 flex-1 justify-center">
                <a href="{{ $this->getHref('home') }}" wire:navigate class="font-medium transition pb-1 relative"
                    :class="[
                        (currentRoute === 'home' || currentRoute === '') ?
                        'border-b-2 border-blue-500 text-blue-400' : '',
                        transparent && !scrolled ? 'text-white hover:text-blue-400' :
                        'text-gray-300 hover:text-blue-400'
                    ]">
                    {{ __('home') }}
                </a>

                <a href="{{ $this->getHref('about') }}" wire:navigate class="font-medium transition pb-1 relative"
                    :class="[
                        currentRoute === 'about' ? 'border-b-2 border-blue-500 text-blue-400' : '',
                        transparent && !scrolled ? 'text-white hover:text-blue-400' :
                        'text-gray-300 hover:text-blue-400'
                    ]">
                    {{ __('about') }}
                </a>

                <a href="{{ $this->getHref('services') }}" wire:navigate class="font-medium transition pb-1 relative"
                    :class="[
                        currentRoute === 'services' ? 'border-b-2 border-blue-500 text-blue-400' : '',
                        transparent && !scrolled ? 'text-white hover:text-blue-400' :
                        'text-gray-300 hover:text-blue-400'
                    ]">
                    {{ __('services') }}
                </a>

                <a href="{{ $this->getHref('products') }}" wire:navigate class="font-medium transition pb-1 relative"
                    :class="[
                        currentRoute === 'products' ? 'border-b-2 border-blue-500 text-blue-400' : '',
                        transparent && !scrolled ? 'text-white hover:text-blue-400' :
                        'text-gray-300 hover:text-blue-400'
                    ]">
                    {{ __('products') }}
                </a>

                <a href="{{ $this->getHref('contact') }}" wire:navigate class="font-medium transition pb-1 relative"
                    :class="[
                        currentRoute === 'contact' ? 'border-b-2 border-blue-500 text-blue-400' : '',
                        transparent && !scrolled ? 'text-white hover:text-blue-400' :
                        'text-gray-300 hover:text-blue-400'
                    ]">
                    {{ __('contact') }}
                </a>
            </div>

            <!-- Right Side -->
            <div class="flex-1 flex justify-end items-center space-x-4">
                <div class="hidden lg:block">
                    <livewire:components.language-switcher />
                </div>

                <a href="{{ $this->getHref('contact') }}" wire:navigate
                    class="hidden lg:inline-flex items-center space-x-2 px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold rounded-lg transition-all duration-300 shadow-lg hover:shadow-xl hover:scale-105 group">
                    <span>{{ __('get_quote') }}</span>
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>

                <!-- Mobile Menu Button -->
                <button @click="mobileMenuOpen = !mobileMenuOpen"
                    class="lg:hidden w-10 h-10 flex items-center justify-center relative z-[70]">
                    <div class="w-6 h-6 relative">
                        <!-- Üst çizgi -->
                        <span class="absolute left-0 w-full h-0.5 rounded-full transition-all duration-300 ease-in-out"
                            :class="mobileMenuOpen
                                ?
                                'top-[11px] rotate-45 bg-gray-800' :
                                'top-1 rotate-0 ' + (transparent && !scrolled ? 'bg-white' : 'bg-gray-300')"></span>
                        <!-- Orta çizgi -->
                        <span
                            class="absolute left-0 top-[11px] w-full h-0.5 rounded-full transition-all duration-300 ease-in-out"
                            :class="mobileMenuOpen
                                ?
                                'opacity-0 bg-gray-800' :
                                'opacity-100 ' + (transparent && !scrolled ? 'bg-white' : 'bg-gray-300')"></span>
                        <!-- Alt çizgi -->
                        <span class="absolute left-0 w-full h-0.5 rounded-full transition-all duration-300 ease-in-out"
                            :class="mobileMenuOpen
                                ?
                                'top-[11px] -rotate-45 bg-gray-800' :
                                'top-5 rotate-0 ' + (transparent && !scrolled ? 'bg-white' : 'bg-gray-300')"></span>
                    </div>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu - Full Screen Overlay -->
    <div x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0" class="fixed inset-0 z-50 lg:hidden"
        @keydown.escape.window="mobileMenuOpen = false" style="display: none;">
        <!-- Backdrop -->
        <div class="absolute inset-0 bg-black/30 backdrop-blur-sm" @click="mobileMenuOpen = false"></div>

        <!-- Menu Panel -->
        <div x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0"
            x-transition:leave-end="translate-x-full"
            class="absolute right-0 top-0 h-full w-[85%] max-w-sm bg-white shadow-2xl flex flex-col">
            <!-- Header -->
            <div class="flex items-center px-6 py-5 border-b border-gray-100">
                <a href="{{ $this->getHref('home') }}" wire:navigate @click="mobileMenuOpen = false">
                    <img src="/images/yk-logo.png" alt="YK Makina" class="h-8 w-auto">
                </a>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 overflow-y-auto px-4 py-6">
                <ul class="space-y-2">
                    <li>
                        <a href="{{ $this->getHref('home') }}" wire:navigate @click="mobileMenuOpen = false"
                            class="flex items-center px-4 py-3 rounded-xl font-medium transition-all duration-200"
                            :class="(currentRoute === 'home' || currentRoute === '') ?
                            'bg-blue-600 text-white shadow-md shadow-blue-600/30' :
                            'text-gray-700 hover:bg-gray-50'">
                            <div class="w-9 h-9 rounded-lg flex items-center justify-center mr-3"
                                :class="(currentRoute === 'home' || currentRoute === '') ? 'bg-white/20' :
                                'bg-gray-100'">
                                <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                </svg>
                            </div>
                            {{ __('home') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ $this->getHref('about') }}" wire:navigate @click="mobileMenuOpen = false"
                            class="flex items-center px-4 py-3 rounded-xl font-medium transition-all duration-200"
                            :class="currentRoute === 'about'
                                ?
                                'bg-blue-600 text-white shadow-md shadow-blue-600/30' :
                                'text-gray-700 hover:bg-gray-50'">
                            <div class="w-9 h-9 rounded-lg flex items-center justify-center mr-3"
                                :class="currentRoute === 'about' ? 'bg-white/20' : 'bg-gray-100'">
                                <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                            {{ __('about') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ $this->getHref('services') }}" wire:navigate @click="mobileMenuOpen = false"
                            class="flex items-center px-4 py-3 rounded-xl font-medium transition-all duration-200"
                            :class="currentRoute === 'services'
                                ?
                                'bg-blue-600 text-white shadow-md shadow-blue-600/30' :
                                'text-gray-700 hover:bg-gray-50'">
                            <div class="w-9 h-9 rounded-lg flex items-center justify-center mr-3"
                                :class="currentRoute === 'services' ? 'bg-white/20' : 'bg-gray-100'">
                                <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            {{ __('services') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ $this->getHref('products') }}" wire:navigate @click="mobileMenuOpen = false"
                            class="flex items-center px-4 py-3 rounded-xl font-medium transition-all duration-200"
                            :class="currentRoute === 'products'
                                ?
                                'bg-blue-600 text-white shadow-md shadow-blue-600/30' :
                                'text-gray-700 hover:bg-gray-50'">
                            <div class="w-9 h-9 rounded-lg flex items-center justify-center mr-3"
                                :class="currentRoute === 'products' ? 'bg-white/20' : 'bg-gray-100'">
                                <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                            </div>
                            {{ __('products') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ $this->getHref('contact') }}" wire:navigate @click="mobileMenuOpen = false"
                            class="flex items-center px-4 py-3 rounded-xl font-medium transition-all duration-200"
                            :class="currentRoute === 'contact'
                                ?
                                'bg-blue-600 text-white shadow-md shadow-blue-600/30' :
                                'text-gray-700 hover:bg-gray-50'">
                            <div class="w-9 h-9 rounded-lg flex items-center justify-center mr-3"
                                :class="currentRoute === 'contact' ? 'bg-white/20' : 'bg-gray-100'">
                                <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            {{ __('contact') }}
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- Bottom Section -->
            <div class="border-t border-gray-100 px-5 py-5 space-y-4 bg-gray-50/50">
                <!-- Language Switcher - iOS Style Toggle -->
                <div class="flex rounded-lg bg-gray-200/70 p-1">
                    <a href="{{ route('language.switch', 'tr') }}"
                        class="flex-1 flex items-center justify-center space-x-2 px-3 py-2 rounded-md text-sm font-medium transition-all duration-200 {{ app()->getLocale() === 'tr' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-600' }}">
                        <span>🇹🇷</span>
                        <span>Türkçe</span>
                    </a>
                    <a href="{{ route('language.switch', 'en') }}"
                        class="flex-1 flex items-center justify-center space-x-2 px-3 py-2 rounded-md text-sm font-medium transition-all duration-200 {{ app()->getLocale() === 'en' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-600' }}">
                        <span>🇬🇧</span>
                        <span>English</span>
                    </a>
                </div>

                <!-- CTA Button -->
                <a href="{{ $this->getHref('contact') }}"
                    wire:navigate
                    class="hidden lg:inline-flex items-center px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm rounded-lg transition-all duration-300 shadow-lg shadow-blue-600/25 hover:shadow-xl hover:shadow-blue-600/30"
                 >
                     <span>{{ __('get_quote') }}</span>
                     <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                     </svg>
                 </a>


                <!-- Contact Info -->
                <a href="tel:+902626589092"
                    class="flex items-center justify-center text-sm text-gray-500 hover:text-blue-600 transition pt-1">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                    0262 658 90 92
                </a>
            </div>
        </div>
    </div>
</nav>
