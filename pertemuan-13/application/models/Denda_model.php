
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
          AND TIMESTAMPDIFF(
              SECOND,
              TIMESTAMP(s.tgl_selesai, s.wkt_ambil),
              k.tgl_wkt_blk
          ) > 0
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

  /**
   * Mengambil detail pengembalian terlambat yang belum memiliki denda.
   */
  public function getDetailDenda(string $kodeKembali): ?array
  {
    $kodeKembali = trim($kodeKembali);

    if ($kodeKembali === '') {
      throw new InvalidArgumentException(
        'Kode pengembalian wajib diisi.'
      );
    }

    $sql = "SELECT
          s.kode_sewa,
          s.tgl_mulai,
          s.tgl_selesai,
          s.wkt_ambil,
          s.status_sewa,
          p.user_plg,
          p.nm_lngkp,
          p.nik,
          p.no_hp,
          p.almt_lngkp,
          b.kode_bayar,
          b.tgl_wkt_byr,
          b.nominal AS nominal_pelunasan,
          b.mtode_byr,
          b.sttus_byr,
          k.kode_kembali,
          k.tgl_wkt_blk,
          k.stts_blk,
          k.ket_blk,
          TIMESTAMPDIFF(
            SECOND,
            TIMESTAMP(s.tgl_selesai, s.wkt_ambil),
            k.tgl_wkt_blk
          ) AS keterlambatan_detik
        FROM t_kembali k
        INNER JOIN t_bayar b
          ON b.kode_bayar = k.kode_bayar
          AND b.jns_byr = 'pelunasan'
          AND b.sttus_byr = 'valid'
        INNER JOIN t_sewa s
          ON s.kode_sewa = b.kode_sewa
        INNER JOIN t_penyewa p
          ON p.user_plg = s.user_plg
        LEFT JOIN t_denda d
          ON d.kode_kembali = k.kode_kembali
        WHERE k.kode_kembali = ?
          AND k.stts_blk = 'terlambat'
          AND s.status_sewa = 'lunas'
          AND d.kode_denda IS NULL
          AND TIMESTAMPDIFF(
              SECOND,
              TIMESTAMP(s.tgl_selesai, s.wkt_ambil),
              k.tgl_wkt_blk
          ) > 0
        LIMIT 1";

    $stmt = $this->db->prepare($sql);

    if (!$stmt) {
      throw new RuntimeException(
        'Query detail denda gagal disiapkan.'
      );
    }

    $stmt->bind_param('s', $kodeKembali);

    if (!$stmt->execute()) {
      $stmt->close();

      throw new RuntimeException(
        'Detail pengembalian terlambat gagal diambil.'
      );
    }

    $detail = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($detail === null) {
      return null;
    }

    $detail['daftar_kendaraan'] = $this->getDaftarKendaraan(
      (string) $detail['kode_sewa']
    );

    return $detail;
  }

  /**
   * Mengambil kendaraan dalam transaksi yang dikembalikan.
   */
  private function getDaftarKendaraan(string $kodeSewa): array
  {
    $sql = "SELECT
          m.no_plat,
          m.nm_mobil,
          m.status_unit,
          p.hrg_sewa,
          p.n_hari
        FROM t_pilih p
        INNER JOIN t_mobil m
          ON m.no_plat = p.no_plat
        WHERE p.kode_sewa = ?
        ORDER BY m.nm_mobil ASC, m.no_plat ASC";

    $stmt = $this->db->prepare($sql);

    if (!$stmt) {
      throw new RuntimeException(
        'Query kendaraan untuk detail denda gagal disiapkan.'
      );
    }

    $stmt->bind_param('s', $kodeSewa);

    if (!$stmt->execute()) {
      $stmt->close();

      throw new RuntimeException(
        'Daftar kendaraan untuk detail denda gagal diambil.'
      );
    }

    $daftar = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    return $daftar;
  }

  /**
   * Membuat kode denda FINE/YYYYMMDD/N.
   * Pemanggil harus memegang named lock denda harian.
   */
  private function buatKodeDenda(string $tanggalKode): string
  {
    $pola = 'FINE/' . $tanggalKode . '/%';

    $stmt = $this->db->prepare(
      "SELECT kode_denda
       FROM t_denda
       WHERE kode_denda LIKE ?
       ORDER BY kode_denda DESC
       LIMIT 1"
    );

    if (!$stmt) {
      throw new RuntimeException(
        'Pembuatan kode denda gagal disiapkan.'
      );
    }

    $stmt->bind_param('s', $pola);

    if (!$stmt->execute()) {
      $stmt->close();

      throw new RuntimeException(
        'Pembuatan kode denda gagal dijalankan.'
      );
    }

    $terakhir = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    $nomorBerikutnya = 1;

    if ($terakhir !== null) {
      $bagianKode = explode(
        '/',
        (string) $terakhir['kode_denda']
      );

      $nomorBerikutnya = ((int) end($bagianKode)) + 1;
    }

    if ($nomorBerikutnya > 9) {
      throw new RuntimeException(
        'Nomor denda harian telah mencapai batas 9.'
      );
    }

    return sprintf(
      'FINE/%s/%d',
      $tanggalKode,
      $nomorBerikutnya
    );
  }

  /**
   * Menyimpan keputusan akhir admin ke tabel t_denda.
   * Nilai yang disimpan adalah jam dan tarif yang dikirim admin,
   * bukan hasil perhitungan otomatis sistem.
   */
  public function prosesDenda(
    string $kodeKembali,
    int $telatJam,
    int $tarifPerJam
  ): string {
    $kodeKembali = trim($kodeKembali);

    if ($kodeKembali === '') {
      throw new InvalidArgumentException(
        'Kode pengembalian wajib diisi.'
      );
    }

    // Batas mengikuti tipe kolom signed TINYINT dan MEDIUMINT pada SQL P12.
    if ($telatJam < 0 || $telatJam > 127) {
      throw new InvalidArgumentException(
        'Jumlah jam denda harus berada pada rentang 0 sampai 127.'
      );
    }

    if ($tarifPerJam < 0 || $tarifPerJam > 8388607) {
      throw new InvalidArgumentException(
        'Tarif denda harus berada pada rentang 0 sampai 8.388.607.'
      );
    }

    $namaKunci = 'dpwl_fine_code_sequence';
    $kunciDiperoleh = false;
    $transaksiDimulai = false;

    try {
      // Satu named lock mengamankan nomor kode dan pemeriksaan duplikasi.
      $stmt = $this->db->prepare(
        'SELECT GET_LOCK(?, 10) AS lock_status'
      );

      if (!$stmt) {
        throw new RuntimeException(
          'Penguncian kode denda gagal disiapkan.'
        );
      }

      $stmt->bind_param('s', $namaKunci);

      if (!$stmt->execute()) {
        $stmt->close();

        throw new RuntimeException(
          'Penguncian kode denda gagal dijalankan.'
        );
      }

      $hasilLock = $stmt->get_result()->fetch_assoc();
      $stmt->close();

      if ((int) ($hasilLock['lock_status'] ?? 0) !== 1) {
        throw new RuntimeException(
          'Sistem gagal memperoleh penguncian kode denda.'
        );
      }

      $kunciDiperoleh = true;

      $this->db->begin_transaction();
      $transaksiDimulai = true;

      // Kunci dan validasi record pengembalian beserta transaksi sumbernya.
      $stmt = $this->db->prepare(
        "SELECT
          k.kode_kembali,
          k.stts_blk,
          k.tgl_wkt_blk,
          b.kode_bayar,
          b.kode_sewa,
          s.tgl_selesai,
          s.wkt_ambil,
          s.status_sewa,
          TIMESTAMPDIFF(
            SECOND,
            TIMESTAMP(s.tgl_selesai, s.wkt_ambil),
            k.tgl_wkt_blk
          ) AS keterlambatan_detik
        FROM t_kembali k
        INNER JOIN t_bayar b
          ON b.kode_bayar = k.kode_bayar
          AND b.jns_byr = 'pelunasan'
          AND b.sttus_byr = 'valid'
        INNER JOIN t_sewa s
          ON s.kode_sewa = b.kode_sewa
        WHERE k.kode_kembali = ?
        FOR UPDATE"
      );

      if (!$stmt) {
        throw new RuntimeException(
          'Pemeriksaan pengembalian untuk denda gagal disiapkan.'
        );
      }

      $stmt->bind_param('s', $kodeKembali);

      if (!$stmt->execute()) {
        $stmt->close();

        throw new RuntimeException(
          'Pemeriksaan pengembalian untuk denda gagal dijalankan.'
        );
      }

      $pengembalian = $stmt->get_result()->fetch_assoc();
      $stmt->close();

      if ($pengembalian === null) {
        throw new DomainException(
          'Data pengembalian atau pembayaran pelunasan valid tidak ditemukan.'
        );
      }

      if ($pengembalian['stts_blk'] !== 'terlambat') {
        throw new DomainException(
          'Denda hanya dapat dicatat untuk pengembalian berstatus terlambat.'
        );
      }

      if ($pengembalian['status_sewa'] !== 'lunas') {
        throw new DomainException(
          'Transaksi tidak lagi berstatus lunas sehingga denda tidak dapat dicatat.'
        );
      }

      // Selisih dihitung oleh MySQL agar konsisten dengan waktu database.
      if ((int) $pengembalian['keterlambatan_detik'] <= 0) {
        throw new DomainException(
          'Waktu pengembalian tidak menunjukkan keterlambatan yang valid.'
        );
      }

      // Cegah pencatatan denda kedua untuk pengembalian yang sama.
      $stmt = $this->db->prepare(
        "SELECT kode_denda
         FROM t_denda
         WHERE kode_kembali = ?
         LIMIT 1
         FOR UPDATE"
      );

      if (!$stmt) {
        throw new RuntimeException(
          'Pemeriksaan duplikasi denda gagal disiapkan.'
        );
      }

      $stmt->bind_param('s', $kodeKembali);

      if (!$stmt->execute()) {
        $stmt->close();

        throw new RuntimeException(
          'Pemeriksaan duplikasi denda gagal dijalankan.'
        );
      }

      $dendaSebelumnya = $stmt->get_result()->fetch_assoc();
      $stmt->close();

      if ($dendaSebelumnya !== null) {
        throw new DomainException(
          'Denda untuk pengembalian ini sudah pernah dicatat.'
        );
      }

      // Tanggal kode mengikuti tanggal server database.
      $hasilTanggal = $this->db->query(
        "SELECT DATE_FORMAT(NOW(), '%Y%m%d') AS tanggal_kode"
      );

      if (!$hasilTanggal) {
        throw new RuntimeException(
          'Tanggal penerbitan kode denda gagal dibaca.'
        );
      }

      $dataTanggal = $hasilTanggal->fetch_assoc();
      $hasilTanggal->free();
      $tanggalKode = (string) ($dataTanggal['tanggal_kode'] ?? '');

      if (!preg_match('/^\d{8}$/', $tanggalKode)) {
        throw new RuntimeException(
          'Tanggal penerbitan kode denda tidak valid.'
        );
      }

      $kodeDenda = $this->buatKodeDenda($tanggalKode);

      $stmt = $this->db->prepare(
        "INSERT INTO t_denda (
          kode_denda,
          telat_jam,
          tarif_per_jam,
          kode_kembali
        ) VALUES (?, ?, ?, ?)"
      );

      if (!$stmt) {
        throw new RuntimeException(
          'Penyimpanan denda gagal disiapkan.'
        );
      }

      $stmt->bind_param(
        'siis',
        $kodeDenda,
        $telatJam,
        $tarifPerJam,
        $kodeKembali
      );

      if (!$stmt->execute()) {
        $stmt->close();

        throw new RuntimeException(
          'Data denda gagal disimpan.'
        );
      }

      $stmt->close();

      $this->db->commit();
      $transaksiDimulai = false;

      return $kodeDenda;
    } catch (Throwable $e) {
      if ($transaksiDimulai) {
        $this->db->rollback();
      }

      throw $e;
    } finally {
      if ($kunciDiperoleh) {
        $stmt = $this->db->prepare(
          'SELECT RELEASE_LOCK(?)'
        );

        if ($stmt) {
          $stmt->bind_param('s', $namaKunci);
          $stmt->execute();
          $stmt->close();
        }
      }
    }
  }
}
