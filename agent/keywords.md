# Manual Modul Google Ads Keywords

## Status dan tujuan

Modul mengelola data keyword dan metrik performa melalui input manual atau impor laporan Excel/CSV. Route khusus berada di `/keywords`; tabel database bernama `keywords`.

## Cara menggunakan

### Input manual

1. Dari dashboard pilih **Google Ads Keywords**, lalu **Tambah Keyword**.
2. Isi keyword. Volume pencarian, competition, dan CPC opsional.
3. Simpan. Keyword baru mendapat status `baru`.
4. Gunakan Edit untuk memperbarui data dan status, atau Hapus untuk menghapus record.

### Impor laporan

1. Siapkan XLSX, XLS, atau CSV dengan header di baris ke-4.
2. Pastikan kolom yang dipakai bernama `keyword`, `impr`, `clicks`, `cost`, dan `match_type`. Kolom selain keyword yang tidak ada diperlakukan sebagai nilai kosong/nol.
3. Dari daftar pilih file lalu **Import Excel**. Ukuran file maksimal 5 MB.
4. Aplikasi mengabaikan baris tanpa keyword, menormalisasi keyword menjadi lowercase, membuang tanda kutip/tanda kurung luar, lalu menggabungkan baris dengan keyword hasil normalisasi sama.
5. `search_volume` diisi jumlah `impr`; `competition` berisi nilai `match_type` unik yang digabung; `cpc` berisi jumlah `cost` dibagi jumlah `clicks`, atau 0 bila tidak ada klik.
6. Untuk keyword yang sudah ada, metrik diperbarui dan status yang ada dipertahankan. Keyword baru berstatus `baru`.

## Aturan dan batasan

- Keyword wajib diisi, string maksimal 255 karakter.
- Volume harus integer minimal 0; CPC angka minimal 0; competition string maksimal 100 karakter.
- Status wajib diisi saat edit, string maksimal 50 karakter. Pilihan status belum dibatasi server.
- Daftar diurutkan CPC menurun lalu ID menaik, 10 record per halaman. Nilai CPC kosong mengikuti pengurutan database.
- Impor menghitung CPC sebagai cost per click, bukan CPC lelang yang diterima tanpa perhitungan.
- Belum ada ekspor, chart, filter, hubungan ke draft/SEO article, ataupun format template unduhan.

## Diagram UML - impor laporan

```mermaid
sequenceDiagram
    actor Pengguna
    participant Form as Form Import
    participant Controller as KeywordController
    participant Import as KeywordsImport
    participant Model as Keyword
    participant DB as keywords
    Pengguna->>Form: Pilih XLSX/XLS/CSV
    Form->>Controller: POST /keywords/import
    Controller->>Controller: Validasi file dan ukuran
    Controller->>Import: Baca heading row 4 dan baris
    Import->>Import: Normalisasi dan agregasi per keyword
    loop Setiap keyword unik
        Import->>Model: Cari atau buat berdasarkan keyword
        Model->>DB: Simpan metrik agregat
    end
    Controller-->>Pengguna: Redirect dengan jumlah keyword diproses
```

## Area implementasi dan validasi

- Route/controller/import/model: `routes/web.php`, `app/Http/Controllers/KeywordController.php`, `app/Imports/KeywordsImport.php`, `app/Models/Keyword.php`.
- View: `resources/views/keywords/`.
- Skema: migrasi `create_keywords_table`.
- Tes terkait: `tests/Feature/KeywordSortingTest.php`; validasi impor juga perlu dites bila logika format impor berubah.
- Perubahan definisi metrik atau pemetaan file harus diperbarui di manual ini.