<?php
// config/koneksi.php

$host     = '127.0.0.1';
$dbName   = 'edusiswa_db';
$username = 'root';
$password = '';
$charset  = 'utf8mb4';

$dsn = "mysql:host={$host};dbname={$dbName};charset={$charset}";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    error_log('EduSiswa PDO Connection Failed: ' . $e->getMessage());
    http_response_code(500);
    exit('Koneksi ke basis data gagal. Periksa konfigurasi database.');
}
