<div class="relative" x-data="{ open: false }">
    <button
        @click="open = !open"
        class="flex items-center space-x-2 px-3 py-2 text-white border hover:text-gray-900 transition-colors rounded-lg hover:bg-gray-50"
    >
        {{-- <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/>
        </svg> --}}
        <span class="text-xl leading-none">
            {{ app()->getLocale() === 'tr' ? '🇹🇷' : '🇬🇧' }}
        </span>

        <span class="font-semibold text-sm uppercase">{{ app()->getLocale() }}</span>
        <svg
            class="w-4 h-4 transition-transform"
            :class="open ? 'rotate-180' : ''"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
        >
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>

    <div
        x-show="open"
        @click.away="open = false"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="absolute right-0 mt-2 w-40 bg-white border border-gray-200 rounded-lg shadow-xl z-50 overflow-hidden"
    >

            <a href="{{ route('language.switch', 'tr') }}"
            class="w-full px-4 py-3 text-left hover:bg-gray-50 transition-colors flex items-center space-x-3 {{ app()->getLocale() === 'tr' ? 'bg-gray-100 font-semibold' : '' }} block"
        >
            <span class="text-2xl">🇹🇷</span>
            <span class="text-sm">Türkçe</span>
            @if(app()->getLocale() === 'tr')
                <svg class="w-4 h-4 ml-auto text-gray-900" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                </svg>
            @endif
        </a>

        <div class="border-t border-gray-100"></div>


            <a href="{{ route('language.switch', 'en') }}"
            class="w-full px-4 py-3 text-left hover:bg-gray-50 transition-colors flex items-center space-x-3 {{ app()->getLocale() === 'en' ? 'bg-gray-100 font-semibold' : '' }} block"
        >
            <span class="text-2xl">🇬🇧</span>
            <span class="text-sm">English</span>
            @if(app()->getLocale() === 'en')
                <svg class="w-4 h-4 ml-auto text-gray-900" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                </svg>
            @endif
        </a>
    </div>
</div>
