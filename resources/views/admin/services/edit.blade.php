<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Layanan') }}
        </h2>
    </x-slot>

    <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-8">
        <div class="max-w-xl">
            <form method="post" action="{{ route('admin.services.update', $service) }}">
                @csrf
                @method('put')

                <x-admin.icon-card-form :item="$service" />

                <div class="mt-6 flex items-center gap-4">
                    <x-primary-button>{{ __('Simpan') }}</x-primary-button>
                    <a href="{{ route('admin.services.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
