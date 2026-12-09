# P13 - Denda/Biaya Keterlambatan dan Riwayat Transaksi dengan MVC

## A. Persiapan Baseline P12

### A.1. Menyalin Artefak P12 sebagai Baseline P13

Source code final P12 digunakan sebagai baseline pengembangan P13. Seluruh berkas aplikasi disalin dari artefak P12 ke direktori pertemuan-13 tanpa mengubah implementasi yang telah diselesaikan pada P12.

### A.2. Menyiapkan Workspace P13

Seluruh isi direktori pertemuan-13 disalin ke workspace dpwl-nim sebagai dasar pengembangan aplikasi secara kumulatif.

Pengembangan P13 mempertahankan fitur P12 dan menambahkan kebutuhan denda/biaya keterlambatan serta riwayat transaksi sesuai RPS DPWL P13.

### A.3. Status Baseline

Source code final P12 telah disalin ke direktori `pertemuan-13` sebagai baseline pengembangan P13. Seluruh struktur folder dan daftar berkas pada direktori arsip dan workspace `dpwl-nim` telah diperiksa dan dinyatakan sama.

Perbedaan isi berkas `README.md` merupakan perubahan dokumentasi yang dilakukan untuk mencatat tahapan pengembangan P13. Tidak terdapat perubahan implementasi source code aplikasi pada tahap persiapan baseline.

- Sumber baseline: Source code final P12.
- Direktori arsip: `dpwl-nim-nama\pertemuan-13\`.
- Workspace pengembangan: `dpwl-nim\`.
- Pemeriksaan struktur folder: Sesuai.
- Pemeriksaan daftar berkas: Sesuai.
- Perbedaan dokumentasi: `README.md`, sesuai tahapan pekerjaan.
- Perubahan source code aplikasi: Belum dilakukan.
- Status pengujian regresi: Belum dilakukan.

git add .
git commit -m "Menyiapkan baseline P12 untuk pengembangan P13"
git push

## B. Implementasi Model Denda

### B.1. Membuat Model Denda

**File:** `application/models/Denda_model.php`

Model Denda dibuat untuk menangani pengambilan data pengembalian terlambat, pengambilan detail transaksi, perhitungan selisih waktu pengembalian, serta pencatatan denda berdasarkan keputusan admin.

Implementasi menggunakan MySQLi prepared statement dan mempertahankan struktur tabel `t_denda` yang telah tersedia sejak P12.

### B.2. Method Model

Model Denda menyediakan method:

- `getDaftarDenda()` untuk mengambil pengembalian terlambat yang belum memiliki record denda.
- `getDetailDenda()` untuk mengambil detail pengembalian dan transaksi.
- `getDaftarKendaraan()` untuk mengambil kendaraan dalam transaksi.
- `buatKodeDenda()` untuk membuat kode denda dengan format `FINE/YYYYMMDD/N`.
- `prosesDenda()` untuk memvalidasi dan menyimpan keputusan akhir admin.

Perhitungan selisih waktu dilakukan menggunakan fungsi `TIMESTAMPDIFF()` MySQL. Hasil perhitungan digunakan sebagai informasi pendukung keputusan admin, sedangkan jumlah jam dan tarif yang disimpan mengikuti nilai akhir yang ditetapkan admin.

### B.3. Validasi dan Pencegahan Duplikasi

Pencatatan denda menggunakan transaksi database dan MySQL named lock untuk mengendalikan pembuatan nomor urut harian. Model juga memeriksa agar satu pengembalian tidak dicatat kembali sebagai denda.

Nomor urut kode denda dimulai dari 1 dan dibatasi maksimal 9 pada tanggal penerbitan yang sama.

git add .
git commit -m "Menambahkan Model Denda P13"
git push

### B.4. Verifikasi

Hasil pemeriksaan dan pengujian Model Denda adalah sebagai berikut:

- Pemeriksaan sintaks PHP: Berhasil, tidak ditemukan kesalahan sintaks pada `application/models/Denda_model.php`.
- Pemeriksaan integrasi database: Berhasil, Model dapat mengambil data melalui koneksi MySQLi.
- Pengujian pengambilan daftar denda: Berhasil, Model menampilkan pengembalian terlambat yang belum memiliki pencatatan denda.
- Pengujian pengambilan detail denda: Berhasil, Model menampilkan informasi transaksi, penyewa, dan seluruh kendaraan dalam transaksi.
- Pengujian perhitungan dan penyimpanan denda: Berhasil, data denda tersimpan dengan kode `FINE/20261209/1`, jumlah keterlambatan 1 jam, tarif Rp50.000 per jam, dan total denda Rp50.000.
- Pengujian pembentukan kode denda: Berhasil, kode mengikuti format `FINE/YYYYMMDD/N`.
- Pengujian pencegahan duplikasi: Berhasil, pencatatan denda kedua untuk kode pengembalian yang sama ditolak.
- Pengujian validasi jumlah jam: Berhasil, nilai negatif dan nilai melebihi batas 127 ditolak.
- Pengujian validasi tarif: Berhasil, nilai negatif dan nilai melebihi batas 8.388.607 ditolak.
- Pemeriksaan konsistensi data: Berhasil, setelah pengujian hanya terdapat satu record denda untuk `RET/20261209/01`, dengan jumlah jam 1 dan tarif Rp50.000.
- Pemeriksaan ulang sintaks PHP setelah pengujian: Berhasil, tidak ditemukan kesalahan sintaks.

**Status implementasi:** Model Denda telah selesai diimplementasikan, diperiksa, dan diuji secara fungsional. Pengembangan dilanjutkan ke implementasi Controller Denda.

git add .
git commit -m "Mendokumentasikan hasil pengujian Model Denda P13"
git push

### B.5. Implementasi Model Riwayat Transaksi

File: application/models/Transaksi_model.php

Menambahkan method getRiwayatTransaksi($userPlg) untuk mengambil seluruh transaksi berdasarkan identitas penyewa yang sedang login. Data transaksi diambil dari t_sewa, sedangkan rincian kendaraan, pembayaran, pengembalian, dan denda diambil melalui query terpisah.

Pemisahan query relasi digunakan agar satu transaksi tidak menghasilkan baris berulang ketika memiliki beberapa kendaraan atau pembayaran. Seluruh query menggunakan MySQLi prepared statement. Total denda dihitung dari telat_jam × tarif_per_jam, mengikuti nilai yang ditetapkan admin.

### B.6. Implementasi Controller dan Routing

File: application/controllers/Penyewa_controller.php

Menambahkan method riwayatTransaksi() untuk memeriksa sesi penyewa, membatasi akses menggunakan metode GET, memanggil Model Riwayat Transaksi, dan meneruskan hasilnya ke View. Pengguna yang belum login diarahkan ke halaman login penyewa.

File: application/config/routes.php

Menambahkan route:
$route['penyewa/riwayat-transaksi'] = 'Penyewa_controller/riwayatTransaksi';

### B.7. Implementasi View dan Navigasi

File: application/views/penyewa/riwayat_transaksi.php

View menampilkan seluruh transaksi milik penyewa yang sedang login, meliputi status transaksi, periode sewa, kendaraan, pembayaran DP/pelunasan, pengembalian, dan denda apabila tersedia. Rincian proses ditampilkan melalui panel yang dapat dibuka dan ditutup.

File: application/views/katalog/navbar.php

Menambahkan menu Riwayat Transaksi yang hanya ditampilkan ketika penyewa telah login.

### B.8. Pengujian dan Verifikasi

Lakukan pengujian berikut setelah seluruh berkas diterapkan pada workspace:

1. Pemeriksaan sintaks PHP pada seluruh berkas yang ditambahkan atau diubah.
2. Akses route penyewa/riwayat-transaksi tanpa login; sistem harus mengarahkan pengguna ke halaman login penyewa.
3. Login sebagai penyewa yang memiliki transaksi; sistem hanya menampilkan transaksi dengan user_plg sesuai sesi login.
4. Login sebagai penyewa tanpa transaksi; sistem menampilkan informasi bahwa belum terdapat transaksi.
5. Periksa transaksi dengan status keranjang, diajukan, disetujui, aktif, lunas, selesai, ditolak, dan batal.
6. Periksa rincian kendaraan dan nominal subtotal berdasarkan hrg_sewa × n_hari.
7. Periksa pembayaran DP dan pelunasan beserta nominal dan status masing-masing.
8. Periksa data pengembalian dan denda pada transaksi yang telah memiliki data tersebut.
9. Pastikan satu transaksi hanya tampil satu kali meskipun memiliki beberapa kendaraan atau pembayaran.
10. Uji bahwa transaksi milik penyewa lain tidak dapat ditampilkan dengan mengubah parameter URL atau identitas request.
    Status pengujian: Pemeriksaan sintaks PHP pada berkas implementasi telah dilakukan. Pengujian integrasi melalui browser dan verifikasi hasil query pada database belum dilakukan pada tahap penyusunan kode ini. Hasil aktual harus dicatat setelah pengujian di workspace.

admin:

1. membuat application/models/Denda_model.php
2. membuat application/controllers/Denda_controller.php
3. membuat application/views/admin/denda.php
4. membuat application/views/admin/denda_detail.php
5. membuat application\views\admin\denda_cetak.php
6. menambah routing application\config\routes.php
7. menambah menu di application/views/templates/sidebar.php
8. modifikasi application\config\config.php dengan date_default_timezone_set('Asia/Jakarta');

untuk penyewa:

1. modifikasi application/models/Transaksi_model.php: Menambahkan method getRiwayatTransaksi() untuk mengambil transaksi beserta kendaraan, pembayaran, pengembalian, dan denda.
2. modifikasi application/controllers/Penyewa_controller.php: Menambahkan method riwayatTransaksi() untuk memeriksa sesi penyewa dan menampilkan riwayat.
3. modifikasi application/config/routes.php: Menambahkan route penyewa/riwayat-transaksi.
4. modifikasi application/views/katalog/navbar.php: Menambahkan menu Riwayat Transaksi untuk penyewa yang sudah login.
5. membuat application/views/penyewa/riwayat_transaksi.php: View daftar transaksi beserta rincian kendaraan, pembayaran, pengembalian, dan denda.
