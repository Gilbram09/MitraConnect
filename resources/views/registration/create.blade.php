<x-landing-layout>
    <section class="mx-auto max-w-2xl px-4 py-20 sm:px-6 lg:px-8">
        <div class="text-center" data-reveal>
            <h1 class="text-3xl font-bold tracking-tight text-gray-900">Daftar Jadi Mitra</h1>
            <p class="mt-4 text-gray-600">Lengkapi formulir berikut untuk memulai proses pendaftaran sebagai mitra MitraConnect.</p>
        </div>

        <div class="mt-10 rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:p-8" data-reveal>
            <form method="post" action="{{ route('registration.store') }}" class="space-y-6">
                @csrf

                <div>
                    <x-input-label for="name" value="Nama Lengkap" />
                    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name')" required autofocus />
                    <x-input-error class="mt-2" :messages="$errors->get('name')" />
                </div>

                <div>
                    <x-input-label for="business_name" value="Nama Usaha" />
                    <x-text-input id="business_name" name="business_name" type="text" class="mt-1 block w-full" :value="old('business_name')" required />
                    <x-input-error class="mt-2" :messages="$errors->get('business_name')" />
                </div>

                <div>
                    <x-input-label for="category" value="Kategori Usaha" />
                    <select id="category" name="category" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500" required>
                        <option value="">Pilih kategori</option>
                        @foreach (\App\Models\PartnerRegistration::CATEGORIES as $category)
                            <option value="{{ $category }}" @selected(old('category') === $category)>{{ $category }}</option>
                        @endforeach
                    </select>
                    <x-input-error class="mt-2" :messages="$errors->get('category')" />
                </div>

                <div>
                    <x-input-label for="email" value="Email" />
                    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email')" required />
                    <x-input-error class="mt-2" :messages="$errors->get('email')" />
                </div>

                <div>
                    <x-input-label for="phone" value="Nomor Telepon" />
                    <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone')" required />
                    <x-input-error class="mt-2" :messages="$errors->get('phone')" />
                </div>

                <div>
                    <x-input-label for="address" value="Alamat Usaha" />
                    <x-textarea id="address" name="address" rows="3" class="mt-1">{{ old('address') }}</x-textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('address')" />
                </div>

                <x-primary-button class="w-full justify-center py-3">
                    {{ __('Kirim Pendaftaran') }}
                </x-primary-button>
            </form>
        </div>
    </section>
</x-landing-layout>
