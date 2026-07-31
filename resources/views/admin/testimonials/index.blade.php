<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Kelola Testimoni') }}
            </h2>
            <a href="{{ route('admin.testimonials.create') }}" class="inline-flex items-center rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-green-700">
                Tambah Testimoni
            </a>
        </div>
    </x-slot>

    @if (session('status'))
        <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            @switch(session('status'))
                @case('testimonial-created')
                    Testimoni berhasil ditambahkan.
                    @break
                @case('testimonial-updated')
                    Testimoni berhasil diperbarui.
                    @break
                @case('testimonial-deleted')
                    Testimoni berhasil dihapus.
                    @break
            @endswitch
        </div>
    @endif

    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Foto</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Usaha</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Ulasan</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($testimonials as $testimonial)
                    <tr class="transition-colors duration-150 hover:bg-gray-50">
                        <td class="px-6 py-4">
                            @if ($testimonial->photo)
                                <img src="{{ asset('storage/'.$testimonial->photo) }}" alt="{{ $testimonial->name }}" class="h-9 w-9 rounded-full border border-gray-200 object-cover">
                            @else
                                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-green-50 text-sm font-semibold text-green-700">
                                    {{ collect(explode(' ', $testimonial->name))->map(fn ($part) => $part[0])->implode('') }}
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $testimonial->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $testimonial->business }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ Str::limit($testimonial->review, 50) }}</td>
                        <td class="px-6 py-4 text-right text-sm">
                            <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="font-medium text-green-600 hover:text-green-700">Edit</a>

                            <form method="post" action="{{ route('admin.testimonials.destroy', $testimonial) }}" class="inline" onsubmit="return confirm('Hapus testimoni ini?')">
                                @csrf
                                @method('delete')
                                <button type="submit" class="ml-4 font-medium text-red-600 hover:text-red-700">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-sm text-gray-500">
                            Belum ada testimoni. Klik "Tambah Testimoni" untuk menambahkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>
</x-app-layout>
