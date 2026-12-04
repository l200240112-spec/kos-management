# Kos Management

Aplikasi web untuk mengelola data kamar, penghuni, dan pembayaran kos. Form pembayaran publik bisa diisi tanpa login; admin mengelola data lewat dashboard.

## Kebutuhan

- PHP 8.3+
- Composer
- Node.js + npm
- MySQL (default pengembangan) atau SQLite

## Setup

```sh
composer setup
```

Perintah ini memasang dependensi Composer, menyalin `.env` (jika belum ada), membuat app key, menjalankan migrasi, lalu memasang dependensi frontend dan membangun aset.

Jika menyiapkan manual:

```sh
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
npm install --ignore-scripts
npm run build
```

## Menjalankan aplikasi

```sh
php artisan serve
```

Atau jalankan server, queue, dan Vite sekaligus:

```sh
composer dev
```

Aplikasi default berjalan di `http://127.0.0.1:8000`.

## Akun admin awal

Seeder membuat akun admin bawaan:

- Email: `admin@kos.test`
- Kata sandi: `password`

Setelah login, admin masuk ke dashboard di `/dashboard`.

## Form pembayaran publik

Penghuni dapat mengirim bukti pembayaran tanpa login lewat:

- `http://127.0.0.1:8000/bayar`

Halaman utama `/` juga diarahkan ke `/bayar`.

## Catatan database

- Pengembangan default memakai MySQL dengan database `kos_management` (lihat `.env.example`).
- Pastikan database sudah dibuat sebelum menjalankan migrasi.
- Pengujian otomatis memakai SQLite in-memory dari `phpunit.xml`, jadi tidak mengubah data pengembangan.

Contoh pengaturan MySQL di `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kos_management
DB_USERNAME=root
DB_PASSWORD=
```

## Perintah penting

```sh
php artisan test
vendor/bin/pint
npm run build
```
