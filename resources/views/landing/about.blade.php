<section id="about" class="border-t border-gray-200 bg-gray-50">
    <div class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-2">
            @if ($about->image)
                <img src="{{ asset('storage/'.$about->image) }}" alt="{{ $about->title }}" class="order-2 aspect-[4/3] w-full rounded-lg border border-gray-200 object-cover lg:order-1" data-reveal loading="lazy" decoding="async">
            @else
                <div class="order-2 flex aspect-[4/3] items-center justify-center rounded-lg border border-gray-200 bg-white lg:order-1" data-reveal>
                    <span class="text-sm text-gray-400">Ilustrasi Tentang Kami</span>
                </div>
            @endif

            <div class="order-1 lg:order-2" data-reveal>
                <h2 class="text-3xl font-bold tracking-tight text-gray-900">{{ $about->title }}</h2>

                @if ($about->description)
                    <p class="mt-4 text-gray-600">
                        {{ $about->description }}
                    </p>
                @endif
            </div>
        </div>
    </div>
</section>
