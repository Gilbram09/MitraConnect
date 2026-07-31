<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detail Pendaftaran') }}
            </h2>
            <a href="{{ route('admin.registrations.index') }}" class="text-sm text-gray-600 hover:text-gray-900">&larr; Kembali</a>
        </div>
    </x-slot>

    @if (session('status') === 'registration-updated')
        <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            Status pendaftaran berhasil diperbarui.
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm lg:col-span-2">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-900">{{ $registration->name }}</h3>
                <x-status-badge :status="$registration->status" />
            </div>

            <dl class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">Nama Usaha</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $registration->business_name }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">Kategori</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $registration->category }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">Email</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $registration->email }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">Telepon</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $registration->phone }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">Alamat</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $registration->address }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">Tanggal Daftar</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $registration->created_at->format('d M Y, H:i') }}</dd>
                </div>
            </dl>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-sm font-semibold text-gray-900">Ubah Status</h3>

            <form method="post" action="{{ route('admin.registrations.status', $registration) }}" class="mt-4 space-y-4">
                @csrf
                @method('put')

                <select name="status" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">
                    @foreach (\App\Models\PartnerRegistration::STATUSES as $key => $label)
                        <option value="{{ $key }}" @selected($registration->status === $key)>{{ $label }}</option>
                    @endforeach
                </select>

                <x-primary-button class="w-full justify-center">
                    {{ __('Simpan Status') }}
                </x-primary-button>
            </form>
        </div>
    </div>
</x-app-layout>
