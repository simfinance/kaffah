# Panduan Deployment KAffah Apps

## Lingkungan produksi

- PHP 7.4.
- Laravel 7.x.
- MySQL.
- Hosting cPanel dengan File Manager.
- Tidak mengandalkan SSH, Composer, atau Node.js di server produksi.
- Database dipasang melalui impor SQL di phpMyAdmin.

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
    (document root diarahkan ke /home/USERNAME/kaffah-app/public)
```

Nama direktori di atas adalah contoh dan harus disesuaikan dengan akun hosting. Arahkan document root domain ke direktori `public` Laravel. Jangan menyalin seluruh source Laravel ke area publik.

## Menyiapkan database

1. Buat database MySQL dan user database melalui cPanel.
2. Berikan hak akses user tersebut ke database.
3. Buka phpMyAdmin dan pilih database yang baru dibuat.
4. Gunakan menu **Import**, pilih `database/sql/kaffah.sql`, lalu jalankan impor.
5. Isi konfigurasi koneksi MySQL pada file `.env` aplikasi.

File SQL adalah cara instalasi struktur database. Tidak perlu menjalankan `php artisan migrate` di hosting. Impor awal sebaiknya dilakukan pada database kosong. Jangan mengimpor ulang ke database produksi yang sudah berisi data.

## Menyiapkan aplikasi

1. Jalankan workflow **Siapkan Kerangka Laravel** pada tab GitHub Actions untuk membuat kerangka Laravel 7 beserta dependency dan aset frontend.
2. Setelah workflow selesai, unduh source repository sebagai ZIP atau gunakan paket rilis yang disiapkan untuk produksi.
3. Pastikan paket produksi menyertakan `vendor/` dan aset frontend hasil kompilasi.
4. Upload source aplikasi ke direktori di luar `public_html` melalui cPanel File Manager.
5. Buat file `.env` berdasarkan `.env.example`. Isi `APP_KEY`, `APP_URL`, dan kredensial MySQL. Jangan commit `.env` ke Git.
6. Pastikan `storage/` dan `bootstrap/cache/` dapat ditulis oleh PHP.
7. Aktifkan HTTPS dan pastikan `APP_DEBUG=false`.

## Catatan keamanan

- Jangan membuat `vendor/`, `.env`, `storage/`, atau source aplikasi dapat diakses melalui web.
- Jangan menaruh kredensial database di file frontend atau repository.
- Pertahankan `composer.lock` agar versi dependency produksi konsisten.
- Pastikan versi setiap dependency tetap kompatibel dengan PHP 7.4.
- Workflow bootstrap hanya menyiapkan kerangka aplikasi; workflow tersebut belum berarti aplikasi siap produksi atau seluruh fitur bisnis telah selesai.

