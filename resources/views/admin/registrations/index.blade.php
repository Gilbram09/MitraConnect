<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pendaftaran Mitra') }}
        </h2>
    </x-slot>

    <div class="mb-4 flex flex-wrap gap-2">
        <a href="{{ route('admin.registrations.index') }}" class="rounded-lg px-3 py-1.5 text-sm font-medium transition-colors duration-150 {{ is_null($activeStatus) ? 'bg-green-600 text-white' : 'bg-white border border-gray-300 text-gray-600 hover:bg-gray-50' }}">
            Semua
        </a>
        @foreach (\App\Models\PartnerRegistration::STATUSES as $key => $label)
            <a href="{{ route('admin.registrations.index', ['status' => $key]) }}" class="rounded-lg px-3 py-1.5 text-sm font-medium transition-colors duration-150 {{ $activeStatus === $key ? 'bg-green-600 text-white' : 'bg-white border border-gray-300 text-gray-600 hover:bg-gray-50' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Usaha</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Kategori</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Tanggal</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($registrations as $registration)
                    <tr class="transition-colors duration-150 hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $registration->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $registration->business_name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $registration->category }}</td>
                        <td class="px-6 py-4">
                            <x-status-badge :status="$registration->status" />
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $registration->created_at->format('d M Y') }}</td>
                        <td class="px-6 py-4 text-right text-sm">
                            <a href="{{ route('admin.registrations.show', $registration) }}" class="font-medium text-green-600 hover:text-green-700">Lihat</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-sm text-gray-500">
                            Belum ada pendaftaran mitra.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>
</x-app-layout>
