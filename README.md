# Indoarsip SEO Article Engine

**Indoarsip SEO Article Engine** adalah aplikasi internal berbasis Laravel untuk menyiapkan, menyusun, mengelola, dan meninjau konten artikel SEO. Aplikasi menggabungkan data layanan, riset keyword Google Ads, referensi artikel, bantuan penulisan OpenAI, galeri gambar lokal, dan editor artikel dalam satu alur kerja.

> Versi saat ini merupakan aplikasi CRUD internal untuk pengguna yang sudah login. Aplikasi belum menyediakan publikasi ke CMS, skor SEO otomatis, approval editorial, atau pemisahan data berdasarkan pengguna.

## Fitur utama

| Modul | Deskripsi |
|---|---|
| Autentikasi dan profil | Login, reset password, logout, serta perubahan profil, password, dan penghapusan akun. Pendaftaran publik nonaktif; akun disiapkan oleh operator tepercaya. |
| Dashboard | Navigasi ringkas ke seluruh modul konten dan ringkasan aplikasi statis. |
| Product Knowledge | Penyimpanan informasi layanan secara manual atau dalam lampiran PDF/DOC/DOCX. |
| Google Ads Keywords | Pengelolaan keyword, volume pencarian, competition, CPC, dan status; mendukung impor XLSX, XLS, dan CSV. |
| Referensi Artikel | Penyimpanan sumber artikel beserta URL, keyword, meta description, isi, dan foto. |
| AI Article Engine | Chat penulisan berbasis OpenAI dan penyimpanan jawaban sebagai draft artikel. |
| Image Suggestions | Unggah dan pilih gambar lokal untuk artikel. |
| SEO Article Editor | Pengelolaan judul, focus keyword, slug, meta description, konten, status, dan foto artikel. |

### Alur kerja konten

1. Masukkan data layanan pada **Product Knowledge**.
2. Tambahkan atau impor keyword pada **Google Ads Keywords**.
3. Simpan bahan riset pada **Referensi Artikel**.
4. Susun draft manual atau melalui chat pada **AI Article Engine**.
5. Teruskan draft ke **SEO Article Editor**.
6. Pilih atau unggah gambar, lengkapi metadata SEO, dan simpan artikel.
7. Lakukan review dan publikasi secara manual di luar aplikasi.

Pembuatan atau perubahan Referensi Artikel otomatis membuat atau menyinkronkan artikel SEO. Draft AI juga dapat diteruskan ke editor SEO beserta judul, keyword, dan kontennya.

## Teknologi

- PHP 8.2+
- Laravel 12
- Laravel Breeze untuk autentikasi dan profil
- Blade serta Tailwind CSS
- Alpine.js
- Vite
- SQLite secara default atau database lain yang didukung Laravel
- Maatwebsite Excel untuk impor keyword
- OpenAI Chat Completions untuk AI Article Engine

## Persyaratan

- PHP 8.2 atau lebih baru
- Composer
- Node.js dan npm
- Ekstensi PHP yang dibutuhkan Laravel
- XAMPP atau web server lokal lain
- Koneksi internet dan API key OpenAI bila memakai chat AI

## Instalasi

### 1. Masuk ke direktori proyek

```bat
cd C:\xampp2\htdocs\laravelku\laravelku
```

### 2. Instal dependensi

```bat
composer install
npm install
```

### 3. Siapkan environment

Salin `.env.example` menjadi `.env`, lalu generate application key:

```bat
copy .env.example .env
php artisan key:generate
```

Untuk instalasi pertama yang memakai SQLite, pastikan file database tersedia:

```bat
type nul > database\database.sqlite
php artisan migrate
```

### 4. Konfigurasi OpenAI

Tambahkan kredensial pada `.env`:

```env
GEMINI_API_KEY=sk-your-api-key
GEMINI_MODEL=gemini-3.5-flash-lite
```

Setelah mengubah environment, jalankan:

```bat
php artisan config:clear
```

OpenAI hanya diperlukan untuk chat pada AI Article Engine. Fitur lain tetap dapat dijalankan tanpa API key.

### 5. Jalankan aplikasi

Opsi cepat:

```bat
composer run dev
```

Perintah tersebut menjalankan server Laravel, queue listener, Pail, dan Vite secara bersamaan.

Atau jalankan secara terpisah:

```bat
php artisan serve
npm run dev
```

Aplikasi lokal dapat dibuka melalui alamat yang ditampilkan oleh `php artisan serve`, biasanya `http://127.0.0.1:8000`.

## Konfigurasi database

Konfigurasi bawaan `.env.example` memakai SQLite:

```env
DB_CONNECTION=sqlite
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
FILESYSTEM_DISK=local
```

Untuk database lain, ubah variabel `DB_*` sesuai server MySQL atau PostgreSQL yang digunakan, lalu jalankan migrasi:

```bat
php artisan migrate
```

## Impor keyword

File impor harus berformat `.xlsx`, `.xls`, atau `.csv`, dengan ukuran maksimum 5 MB. Header dibaca pada baris ke-4 dan kolom yang dikenali adalah:

- `keyword`
- `impr`
- `clicks`
- `cost`
- `match_type`

Nilai `impr` dijumlahkan menjadi volume pencarian, `cost / clicks` digunakan sebagai CPC, dan nilai `match_type` unik digabung menjadi competition.

## Penggunaan file

### Gambar

- Format: JPG, JPEG, PNG, GIF, atau WEBP
- Ukuran maksimum: 5 MB
- Penyimpanan: disk `local`
- Gambar dapat dipakai ulang pada artikel

### Dokumen Product Knowledge

- Format: PDF, DOC, atau DOCX
- Ukuran maksimum: 10 MB
- Penyimpanan: disk `local`
- Isi dokumen tidak diekstrak atau diindeks otomatis

## Struktur proyek

```text
app/
  Http/Controllers/   # Controller autentikasi, profil, dan modul
  Imports/            # Import keyword Excel/CSV
  Models/             # Model Eloquent aplikasi
database/
  migrations/         # Struktur tabel
  database.sqlite     # Database SQLite lokal
resources/
  views/              # View Blade dan layout aplikasi
routes/
  web.php             # Route aplikasi
  auth.php            # Route autentikasi
tests/
  Feature/            # Pengujian fitur Pest
  Unit/               # Pengujian unit
agent/
  blueprint.md        # Blueprint dan roadmap aplikasi
  *.md                # Manual detail per modul
```

## Pengujian

Jalankan seluruh pengujian:

```bat
php artisan test
```

Atau jalankan file pengujian tertentu:

```bat
php artisan test tests\Feature\ContentModuleCrudTest.php
php artisan test tests\Feature\AiArticleChatTest.php
php artisan test tests\Feature\KeywordSortingTest.php
```

Pengujian integrasi AI tidak bergantung pada layanan OpenAI sungguhan dan menggunakan fake HTTP.

## Build aset

Mode pengembangan:

```bat
npm run dev
```

Build untuk produksi:

```bat
npm run build
```

## Keterbatasan saat ini

- Belum ada role, permission, undangan, atau pemisahan data per pengguna.
- Pendaftaran publik nonaktif; belum tersedia antarmuka untuk provisioning akun. Semua akun yang login tetap berbagi data aplikasi.
- Verifikasi email belum sepenuhnya aktif karena model `User` belum mengimplementasikan `MustVerifyEmail`.
- Belum ada workflow approval, penyimpanan riwayat percakapan AI, atau approval publikasi.
- Belum ada pemeriksaan skor SEO, validasi slug unik, atau penerbitan ke CMS.
- Dashboard menampilkan ringkasan statis, bukan data agregat database.
- Chat AI bergantung pada koneksi serta kredensial layanan eksternal.
- Foto disimpan di disk lokal, bukan object storage atau CDN.

## Dokumentasi teknis

Dokumentasi modul dan keputusan arsitektur tersedia di direktori [`agent/`](agent/):

- [Blueprint sistem](agent/blueprint.md)
- [Autentikasi](agent/authentication.md)
- [Dashboard](agent/dashboard.md)
- [Profil akun](agent/account-profile.md)
- [Product Knowledge](agent/product-knowledge.md)
- [Google Ads Keywords](agent/keywords.md)
- [Referensi Artikel](agent/article-references.md)
- [AI Article Engine](agent/ai-articles.md)
- [Image Suggestions](agent/image-suggestions.md)
- [SEO Article Editor](agent/seo-articles.md)
- [CRUD bersama](agent/module-crud.md)

## Lisensi

Aplikasi menggunakan kerangka Laravel yang berlisensi MIT. Lisensi aplikasi yang dikembangkan secara spesifik perlu ditetapkan pemilik proyek sebelum distribusi publik.
