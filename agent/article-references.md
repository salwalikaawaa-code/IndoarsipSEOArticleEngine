# Manual Modul Referensi Artikel

## Status dan tujuan

Modul Referensi Artikel menyimpan judul artikel, URL artikel opsional, keyword, meta description, isi artikel, dan foto. Foto yang diunggah atau dipilih disimpan di Image Suggestions. Catatan tidak lagi menjadi input. Modul menggunakan CRUD bersama dan tabel `article_references`.

## Cara menggunakan

1. Dari dashboard, pilih **Referensi Artikel**.
2. Pilih **Tambah Data**, masukkan judul artikel, URL artikel bila sudah tersedia, keyword, meta description, dan isi artikel.
3. Pilih thumbnail foto tersimpan atau unggah foto baru. Foto baru otomatis ditambahkan ke Image Suggestions.
4. Simpan. Aplikasi otomatis membuat artikel di SEO Article Editor dengan judul, keyword, meta description, isi, dan foto yang sama.
5. Gunakan **Edit** untuk memperbarui referensi; perubahan pada field artikel/foto tersebut ikut memperbarui artikel SEO terkait.
6. Gunakan **Hapus** dan konfirmasi bila referensi tidak lagi diperlukan. Artikel SEO yang sudah dibuat tetap ada.

## Aturan dan batasan

- `title` wajib string maksimal 255 karakter.
- Keyword opsional maksimal 255 karakter; meta description opsional maksimal 500 karakter; isi artikel opsional berupa teks.
- URL Artikel opsional; bila diisi harus URL valid maksimal 255 karakter. Kolom database tetap nullable agar URL dapat ditambahkan kemudian.
- Foto opsional; format JPG/JPEG, PNG, GIF, atau WEBP maksimal 5 MB. Satu foto bisa digunakan oleh beberapa referensi dan artikel SEO.
- Field catatan tidak lagi ditampilkan. Data catatan lama tetap tersimpan.
- Jika foto dihapus dari Image Suggestions, referensi tetap ada tanpa foto.
- Satu artikel SEO tertaut ke tiap referensi; perubahan dari referensi menyinkronkan field artikel, tetapi perubahan langsung pada SEO Editor tidak menyalin balik ke referensi.
- Jika referensi dihapus, artikel SEO hasil sinkronisasi tidak ikut dihapus.
- Daftar memakai pagination 10 record, terbaru lebih dahulu.
- Tidak ada pengambilan isi URL otomatis, klasifikasi kompetitor, relasi dengan keyword/artikel AI, atau deduplikasi URL.
- Semua pengguna yang memiliki akses route mengelola dataset bersama.

## Diagram UML - simpan referensi dan foto

```mermaid
sequenceDiagram
    actor Editor
    participant Form as Form Referensi
    participant Controller as ArticleReferenceController
    participant Image as Image Suggestions
    participant SEO as SEO Article Editor
    participant DB as Database
    Editor->>Form: Isi judul, URL opsional, keyword, meta description, isi artikel, dan foto
    Form->>Controller: POST referensi-artikel
    Controller->>Controller: Validasi artikel dan foto
    opt Foto baru diunggah
        Controller->>Image: Simpan foto tanpa metadata pengguna
        Image->>DB: Buat record foto
    end
    Controller->>DB: Simpan referensi dengan relasi foto
    Controller->>SEO: Buat artikel SEO dan simpan relasinya
    SEO->>DB: Simpan salinan field artikel dan foto
    Controller-->>Editor: Redirect ke daftar
```

## Area implementasi dan validasi

- Route/controller/model: `routes/web.php`, `app/Http/Controllers/ArticleReferenceController.php`, `app/Models/ArticleReference.php`.
- View: `resources/views/modules/`.
- Skema: migrasi `create_content_module_tables` dan migrasi relasi ke foto/SEO Article.
- Tes CRUD: `tests/Feature/ContentModuleCrudTest.php`.
- Perubahan pada URL, field, atau hubungan sumber harus diperbarui di manual ini dan [Blueprint](blueprint.md) bila mengubah workflow lintas modul.