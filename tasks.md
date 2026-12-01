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

-   [ ] Membuat migration categories.
-   [ ] Menentukan field kategori.
-   [ ] Membuat model Category.
-   [ ] Membuat relasi Category dengan Product.
-   [ ] Membuat CategoryController.
-   [ ] Membuat CategoryService bila proses bisnis memerlukannya.
-   [ ] Membuat halaman index kategori.
-   [ ] Membuat modal tambah kategori.
-   [ ] Membuat modal edit kategori.
-   [ ] Membuat validasi kategori.
-   [ ] Menambahkan status aktif/nonaktif.
-   [ ] Mencegah penghapusan kategori yang masih digunakan produk.
-   [ ] Membuat seeder kategori awal.
-   [ ] Menguji CRUD dan validasi kategori.

## PHASE 5 --- Product Management

-   [ ] Membuat migration products.
-   [ ] Menentukan kode produk unik.
-   [ ] Menentukan nama dan kategori produk.
-   [ ] Menentukan harga jual.
-   [ ] Menentukan harga modal bila digunakan.
-   [ ] Menentukan satuan produk.
-   [ ] Menentukan stok dan stok minimum.
-   [ ] Menentukan status aktif/nonaktif.
-   [ ] Membuat model Product.
-   [ ] Membuat relasi Product dengan Category.
-   [ ] Membuat ProductController.
-   [ ] Membuat ProductService bila diperlukan.
-   [ ] Membuat Form Request untuk validasi produk.
-   [ ] Membuat halaman index produk.
-   [ ] Membuat modal tambah produk.
-   [ ] Membuat modal edit produk.
-   [ ] Membuat modal detail produk.
-   [ ] Membuat pencarian produk.
-   [ ] Membuat filter kategori dan status.
-   [ ] Membuat pagination.
-   [ ] Menambahkan upload foto produk jika diperlukan.
-   [ ] Mencegah produk nonaktif masuk transaksi baru.
-   [ ] Mencegah penghapusan permanen produk yang sudah memiliki histori
    penjualan.
-   [ ] Membuat seeder produk contoh.
-   [ ] Menguji CRUD, pencarian, filter, dan validasi.

## PHASE 6 --- Stock Management

-   [ ] Membuat migration stock_movements.
-   [ ] Menentukan tipe pergerakan stok.
-   [ ] Menentukan jumlah perubahan stok.
-   [ ] Menyimpan stok sebelum dan sesudah perubahan bila diperlukan.
-   [ ] Menyimpan alasan perubahan stok.
-   [ ] Menyimpan user yang melakukan perubahan.
-   [ ] Membuat model StockMovement.
-   [ ] Membuat relasi dengan Product dan User.
-   [ ] Membuat StockController.
-   [ ] Membuat StockService.
-   [ ] Membuat halaman daftar stok.
-   [ ] Membuat fitur stok masuk.
-   [ ] Membuat fitur penyesuaian stok.
-   [ ] Membuat riwayat pergerakan stok.
-   [ ] Membuat filter tanggal dan produk.
-   [ ] Memvalidasi jumlah stok.
-   [ ] Mencegah stok negatif.
-   [ ] Memastikan setiap perubahan stok menghasilkan histori.
-   [ ] Menguji stok masuk, penyesuaian, dan histori.

## PHASE 7 --- POS / Cashier

-   [ ] Membuat halaman kasir.
-   [ ] Membuat tampilan katalog produk.
-   [ ] Menampilkan produk aktif saja.
-   [ ] Membuat pencarian produk.
-   [ ] Membuat filter kategori.
-   [ ] Membuat card produk.
-   [ ] Membuat interaksi tambah produk ke keranjang.
-   [ ] Membuat interaksi tambah kuantitas.
-   [ ] Membuat interaksi kurangi kuantitas.
-   [ ] Membuat interaksi hapus item.
-   [ ] Menampilkan subtotal setiap item.
-   [ ] Menampilkan total keranjang.
-   [ ] Memvalidasi stok pada tampilan.
-   [ ] Menyediakan ringkasan sebelum pembayaran.
-   [ ] Membuat tampilan responsif untuk HP dan tablet.
-   [ ] Menguji interaksi keranjang pada mouse dan layar sentuh.

## PHASE 8 --- Sales Transaction & Cash Payment

-   [ ] Membuat migration sales.
-   [ ] Membuat migration sale_details.
-   [ ] Menentukan nomor transaksi unik.
-   [ ] Menentukan UUID/idempotency key.
-   [ ] Menentukan status transaksi.
-   [ ] Menyimpan snapshot nama produk dan harga.
-   [ ] Membuat model Sales dan SaleDetail.
-   [ ] Membuat relasi transaksi, detail, produk, dan user.
-   [ ] Membuat SalesController.
-   [ ] Membuat SalesService.
-   [ ] Membuat validasi transaksi.
-   [ ] Mengambil ulang harga produk dari database.
-   [ ] Menghitung ulang subtotal dan total di server.
-   [ ] Memeriksa status produk dan ketersediaan stok.
-   [ ] Menyimpan transaksi menggunakan database transaction.
-   [ ] Mengurangi stok dalam transaksi database yang sama.
-   [ ] Menggunakan locking untuk mencegah race condition stok.
-   [ ] Membuat pembayaran cash.
-   [ ] Menghitung uang diterima.
-   [ ] Menghitung kembalian.
-   [ ] Menolak uang diterima yang kurang dari total.
-   [ ] Mencegah submit transaksi berulang.
-   [ ] Menampilkan konfirmasi transaksi berhasil.
-   [ ] Mengosongkan keranjang setelah transaksi berhasil.
-   [ ] Menguji transaksi berhasil.
-   [ ] Menguji stok tidak cukup.
-   [ ] Menguji kegagalan penyimpanan dan rollback.
-   [ ] Menguji dua transaksi yang mengakses stok produk sama.

## PHASE 9 --- QRIS Static Payment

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

-   [ ] Membuat halaman riwayat penjualan.
-   [ ] Membuat pencarian nomor transaksi.
-   [ ] Membuat filter tanggal.
-   [ ] Membuat filter metode pembayaran.
-   [ ] Membuat filter status transaksi.
-   [ ] Membuat pagination.
-   [ ] Membuat tampilan detail transaksi.
-   [ ] Menampilkan item, kuantitas, harga, dan total.
-   [ ] Menampilkan metode dan status pembayaran.
-   [ ] Membuat tampilan bukti transaksi.
-   [ ] Menyediakan fungsi print browser sebagai opsi.
-   [ ] Membatasi akses detail transaksi berdasarkan role.
-   [ ] Membuat prosedur pembatalan transaksi oleh admin.
-   [ ] Meminta alasan pembatalan.
-   [ ] Mencatat pelaku dan waktu pembatalan.
-   [ ] Mengembalikan stok tepat satu kali saat pembatalan.
-   [ ] Menguji histori, detail, dan pembatalan.

## PHASE 11 --- Expense Management

-   [ ] Membuat migration expense_categories.
-   [ ] Membuat migration expenses.
-   [ ] Menentukan kategori pengeluaran.
-   [ ] Menentukan nominal, tanggal, deskripsi, dan user pencatat.
-   [ ] Membuat model ExpenseCategory.
-   [ ] Membuat model Expense.
-   [ ] Membuat relasi kategori dan user.
-   [ ] Membuat ExpenseController.
-   [ ] Membuat ExpenseService bila diperlukan.
-   [ ] Membuat halaman index pengeluaran.
-   [ ] Membuat modal tambah pengeluaran.
-   [ ] Membuat modal edit pengeluaran.
-   [ ] Membuat detail pengeluaran.
-   [ ] Membuat filter tanggal.
-   [ ] Membuat filter kategori.
-   [ ] Menampilkan total pengeluaran.
-   [ ] Membatasi akses sesuai role.
-   [ ] Menguji CRUD dan perhitungan total pengeluaran.

## PHASE 12 --- Reports & Best-Selling Products

-   [ ] Menentukan definisi omzet.
-   [ ] Menentukan status transaksi yang dihitung dalam laporan.
-   [ ] Membuat laporan penjualan harian.
-   [ ] Membuat laporan berdasarkan rentang tanggal.
-   [ ] Membuat ringkasan metode pembayaran.
-   [ ] Membuat laporan produk terlaris berdasarkan kuantitas.
-   [ ] Membuat laporan pengeluaran.
-   [ ] Menampilkan ringkasan omzet dan pengeluaran secara terpisah.
-   [ ] Menampilkan estimasi laba kotor hanya jika data harga modal
    tersedia.
-   [ ] Membuat filter tanggal.
-   [ ] Membuat query agregasi yang efisien.
-   [ ] Menguji hasil laporan dengan data transaksi contoh.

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
