# Panduan Deployment KAffah Apps

## Lingkungan produksi

- PHP 7.4.
- Laravel 7.x.
- MySQL.
- Hosting cPanel dengan File Manager.
- Tidak mengandalkan SSH, Composer, atau Node.js di server produksi.

## Tata letak direktori

Simpan source aplikasi di luar `public_html`, misalnya:

```text
/home/USERNAME/kaffah-app/
    app/
    bootstrap/
    config/
    database/
    resources/
    routes/
    storage/
    vendor/
    .env
    artisan
    composer.json
    composer.lock

/home/USERNAME/public_html/
    .htaccess
    index.php
    build/
    css/
    js/
    favicon.ico
```

Nama direktori di atas adalah contoh dan harus disesuaikan dengan akun hosting. Document root domain diarahkan ke direktori `public` Laravel (`/home/USERNAME/kaffah-app/public`). Jika cPanel tidak menyediakan pengaturan document root, gunakan konfigurasi subdomain/domain yang mendukung pemetaan tersebut; jangan menyalin seluruh source Laravel ke area publik.

## Proses build dan upload

1. Build dependency PHP dan aset frontend dilakukan di GitHub Actions, bukan di hosting.
2. Paket rilis harus menyertakan `vendor/` dan aset frontend hasil kompilasi.
3. Upload source aplikasi ke direktori di luar `public_html` melalui cPanel File Manager.
4. Atur document root domain ke direktori `public` aplikasi.
5. Buat database dan user MySQL melalui cPanel, lalu berikan hak akses database kepada user tersebut.
6. Buat `.env` di direktori aplikasi berdasarkan `.env.example`. Isi `APP_KEY`, kredensial MySQL, `APP_URL`, dan konfigurasi produksi. Jangan commit `.env` ke Git.
7. Pastikan `storage/` dan `bootstrap/cache/` dapat ditulis oleh PHP.
8. Aktifkan HTTPS dan pastikan `APP_DEBUG=false`.

## Catatan keamanan

- Jangan membuat `vendor/`, `.env`, `storage/`, atau source aplikasi dapat diakses melalui web.
- Jangan menaruh kredensial database di file frontend atau repository.
- Pertahankan `composer.lock` agar versi dependency produksi konsisten.
- Pastikan versi setiap dependency tetap kompatibel dengan PHP 7.4.

## Catatan migrasi database

Migrasi Laravel memerlukan eksekusi perintah Artisan. Karena hosting tidak menyediakan SSH, mekanisme migrasi produksi harus disiapkan secara terbatas dan aman sebelum rilis pertama. Jangan membuka endpoint migrasi publik tanpa autentikasi kuat dan pengamanan tambahan.
