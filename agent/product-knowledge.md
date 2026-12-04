# Manual Modul Product Knowledge

## Status dan tujuan

Modul menyimpan informasi layanan sebagai bahan kerja konten: nama layanan, deskripsi, manfaat, keyword, dan/atau lampiran dokumen. Akses melalui `/product-knowledge`; daftar/form memakai CRUD bersama.

## Cara menggunakan

1. Dari dashboard pilih **Product Knowledge**, lalu **Tambah Data**.
2. Pilih salah satu cara input:
   - **Isi Manual**: isi nama layanan dan deskripsi; manfaat dan keywords opsional.
   - **Unggah File**: pilih dokumen PDF, DOC, atau DOCX. Nama layanan dibuat dari nama file; field teks manual tidak diisi melalui mode ini.
3. Simpan. Dari daftar, tautan nama file mengunduh dokumen.
4. Pilih **Edit** untuk memperbarui informasi atau mengganti dokumen; file lama dipertahankan bila tidak ada file baru.
5. Pilih **Hapus** untuk menghapus record dan mencoba menghapus lampirannya dari storage.

## Aturan dan batasan

- Mode wajib dipilih sebagai `manual` atau `document`.
- Mode manual mewajibkan `nama_layanan` (maksimal 255 karakter) dan `deskripsi`; `manfaat` dan `keywords` opsional.
- Mode dokumen mewajibkan file PDF/DOC/DOCX maksimal 10 MB saat pembuatan. Saat edit, dokumen lama dapat dipertahankan tanpa upload ulang.
- Nama layanan dari file memakai nama tanpa ekstensi, karakter `_` dan `-` diganti spasi, lalu dipotong maksimal 255 karakter.
- File disimpan di disk `local`; isinya tidak diekstrak, dicari, atau diindeks.
- Belum ada kategori layanan, relasi dengan keyword/artikel, atau pembatasan record per pengguna.
- Form daftar dapat memperlihatkan field yang tidak relevan pada tipe input tertentu; nilai lampiran dan informasi manual bukan dua jenis record yang eksklusif di tingkat skema.

## Diagram UML - buat Product Knowledge

```mermaid
sequenceDiagram
    actor Pengguna
    participant Form as Form Product Knowledge
    participant Controller as ProductKnowledgeController
    participant Storage as Local Storage
    participant Model as ProductKnowledge
    participant DB as product_knowledge
    Pengguna->>Form: Pilih mode manual atau dokumen
    Form->>Controller: POST product-knowledge
    Controller->>Controller: Validasi sesuai mode
    alt Input manual
        Controller->>Model: Simpan field layanan
    else Upload dokumen
        Controller->>Storage: Simpan PDF/DOC/DOCX
        Controller->>Controller: Bentuk nama layanan dari nama file
        Controller->>Model: Simpan metadata file dan nama layanan
    end
    Model->>DB: Persist record
    Controller-->>Pengguna: Redirect ke daftar
```

## Area implementasi dan validasi

- Route/controller/model: `routes/web.php`, `app/Http/Controllers/ProductKnowledgeController.php`, `app/Models/ProductKnowledge.php`.
- Form/list dan upload bersama: `resources/views/modules/`, `app/Http/Controllers/ModuleCrudController.php`.
- Skema: migrasi `create_product_knowledge_table` dan migrasi penambahan field/dokumen.
- Tes terkait: `tests/Feature/ContentModuleCrudTest.php`.
- Jika dokumen mulai diparse atau menjadi sumber artikel otomatis, perbarui manual ini dan workflow pada [Blueprint](blueprint.md).