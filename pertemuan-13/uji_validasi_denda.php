
<?php

require_once __DIR__ . '/application/config/database.php';
require_once __DIR__ . '/application/models/Denda_model.php';

$model = new Denda_model();

$pengujian = [
  [
    'nama' => 'Jumlah jam negatif',
    'kode_kembali' => 'RET/20261209/01',
    'jam' => -1,
    'tarif' => 50000
  ],
  [
    'nama' => 'Jumlah jam melebihi batas',
    'kode_kembali' => 'RET/20261209/01',
    'jam' => 128,
    'tarif' => 50000
  ],
  [
    'nama' => 'Tarif negatif',
    'kode_kembali' => 'RET/20261209/01',
    'jam' => 1,
    'tarif' => -1
  ],
  [
    'nama' => 'Tarif melebihi batas',
    'kode_kembali' => 'RET/20261209/01',
    'jam' => 1,
    'tarif' => 8388608
  ]
];

echo "=== PENGUJIAN VALIDASI INPUT DENDA ===\n\n";

foreach ($pengujian as $uji) {
  echo $uji['nama'] . ": ";

  try {
    $model->prosesDenda(
      $uji['kode_kembali'],
      $uji['jam'],
      $uji['tarif']
    );

    echo "GAGAL - Input tidak valid diterima.\n";
  } catch (InvalidArgumentException $e) {
    echo "LULUS - " . $e->getMessage() . "\n";
  } catch (Throwable $e) {
    echo "GAGAL - Jenis kesalahan tidak sesuai: "
      . $e->getMessage() . "\n";
  }
}
