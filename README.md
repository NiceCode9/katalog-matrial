# KaryaMaterial

Katalog material bangunan B2B: katalog publik, keranjang proyek berbasis session, RFQ dengan upload BoQ, kalkulator material, price list PDF, dan panel admin Filament. Tidak ada checkout, pembayaran online, akun pelanggan, atau reservasi stok.

## Requirement

- PHP 8.3 dengan ekstensi standar Laravel (pdo, mbstring, gd, fileinfo, dom)
- Composer 2
- Node.js 20+ dan npm
- MySQL 8 untuk produksi (SQLite untuk lokal/test)

## Instalasi Lokal

```bash
composer install
npm ci
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Seeder membuat data demo katalog, kalkulator, konten, dan satu akun admin. Atur kredensial admin lewat environment sebelum seeding:

```env
ADMIN_EMAIL=admin@karyamaterial.test
ADMIN_PASSWORD=password
```

Panel admin: `/admin`.

## Produksi

1. Salin `.env.example` menjadi `.env`, isi `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, koneksi MySQL, dan konfigurasi mail.
2. Jalankan `composer install --no-dev --optimize-autoloader`, `npm ci && npm run build`, lalu `php artisan migrate --force --seed` (seed hanya sekali pada instalasi baru; seeder menimpa data demo dan password admin).
3. Jalankan `php artisan storage:link`.
4. Pastikan `storage/` dan `bootstrap/cache/` dapat ditulis web server.
5. Ganti password admin default dan atur `rfq_email` serta `whatsapp` di panel **Pengaturan Situs**.
6. Jika memakai queue, jalankan worker dan cron `php artisan schedule:run`.
7. Backup rutin: database, `storage/app/public`, dan `storage/app/private/boq`.

File BoQ disimpan di disk privat (`storage/app/private/boq`) dan hanya dapat diunduh admin melalui route `/admin/inquiries/{inquiry}/boq`. Jangan memindahkannya ke disk publik.

---

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>


<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
