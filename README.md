# SeminarKu

Aplikasi manajemen seminar berbasis web menggunakan Laravel. SeminarKu membantu administrator mengelola kategori dan informasi seminar, sedangkan peserta dapat melihat seminar, melakukan pendaftaran, mengunggah bukti pembayaran, dan melihat tiket seminar.

## 1. Informasi Proyek

- Nama aplikasi: SeminarKu
- Framework: Laravel 13.48.0
- Bahasa pemrograman: PHP 8.3.33
- Database: MySQL 8.4.3
- Frontend: Blade, HTML, CSS, JavaScript
- API: REST API V1
- Autentikasi API: Laravel Sanctum
- Pengujian: PHPUnit

## 2. Fitur Aplikasi

### Administrator
- Login sebagai administrator.
- Mengelola kategori seminar.
- Mengelola data seminar (tambah, lihat, ubah, dan hapus).
- Melihat data peserta.
- Memeriksa dan memverifikasi pembayaran peserta.

### Peserta
- Registrasi akun dan login.
- Melihat daftar seminar yang tersedia.
- Melihat detail informasi seminar.
- Mendaftar seminar.
- Melihat riwayat seminar yang diikuti.
- Mengunggah bukti pembayaran.
- Melihat informasi tiket seminar.

### Keamanan
- Autentikasi login dan logout.
- Pembatasan akses berdasarkan role admin dan peserta.
- Middleware untuk melindungi halaman.
- Password disimpan dalam bentuk hash.
- Validasi input menggunakan Laravel.
- Perlindungan CSRF pada formulir web.
- Pencegahan pendaftaran seminar ganda.
- Pembatasan percobaan login menggunakan throttle.
- Validasi unggahan bukti pembayaran.

## 3. Struktur Database

Database yang digunakan bernama `db_seminarku`.

Tabel utama:
1. `users` â€“ menyimpan akun pengguna dan role.
2. `kategori_event` â€“ menyimpan kategori seminar.
3. `events` â€“ menyimpan informasi seminar.
4. `peserta` â€“ menyimpan profil peserta.
5. `pendaftaran` â€“ menyimpan data pendaftaran dan kode tiket.
6. `pembayaran` â€“ menyimpan informasi pembayaran dan bukti pembayaran.
7. `personal_access_tokens` â€“ menyimpan token autentikasi API Sanctum.

Relasi utama:
- Kategori event memiliki banyak event.
- Event termasuk dalam satu kategori.
- User memiliki satu profil peserta.
- Peserta dapat memiliki banyak pendaftaran.
- Event dapat memiliki banyak pendaftaran.
- Pendaftaran memiliki satu data pembayaran.

Dokumentasi ERD tersedia pada:

`docs/ERD_SeminarKu.md`

## 4. Persyaratan Sistem

Pastikan perangkat sudah memiliki:
- PHP 8.3 atau versi yang sesuai.
- Composer.
- MySQL.
- Laragon atau server lokal sejenis.
- Node.js dan NPM.
- Postman untuk pengujian API.

## 5. Cara Instalasi

Clone atau salin proyek ke komputer, kemudian masuk ke folder proyek.

```powershell
cd uas_rekayasaweb
```

Install dependensi:

```powershell
composer install
npm install
```

Salin file konfigurasi:

```powershell
Copy-Item .env.example .env
```

Buat application key:

```powershell
php artisan key:generate
```

Sesuaikan konfigurasi database pada `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_seminarku
DB_USERNAME=root
DB_PASSWORD=
```

Buat database `db_seminarku` melalui phpMyAdmin atau MySQL.

Jalankan migrasi dan seeder:

```powershell
php artisan migrate --seed
```

Buat symbolic link untuk penyimpanan file:

```powershell
php artisan storage:link
```

Jalankan aplikasi:

```powershell
php artisan serve
```

Buka browser:

`http://127.0.0.1:8000`

Catatan: Jika database sudah berisi data proyek, jangan menjalankan `migrate:fresh` karena perintah tersebut menghapus seluruh tabel dan data.

## 6. Akun Pengujian

### Administrator

- Email: admin@seminarku.test
- Password: Admin12345
- Role: admin

### Peserta

- Email: peserta2@seminarku.test
- Password: Peserta12345
- Role: peserta

Akun tersebut merupakan akun pengujian lokal. Ganti password dan jangan gunakan akun contoh ini pada lingkungan produksi.

## 7. Dokumentasi REST API V1

Seluruh endpoint API menggunakan prefix:

`/api/v1`

### Autentikasi

| Method | Endpoint | Fungsi |
|---|---|---|
| POST | `/api/v1/login` | Login API |
| POST | `/api/v1/logout` | Logout API admin |

### Data Seminar

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/v1/events` | Menampilkan daftar seminar |
| GET | `/api/v1/events/{id}` | Menampilkan detail seminar |
| POST | `/api/v1/events` | Menambahkan seminar |
| PUT | `/api/v1/events/{id}` | Mengubah seminar |
| DELETE | `/api/v1/events/{id}` | Menghapus seminar |

### Pendaftaran

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/v1/pendaftaran` | Melihat riwayat pendaftaran peserta |
| POST | `/api/v1/pendaftaran` | Mendaftar seminar |

### Contoh Filter Seminar

`GET /api/v1/events?cari=Seminar&status=Dibuka`

Parameter yang tersedia:
- `cari`
- `status`
- `kategori_event_id`

Endpoint yang memerlukan autentikasi menggunakan token Sanctum dengan format:

`Authorization: Bearer TOKEN`

Respons API menggunakan format JSON dengan informasi `success`, `message`, dan `data`. Validasi yang gagal menghasilkan HTTP 422.

### Postman Collection

File koleksi API tersedia di:

`docs/SeminarKu_API.postman_collection.json`

Koleksi berisi 10 request untuk menguji login, daftar seminar, detail seminar, tambah, ubah, hapus, riwayat pendaftaran, pendaftaran, dan logout.

## 8. Pengujian Otomatis

Pengujian dijalankan menggunakan perintah:

```powershell
php artisan test
```

Database pengujian menggunakan SQLite in-memory agar pengujian tidak mengubah database MySQL utama.

Hasil pengujian terakhir:

```text
Tests: 13 passed (38 assertions)
Duration: 3.21s
```

Pengujian mencakup:
1. Pengujian bawaan Laravel.
2. API menampilkan daftar seminar.
3. Admin dapat melihat daftar event.
4. Admin dapat menambahkan event.
5. Admin dapat melihat detail event.
6. Admin dapat memperbarui event.
7. Admin dapat menghapus event.
8. Halaman utama mengarahkan pengunjung ke login.
9. Admin dapat login dan diarahkan ke dashboard admin.
10. Peserta dapat login dan diarahkan ke dashboard peserta.
11. Peserta tidak dapat mendaftar seminar yang sama dua kali.
12. Peserta tidak dapat membuka dashboard admin.
13. Admin tidak dapat membuka dashboard peserta.

Seluruh pengujian tersebut berhasil dijalankan tanpa kegagalan.

## 9. Contoh Debugging

### Kasus 1: Namespace declaration error

Masalah:

```text
Namespace declaration statement has to be the very first statement
```

Penyebab:

Terdapat karakter kosong atau BOM sebelum deklarasi `namespace` pada file PHP.

Solusi:

Membersihkan karakter di awal file dan menyimpan file menggunakan encoding UTF-8 tanpa BOM.

### Kasus 2: Perbedaan nama field tanggal pada API

Masalah:

Data tanggal selesai tidak tersimpan atau tidak tampil sesuai harapan pada respons API.

Penyebab:

Nama field yang diterima API adalah `tanggal_sampai`, sedangkan kolom database menggunakan `tanggal_selesai`.

Solusi:

Melakukan pemetaan field pada controller sebelum menyimpan data ke database serta menyesuaikan resource API dengan nama kolom yang benar.

### Kasus 3: Pengujian halaman utama gagal

Masalah:

Pengujian mengharapkan HTTP 200, tetapi aplikasi memberikan HTTP 302.

Penyebab:

Halaman utama memang mengarahkan pengunjung yang belum login ke halaman login.

Solusi:

Menyesuaikan pengujian agar memeriksa redirect ke `/login`, sesuai perilaku aplikasi.

## 10. Deployment dan Simulasi Konfigurasi Produksi

Aplikasi dikembangkan dan diuji melalui server lokal Laravel. Deployment ke hosting atau domain publik belum dilakukan. Bagian ini merupakan dokumentasi simulasi persiapan deployment.

### Persiapan konfigurasi produksi

Contoh konfigurasi lingkungan produksi:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-aplikasi.example
```

Konfigurasi database harus disesuaikan dengan database yang disediakan oleh layanan hosting.

### Tahapan simulasi deployment

1. Menyiapkan hosting atau server yang mendukung PHP dan MySQL.
2. Mengunggah source code aplikasi ke server.
3. Menginstal dependensi Composer menggunakan `composer install --no-dev --optimize-autoloader`.
4. Mengatur file `.env` sesuai konfigurasi server.
5. Membuat application key dan menyiapkan database.
6. Menjalankan migrasi pada database tujuan.
7. Membuat symbolic link penyimpanan menggunakan `php artisan storage:link`.
8. Memastikan folder `storage` dan `bootstrap/cache` memiliki izin tulis.
9. Mengaktifkan HTTPS.
10. Menjalankan optimasi aplikasi.

Perintah optimasi:

```powershell
php artisan optimize
```

### Hasil dan batasan simulasi

Tahapan konfigurasi produksi dan perintah deployment telah didokumentasikan sebagai simulasi. Aplikasi belum benar-benar dipasang pada hosting atau domain publik. Pengujian fungsional dilakukan pada lingkungan lokal.

## 11. Penutup

SeminarKu merupakan aplikasi pengelolaan seminar berbasis Laravel yang menerapkan konsep autentikasi, otorisasi berdasarkan role, relasi database, CRUD, validasi, REST API, token Sanctum, serta pengujian otomatis.

Aplikasi ini dikembangkan sebagai proyek Ujian Akhir Semester mata kuliah Rekayasa Web.
