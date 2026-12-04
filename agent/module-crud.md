# Manual Mekanisme CRUD Modul Bersama

## Status dan tujuan

`ModuleCrudController` dan dua view generik menyediakan operasi daftar, tambah, ubah, simpan, hapus, validasi, serta upload untuk Product Knowledge, Referensi Artikel, AI Article, Image Suggestions, dan SEO Article. Tiap controller turunan mendefinisikan model, route, field, aturan, dan pesan sukses.

## Alur penggunaan umum

1. Buka daftar modul; record terbaru ditampilkan 10 per halaman.
2. Pilih **Tambah Data** atau **Edit**, isi field yang ditampilkan, lalu simpan.
3. Server memvalidasi konfigurasi modul, menyimpan record, dan mengarahkan kembali ke daftar dengan pesan sukses.
4. Untuk menghapus, konfirmasi dialog browser. Bila ada upload terkait, aplikasi mencoba menghapus file lokalnya.
5. Berkas modul ditampilkan lewat route khusus yang berada di grup middleware terautentikasi.

## Perilaku teknis

- Daftar memakai `latest()->paginate(10)`; record tidak otomatis difilter berdasarkan pengguna.
- Form menampilkan error validasi server dan menggunakan konfigurasi field controller.
- Upload baru disimpan sebelum record diperbarui; upload yang diganti lalu dihapus dari disk. Gagal menghapus file lama dicatat sebagai warning.
- Pada delete, record database dihapus lalu berkas terkait dicoba dihapus; kegagalan file tercatat sebagai warning.
- Kegagalan menyimpan upload melempar `RuntimeException`; bukan dianggap sukses.
- Field status dan aturan bisnis ditetapkan setiap controller. Jangan mengasumsikan semua modul mempunyai pilihan status yang sama.
- Form SEO Article Editor dapat memilih foto tersimpan atau mengunggah foto baru; upload baru dibuat sebagai record Image Suggestions.
- Controller turunan dapat menjalankan hook setelah create/update untuk sinkronisasi lintas modul; Referensi Artikel memakai hook ini untuk membuat atau memperbarui artikel SEO tertaut.
- Daftar modul dapat eager-load relasi yang dicantumkan konfigurasi controller dan menampilkan aksi tambahan per record.
- Operasi record dan upload belum dibungkus satu transaksi database/storage atomik; perubahan pada pola upload harus mempertimbangkan kegagalan parsial.

## Diagram UML - operasi CRUD

```mermaid
sequenceDiagram
    actor Pengguna
    participant Route
    participant Controller as ModuleCrudController
    participant Model
    participant DB as Database
    participant Disk as Local Storage
    Pengguna->>Route: POST/PUT form modul
    Route->>Controller: Validasi dan proses request
    Controller->>Controller: Validasi rules modul
    opt Ada file upload
        Controller->>Disk: Simpan file baru
    end
    opt Form artikel memakai foto dari pustaka
        Controller->>DB: Simpan atau pilih ImageSuggestion dan tautkan ke artikel
    end
    Controller->>Model: Create atau update atribut
    Model->>DB: Persist record
    opt Mengganti file lama
        Controller->>Disk: Hapus file lama dan catat warning jika gagal
    end
    Controller-->>Pengguna: Redirect ke daftar dengan status
    Pengguna->>Route: DELETE record
    Route->>Controller: Cari record dan hapus
    Controller->>DB: Hapus record
    opt Record memiliki file
        Controller->>Disk: Hapus file terkait
    end
```

## Area implementasi dan validasi

- Implementasi: `app/Http/Controllers/ModuleCrudController.php`.
- Controller konfigurasi: `ProductKnowledgeController`, `ArticleReferenceController`, `AiArticleController`, `ImageSuggestionController`, `SeoArticleController`.
- View: `resources/views/modules/index.blade.php` dan `resources/views/modules/form.blade.php`.
- Tes CRUD/upload: `tests/Feature/ContentModuleCrudTest.php`.
- Perubahan pada kontrak bersama harus memperbarui manual ini dan manual setiap modul turunan yang terdampak.
