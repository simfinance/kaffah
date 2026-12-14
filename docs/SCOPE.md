# KAffah Apps — Batasan Pekerjaan (Scope v1.0)

**Status:** Disepakati sebagai baseline awal  
**Backend:** Laravel 7  
**Frontend:** Vue.js  
**CSS:** Tailwind CSS  
**Database:** MySQL  
**Pendekatan UI:** Mobile-first, responsif, dengan pengalaman menyerupai aplikasi mobile native.

## 1. Tujuan

KAffah Apps adalah aplikasi sederhana untuk mendukung pencatatan layanan jahitan, transaksi order, invoice, dan penyajian produk kepada pelanggan.

Pengembangan dilakukan dengan memanfaatkan source aplikasi yang tersedia. Struktur, fitur, dan data lama harus diperiksa sebelum perubahan; fitur yang masih digunakan tidak boleh dihapus atau diubah tanpa alasan dan persetujuan.

## 2. Navigasi utama yang dikunci

Aplikasi hanya memiliki tiga menu utama:

1. **Tailoring**
   - Data pelanggan yang berkaitan dengan layanan jahitan.
   - Data ukuran/pengukuran pelanggan.
   - Pencatatan dan detail order jahitan.
   - Informasi/status pengerjaan order jahitan.

2. **Order**
   - Daftar dan detail transaksi order.
   - Pencatatan item, kuantitas, harga, diskon/biaya bila diperlukan.
   - Pencatatan pembayaran dan sisa pembayaran.
   - Generate dan tampilkan invoice.

3. **Katalog**
   - Khusus katalog produk fashion muslimah.
   - Kategori, foto, nama, deskripsi, harga, dan informasi varian produk.
   - Buku **tidak** dimasukkan sebagai kategori atau produk dalam menu Katalog.

## 3. Etalase buku

Buku ditampilkan sebagai **etalase produk tersendiri**, bukan bagian dari menu Katalog.

Batasan etalase buku:
- Menampilkan daftar buku beserta gambar/cover, judul, dan harga.
- Menampilkan informasi ringkas buku yang diperlukan pelanggan.
- Tidak membangun modul inventori atau pengelolaan stok.
- Pencatatan transaksi buku dilakukan melalui alur Order yang tersedia, dengan identitas jenis/unit transaksi yang jelas.

Etalase buku bukan menu utama tambahan dalam navigasi tiga menu yang telah dikunci.

## 4. Aturan transaksi

- Transaksi jahitan, fashion, dan buku harus dapat dibedakan melalui jenis transaksi atau konteks itemnya.
- Order dan invoice menjadi pusat pencatatan transaksi.
- Data harga dan deskripsi item yang sudah masuk transaksi perlu disimpan sebagai snapshot agar perubahan data katalog tidak mengubah transaksi historis.
- Pembayaran dan status pengerjaan merupakan informasi berbeda.
- Kanal offline dan online dapat dicatat bila proses pada source aplikasi mendukungnya; implementasinya tidak boleh memperluas scope menjadi platform e-commerce kompleks.

## 5. Pengguna dan akses

- Aplikasi memiliki area internal untuk pengelolaan Tailoring dan Order.
- Informasi katalog fashion serta etalase buku dapat ditampilkan kepada publik.
- Akses pelanggan untuk melihat atau membuat order mengikuti kemampuan dan struktur autentikasi yang sudah tersedia pada source.
- Hak akses harus membatasi data transaksi internal dan data pelanggan sesuai peran.

## 6. UI/UX dan identitas visual

- Gunakan Tailwind CSS untuk styling antarmuka.
- Terapkan pendekatan mobile-first dan layout responsif.
- Gunakan gambar referensi `kaffah hijab.png` yang tersedia pada source project sebagai acuan identitas warna.
- Pertahankan tampilan bersih, sederhana, elegan, dan mudah digunakan.
- Navigasi utama harus tetap terbatas pada Tailoring, Order, dan Katalog. Etalase buku disajikan tanpa menambah menu utama keempat.

## 7. Batasan eksplisit (out of scope)

Hal-hal berikut tidak termasuk dalam baseline pekerjaan ini kecuali diminta secara eksplisit kemudian:

- Manajemen stok, mutasi stok, stok masuk/keluar, dan pengurangan stok otomatis.
- Multi-gudang.
- Marketplace atau integrasi marketplace.
- Keranjang dan checkout e-commerce kompleks.
- Payment gateway otomatis.
- Sistem akuntansi atau pembukuan penuh.
- CRM/marketing automation.
- Multi-cabang dan multi-tenant.
- Modul buku sebagai katalog di dalam menu Katalog.
- Menu utama tambahan di luar tiga menu yang telah ditetapkan.

## 8. Prinsip implementasi

1. Audit source code dan database sebelum mengubah implementasi.
2. Pertahankan Laravel 7 sebagai backend.
3. Integrasikan atau gunakan Vue.js sebagai frontend sesuai kondisi source aktual.
4. Gunakan Tailwind CSS; hindari menambahkan framework CSS lain untuk UI baru.
5. Jangan menghapus atau mengganti nama route, controller, model, tabel, kolom, ID, maupun class yang sudah dipakai tanpa analisis dampak.
6. Terapkan perubahan sekecil mungkin dan bertahap.
7. Setiap perubahan kode harus dapat ditinjau dan diuji.
8. Jangan memasukkan kredensial, file environment rahasia, atau data pelanggan ke repository.

## 9. Kriteria penerimaan baseline

- Tiga menu utama tampil: Tailoring, Order, Katalog.
- Menu Katalog hanya memuat produk fashion.
- Buku ditampilkan sebagai etalase tersendiri yang menampilkan harga.
- Order mendukung pencatatan transaksi dan invoice sesuai kemampuan yang disepakati.
- Tidak ada fitur manajemen stok.
- UI menggunakan Tailwind CSS dan mengikuti warna referensi Kaffah Hijab.
- Implementasi tidak merusak fungsi existing yang masih digunakan.

## 10. Perubahan scope

Perubahan di luar dokumen ini harus dicatat sebagai perubahan scope dan disepakati sebelum implementasi. Dokumen ini menjadi acuan awal pengembangan KAffah Apps v1.0.
