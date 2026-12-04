# Manual Modul Image Suggestions

## Status dan tujuan

Modul menyimpan foto yang diunggah pengguna dari komputer pada disk `local`. Tidak ada input nama, teks alternatif, atau deskripsi/catatan. Foto dapat dipilih sebagai gambar artikel di SEO Article Editor; unggahan foto langsung dari editor juga menambahkan foto ke modul ini. Modul tidak melakukan pencarian atau pembuatan gambar otomatis.

## Cara menggunakan

1. Dari dashboard pilih **Image Suggestions**, lalu **Tambah Data**.
2. Pilih foto dari komputer dan simpan. Daftar hanya menampilkan thumbnail foto.
3. Saat membuat atau mengedit artikel di **SEO Article Editor**, pilih salah satu foto tersimpan atau unggah foto baru.
4. Foto yang diunggah dari editor disimpan sebagai entri Image Suggestions dan langsung dikaitkan ke artikel.
5. Hapus foto untuk menghapus record dan mencoba membersihkan file terkait. Artikel yang menggunakannya tetap ada tanpa foto.

## Aturan dan batasan

- File gambar wajib saat membuat record; format JPG/JPEG, PNG, GIF, atau WEBP, maksimal 5 MB.
- Kolom nama internal diisi nilai generik `Foto` agar kompatibel dengan skema lama MySQL; nama file dipakai untuk menyajikan foto. Keduanya bukan field yang diisi pengguna. Kolom metadata lama dipertahankan dan tidak ditampilkan oleh form.
- URL gambar dan URL sumber yang masih ada pada skema lama bukan input yang didukung oleh form/controller saat ini.
- Setiap artikel SEO dapat memiliki satu foto pilihan; satu foto dapat dipakai oleh beberapa artikel.
- Tidak ada penautan langsung dari AI Article ke foto, pencarian internet, pemeriksaan hak penggunaan, atau generator alt text.
- Route untuk melihat gambar berada di grup middleware route yang terautentikasi.

## Diagram UML - unggah dan penggunaan foto artikel

```mermaid
sequenceDiagram
    actor Pengguna
    participant Form as Form Image Suggestions atau SEO Editor
    participant Controller as ImageSuggestionController
    participant Storage as Local Storage
    participant Model as ImageSuggestion
    participant DB as image_suggestions
    participant SEO as SeoArticleController
    Pengguna->>Form: Pilih foto
    alt Unggah dari galeri
        Form->>Controller: POST saran-gambar
        Controller->>Controller: Validasi tipe dan ukuran
        Controller->>Storage: Simpan foto
        Controller->>Model: Simpan path dan nama file internal
        Model->>DB: Persist foto tanpa metadata pengguna
    else Unggah ketika membuat artikel
        Form->>SEO: POST seo-editor dengan foto
        SEO->>Storage: Simpan foto
        SEO->>Model: Buat ImageSuggestion dan relasikan
        Model->>DB: Persist foto dan relasi artikel
    end
    Pengguna->>Controller: GET route image berdasarkan ID
    Controller->>DB: Temukan record dan path
    Controller->>Storage: Pastikan file ada dan stream response
    Controller-->>Pengguna: Tampilkan gambar
```

## Area implementasi dan validasi

- Route/controller/model: `routes/web.php`, `app/Http/Controllers/ImageSuggestionController.php`, `app/Models/ImageSuggestion.php`, `app/Models/SeoArticle.php`.
- View dan upload bersama: `resources/views/modules/`, `app/Http/Controllers/ModuleCrudController.php`.
- Skema: migrasi `create_content_module_tables` dan migrasi `add_local_image_upload_fields_to_image_suggestions`.
- Tes unggah, serve, delete, serta pemilihan/unggah foto dari SEO Editor: `tests/Feature/ContentModuleCrudTest.php`.
- Jika sumber gambar eksternal atau integrasi media ditambahkan, dokumentasikan perubahan dan relasinya di [Blueprint](blueprint.md).