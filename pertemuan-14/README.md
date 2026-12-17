# P14 - Dasbor Analitik dan Laporan Transaksi Berbasis MVC

## A. Validasi Baseline P13

| Komponen                    | Hasil Pemeriksaan | Status |
| --------------------------- | ----------------- | ------ |
| Sumber artefak P13          | ...               | ...    |
| Workspace dan konfigurasi   | ...               | ...    |
| Struktur aplikasi dan MVC   | ...               | ...    |
| Koneksi basis data          | ...               | ...    |
| Tabel dan relasi basis data | ...               | ...    |
| Fitur P1–P13                | ...               | ...    |

**Temuan dan perbaikan:**

- ...

**Status Baseline P13:** [Siap Digunakan / Perlu Perbaikan]

**Catatan:** ...

git add .
git commit -m "Menyiapkan baseline P13 untuk P14"
git push

## B. Analisis Kebutuhan Dasbor Analitik dan Laporan Transaksi

### B.1. Kebutuhan Dasbor

Dasbor menyajikan enam indikator utama:

1. Total transaksi penyewaan.
2. Total kendaraan yang disewa.
3. Total pembayaran terverifikasi.
4. Total nominal pembayaran terverifikasi.
5. Total transaksi selesai.
6. Total denda tercatat.

Visualisasi menggunakan **Doughnut Chart** untuk menampilkan jumlah transaksi berdasarkan status.

### B.2. Kebutuhan Pengolahan Data

Pengolahan data menggunakan tabel transaksi, penyewa, kendaraan, pembayaran, pengembalian, dan denda sesuai relasi basis data aplikasi.

Dasar periode disesuaikan dengan jenis informasi:

- Transaksi dan kendaraan: `t_sewa.tgl_mulai`.
- Transaksi selesai dan denda: `t_kembali.tgl_wkt_blk`.
- Pembayaran: `t_bayar.tgl_wkt_byr`.

Pengolahan menggunakan JOIN, prepared statement, dan fungsi agregasi dengan memperhatikan kemungkinan penggandaan hasil akibat relasi antartabel.

### B.3. Kebutuhan Laporan

Laporan menyajikan informasi transaksi, penyewa, kendaraan, status transaksi, pembayaran, dan denda sesuai ketersediaan data.

Penyaringan dilakukan berdasarkan periode yang dipilih. Hasil rincian dan rekapitulasi harus konsisten dengan data sumber.

### B.4. Pembagian Tanggung Jawab MVC

- **Model:** mengambil dan mengolah data dasbor serta laporan.
- **Controller:** mengendalikan akses, memvalidasi parameter, dan menyiapkan data untuk View.
- **View:** menyajikan indikator, grafik donat, filter periode, dan laporan transaksi.

### B.5. Catatan Analisis

- Temuan atau keputusan khusus: [isi jika ada].
- Hal yang perlu diperhatikan saat implementasi: [isi jika ada].

**Status Analisis:** [Selesai / Perlu Perbaikan]

git add .
git commit -m "Mendokumentasikan analisis kebutuhan dasbor dan laporan P14"
git push

## C. Membuat Model Dasbor Analitik dan Laporan Transaksi

Model Dasbor diimplementasikan pada `application/models/Dasbor_model.php` menggunakan PHP dan MySQLi prepared statement.

Model ini menyediakan method untuk:

- `getRingkasan()` mengambil enam indikator dasbor berdasarkan periode dan kriteria pada kueri.
- `getTransaksiPerStatus()` menghitung transaksi berdasarkan status penyewaan.
- `getTransaksiPerPeriode()` mengelompokkan transaksi berdasarkan bulan tanggal mulai sewa.
- `getPembayaranPerPeriode()` mengelompokkan pembayaran valid berdasarkan bulan waktu pembayaran.
- `getLaporanTransaksi()` mengambil laporan transaksi beserta jumlah kendaraan, total pembayaran valid, dan total denda.

Method `ambilSatuBaris()` dan `ambilSemuaBaris()` digunakan untuk menjalankan prepared statement dan mengembalikan hasil kueri dalam bentuk array.

Pengolahan data menggunakan subquery dan fungsi agregasi. Pada laporan transaksi, agregasi kendaraan, pembayaran, dan denda dilakukan secara terpisah agar relasi one-to-many tidak menggandakan nilai agregat per transaksi.

Periode transaksi, kendaraan, transaksi selesai, dan denda mengikuti `t_sewa.tgl_mulai`. Periode pembayaran mengikuti `t_bayar.tgl_wkt_byr` dengan status pembayaran `valid`.

git add .
git commit -m "Mengimplementasikan Model dasbor analitik P14"
git push

### D.1. Pengembangan Controller Admin

Controller Dasbor dikembangkan pada `application/controllers/Admin.php` dengan mengintegrasikan `Dasbor_model.php`.

Pengembangan meliputi:

- Penerapan autentikasi admin melalui `require_admin_login()`.
- Penentuan periode bawaan dari awal bulan sampai tanggal hari ini.
- Pengambilan parameter `tanggal_mulai` dan `tanggal_selesai`.
- Validasi format dan validitas tanggal serta urutan periode.
- Pemanggilan method Model untuk mengambil ringkasan indikator, transaksi berdasarkan status dan periode, serta pembayaran berdasarkan periode.
- Pengiriman data dan pesan kesalahan ke View `admin/index`.
- Pembatasan metode permintaan menggunakan method `wajibMetode()`.

Validasi tanggal dilakukan melalui method `validasiTanggal()` dengan format `YYYY-MM-DD` dan zona waktu `Asia/Jakarta`.

git add .
git commit -m "Mengembangkan Controller dasbor P14"
git push

### D.2. Implementasi Controller Laporan Transaksi

Controller Laporan dibuat pada `application/controllers/Laporan_controller.php` untuk menangani halaman laporan transaksi.

Implementasi meliputi:

- Integrasi dengan `Dasbor_model.php`.
- Penerapan autentikasi admin melalui `require_admin_login()`.
- Pembatasan permintaan menggunakan metode HTTP `GET`.
- Penentuan periode bawaan dari awal bulan sampai tanggal hari ini.
- Pengambilan dan validasi parameter `tanggal_mulai` dan `tanggal_selesai`.
- Pemanggilan method `getLaporanTransaksi()` untuk mengambil data laporan.
- Penghitungan rekapitulasi pembayaran dan denda dari baris laporan yang sama.
- Pengiriman data laporan, filter, rekapitulasi, dan pesan kesalahan ke View `admin/laporan_sewa`.
- Penanganan kesalahan pengambilan data dari Model.

Validasi periode memastikan tanggal menggunakan format `YYYY-MM-DD`, merupakan tanggal kalender yang valid, dan tanggal mulai tidak melebihi tanggal selesai.

git add .
git commit -m "Membuat Controller laporan transaksi P14"
git push

### E.1. Penambahan Route Laporan Transaksi

Route laporan transaksi ditambahkan pada `application/config/routes.php` dengan pemetaan:

- URL: `admin/laporan/sewa`
- Controller: `Laporan_controller`
- Method: `sewa()`

Route tersebut digunakan untuk mengakses halaman laporan transaksi melalui Controller Laporan. Route yang telah tersedia dari P1–P13 tetap dipertahankan.

git add .
git commit -m "Menambahkan route laporan transaksi P14"
git push

### E.2. Penambahan Menu Laporan Transaksi

Navigasi admin dikembangkan pada `application/views/templates/sidebar.php`.

Perubahan meliputi:

- Mengubah label Dashboard menjadi Dasbor Analitik.
- Menambahkan menu Laporan dengan submenu Laporan Sewa.
- Menghubungkan submenu dengan route `admin/laporan/sewa`.
- Menampilkan penanda aktif pada menu sesuai route yang sedang dibuka.
- Mempertahankan menu administrasi yang telah tersedia pada P1–P13.

Navigasi menggunakan struktur menu AdminLTE 2.4.18 dan URL yang dibentuk melalui `site_url()`.

git add .
git commit -m "Menambahkan menu laporan transaksi P14"
git push

### E.3. Pemeriksaan Route dan Navigasi

Pemeriksaan dilakukan untuk memastikan route laporan telah diarahkan ke Controller yang sesuai dan navigasi P14 telah terintegrasi dengan struktur menu aplikasi.

Aspek pemeriksaan meliputi:

1. Route `admin/laporan/sewa` diarahkan ke `Laporan_controller/sewa`.
2. Pemanggilan URL laporan mencapai proses pada method `sewa()`.
3. Menu Laporan memiliki tautan menuju route `admin/laporan/sewa`.
4. Menu Dasbor Analitik memiliki tautan menuju route dashboard.
5. Route dan menu administrasi P1–P13 tetap dipertahankan.
6. Pengendalian akses admin tetap mengikuti mekanisme autentikasi aplikasi.

Pada tahap ini, pesan View tidak ditemukan dapat diterima apabila menunjukkan bahwa Controller telah mencapai proses pemanggilan View laporan. Kondisi tersebut belum menunjukkan bahwa halaman laporan berhasil ditampilkan. Pengujian tampilan dilanjutkan setelah View dibuat pada tahap F.

Catat hasil pemeriksaan aktual berikut:

| No. | Aspek Pemeriksaan                   | Hasil Aktual | Status |
| --- | ----------------------------------- | ------------ | ------ |
| 1   | Pemetaan route laporan              | ...          | ...    |
| 2   | Pemanggilan method `sewa()`         | ...          | ...    |
| 3   | Tautan menu Laporan                 | ...          | ...    |
| 4   | Tautan menu Dasbor Analitik         | ...          | ...    |
| 5   | Keberlanjutan route dan menu P1–P13 | ...          | ...    |
| 6   | Pengendalian akses admin            | ...          | ...    |

**Catatan temuan dan perbaikan:**

- ...

**Status Pemeriksaan E.3:** [Sesuai / Perlu Perbaikan]

git add .
git commit -m "Mendokumentasikan pemeriksaan route dan navigasi P14"
git push

### F.1. Pengembangan View Dasbor Admin

View dasbor admin dikembangkan pada `application/views/admin/index.php`.

Perubahan meliputi:

- Menampilkan enam indikator utama dasbor.
- Menyediakan filter berdasarkan tanggal mulai dan tanggal selesai.
- Mempertahankan nilai periode yang dipilih pada formulir filter.
- Menampilkan informasi periode yang sedang digunakan.
- Menyajikan grafik Doughnut untuk memperlihatkan jumlah transaksi berdasarkan status sewa.
- Menampilkan keterangan status dan jumlah transaksi di samping grafik.
- Menggunakan Chart.js dari aset lokal AdminLTE 2.4.18.
- Menangani kondisi ketika data tidak tersedia.

Data indikator dan grafik diterima dari Controller. View bertanggung jawab menyajikan data tersebut dalam bentuk kartu indikator, formulir filter, dan grafik tanpa melakukan penghitungan ulang terhadap data dari basis data.

Setelah implementasi selesai, periksa kesesuaian tampilan, nilai indikator, filter periode, grafik, dan penanganan data kosong.

**Dokumentasikan hasil implementasi pada `pertemuan-14\README.md`:**

### F.1. Pengembangan View Dasbor Admin

View dasbor admin dikembangkan pada `application/views/admin/index.php`.

Hasil implementasi meliputi:

1. Enam indikator utama dasbor.
2. Filter periode berdasarkan tanggal mulai dan tanggal selesai.
3. Informasi periode yang dipilih.
4. Satu grafik Doughnut berdasarkan status transaksi.
5. Keterangan status dan jumlah transaksi.
6. Integrasi Chart.js menggunakan aset lokal AdminLTE 2.4.18.
7. Penanganan kondisi data kosong.

**Catatan temuan dan perbaikan:**

- ...

**Status Implementasi:** [Selesai / Perlu Perbaikan]

git add .
git commit -m "Mengimplementasikan view dasbor analitik P14"
git push

### F.2. Pengembangan View Laporan Transaksi

View laporan transaksi dibuat pada `application/views/admin/laporan_sewa.php`.

Perubahan meliputi:

- Menyediakan filter laporan berdasarkan tanggal mulai dan tanggal selesai.
- Menampilkan informasi periode laporan.
- Menampilkan rekapitulasi total pembayaran sewa berstatus valid.
- Menampilkan rekapitulasi total denda.
- Menyajikan kode sewa dan identitas penyewa.
- Menampilkan tanggal mulai, tanggal selesai, dan waktu pengambilan.
- Menampilkan jumlah kendaraan dan status transaksi.
- Menampilkan total pembayaran valid dan total denda untuk setiap transaksi.
- Menangani kondisi ketika laporan tidak memiliki data.

Data laporan diterima dari Controller dan disajikan dalam bentuk tabel. View bertanggung jawab menampilkan informasi sesuai hasil pengolahan Model tanpa melakukan penghitungan ulang terhadap data dari basis data.

Setelah implementasi selesai, periksa kesesuaian struktur tabel, informasi transaksi, nilai rekapitulasi, filter periode, dan penanganan data kosong.

**Dokumentasikan hasil implementasi pada `pertemuan-14\README.md`:**

### F.2. Pengembangan View Laporan Transaksi

View laporan transaksi dibuat pada `application/views/admin/laporan_sewa.php`.

Hasil implementasi meliputi:

1. Filter laporan berdasarkan tanggal mulai dan tanggal selesai.
2. Informasi periode laporan.
3. Rekapitulasi total pembayaran valid dan total denda.
4. Tabel rincian transaksi dan identitas penyewa.
5. Informasi periode sewa, kendaraan, dan status transaksi.
6. Total pembayaran valid dan total denda per transaksi.
7. Penanganan kondisi laporan tanpa data.

**Catatan temuan dan perbaikan:**

- ...

**Status Implementasi:** [Selesai / Perlu Perbaikan]

git add .
git commit -m "Menambahkan view laporan sewa P14"
git push

### F.3. Pengujian View Dasbor dan Laporan Sewa

| No. | Skenario                                        | Hasil Aktual | Status |
| --- | ----------------------------------------------- | ------------ | ------ |
| 1   | Menampilkan dasbor analitik                     | ...          | ...    |
| 2   | Filter periode dasbor                           | ...          | ...    |
| 3   | Menampilkan grafik transaksi berdasarkan status | ...          | ...    |
| 4   | Menampilkan halaman Laporan Sewa                | ...          | ...    |
| 5   | Filter periode laporan                          | ...          | ...    |
| 6   | Menampilkan ringkasan pembayaran dan denda      | ...          | ...    |
| 7   | Menampilkan tabel laporan transaksi             | ...          | ...    |
| 8   | Pengujian regresi menu dan fitur P1–P13         | ...          | ...    |

Catatan pengujian:

- Tanggal pengujian: ...
- Data uji: ...
- Temuan: ...
- Perbaikan: ...

git add .
git commit -m " Mendokumentasikan pengujian view P14"
git push

1. buat berkas application\models\Dasbor_model.php
2. modif application\controllers\Admin.php ==> untuk Controller Dasbor
3. buat berkas application\controllers\Laporan_controller.php ==> untuk Controller Laporan
4. modif application\config\routes.php ==> menambah route untuk dasbor dan laporan transaksi
5. modif application\views\templates\sidebar.php ==> menambah navigasi Laporan Transaksi
6. modif application\views\admin\index.php ==> awalnya kan tombol logout merah, diganti jadi dasbor analitik
7. buat berkas application\views\admin\laporan_sewa.php ==> tampilan dari laporan sewa
