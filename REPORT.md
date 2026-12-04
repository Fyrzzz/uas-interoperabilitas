# Laporan Praktikum API

## Ringkasan

Proyek ini telah dilengkapi dengan fitur autentikasi, otorisasi, CRUD Blog, validasi, integration testing, dan unit testing menggunakan Laravel 13 dan Laravel Passport.

### Antarmuka Pengguna

- Halaman utama berfungsi sebagai dashboard Blog.
- UI mendukung registrasi, login, dan logout.
- Pengguna dapat membuat, mengubah, dan menghapus Blog miliknya.
- Daftar dan detail Blog dapat dilihat publik.
- UI menggunakan Tailwind CSS v4 dan JavaScript fetch terhadap endpoint API.

## Fitur yang Dikerjakan

### 1. Autentikasi

- Registrasi pengguna melalui `POST /api/register`.
- Login pengguna melalui `POST /api/login`.
- Personal Access Token dibuat dengan Laravel Passport.
- Pengguna dapat melihat profil melalui `GET /api/user`.
- Logout melalui `POST /api/logout` dengan pencabutan access token.
- Endpoint login dan registrasi dibatasi dengan throttling.

### 2. Otorisasi

- Laravel Policy diterapkan pada resource Blog.
- Hanya pengguna yang memiliki relasi sebagai pemilik Blog yang dapat memperbarui atau menghapusnya.
- Pengguna lain menerima respons `403 Forbidden`.
- Pengguna belum login menerima `401 Unauthorized` untuk operasi yang dilindungi.
- Endpoint membaca daftar dan detail Blog tersedia untuk publik.

### 3. CRUD Blog

- `GET /api/blogs`: menampilkan semua Blog.
- `GET /api/blogs/{blog}`: menampilkan satu Blog.
- `POST /api/blogs`: membuat Blog milik pengguna login.
- `PUT /api/blogs/{blog}` dan `PATCH /api/blogs/{blog}`: memperbarui Blog milik pengguna.
- `DELETE /api/blogs/{blog}`: menghapus Blog milik pengguna.
- Tabel `blogs` memiliki relasi `user_id` ke tabel `users`.

### 4. Validasi

- Form Request digunakan untuk validasi registrasi, login, pembuatan, dan pembaruan.
- Registrasi memvalidasi nama, email unik dan format email, password minimum 8 karakter, serta konfirmasi password.
- Login memvalidasi format email dan password.
- Blog memvalidasi `title` sebagai data wajib dengan panjang maksimum 255 karakter.
- Isi Blog bersifat opsional dengan panjang maksimum 10.000 karakter.

### 5. Integration Testing

Integration/feature test dibuat untuk:

- Registrasi dan penerimaan access token.
- Validasi registrasi.
- Login, logout, dan penolakan kredensial salah.
- Membaca Blog sebagai tamu.
- Membuat Blog sebagai pengguna autentikasi.
- Validasi data Blog.
- Pembatasan update dan delete kepada pemilik Blog.
- Penolakan pembuatan Blog oleh pengguna belum login.

### 6. Unit Testing

Unit test dibuat untuk menguji aturan ownership pada `BlogPolicy`, meliputi:

- Pemilik dapat memperbarui Blog.
- Pemilik dapat menghapus Blog.
- Pengguna lain tidak dapat memperbarui Blog.
- Pengguna lain tidak dapat menghapus Blog.

## File Utama

- `app/Http/Controllers/AuthController.php`
- `app/Http/Controllers/BlogController.php`
- `app/Http/Requests/RegisterRequest.php`
- `app/Http/Requests/LoginRequest.php`
- `app/Http/Requests/StoreBlogRequest.php`
- `app/Http/Requests/UpdateBlogRequest.php`
- `app/Policies/BlogPolicy.php`
- `app/Models/Blog.php`
- `app/Models/User.php`
- `routes/api.php`
- `database/migrations/2026_12_03_050830_add_user_id_to_blogs_table.php`
- `tests/Feature/AuthTest.php`
- `tests/Feature/BlogApiTest.php`
- `tests/Unit/BlogModelTest.php`

## Hasil Pengujian

Pengujian lengkap dijalankan dengan Pest:

- 15 test berhasil.
- 48 assertion berhasil.
- 0 test gagal.

## Perintah Penggunaan

```bash
php artisan migrate
php artisan passport:keys
php artisan passport:client --personal --name="Praktikum API Personal Access"
php artisan serve
php artisan test --compact
```
