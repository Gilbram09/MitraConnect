@if ($benefits->isNotEmpty())
    <section id="manfaat" class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center" data-reveal>
            <h2 class="text-3xl font-bold tracking-tight text-gray-900">Kenapa Bergabung dengan MitraConnect</h2>
            <p class="mt-4 text-gray-600">Berbagai manfaat yang akan Anda dapatkan sebagai mitra.</p>
        </div>

        <div class="mt-14 grid grid-cols-1 gap-x-8 gap-y-10 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($benefits as $benefit)
                <div data-reveal>
                    <span class="flex h-11 w-11 items-center justify-center rounded-full border border-green-200 text-green-600">
                        <x-icon :name="$benefit->icon" class="h-5 w-5" />
                    </span>
                    <h3 class="mt-4 text-base font-semibold text-gray-900">{{ $benefit->title }}</h3>
                    @if ($benefit->description)
                        <p class="mt-2 text-sm text-gray-600">{{ $benefit->description }}</p>
                    @endif
                </div>
            @endforeach
        </div>
    </section>
@endif
