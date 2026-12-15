# Integrasi Telegram Kaffah Admin Bot

## Konfigurasi hosting

Tambahkan konfigurasi berikut ke file `.env` pada hosting:

```dotenv
TELEGRAM_BOT_TOKEN=ISI_TOKEN_DARI_BOTFATHER
TELEGRAM_OWNER_ID=1343503133
TELEGRAM_WEBHOOK_SECRET=BUAT_SECRET_ACAK_PANJANG
```

Jangan menyimpan token bot atau webhook secret di repository, screenshot, atau percakapan publik. Gunakan secret acak yang terdiri dari huruf, angka, garis bawah, atau tanda hubung.

Setelah mengubah `.env`, bersihkan cache konfigurasi Laravel jika akses Artisan tersedia:

```bash
php artisan config:clear
php artisan config:cache
php artisan migrate --force
```

Jalankan migrasi setelah kode diunggah. Migrasi membuat tabel `telegram_admins` dan `telegram_bot_sessions`.

## Mengaktifkan webhook

Pastikan domain hosting menggunakan HTTPS yang valid. Kirim HTTP POST ke endpoint Telegram:

`https://api.telegram.org/bot<TOKEN_BOT>/setWebhook`

Gunakan JSON body berikut, dengan mengganti URL domain dan secret sesuai konfigurasi hosting:

```json
{
    "url": "https://DOMAIN-KAFFAH/api/telegram/webhook",
    "secret_token": "SAMA_DENGAN_TELEGRAM_WEBHOOK_SECRET",
    "allowed_updates": ["message"]
}
```

Lakukan permintaan tersebut dari Postman atau terminal pribadi. Jangan membagikan URL yang memuat token bot.

## Perintah bot yang tersedia

- `/start` atau `/menu`: menampilkan menu sesuai peran.
- `/daftar`: mengajukan akses admin.
- `/admin`: melihat daftar admin (Owner).
- `/setujui ID`: menyetujui permintaan akses (Owner).
- `/tolak ID`: menolak permintaan akses (Owner).
- `/nonaktifkan ID`: menonaktifkan admin (Owner).
- `/aktifkan ID`: mengaktifkan kembali admin (Owner).
- `/batal`: membatalkan sesi input yang sedang berjalan.

Owner awal adalah Telegram ID `1343503133`. Owner diinisialisasi ke database oleh webhook dan tidak dapat diubah melalui perintah bot.

## Catatan tahap implementasi

Fondasi webhook, verifikasi secret, pendaftaran admin, persetujuan Owner, dan pengelolaan status akses tersedia. Alur percakapan untuk membuat PO Jahit dari Telegram masih merupakan tahap implementasi berikutnya; perintah `/po` saat ini hanya memberikan informasi bahwa fitur tersebut belum disambungkan.
