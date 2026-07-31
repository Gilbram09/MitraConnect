<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Kelola Cara Gabung') }}
            </h2>
            <a href="{{ route('admin.registration-steps.create') }}" class="inline-flex items-center rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-green-700">
                Tambah Langkah
            </a>
        </div>
    </x-slot>

    @if (session('status'))
        <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            @switch(session('status'))
                @case('step-created')
                    Langkah berhasil ditambahkan.
                    @break
                @case('step-updated')
                    Langkah berhasil diperbarui.
                    @break
                @case('step-deleted')
                    Langkah berhasil dihapus.
                    @break
            @endswitch
        </div>
    @endif

    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">No.</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Judul</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Deskripsi</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($steps as $step)
                    <tr class="transition-colors duration-150 hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-green-50 text-sm font-semibold text-green-700">
                                {{ $step->step }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $step->title }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ Str::limit($step->description, 60) }}</td>
                        <td class="px-6 py-4 text-right text-sm">
                            <a href="{{ route('admin.registration-steps.edit', $step) }}" class="font-medium text-green-600 hover:text-green-700">Edit</a>

                            <form method="post" action="{{ route('admin.registration-steps.destroy', $step) }}" class="inline" onsubmit="return confirm('Hapus langkah ini?')">
                                @csrf
                                @method('delete')
                                <button type="submit" class="ml-4 font-medium text-red-600 hover:text-red-700">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-sm text-gray-500">
                            Belum ada langkah. Klik "Tambah Langkah" untuk menambahkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>
</x-app-layout>
