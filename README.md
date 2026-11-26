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

## Pembayaran QRIS dan E-Wallet

Pembayaran digital menggunakan halaman checkout Midtrans. Pembeli dapat memilih QRIS atau e-wallet yang sudah diaktifkan untuk akun merchant.

1. Buat atau gunakan akun Midtrans, lalu pilih **Sandbox** untuk pengujian.
2. Salin **Server Key** dari dashboard Midtrans ke `MIDTRANS_SERVER_KEY` di file `.env`. Jangan membagikan Server Key atau memasukkannya ke source control.
3. Pastikan konfigurasi berikut tersedia:

   ```dotenv
   APP_URL=http://127.0.0.1:8000
   MIDTRANS_SERVER_KEY=SB-Mid-server-...
   MIDTRANS_IS_PRODUCTION=false
   ```

4. Jalankan `php artisan config:clear`, kemudian mulai aplikasi dengan `php artisan serve`.
5. Aktifkan metode QRIS dan e-wallet yang diinginkan di dashboard Midtrans, lalu lakukan pembayaran uji dari halaman pemesanan.
6. Untuk menerima konfirmasi pembayaran otomatis, atur **Payment Notification URL** di dashboard Midtrans ke `https://alamat-situs-anda/payments/midtrans/callback`. Midtrans tidak dapat mengakses `localhost`; untuk uji webhook lokal gunakan URL HTTPS publik sementara atau deploy aplikasi.
7. Saat siap menerima pembayaran sungguhan, gunakan kredensial **Production** dan atur `MIDTRANS_IS_PRODUCTION=true`. Pastikan URL notifikasi publik menggunakan HTTPS.

Setelah mengubah `.env`, jalankan kembali `php artisan config:clear`. Status tiket baru berubah menjadi aktif setelah server menerima notifikasi pembayaran valid dari Midtrans.

Notifikasi email pembayaran menggunakan queue Laravel. Untuk email sungguhan, atur `MAIL_MAILER` dan kredensial SMTP di `.env` (jangan commit kredensial), lalu pastikan worker berjalan di server produksi:

```powershell
php artisan queue:work --tries=3
```

Pada konfigurasi lokal bawaan `MAIL_MAILER=log`, email dicatat ke log aplikasi, bukan dikirim ke inbox.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
