# Product Management System

Aplikasi manajemen produk sederhana berbasis Laravel 12 dan Tailwind CSS.

## Tech Stack

- Laravel 12
- PHP 8.2+
- PostgreSQL
- Tailwind CSS 3
- Blade Template

## Features

- Menampilkan daftar produk (Read)
- Menambahkan produk (Create)
- Mengedit informasi produk (Update)
- Menghapus produk (Delete)
- Validasi input
- Konfirmasi sebelum menghapus produk
- Seeder untuk data produk contoh

## Database Structure

Table: products

| Column      | Type                |
| ----------- | ------------------- |
| id          | Big Integer         |
| name        | String (100)        |
| description | Text (Nullable)     |
| price       | Decimal (10,2)      |
| stock       | Integer (Default 0) |
| created_at  | Timestamp           |
| updated_at  | Timestamp           |

## Installation

1. Clone repository:

    git clone YOUR_REPOSITORY_URL

2. Masuk ke folder project:

    cd technical-test

3. Install dependencies:

    composer install
    npm install

4. Copy file environment:

    cp .env.example .env

5. Generate application key:

    php artisan key:generate

6. Atur koneksi database di file .env.

7. Jalankan migration dan seeder:

    php artisan migrate --seed

8. Build frontend:

    npm run build

9. Jalankan aplikasi:

    php artisan serve

10. Buka http://127.0.0.1:8000

## Author

Muhammad Fadhil Rusdiyanto
