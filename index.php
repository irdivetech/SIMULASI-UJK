<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Dashboard admin untuk mengelola pendaftaran siswa baru.">
  <title>Dashboard Pendaftaran | EduSiswa</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css?v=<?= filemtime(__DIR__ . '/assets/css/style.css') ?>">
  <script src="assets/js/data.js?v=<?= filemtime(__DIR__ . '/assets/js/data.js') ?>" defer></script>
  <script src="assets/js/dashboard.js?v=<?= filemtime(__DIR__ . '/assets/js/dashboard.js') ?>" defer></script>
</head>

<body class="admin-body">
  <div class="app-shell">
    <aside class="sidebar" id="sidebar">
      <a class="brand" href="index.php" aria-label="EduSiswa beranda">
        <span class="brand-mark"><svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="m3 9 9-5 9 5-9 5-9-5Z" />
            <path d="M6.5 11v5.2c3.2 2.5 7.8 2.5 11 0V11M21 9v6" />
          </svg></span>
        <span class="brand-copy"><strong>EduSiswa</strong><small>Student Portal</small></span>
      </a>

      <div class="nav-label">MENU UTAMA</div>
      <nav class="side-nav" aria-label="Navigasi utama">
        <a class="nav-link active" href="index.php"><span class="nav-icon">▦</span><span>Dashboard</span></a>
        <a class="nav-link" href="data-pendaftaran.php"><span class="nav-icon">♙</span><span>Data Pendaftar</span><span
            class="nav-count" id="nav-total">—</span></a>
      </nav>

      <div class="sidebar-bottom">
        <div class="help-card">
          <span class="help-icon">✦</span>
          <strong>Butuh bantuan?</strong>
          <p>Hubungi administrator jika mengalami kendala.</p>
          <a href="https://wa.me/6287811251528" target="_blank" rel="noopener noreferrer">
            Hubungi kami <span>↗</span>
          </a>
        </div>
        <div class="profile-mini">
          <div class="avatar avatar-admin">AD</div>
          <div class="profile-info"><strong>Administrator</strong><small>Admin Sekolah</small></div>
          <span class="more-dots">•••</span>
        </div>
      </div>
    </aside>

    <main class="main-content">
      <header class="topbar">
        <button class="icon-button menu-toggle" id="menu-toggle" aria-label="Buka navigasi"
          aria-expanded="false">☰</button>
        <div class="breadcrumb"><span>Menu</span><span class="crumb-separator">/</span><strong>Dashboard</strong></div>
        <div class="topbar-right">
          <span class="today-label" id="today-label"></span>
          <div class="avatar avatar-admin top-avatar" title="Administrator">AD</div>
        </div>
      </header>

      <div class="page-content">
        <section class="welcome-row">
          <div>
            <p class="eyebrow">RINGKASAN ADMINISTRASI</p>
            <h1>Dashboard</h1>
            <p class="page-subtitle">Pantau dan kelola proses pendaftaran siswa baru.</p>
          </div>
          <a class="button button-primary" href="register.php" target="_blank" rel="noopener"><span>＋</span> Formulir
            pendaftaran</a>
        </section>

        <section class="stats-grid" aria-label="Ringkasan pendaftaran">
          <article class="stat-card">
            <div class="stat-top"><span class="stat-label">Total pendaftar</span><span class="stat-icon blue">♙</span>
            </div>
            <div class="stat-number" id="stat-total">0</div>
            <p class="stat-foot">Seluruh data pendaftaran</p>
          </article>
          <article class="stat-card">
            <div class="stat-top"><span class="stat-label">Menunggu verifikasi</span><span
                class="stat-icon orange">◷</span></div>
            <div class="stat-number" id="stat-pending">0</div>
            <p class="stat-foot">Perlu ditinjau administrator</p>
          </article>
          <article class="stat-card">
            <div class="stat-top"><span class="stat-label">Diterima</span><span class="stat-icon green">✓</span></div>
            <div class="stat-number" id="stat-accepted">0</div>
            <p class="stat-foot">Pendaftaran telah diterima</p>
          </article>
          <article class="stat-card">
            <div class="stat-top"><span class="stat-label">Ditolak</span><span class="stat-icon red">×</span></div>
            <div class="stat-number" id="stat-rejected">0</div>
            <p class="stat-foot">Pendaftaran tidak diterima</p>
          </article>
        </section>

        <section class="panel" id="student-table">
          <div class="panel-heading">
            <div>
              <h2>Data pendaftar</h2>
              <p>Daftar siswa yang telah mengisi formulir pendaftaran.</p>
            </div>
            <button class="button button-outline button-export" id="export-csv" type="button"><span>⇩</span> Ekspor
              CSV</button>
          </div>

          <div class="table-toolbar">
            <label class="search-box" for="search-input"><span>⌕</span><input id="search-input" type="search"
                placeholder="Cari nama atau kode pendaftaran..." autocomplete="off"></label>
            <div class="filter-wrap">
              <label class="sr-only" for="status-filter">Filter status</label>
              <select id="status-filter" class="select-control">
                <option value="all">Semua status</option>
                <option value="Menunggu">Menunggu</option>
                <option value="Diterima">Diterima</option>
                <option value="Ditolak">Ditolak</option>
              </select>
              <label class="sr-only" for="major-filter">Filter kejuruan SMK</label>
              <select id="major-filter" class="select-control">
                <option value="all">Semua kejuruan</option>
              </select>
            </div>
          </div>

          <div class="table-scroll">
            <table class="data-table">
              <thead>
                <tr>
                  <th>Nama siswa</th>
                  <th>Kode pendaftaran</th>
                  <th>Tanggal daftar</th>
                  <th>Kejuruan SMK</th>
                  <th>Status</th>
                  <th class="action-heading">Aksi</th>
                </tr>
              </thead>
              <tbody id="student-table-body"></tbody>
            </table>
            <div class="empty-state hidden" id="empty-state">
              <div class="empty-illustration">⌕</div>
              <strong>Data tidak ditemukan</strong>
              <p>Coba ubah kata kunci atau filter pencarian.</p>
            </div>
          </div>
          <div class="table-footer"><span id="table-summary">Menampilkan 0 data</span><span class="demo-note"><span
                class="demo-dot connected"></span> Terhubung ke database MySQL</span></div>
        </section>
        <footer class="page-footer">© <span id="footer-year"></span> EduSiswa. Student Registration Management.</footer>
      </div>
    </main>
  </div>

  <div class="toast" id="toast" role="status" aria-live="polite"></div>
</body>

</html>