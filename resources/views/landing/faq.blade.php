@if ($faqs->isNotEmpty())
    <section id="faq" class="mx-auto max-w-4xl px-4 py-20 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center" data-reveal>
            <h2 class="text-3xl font-bold tracking-tight text-gray-900">Pertanyaan Umum</h2>
            <p class="mt-4 text-gray-600">Jawaban atas pertanyaan yang sering diajukan calon mitra.</p>
        </div>

        <div class="mt-12 divide-y divide-gray-200 rounded-lg border border-gray-200 bg-white" data-reveal>
            @foreach ($faqs as $faq)
                <div x-data="{ open: false }" class="p-6">
                    <button @click="open = ! open" class="flex w-full items-center justify-between text-left">
                        <span class="text-sm font-semibold text-gray-900">{{ $faq->question }}</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 text-gray-500 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                        </svg>
                    </button>
                    <p x-show="open" x-cloak x-transition class="mt-3 text-sm text-gray-600">{{ $faq->answer }}</p>
                </div>
            @endforeach
        </div>
    </section>
@endif
