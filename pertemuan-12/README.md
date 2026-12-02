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

### B.3. Batasan Pengembangan P12

Implementasi dibatasi pada proses penyelesaian atau pengembalian objek transaksi.

Perhitungan keterlambatan, denda atau biaya keterlambatan, serta fitur riwayat transaksi ditempatkan pada P13 dan tidak diimplementasikan pada P12.

### B.4. Aturan Bisnis yang Memerlukan Konfirmasi

Pemetaan kondisi aktual kendaraan terhadap perubahan `status_unit` masih menunggu penetapan aturan bisnis.
