<?php

require_once __DIR__ . '/application/config/config.php';

echo '<pre>';
echo 'PHP SAPI       : ' . PHP_SAPI . PHP_EOL;
echo 'Zona waktu PHP : ' . date_default_timezone_get() . PHP_EOL;
echo 'Waktu PHP      : ' . date('Y-m-d H:i:s') . PHP_EOL;
echo '</pre>';
