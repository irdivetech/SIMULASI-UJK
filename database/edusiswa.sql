-- ============================================================
-- EduSiswa - Database Pendaftaran Siswa Baru
-- Database: edusiswa_db
-- ============================================================

CREATE DATABASE IF NOT EXISTS edusiswa_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE edusiswa_db;

CREATE TABLE IF NOT EXISTS pendaftar (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    kode_pendaftaran VARCHAR(20) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    alamat VARCHAR(500) NOT NULL,
    tanggal_lahir DATE NOT NULL,
    kejuruan VARCHAR(150) NOT NULL,
    status ENUM('Menunggu', 'Diterima', 'Ditolak') NOT NULL DEFAULT 'Menunggu',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    UNIQUE KEY uq_pendaftar_kode (kode_pendaftaran),
    KEY idx_pendaftar_nama (nama),
    KEY idx_pendaftar_status (status),
    KEY idx_pendaftar_kejuruan (kejuruan),
    KEY idx_pendaftar_created_at (created_at)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

-- Kolom kejuruan menggunakan VARCHAR agar pilihan jurusan mudah disesuaikan
-- dengan program keahlian yang tersedia di masing-masing sekolah.
-- Pilihan contoh pada formulir:
-- RPL, PPLG, TKJ, TJKT, Multimedia, DKV, TKR, TBSM, TITL, TAV,
-- Teknik Pemesinan, AKL, MPLB, Pemasaran, Kuliner, Busana,
-- Perhotelan, Usaha Layanan Pariwisata, Farmasi, dan Keperawatan.
--
-- Status pendaftaran otomatis menggunakan 'Menunggu' saat data baru dibuat.
