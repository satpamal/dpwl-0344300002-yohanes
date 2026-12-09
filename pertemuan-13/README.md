# P13 - Denda Keterlambatan dan Riwayat Transaksi dengan MVC

## A. Dokumentasi Persiapan Baseline P12

### A.1. Workspace dan Artefak P12

Artefak P12 telah disalin ke workspace `dpwl-nim\` sebagai dasar pengembangan P13. Pengembangan dilakukan secara kumulatif dengan mempertahankan struktur aplikasi dan fitur dari pertemuan sebelumnya.

### A.2. Struktur Aplikasi dan Basis Data

Struktur aplikasi homemade MVC dan konfigurasi basis data MySQL telah diperiksa. Tabel yang digunakan dalam proses denda dan riwayat transaksi meliputi `t_sewa`, `t_pilih`, `t_mobil`, `t_bayar`, `t_penyewa`, `t_kembali`, dan `t_denda`.

Hasil pemeriksaan konfigurasi dan koneksi basis data:

- Status pemeriksaan: [isi sesuai hasil aktual].
- Temuan: [isi jika terdapat kendala].
- Perbaikan: [isi jika dilakukan].

### A.3. Pemeriksaan Fitur Pengembalian P12

Fitur pengembalian kendaraan P12 diperiksa melalui aplikasi. Pemeriksaan mencakup daftar transaksi, detail pengembalian, informasi penyewa dan kendaraan, pembayaran pelunasan, pencatatan waktu aktual, kondisi pengembalian, serta pencegahan pemrosesan pengembalian berulang.

Hasil pemeriksaan:

- Status pengujian: [isi sesuai hasil aktual].
- Temuan: [isi jika terdapat kendala].
- Perbaikan: [isi jika dilakukan].

Data pengembalian pada tabel `t_kembali` digunakan sebagai salah satu sumber data dalam pengembangan fitur denda P13.

### A.4. Pemeriksaan Relasi Data Transaksi, Pembayaran, dan Pengembalian

Relasi data transaksi, kendaraan, penyewa, pembayaran, pengembalian, dan denda telah diperiksa berdasarkan struktur basis data aplikasi.

Relasi yang digunakan:

- `t_sewa` dengan `t_pilih` berdasarkan `kode_sewa`.
- `t_pilih` dengan `t_mobil` berdasarkan `no_plat`.
- `t_bayar` dengan transaksi berdasarkan `kode_sewa`.
- `t_kembali` dengan pembayaran berdasarkan `kode_bayar`.
- `t_denda` dengan pengembalian berdasarkan `kode_kembali`.
- `t_sewa` dengan penyewa berdasarkan `user_plg`.

Hasil pemeriksaan:

- Status pemeriksaan: [isi sesuai hasil aktual].
- Temuan: [isi jika terdapat kendala].
- Perbaikan: [isi jika dilakukan].

git add .
git commit -m "Menyiapkan artefak P12 untuk baseline pengembangan P13"
git push

## B. Analisis Persyaratan Denda dan Riwayat Transaksi

P13 mengembangkan fitur pencatatan denda keterlambatan dan riwayat transaksi penyewa. Denda dapat dicatat apabila transaksi berstatus `lunas`, pembayaran pelunasan berstatus `valid`, pengembalian berstatus `terlambat`, dan data pengembalian belum memiliki pencatatan denda.

Penentuan kelayakan denda mengikuti status pengembalian yang ditetapkan admin. Selisih waktu antara waktu seharusnya dan waktu aktual pengembalian digunakan sebagai informasi pendukung. Total denda dihitung berdasarkan jumlah jam keterlambatan dikalikan tarif per jam, dengan tarif awal Rp50.000.

Pengelolaan denda menggunakan tabel `t_sewa`, `t_bayar`, `t_kembali`, dan `t_denda`. Informasi kendaraan dan penyewa diperoleh melalui tabel `t_pilih`, `t_mobil`, dan `t_penyewa`. Relasi denda dengan pengembalian menggunakan `kode_kembali`.

Setelah pencatatan denda berhasil, status transaksi berubah menjadi `selesai` dan seluruh kendaraan dalam transaksi berubah menjadi `tersedia`. Penyimpanan data denda dan perubahan status dilakukan secara konsisten menggunakan transaksi basis data.

Riwayat transaksi mengambil seluruh transaksi berdasarkan `user_plg` penyewa yang sedang login. Informasi yang disajikan meliputi status transaksi, kendaraan, pembayaran, proses operasional, pengembalian, dan denda apabila tersedia.

Implementasi direncanakan menggunakan pemisahan tanggung jawab MVC. Model mengelola pengambilan, validasi, perhitungan, dan penyimpanan data; Controller menangani permintaan, pengendalian akses, serta alur proses; sedangkan View menyajikan informasi denda dan riwayat transaksi.

git add .
git commit -m "Mendokumentasikan analisis kebutuhan denda dan riwayat transaksi P13"
git push

## C. Implementasi Model Denda dan Riwayat Transaksi

### C.1. Inisialisasi Koneksi Basis Data MySQLi

Berkas `application/models/Denda_model.php` dibuat sebagai Model Denda. Konstruktor mengambil koneksi MySQLi dari variabel global `$db`, memvalidasi ketersediaan koneksi, dan menyimpannya pada properti `$this->db`.

Model menggunakan koneksi yang telah disediakan aplikasi sehingga tidak membuat koneksi basis data baru pada setiap pemanggilan method.

git add .
git commit -m "Membuat Model Denda P13"
git push

### C.2. Mengambil Data Pengembalian dan Waktu Menggunakan MySQLi

Method `getDaftarDenda()` ditambahkan pada `Denda_model.php` untuk mengambil data pengembalian terlambat yang belum memiliki pencatatan denda.

Kueri menghubungkan tabel `t_sewa`, `t_penyewa`, `t_bayar`, `t_kembali`, dan `t_denda`. Pengambilan data menggunakan MySQLi prepared statement dan hasilnya dikembalikan dalam bentuk larik asosiatif.

Waktu seharusnya diperoleh dari `t_sewa.tgl_selesai` dan `t_sewa.wkt_ambil`, sedangkan waktu aktual diperoleh dari `t_kembali.tgl_wkt_blk`.

git add .
git commit -m "Menambahkan pengambilan data pengembalian pada Model Denda P13"
git push

### C.3. Menghitung Selisih Tanggal dan Waktu

Perhitungan selisih waktu dilakukan menggunakan fungsi `TIMESTAMP()` dan `TIMESTAMPDIFF()` pada MySQL.

Waktu seharusnya diperoleh dari tanggal selesai sewa dan waktu pengambilan kendaraan. Waktu aktual diperoleh dari waktu pengembalian pada tabel `t_kembali`.

Hasil perhitungan digunakan sebagai informasi pendukung bagi admin. Kelayakan pencatatan denda tetap ditentukan oleh status pengembalian `terlambat` yang telah dicatat pada P12.

git add .
git commit -m "Menambahkan perhitungan selisih waktu pengembalian P13"
git push

### C.4. Pengambilan Data Menggunakan JOIN dan Kueri Multi-Tabel

Pada tahap ini, `Denda_model.php` menggunakan `JOIN` untuk mengambil data yang diperlukan dalam pengelolaan denda. Method `getDaftarDenda()` menggabungkan tabel berikut:

- `t_sewa` sebagai sumber data transaksi.
- `t_penyewa` untuk mengambil identitas penyewa.
- `t_bayar` untuk mengambil data pembayaran pelunasan yang berstatus valid.
- `t_kembali` untuk mengambil data pengembalian yang berstatus terlambat.
- `t_denda` untuk memeriksa apakah pengembalian sudah memiliki catatan denda.

Relasi antartabel menggunakan kolom `user_plg`, `kode_sewa`, dan `kode_bayar`. Penggunaan `LEFT JOIN` pada tabel `t_denda` memungkinkan Model mengidentifikasi pengembalian yang belum memiliki catatan denda melalui kondisi `d.kode_denda IS NULL`.

Method `getDaftarDenda()` juga menggunakan subkueri `COUNT(*)` pada tabel `t_pilih` untuk memperoleh jumlah kendaraan dalam setiap transaksi berdasarkan `kode_sewa`.

**File:** `application/models/Denda_model.php`

**Method:** `getDaftarDenda()`

**Hasil implementasi:** Model dapat mengambil daftar transaksi berstatus `lunas` yang memiliki pembayaran pelunasan valid dan pengembalian berstatus `terlambat`, tetapi belum tercatat pada tabel `t_denda`.

git add .
git commit -m "Mengimplementasikan kueri multi-tabel untuk daftar denda P13"
git push
