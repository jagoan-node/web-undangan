<?php

namespace Database\Seeders;

use App\Models\Couple;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\Gift;
use App\Models\Story;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Data Pasangan
        Couple::create([
            'groom_name' => 'Ahmad Fauzan',
            'groom_father' => 'Bapak H. Muhammad Ridwan',
            'groom_mother' => 'Ibu Hj. Siti Aminah',
            'groom_child_order' => 'Putra kedua',
            'groom_photo' => '/images/groom.jpg',
            'bride_name' => 'Putri Rahayu',
            'bride_father' => 'Bapak H. Suryadi',
            'bride_mother' => 'Ibu Hj. Nurhasanah',
            'bride_child_order' => 'Putri pertama',
            'bride_photo' => '/images/bride.jpg',
        ]);

        // Data Acara
        Event::create([
            'type' => 'akad',
            'date' => '2025-03-15 08:00:00',
            'venue_name' => 'Masjid Al-Ikhlas',
            'address' => 'Jl. Mawar No. 10, Kelurahan Sukamaju, Kecamatan Cilandak, Jakarta Selatan',
            'maps_url' => 'https://maps.google.com/?q=-6.2615,106.7816',
        ]);

        Event::create([
            'type' => 'resepsi',
            'date' => '2025-03-15 11:00:00',
            'venue_name' => 'Gedung Serbaguna Melati',
            'address' => 'Jl. Melati Indah No. 25, Kelurahan Sukamaju, Kecamatan Cilandak, Jakarta Selatan',
            'maps_url' => 'https://maps.google.com/?q=-6.2620,106.7820',
        ]);

        // Love Story
        Story::create([
            'title' => 'Pertama Bertemu',
            'description' => 'Kami pertama kali bertemu di acara seminar kampus. Saat itu pandangan kami bertemu dan ada perasaan yang berbeda.',
            'date' => '2020-03-10',
            'order' => 1,
        ]);

        Story::create([
            'title' => 'Mulai Dekat',
            'description' => 'Setelah bertukar nomor telepon, kami mulai sering berkomunikasi dan mengenal satu sama lain lebih dalam.',
            'date' => '2020-06-15',
            'order' => 2,
        ]);

        Story::create([
            'title' => 'Menjalin Hubungan',
            'description' => 'Dengan bismillah, kami memutuskan untuk menjalin hubungan yang lebih serius dengan tujuan menikah.',
            'date' => '2021-01-01',
            'order' => 3,
        ]);

        Story::create([
            'title' => 'Lamaran',
            'description' => 'Alhamdulillah, keluarga besar kedua belah pihak merestui hubungan kami. Prosesi lamaran berjalan dengan lancar.',
            'date' => '2024-12-20',
            'order' => 4,
        ]);

        // Galeri
        for ($i = 1; $i <= 6; $i++) {
            Gallery::create([
                'image_path' => "/images/gallery/photo-{$i}.jpg",
                'caption' => "Foto Prewedding {$i}",
                'order' => $i,
            ]);
        }

        // Gift / Rekening
        Gift::create([
            'bank_name' => 'Bank Central Asia (BCA)',
            'account_number' => '1234567890',
            'account_holder' => 'Ahmad Fauzan',
        ]);

        Gift::create([
            'bank_name' => 'Bank Mandiri',
            'account_number' => '0987654321',
            'account_holder' => 'Putri Rahayu',
        ]);
    }
}