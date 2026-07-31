<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Tentang Kami') }}
        </h2>
    </x-slot>

    <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-8">
        <div class="max-w-xl">
            <header>
                <h3 class="text-lg font-medium text-gray-900">About Section</h3>
                <p class="mt-1 text-sm text-gray-600">
                    Konten ini tampil di bagian "Tentang Kami" halaman landing.
                </p>
            </header>

            <form method="post" action="{{ route('admin.about.update') }}" class="mt-6 space-y-6" enctype="multipart/form-data">
                @csrf
                @method('put')

                <div>
                    <x-input-label for="title" value="Judul" />
                    <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $about->title)" required autofocus />
                    <x-input-error class="mt-2" :messages="$errors->get('title')" />
                </div>

                <div>
                    <x-input-label for="description" value="Deskripsi" />
                    <x-textarea id="description" name="description" rows="5" class="mt-1">{{ old('description', $about->description) }}</x-textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('description')" />
                </div>

                <div>
                    <x-input-label for="image" value="Gambar" />

                    @if ($about->image)
                        <img src="{{ asset('storage/'.$about->image) }}" alt="Tentang Kami" class="mt-2 h-32 w-auto rounded-lg border border-gray-200 object-cover">
                    @endif

                    <input id="image" name="image" type="file" accept="image/*" class="mt-2 block w-full text-sm text-gray-600 file:mr-4 file:rounded-lg file:border-0 file:bg-gray-100 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-gray-700 hover:file:bg-gray-200">
                    <x-input-error class="mt-2" :messages="$errors->get('image')" />
                </div>

                <div class="flex items-center gap-4">
                    <x-primary-button>{{ __('Simpan') }}</x-primary-button>

                    @if (session('status') === 'about-updated')
                        <p
                            x-data="{ show: true }"
                            x-show="show"
                            x-transition
                            x-init="setTimeout(() => show = false, 2000)"
                            class="text-sm text-gray-600"
                        >{{ __('Tersimpan.') }}</p>
                    @endif
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
