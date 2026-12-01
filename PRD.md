# PRD --- Pak Mushab POS

**Versi:** 1.0\
**Status:** Finalisasi konsep\
**Jenis aplikasi:** Point of Sale (POS) untuk usaha aneka gorengan dan
kue basah\
**Platform:** Web responsif dan PWA (offline sebagai tahap
pengembangan)\
**Bahasa aplikasi:** Indonesia

------------------------------------------------------------------------

## 1. Ringkasan Produk

Pak Mushab POS adalah aplikasi kasir berbasis web untuk membantu
operasional penjualan langsung di toko aneka gorengan dan kue basah.
Aplikasi digunakan oleh admin dan kasir untuk mengelola produk,
kategori, stok, transaksi, pembayaran, pengeluaran, serta laporan
penjualan.

Aplikasi dibangun menggunakan PHP, Laravel, Blade, Tailwind CSS,
JavaScript, dan MySQL. Antarmuka dirancang responsif agar dapat
digunakan melalui HP, tablet, dan laptop.

Identitas visual menggunakan gaya Bauhaus dengan kombinasi warna ivory
dan burgundy, bentuk geometris sederhana, tipografi tegas, serta tata
letak yang mengutamakan kecepatan penggunaan kasir.

## 2. Latar Belakang dan Masalah

Pencatatan penjualan secara manual berisiko menimbulkan kesalahan
hitung, kesulitan memantau stok, dan kesulitan mengetahui hasil
penjualan harian. Pemilik usaha juga membutuhkan catatan pengeluaran
agar dapat membedakan omzet dengan hasil usaha setelah biaya.

Pak Mushab POS ditujukan untuk: - Mempercepat proses transaksi penjualan
langsung. - Menyediakan data produk dan stok yang terpusat. - Mencatat
pembayaran cash dan QRIS. - Menyediakan riwayat transaksi yang mudah
ditelusuri. - Menyajikan laporan penjualan, produk terlaris, dan
pengeluaran. - Menyediakan export laporan ke Excel. - Menjadi fondasi
untuk penggunaan offline dan printer struk pada tahap berikutnya.

## 3. Tujuan Produk

### 3.1 Tujuan utama

1.  Kasir dapat menyelesaikan transaksi dengan cepat dan akurat.
2.  Admin dapat mengelola produk, kategori, pengguna, dan stok.
3.  Setiap transaksi memiliki detail dan metode pembayaran yang jelas.
4.  Perubahan stok dapat ditelusuri melalui riwayat pergerakan stok.
5.  Pemilik dapat memantau penjualan dan pengeluaran berdasarkan
    periode.

### 3.2 Bukan tujuan MVP

-   Penjualan online, marketplace, atau pengiriman.
-   Pre-order dan pemesanan pelanggan.
-   Multi-cabang atau multi-toko.
-   Integrasi QRIS dinamis/payment gateway.
-   Cetak otomatis ke printer thermal.
-   Akuntansi lengkap, payroll, atau perpajakan.
-   Manajemen bahan baku dan resep produksi.

## 4. Pengguna dan Hak Akses

Aplikasi memiliki dua role utama.

### 4.1 Admin

Admin memiliki akses penuh untuk: - Melihat dashboard dan seluruh
laporan. - Mengelola akun kasir. - Mengelola kategori dan produk. -
Mengelola stok dan melihat riwayat stok. - Melihat seluruh transaksi dan
detail transaksi. - Melakukan pembatalan transaksi sesuai aturan. -
Mencatat dan mengelola pengeluaran. - Mengunduh laporan. - Mengelola
pengaturan toko.

### 4.2 Kasir

Kasir memiliki akses operasional untuk: - Melihat dashboard operasional
yang diizinkan. - Membuka halaman kasir. - Membuat transaksi
penjualan. - Memilih pembayaran cash atau QRIS. - Melihat dan
mencetak/menampilkan bukti transaksi melalui browser bila diperlukan. -
Melihat riwayat transaksi sesuai kebijakan akses.

Kasir tidak boleh: - Mengelola akun dan role. - Mengubah harga atau data
produk tanpa izin. - Mengubah stok secara manual tanpa izin. - Menghapus
transaksi yang sudah selesai. - Melihat atau mengubah pengaturan
sensitif.

**Catatan keputusan:** pembatalan transaksi dan akses laporan detail
sebaiknya dibatasi untuk admin. Jika kasir perlu membatalkan transaksi,
tindakan tersebut harus meminta otorisasi admin dan tercatat.

## 5. Platform dan Teknologi

  -----------------------------------------------------------------------
  Bagian                              Teknologi
  ----------------------------------- -----------------------------------
  Backend                             PHP dan Laravel

  Template                            Blade

  Styling                             Tailwind CSS

  Interaksi halaman                   JavaScript

  Database                            MySQL

  Autentikasi                         Laravel authentication

  Otorisasi                           Middleware, Policy/Gate atau
                                      mekanisme role

  Export                              Laravel Excel atau library export
                                      yang dipilih saat implementasi

  Offline                             PWA, Service Worker, IndexedDB

  Version control                     Git dan GitHub
  -----------------------------------------------------------------------

Ketentuan teknis: - Gunakan Laravel sebagai pusat validasi dan aturan
bisnis. - Gunakan Form Request untuk validasi input. - Gunakan Service
Layer untuk proses transaksi dan stok yang memiliki aturan bisnis. -
Gunakan database transaction untuk menyimpan penjualan. - Gunakan
foreign key, unique index, dan index pada kolom pencarian/filter yang
relevan. - Jangan mempercayai total harga yang dikirim dari browser;
hitung ulang di server. - Jangan menyimpan kredensial atau secret di
repository. - Hindari ketergantungan CDN untuk aset inti antarmuka.

## 6. Design System dan UX

### 6.1 Arah visual

Tema: **Bauhaus --- Ivory & Burgundy**.

Palet warna awal: - Ivory: `#F5F0E6` --- latar utama. - Burgundy:
`#722F3E` --- warna brand dan aksi utama. - Deep Burgundy: `#461C2A` ---
sidebar dan aksen gelap. - Terracotta: `#C66A4A` --- aksen sekunder. -
Mustard: `#D8A83E` --- penanda perhatian. - Charcoal: `#292524` --- teks
utama.

Warna status harus tetap mudah dibedakan dan memiliki kontras yang
memadai. Palet dapat disesuaikan saat uji keterbacaan.

### 6.2 Prinsip antarmuka

-   Tampilan sederhana, geometris, rapi, dan tidak penuh dekorasi.
-   Tombol aksi kasir berukuran cukup besar untuk layar sentuh.
-   Informasi harga dan total transaksi harus mudah dibaca.
-   Sidebar menggunakan grouped menu yang dapat dibuka/tutup.
-   Profil pengguna dan tombol logout berada di bagian bawah sidebar.
-   Pada HP, sidebar berubah menjadi drawer atau navigasi ringkas.
-   Halaman kasir diprioritaskan untuk sedikit klik dan alur transaksi
    cepat.
-   Sediakan loading, empty state, validasi, dan pesan error yang jelas.

### 6.3 Responsivitas

-   HP: navigasi ringkas, daftar produk satu atau dua kolom, keranjang
    mudah dibuka.
-   Tablet: area produk dan keranjang dapat ditampilkan berdampingan
    bila ruang cukup.
-   Laptop: sidebar, katalog produk, dan keranjang tampil berdampingan.
-   Semua fungsi penting harus tetap dapat digunakan tanpa hover.

## 7. Struktur Menu

### Menu utama

-   Dashboard
-   Kasir

### Manajemen

-   Produk
-   Kategori
-   Stok
-   Riwayat pergerakan stok

### Transaksi

-   Riwayat penjualan
-   Detail transaksi

### Laporan

-   Laporan penjualan
-   Produk terlaris
-   Laporan pengeluaran
-   Export Excel

### Pengaturan

-   Pengguna
-   Pengaturan toko

Profil pengguna dan logout ditempatkan di dasar sidebar.

Menu harus disaring berdasarkan role. Menu yang tidak boleh diakses oleh
role tertentu tidak cukup hanya disembunyikan; route dan action tetap
wajib dilindungi di backend.

## 8. Ruang Lingkup Fitur

### 8.1 Authentication dan User Management

-   Login dan logout.
-   Pengelolaan akun admin dan kasir.
-   Status akun aktif/nonaktif.
-   Pembatasan akses berdasarkan role.
-   Password disimpan menggunakan hashing bawaan Laravel.
-   Akun nonaktif tidak dapat login.

### 8.2 Dashboard

Menampilkan ringkasan sesuai hak akses: - Total omzet pada hari ini. -
Jumlah transaksi hari ini. - Total item terjual. - Ringkasan metode
pembayaran cash dan QRIS. - Produk terlaris. - Ringkasan pengeluaran. -
Grafik atau ringkasan penjualan berdasarkan periode.

Definisi angka harus konsisten. Omzet adalah total penjualan dari
transaksi yang berhasil, setelah diskon jika fitur diskon diaktifkan.
Pengeluaran ditampilkan terpisah.

### 8.3 Kategori

-   Tambah kategori.
-   Lihat daftar kategori.
-   Ubah kategori.
-   Aktif/nonaktif kategori.
-   Pencarian kategori bila diperlukan.

Contoh kategori awal: Gorengan, Kue Basah, dan Minuman. Daftar tersebut
merupakan contoh data awal, bukan kategori yang dikunci.

Kategori yang masih digunakan produk tidak boleh dihapus secara
sembarangan. Pilihan aman adalah menonaktifkan kategori atau menolak
penghapusan jika masih memiliki produk.

### 8.4 Produk

Data produk minimal: - Kode produk. - Nama produk. - Kategori. - Harga
jual. - Harga modal (opsional pada tahap awal, tetapi diperlukan bila
ingin menghitung laba kotor). - Stok saat ini. - Batas stok minimum
(opsional). - Satuan, misalnya pcs atau bungkus. - Foto (opsional). -
Status aktif/nonaktif.

Fitur: - Tambah, lihat, ubah, dan nonaktifkan produk. - Pencarian
produk. - Filter kategori dan status. - Pengurutan daftar. - Validasi
kode produk agar unik. - Produk nonaktif tidak dapat ditambahkan ke
transaksi baru. - Produk yang sudah pernah terjual tidak dihapus
permanen; gunakan status nonaktif.

### 8.5 Manajemen Stok

-   Stok awal produk.
-   Stok masuk.
-   Penyesuaian stok.
-   Riwayat pergerakan stok.
-   Alasan perubahan stok.
-   Pengguna yang melakukan perubahan.
-   Waktu perubahan.

Stok berkurang otomatis saat transaksi berhasil. Stok tidak boleh
menjadi negatif. Setiap perubahan stok harus menghasilkan catatan
pergerakan stok.

MVP menggunakan pencatatan stok per produk. Manajemen bahan baku, resep,
dan proses produksi tidak termasuk.

### 8.6 Halaman Kasir / POS

Fitur: - Menampilkan produk aktif. - Pencarian produk. - Filter
kategori. - Menambahkan produk ke keranjang. - Mengubah kuantitas. -
Menghapus item dari keranjang. - Menampilkan subtotal dan total. -
Validasi stok tersedia. - Menampilkan ringkasan sebelum pembayaran. -
Mengosongkan keranjang setelah transaksi berhasil.

Aturan: - Harga yang dipakai adalah harga produk dari database saat
transaksi diproses. - Server menghitung ulang subtotal dan total. -
Kuantitas harus bilangan positif. - Produk harus aktif dan stok
mencukupi. - Permintaan transaksi ganda harus dicegah. - Kegagalan
menyimpan salah satu bagian transaksi harus membatalkan seluruh proses
database.

### 8.7 Pembayaran Cash

-   Kasir memasukkan nominal uang diterima.
-   Sistem menghitung kembalian.
-   Nominal diterima tidak boleh kurang dari total.
-   Transaksi diselesaikan setelah validasi berhasil.
-   Stok berkurang dalam proses transaksi yang sama.

### 8.8 Pembayaran QRIS Statis

-   Toko menggunakan satu QRIS statis milik merchant.
-   QR ditampilkan pada layar pembayaran atau disediakan dalam bentuk
    gambar yang dikelola admin.
-   Kasir memeriksa bukti/notifikasi pembayaran melalui kanal merchant
    yang sah.
-   Kasir mengonfirmasi pembayaran secara manual.
-   Status pembayaran harus dibedakan antara menunggu konfirmasi dan
    berhasil.
-   Transaksi QRIS tidak boleh dianggap berhasil hanya karena pelanggan
    menampilkan screenshot.
-   Pembayaran QRIS tidak tersedia saat perangkat sedang offline.

QRIS statis tidak menghasilkan nominal otomatis dan tidak memberikan
verifikasi otomatis dari aplikasi. Integrasi QRIS dinamis/payment
gateway berada di luar MVP.

### 8.9 Transaksi dan Riwayat Penjualan

Informasi transaksi: - Nomor transaksi unik. - Tanggal dan waktu. -
Kasir. - Item dan kuantitas. - Harga satuan saat transaksi. - Subtotal
dan total. - Metode pembayaran. - Status transaksi dan pembayaran. -
Catatan pembatalan bila ada.

Fitur: - Daftar transaksi. - Pencarian nomor transaksi. - Filter tanggal
dan metode pembayaran. - Detail transaksi. - Status transaksi. -
Pembatalan melalui prosedur yang diotorisasi.

Transaksi selesai tidak dihapus permanen. Pembatalan harus mencatat
pelaku, waktu, alasan, dan pembalikan stok secara terkontrol. Kebijakan
pengembalian uang perlu disepakati sebelum implementasi pembatalan
penuh.

### 8.10 Pengeluaran

-   Catat pengeluaran usaha.
-   Kategori pengeluaran.
-   Nominal.
-   Tanggal.
-   Deskripsi/catatan.
-   Pengguna pencatat.
-   Ubah data dengan jejak perubahan bila diperlukan.
-   Filter berdasarkan tanggal dan kategori.
-   Ringkasan total pengeluaran.

Contoh kategori: bahan pendukung, kemasan, transportasi, listrik, dan
lain-lain. Kategori dapat dikelola sesuai kebutuhan.

Pengeluaran tidak mengurangi stok produk secara otomatis. Pembelian stok
produk dan pengeluaran operasional perlu dibedakan agar tidak terjadi
pencatatan ganda.

### 8.11 Laporan

-   Laporan penjualan harian.
-   Laporan penjualan berdasarkan rentang tanggal.
-   Ringkasan transaksi.
-   Ringkasan cash dan QRIS.
-   Produk terlaris berdasarkan kuantitas terjual.
-   Laporan pengeluaran.
-   Ringkasan omzet dan pengeluaran.

Jika harga modal tersedia dan terpelihara, sistem dapat menampilkan
estimasi laba kotor. Jangan menyebut omzet dikurangi seluruh pengeluaran
sebagai laba bersih akuntansi tanpa memasukkan seluruh komponen biaya
yang relevan.

### 8.12 Export Excel

-   Export laporan penjualan berdasarkan filter periode.
-   Export detail item penjualan.
-   Export produk terlaris.
-   Export pengeluaran.
-   Kolom dan total pada file harus sesuai dengan filter yang dipilih.
-   Hanya data yang boleh diakses role terkait yang dapat diekspor.

### 8.13 Bukti Transaksi

MVP menyediakan halaman/detail bukti transaksi yang dapat ditampilkan
dan menggunakan fungsi print browser bila diperlukan. Dukungan printer
thermal khusus, koneksi Bluetooth/USB langsung, dan cetak tanpa dialog
browser belum termasuk MVP karena perangkat printer belum tersedia.

### 8.14 PWA dan Mode Offline --- Tahap Pengembangan Berikutnya

Target offline: - Aplikasi dapat dibuka dari perangkat yang sudah pernah
memuat aplikasi dan menyimpan cache. - Data katalog yang diperlukan
dapat disimpan secara lokal. - Transaksi offline hanya mengizinkan
pembayaran cash. - Transaksi offline disimpan dalam IndexedDB. - Setiap
transaksi lokal memiliki UUID unik. - Ketika koneksi kembali, transaksi
masuk antrean sinkronisasi. - Server memeriksa UUID agar transaksi yang
sama tidak diproses dua kali. - Hasil sinkronisasi ditampilkan kepada
pengguna.

Batasan dan kebijakan: - QRIS tidak dapat dikonfirmasi secara offline. -
Perangkat baru yang belum pernah memuat aplikasi tidak dijamin dapat
membuka aplikasi saat offline. - Data lokal dapat hilang jika
browser/site data dihapus atau perangkat rusak. Sinkronisasi sesegera
mungkin sangat dianjurkan. - Jika stok server tidak mencukupi ketika
transaksi offline disinkronkan, transaksi harus masuk status konflik
untuk ditinjau admin; jangan diam-diam mengubah jumlah atau menghapus
transaksi. - Untuk MVP offline, tetapkan satu perangkat kasir offline
sebagai asumsi operasional. Multi-perangkat offline serentak memerlukan
strategi konflik stok lebih lanjut. - Jangan menganggap cache halaman
saja sebagai dukungan transaksi offline.

## 9. Aturan Bisnis Utama

1.  Hanya pengguna aktif yang dapat login.
2.  Setiap pengguna memiliki role yang menentukan hak akses.
3.  Produk nonaktif tidak dapat dijual.
4.  Stok tidak boleh negatif.
5.  Harga dan total dihitung ulang di server.
6.  Penjualan dan pengurangan stok harus konsisten dalam satu database
    transaction.
7.  Transaksi yang berhasil memiliki nomor transaksi dan
    UUID/idempotency key yang unik.
8.  Cash hanya berhasil jika uang diterima minimal sebesar total.
9.  QRIS harus dikonfirmasi secara manual sebelum transaksi ditandai
    lunas.
10. QRIS tidak tersedia dalam mode offline.
11. Transaksi selesai tidak boleh dihapus permanen.
12. Pembatalan harus mencatat alasan dan membalikkan stok secara tepat
    satu kali.
13. Pengeluaran dicatat terpisah dari penjualan.
14. Laporan hanya menghitung transaksi sesuai status yang ditentukan,
    bukan transaksi menunggu atau batal.
15. Export mengikuti filter dan hak akses pengguna.
16. Perubahan stok manual harus memiliki alasan dan jejak pengguna.

## 10. Rancangan Entitas Database

Daftar tabel konseptual. Nama kolom dan detail implementasi dapat
disesuaikan saat desain database.

  Tabel                Tanggung jawab
  -------------------- ---------------------------------------------
  users                Akun admin dan kasir
  categories           Kategori produk
  products             Data produk, harga, dan stok
  sales                Header transaksi
  sale_details         Rincian produk per transaksi
  payments             Metode dan status pembayaran
  stock_movements      Riwayat stok masuk, keluar, dan penyesuaian
  expense_categories   Kategori pengeluaran
  expenses             Catatan pengeluaran
  settings             Pengaturan toko dan aset QRIS
  offline_sync_logs    Hasil dan status sinkronisasi offline

Relasi konseptual: - Role memiliki banyak user. - Kategori memiliki
banyak produk. - User memproses banyak penjualan. - Penjualan memiliki
banyak detail penjualan. - Produk dapat muncul di banyak detail
penjualan. - Penjualan memiliki catatan pembayaran. - Produk memiliki
banyak pergerakan stok. - User membuat pergerakan stok dan
pengeluaran. - Kategori pengeluaran memiliki banyak pengeluaran. -
Transaksi offline dapat memiliki catatan sinkronisasi.

Ketentuan database: - Gunakan foreign key. - Gunakan unique constraint
untuk kode produk, nomor transaksi, dan UUID transaksi. - Simpan
snapshot nama produk dan harga satuan pada detail transaksi agar histori
tidak berubah saat produk diedit. - Gunakan decimal dengan presisi yang
sesuai untuk nilai uang. - Tambahkan index pada tanggal transaksi, nomor
transaksi, status, kategori, dan kolom pencarian yang sering
digunakan. - Hindari cascade delete pada data historis penjualan. -
Gunakan soft delete atau status aktif/nonaktif untuk data master yang
sudah digunakan transaksi.

## 11. Non-Functional Requirements

### Keamanan

-   Validasi semua input di server.
-   Lindungi route berdasarkan autentikasi dan role.
-   Gunakan CSRF protection.
-   Escape output untuk mencegah XSS.
-   Gunakan query parameter binding/Eloquent untuk mencegah SQL
    injection.
-   Terapkan rate limit pada endpoint sensitif.
-   Simpan password dengan hashing.
-   Jangan tampilkan detail exception kepada pengguna.
-   Catat aksi sensitif seperti pembatalan dan penyesuaian stok.

### Konsistensi dan performa

-   Proses transaksi memakai database transaction.
-   Lindungi stok dari race condition menggunakan locking yang tepat.
-   Gunakan pagination pada daftar data.
-   Hindari N+1 query.
-   Laporan dengan rentang tanggal besar harus menggunakan query
    agregasi yang efisien.
-   Export data besar perlu mempertimbangkan chunking/queue jika
    diperlukan.

### Usability

-   Form memiliki validasi dan pesan kesalahan yang jelas.
-   Tombol transaksi memiliki status loading/disabled saat proses
    berlangsung.
-   Pengguna mendapat konfirmasi hasil transaksi.
-   Layout dapat digunakan pada HP, tablet, dan laptop.
-   Alur kasir dapat dioperasikan dengan sentuhan maupun mouse.

## 12. Acceptance Criteria

Produk dianggap memenuhi kebutuhan MVP apabila:

-   Admin dan kasir dapat login sesuai role.
-   Kasir tidak dapat membuka fitur khusus admin melalui URL langsung.
-   Admin dapat mengelola kategori dan produk.
-   Admin dapat menambah stok dan melihat riwayat pergerakan stok.
-   Kasir dapat mencari produk dan mengelola keranjang.
-   Sistem menolak produk nonaktif atau stok tidak mencukupi.
-   Cash menghitung kembalian dengan benar.
-   QRIS memiliki status menunggu konfirmasi dan berhasil setelah
    dikonfirmasi kasir.
-   Penjualan yang berhasil mengurangi stok tepat satu kali.
-   Kegagalan proses transaksi tidak meninggalkan data penjualan
    parsial.
-   Riwayat dan detail transaksi dapat ditampilkan.
-   Pembatalan mencatat alasan dan mengembalikan stok tepat satu kali.
-   Pengeluaran dapat dicatat dan difilter.
-   Laporan penjualan dan produk terlaris sesuai data transaksi.
-   Export Excel sesuai filter.
-   Tampilan utama dapat digunakan di HP, tablet, dan laptop.
-   Data laporan membedakan omzet, pengeluaran, dan estimasi laba bila
    harga modal tersedia.

Acceptance criteria offline dan printer diuji pada fase pengembangannya,
bukan menjadi syarat selesai MVP online.

## 13. Risiko dan Mitigasi

  -----------------------------------------------------------------------
  Risiko                              Mitigasi
  ----------------------------------- -----------------------------------
  Stok menjadi negatif karena         Database transaction dan row
  transaksi bersamaan                 locking

  Transaksi terkirim dua kali         UUID/idempotency key

  QRIS palsu atau belum dibayar       Verifikasi manual melalui kanal
                                      merchant

  Data offline hilang                 Sinkronisasi sesegera mungkin dan
                                      peringatan status lokal

  Konflik stok setelah offline        Status konflik dan peninjauan admin

  Laporan omzet keliru                Definisi status transaksi dan
                                      agregasi yang konsisten

  Histori berubah setelah produk      Snapshot nama dan harga pada detail
  diedit                              transaksi

  Hak akses hanya disembunyikan di UI Proteksi backend pada route dan
                                      action
  -----------------------------------------------------------------------

## 14. Di Luar Ruang Lingkup

-   Multi-cabang.
-   Integrasi marketplace.
-   Pesanan online dan delivery.
-   Payment gateway/QRIS dinamis.
-   Akuntansi penuh.
-   Payroll.
-   Manajemen resep dan bahan baku.
-   Integrasi printer thermal langsung.
-   Sinkronisasi multi-perangkat offline secara bersamaan.

## 15. Definisi Selesai

MVP dinyatakan selesai setelah fitur inti berjalan, skenario transaksi
dan stok lulus pengujian, hak akses benar, laporan dan export sesuai
data, antarmuka responsif, serta dokumentasi instalasi dan penggunaan
tersedia.

Mode offline, printer thermal, dan integrasi pembayaran lanjutan
memiliki kriteria selesai dan fase pengujian tersendiri.
