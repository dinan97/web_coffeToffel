<?php
// Konfigurasi koneksi database (isi sesuai environment Anda)
return [
  'host' => '127.0.0.1',
  'dbname' => 'coffeetoffee',
  'user' => 'root',
  'pass' => '',
  // contoh penggunaan PDO:
  // $cfg = require __DIR__ . '/database.php';
  // $pdo = new PDO("mysql:host={$cfg['host']};dbname={$cfg['dbname']};charset=utf8", $cfg['user'], $cfg['pass'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
];
