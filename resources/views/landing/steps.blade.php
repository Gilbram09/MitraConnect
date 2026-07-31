@if ($steps->isNotEmpty())
    <section id="cara-gabung" class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center" data-reveal>
            <h2 class="text-3xl font-bold tracking-tight text-gray-900">Cara Bergabung</h2>
            <p class="mt-4 text-gray-600">Beberapa langkah mudah untuk menjadi mitra MitraConnect.</p>
        </div>

        <div class="relative mt-14">
            <div class="pointer-events-none absolute left-[12.5%] right-[12.5%] top-5 hidden h-px bg-gray-200 lg:block"></div>

            <div class="relative grid grid-cols-1 gap-x-8 gap-y-10 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($steps as $step)
                    <div class="flex flex-col items-center text-center" data-reveal>
                        <span class="relative z-10 flex h-10 w-10 items-center justify-center rounded-full bg-green-600 text-sm font-semibold text-white ring-4 ring-white">
                            {{ $step->step }}
                        </span>
                        <h3 class="mt-4 text-base font-semibold text-gray-900">{{ $step->title }}</h3>
                        @if ($step->description)
                            <p class="mt-2 text-sm text-gray-600">{{ $step->description }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mt-14 text-center" data-reveal>
            <a href="{{ route('registration.create') }}" class="inline-flex items-center rounded-lg bg-green-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition-colors duration-150 hover:bg-green-700">
                Daftar Jadi Mitra Sekarang
            </a>
        </div>
    </section>
@endif
