# PRD - Website Undangan Pernikahan Online

## 1. Ringkasan Produk

Website undangan pernikahan online yang memungkinkan pasangan pengantin membagikan undangan digital kepada tamu undangan. Website ini menampilkan informasi acara pernikahan secara elegan dan interaktif.

## 2. Tujuan

- Menyediakan platform undangan pernikahan digital yang modern dan elegan
- Memudahkan pasangan pengantin membagikan informasi acara kepada tamu
- Menyediakan fitur RSVP untuk konfirmasi kehadiran
- Menyediakan fitur ucapan dan doa dari tamu

## 3. Target Pengguna

- Pasangan pengantin yang ingin membuat undangan digital
- Tamu undangan yang menerima link undangan

## 4. Fitur Utama

### 4.1 Landing Page / Cover
- Nama pasangan pengantin
- Tanggal pernikahan
- Nama tamu (personalisasi via URL parameter `?to=NamaTamu`)
- Tombol "Buka Undangan" dengan animasi

### 4.2 Profil Pasangan (Mempelai)
- Foto mempelai pria dan wanita
- Nama lengkap
- Nama orang tua
- Urutan anak ke-berapa

### 4.3 Detail Acara
- **Akad Nikah**
  - Tanggal dan waktu
  - Lokasi (nama tempat + alamat)
  - Link Google Maps
- **Resepsi**
  - Tanggal dan waktu
  - Lokasi (nama tempat + alamat)
  - Link Google Maps

### 4.4 Countdown Timer
- Hitung mundur menuju hari pernikahan

### 4.5 Love Story / Timeline
- Timeline perjalanan cinta pasangan

### 4.6 Galeri Foto
- Galeri foto prewedding pasangan

### 4.7 RSVP (Konfirmasi Kehadiran)
- Form konfirmasi kehadiran:
  - Nama tamu
  - Jumlah yang hadir
  - Konfirmasi hadir / tidak hadir

### 4.8 Ucapan & Doa
- Form kirim ucapan:
  - Nama pengirim
  - Pesan ucapan
- Daftar ucapan yang sudah masuk (realtime)

### 4.9 Gift / Amplop Digital
- Informasi rekening bank untuk transfer
- Tombol salin nomor rekening

### 4.10 Musik Latar
- Audio player dengan musik romantis
- Auto-play saat undangan dibuka
- Tombol play/pause

## 5. Spesifikasi Teknis

### 5.1 Tech Stack
- **Backend:** Laravel 11
- **Frontend:** Blade Template + Tailwind CSS
- **Database:** MySQL/SQLite
- **JavaScript:** Alpine.js untuk interaktivitas
- **Animation:** AOS (Animate On Scroll)

### 5.2 Struktur Database

#### Tabel `couples`
| Field | Type | Keterangan |
|-------|------|------------|
| id | bigint | Primary key |
| groom_name | string | Nama mempelai pria |
| groom_father | string | Nama ayah mempelai pria |
| groom_mother | string | Nama ibu mempelai pria |
| groom_child_order | string | Anak ke- |
| groom_photo | string | Path foto |
| bride_name | string | Nama mempelai wanita |
| bride_father | string | Nama ayah mempelai wanita |
| bride_mother | string | Nama ibu mempelai wanita |
| bride_child_order | string | Anak ke- |
| bride_photo | string | Path foto |
| created_at | timestamp | |
| updated_at | timestamp | |

#### Tabel `events`
| Field | Type | Keterangan |
|-------|------|------------|
| id | bigint | Primary key |
| type | enum | akad/resepsi |
| date | datetime | Tanggal & waktu |
| venue_name | string | Nama tempat |
| address | text | Alamat lengkap |
| maps_url | string | Link Google Maps |
| created_at | timestamp | |
| updated_at | timestamp | |

#### Tabel `rsvps`
| Field | Type | Keterangan |
|-------|------|------------|
| id | bigint | Primary key |
| name | string | Nama tamu |
| attendance | enum | hadir/tidak |
| guest_count | integer | Jumlah tamu |
| created_at | timestamp | |
| updated_at | timestamp | |

#### Tabel `wishes`
| Field | Type | Keterangan |
|-------|------|------------|
| id | bigint | Primary key |
| name | string | Nama pengirim |
| message | text | Pesan ucapan |
| created_at | timestamp | |
| updated_at | timestamp | |

#### Tabel `galleries`
| Field | Type | Keterangan |
|-------|------|------------|
| id | bigint | Primary key |
| image_path | string | Path gambar |
| caption | string | Keterangan foto |
| order | integer | Urutan tampil |
| created_at | timestamp | |
| updated_at | timestamp | |

#### Tabel `stories`
| Field | Type | Keterangan |
|-------|------|------------|
| id | bigint | Primary key |
| title | string | Judul cerita |
| description | text | Deskripsi |
| date | date | Tanggal kejadian |
| order | integer | Urutan tampil |
| created_at | timestamp | |
| updated_at | timestamp | |

#### Tabel `gifts`
| Field | Type | Keterangan |
|-------|------|------------|
| id | bigint | Primary key |
| bank_name | string | Nama bank |
| account_number | string | Nomor rekening |
| account_holder | string | Nama pemilik rekening |
| created_at | timestamp | |
| updated_at | timestamp | |

### 5.3 Halaman & Route

| Route | Method | Keterangan |
|-------|--------|------------|
| / | GET | Landing page undangan |
| /rsvp | POST | Submit RSVP |
| /wishes | GET | Ambil daftar ucapan |
| /wishes | POST | Kirim ucapan |

### 5.4 Desain & UI/UX
- Responsive (mobile-first)
- Warna tema: sage green, gold, cream (bisa dikustomisasi)
- Font: serif untuk heading, sans-serif untuk body
- Animasi scroll smooth
- Single page application feel (scroll-based sections)

## 6. Non-Functional Requirements

- Load time < 3 detik
- Mobile responsive
- SEO friendly (meta tags, Open Graph)
- Accessible (WCAG 2.1 Level A)

## 7. Timeline Pengembangan

| Fase | Durasi | Deliverable |
|------|--------|-------------|
| Setup & Database | 1 hari | Project setup, migration, seeder |
| Frontend | 2 hari | UI semua section |
| Backend Logic | 1 hari | RSVP, Wishes API |
| Testing & Polish | 1 hari | Bug fix, optimasi |

## 8. Success Metrics

- Website dapat diakses tanpa error
- Form RSVP dan ucapan berfungsi dengan baik
- Responsive di semua ukuran layar
- Waktu loading < 3 detik