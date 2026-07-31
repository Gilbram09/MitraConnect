<x-landing-layout>
    <section class="mx-auto max-w-xl px-4 py-24 text-center sm:px-6 lg:px-8">
        <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-green-50 text-green-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
            </svg>
        </span>

        <h1 class="mt-6 text-3xl font-bold tracking-tight text-gray-900">Pendaftaran Berhasil Dikirim</h1>
        <p class="mt-4 text-gray-600">
            Terima kasih telah mendaftar sebagai mitra MitraConnect. Tim kami akan meninjau data Anda dan
            menghubungi Anda melalui email atau telepon dalam beberapa hari kerja.
        </p>

        <a href="{{ route('home') }}" class="mt-8 inline-flex items-center rounded-lg bg-green-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition-colors duration-150 hover:bg-green-700">
            Kembali ke Beranda
        </a>
    </section>
</x-landing-layout>
