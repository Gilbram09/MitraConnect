<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card label="Total Pendaftaran" :value="$totalRegistrations" icon="users" color="green" />
        <x-stat-card label="Menunggu" :value="$pendingRegistrations" icon="clock" color="orange" />
        <x-stat-card label="Disetujui" :value="$approvedRegistrations" icon="shield-check" color="green" />
        <x-stat-card label="Ditolak" :value="$rejectedRegistrations" icon="x-circle" color="red" />
    </div>

    <div class="mt-6 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
            <h3 class="text-sm font-semibold text-gray-900">Pendaftaran Terbaru</h3>
            <a href="{{ route('admin.registrations.index') }}" class="text-sm font-medium text-green-600 hover:text-green-700">Lihat semua</a>
        </div>

        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Usaha</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Tanggal</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($recentRegistrations as $registration)
                    <tr>
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $registration->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $registration->business_name }}</td>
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
                        <td colspan="5" class="px-6 py-8 text-center text-sm text-gray-500">
                            Belum ada pendaftaran mitra.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
