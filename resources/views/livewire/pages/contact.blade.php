<div class="bg-white min-h-screen">
    <!-- Header -->
    <livewire:components.header :transparent="false" />

    <!-- Hero Section -->
    <livewire:components.hero :transparentHeader="false"
        imageUrl="https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?q=80&w=2070" imageAlt="YK Makina"
        badgeText="{{ __('contact_hero_badge') }}" title="{{ __('contact_hero_title') }}"
        highlight="{{ __('contact_hero_title_highlight') }}" subtitle="{{ __('contact_hero_subtitle') }}"
        description="{{ __('contact_hero_desc') }}" />

    <!-- Main Content -->
    <div class="container mx-auto px-6 py-20">
        <div class="grid lg:grid-cols-2 gap-16 items-start">
            <!-- Left Side - Info -->
            <div class="space-y-8">
                <!-- Heading -->
                <div>
                    <div class="inline-flex items-center space-x-2 px-4 py-2 bg-blue-50 rounded-full mb-4">
                        <div class="w-2 h-2 bg-blue-500 rounded-full animate-pulse"></div>
                        <span class="text-blue-700 text-sm font-semibold">{{ __('contact_badge') ?? 'İletişim' }}</span>
                    </div>
                    <h1 class="text-5xl lg:text-4xl font-bold text-gray-900 mb-2 leading-tight">
                        {{ __('contact_title') ?? 'Bizimle İletişime Geçin' }}
                    </h1>
                    <p class="text-gray-600 leading-relaxed">
                        {{ __('contact_desc') ?? 'Endüstriyel çözümler ve projeleriniz için bizimle iletişime geçebilirsiniz. Uzman ekibimiz size en kısa sürede dönüş yapacaktır.' }}
                    </p>
                </div>

                <!-- Contact Info -->
                <div class="space-y-6">
                    <!-- Address -->
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0 mt-1">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-gray-700 font-medium">
                                {!! __('contact_address') ?? 'Gebze Organize Sanayi Bölgesi<br>Kocaeli, Türkiye' !!}
                            </p>
                        </div>
                    </div>

                    <!-- Phone -->
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0 mt-1">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </div>
                        <div>
                            <a href="tel:+902626589092"
                                class="text-gray-700 font-medium hover:text-blue-600 transition">
                                +90 262 658 9092
                            </a>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0 mt-1">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <a href="mailto:info@ykmakina.com.tr"
                                class="text-gray-700 font-medium hover:text-blue-600 transition">
                                info@ykmakina.com.tr
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Map (Left Column) -->
                <div class="hidden lg:block rounded-2xl overflow-hidden shadow-2xl h-[420px]">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3018.153084656931!2d29.3834623761037!3d40.84656267137367!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14cad9b1f3f48b0d%3A0xf68b61551d5e7e20!2sYk%20Makina%20Kimya!5e0!3m2!1str!2str!4v1768434286239!5m2!1str!2str"
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                        class="transition-all duration-500"></iframe>
                </div>

            </div>

            <!-- Right Side - Modern Form -->
            <div class="relative">
                <!-- Background Decoration -->
                <div class="absolute -top-10 -right-10 w-40 h-40 bg-blue-500/10 rounded-full blur-3xl"></div>
                <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-purple-500/10 rounded-full blur-3xl"></div>

                <div class="relative bg-white rounded-3xl shadow-2xl border border-gray-100 p-8 lg:p-12">
                    <!-- Success Message with Animation -->
                    @if (session()->has('success'))
                        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                            x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 transform scale-90"
                            x-transition:enter-end="opacity-100 transform scale-100"
                            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
                            x-transition:leave-end="opacity-0"
                            class="mb-8 p-6 bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 rounded-xl flex items-start space-x-4 shadow-lg">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                            </div>
                            <div class="flex-1">
                                <p class="text-green-800 font-semibold">{{ session('success') }}</p>
                            </div>
                            <button @click="show = false" class="text-green-600 hover:text-green-800 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    @endif

                    <!-- Form Header -->
                    <div class="mb-8">
                        <div class="inline-flex items-center space-x-2 px-4 py-2 bg-blue-50 rounded-full mb-4">
                            <div class="w-2 h-2 bg-blue-500 rounded-full animate-pulse"></div>
                            <span
                                class="text-blue-700 text-sm font-semibold">{{ __('form_badge') ?? 'İletişim Formu' }}</span>
                        </div>
                        <h3 class="text-2xl lg:text-3xl font-bold text-gray-900">
                            {{ __('form_header') ?? 'Hemen Bize Ulaşın' }}
                        </h3>
                        <p class="text-gray-600 mt-2">
                            {{ __('form_header_desc') ?? 'Formu doldurun, size hemen dönelim' }}</p>
                    </div>

                    <!-- Form  -->
                    <form wire:submit="submit" class="space-y-8" x-data="{
                        step: 1,
                        completedFields: 0,
                        totalFields: 6,
                    }">
                        <!-- Name & Email Row -->
                        <div class="grid md:grid-cols-2 gap-6">
                            <!-- Name Field with Animation -->
                            <div class="group">
                                <label for="name"
                                    class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-blue-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    {{ __('form_name') ?? 'Ad Soyad' }}
                                    <span class="text-red-500 ml-1">*</span>
                                </label>
                                <div class="relative">
                                    <input type="text" wire:model.live="name" id="name"
                                        class="w-full px-6 py-4 bg-gray-50 border-2 border-gray-200 rounded-xl focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all duration-300 outline-none group-hover:border-gray-300"
                                        placeholder="{{ __('form_name_placeholder') ?? 'Adınız ve soyadınız' }}">
                                    <div class="absolute right-4 top-1/2 -translate-y-1/2">
                                        <div x-show="$wire.name.length > 0" x-transition
                                            class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center">
                                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                                @error('name')
                                    <p class="mt-2 text-sm text-red-600 flex items-center" x-transition>
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Email Field -->
                            <div class="group">
                                <label for="email"
                                    class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-blue-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                    {{ __('form_email') ?? 'E-posta' }}
                                    <span class="text-red-500 ml-1">*</span>
                                </label>
                                <div class="relative">
                                    <input type="email" wire:model.live="email" id="email"
                                        class="w-full px-6 py-4 bg-gray-50 border-2 border-gray-200 rounded-xl focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all duration-300 outline-none group-hover:border-gray-300"
                                        placeholder="{{ __('form_email_placeholder') ?? 'ornek@mail.com' }}">
                                    <div class="absolute right-4 top-1/2 -translate-y-1/2">
                                        <div x-show="$wire.email.length > 0 && !$wire.errors.email" x-transition
                                            class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center">
                                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                                @error('email')
                                    <p class="mt-2 text-sm text-red-600 flex items-center" x-transition>
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>

                        <!-- Phone & Subject Row -->
                        <div class="grid md:grid-cols-2 gap-6">
                            <!-- Phone Field -->
                            <div class="group">
                                <label for="phone"
                                    class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-blue-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                    {{ __('form_phone') ?? 'Telefon' }}
                                    <span class="text-red-500 ml-1">*</span>
                                </label>
                                <input type="tel" wire:model.live="phone" id="phone"
                                    class="w-full px-6 py-4 bg-gray-50 border-2 border-gray-200 rounded-xl focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all duration-300 outline-none group-hover:border-gray-300"
                                    placeholder="{{ __('form_phone_placeholder') ?? '0532 123 45 67' }}">
                                @error('phone')
                                    <p class="mt-2 text-sm text-red-600 flex items-center" x-transition>
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Subject Field -->
                            <div class="group">
                                <label for="subject"
                                    class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-blue-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                    </svg>
                                    {{ __('form_subject') ?? 'Konu' }}
                                    <span class="text-red-500 ml-1">*</span>
                                </label>
                                <div class="relative">
                                    <select wire:model.live="subject" id="subject"
                                        class="w-full px-6 py-4 bg-gray-50 border-2 border-gray-200 rounded-xl focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all duration-300 outline-none appearance-none cursor-pointer group-hover:border-gray-300">
                                        <option value="">{{ __('form_subject_select') ?? 'Bir konu seçin' }}
                                        </option>
                                        <option value="{{ __('form_subject_quote') ?? 'Teklif Talebi' }}">
                                            {{ __('form_subject_quote') ?? 'Teklif Talebi' }}</option>
                                        <option value="{{ __('form_subject_support') ?? 'Teknik Destek' }}">
                                            {{ __('form_subject_support') ?? 'Teknik Destek' }}</option>
                                        <option value="{{ __('form_subject_info') ?? 'Bilgi Alma' }}">
                                            {{ __('form_subject_info') ?? 'Bilgi Alma' }}</option>
                                        <option value="{{ __('form_subject_partnership') ?? 'İş Birliği' }}">
                                            {{ __('form_subject_partnership') ?? 'İş Birliği' }}</option>
                                        <option value="{{ __('form_subject_other') ?? 'Diğer' }}">
                                            {{ __('form_subject_other') ?? 'Diğer' }}</option>
                                    </select>
                                    <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                </div>
                                @error('subject')
                                    <p class="mt-2 text-sm text-red-600 flex items-center" x-transition>
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>

                        <!-- Message Field -->
                        <div class="group">
                            <label for="message"
                                class="block text-sm font-semibold text-gray-700 mb-2 flex items-center justify-between">
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-blue-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                                    </svg>
                                    {{ __('form_message') ?? 'Mesajınız' }}
                                    <span class="text-red-500 ml-1">*</span>
                                </span>
                                <span class="text-xs text-gray-500" x-text="$wire.message.length + ' / 500'"></span>
                            </label>
                            <textarea wire:model.live="message" id="message" rows="5" maxlength="500"
                                class="w-full px-6 py-4 bg-gray-50 border-2 border-gray-200 rounded-xl focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all duration-300 outline-none resize-none group-hover:border-gray-300"
                                placeholder="{{ __('form_message_placeholder') ?? 'Mesajınızı buraya yazın...' }}"></textarea>
                            @error('message')
                                <p class="mt-2 text-sm text-red-600 flex items-center" x-transition>
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                        <!-- Submit Button with Loading State -->
                        <div class="pt-4">
                            <button type="submit" wire:loading.attr="disabled"
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-8 rounded-lg text-center transition-all shadow-lg hover:shadow-xl inline-flex cursor-pointer items-center justify-center space-x-2 disabled:opacity-50 disabled:cursor-not-allowed">

                                <!-- Normal state -->
                                <span wire:loading.remove class="inline-flex items-center justify-center space-x-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                    </svg>
                                    <span>{{ __('form_submit') ?? 'Mesajı Gönder' }}</span>
                                </span>

                                <!-- Loading state -->
                                <span wire:loading class="inline-flex items-center justify-center space-x-2">
                                    <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10"
                                            stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor"
                                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                        </path>
                                    </svg>
                                    <span>{{ __('form_sending') ?? 'Gönderiliyor...' }}</span>
                                </span>

                            </button>
                        </div>

                    </form>
                </div>
            </div>

            <div class="lg:hidden rounded-2xl overflow-hidden shadow-2xl h-[420px]">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3018.153084656931!2d29.3834623761037!3d40.84656267137367!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14cad9b1f3f48b0d%3A0xf68b61551d5e7e20!2sYk%20Makina%20Kimya!5e0!3m2!1str!2str!4v1768434286239!5m2!1str!2str"
                    width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                    class="transition-all duration-500"></iframe>
            </div>
        </div>
    </div>



    <!-- Footer -->
    <livewire:components.footer />
</div>
