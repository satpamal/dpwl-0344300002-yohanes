
<?php

require_once __DIR__ . '/application/config/database.php';
require_once __DIR__ . '/application/models/Denda_model.php';

try {
  $model = new Denda_model();

  echo "=== PENGUJIAN MODEL DENDA ===\n\n";

  $daftar = $model->getDaftarDenda();

  echo "Jumlah data: " . count($daftar) . "\n\n";

  if (empty($daftar)) {
    echo "Tidak ditemukan pengembalian terlambat yang belum memiliki denda.\n";
  } else {
    foreach ($daftar as $i => $data) {
      echo "Data ke-" . ($i + 1) . "\n";
      echo "Kode transaksi       : " . $data['kode_sewa'] . "\n";
      echo "Nama penyewa         : " . $data['nm_lngkp'] . "\n";
      echo "Kode pengembalian    : " . $data['kode_kembali'] . "\n";
      echo "Waktu rencana        : "
        . $data['tgl_selesai'] . ' ' . $data['wkt_ambil'] . "\n";
      echo "Waktu aktual         : " . $data['tgl_wkt_blk'] . "\n";
      echo "Status pengembalian  : " . $data['stts_blk'] . "\n";
      echo "Keterlambatan        : "
        . $data['keterlambatan_detik'] . " detik\n";
      echo "Jumlah kendaraan     : " . $data['jumlah_kendaraan'] . "\n";
      echo "----------------------------------\n";
    }
  }

  echo "\n=== PENGUJIAN DETAIL DENDA ===\n\n";

  $detail = $model->getDetailDenda('RET/20261209/01');

  if ($detail === null) {
    echo "Detail pengembalian tidak ditemukan.\n";
  } else {
    echo "Kode transaksi      : " . $detail['kode_sewa'] . "\n";
    echo "Nama penyewa        : " . $detail['nm_lngkp'] . "\n";
    echo "Kode pengembalian   : " . $detail['kode_kembali'] . "\n";
    echo "Waktu pengembalian  : " . $detail['tgl_wkt_blk'] . "\n";
    echo "Keterlambatan       : " . $detail['keterlambatan_detik'] . " detik\n";

    echo "\nDaftar kendaraan:\n";

    foreach ($detail['daftar_kendaraan'] as $i => $mobil) {
      echo ($i + 1) . ". "
        . $mobil['nm_mobil']
        . " (" . $mobil['no_plat'] . ")\n";
    }

    echo "\nJumlah kendaraan: "
      . count($detail['daftar_kendaraan']) . "\n";
  }


  echo "\n=== PENGUJIAN PROSES DENDA ===\n\n";

  try {
    $kodeDenda = $model->prosesDenda(
      'RET/20261209/01',
      1,
      50000
    );

    echo "Denda berhasil disimpan.\n";
    echo "Kode denda       : " . $kodeDenda . "\n";
    echo "Kode pengembalian: RET/20261209/01\n";
    echo "Jumlah jam       : 1\n";
    echo "Tarif per jam    : Rp50.000\n";
    echo "Total denda      : Rp50.000\n";
  } catch (Throwable $e) {
    echo "Penyimpanan denda gagal.\n";
    echo "Pesan: " . $e->getMessage() . "\n";
  }
} catch (Throwable $e) {
  echo "PENGUJIAN GAGAL\n";
  echo "Pesan: " . $e->getMessage() . "\n";
}
