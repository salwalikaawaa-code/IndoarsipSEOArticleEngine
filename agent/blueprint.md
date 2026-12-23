# Blueprint Sistem Indoarsip SEO Article Engine

## 1. Tujuan dan batas sistem

Sistem ini adalah aplikasi internal untuk menata bahan kerja konten SEO Indoarsip: informasi layanan, data keyword Google Ads, referensi artikel, draft artikel, gambar, dan metadata/isi artikel SEO. Pengguna masuk melalui akun, lalu bekerja dari dashboard ke modul yang dibutuhkan.

Blueprint ini memisahkan:

- **Sudah berjalan**: perilaku yang didukung route, controller, model, view, dan database saat ini.
- **Keterbatasan saat ini**: fungsi yang belum tersedia atau belum terhubung.
- **Usulan roadmap**: target pengembangan ke depan yang belum dianggap fitur maupun keputusan produk.

Dokumen ini menjadi konteks kerja wajib bagi agent. Aturan untuk membaca dan memperbarui blueprint/manual modul ada di `AGENTS.md`.

## 2. Gambaran teknis saat ini

- Backend: Laravel 12, PHP 8.2 atau lebih baru.
- Antarmuka: Blade, komponen Breeze, dan Tailwind/Vite.
- Data: tabel relasional untuk pengguna dan tiap jenis data konten.
- Berkas: upload dokumen dan gambar memakai disk `local`; berkas tidak disimpan sebagai URL publik.
- Impor keyword: Laravel Excel untuk XLSX, XLS, dan CSV.
- Route modul aplikasi dilindungi middleware `auth` dan `verified`; route profil memakai `auth`.

### Aktor dan batas akses

Saat ini ada satu jenis aktor operasional: pengguna yang sudah login. Pendaftaran publik dinonaktifkan; akun harus disiapkan oleh operator tepercaya. Belum ada role, permission, pemilik record, maupun pemisahan data per pengguna. Record modul dapat dikelola oleh setiap pengguna yang lolos middleware.

Route memakai middleware `verified`, tetapi model `User` saat ini tidak mengimplementasikan `MustVerifyEmail`. Karena itu middleware Laravel tidak benar-benar mewajibkan verifikasi untuk model ini. Route verifikasi sudah tersedia, namun perilaku end-to-end verifikasi perlu dianggap belum terjamin.

## 3. Modul yang sudah ada

| Modul | Route utama | Data yang dikelola | Kondisi implementasi |
|---|---|---|---|
| Autentikasi | `/login`, reset password | Akun dan sesi | Breeze; login, logout, dan reset tersedia. Pendaftaran publik dinonaktifkan; akun dibuat oleh operator tepercaya. |
| Dashboard | `/dashboard` | Tidak ada data ringkasan tersimpan | Menu, alur, dan status aplikasi "Aktif" ditampilkan; status ringkasan bersifat statis dan bukan hasil pemeriksaan database atau kondisi layanan. |
| Profil akun | `/profile` | Nama, email, password, akun pengguna | Ubah profil/password dan hapus akun. |
| Product Knowledge | `/product-knowledge` | Nama layanan, deskripsi, manfaat, keyword, dokumen | Input manual atau unggah PDF/DOC/DOCX. Teks dokumen tidak diekstrak otomatis. |
| Google Ads Keywords | `/keywords` | Keyword, volume, competition, CPC, status | CRUD manual, impor berkas, urut CPC menurun, pagination. |
| Referensi Artikel | `/referensi-artikel` | Judul artikel, URL opsional, keyword, meta description, isi artikel, foto | CRUD artikel; foto terhubung ke Image Suggestions dan setiap referensi otomatis membuat/menyinkronkan artikel SEO. Catatan tidak lagi diminta. |
| AI Article Engine | `/artikel-ai` | Judul, keyword, konten, status | Chat tanya-jawab dan bantuan penulisan artikel melalui OpenAI Chat Completions; jawaban dapat disimpan sebagai draft dan diteruskan ke SEO Editor. Membutuhkan API key dan koneksi layanan eksternal. |
| Image Suggestions | `/saran-gambar` | Berkas foto | Galeri upload foto lokal tanpa metadata isian; foto dapat dipilih di SEO Editor; tidak mencari/menghasilkan gambar eksternal. |
| SEO Article Editor | `/seo-editor` | Judul, focus keyword, slug, meta description, konten, status, sumber AI/Referensi opsional, foto opsional | CRUD konten; artikel referensi tersinkron otomatis, terhubung ke draft AI dan galeri foto; belum ada penerbitan atau pemeriksaan skor SEO otomatis. |
| CRUD modul bersama | Dipakai empat modul konten dan Product Knowledge | Operasi daftar/form/simpan/ubah/hapus | Berbagi `ModuleCrudController` dan view generik. |

Article references memiliki foreign key opsional ke foto Image Suggestions dan SEO Article terkait. Membuat/memperbarui referensi membuat atau menyinkronkan satu artikel SEO; menghapus referensi tidak menghapus artikel SEO. SEO articles memiliki foreign key opsional ke draft AI dan foto; relasi dikosongkan bila draft/foto dihapus. Data tetap tidak terhubung ke keywords atau Product Knowledge.

## 4. Proses bisnis dan workflow

### 4.1 Persiapan akun dan akses

1. Operator tepercaya menyiapkan akun pengguna; aplikasi tidak menyediakan pendaftaran publik.
2. Pengguna login; autentikasi menerapkan pembatasan percobaan login.
3. Setelah login, aplikasi mengarahkan pengguna ke dashboard. Halaman modul memerlukan autentikasi.
4. Pengguna dapat mengelola profil, mengganti password, atau menghapus akun setelah memasukkan password saat ini.

Catatan: fitur verifikasi email memiliki route dan layar, tetapi dukungan pada model pengguna belum lengkap. Jangan mengandalkan verifikasi sebagai kontrol akses saat ini.

### 4.2 Alur kerja konten SEO

Alur operasional yang dapat dijalankan saat ini:

1. **Siapkan Product Knowledge**: isi layanan secara manual atau simpan dokumen sumber. Dokumen berfungsi sebagai lampiran; kontennya tidak diparse.
2. **Riset keyword**: tambah keyword satu per satu atau impor laporan. Tinjau volume, competition, CPC, dan status pada daftar.
3. **Kumpulkan referensi**: simpan judul, keyword, meta description, dan isi artikel sumber; unggah/pilih foto bila perlu.
4. **Simpan dan sinkronkan**: setiap referensi otomatis membuat artikel SEO; edit konten/foto dari referensi menyinkronkan artikel SEO yang sama.
5. **Diskusikan dan susun draft artikel**: ajukan pertanyaan atau instruksi penulisan di chat AI Article Engine. Riwayat chat tersedia selama halaman tetap terbuka. Pilih jawaban yang ingin disimpan, isi judul dan keyword opsional, lalu simpan sebagai draft; draft manual tetap tersedia.
6. **Teruskan draft**: dari daftar AI Article Engine, pilih **Buat SEO** untuk membawa judul, keyword, dan konten draft ke form SEO Editor.
7. **Pilih foto**: pilih thumbnail di galeri foto pada SEO Editor atau unggah foto baru. Foto baru juga masuk ke Image Suggestions.
8. **Siapkan artikel SEO**: lengkapi slug, meta description, dan status, lalu simpan. Artikel tetap tertaut ke sumber dan foto bila dipilih.
9. **Tinjau dan tindak lanjuti secara manual**: aplikasi belum punya persetujuan editorial formal atau penerbitan ke CMS.

Dashboard menggambarkan tiga tahap konseptual: persiapan data, analisis/penulisan, optimasi/review. Tahap ini tidak ditegakkan sebagai status workflow oleh aplikasi.

```mermaid
sequenceDiagram
    actor Pengguna
    participant Dashboard
    participant PK as Product Knowledge
    participant KW as Keywords
    participant REF as Referensi Artikel
    participant AI as AI Article Engine
    participant IMG as Image Suggestions
    participant SEO as SEO Article Editor

    Pengguna->>Dashboard: Buka menu setelah login
    Pengguna->>PK: Isi layanan atau unggah dokumen
    Pengguna->>KW: Tambah keyword atau impor laporan
    Pengguna->>REF: Simpan artikel referensi, metadata SEO, dan foto
    REF->>SEO: Buat/sinkronkan artikel SEO otomatis
    Pengguna->>AI: Tulis dan simpan draft secara manual
    Pengguna->>SEO: Teruskan draft; judul, keyword, konten terisi otomatis
    Pengguna->>IMG: Unggah foto saja bila perlu
    Pengguna->>SEO: Pilih foto tersimpan/unggah foto baru dan lengkapi metadata
    Note over PK,SEO: Referensi, draft AI, dan foto tertaut; review dan publikasi di luar sistem
```

### 4.3 Siklus data umum

Untuk modul yang menggunakan CRUD bersama, daftar menampilkan maksimal 10 record per halaman. Pengguna membuat atau mengedit melalui form; server memvalidasi input, menyimpan record, lalu kembali ke daftar dengan pesan sukses. Hapus dilakukan dengan konfirmasi browser. Keywords memiliki controller dan tampilan khusus, tetapi tetap menggunakan pola daftar/form/simpan/ubah/hapus.

### 4.4 Workflow impor keyword

1. Pengguna mengunggah XLSX, XLS, atau CSV maksimal 5 MB.
2. Baris header dibaca dari baris ke-4; kolom yang dipakai adalah `keyword`, `impr`, `clicks`, `cost`, dan `match_type`.
3. Baris tanpa keyword dilewati. Keyword dibuat lowercase dan tanda kutip/tanda kurung luar dibuang, lalu baris dengan keyword normal digabung.
4. `impr` dijumlahkan menjadi `search_volume`; `competition` diisi dari nilai `match_type` unik; `cpc` dihitung sebagai total `cost` dibagi total `clicks` (atau 0 jika tidak ada klik).
5. Record baru mendapat status `baru`; keyword yang telah ada diperbarui tanpa mengubah statusnya.
6. Daftar menampilkan CPC terbesar lebih dahulu, lalu ID menaik.

Format impor ini berasal dari implementasi saat ini; template contoh yang resmi belum disediakan.

## 5. Aturan bisnis dan status saat ini

- Relasi SEO ke draft AI dan foto opsional; menghapus draft/foto tidak menghapus artikel SEO.
- Galeri Image Suggestions menerima foto saja. Nama file disimpan internal, sedangkan metadata lama tidak lagi diisi melalui UI.
- AI Article dan SEO Article menerima `status` string bebas yang wajib diisi; pilihan nilai baku selain default `draft` belum ditegakkan server.
- Keyword baru berstatus `baru`; saat update, status wajib diisi dengan string maksimal 50 karakter.
- Product Knowledge mode dokumen hanya menyimpan file dan membentuk `nama_layanan` dari nama file. Tidak ada ekstraksi isi PDF/Word.
- Gambar dibatasi JPG/JPEG, PNG, GIF, WEBP, maksimal 5 MB. Dokumen Product Knowledge dibatasi PDF/DOC/DOCX, maksimal 10 MB.
- Penghapusan record gambar/dokumen juga mencoba menghapus berkas lokal; kegagalan hapus berkas dicatat sebagai warning.
- Dashboard berisi ringkasan statis, termasuk status aplikasi "Aktif", bukan agregasi database atau pemeriksaan kondisi layanan.
- Integrasi AI chat memakai OpenAI Chat Completions dan memerlukan `GEMINI_API_KEY`; konfigurasi model dapat diatur dengan `GEMINI_MODEL`. Riwayat chat tidak dipersistenkan dan jawaban AI tidak tersimpan sebagai draft sampai pengguna memilih menyimpannya.
- Belum ada image search, pemeriksaan SEO otomatis, workflow approval, atau integrasi publish.

## 6. Milestone pengembangan ke depan (usulan)

Milestone berikut adalah rekomendasi bertahap, bukan komitmen scope atau fitur yang sudah tersedia. Pemilik produk perlu menyetujui kebijakan dan kriteria sebelum implementasi.

### M0 - Baseline dan dokumentasi

- **Status**: dokumentasi dasar dibuat melalui blueprint dan manual per modul ini.
- **Selesai bila**: kondisi aktual, cara penggunaan, batasan, serta diagram tiap modul tercatat dan aturan agent tercantum di `AGENTS.md`.

### M1 - Kejelasan akses dan kualitas data

- Tetapkan proses provisioning akun, siapa yang boleh mengelola data, serta apakah data perlu dipisah per pengguna/organisasi. Pendaftaran publik saat ini nonaktif; akun yang login tetap berbagi data.
- Lengkapi strategi verifikasi email bila memang diwajibkan; definisikan role/permission bila dibutuhkan.
- Tetapkan kosakata status editorial dan validasi unik/format yang benar-benar diperlukan.
- **Selesai bila**: keputusan disetujui, aturan server dan UI konsisten, migrasi aman, dan tes akses/validasi mencakup skenario izin.

### M2 - Workflow editorial yang terhubung

- Putuskan relasi artikel dengan keyword, Product Knowledge, referensi, dan gambar.
- Definisikan kepemilikan, penyuntingan, serta state draft/review/approved (nilai final menunggu keputusan produk).
- **Selesai bila**: pengguna dapat menelusuri bahan sumber dari satu naskah dan status transisi diuji.

### M3 - Bantuan generasi dan pemeriksaan konten

- Evaluasi kebutuhan penyimpanan riwayat, biaya, privasi, dan image search pada integrasi AI yang sudah tersedia.
- Tambahkan review manusia, penanganan kegagalan provider yang dapat dipulihkan, dan pencatatan hasil bila disetujui.
- **Selesai bila**: output bisa diedit, tidak dipublikasikan otomatis tanpa kebijakan, dan tes tidak bergantung pada penyedia eksternal.

### M4 - Penerbitan dan pengukuran

- Tentukan CMS/kanal publikasi, proses persetujuan, SEO checklist, dan metrik yang diperlukan.
- Buat integrasi penerbitan/analitik hanya setelah kontrak data, retry, dan audit trail disepakati.
- **Selesai bila**: publikasi dapat dilacak, kegagalan dapat dipulihkan, dan hasil dapat dilaporkan.

## 7. Panduan pemeliharaan blueprint

Setiap perubahan workflow lintas modul, aturan bisnis, batas akses, skema integrasi, atau keputusan roadmap harus tercermin di dokumen ini. Perubahan satu layar/validasi lokal cukup memperbarui manual modul terkait. Cantumkan perilaku yang benar-benar dibuktikan kode, dan pertahankan roadmap sebagai usulan sampai disetujui.