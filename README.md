nggu# EduSiswa — PHP + MySQL

Paket konversi antarmuka EduSiswa dari HTML menjadi PHP, dilengkapi fondasi database MySQL dan koneksi PDO.

## Halaman yang tersedia

- `index.php` — dashboard administrator.
- `data-pendaftaran.php` — halaman daftar pendaftar.
- `register.php` — formulir pendaftaran siswa dengan pilihan jurusan SMK.

## Struktur proyek

```text
edusiswa/
├── index.php
├── data-pendaftaran.php
├── register.php
├── test_koneksi.php
├── config/
│   └── koneksi.php
├── database/
│   └── edusiswa.sql
├── assets/
│   ├── css/
│   │   └── (salin file CSS asli ke sini)
│   └── js/
│       └── (salin file JavaScript asli ke sini)
└── README.md
```

> **Catatan aset:** File CSS dan JavaScript asli tidak termasuk dalam file yang diunggah pada percakapan ini. Folder `assets/css/` dan `assets/js/` disiapkan sebagai lokasi penempatannya. Agar tampilan dan interaksi sama seperti proyek HTML sebelumnya, salin seluruh file dari folder `assets` proyek aslimu ke folder tersebut. Nama file yang dirujuk halaman adalah `style.css`, `data-view.css`, `data.js`, `dashboard.js`, `data-view.js`, dan `register.js`.

## Daftar jurusan SMK pada formulir

Formulir menyediakan contoh pilihan berikut:

1. RPL — Rekayasa Perangkat Lunak
2. PPLG — Pengembangan Perangkat Lunak dan Gim
3. TKJ — Teknik Komputer dan Jaringan
4. TJKT — Teknik Jaringan Komputer dan Telekomunikasi
5. Multimedia
6. DKV — Desain Komunikasi Visual
7. TKR — Teknik Kendaraan Ringan
8. TBSM — Teknik Bisnis Sepeda Motor
9. TITL — Teknik Instalasi Tenaga Listrik
10. TAV — Teknik Audio Video
11. TP — Teknik Pemesinan
12. AKL — Akuntansi dan Keuangan Lembaga
13. MPLB — Manajemen Perkantoran dan Layanan Bisnis
14. Pemasaran
15. Kuliner (Tata Boga)
16. Busana (Tata Busana)
17. Perhotelan
18. Usaha Layanan Pariwisata
19. Farmasi Klinis dan Komunitas
20. Keperawatan

Daftar tersebut merupakan contoh. Sesuaikan pilihan dengan program keahlian yang benar-benar dibuka oleh sekolah. Nama program keahlian dapat berbeda mengikuti nomenklatur dan kebijakan sekolah.

## Database

Database yang digunakan bernama `edusiswa_db`, dengan tabel utama `pendaftar`.

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | BIGINT UNSIGNED | Primary key otomatis |
| `kode_pendaftaran` | VARCHAR(20) | Kode pendaftaran unik |
| `nama` | VARCHAR(100) | Nama lengkap siswa |
| `alamat` | VARCHAR(500) | Alamat siswa |
| `tanggal_lahir` | DATE | Tanggal lahir |
| `kejuruan` | VARCHAR(150) | Pilihan jurusan SMK |
| `status` | ENUM | `Menunggu`, `Diterima`, atau `Ditolak` |
| `created_at` | TIMESTAMP | Waktu data dibuat |
| `updated_at` | TIMESTAMP | Waktu data diperbarui |

Kolom `kejuruan` menggunakan `VARCHAR`, bukan `ENUM`, agar daftar jurusan bisa ditambah atau diubah tanpa mengubah struktur tabel.

## Cara instalasi di Laragon

1. Ekstrak folder proyek ke `C:\laragon\www\edusiswa`.
2. Jalankan Apache dan MySQL dari Laragon.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih menu **Import**.
5. Pilih `database/edusiswa.sql`, lalu jalankan proses import.
6. Pastikan database `edusiswa_db` dan tabel `pendaftar` sudah terbentuk.
7. Salin aset CSS dan JavaScript asli ke folder `assets` sesuai struktur di atas.
8. Buka `http://localhost/edusiswa/`.

## Konfigurasi koneksi PDO

Pengaturan koneksi ada di `config/koneksi.php`:

```php
$host     = '127.0.0.1';
$dbName   = 'edusiswa_db';
$username = 'root';
$password = '';
$charset  = 'utf8mb4';
```

Sesuaikan username dan password apabila konfigurasi MySQL lokal berbeda. File koneksi menyediakan objek PDO bernama `$pdo`.

Untuk memanggil koneksi dari file PHP di root proyek:

```php
require_once __DIR__ . '/config/koneksi.php';
```

## Menguji koneksi

Setelah SQL diimpor dan pengaturan koneksi benar, buka:

```text
http://localhost/edusiswa/test_koneksi.php
```

Jika berhasil, halaman akan menampilkan nama database aktif. Hapus `test_koneksi.php` setelah selesai menguji, terutama sebelum aplikasi dipublikasikan.

## Status integrasi backend

Paket ini sudah menyediakan file SQL dan koneksi PDO, tetapi proses submit pada halaman formulir dan pengambilan data dashboard belum diintegrasikan ke MySQL. Antarmuka awal masih mengandalkan JavaScript `localStorage`. Langkah berikutnya adalah membuat proses PHP untuk menerima `POST` pendaftaran, menghasilkan kode pendaftaran unik, menyimpan data dengan prepared statement PDO, lalu mengubah dashboard dan halaman daftar agar membaca data dari database.
