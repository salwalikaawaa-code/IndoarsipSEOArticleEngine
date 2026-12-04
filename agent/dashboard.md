# Manual Modul Dashboard

## Status dan tujuan

Dashboard adalah halaman awal pengguna setelah login. Halaman menampilkan pengantar sistem, enam tautan menu utama, dan gambaran konseptual tiga tahap kerja artikel SEO. Dashboard tidak melakukan agregasi atau penyimpanan data.

## Cara menggunakan

1. Login, lalu buka `/dashboard`.
2. Pilih menu sesuai kebutuhan:
   - Product Knowledge untuk bahan layanan.
   - Google Ads Keywords untuk data keyword.
   - Referensi Artikel untuk URL dan catatan riset.
   - AI Article Engine untuk draft artikel manual.
   - Image Suggestions untuk gambar lokal.
   - SEO Article Editor untuk naskah dan metadata SEO.
3. Ikuti alur persiapan, penulisan, dan review secara manual; setiap tautan membuka modul mandiri.

## Perilaku dan batasan

- Route dashboard memakai middleware `auth` dan `verified`. Namun model `User` belum mengimplementasikan `MustVerifyEmail`, sehingga middleware `verified` saat ini tidak efektif mewajibkan verifikasi.
- Kartu ringkasan menampilkan nilai statis, termasuk status aplikasi "Aktif"; status ini bukan hasil pemeriksaan otomatis dari database atau kondisi layanan.
- Dashboard tidak mengikat urutan kerja, tidak menyimpan progres, dan tidak menghubungkan record antar-modul.
- Deskripsi kartu SEO menyebut FAQ dan CTA, tetapi field tersebut belum tersedia pada form/skema SEO Article saat ini.
- Menu mengarah ke route bernama; tes navigasi memastikan menu dashboard dan redirect placeholder tetap tersedia.

## Diagram UML - navigasi dashboard

```mermaid
sequenceDiagram
    actor Pengguna
    participant Route as Route Dashboard
    participant View as dashboard.blade.php
    participant Modul as Route Modul
    Pengguna->>Route: GET /dashboard
    Route->>Route: Periksa autentikasi
    Route->>View: Render menu dan ringkasan statis
    View-->>Pengguna: Tampilkan dashboard
    Pengguna->>View: Pilih kartu modul
    View->>Modul: GET route index modul
    Modul-->>Pengguna: Tampilkan daftar modul
```

## Area implementasi dan validasi

- Route: `routes/web.php`.
- Tampilan: `resources/views/dashboard.blade.php`.
- Tes: `tests/Feature/ModuleNavigationTest.php`.
- Jika menu, tahap editorial, atau angka dashboard berubah menjadi dinamis, perbarui manual ini dan [Blueprint](blueprint.md).