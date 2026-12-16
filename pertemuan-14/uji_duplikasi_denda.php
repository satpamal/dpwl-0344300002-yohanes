
<?php

require_once __DIR__ . '/application/config/database.php';
require_once __DIR__ . '/application/models/Denda_model.php';

try {
  $model = new Denda_model();

  echo "=== PENGUJIAN PENCEGAHAN DUPLIKASI DENDA ===\n\n";

  $model->prosesDenda(
    'RET/20261209/01',
    2,
    50000
  );

  echo "PENGUJIAN GAGAL: Denda kedua berhasil disimpan.\n";
} catch (DomainException $e) {
  echo "PENGUJIAN BERHASIL: Duplikasi ditolak.\n";
  echo "Pesan: " . $e->getMessage() . "\n";
} catch (Throwable $e) {
  echo "PENGUJIAN GAGAL: Terjadi kesalahan lain.\n";
  echo "Pesan: " . $e->getMessage() . "\n";
}
