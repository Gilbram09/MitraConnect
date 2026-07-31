@if ($services->isNotEmpty())
    <section id="layanan" class="border-t border-gray-200 bg-gray-50">
        <div class="mx-auto max-w-5xl px-4 py-20 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center" data-reveal>
                <h2 class="text-3xl font-bold tracking-tight text-gray-900">Layanan Kami</h2>
                <p class="mt-4 text-gray-600">Dukungan yang kami sediakan untuk setiap mitra.</p>
            </div>

            <div class="mt-12 divide-y divide-gray-200 border-y border-gray-200">
                @foreach ($services as $service)
                    <div class="flex items-center gap-6 py-8 transition-colors duration-150 hover:bg-white" data-reveal>
                        <span class="hidden w-12 shrink-0 text-3xl font-bold text-gray-200 sm:block">{{ sprintf('%02d', $loop->iteration) }}</span>
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-green-50 text-green-600">
                            <x-icon :name="$service->icon" class="h-5 w-5" />
                        </span>
                        <div>
                            <h3 class="text-base font-semibold text-gray-900">{{ $service->title }}</h3>
                            @if ($service->description)
                                <p class="mt-1 text-sm text-gray-600">{{ $service->description }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
