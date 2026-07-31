@if ($testimonials->isNotEmpty())
    <section id="testimoni" class="border-t border-gray-200 bg-gray-50">
        <div class="mx-auto max-w-3xl px-4 py-20 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center" data-reveal>
                <h2 class="text-3xl font-bold tracking-tight text-gray-900">Apa Kata Mitra Kami</h2>
                <p class="mt-4 text-gray-600">Cerita dari mitra yang telah bergabung.</p>
            </div>

            <div
                class="relative mt-12"
                data-reveal
                x-data="{
                    active: 0,
                    total: {{ $testimonials->count() }},
                    timer: null,
                    start() {
                        if (this.total < 2) return;
                        this.timer = setInterval(() => { this.active = (this.active + 1) % this.total }, 3000);
                    },
                    stop() { clearInterval(this.timer) },
                    goTo(index) { this.active = index; this.stop(); this.start(); },
                }"
                x-init="start()"
                @mouseenter="stop()"
                @mouseleave="start()"
            >
                <div class="relative overflow-hidden rounded-lg border border-gray-200 bg-white px-8 pb-8 pt-10 sm:px-12 sm:pt-12">
                    <svg class="h-8 w-8 text-green-100" fill="currentColor" viewBox="0 0 32 32" aria-hidden="true">
                        <path d="M9.352 4C4.456 7.456 1 13.12 1 19.36c0 5.088 3.072 8.064 6.624 8.064 3.264 0 5.856-2.688 5.856-5.856 0-3.168-2.304-5.472-5.184-5.472-.576 0-1.248.096-1.44.192.48-3.264 3.456-7.104 6.528-9.024L9.352 4zm16.512 0c-4.896 3.456-8.352 9.12-8.352 15.36 0 5.088 3.072 8.064 6.624 8.064 3.264 0 5.856-2.688 5.856-5.856 0-3.168-2.304-5.472-5.184-5.472-.576 0-1.248.096-1.44.192.48-3.264 3.456-7.104 6.528-9.024L25.864 4z"/>
                    </svg>

                    <div class="relative -mt-4 min-h-[132px] sm:min-h-[112px]">
                        @foreach ($testimonials as $index => $testimonial)
                            <div
                                x-show="active === {{ $index }}"
                                x-transition:enter="transition ease-out duration-500"
                                x-transition:enter-start="opacity-0"
                                x-transition:enter-end="opacity-100"
                                x-cloak
                            >
                                <p class="text-lg text-gray-700">{{ $testimonial->review }}</p>
                                <div class="mt-6 flex items-center gap-3">
                                    @if ($testimonial->photo)
                                        <img src="{{ asset('storage/'.$testimonial->photo) }}" alt="{{ $testimonial->name }}" class="h-10 w-10 rounded-full border border-gray-200 object-cover" loading="lazy" decoding="async">
                                    @else
                                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-green-50 text-sm font-semibold text-green-700">
                                            {{ collect(explode(' ', $testimonial->name))->map(fn ($part) => $part[0])->implode('') }}
                                        </span>
                                    @endif
                                    <div>
                                        <p class="text-sm font-semibold text-gray-900">{{ $testimonial->name }}</p>
                                        @if ($testimonial->business)
                                            <p class="text-sm text-gray-500">{{ $testimonial->business }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                @if ($testimonials->count() > 1)
                    <div class="mt-6 flex items-center justify-center gap-2">
                        @foreach ($testimonials as $index => $testimonial)
                            <button
                                @click="goTo({{ $index }})"
                                class="h-1 w-8 overflow-hidden rounded-full bg-gray-200"
                                aria-label="Lihat testimoni {{ $testimonial->name }}"
                            >
                                <template x-if="active === {{ $index }}">
                                    <span class="testimonial-progress-fill block h-full w-full origin-left bg-green-600"></span>
                                </template>
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>
@endif
