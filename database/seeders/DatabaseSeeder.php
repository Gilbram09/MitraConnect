<?php

namespace Database\Seeders;

use App\Models\AboutSection;
use App\Models\Benefit;
use App\Models\Contact;
use App\Models\Faq;
use App\Models\HeroSection;
use App\Models\RegistrationStep;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@mitraconnect.test',
            'password' => Hash::make('password'),
        ]);

        HeroSection::firstOrCreate([], [
            'title' => 'Kembangkan Bisnis Anda Bersama MitraConnect',
            'subtitle' => 'Platform pendaftaran mitra untuk pelaku UMKM. Bergabung dan dapatkan akses ke jaringan mitra bisnis terpercaya.',
            'button_text' => 'Daftar Jadi Mitra',
            'image' => file_exists(storage_path('app/public/hero/hero-demo.png')) ? 'hero/hero-demo.png' : null,
        ]);

        AboutSection::firstOrCreate([], [
            'title' => 'Tentang MitraConnect',
            'description' => 'MitraConnect adalah platform yang menghubungkan pelaku UMKM dengan program kemitraan bisnis. Kami membantu mitra bertumbuh melalui pendampingan, akses jaringan, dan dukungan promosi yang tepat sasaran.',
            'image' => file_exists(storage_path('app/public/about/about-demo.jpg')) ? 'about/about-demo.jpg' : null,
        ]);

        if (Benefit::count() === 0) {
            Benefit::insert([
                ['icon' => 'trending-up', 'title' => 'Pertumbuhan Bisnis', 'description' => 'Dukungan strategi untuk mengembangkan usaha Anda.', 'created_at' => now(), 'updated_at' => now()],
                ['icon' => 'users', 'title' => 'Jaringan Mitra', 'description' => 'Terhubung dengan komunitas mitra UMKM lainnya.', 'created_at' => now(), 'updated_at' => now()],
                ['icon' => 'shield-check', 'title' => 'Terpercaya', 'description' => 'Program kemitraan yang transparan dan aman.', 'created_at' => now(), 'updated_at' => now()],
                ['icon' => 'support', 'title' => 'Pendampingan', 'description' => 'Dukungan tim kami di setiap tahap perjalanan bisnis.', 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        if (Service::count() === 0) {
            Service::insert([
                ['icon' => 'light-bulb', 'title' => 'Pendampingan Bisnis', 'description' => 'Konsultasi rutin untuk membantu mitra mengambil keputusan bisnis yang tepat.', 'created_at' => now(), 'updated_at' => now()],
                ['icon' => 'trending-up', 'title' => 'Akses Promosi', 'description' => 'Eksposur produk dan layanan mitra ke jaringan pelanggan yang lebih luas.', 'created_at' => now(), 'updated_at' => now()],
                ['icon' => 'academic-cap', 'title' => 'Pelatihan & Sertifikasi', 'description' => 'Program pelatihan untuk meningkatkan kualitas dan daya saing usaha.', 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        if (RegistrationStep::count() === 0) {
            RegistrationStep::insert([
                ['step' => 1, 'title' => 'Isi Formulir', 'description' => 'Lengkapi data diri dan usaha Anda pada formulir pendaftaran.', 'created_at' => now(), 'updated_at' => now()],
                ['step' => 2, 'title' => 'Verifikasi Data', 'description' => 'Tim kami akan meninjau dan memverifikasi data pendaftaran.', 'created_at' => now(), 'updated_at' => now()],
                ['step' => 3, 'title' => 'Konfirmasi', 'description' => 'Anda akan dihubungi untuk konfirmasi hasil pendaftaran.', 'created_at' => now(), 'updated_at' => now()],
                ['step' => 4, 'title' => 'Resmi Jadi Mitra', 'description' => 'Mulai kembangkan bisnis Anda bersama MitraConnect.', 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        if (Testimonial::count() === 0) {
            Testimonial::insert([
                ['name' => 'Siti Aminah', 'business' => 'Kedai Kopi Nusantara', 'review' => 'Sejak bergabung, jangkauan pelanggan usaha saya jadi jauh lebih luas.', 'created_at' => now(), 'updated_at' => now()],
                ['name' => 'Budi Santoso', 'business' => 'Batik Sejahtera', 'review' => 'Proses pendaftarannya mudah dan pendampingannya sangat membantu.', 'created_at' => now(), 'updated_at' => now()],
                ['name' => 'Rina Wijaya', 'business' => 'Snack Rina', 'review' => 'Tim MitraConnect responsif dan benar-benar mendukung pertumbuhan bisnis kami.', 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        if (Faq::count() === 0) {
            Faq::insert([
                ['question' => 'Siapa saja yang bisa mendaftar sebagai mitra?', 'answer' => 'Semua pelaku UMKM dengan usaha yang sudah berjalan dapat mendaftar sebagai mitra MitraConnect.', 'created_at' => now(), 'updated_at' => now()],
                ['question' => 'Apakah pendaftaran dikenakan biaya?', 'answer' => 'Pendaftaran sebagai mitra tidak dikenakan biaya apa pun.', 'created_at' => now(), 'updated_at' => now()],
                ['question' => 'Berapa lama proses verifikasi?', 'answer' => 'Proses verifikasi data umumnya memakan waktu 3-5 hari kerja setelah pendaftaran.', 'created_at' => now(), 'updated_at' => now()],
                ['question' => 'Bagaimana jika pendaftaran saya belum diproses?', 'answer' => 'Anda dapat menghubungi tim kami melalui halaman kontak untuk menanyakan status pendaftaran.', 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        Contact::firstOrCreate([], [
            'phone' => '(021) 555-0100',
            'email' => 'halo@mitraconnect.id',
            'address' => 'Jakarta, Indonesia',
        ]);
    }
}
