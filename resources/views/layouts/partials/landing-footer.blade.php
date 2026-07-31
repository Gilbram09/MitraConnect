<footer class="border-t border-gray-200 bg-white">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-10 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <a href="/" class="flex items-center gap-2">
                    <x-application-logo class="h-8 w-8 text-green-600" />
                    <span class="text-lg font-semibold text-gray-900">MitraConnect</span>
                </a>
                <p class="mt-3 text-sm text-gray-500">
                    Platform pendaftaran mitra untuk pelaku UMKM.
                </p>
            </div>

            <div>
                <h3 class="text-sm font-semibold text-gray-900">Navigasi</h3>
                <ul class="mt-3 space-y-2 text-sm text-gray-500">
                    <li><a href="#about" class="hover:text-gray-900">Tentang</a></li>
                    <li><a href="#manfaat" class="hover:text-gray-900">Manfaat</a></li>
                    <li><a href="#layanan" class="hover:text-gray-900">Layanan</a></li>
                    <li><a href="#cara-gabung" class="hover:text-gray-900">Cara Gabung</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-semibold text-gray-900">Bantuan</h3>
                <ul class="mt-3 space-y-2 text-sm text-gray-500">
                    <li><a href="#testimoni" class="hover:text-gray-900">Testimoni</a></li>
                    <li><a href="#faq" class="hover:text-gray-900">FAQ</a></li>
                    <li><a href="#kontak" class="hover:text-gray-900">Kontak</a></li>
                </ul>
            </div>

            @php $footerContact = \App\Models\Contact::current(); @endphp
            <div>
                <h3 class="text-sm font-semibold text-gray-900">Kontak</h3>
                <ul class="mt-3 space-y-2 text-sm text-gray-500">
                    @if ($footerContact?->email)
                        <li>{{ $footerContact->email }}</li>
                    @endif
                    @if ($footerContact?->phone)
                        <li>{{ $footerContact->phone }}</li>
                    @endif
                </ul>
            </div>
        </div>

        <div class="mt-10 border-t border-gray-200 pt-6 text-sm text-gray-500">
            &copy; {{ now()->year }} MitraConnect. Seluruh hak cipta dilindungi.
        </div>
    </div>
</footer>
