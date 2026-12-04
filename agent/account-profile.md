# Manual Modul Profil Akun

## Status dan tujuan

Modul profil memungkinkan pengguna login mengubah nama/email, mengganti password, dan menghapus akunnya sendiri. Route ada di `routes/web.php`; form utama berada di halaman `/profile`.

## Cara menggunakan

1. Buka menu akun di navigasi dan pilih **Profile**.
2. Pada bagian informasi profil, ubah nama dan/atau email lalu simpan.
3. Jika mengganti password, isi password saat ini, password baru, dan konfirmasinya pada form password.
4. Untuk menghapus akun, gunakan bagian penghapusan akun dan masukkan password saat ini. Operasi ini mengeluarkan pengguna dari sesi.

## Aturan dan dampak

- Nama wajib diisi, teks maksimal 255 karakter.
- Email wajib valid, lowercase, maksimal 255 karakter, dan unik selain milik pengguna saat ini.
- Mengubah email mengosongkan `email_verified_at`. Karena model `User` belum mengimplementasikan `MustVerifyEmail`, belum ada proses verifikasi ulang yang efektif.
- Penghapusan akun memerlukan password saat ini, logout, penghapusan record `users`, invalidasi sesi, dan regenerasi token CSRF.
- Tidak ada penghapusan atau perpindahan data modul berdasarkan pengguna: record modul saat ini tidak mempunyai `user_id`.
- Perubahan password menggunakan aturan form autentikasi Breeze dan password tersimpan dengan cast hashed pada model.

## Diagram UML - ubah profil atau hapus akun

```mermaid
sequenceDiagram
    actor Pengguna
    participant Form as Halaman Profil
    participant Controller as ProfileController
    participant Request as Validasi Profil
    participant User as User Model
    participant DB as Database
    Pengguna->>Form: Ubah nama/email atau pilih hapus akun
    alt Ubah profil
        Form->>Controller: PATCH /profile
        Controller->>Request: Validasi nama dan email unik
        Request-->>Controller: Data valid
        Controller->>User: Isi perubahan dan reset verified_at bila email berubah
        User->>DB: Simpan perubahan
        Controller-->>Pengguna: Redirect ke profil
    else Hapus akun
        Form->>Controller: DELETE /profile + password saat ini
        Controller->>Controller: Validasi current_password
        Controller->>User: Logout lalu hapus pengguna
        User->>DB: Hapus record pengguna
        Controller-->>Pengguna: Invalidasi sesi dan redirect ke /
    end
```

## Area implementasi dan validasi

- Route/controller: `routes/web.php`, `app/Http/Controllers/ProfileController.php`.
- Validasi profil: `app/Http/Requests/ProfileUpdateRequest.php`.
- Form: `resources/views/profile/` (informasi, password, penghapusan).
- Tes: `tests/Feature/ProfileTest.php`.
- Jika kebijakan kepemilikan data berubah, selaraskan profil dengan modul data dan [Blueprint](blueprint.md).