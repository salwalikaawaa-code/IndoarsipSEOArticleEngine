# Manual Modul SEO Article Editor

## Status dan tujuan

Modul menyimpan naskah dan metadata SEO: judul, focus keyword, slug, meta description, konten, status, relasi opsional ke draft AI atau Referensi Artikel, dan satu foto pilihan. Modul memakai CRUD bersama pada route `/seo-editor`.

## Cara menggunakan

1. Artikel yang dibuat/disimpan di Referensi Artikel otomatis muncul di sini. Perubahan field artikel dari Referensi Artikel menyinkronkan artikel SEO tersebut.
2. Dari dashboard pilih **SEO Article Editor**, lalu **Tambah Data**, atau buka draft di AI Article Engine dan pilih **Buat SEO** untuk mengisi judul, focus keyword, dan konten dari draft.
3. Isi/perbarui metadata SEO dan status. Pilih thumbnail foto tersimpan atau unggah foto baru; foto baru otomatis ditambahkan ke Image Suggestions.
4. Artikel yang diteruskan dari draft menyimpan relasi sumber; gunakan **Edit** untuk memperbarui artikel/foto atau **Hapus** untuk membuang record.
5. Pemeriksaan, persetujuan, dan publikasi dilakukan di luar aplikasi.

## Aturan dan batasan

- Judul wajib string maksimal 255 karakter.
- Focus keyword dan slug opsional, masing-masing string maksimal 255 karakter.
- Meta description opsional maksimal 500 karakter; konten opsional berupa teks.
- Status wajib string maksimal 50 karakter, tetapi tidak dibatasi ke daftar nilai baku. Default model adalah `draft`.
- Relasi ke draft AI, Referensi Artikel, dan foto bersifat opsional. Jika draft atau foto dihapus, artikel tetap ada dan relasinya dikosongkan.
- Perubahan di Referensi Artikel menyinkronkan judul, keyword, meta description, konten, dan foto ke artikel SEO. Perubahan langsung dari SEO Editor tidak disalin balik ke Referensi Artikel.
- Satu artikel memakai maksimal satu foto; foto tersimpan dapat digunakan ulang di beberapa artikel.
- Tidak ada validasi slug unik/format slug, preview halaman publik, skor SEO, pemeriksaan panjang konten, status approval, riwayat versi, maupun integrasi CMS.
- Artikel dapat menyimpan foto dan draft AI sumber; artikel yang berasal dari Referensi Artikel tertaut ke referensi tersebut. Modul tidak terhubung ke data Keyword atau Product Knowledge.

## Diagram UML - draft, foto, dan artikel SEO

```mermaid
sequenceDiagram
    actor Editor
    participant Form as Form SEO Article
    participant Controller as SeoArticleController
    participant AI as AI Article Engine
    participant REF as Referensi Artikel
    participant Image as Image Suggestions
    participant DB as Database
    Editor->>AI: Pilih Buat SEO pada draft
    AI-->>Form: Buka form dengan judul, keyword, konten, dan ID draft
    REF->>Controller: Simpan/update referensi artikel
    Controller->>DB: Sinkronkan field dan foto ke SEO article terkait
    Editor->>Form: Isi metadata dan pilih foto atau unggah foto baru
    Form->>Controller: POST /seo-editor
    Controller->>Controller: Validasi SEO, relasi draft, dan foto
    alt Foto baru diunggah
        Controller->>Image: Simpan foto tanpa metadata pengguna
        Image->>DB: Buat record foto
    else Foto tersimpan dipilih
        Controller->>DB: Validasi ID foto yang dipilih
    end
    Controller->>DB: Simpan artikel dan relasi draft/foto
    Controller-->>Editor: Redirect ke daftar artikel
    Note over Editor,DB: Review final dan publikasi belum diotomasi
```

## Area implementasi dan validasi

- Route/controller/model: `routes/web.php`, `app/Http/Controllers/SeoArticleController.php`, `app/Models/SeoArticle.php`.
- View bersama: `resources/views/modules/`.
- Skema: tabel `seo_articles` pada migrasi `create_content_module_tables` dan relasi draft/foto pada migrasi berikutnya.
- Tes CRUD dan integrasi draft/foto: `tests/Feature/ContentModuleCrudTest.php`.
- Jika status menjadi workflow resmi atau artikel dipublikasikan, perbarui manual ini dan [Blueprint](blueprint.md).