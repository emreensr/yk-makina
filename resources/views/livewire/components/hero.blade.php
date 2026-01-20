<div>
    {{-- Hero --}}
    <div class="relative h-[60vh] bg-gradient-to-br {{ $from }} {{ $via }} {{ $to }} overflow-hidden">
        <div class="absolute inset-0 opacity-20"
             style="background-image: radial-gradient(circle, #ffffff 1px, transparent 1px);
                    background-size: 50px 50px;"></div>

        @if($showAnimatedBlobs)
            <div class="absolute top-20 left-10 w-72 h-72 bg-blue-500/10 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute bottom-20 right-10 w-96 h-96 bg-purple-500/10 rounded-full blur-3xl animate-pulse"
                 style="animation-delay: 1s;"></div>
        @endif

        <div class="relative z-10 container mx-auto px-6 h-full flex items-center justify-center text-center">
            <div class="max-w-4xl">
                @if($badgeText !== '')
                    <div class="inline-flex items-center space-x-2 px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full mb-6 border border-white/20">
                        <div class="w-2 h-2 bg-blue-400 rounded-full animate-pulse"></div>
                        <span class="text-white text-sm font-semibold uppercase tracking-wider">
                            {{ $badgeText }}
                        </span>
                    </div>
                @endif

                <!-- Title -->
            <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight">
                {{ $title }}
                @if($highlight)
                    <span class="text-blue-400 block sm:inline">{{ $highlight }}</span>
                @endif
            </h1>

                @if($description !== '')
                    <p class="text-xl text-gray-300 max-w-2xl mx-auto">
                        {{ $description }}
                    </p>
                @endif
            </div>
        </div>
    </div>
</div>
