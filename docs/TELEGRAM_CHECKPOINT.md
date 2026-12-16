# Checkpoint Teknis — Integrasi Telegram Kaffah Admin Bot

**Tanggal checkpoint:** 16 Desember 2026  
**Repository:** `simfinance/kaffah`  
**Branch:** `main`  
**Status:** Fondasi integrasi sudah ada di source code; aktivasi hosting dan alur input PO melalui Telegram belum selesai.

Dokumen ini menjadi titik lanjut untuk percakapan Telegram berikutnya. Tidak perlu mengulang audit arsitektur dari awal.

## 1. Tujuan dan keputusan produk

- Telegram menjadi kanal input tambahan untuk Kaffah Apps; Laravel dan database Kaffah tetap menjadi sumber data utama.
- Bot yang dibuat melalui BotFather bernama **Kaffah Admin Bot**, username **@kaffah_admin_bot**.
- Akses bot tidak dikunci ke satu akun. Pengguna dapat mengajukan akses melalui bot, tetapi persetujuan dan pencabutan akses dikendalikan Owner.
- Hanya ada satu Owner. Owner awal yang disepakati adalah Telegram ID **1343503133**.
- Akun istri dan akun lain dapat menggunakan bot setelah mengirim perintah pendaftaran dan disetujui Owner.
- Bot hanya menerima percakapan privat, bukan grup.
- Integrasi Telegram akan dilanjutkan pada percakapan terpisah. Pekerjaan UI dan Data Pelanggan pada tahap saat ini tidak mengubah fitur Telegram.

## 2. Stack dan pola implementasi

- Laravel 7, PHP 7.4, MySQL.
- HTTP Telegram Bot API menggunakan `GuzzleHttp\\Client` yang sudah tersedia pada dependency aplikasi.
- Konfigurasi rahasia dibaca melalui `config/services.php`, tidak ditulis ke source code.
- Endpoint webhook berada di `routes/api.php`, sehingga tidak terkena CSRF web middleware.
- Webhook diverifikasi menggunakan header `X-Telegram-Bot-Api-Secret-Token`.
- Route halaman pengaturan webhook berada di dalam middleware `auth`.

## 3. File implementasi yang sudah tersedia

| File | Tanggung jawab |
|---|---|
| `app/Http/Controllers/TelegramBotController.php` | Menerima webhook, validasi secret, bootstrap Owner, pendaftaran admin, perintah admin, dan pengiriman pesan |
| `app/Http/Controllers/TelegramSettingsController.php` | Membaca status webhook, mendaftarkan webhook, melepas webhook |
| `routes/api.php` | Endpoint `POST /api/telegram/webhook` |
| `routes/web.php` | Halaman Setting Telegram dan aksi register/remove |
| `config/services.php` | Konfigurasi bot token, Owner ID, webhook secret |
| `.env.example` | Nama variabel environment tanpa token rahasia |
| `database/migrations/2026_12_15_000005_create_telegram_bot_tables.php` | Tabel admin Telegram dan sesi bot |
| `resources/views/settings/telegram.blade.php` | UI status, daftar/perbarui webhook, dan lepas webhook |
| `resources/views/settings/index.blade.php` | Kartu Integrasi Telegram pada Setting |
| `resources/js/components/AdminNavigation.vue` | Akses Integrasi Telegram dari panel Setting |
| `docs/TELEGRAM.md` | Panduan konfigurasi ringkas |

## 4. Konfigurasi environment

Variabel yang dibaca oleh aplikasi:

```dotenv
TELEGRAM_BOT_TOKEN=
TELEGRAM_OWNER_ID=1343503133
TELEGRAM_WEBHOOK_SECRET=
```

- `TELEGRAM_BOT_TOKEN`: token dari BotFather; hanya disimpan di `.env` hosting.
- `TELEGRAM_OWNER_ID`: ID numerik Owner yang sudah disepakati.
- `TELEGRAM_WEBHOOK_SECRET`: secret acak 1–256 karakter, hanya huruf, angka, underscore, atau tanda hubung.
- Jangan meminta atau memasukkan Bot API Token ke GitHub, dokumentasi, screenshot, atau chat.

## 5. Skema database

Migration `2026_12_15_000005_create_telegram_bot_tables.php` membuat:

### `telegram_admins`

- `id`
- `telegram_user_id` (unique)
- `username`, `first_name`, `last_name`
- `role` (default `admin`, Owner menggunakan `owner`)
- `status` (pending, active, rejected, inactive)
- `requested_at`, `approved_at`
- timestamps

### `telegram_bot_sessions`

- `id`
- `telegram_user_id` (unique)
- `chat_id`
- `state`
- `payload` JSON
- `last_update_id` untuk mengabaikan update webhook duplikat
- timestamps

## 6. Perilaku webhook dan akses

1. Request harus membawa secret header yang sama dengan konfigurasi.
2. Token bot harus tersedia.
3. Hanya update message dari chat privat dengan `from.id === chat.id` diproses.
4. Owner diinisialisasi/diaktifkan di tabel `telegram_admins` saat webhook menerima pesan.
5. Update dengan ID yang sudah diproses diabaikan.
6. Pengguna baru atau nonaktif diminta mengirim `/daftar`.
7. Permintaan akses disimpan dengan status `pending`; Owner menerima notifikasi dan dapat menyetujui atau menolak.

## 7. Perintah yang tersedia

| Perintah | Hak akses | Fungsi |
|---|---|---|
| `/start`, `/menu` | Admin aktif | Menampilkan menu |
| `/daftar` | Semua akun privat | Mengajukan akses admin |
| `/admin` | Admin aktif; menu Owner | Daftar akun dan status |
| `/setujui ID` | Owner | Menyetujui pendaftaran |
| `/tolak ID` | Owner | Menolak pendaftaran |
| `/nonaktifkan ID` | Owner | Menonaktifkan admin |
| `/aktifkan ID` | Owner | Mengaktifkan kembali admin |
| `/batal` | Admin aktif | Menghapus state/payload sesi |
| `/po` | Admin aktif | Saat ini hanya pesan placeholder; alur PO belum diimplementasikan |

## 8. UI pengaturan webhook

- URL halaman: `/setting/telegram`
- Route bernama: `settings.telegram`
- Status diambil dari Telegram melalui `getWebhookInfo`.
- Pendaftaran memakai `setWebhook` dengan `allowed_updates: ["message"]`, secret token, dan `drop_pending_updates: false`.
- Pelepasan memakai `deleteWebhook` dengan `drop_pending_updates: false`.
- Webhook URL dibentuk dari `APP_URL` + `/api/telegram/webhook`.
- Pendaftaran mensyaratkan `APP_URL` HTTPS, Bot API Token, dan webhook secret valid.
- UI tidak meminta token di form dan tidak menampilkan token.
- Halaman ini hanya dapat dibuka oleh pengguna yang sudah login ke Kaffah.

## 9. Langkah aktivasi di hosting (belum dikonfirmasi selesai)

1. Deploy source terbaru ke hosting.
2. Isi tiga variabel environment pada `.env` hosting; jangan commit nilai rahasianya.
3. Jalankan migration dengan `php artisan migrate --force` jika akses Artisan tersedia.
4. Pastikan `APP_URL` adalah URL publik HTTPS dengan sertifikat valid.
5. Buka Setting → Integrasi Telegram.
6. Periksa URL webhook dan klik **Daftarkan / Perbarui Webhook**.
7. Pastikan status menjadi **Terdaftar** dan tidak ada error Telegram.
8. Kirim `/start` ke @kaffah_admin_bot untuk uji awal.
9. Dari akun kedua (misalnya akun istri), kirim `/daftar`; Owner menyetujui melalui bot.

Belum ada bukti pada checkpoint ini bahwa token telah dimasukkan ke hosting, migration telah dijalankan di database produksi, atau webhook sudah aktif. Jangan menyatakan bot live sebelum langkah tersebut diverifikasi.

## 10. Pekerjaan lanjutan saat Telegram dibuka kembali

Urutan yang disarankan:

1. Audit kondisi aktual branch `main` dan konfigurasi hosting; jangan mengasumsikan aktivasi sudah dilakukan.
2. Verifikasi migration, konfigurasi environment, status webhook, dan komunikasi `/start`.
3. Uji pendaftaran akun kedua, notifikasi Owner, persetujuan, penolakan, penonaktifan, dan aktivasi ulang.
4. Implementasikan flow percakapan `/po` berdasarkan struktur PO Jahit web terbaru:
   - pilih/cari customer atau buat customer baru;
   - tanggal pesanan dan target selesai;
   - item jahitan, bahan, deskripsi;
   - jenis ukuran, label ukuran, nilai ukuran atau catatan custom;
   - harga, kuantitas, diskon;
   - ekspedisi, ongkir, alamat kirim;
   - tampilkan ringkasan dan minta konfirmasi sebelum simpan.
5. Simpan menggunakan tabel dan aturan bisnis yang sama dengan PO web, dalam DB transaction; cegah duplikasi akibat retry webhook.
6. Uji akses hanya untuk admin aktif dan Owner; user pending/rejected/inactive tidak boleh membuat PO.

## 11. Catatan teknis untuk audit berikutnya

- `TelegramBotController::bootstrapOwner()` mengaktifkan kembali Owner berdasarkan `TELEGRAM_OWNER_ID` pada setiap update yang valid. Jangan sediakan perintah bot untuk mengganti Owner.
- Pengiriman pesan memakai `sendMessage`; kegagalan dicatat melalui Laravel Log.
- Endpoint webhook tidak boleh dibuka tanpa secret header.
- Hindari menampilkan exception Guzzle mentah ke UI publik; pesan UI yang sekarang sudah generik.
- Bot belum mempunyai flow percakapan PO, tombol inline, maupun mekanisme konfirmasi penyimpanan.
