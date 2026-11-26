<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Daftar data pendaftaran siswa baru EduSiswa.">
  <title>Data Pendaftaran Siswa | EduSiswa</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="assets/css/style.css?v=<?= filemtime(__DIR__ . '/assets/css/style.css') ?>">
  <link rel="stylesheet" href="assets/css/data-view.css?v=<?= filemtime(__DIR__ . '/assets/css/data-view.css') ?>">
  <script src="assets/js/data.js?v=<?= filemtime(__DIR__ . '/assets/js/data.js') ?>" defer></script>
  <script src="assets/js/data-view.js?v=<?= filemtime(__DIR__ . '/assets/js/data-view.js') ?>" defer></script>
</head>
<body class="data-page-body">
  <div class="data-page-container">
    <header class="data-page-nav">
      <a class="brand" href="index.php" aria-label="EduSiswa beranda">
        <span class="brand-mark">
          <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="m3 9 9-5 9 5-9 5-9-5Z" />
            <path d="M6.5 11v5.2c3.2 2.5 7.8 2.5 11 0V11M21 9v6" />
          </svg>
        </span>
        <span class="brand-copy">
          <strong>EduSiswa</strong>
          <small>Student Registration Portal</small>
        </span>
      </a>

      <nav class="data-page-links" aria-label="Navigasi halaman">
        <a href="index.php">Dashboard</a>
        <a href="register.php">Formulir Pendaftaran</a>
      </nav>
    </header>

    <main class="data-page-main">
      <section class="data-page-heading">
        <p class="eyebrow">ADMINISTRASI SISWA</p>
        <h1>Data Pendaftaran Siswa</h1>
        <p>Daftar calon siswa yang telah mengisi formulir pendaftaran.</p>
      </section>

      <section class="panel" aria-labelledby="table-title">
        <div class="panel-heading data-panel-heading">
          <div>
            <h2 id="table-title">Daftar Pendaftar</h2>
            <p><span id="total-data">0</span> data pendaftaran</p>
          </div>
        </div>

        <div class="table-scroll">
          <table class="data-table data-student-table" id="student-table">
            <thead>
              <tr>
                <th>No.</th>
                <th>Nama Siswa</th>
                <th>Kode Pendaftaran</th>
                <th>Alamat</th>
                <th>Tanggal Lahir</th>
                <th>Kejuruan SMK</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody id="student-table-body"></tbody>
          </table>

          <div class="empty-state hidden" id="empty-state">
            <strong>Belum ada data pendaftaran</strong>
            <p>Data siswa yang sudah mendaftar akan ditampilkan di sini.</p>
          </div>
        </div>
      </section>

      <footer class="page-footer">
        © <span id="current-year"></span> EduSiswa · Student Registration Portal
      </footer>
    </main>
  </div>
</body>
</html>
