# Laravel Payment Gateway (Headless API)

Project Laravel 11 (headless JSON API) untuk simulasi checkout + webhook pembayaran.

## Requirement Server

- PHP 8.2+
- Composer 2.x
- Extensions PHP yang umum dibutuhkan Laravel:
	- `openssl`, `pdo`, `mbstring`, `tokenizer`, `xml`, `ctype`, `json`, `curl`, `fileinfo`, `sodium`
	- Disarankan: `zip` (agar composer lebih stabil saat download/extract)
- Database:
	- Default project ini siap jalan pakai SQLite

## Cara Setup Project

1) Install dependency

`composer install`

2) Buat env

`copy .env.example .env`

3) Generate app key

`php artisan key:generate`

4) Jalankan migration

`php artisan migrate`

5) (Opsional) Jalankan mock payment gateway lokal

`php -S 127.0.0.1:9001 -t mock-gateway mock-gateway/index.php`

6) Jalankan aplikasi

`php artisan serve`

## Cara Menjalankan Background Worker (Queue)

Project ini sudah punya migration table jobs. Pastikan env menggunakan database driver:

- Set `.env`:
	- `QUEUE_CONNECTION=database`

Lalu jalankan worker:

`php artisan queue:work`

Untuk stop worker: tekan `CTRL+C`.
