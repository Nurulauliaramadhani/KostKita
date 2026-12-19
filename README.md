# KostKita — Sistem Informasi Pengelolaan Kost (Laravel 12)

Implementasi tampilan (mockup K.1–K.9 pada SRS) + fungsi dasar CRUD menggunakan Laravel, MySQL, HTML/CSS.

## Kebutuhan
- PHP 8.2+ (ekstensi: mbstring, xml, pdo_mysql, openssl, ctype, json, tokenizer)
- Composer
- MySQL / MariaDB (XAMPP, Laragon, dsb.)

## Cara menjalankan
```bash
composer install
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate
```
Buat database kosong bernama `kostkita` (phpMyAdmin / `CREATE DATABASE kostkita;`),
sesuaikan `DB_USERNAME` / `DB_PASSWORD` di file `.env` bila perlu, lalu:
```bash
php artisan migrate --seed
php artisan serve
```
Buka http://localhost:8000

> Ingin tanpa MySQL? Di `.env` ganti `DB_CONNECTION=sqlite`, hapus baris DB_HOST/PORT/DATABASE/USERNAME/PASSWORD,
> lalu `touch database/database.sqlite` sebelum `php artisan migrate --seed`.

## Akun contoh (kata sandi: `password`)
| Peran | Email |
|---|---|
| Admin/Pemilik Kost | admin@kostkita.test |
| Penghuni (Andi Saputra, kamar A-01) | andi@kostkita.test |
| Penghuni lain | siti@ / rina@ / budi@kostkita.test |

## Peta halaman ↔ mockup SRS
| Gambar | URL | Peran |
|---|---|---|
| K.1 Beranda publik | `/` | Umum |
| K.2 Login | `/login` | Umum |
| K.3 Dashboard Admin | `/dashboard` | Admin |
| K.4 Data Kamar | `/kamar` | Admin |
| K.5 Data Penghuni | `/penghuni` | Admin |
| K.6 Data Pembayaran | `/pembayaran` | Admin |
| K.7 Dashboard Penghuni | `/dashboard` | Penghuni |
| K.8 Riwayat Pembayaran | `/pembayaran` | Penghuni |
| K.9 Laporan Pembayaran | `/laporan` | Admin |

Struktur penting: `routes/web.php`, `app/Http/Controllers`, `app/Models`, `app/Support/Fmt.php`,
`resources/views`, `public/css/kostkita.css`, `database/migrations`, `database/seeders/DatabaseSeeder.php`.

## Keamanan
- Login dikunci 60 detik setelah 5 kali salah.
- Kode verifikasi (OTP) email, berlaku 5 menit. Untuk demo (`MAIL_MAILER=log`) kode ada di `storage/logs/laravel.log`. Matikan dengan `LOGIN_OTP=false`.
- Satu akun hanya aktif di satu perangkat; sesi habis setelah 30 menit tidak aktif.
- Catatan login di tabel `log_aktivitas`.

Setelah memperbarui kode, salin ulang pengaturan `SESSION_*` dan `LOGIN_OTP` dari `.env.example` ke `.env`, lalu `php artisan migrate`.
Ganti kata sandi akun contoh sebelum dipakai sungguhan.
