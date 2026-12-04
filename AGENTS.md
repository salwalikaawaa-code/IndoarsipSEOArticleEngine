## Aturan kerja agent

1. Sebelum mengubah kode, konfigurasi, database, atau dokumentasi, baca `agent/blueprint.md` dan manual `agent/{nama_module}.md` yang terkait. Jika pekerjaan menyentuh beberapa modul, baca semua manual tersebut.
2. Tentukan modul yang terdampak dari route, controller, model, view, migration, dan alur bisnisnya; jangan menganggap nama file saja sebagai batas modul.
3. Setelah perubahan, buat atau perbarui `agent/{nama_module}.md` untuk setiap modul yang terdampak. Manual harus menjelaskan kondisi implementasi terbaru, langkah penggunaan, aturan/validasi penting, serta diagram UML Mermaid yang sesuai dengan alur aktual.
4. Jika perubahan memengaruhi alur lintas modul, batas sistem, keputusan bisnis, atau roadmap, perbarui `agent/blueprint.md` juga. Bedakan dengan jelas fitur aktif, keterbatasan yang diketahui, dan usulan masa depan.
5. Jangan mendokumentasikan fitur yang belum ada seolah-olah sudah berjalan. Tandai asumsi dan keputusan produk yang belum disetujui sebagai usulan.
6. Validasi perubahan dengan tes atau pemeriksaan yang sesuai; catat cara validasinya pada manual jika relevan. Jangan mengubah dokumentasi modul yang tidak terdampak.

## Peta dokumentasi

- Blueprint dan proses bisnis: `agent/blueprint.md`
- Autentikasi: `agent/authentication.md`
- Dashboard: `agent/dashboard.md`
- Profil akun: `agent/account-profile.md`
- Product Knowledge: `agent/product-knowledge.md`
- Keywords: `agent/keywords.md`
- Referensi artikel: `agent/article-references.md`
- Draft AI Article: `agent/ai-articles.md`
- Image Suggestions: `agent/image-suggestions.md`
- SEO Article Editor: `agent/seo-articles.md`
- Mekanisme CRUD bersama: `agent/module-crud.md`