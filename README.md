# SIMBAR — Sistem Manajemen Inventaris Barang (PHP + MySQL + Bootstrap 5)

## Cara Pasang di XAMPP

1. Copy seluruh folder `simbar-php` ke `C:\xampp\htdocs\` lalu rename jadi `simbar`.
   Hasil: `C:\xampp\htdocs\simbar\`
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Buat user MySQL `simbar_uts` dengan password `12345678` (atau sesuaikan di `koneksi.php`).
   - Via phpMyAdmin → User accounts → Add user account → centang "Create database with same name and grant all privileges" tidak perlu; cukup berikan privilege ke `db_simbar`.
4. Import database:
   - Buka phpMyAdmin → Import → pilih file `db_simbar.sql` → Go.
5. Buat akun admin:
   - Buka `http://localhost/simbar/setup_admin.php` sekali, lalu **hapus** file tersebut.
   - Default login → username: `admin`, password: `admin123`
6. Buka `http://localhost/simbar/login.php`.

## Struktur File

| File              | Fungsi                                                    |
|-------------------|-----------------------------------------------------------|
| `koneksi.php`     | Koneksi `mysqli_connect()` + error handling               |
| `auth.php`        | Proteksi sesi (redirect ke login bila belum login)        |
| `login.php`       | Form login Bootstrap card + verifikasi sesi               |
| `logout.php`      | `session_destroy()` dan redirect                          |
| `dashboard.php`   | Tampil data barang (Read) + tombol aksi                   |
| `tambah.php`      | Form Create (INSERT INTO)                                 |
| `edit.php`        | Form Update prefilled (UPDATE ... WHERE)                  |
| `hapus.php`       | Delete + konfirmasi JS pada link di dashboard             |
| `setup_admin.php` | Helper sekali pakai untuk membuat admin ber-hash          |
| `db_simbar.sql`   | Skema database + data contoh                              |

## Pemetaan Materi

- **Fitur A (Auth & Sesi)** → `login.php`, `logout.php`, `auth.php`
- **Fitur B (Koneksi & Read)** → `koneksi.php`, `dashboard.php`
- **Fitur C (Create & Update)** → `tambah.php`, `edit.php`
- **Fitur D (Delete & Konfirmasi)** → `hapus.php` + tombol di `dashboard.php`
