# SiPustaka – Panduan Menjalankan

Project ini adalah project starter kit Anda yang sudah diubah. Yang sudah dikerjakan:
`composer.json` (merge-plugin), `.env` (MySQL `db_sipustaka`, locale `id`), `bootstrap/app.php` (alias middleware `role`),
`app.tsx`, `ssr.jsx`, `app.css`, `tsconfig.json`, model/seeder/factory User, controller register, sidebar, dashboard, dan tes.

Kode ketiga modul (Buku, Peminjaman, UserManagement) ada di folder **`modules_overlay/`**.
Folder itu disalin ke `Modules/` **setelah** `module:make` (langkah 5), karena `module:make` membuat
service provider modul yang dibutuhkan agar route dan migration modul terbaca.

Prasyarat: XAMPP/Laragon (MySQL aktif), PHP 8.2+, Composer, Node.js 20+.

## Langkah

1. Buat database kosong **db_sipustaka** di phpMyAdmin.

2. Pasang dependensi (lewati yang sudah pernah dijalankan):
```bash
composer install
npm install
```
(`composer install` boleh memberi peringatan "lock file is not up to date"; abaikan, akan diperbarui di langkah 3.)

3. Pasang package modul:
```bash
composer require nwidart/laravel-modules
php artisan vendor:publish --provider="Nwidart\Modules\LaravelModulesServiceProvider"
```

4. Buat kerangka tiga modul:
```bash
php artisan module:make Buku Peminjaman UserManagement
```
Di **ketiga** folder `Modules/<Nama>` hapus: folder `resources/views`, folder `resources/assets`, file `vite.config.js`, dan file `package.json`.

5. Salin kode modul (menimpa file bawaan modul):
```bash
# Windows (CMD)
xcopy modules_overlay Modules /E /Y /I
# Linux / macOS
cp -r modules_overlay/. Modules/
```
Lalu:
```bash
composer dump-autoload
```
Folder `modules_overlay` boleh dihapus setelah ini.

6. Siapkan aplikasi:
```bash
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link
```

7. Jalankan:
```bash
composer run dev
```
Jika gagal (di Windows, `pail` sering bermasalah), pakai dua terminal: `php artisan serve` dan `npm run dev`.
Buka http://127.0.0.1:8000

## Akun
| Role  | Email             | Password |
|-------|-------------------|----------|
| Admin | admin@example.com | password |
| User  | user@example.com  | password |

## Pemeriksaan untuk laporan
```bash
php artisan module:list
php artisan route:list --except-vendor
php artisan test
```

## Jika ada masalah
| Gejala | Penyebab / solusi |
|---|---|
| `Class "Modules\..." not found` | Lupa `composer dump-autoload` (langkah 5) |
| Halaman modul tidak ditemukan / `Page not found: ./pages/...` | `app.tsx` belum terbaca; restart `npm run dev` |
| Tampilan modul tanpa style | Restart `npm run dev` agar `@source` di `app.css` terbaca |
| Error 419 pada AJAX | Cookie XSRF tidak terkirim; buka lewat URL yang sama dengan `php artisan serve` (jangan campur `localhost` dan `127.0.0.1`) |
| Route `/buku` 404 | Modul belum aktif: cek `php artisan module:list` (harus Enabled) |
| Gambar berkas tidak terbuka | Jalankan `php artisan storage:link` |
