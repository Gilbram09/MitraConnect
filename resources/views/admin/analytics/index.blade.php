<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Analitik') }}
        </h2>
    </x-slot>

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card label="Kunjungan Landing Page" :value="$landingViews" icon="trending-up" color="green" />
        <x-stat-card label="Pengunjung Unik" :value="$uniqueVisitors" icon="users" color="green" />
        <x-stat-card label="Pendaftaran Masuk" :value="$submissions" icon="clock" color="orange" />
        <x-stat-card label="Tingkat Konversi" :value="$conversionRate.'%'" icon="shield-check" color="green" />
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-5">
        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm lg:col-span-3">
            <h3 class="text-sm font-semibold text-gray-900">Tren Kunjungan (14 Hari Terakhir)</h3>

            @php $maxTrend = max(1, $trend->max('value')); @endphp
            <div class="mt-6 flex h-40 items-end gap-1.5">
                @foreach ($trend as $day)
                    <div class="group relative flex h-full flex-1 items-end">
                        <div class="mx-auto w-full rounded-t bg-green-100 transition-colors group-hover:bg-green-300" style="height: {{ max(4, round($day['value'] / $maxTrend * 100)) }}%">
                        </div>
                        <span class="pointer-events-none absolute -top-6 left-1/2 hidden -translate-x-1/2 rounded bg-gray-900 px-1.5 py-0.5 text-[10px] font-medium text-white group-hover:block">
                            {{ $day['value'] }}
                        </span>
                    </div>
                @endforeach
            </div>
            <div class="mt-2 flex justify-between text-[10px] text-gray-400">
                <span>{{ $trend->first()['label'] }}</span>
                <span>{{ $trend->last()['label'] }}</span>
            </div>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm lg:col-span-2">
            <h3 class="text-sm font-semibold text-gray-900">Funnel Konversi</h3>

            @php $maxFunnel = max(1, collect($funnel)->max('value')); @endphp
            <div class="mt-6 space-y-4">
                @foreach ($funnel as $stage)
                    <div>
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-medium text-gray-700">{{ $stage['label'] }}</span>
                            <span class="font-semibold text-gray-900">{{ $stage['value'] }}</span>
                        </div>
                        <div class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-gray-100">
                            <div class="h-full rounded-full bg-green-600" style="width: {{ max(2, round($stage['value'] / $maxFunnel * 100)) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    @if ($topReferrers->isNotEmpty())
        <div class="mt-6 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-sm font-semibold text-gray-900">Sumber Kunjungan Teratas</h3>
            <ul class="mt-4 divide-y divide-gray-100">
                @foreach ($topReferrers as $referrer)
                    <li class="flex items-center justify-between py-2 text-sm">
                        <span class="truncate text-gray-600">{{ $referrer->referrer }}</span>
                        <span class="ml-4 shrink-0 font-medium text-gray-900">{{ $referrer->total }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
</x-app-layout>
