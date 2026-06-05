# Panduan Instalasi & Penggunaan
# Website Undangan Pernikahan Online

---

## Daftar Isi

1. Persyaratan Sistem
2. Instalasi
3. Menjalankan Website
4. Cara Menggunakan
5. Kustomisasi Data
6. Troubleshooting

---

## 1. Persyaratan Sistem

Pastikan komputer Anda sudah terinstall:

| Software | Versi Minimum | Cara Cek |
|----------|---------------|----------|
| PHP | 8.2 | `php -v` |
| Composer | 2.x | `composer --version` |
| Git | 2.x | `git --version` |

Opsional (sudah include di Laragon):
- MySQL 8.x (jika tidak pakai SQLite)
- Node.js (tidak wajib, frontend pakai CDN)

### Rekomendasi: Install Laragon

Jika belum punya PHP & Composer, install **Laragon** (sudah include semua):
- Download: https://laragon.org/download/
- Pilih versi "Full" 
- Install, lalu buka Laragon

---

## 2. Instalasi

### Langkah 1: Buka Terminal/Command Prompt

Buka terminal (CMD, PowerShell, atau Terminal Laragon).

### Langkah 2: Masuk ke Folder Project

```
cd A:\scirpt_aidrob\coding_projeck\web_undangan
```

(Sesuaikan dengan lokasi folder project Anda)

### Langkah 3: Install Dependencies

```
composer install
```

Tunggu sampai selesai (membutuhkan koneksi internet).

### Langkah 4: Salin File Environment

```
copy .env.example .env
```

Atau di PowerShell:
```
Copy-Item .env.example .env
```

### Langkah 5: Generate Application Key

```
php artisan key:generate
```

### Langkah 6: Buat Database

Untuk SQLite (default, paling mudah):
```
type nul > database\database.sqlite
```

Atau di PowerShell:
```
New-Item -ItemType File -Path database\database.sqlite -Force
```

### Langkah 7: Jalankan Migration & Seeder

```
php artisan migrate --seed
```

Perintah ini akan membuat tabel database dan mengisi data contoh.

---

## 3. Menjalankan Website

### Start Server

```
php artisan serve
```

Output:
```
INFO  Server running on [http://127.0.0.1:8000].
```

### Buka di Browser

```
http://127.0.0.1:8000?to=Nama+Tamu
```

Ganti `Nama+Tamu` dengan nama tamu yang diundang.

### Menghentikan Server

Tekan `Ctrl + C` di terminal.

---

## 4. Cara Menggunakan

### Membagikan Undangan

Format link undangan:
```
http://domain-anda.com?to=Nama+Tamu
```

Contoh:
- `http://localhost:8000?to=Budi+Santoso`
- `http://localhost:8000?to=Ibu+Siti`
- `http://localhost:8000?to=Keluarga+Besar+Pak+Ahmad`

Spasi diganti dengan tanda `+` atau `%20`.

### Fitur yang Tersedia

| Fitur | Keterangan |
|-------|------------|
| Cover | Halaman pembuka dengan nama tamu |
| Profil Mempelai | Foto dan info kedua mempelai |
| Waktu & Tempat | Detail acara akad dan resepsi |
| Countdown | Hitung mundur ke hari H |
| Love Story | Timeline perjalanan cinta |
| Galeri | Foto-foto prewedding |
| RSVP | Konfirmasi kehadiran tamu |
| Ucapan | Kirim ucapan dan doa |
| Amplop Digital | Info rekening untuk transfer |
| Musik | Lagu latar otomatis |

---

## 5. Kustomisasi Data

### Mengubah Data Pasangan & Acara

Edit file: `database/seeders/DatabaseSeeder.php`

Ubah data sesuai kebutuhan, lalu jalankan:
```
php artisan migrate:fresh --seed
```

**PERHATIAN:** Perintah ini akan menghapus semua data (termasuk RSVP dan ucapan yang sudah masuk).

### Mengubah Foto

Buka file: `resources/views/invitation.blade.php`

Cari dan ganti URL gambar:
- **Cover background** - cari `background-image: url(`
- **Foto mempelai pria** - cari `alt="Mempelai Pria"`
- **Foto mempelai wanita** - cari `alt="Mempelai Wanita"`
- **Galeri** - cari bagian `@foreach($galleries`

Untuk foto lokal:
1. Taruh file di folder `public/images/`
2. Ganti URL menjadi `/images/nama-file.jpg`

### Mengubah Musik

Buka file: `resources/views/invitation.blade.php`

Cari bagian:
```html
<audio id="bgMusic" loop>
    <source src="/music/Kabagyan.mp3" type="audio/mpeg">
</audio>
```

Ganti path file musik. Untuk musik lokal:
1. Taruh file MP3 di folder `public/music/`
2. Ganti `src="/music/nama-lagu.mp3"`

### Mengubah Warna Tema

Buka file: `resources/views/invitation.blade.php`

Cari bagian `tailwind.config` di awal file. Ubah nilai warna:
- `sage` - warna hijau (background utama)
- `gold` - warna emas (aksen)
- `cream` - warna krem

### Mengubah Tanggal Countdown

Cari di bagian JavaScript:
```javascript
const weddingDate = new Date('2025-03-15T08:00:00').getTime();
```

Ganti tanggal sesuai hari pernikahan (format: YYYY-MM-DDTHH:MM:SS).

---

## 6. Troubleshooting

### Error: "bootstrap/cache directory must be present"

Solusi:
```
mkdir bootstrap\cache
```

### Error: "No application encryption key"

Solusi:
```
php artisan key:generate
```

### Error: "Database does not exist"

Solusi:
```
type nul > database\database.sqlite
php artisan migrate --seed
```

### Halaman blank / error 500

1. Pastikan file `.env` ada
2. Jalankan: `php artisan config:clear`
3. Jalankan: `php artisan cache:clear`

### Musik tidak bunyi

- Browser modern memblokir autoplay. Musik akan mulai setelah user klik "Buka Undangan"
- Pastikan file musik ada di `public/music/`
- Cek format file (harus MP3)

### RSVP / Ucapan error

Pastikan migration sudah dijalankan:
```
php artisan migrate
```

---

## Catatan Tambahan

- Website ini menggunakan SQLite sebagai database default (tidak perlu install MySQL)
- Semua asset (Tailwind CSS, Alpine.js, AOS, Google Fonts) dimuat dari CDN, jadi butuh koneksi internet saat diakses
- Untuk deploy ke hosting, upload semua file dan arahkan domain ke folder `public/`

---

Dibuat dengan Laravel 11 | 2025