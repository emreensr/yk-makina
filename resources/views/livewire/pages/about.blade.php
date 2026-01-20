<div>
    <!-- Header Component -->
    <livewire:components.header :transparent="false" />

    <!-- Hero Section -->
    <livewire:components.hero
    :transparentHeader="false"
    imageUrl="https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?q=80&w=2070"
    imageAlt="YK Makina"
    badgeText="{{ __('about_hero_badge') }}"
    title="{{ __('about_hero_title') }}"
    highlight="{{ __('about_hero_title_highlight') }}"
    subtitle="{{ __('about_hero_subtitle') }}"
    description="{{ __('about_hero_desc') }}"
/>


    <!-- Mission & Vision Section -->
    <section class="py-24 bg-white">
        <div class="container mx-auto px-6">
            <div class="max-w-6xl mx-auto">
                <div class="grid lg:grid-cols-2 gap-16">
                    <!-- Mission -->
                    <div class="group">
                        <div class="mb-8">
                            <span class="text-gray-500 text-sm uppercase tracking-[0.3em] font-semibold mb-4 block">01</span>
                            <h2 class="text-4xl lg:text-5xl font-bold text-gray-900">
                                {{ __('mission') ?? 'Misyonumuz' }}
                            </h2>
                        </div>
                        <div class="space-y-6">
                            <p class="text-lg text-gray-700 leading-relaxed">
                                {{ __('mission_text_1') ?? 'Müşterilerimize en yüksek kalitede endüstriyel çözümler sunarak, üretim süreçlerinde verimlilik ve güvenilirlik sağlamak.' }}
                            </p>
                            <p class="text-lg text-gray-700 leading-relaxed">
                                {{ __('mission_text_2') ?? 'ISO standartlarına uygun üretim yaparak, sektörde öncü ve güvenilir bir çözüm ortağı olmak.' }}
                            </p>
                        </div>
                    </div>

                    <!-- Vision -->
                    <div class="group">
                        <div class="mb-8">
                            <span class="text-gray-500 text-sm uppercase tracking-[0.3em] font-semibold mb-4 block">02</span>
                            <h2 class="text-4xl lg:text-5xl font-bold text-gray-900">
                                {{ __('vision') ?? 'Vizyonumuz' }}
                            </h2>
                        </div>
                        <div class="space-y-6">
                            <p class="text-lg text-gray-700 leading-relaxed">
                                {{ __('vision_text_1') ?? 'Türkiye\'nin önde gelen endüstriyel çözüm sağlayıcılarından biri olmak ve uluslararası pazarda tanınan bir marka haline gelmek.' }}
                            </p>
                            <p class="text-lg text-gray-700 leading-relaxed">
                                {{ __('vision_text_2') ?? 'Sürekli inovasyon ve AR-GE çalışmalarıyla sektörde öncü teknolojiler geliştirmek.' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Divider with Quote -->
    <section class="py-20 bg-gray-900">
        <div class="container mx-auto px-6">
            <div class="max-w-4xl mx-auto text-center">
                <blockquote class="text-2xl lg:text-3xl font-light text-white leading-relaxed">
                    "{{ __('quote_text') ?? 'Kalite bizim işimizin temelidir, müşteri memnuniyeti ise en büyük başarımız.' }}"
                </blockquote>
                <div class="mt-8 h-1 w-24 bg-white/30 mx-auto"></div>
            </div>
        </div>
    </section>

    <!-- Company Story Section -->
    <section class="py-32 bg-white">
        <div class="container mx-auto px-6">
            <div class="max-w-4xl mx-auto">
                <!-- Section Header -->
                <div class="text-center mb-16">
                    <span class="text-gray-500 text-sm uppercase tracking-[0.3em] font-semibold mb-4 block">{{ __('our_story') ?? 'Hikayemiz' }}</span>
                    <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-6">
                        {{ __('story_title') ?? 'Başarı Hikayemiz' }}
                    </h2>
                </div>

                <!-- Story Content -->
                <div class="prose prose-lg max-w-none">
                    <p class="text-lg text-gray-700 leading-relaxed mb-6">
                        {{ __('story_p1') ?? 'YK Makina, 2010 yılında Kocaeli\'nde küçük bir atölyede başlayan yolculuğunda, endüstriyel çözümler ve paslanmaz çelik imalat sektöründe önemli bir yer edinmiştir.' }}
                    </p>

                    <p class="text-lg text-gray-700 leading-relaxed mb-6">
                        {{ __('story_p2') ?? 'Kuruluşumuzdan bu yana, müşteri odaklı yaklaşımımız ve kaliteye verdiğimiz önem sayesinde sektörde güvenilir bir marka haline geldik. Her projede mükemmeliyeti hedefleyerek, müşterilerimizin beklentilerini aşmayı başardık.' }}
                    </p>

                    <p class="text-lg text-gray-700 leading-relaxed mb-6">
                        {{ __('story_p3') ?? 'Bugün, 5000 m² kapalı alan üzerine kurulu modern tesisimizde, 50\'yi aşkın uzman personelimizle hizmet vermekteyiz. ISO 9001 belgeli üretim süreçlerimizle, ulusal ve uluslararası standartlara uygun ürünler üretiyoruz.' }}
                    </p>

                    <p class="text-lg text-gray-700 leading-relaxed mb-6">
                        {{ __('story_p4') ?? 'Gıda, kimya, ilaç ve enerji sektörlerinde 500\'ün üzerinde projeye imza attık. Tank sistemleri, karıştırma ekipmanları ve özel proje imalatlarında uzmanlaştık.' }}
                    </p>

                    <p class="text-lg text-gray-700 leading-relaxed">
                        {{ __('story_p5') ?? 'Gelecekte de teknolojiye yatırım yapmaya, AR-GE çalışmalarına devam ederek sektörde öncü olmayı sürdürmeyi hedefliyoruz.' }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer Component -->
    <livewire:components.footer />
</div>
