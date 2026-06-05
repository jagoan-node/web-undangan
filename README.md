# Website Undangan Pernikahan Online

Website undangan pernikahan digital yang elegan dan interaktif, dibangun dengan Laravel 11.

## Fitur

- Cover page dengan personalisasi nama tamu (`?to=NamaTamu`)
- Profil mempelai pria & wanita
- Detail acara (Akad & Resepsi) dengan link Google Maps
- Countdown timer
- Love Story / Timeline
- Galeri foto
- RSVP (Konfirmasi Kehadiran)
- Ucapan & Doa (realtime)
- Amplop Digital (salin nomor rekening)
- Musik latar dengan toggle play/pause
- Animasi scroll (AOS)
- Responsive (mobile-first)

## Tech Stack

- **Backend:** Laravel 11
- **Frontend:** Blade + Tailwind CSS (CDN)
- **JavaScript:** Alpine.js
- **Animation:** AOS (Animate On Scroll)
- **Database:** SQLite (default) / MySQL

## Persyaratan

- PHP >= 8.2
- Composer
- SQLite / MySQL

## Instalasi

```bash
# 1. Clone repository
git clone <repo-url> undangan-pernikahan
cd undangan-pernikahan

# 2. Install dependencies
composer install

# 3. Copy file environment
cp .env.example .env

# 4. Generate application key
php artisan key:generate

# 5. Buat file database SQLite
touch database/database.sqlite

# 6. Jalankan migration & seeder
php artisan migrate --seed

# 7. Jalankan server
php artisan serve
```

## Akses

Buka browser dan akses:
```
http://localhost:8000?to=Nama+Tamu
```

## Kustomisasi

### Mengubah Data Pasangan
Edit file `database/seeders/DatabaseSeeder.php` lalu jalankan:
```bash
php artisan migrate:fresh --seed
```

### Mengubah Foto
Ganti URL gambar di file `resources/views/invitation.blade.php` pada bagian:
- Cover background
- Foto mempelai pria & wanita
- Galeri foto

### Mengubah Musik
Ganti URL audio di tag `<audio>` pada file `resources/views/invitation.blade.php`.

### Mengubah Warna Tema
Edit konfigurasi Tailwind di bagian `<script>` pada file blade (variabel `sage`, `gold`, `cream`).

## Struktur Project

```
├── app/
│   ├── Http/Controllers/
│   │   └── InvitationController.php
│   ├── Models/
│   │   ├── Couple.php
│   │   ├── Event.php
│   │   ├── Gallery.php
│   │   ├── Gift.php
│   │   ├── Rsvp.php
│   │   ├── Story.php
│   │   └── Wish.php
│   └── Providers/
│       └── AppServiceProvider.php
├── config/
│   ├── app.php
│   └── database.php
├── database/
│   ├── migrations/
│   └── seeders/
│       └── DatabaseSeeder.php
├── docs/
│   └── PRD.md
├── public/
│   └── index.php
├── resources/views/
│   └── invitation.blade.php
├── routes/
│   └── web.php
├── storage/
├── .env.example
├── artisan
├── composer.json
└── README.md
```

## API Endpoints

| Method | URL | Deskripsi |
|--------|-----|-----------|
| GET | `/` | Halaman undangan |
| POST | `/rsvp` | Submit konfirmasi kehadiran |
| GET | `/wishes` | Ambil daftar ucapan |
| POST | `/wishes` | Kirim ucapan baru |

## Lisensi

MIT License