# P12 – Penyelesaian atau Pengembalian Objek Transaksi dengan MVC

## A. Persiapan Baseline P11

### A.1. Menggunakan Artefak Final P11

Source code P11 menggunakan berkas `kode final pertemuan-11.zip` yang telah disalin ke workspace `dpwl-nim`.

Pengembangan P12 melanjutkan aplikasi P11 secara kumulatif dengan mempertahankan fitur dan struktur aplikasi sebelumnya.

Status: selesai disalin.

### A.2. Verifikasi Baseline P11 pada Workspace P12

Setelah artefak P11 disalin ke workspace `dpwl-nim`, dilakukan pemeriksaan terhadap konfigurasi aplikasi, struktur direktori, koneksi basis data, dan fungsi aplikasi.

**Konfigurasi aplikasi:**

- Base URL: `http://localhost/dpwl-nim/`
- Nama database: db_dpwl_nama123.

**Hasil pemeriksaan:**

- Struktur direktori aplikasi: aman.
- Konfigurasi aplikasi: aman.
- Koneksi basis data: aman.
- Halaman utama: aman.
- Login admin: aman.
- Menu Serah Terima: aman.
- Detail transaksi: aman.
- Fitur P10: aman.
- Fitur P11: aman.

**Catatan kendala:**

tidak ditemukan kendala berdasarkan pemeriksaan aktual.

**Status baseline:**

Siap digunakan

## B. Analisis Kebutuhan P12

### B.1. Ruang Lingkup Berdasarkan RPS

P12 mengembangkan proses penyelesaian atau pengembalian objek transaksi menggunakan arsitektur MVC.

Implementasi mencakup pengambilan data transaksi aktif, integrasi data transaksi dan objek, validasi persyaratan, pencatatan waktu dan kondisi aktual, penyimpanan data pengembalian, serta pemutakhiran status transaksi dan objek secara konsisten.

Implementasi menggunakan PHP 8.4, MySQLi, dan prepared statement.

### B.2. Pemeriksaan Struktur Database P11

Pemeriksaan dilakukan terhadap berkas `db_dpwl_nama123.sql`.

Tabel yang relevan:

- `t_sewa`
- `t_pilih`
- `t_mobil`
- `t_penyewa`

Hasil pemeriksaan:

- Status transaksi `aktif` dan `selesai` sudah tersedia.
- Status kendaraan `tersedia`, `disewa`, dan `tidaktersedia` sudah tersedia.
- Kolom `wkt_ambil` digunakan untuk mencatat waktu aktual pengambilan.
- Belum ditemukan kolom khusus untuk waktu aktual pengembalian.
- Belum ditemukan kolom khusus untuk kondisi aktual kendaraan saat pengembalian.

### B.3. Aturan Bisnis Penyelesaian atau Pengembalian

1. Penyelesaian atau pengembalian hanya dapat diproses setelah pembayaran transaksi dilunasi.
2. Jika penyewa baru membayar DP, admin harus memproses pelunasan terlebih dahulu melalui mekanisme pembayaran P10.
3. Data pengembalian disimpan pada tabel `t_kembali`.
4. Kolom `tgl_wkt_blk` mencatat tanggal dan waktu aktual pengembalian.
5. Kolom `stts_blk` mencatat status pengembalian: normal, terlambat, atau rusak.
6. Kolom `ket_blk` mencatat kondisi aktual kendaraan, penyewa, dan informasi lain yang diperlukan sebagai pertimbangan admin.
7. Kolom `kode_bayar` mengacu pada pembayaran pelunasan.
8. Setelah pengembalian berhasil dicatat, status transaksi pada `t_sewa` berubah dari `aktif` menjadi `selesai`.
9. Kendaraan yang dikembalikan dalam kondisi normal atau terlambat berubah menjadi `tersedia`.
10. Kendaraan yang dikembalikan dalam kondisi rusak berubah menjadi `tidaktersedia`.
11. Penyelesaian sengketa atau penanganan kerusakan dilakukan di luar sistem.

### B.4. Batasan P12

Implementasi P12 hanya menyimpan data penyelesaian atau pengembalian sampai tabel `t_kembali`.

Tabel `t_denda` tidak diisi pada P12. Perhitungan dan pencatatan denda akibat keterlambatan dikembangkan pada P13.

Denda akibat kerusakan kendaraan tidak termasuk dalam fungsi tabel `t_denda`.

### B.5. Kebijakan Status Kendaraan pada Pengembalian

Pencatatan pengembalian dilakukan pada tingkat transaksi menggunakan tabel `t_kembali`. Pada desain basis data DPWL, belum tersedia tabel detail pengembalian untuk mencatat kondisi setiap kendaraan secara terpisah.

Oleh karena itu, apabila salah satu kendaraan dalam satu transaksi mengalami kerusakan, seluruh kendaraan yang tercatat pada `kode_sewa` tersebut sementara diubah menjadi `tidaktersedia`.

Admin dapat memeriksa kendaraan secara individual dan mengubah status kendaraan yang tidak bermasalah menjadi `tersedia` melalui fitur Manajemen Kendaraan.

**Catatan desain:**

Pada aplikasi penyewaan kendaraan dengan beberapa objek dalam satu transaksi, pencatatan kondisi pengembalian idealnya dilakukan per kendaraan. Hal ini memungkinkan sistem menentukan status ketersediaan masing-masing kendaraan secara independen.

Namun, implementasi P12 tetap mempertahankan desain awal basis data DPWL dan tidak menambahkan tabel detail pengembalian.

### B.6. Perubahan Struktur Database

Kolom `t_kembali.stts_blk` pada baseline P11 hanya menyediakan nilai `normal` dan `terlambat`.

Pada P12, nilai `rusak` ditambahkan untuk mengakomodasi pengembalian kendaraan yang mengalami kerusakan dan memerlukan penanganan di luar sistem.

Perubahan dilakukan menggunakan perintah ALTER TABLE.

Perhitungan denda keterlambatan dan pengelolaan sengketa kerusakan tidak termasuk implementasi P12.

### B.7. Perubahan Struktur Database

Pada P12 dilakukan perubahan struktur tabel `t_kembali` untuk menambahkan kondisi pengembalian `rusak`.

Perubahan dilakukan menggunakan perintah:

```sql
ALTER TABLE t_kembali
MODIFY stts_blk
ENUM('normal', 'terlambat', 'rusak')
NOT NULL DEFAULT 'normal';
```

Alasan perubahan:

- Struktur P11 hanya menyediakan status `normal` dan `terlambat`.
- P12 membutuhkan status `rusak` untuk mencatat kendaraan yang mengalami kerusakan saat dikembalikan.
- Status pengembalian `rusak` menyebabkan seluruh kendaraan dalam transaksi sementara menjadi `tidaktersedia`.
- Admin dapat memperbarui status kendaraan yang tidak bermasalah melalui Manajemen Kendaraan.

Perubahan ini tidak menambahkan tabel baru dan mempertahankan struktur database sebelumnya.

### B.8. Format Kode Pengembalian

Kode pengembalian menggunakan format:

`RET/YYYYMMDD/NN`

Contoh:

`RET/20260706/01`

Keterangan:

- RET: identitas pengembalian.
- YYYYMMDD: tanggal pencatatan pengembalian.
- NN: nomor urut pengembalian pada tanggal tersebut.

Nomor urut dimulai dari 01 setiap hari dan dibatasi sampai 99.

Pembuatan kode dilakukan pada Model dengan mengadaptasi mekanisme penomoran kode pembayaran P10, termasuk penggunaan named lock untuk mencegah duplikasi nomor urut akibat pemrosesan bersamaan.

### B.9. Batasan Pengembangan Database

P12 mempertahankan tabel transaksi, pembayaran, kendaraan, dan pengembalian yang sudah tersedia pada baseline P11.

Tidak dibuat tabel `t_kembali_detail` maupun perubahan pada tabel `t_denda`.

Perhitungan dan pencatatan denda keterlambatan dikembangkan pada P13.

1. membuat application/models/Pengembalian_model.php
2. membuat application/controllers/Pengembalian_controller.php
3. ubah application\config\routes.php
4. ubah application/views/templates/sidebar.php untuk menambahkan menu
5. Membuat application/views/admin/pengembalian.php
6. Membuat application/views/admin/pengembalian_detail.php
