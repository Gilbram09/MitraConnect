<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Kontak') }}
        </h2>
    </x-slot>

    <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-8">
        <div class="max-w-xl">
            <header>
                <h3 class="text-lg font-medium text-gray-900">Contact Section</h3>
                <p class="mt-1 text-sm text-gray-600">
                    Informasi ini tampil di bagian "Hubungi Kami" halaman landing.
                </p>
            </header>

            <form method="post" action="{{ route('admin.contact.update') }}" class="mt-6 space-y-6">
                @csrf
                @method('put')

                <div>
                    <x-input-label for="phone" value="Telepon" />
                    <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $contact->phone)" />
                    <x-input-error class="mt-2" :messages="$errors->get('phone')" />
                </div>

                <div>
                    <x-input-label for="email" value="Email" />
                    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $contact->email)" />
                    <x-input-error class="mt-2" :messages="$errors->get('email')" />
                </div>

                <div>
                    <x-input-label for="address" value="Alamat" />
                    <x-textarea id="address" name="address" rows="2" class="mt-1">{{ old('address', $contact->address) }}</x-textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('address')" />
                </div>

                <div>
                    <x-input-label for="maps" value="Google Maps Embed URL" />
                    <x-text-input id="maps" name="maps" type="text" class="mt-1 block w-full" :value="old('maps', $contact->maps)" placeholder="https://www.google.com/maps/embed?..." />
                    <p class="mt-1 text-xs text-gray-500">Opsional. Ambil dari Google Maps &rarr; Share &rarr; Embed a map &rarr; salin URL di dalam atribut src.</p>
                    <x-input-error class="mt-2" :messages="$errors->get('maps')" />
                </div>

                <div class="flex items-center gap-4">
                    <x-primary-button>{{ __('Simpan') }}</x-primary-button>

                    @if (session('status') === 'contact-updated')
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
