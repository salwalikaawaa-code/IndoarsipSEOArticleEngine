# Manual Modul Autentikasi

## Status dan tujuan

Autentikasi memakai alur Laravel Breeze untuk pendaftaran, login, logout, lupa/reset password, verifikasi email, dan konfirmasi password. Route berada di `routes/auth.php`; route dashboard dan data aplikasi berada di `routes/web.php`.

## Cara menggunakan

### Daftar dan masuk

1. Buka `/register`, isi nama, email, password, dan konfirmasi password.
2. Setelah berhasil, aplikasi menyimpan akun dan mengarahkan pengguna ke `/login`.
3. Masuk dengan email dan password. Jika berhasil, sesi diregenerasi dan aplikasi mengarahkan ke URL yang diminta sebelumnya atau dashboard.
4. Keluar melalui menu akun. Logout mengakhiri sesi dan meregenerasi token CSRF.

Login menerima maksimal lima percobaan sebelum rate limit sementara. Kunci limit memakai email lowercase dan alamat IP.

### Lupa password

1. Dari halaman login pilih lupa password.
2. Kirim email terdaftar untuk meminta link reset.
3. Buka link reset, masukkan password baru dan konfirmasinya.
4. Status berhasil/gagal ditampilkan oleh form Breeze; pengiriman email bergantung pada konfigurasi mail aplikasi.

### Verifikasi email

Route notifikasi dan link bertanda tangan tersedia. Namun model `User` saat ini tidak mengimplementasikan `Illuminate\Contracts\Auth\MustVerifyEmail`; akibatnya event pendaftaran tidak mengirim notifikasi verifikasi standar dan middleware `verified` tidak memaksa verifikasi untuk model ini. Jangan menganggap verifikasi email aktif sebelum dukungan model dan tes alurnya dilengkapi.

## Aturan dan batasan

- Email pendaftaran wajib unik, lowercase, dan valid; validasi menolak email yang memakai huruf besar.
- Password harus terkonfirmasi dan mengikuti `Rules\Password::defaults()`.
- Password disimpan melalui hashing Laravel.
- Registrasi saat ini terbuka untuk pengunjung; belum ada undangan, persetujuan admin, role, atau pembatasan pendaftaran.
- Fitur throttle berlaku pada autentikasi login dan route verifikasi yang diberi middleware throttle.
- Lihat [Blueprint](blueprint.md) untuk kebijakan akses dan rencana pengembangan.

## Diagram UML - siklus sesi

```mermaid
sequenceDiagram
    actor Pengguna
    participant Form as Login/Register
    participant Route as Route Auth
    participant Controller as Breeze Controller
    participant User as User Model
    participant DB as Database
    Pengguna->>Form: Kirim kredensial
    Form->>Route: POST request
    Route->>Controller: Validasi dan proses
    alt Pendaftaran
        Controller->>User: Buat akun dan hash password
        User->>DB: Simpan pengguna
        Controller-->>Pengguna: Redirect ke login
    else Login valid
        Controller->>DB: Cari akun dan verifikasi password
        Controller-->>Pengguna: Regenerasi sesi, buka dashboard
    else Login tidak valid
        Controller-->>Pengguna: Error validasi / rate limit
    end
```

## Area implementasi dan validasi

- Route: `routes/auth.php`, `routes/web.php`.
- Controller: `app/Http/Controllers/Auth/`.
- Model dan tabel: `app/Models/User.php`, migrasi tabel `users`.
- Tes terkait: `tests/Feature/Auth/`.
- Setelah mengubah kontrak verifikasi atau akses dashboard, perbarui manual ini dan bagian akses di [Blueprint](blueprint.md).
