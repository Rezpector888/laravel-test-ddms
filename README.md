# DDMS — Katalog Peralatan Kantor

Aplikasi Laravel untuk mengelola kategori dan peralatan kantor. Admin dapat menambah, mengubah, dan menghapus data. Viewer dapat melihat daftar kategori dan peralatan.

## Prasyarat

- PHP 8.4.1 atau lebih baru, dengan ekstensi `pdo_mysql` untuk aplikasi dan `pdo_sqlite` untuk pengujian.
- Composer 2.
- Node.js 22.12 atau lebih baru dan npm.
- MySQL 8.0 dalam keadaan berjalan.

## Instalasi

Jalankan perintah berikut dari direktori proyek.

```bash
composer install
npm ci
```

Pada instalasi baru, salin `.env.example` menjadi `.env`. Di Windows PowerShell, jalankan:

```powershell
Copy-Item .env.example .env
```

Di macOS atau Linux, gunakan `cp .env.example .env`. Setelah membuat `.env`, buat kunci aplikasi satu kali:

```bash
php artisan key:generate --no-interaction
```

## Menyiapkan database

1. Buat database di klien MySQL.

   ```sql
   CREATE DATABASE IF NOT EXISTS ddms
       CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

2. Isi konfigurasi berikut di `.env`. Sesuaikan nama pengguna dan kata sandi dengan akun MySQL lokal.

   ```dotenv
   APP_ENV=local
   APP_URL=http://127.0.0.1:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=ddms
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. Jalankan migration dan seeder kategori awal.

   ```bash
   php artisan config:clear --no-interaction
   php artisan migrate --no-interaction
   php artisan db:seed --class=CategorySeeder --no-interaction
   ```

Kategori awalnya adalah **Alat Tulis**, **Elektronik**, dan **Furnitur**. Setelah masuk sebagai admin, gunakan menu **Peralatan** untuk menambah data pertama.

## Menjalankan aplikasi

```bash
npm run build
php artisan serve --host=127.0.0.1 --port=8000 --no-interaction
```

Buka [halaman login](http://127.0.0.1:8000/login). Selama mengedit frontend, jalankan `npm run dev` di terminal terpisah agar perubahan langsung dimuat.

## Akun uji

| Peran | Email | Kata sandi | Hak akses |
| --- | --- | --- | --- |
| Admin | `admin@example.test` | `AdminDemo123!` | Melihat, menambah, mengubah, dan menghapus kategori serta peralatan |
| Viewer | `viewer@example.test` | `ViewerDemo123!` | Melihat kategori dan peralatan |

Akun demo sudah dikonfigurasi di [config/demo-auth.php](config/demo-auth.php) dan aktif di lingkungan `local` serta `testing`.

## Mencoba API

`GET /api/tools` mengembalikan daftar peralatan dalam JSON dan memakai sesi login Laravel. Admin dan viewer bisa membacanya.

1. Masuk lewat [halaman login](http://127.0.0.1:8000/login) dengan salah satu akun uji.
2. Di tab atau profil browser yang sama, buka [`GET /api/tools`](http://127.0.0.1:8000/api/tools). Browser akan mengirim cookie sesi.
3. Responsnya `200 OK` dengan array `data`. Setiap peralatan memuat `id`, `code`, `name`, `category` (`id` dan `name`), serta `is_active`. Jika daftar kosong, hasilnya `{"data":[]}`.

Untuk memeriksa respons tanpa sesi, jalankan perintah ini di Windows PowerShell. Respons yang diharapkan adalah `401 Unauthorized`.

```powershell
curl.exe -i -H "Accept: application/json" http://127.0.0.1:8000/api/tools
```

## Menjalankan tes otomatis

Setelah dependensi, `.env`, dan kunci aplikasi siap, jalankan:

```bash
npm run build
php artisan config:clear --no-interaction
php artisan test --no-interaction
```

[Konfigurasi PHPUnit](phpunit.xml) menjalankan tes dengan SQLite di memori. Untuk fokus pada akses viewer dan validasi kode peralatan, jalankan:

```bash
php artisan test --filter=ToolsPageTest --no-interaction
```
