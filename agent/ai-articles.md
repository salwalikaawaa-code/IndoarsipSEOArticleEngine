# Manual Modul AI Article Engine

## Status dan tujuan

Modul menyediakan chat untuk tanya-jawab dan bantuan menyusun atau merevisi artikel melalui OpenAI Chat Completions, selain pengelolaan draft artikel. Jawaban chat dapat disimpan sebagai draft dan diteruskan ke SEO Article Editor. Integrasi AI memerlukan API key dan koneksi server ke layanan OpenAI.

## Cara menggunakan

1. Tambahkan Secret API key OpenAI yang valid pada `GEMINI_API_KEY` di `.env` (umumnya diawali `sk-`; teks contoh, key yang disamarkan dengan `...`, atau key dari penyedia lain tidak diterima). Model dapat diubah dengan `GEMINI_MODEL` (default `gemini-3.5-flash-lite`). Setelah mengubah konfigurasi, jalankan `php artisan config:clear`.
2. Dari dashboard pilih **AI Article Engine**, lalu **Chat dengan AI**.
3. Ajukan pertanyaan atau minta bantuan membuat kerangka, artikel, maupun revisi. Percakapan lanjutan memakai konteks chat selama halaman tetap terbuka.
4. Pada jawaban yang ingin dipakai sebagai artikel, isi judul dan keyword opsional lalu pilih **Simpan jawaban sebagai draft**. Draft muncul di daftar modul dan dapat diubah.
5. Dari daftar draft, pilih **Buat SEO**. Judul, keyword, dan konten dibawa ke SEO Article Editor; simpan artikel untuk mempertahankan relasi ke draft asal.
6. Draft juga dapat dibuat secara manual menggunakan **Tambah Data**.

## Aturan dan batasan

- `title` wajib string maksimal 255 karakter.
- `keyword` dan `content` boleh kosong pada form draft manual; saat menyimpan jawaban chat, `content` wajib diisi dan maksimal 60.000 karakter.
- `status` wajib string maksimal 50 karakter, tetapi tidak dibatasi ke daftar status tertentu. Draft dari chat selalu memakai status `draft`.
- Record diurutkan terbaru dan dipaginasi 10 per halaman.
- Endpoint chat hanya menerima hingga 20 pesan, setiap pesan maksimal 8.000 karakter; request dibatasi 10 kali per menit per pengguna/IP.
- API key dibaca dari konfigurasi server dan tidak dikirimkan ke browser. Key harus diawali `sk-` dan bukan teks placeholder. Jika key belum valid atau provider gagal, halaman menampilkan pesan kesalahan.
- Pesan percakapan dikirim ke OpenAI sesuai permintaan pengguna; pertimbangkan privasi dan biaya layanan sebelum memakai data sensitif.
- Riwayat percakapan hanya disimpan di memori halaman browser; riwayat tidak tersimpan ketika halaman ditutup atau dimuat ulang.
- Jawaban AI tidak otomatis disimpan. Pengguna memilih jawaban, mengisi judul/keyword, dan menyimpannya sebagai draft.
- Chat memakai instruksi agar AI membantu tanya-jawab dan penulisan berbahasa Indonesia, serta tidak mengarang fakta bisnis yang belum dikonfirmasi. Pengguna tetap perlu meninjau isi sebelum dipublikasikan.
- Belum ada version history, approval, atau publish.
- Draft dapat diteruskan ke SEO Article Editor. Focus keyword dan konten diisi dari keyword dan konten draft; editor dapat mengubahnya sebelum menyimpan.
- Artikel SEO menyimpan relasi ke draft asal, yang menjadi null bila draft dihapus.
- Status tidak membatasi perpindahan tahap maupun akses pengguna.

## Diagram UML - chat AI, simpan draft, dan teruskan ke SEO Editor

```mermaid
sequenceDiagram
    actor Editor
    participant Chat as Chat AI
    participant Controller as AiArticleController
    participant Provider as OpenAI API
    participant Model as AiArticle
    participant DB as ai_articles
    participant SEO as SEO Article Editor
    Editor->>Chat: Kirim pertanyaan/instruksi artikel
    Chat->>Controller: POST /artikel-ai/chat/message dengan riwayat
    Controller->>Controller: Validasi pesan dan konfigurasi API key
    Controller->>Provider: POST chat completion
    Provider-->>Controller: Jawaban AI
    Controller-->>Chat: JSON jawaban
    Editor->>Chat: Pilih simpan jawaban, isi judul dan keyword
    Chat->>Controller: POST /artikel-ai/chat/drafts
    Controller->>Model: Create draft berstatus draft
    Model->>DB: Simpan artikel
    Controller-->>Chat: Konfirmasi dan tautan edit
    Editor->>Controller: Pilih Buat SEO
    Controller-->>SEO: Buka form dengan judul, keyword, konten, dan ID draft
    SEO->>DB: Simpan SEO article dengan relasi ke draft asal
    Note over Editor,DB: Riwayat chat tidak disimpan; draft hanya dibuat setelah tindakan pengguna
```

## Area implementasi dan validasi

- Route/controller/model: `routes/web.php`, `app/Http/Controllers/AiArticleController.php`, `app/Models/AiArticle.php`.
- View chat dan CRUD: `resources/views/ai-articles/chat.blade.php`, `resources/views/modules/`.
- Konfigurasi provider: `config/services.php` dan `.env` (`GEMINI_API_KEY`, `GEMINI_MODEL`).
- Skema: tabel `ai_articles` pada migrasi `create_content_module_tables`.
- Tes chat, validasi provider, dan simpan draft: `tests/Feature/AiArticleChatTest.php`; tes CRUD dan transfer ke SEO: `tests/Feature/ContentModuleCrudTest.php`.
- AI eksternal berbiaya dan memerlukan kredensial penyedia yang sah; tes memakai HTTP fake dan tidak menghubungi layanan eksternal.
