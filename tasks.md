# Tasks --- Pak Mushab POS

Checklist implementasi berdasarkan PRD Pak Mushab POS. Kerjakan
berurutan dan tandai tugas setelah benar-benar selesai serta diuji.

**Stack:** PHP, Laravel, Blade, Tailwind CSS, JavaScript, MySQL.\
**Prinsip pengerjaan:** selesaikan MVP online terlebih dahulu;
PWA/offline dan printer thermal dikerjakan setelah alur transaksi
stabil.

------------------------------------------------------------------------

## PHASE 0 --- Project Planning

-   [x] Finalisasi PRD.
-   [x] Finalisasi tasks.
-   [x] Tentukan versi PHP dan Laravel.
-   [x] Tentukan nama database.
-   [x] Tentukan struktur folder dan standar penamaan.
-   [x] Buat repository Git.
-   [x] Buat `.gitignore` dan pastikan file rahasia tidak masuk repository.
-   [x] Siapkan README awal.
-   [x] Buat daftar asumsi bisnis yang belum dipastikan.
-   [x] Tentukan contoh data awal kategori dan produk.

## PHASE 1 --- Project Setup & Foundation

-   [x] Membuat project Laravel.
-   [x] Mengatur koneksi database MySQL.
-   [x] Menjalankan migration awal.
-   [x] Menyiapkan autentikasi.
-   [x] Menyiapkan Blade layout utama.
-   [x] Menyiapkan Tailwind CSS.
-   [x] Menyiapkan JavaScript untuk interaksi antarmuka.
-   [x] Menetapkan design token warna ivory dan burgundy.
-   [x] Membuat komponen tombol, input, badge, tabel, modal, dan alert.
-   [x] Membuat layout responsif HP, tablet, dan laptop.
-   [x] Membuat sidebar grouped menu.
-   [x] Membuat sidebar drawer untuk layar kecil.
-   [x] Menempatkan profil dan logout di bagian bawah sidebar.
-   [x] Menguji layout pada beberapa ukuran layar.

## PHASE 2 --- Authentication & Authorization

-   [x] Menambahkan role admin dan kasir.
-   [x] Membuat seeder User.
-   [x] Membuat seeder akun admin awal.
-   [x] Membuat proses login dan logout.
-   [x] Memastikan akun nonaktif tidak dapat login.
-   [x] Membuat middleware pembatasan role.
-   [x] Mengelompokkan route berdasarkan hak akses.
-   [x] Membatasi menu berdasarkan role.
-   [x] Menguji akses URL langsung oleh kasir.
-   [x] Menguji validasi login dan penanganan error.

## PHASE 3 --- Dashboard

-   [ ] Membuat DashboardController.
-   [ ] Membuat dashboard service/query sesuai kebutuhan.
-   [ ] Menampilkan omzet hari ini.
-   [ ] Menampilkan jumlah transaksi hari ini.
-   [ ] Menampilkan jumlah item terjual.
-   [ ] Menampilkan ringkasan pembayaran cash dan QRIS.
-   [ ] Menampilkan ringkasan pengeluaran.
-   [ ] Menampilkan produk terlaris.
-   [ ] Menampilkan ringkasan penjualan berdasarkan periode.
-   [ ] Memastikan transaksi batal dan menunggu tidak salah dihitung.
-   [ ] Membatasi data dashboard sesuai role.

## PHASE 4 --- Category Management

-   [x] Membuat migration categories.
-   [x] Menentukan field kategori.
-   [x] Membuat model Category.
-   [x] Membuat relasi Category dengan Product.
-   [x] Membuat CategoryController.
-   [x] Membuat CategoryService bila proses bisnis memerlukannya.
-   [x] Membuat halaman index kategori.
-   [x] Membuat modal tambah kategori.
-   [x] Membuat modal edit kategori.
-   [x] Membuat validasi kategori.
-   [x] Menambahkan status aktif/nonaktif.
-   [x] Mencegah penghapusan kategori yang masih digunakan produk.
-   [x] Membuat seeder kategori awal.
-   [x] Menguji CRUD dan validasi kategori.

## PHASE 5 --- Product Management

-   [x] Membuat migration products.
-   [x] Menentukan nama dan kategori produk.
-   [x] Menentukan harga jual.
-   [x] Menentukan harga modal bila digunakan.
-   [x] Menentukan satuan produk.
-   [x] Menentukan stok dan stok minimum.
-   [x] Menentukan status aktif/nonaktif.
-   [x] Membuat model Product.
-   [x] Membuat relasi Product dengan Category.
-   [x] Membuat ProductController.
-   [x] Membuat ProductService bila diperlukan.
-   [x] Membuat Form Request untuk validasi produk.
-   [x] Membuat halaman index produk.
-   [x] Membuat modal tambah produk.
-   [x] Membuat modal edit produk.
-   [x] Membuat modal detail produk.
-   [x] Membuat pencarian produk.
-   [x] Membuat filter kategori dan status.
-   [x] Membuat pagination.
-   [x] Menambahkan upload foto produk jika diperlukan.
-   [x] Mencegah produk nonaktif masuk transaksi baru.
-   [x] Mencegah penghapusan permanen produk yang sudah memiliki histori
    penjualan.
-   [x] Membuat seeder produk contoh.
-   [x] Menguji CRUD, pencarian, filter, dan validasi.

## PHASE 6 --- Stock Management

-   [x] Membuat migration stock_movements.
-   [x] Menentukan tipe pergerakan stok.
-   [x] Menentukan jumlah perubahan stok.
-   [x] Menyimpan stok sebelum dan sesudah perubahan bila diperlukan.
-   [x] Menyimpan alasan perubahan stok.
-   [x] Menyimpan user yang melakukan perubahan.
-   [x] Membuat model StockMovement.
-   [x] Membuat relasi dengan Product dan User.
-   [x] Membuat StockController.
-   [x] Membuat StockService.
-   [x] Membuat halaman daftar stok.
-   [x] Membuat fitur stok masuk.
-   [x] Membuat fitur penyesuaian stok.
-   [x] Membuat riwayat pergerakan stok.
-   [x] Membuat filter tanggal dan produk.
-   [x] Memvalidasi jumlah stok.
-   [x] Mencegah stok negatif.
-   [x] Memastikan setiap perubahan stok menghasilkan histori.
-   [x] Menguji stok masuk, penyesuaian, dan histori.

## PHASE 7 --- POS / Cashier

-   [x] Membuat halaman kasir.
-   [x] Membuat tampilan katalog produk.
-   [x] Menampilkan produk aktif saja.
-   [x] Membuat pencarian produk.
-   [x] Membuat filter kategori.
-   [x] Membuat card produk.
-   [x] Membuat interaksi tambah produk ke keranjang.
-   [x] Membuat interaksi tambah kuantitas.
-   [x] Membuat interaksi kurangi kuantitas.
-   [x] Membuat input jumlah produk.
-   [x] Mendukung input jumlah secara manual.
-   [x] Mempertahankan fungsi tombol tambah dan kurang.
-   [x] Memvalidasi jumlah minimal satu dan tidak melebihi stok.
-   [x] Membuat interaksi hapus item.
-   [x] Menampilkan subtotal setiap item.
-   [x] Menampilkan total keranjang.
-   [x] Memvalidasi stok pada tampilan.
-   [x] Menyediakan ringkasan sebelum pembayaran.
-   [x] Membuat tampilan responsif untuk HP dan tablet.
-   [x] Menguji interaksi keranjang pada mouse dan layar sentuh.

## PHASE 8 --- Sales Transaction & Cash Payment

-   [x] Membuat migration sales.
-   [x] Membuat migration sale_details.
-   [x] Menentukan nomor transaksi unik.
-   [x] Menentukan UUID/idempotency key.
-   [x] Menentukan status transaksi.
-   [x] Menyimpan snapshot nama produk dan harga.
-   [x] Membuat model Sales dan SaleDetail.
ke tengah modalnya

-   [x] Membuat relasi transaksi, detail, produk, dan user.
-   [x] Membuat SalesController.
-   [x] Membuat SalesService.
-   [x] Membuat validasi transaksi.
-   [x] Mengambil ulang harga produk dari database.
-   [x] Menghitung ulang subtotal dan total di server.
-   [x] Memeriksa status produk dan ketersediaan stok.
-   [x] Menyimpan transaksi menggunakan database transaction.
-   [x] Mengurangi stok dalam transaksi database yang sama.
-   [x] Menggunakan locking untuk mencegah race condition stok.
-   [x] Membuat pembayaran cash.
-   [x] Menghitung uang diterima.
-   [x] Menghitung kembalian.
-   [x] Menolak uang diterima yang kurang dari total.
-   [x] Mencegah submit transaksi berulang.
-   [x] Menampilkan konfirmasi transaksi berhasil.
-   [x] Mengosongkan keranjang setelah transaksi berhasil.
-   [x] Menguji transaksi berhasil.
-   [x] Menguji stok tidak cukup.
-   [x] Menguji kegagalan penyimpanan dan rollback.
-   [x] Menguji dua transaksi yang mengakses stok produk sama.

## PHASE 9 --- QRIS Static Payment (Pengembangan Berikutnya)

-   [ ] Menentukan sumber QRIS merchant yang sah.
-   [ ] Menentukan cara admin mengelola gambar QRIS.
-   [ ] Membuat migration payments.
-   [ ] Menentukan metode pembayaran cash dan QRIS.
-   [ ] Menentukan status pembayaran.
-   [ ] Membuat model Payment.
-   [ ] Membuat relasi Payment dengan Sales.
-   [ ] Menampilkan QRIS pada halaman pembayaran.
-   [ ] Membuat status menunggu konfirmasi.
-   [ ] Membuat aksi konfirmasi pembayaran oleh kasir.
-   [ ] Mencatat user yang mengonfirmasi.
-   [ ] Mencatat waktu konfirmasi.
-   [ ] Mencegah transaksi QRIS dianggap lunas sebelum konfirmasi.
-   [ ] Membatasi pembayaran QRIS saat offline.
-   [ ] Menguji pembayaran menunggu dan berhasil.

## PHASE 10 --- Sales History & Receipt View

-   [x] Membuat halaman riwayat penjualan.
-   [x] Membuat pencarian nomor transaksi.
-   [x] Membuat filter tanggal.
-   [x] Membuat filter metode pembayaran.
-   [x] Membuat filter status transaksi.
-   [x] Membuat pagination.
-   [x] Membuat tampilan detail transaksi.
-   [x] Menampilkan item, kuantitas, harga, dan total.
-   [x] Menampilkan metode dan status pembayaran.
-   [x] Membuat tampilan bukti transaksi.
-   [x] Menyediakan fungsi print browser sebagai opsi.
-   [x] Membatasi akses detail transaksi berdasarkan role.
-   [x] Membuat prosedur pembatalan transaksi oleh admin.
-   [x] Meminta alasan pembatalan.
-   [x] Mencatat pelaku dan waktu pembatalan.
-   [x] Mengembalikan stok tepat satu kali saat pembatalan.
-   [x] Menguji histori, detail, dan pembatalan.

## PHASE 11 --- Expense Management (Pengembangan Berikutnya)

-   [x] Membuat migration expense_categories.
-   [x] Membuat migration expenses.
-   [ ] Menentukan kategori pengeluaran.
-   [ ] Menentukan nominal, tanggal, deskripsi, dan user pencatat.
-   [x] Membuat model ExpenseCategory.
-   [x] Membuat model Expense.
-   [ ] Membuat relasi kategori dan user.
-   [x] Membuat ExpenseController.
-   [ ] Membuat ExpenseService bila diperlukan.
-   [x] Membuat halaman index pengeluaran.
-   [ ] Membuat modal tambah pengeluaran.
-   [ ] Membuat modal edit pengeluaran.
-   [ ] Membuat detail pengeluaran.
-   [x] Membuat filter tanggal.
-   [x] Membuat filter kategori.
-   [x] Menampilkan total pengeluaran.
-   [ ] Membatasi akses sesuai role.
-   [x] Menguji CRUD dan perhitungan total pengeluaran.

## PHASE 12 --- Reports & Best-Selling Products

- [x] Menentukan definisi omzet.
- [x] Menentukan status transaksi yang dihitung dalam laporan.
- [x] Membuat laporan penjualan berdasarkan rentang tanggal.
- [x] Menampilkan ringkasan metode pembayaran pada laporan penjualan.
- [x] Membuat laporan produk terlaris berdasarkan kuantitas.
- [x] Mengambil data pengeluaran dari Expense Management.
- [x] Menampilkan ringkasan omzet dan total pengeluaran secara terpisah.
- [x] Menampilkan estimasi laba kotor hanya jika data harga modal tersedia.
- [x] Membuat filter rentang tanggal yang dapat digunakan pada laporan.
- [x] Membuat query agregasi yang efisien.
- [x] Menguji hasil laporan dengan data transaksi contoh.

## PHASE 13 --- Excel Export

-   [ ] Memilih library export Excel.
-   [ ] Menyiapkan export laporan penjualan.
-   [ ] Menyiapkan export detail item penjualan.
-   [ ] Menyiapkan export produk terlaris.
-   [ ] Menyiapkan export pengeluaran.
-   [ ] Memastikan export mengikuti filter tanggal.
-   [ ] Memastikan format tanggal dan mata uang terbaca.
-   [ ] Memastikan total pada file sesuai dengan halaman laporan.
-   [ ] Membatasi export berdasarkan role.
-   [ ] Menguji file Excel yang dihasilkan.

## PHASE 14 --- PWA & Offline Cash (Pengembangan Berikutnya)

-   [ ] Menentukan batas dukungan perangkat offline.
-   [ ] Menyiapkan manifest PWA.
-   [ ] Menyiapkan Service Worker.
-   [ ] Menentukan aset dan halaman yang boleh dicache.
-   [ ] Menyiapkan IndexedDB.
-   [ ] Menyimpan data katalog yang diperlukan secara lokal.
-   [ ] Menyediakan indikator online/offline.
-   [ ] Membuat alur transaksi cash offline.
-   [ ] Membuat UUID unik untuk transaksi offline.
-   [ ] Menyimpan antrean transaksi lokal.
-   [ ] Menyediakan daftar transaksi yang menunggu sinkronisasi.
-   [ ] Membuat endpoint sinkronisasi di Laravel.
-   [ ] Memvalidasi ulang harga, produk, dan data transaksi di server.
-   [ ] Mencegah duplikasi menggunakan UUID/idempotency.
-   [ ] Membuat status sinkronisasi berhasil/gagal/konflik.
-   [ ] Menangani konflik stok dengan peninjauan admin.
-   [ ] Mencegah QRIS saat offline.
-   [ ] Menampilkan peringatan risiko data lokal.
-   [ ] Menguji transaksi offline dan sinkronisasi.
-   [ ] Menguji transaksi yang dikirim ulang.
-   [ ] Menguji konflik stok.
-   [ ] Menguji browser ditutup sebelum sinkronisasi.

## PHASE 15 --- Printer Thermal (Future Enhancement)

-   [ ] Menentukan model printer dan koneksi yang akan digunakan.
-   [ ] Memastikan dukungan perangkat HP, tablet, dan laptop.
-   [ ] Menentukan lebar kertas 58mm atau 80mm.
-   [ ] Menyusun format struk.
-   [ ] Menguji print browser.
-   [ ] Menentukan kebutuhan bridge/ESC-POS bila print langsung
    diperlukan.
-   [ ] Menguji cetak dari setiap perangkat target.
-   [ ] Menangani kegagalan printer tanpa mengulang transaksi penjualan.

## PHASE 16 --- Testing, Security & Optimization

-   [ ] Menguji autentikasi.
-   [ ] Menguji otorisasi setiap role.
-   [ ] Menguji validasi semua form.
-   [ ] Menguji proteksi CSRF.
-   [ ] Memastikan output aman dari XSS.
-   [ ] Memastikan query aman dari SQL injection.
-   [ ] Menguji rate limit pada endpoint sensitif.
-   [ ] Menguji konsistensi transaksi dan stok.
-   [ ] Menguji idempotency transaksi.
-   [ ] Menguji pembatalan dan pembalikan stok.
-   [ ] Menguji laporan dengan data yang bervariasi.
-   [ ] Menguji export Excel.
-   [ ] Menguji responsive layout.
-   [ ] Menguji empty state dan error state.
-   [ ] Mengoptimalkan query dan menghindari N+1.
-   [ ] Menguji pagination pada data besar.
-   [ ] Memeriksa log dan penanganan exception.
-   [ ] Memeriksa konfigurasi production.

## PHASE 17 --- Documentation & Deployment

-   [ ] Membuat README.md.
-   [ ] Menjelaskan kebutuhan PHP dan ekstensi.
-   [ ] Menjelaskan kebutuhan database.
-   [ ] Menjelaskan cara instalasi dependency.
-   [ ] Menjelaskan konfigurasi environment.
-   [ ] Menjelaskan cara menjalankan migration dan seeder.
-   [ ] Menjelaskan cara menjalankan aplikasi.
-   [ ] Menjelaskan akun demo tanpa menyimpan password rahasia di
    repository.
-   [ ] Membuat dokumentasi role admin dan kasir.
-   [ ] Membuat panduan transaksi kasir.
-   [ ] Membuat panduan stok dan pengeluaran.
-   [ ] Membuat panduan backup database.
-   [ ] Menyiapkan screenshot aplikasi.
-   [ ] Menyiapkan data demo.
-   [ ] Menentukan hosting dan deployment.
-   [ ] Menguji aplikasi pada environment production.
-   [ ] Memastikan file `.env` dan secret tidak terpublikasi.

------------------------------------------------------------------------

## Definition of Done

Sebuah phase boleh ditandai selesai jika: - Semua tugas di phase
tersebut sudah diimplementasikan. - Validasi dan hak akses sudah
diuji. - Tidak ada error kritis yang diketahui. - Tampilan terkait sudah
diuji pada ukuran layar yang relevan. - Perubahan sudah disimpan dalam
Git dengan commit yang jelas. - Dokumentasi diperbarui jika ada
perubahan perilaku atau aturan bisnis.

## Urutan Prioritas

1.  Selesaikan Phase 0--8 untuk menghasilkan alur transaksi cash yang
    benar.
2.  Lanjutkan Phase 9--13 untuk QRIS, histori, pengeluaran, laporan, dan
    export.
3.  Lakukan Phase 16 sebelum menganggap MVP siap dipakai.
4.  Kerjakan Phase 14 untuk offline setelah transaksi online stabil.
5.  Kerjakan Phase 15 setelah perangkat printer tersedia.
6.  Selesaikan dokumentasi dan deployment pada Phase 17.

**Catatan:** Jangan mulai PWA/offline sebelum alur transaksi online,
stok, dan idempotency sudah dipahami dan diuji. Offline bukan sekadar
menyimpan halaman; ia membutuhkan strategi sinkronisasi data.
