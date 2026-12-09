<?php

class Denda_model
{
  private mysqli $db;

  public function __construct()
  {
    global $db;

    if (!$db instanceof mysqli) {
      throw new RuntimeException(
        'Koneksi basis data tidak tersedia.'
      );
    }

    $this->db = $db;
  }

  /**
   * Mengambil pengembalian terlambat yang belum memiliki denda.
   * Status terlambat ditentukan oleh admin.
   * Selisih waktu hanya menjadi informasi pendukung.
   *
   * Relasi: t_sewa -> t_bayar -> t_kembali -> t_denda.
   */
  public function getDaftarDenda(): array
  {
    $sql = "SELECT
      s.kode_sewa,
      s.tgl_mulai,
      s.tgl_selesai,
      s.wkt_ambil,
      s.status_sewa,
      p.user_plg,
      p.nm_lngkp,
      p.no_hp,
      b.kode_bayar,
      b.tgl_wkt_byr,
      b.nominal AS nominal_pelunasan,
      k.kode_kembali,
      k.tgl_wkt_blk,
      k.stts_blk,
      k.ket_blk,
      TIMESTAMPDIFF(
        SECOND,
        TIMESTAMP(s.tgl_selesai, s.wkt_ambil),
        k.tgl_wkt_blk
      ) AS keterlambatan_detik,
      (
        SELECT COUNT(*)
        FROM t_pilih tp
        WHERE tp.kode_sewa = s.kode_sewa
      ) AS jumlah_kendaraan
    FROM t_sewa s
    INNER JOIN t_penyewa p
      ON p.user_plg = s.user_plg
    INNER JOIN t_bayar b
      ON b.kode_sewa = s.kode_sewa
      AND b.jns_byr = 'pelunasan'
      AND b.sttus_byr = 'valid'
    INNER JOIN t_kembali k
      ON k.kode_bayar = b.kode_bayar
      AND k.stts_blk = 'terlambat'
    LEFT JOIN t_denda d
      ON d.kode_kembali = k.kode_kembali
    WHERE s.status_sewa = 'lunas'
      AND d.kode_denda IS NULL
    ORDER BY k.tgl_wkt_blk ASC, k.kode_kembali ASC";

    $stmt = $this->db->prepare($sql);

    if (!$stmt) {
      throw new RuntimeException(
        'Query daftar denda gagal disiapkan.'
      );
    }

    if (!$stmt->execute()) {
      $stmt->close();

      throw new RuntimeException(
        'Daftar pengembalian terlambat gagal diambil.'
      );
    }

    $daftar = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    return $daftar;
  }
}
