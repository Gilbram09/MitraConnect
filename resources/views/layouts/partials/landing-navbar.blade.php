<header x-data="{ open: false }" class="sticky top-0 z-40 border-b border-gray-200 bg-white/90 backdrop-blur">
    <nav class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
        <a href="/" class="flex items-center gap-2">
            <x-application-logo class="h-8 w-8 text-green-600" />
            <span class="text-lg font-semibold text-gray-900">MitraConnect</span>
        </a>

        <div class="hidden items-center gap-8 lg:flex">
            <a href="{{ route('home') }}#about" class="text-sm font-medium text-gray-600 transition-colors duration-150 hover:text-gray-900">Tentang</a>
            <a href="{{ route('home') }}#manfaat" class="text-sm font-medium text-gray-600 transition-colors duration-150 hover:text-gray-900">Manfaat</a>
            <a href="{{ route('home') }}#layanan" class="text-sm font-medium text-gray-600 transition-colors duration-150 hover:text-gray-900">Layanan</a>
            <a href="{{ route('home') }}#cara-gabung" class="text-sm font-medium text-gray-600 transition-colors duration-150 hover:text-gray-900">Cara Gabung</a>
            <a href="{{ route('home') }}#testimoni" class="text-sm font-medium text-gray-600 transition-colors duration-150 hover:text-gray-900">Testimoni</a>
            <a href="{{ route('home') }}#faq" class="text-sm font-medium text-gray-600 transition-colors duration-150 hover:text-gray-900">FAQ</a>
            <a href="{{ route('home') }}#kontak" class="text-sm font-medium text-gray-600 transition-colors duration-150 hover:text-gray-900">Kontak</a>
        </div>

        <div class="hidden lg:block">
            <a href="{{ route('registration.create') }}" class="inline-flex items-center rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors duration-150 hover:bg-green-700">
                Daftar Sekarang
            </a>
        </div>

        <button @click="open = ! open" class="text-gray-500 hover:text-gray-700 lg:hidden">
            <svg x-show="! open" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
            </svg>
            <svg x-show="open" x-cloak xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </nav>

    <div x-show="open" x-cloak @click="open = false" class="space-y-1 border-t border-gray-200 bg-white px-4 pb-4 pt-2 lg:hidden">
        <a href="{{ route('home') }}#about" class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-600 transition-colors duration-150 hover:bg-gray-50">Tentang</a>
        <a href="{{ route('home') }}#manfaat" class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-600 transition-colors duration-150 hover:bg-gray-50">Manfaat</a>
        <a href="{{ route('home') }}#layanan" class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-600 transition-colors duration-150 hover:bg-gray-50">Layanan</a>
        <a href="{{ route('home') }}#cara-gabung" class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-600 transition-colors duration-150 hover:bg-gray-50">Cara Gabung</a>
        <a href="{{ route('home') }}#testimoni" class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-600 transition-colors duration-150 hover:bg-gray-50">Testimoni</a>
        <a href="{{ route('home') }}#faq" class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-600 transition-colors duration-150 hover:bg-gray-50">FAQ</a>
        <a href="{{ route('home') }}#kontak" class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-600 transition-colors duration-150 hover:bg-gray-50">Kontak</a>
        <a href="{{ route('registration.create') }}" class="mt-2 block rounded-lg bg-green-600 px-3 py-2 text-center text-sm font-semibold text-white transition-colors duration-150 hover:bg-green-700">
            Daftar Sekarang
        </a>
    </div>
</header>
