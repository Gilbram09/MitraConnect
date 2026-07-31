<section id="hero" class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8 lg:py-28">
    <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-2">
        <div data-reveal>
            <h1 class="text-4xl font-bold leading-tight tracking-tight text-gray-900 sm:text-5xl">
                {{ $hero->title }}
            </h1>

            @if ($hero->subtitle)
                <p class="mt-6 text-lg text-gray-600">
                    {{ $hero->subtitle }}
                </p>
            @endif

            <div class="mt-8 flex flex-wrap gap-4">
                <a href="{{ route('registration.create') }}" class="inline-flex items-center rounded-lg bg-green-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition-colors duration-150 hover:bg-green-700">
                    {{ $hero->button_text ?? 'Daftar Jadi Mitra' }}
                </a>
                <a href="#about" class="inline-flex items-center rounded-lg border border-gray-300 px-6 py-3 text-sm font-semibold text-gray-700 transition-colors duration-150 hover:bg-gray-50">
                    Pelajari Lebih Lanjut
                </a>
            </div>
        </div>

        @if ($hero->image)
            <img src="{{ asset('storage/'.$hero->image) }}" alt="{{ $hero->title }}" class="aspect-[4/3] w-full rounded-lg border border-gray-200 object-cover" data-reveal loading="eager" fetchpriority="high" decoding="async">
        @else
            <div class="flex aspect-[4/3] items-center justify-center rounded-lg border border-gray-200 bg-gray-50" data-reveal>
                <span class="text-sm text-gray-400">Ilustrasi Hero</span>
            </div>
        @endif
    </div>
</section>
