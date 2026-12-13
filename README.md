# Praktikum 11 — Autentikasi dan Manajemen Sesi PHP

Proyek **Lab11Web** adalah lanjutan dari base project Praktikum 10 (PHP OOP dan Framework Modular). Pada praktikum ini ditambahkan fitur **registrasi, login, logout, session, dan pembatasan akses berbasis login serta role** tanpa mengubah struktur modular yang sudah ada (class, module, template, front controller, dan routing whitelist).

| Identitas | Keterangan |
|---|---|
| Nama | Nurfaiz Pradibto Nugroho |
| NIM | 312510172 |
| Kelas | I253C |
| Mata kuliah | Pemrograman Web |
| Program studi | S1 Teknik Informatika |

---

## Daftar Isi

1. [Fitur](#1-fitur)
2. [Teknologi](#2-teknologi)
3. [Struktur Direktori](#3-struktur-direktori)
4. [Konfigurasi dan Cara Menjalankan](#4-konfigurasi-dan-cara-menjalankan)
5. [Skema Database](#5-skema-database)
6. [Daftar Route](#6-daftar-route)
7. [Implementasi dan Tangkapan Layar](#7-implementasi-dan-tangkapan-layar)
8. [Pengujian](#8-pengujian)
9. [Aspek Keamanan](#9-aspek-keamanan)
10. [Kendala dan Solusi](#10-kendala-dan-solusi)
11. [Akun Uji](#11-akun-uji)
12. [Daftar Tangkapan Layar](#12-daftar-tangkapan-layar)

---

## 1. Fitur

- Registrasi pengguna dengan validasi sisi server (nama, email valid, password minimal 8 karakter, konfirmasi password, email unik).
- Password disimpan sebagai hash (`password_hash()`), diperiksa dengan `password_verify()`.
- Login dengan pesan gagal yang umum, serta `session_regenerate_id(true)` setelah login berhasil.
- Logout yang menghapus data session, cookie session, dan menghentikan session.
- Dashboard dan halaman profil yang hanya bisa dibuka setelah login.
- Pembatasan akses route di sisi server melalui `$protectedRoutes` (login) dan `Auth::requireRole()` (role).
- Halaman khusus admin (`admin/kelola`) yang menolak role `user` dengan HTTP 403.
- Navigasi sidebar yang menyesuaikan status login dan role.
- CRUD artikel dari Praktikum 10 tetap berjalan; tambah, ubah, dan hapus kini wajib login (hapus memakai method POST).

## 2. Teknologi

PHP 8.x (OOP, MySQLi prepared statement, session), Apache dengan `mod_rewrite`, MySQL/MariaDB, XAMPP atau Laragon, Visual Studio Code, dan phpMyAdmin.

## 3. Struktur Direktori

```
Lab11Web/
├── .htaccess
├── config.php
├── index.php                  # front controller + routing whitelist
├── README.md
├── class/
│   ├── Database.php           # CRUD artikel + findUserByEmail() + registerUser()
│   ├── Form.php
│   └── Auth.php               # [BARU] check, user, requireLogin, requireRole
├── module/
│   ├── artikel/               # index, tambah, ubah, hapus
│   ├── auth/                  # [BARU] register, login, logout
│   ├── dashboard/             # [BARU] index
│   ├── profil/                # [BARU] index
│   └── admin/                 # [BARU] kelola
├── template/                  # header, sidebar, footer
├── sql/
│   └── praktikum11.sql
└── docs/screenshots/          # tangkapan layar untuk dokumentasi ini
```

Struktur pada VS Code:

![Struktur direktori project Lab11Web di VS Code](images/img-1.png)

## 4. Konfigurasi dan Cara Menjalankan

1. **Letakkan project** di `htdocs` (XAMPP) atau `www` (Laragon) dengan nama folder `Lab11Web`, sehingga alamatnya `http://localhost/Lab11Web/`.
2. **Nyalakan Apache dan MySQL** melalui XAMPP atau Laragon.
3. **Siapkan database.** Buka phpMyAdmin, pilih database yang dipakai aplikasi (`latihan_oop`), lalu jalankan `sql/praktikum11.sql` atau perintah pada bagian [Skema Database](#5-skema-database).
4. **Sesuaikan `config.php`.** Nilai `DB_NAME` harus sama dengan database yang berisi tabel `users`:

   ```php
   define("DB_HOST", "localhost");
   define("DB_USER", "root");
   define("DB_PASS", "");
   define("DB_NAME", "latihan_oop");
   define("BASE_URL", "/Lab11Web");
   ```

5. **Pastikan `mod_rewrite` aktif** dan `AllowOverride All` diatur untuk folder htdocs. Sesuaikan `RewriteBase /Lab11Web/` pada `.htaccess`.
6. **Buka aplikasi** di `http://localhost/Lab11Web/`.

> Jika nama folder berbeda, ganti `/Lab11Web` di `.htaccess`, `class/Auth.php`, modul `auth`, `dashboard`, `artikel`, dan `template/sidebar.php`.

## 5. Skema Database

Tabel `users` dari Praktikum 10 diperluas dengan kolom autentikasi:

```sql
ALTER TABLE users
  ADD COLUMN password_hash VARCHAR(255) NOT NULL,
  ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user',
  ADD UNIQUE KEY uq_users_email (email);
```

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | INT, auto increment | Primary key |
| `nama` | VARCHAR(100) | Nama pengguna |
| `email` | VARCHAR(150) | UNIQUE |
| `password_hash` | VARCHAR(255) | Hasil `password_hash()`, bukan password asli |
| `role` | VARCHAR(20) | `user` (bawaan) atau `admin` |

Perintah di atas cocok untuk tabel yang masih kosong. Jika tabel sudah berisi data, akun lama akan memiliki `password_hash` kosong dan **tidak bisa login** (lihat [Kendala dan Solusi](#10-kendala-dan-solusi)).

## 6. Daftar Route

Semua route didaftarkan pada whitelist `$routes` di `index.php`. Path file tidak pernah dibentuk langsung dari input URL.

| Route | File | Hak akses |
|---|---|---|
| `artikel/index` | `module/artikel/index.php` | Publik |
| `artikel/tambah` | `module/artikel/tambah.php` | Login |
| `artikel/ubah` | `module/artikel/ubah.php` | Login |
| `artikel/hapus` | `module/artikel/hapus.php` | Login (POST) |
| `auth/register` | `module/auth/register.php` | Publik |
| `auth/login` | `module/auth/login.php` | Publik |
| `auth/logout` | `module/auth/logout.php` | Publik |
| `dashboard/index` | `module/dashboard/index.php` | Login |
| `profil/index` | `module/profil/index.php` | Login |
| `admin/kelola` | `module/admin/kelola.php` | Login + role `admin` |

Route yang tidak terdaftar menghasilkan **404**. Pengguna dengan role tidak sesuai menerima **403**.

## 7. Implementasi dan Tangkapan Layar

### 7.1 Class `Database`: method autentikasi

Dua method ditambahkan tanpa mengubah constructor maupun CRUD lama. `findUserByEmail()` mengambil pengguna berdasarkan email, dan `registerUser()` menyimpan pengguna baru dengan role `user` yang ditetapkan di server. Keduanya memakai prepared statement.

![Method findUserByEmail dan registerUser pada Database.php](images/img-2.png)

Tampilan bagian atas class (koneksi dan CRUD artikel):

![Bagian atas class Database.php](images/img-3.png)

### 7.2 Class `Auth`

Memusatkan pemeriksaan status login dan role:

| Method | Fungsi |
|---|---|
| `check()` | `true` jika `$_SESSION["user"]` ada |
| `user()` | Mengembalikan data pengguna dari session |
| `requireLogin()` | Mengalihkan ke halaman login bila belum login |
| `requireRole($role)` | Mengirim 403 bila role tidak sesuai |

![Isi class Auth.php](images/img-4.png)

### 7.3 Front controller `index.php`

`session_start()` berada di baris pertama, diikuti `ob_start()` agar `header("Location")` pada modul tetap aman setelah template menghasilkan output. Di dalamnya terdapat whitelist `$routes`, daftar `$protectedRoutes`, dan pemeriksaan `Auth::requireRole("admin")` untuk `admin/kelola`.

![index.php: session_start, routes, dan protectedRoutes](images/img-5.png)

### 7.4 Registrasi

Form menerima nama, email, password, dan konfirmasi password. Validasi server berjalan berurutan, kemudian password di-hash sebelum disimpan.

![Halaman registrasi](images/img-6.png)

### 7.5 Login

Login mengambil pengguna berdasarkan email dan memeriksa password dengan `password_verify()`. Jika gagal, pesan yang tampil bersifat umum agar tidak membocorkan apakah email terdaftar.

![Halaman login](images/img-7.png)

Pesan saat login gagal:

![Login gagal: Email atau password tidak sesuai](images/img-8.png)

### 7.6 Dashboard

Setelah login berhasil, pengguna diarahkan ke dashboard yang menampilkan nama, email, dan role dari session. Sidebar berganti menjadi menu untuk pengguna login.

![Dashboard pengguna dengan role user](images/img-9.png)

Dashboard yang diakses melalui URL `localhost/Lab11Web/dashboard/index`:

![Dashboard melalui URL dashboard/index](images/img-10.png)

### 7.7 Role admin

Role tidak dapat dipilih pada form registrasi. Untuk membuat akun admin, ubah role lewat phpMyAdmin pada akun uji (ganti email sesuai akun Anda), lalu **logout dan login ulang** agar session membaca role baru:

```sql
UPDATE users SET role = 'admin'
WHERE email = 'nurfaiznugroho2@gmail.com';
```

Dashboard akun admin menampilkan `Role: admin` dan menu **Kelola (Admin)**:

![Dashboard akun admin](images/img-11.png)

Halaman pengelolaan hanya dapat dibuka oleh role `admin`:

![Halaman admin/kelola](images/img-14.png)

## 8. Pengujian

Kolom **Bukti** menunjuk ke tangkapan layar yang sudah ada. Skenario yang belum memiliki tangkapan layar ditandai dan perlu dilengkapi sebelum pengumpulan.

| No | Skenario | Hasil yang diharapkan | Bukti |
|---|---|---|---|
| 1 | Akses `/auth/register` | Form registrasi tampil | Ada: [Gambar 07](#74-registrasi) |
| 2 | Registrasi data kosong / email tidak valid | Validasi server menolak data | Belum ada tangkapan layar |
| 3 | Password kurang dari 8 karakter | Registrasi ditolak | Belum ada tangkapan layar |
| 4 | Email sudah digunakan | Pesan "Email sudah terdaftar." | Belum ada tangkapan layar |
| 5 | Registrasi valid | Data tersimpan; password berupa hash | Belum ada tangkapan layar (kolom `password_hash` pada gambar 02 masih kosong) |
| 6 | Login dengan password salah | Ditolak dengan pesan umum | Ada: [Gambar 08](#75-login) |
| 7 | Login benar | Session dibuat, dashboard terbuka | Ada: [Gambar 09](#76-dashboard) |
| 8 | Akses dashboard tanpa login | Dialihkan ke halaman login | Belum ada tangkapan layar |
| 9 | Refresh dashboard | Status login tetap aktif | Belum ada tangkapan layar |
| 10 | Logout lalu akses dashboard | Session berakhir; akses ditolak | Belum ada tangkapan layar |
| 11 | Akses route tak terdaftar | Router menampilkan 404 | Belum ada tangkapan layar |
| 12 | Role user membuka `admin/kelola` | Server menolak dengan 403 | Belum ada tangkapan layar (gambar 13 hanya menunjukkan akses oleh admin) |
| + | Role admin membuka `admin/kelola` | Halaman pengelolaan tampil | Ada: [Gambar 13](#77-role-admin) |

### Pengujian hash password

Buka tabel `users` di phpMyAdmin (tab **Jelajahi**). Kolom `password_hash` harus berisi string yang diawali `$2y$` (bcrypt pada `PASSWORD_DEFAULT`), bukan password asli.

Gambar berikut menunjukkan kondisi **akun lama dari Praktikum 10**: kolom `password_hash` masih kosong sehingga akun tersebut tidak dapat login.

![Tabel users: akun lama dengan password_hash kosong](docs/screenshots/02-tabel-users-akun-lama.png)

> **Perlu dilengkapi:** ambil tangkapan layar tabel `users` setelah mendaftar akun baru lewat form registrasi, dengan `password_hash` berisi `$2y$10$...`, lalu tambahkan di bagian ini.

## 9. Aspek Keamanan

| Praktik | Penerapan |
|---|---|
| Hash password | `password_hash($password, PASSWORD_DEFAULT)` saat registrasi |
| Verifikasi password | `password_verify()` saat login |
| Prepared statement | Semua query yang menerima input memakai `bind_param` |
| Regenerasi session | `session_regenerate_id(true)` setelah login |
| Data session minimum | Hanya `id`, `nama`, `email`, `role`; tanpa password atau hash |
| Pesan gagal umum | "Email atau password tidak sesuai." |
| Output aman | `htmlspecialchars()` pada semua data pengguna |
| Pemeriksaan di server | `Auth::requireLogin()` dan `Auth::requireRole()` di router |
| Whitelist route | Path file tidak dibentuk dari input URL |
| Role dari server | `registerUser()` menetapkan role `user`; form tidak punya field role |
| Hapus via POST | Operasi yang mengubah data tidak dapat dipicu lewat URL |

Pengembangan lanjutan yang disarankan: token CSRF (termasuk untuk logout), pembatasan percobaan login, dan flag `secure`/`httponly` pada cookie session.

## 10. Kendala dan Solusi

| No | Kendala | Solusi |
|---|---|---|
| 1 | Login selalu gagal dengan pesan "Email atau password tidak sesuai", padahal email dan password benar. Akun lama dari Praktikum 10 memiliki `password_hash` kosong karena kolom ditambahkan ke tabel yang sudah berisi data. | Hapus akun tanpa hash (`DELETE FROM users WHERE password_hash = '';`), lalu daftar ulang melalui form registrasi agar password tersimpan sebagai hash. |
| 2 | Perintah SQL dan pengecekan data sempat dilakukan di database yang berbeda (`db_latihan`, `latihan1`, `latihan_oop`). | Samakan database yang dipilih di phpMyAdmin dengan `DB_NAME` pada `config.php` (`latihan_oop`). |
| 3 | Nama folder project berubah dari `Lab10Web` menjadi `Lab11Web`, sehingga link dan redirect menuju path lama. | Ganti seluruh `/Lab10Web` menjadi `/Lab11Web` dengan Find and Replace in Files (Ctrl+Shift+H), termasuk `.htaccess`. |
| 4 | Role tetap `user` setelah `UPDATE` ke `admin` di phpMyAdmin. | Role disimpan di session saat login; logout lalu login ulang agar nilainya diperbarui. |
| 5 | Risiko galat "headers already sent" karena `header.php` menghasilkan output sebelum redirect di modul `login` dan `logout`. | `session_start()` diletakkan di baris pertama `index.php` dan ditambah `ob_start()`. |

## 11. Akun Uji

Password tidak dicantumkan. Buat akun melalui form registrasi, lalu ubah role akun admin melalui phpMyAdmin.

| Email | Role | Cara membuat |
|---|---|---|
| `nurfaiznugroho2@gmail.com` | `admin` | Daftar lewat form, lalu `UPDATE users SET role = 'admin' WHERE email = '...';` |
| `nurfaiznugroho@gmail.com` | `user` | Daftar lewat form (role otomatis `user`) |

## 12. Daftar Tangkapan Layar

| No | Berkas | Keterangan |
|---|---|---|
| 01 | `docs/screenshots/01-struktur-direktori.png` | Struktur direktori project |
| 02 | `docs/screenshots/02-tabel-users-akun-lama.png` | Tabel `users`: akun lama, `password_hash` kosong |
| 03 | `docs/screenshots/03-database-method-auth.png` | Method `findUserByEmail` dan `registerUser` |
| 04 | `docs/screenshots/04-database-keseluruhan.png` | Bagian atas `Database.php` |
| 05 | `docs/screenshots/05-class-auth.png` | Class `Auth` |
| 06 | `docs/screenshots/06-index-routes.png` | `index.php`: session, routes, protectedRoutes |
| 07 | `docs/screenshots/07-halaman-registrasi.png` | Halaman registrasi |
| 08 | `docs/screenshots/08-login-gagal.png` | Pesan login gagal |
| 09 | `docs/screenshots/09-dashboard-user.png` | Dashboard role `user` |
| 10 | `docs/screenshots/10-halaman-login.png` | Halaman login |
| 11 | `docs/screenshots/11-dashboard-url.png` | Dashboard melalui URL `dashboard/index` |
| 12 | `docs/screenshots/12-dashboard-admin.png` | Dashboard role `admin` |
| 13 | `docs/screenshots/13-admin-kelola.png` | Halaman `admin/kelola` |

## Referensi

- Modul Praktikum 11: Autentikasi dan Manajemen Sesi PHP.
- Modul Praktikum 10: PHP OOP dan Framework Modular.
- PHP Manual: [Sessions](https://www.php.net/manual/en/book.session.php), [password_hash()](https://www.php.net/manual/en/function.password-hash.php), [password_verify()](https://www.php.net/manual/en/function.password-verify.php), [MySQLi Prepared Statements](https://www.php.net/manual/en/mysqli.quickstart.preparedstatements.php).
