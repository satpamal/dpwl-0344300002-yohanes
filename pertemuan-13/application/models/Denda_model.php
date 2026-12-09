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
}
