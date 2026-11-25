<?php
// File sementara untuk menguji koneksi database EduSiswa.
// Setelah koneksi berhasil, hapus file ini dari server publik.

require_once __DIR__ . '/config/koneksi.php';

try {
    $stmt = $pdo->query('SELECT DATABASE() AS nama_database');
    $result = $stmt->fetch();

    echo '<h1>Koneksi database berhasil!</h1>';
    echo '<p>Database aktif: ' . htmlspecialchars($result['nama_database'], ENT_QUOTES, 'UTF-8') . '</p>';
} catch (PDOException $e) {
    error_log('EduSiswa database test failed: ' . $e->getMessage());
    http_response_code(500);
    echo '<h1>Query pengujian gagal.</h1>';
}
