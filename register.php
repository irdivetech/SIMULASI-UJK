<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Formulir pendaftaran siswa baru EduSiswa.">
  <title>Formulir Pendaftaran | EduSiswa</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css?v=<?= filemtime(__DIR__ . '/assets/css/style.css') ?>">
  <script src="assets/js/data.js?v=<?= filemtime(__DIR__ . '/assets/js/data.js') ?>" defer></script>
  <script src="assets/js/register.js?v=<?= filemtime(__DIR__ . '/assets/js/register.js') ?>" defer></script>
</head>
<body class="register-body">
  <header class="public-header">
    <a class="brand" href="index.php">
      <span class="brand-mark"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-5 9 5-9 5-9-5Z"/><path d="M6.5 11v5.2c3.2 2.5 7.8 2.5 11 0V11M21 9v6"/></svg></span>
      <span class="brand-copy"><strong>EduSiswa</strong><small>Student Portal</small></span>
    </a>
    <a href="index.php" class="back-link">← Kembali ke dashboard</a>
  </header>

  <main class="register-main">
    <section class="register-intro">
      <span class="intro-badge"><span class="live-dot"></span> PENDAFTARAN SISWA BARU</span>
      <h1>Mulai langkah<br><span>pendidikanmu</span> di sini.</h1>
      <p>Lengkapi formulir berikut dengan data yang benar. Pastikan seluruh informasi sudah sesuai sebelum mengirim pendaftaran.</p>
      <div class="intro-note"><span class="note-icon">i</span><span>Kolom bertanda <b>*</b> wajib diisi. Kode pendaftaran akan dibuat setelah formulir berhasil dikirim.</span></div>
      <div class="intro-decoration decoration-one"></div><div class="intro-decoration decoration-two"></div>
    </section>

    <section class="form-card" aria-labelledby="form-title">
      <div class="form-heading">
        <div><p class="eyebrow">FORMULIR ONLINE</p><h2 id="form-title">Data calon siswa</h2><p>Isi informasi pribadi dan pilihan kejuruan SMK.</p></div>
        <div class="form-step"><span>01</span><small>Informasi diri</small></div>
      </div>

      <form id="registration-form" novalidate>
        <div class="form-section-title"><span class="section-number">1</span><div><strong>Informasi pribadi</strong><small>Data dasar calon siswa</small></div></div>
        <div class="form-grid">
          <div class="field-group full-width">
            <label for="full-name">Nama lengkap <span>*</span></label>
            <input type="text" id="full-name" name="name" placeholder="Contoh: Ahmad Fauzan" maxlength="100" autocomplete="name" required>
            <small class="field-error" id="full-name-error"></small>
          </div>
          <div class="field-group full-width">
            <label for="address">Alamat lengkap <span>*</span></label>
            <textarea id="address" name="address" rows="3" placeholder="Nama jalan, RT/RW, desa/kelurahan, kecamatan, kabupaten/kota" maxlength="500" autocomplete="street-address" required></textarea>
            <small class="field-hint">Tuliskan alamat domisili saat ini.</small>
            <small class="field-error" id="address-error"></small>
          </div>
          <div class="field-group">
            <label for="birth-date">Tanggal lahir <span>*</span></label>
            <input type="date" id="birth-date" name="birthDate" autocomplete="bday" required>
            <small class="field-error" id="birth-date-error"></small>
          </div>
        </div>

        <div class="form-divider"></div>
        <div class="form-section-title"><span class="section-number">2</span><div><strong>Pilihan kejuruan SMK</strong><small>Pilih kompetensi keahlian SMK yang diminati</small></div></div>
        <div class="field-group">
          <label for="major">Pilihan kejuruan SMK <span>*</span></label>
          <div class="select-shell">
            <select id="major" name="major" required>
              <option value="">Pilih jurusan SMK</option>
              <option value="RPL (Rekayasa Perangkat Lunak)">RPL – Rekayasa Perangkat Lunak</option>
              <option value="PPLG (Pengembangan Perangkat Lunak dan Gim)">PPLG – Pengembangan Perangkat Lunak dan Gim</option>
              <option value="TKJ (Teknik Komputer dan Jaringan)">TKJ – Teknik Komputer dan Jaringan</option>
              <option value="TJKT (Teknik Jaringan Komputer dan Telekomunikasi)">TJKT – Teknik Jaringan Komputer dan Telekomunikasi</option>
              <option value="Multimedia">Multimedia</option>
              <option value="DKV (Desain Komunikasi Visual)">DKV – Desain Komunikasi Visual</option>
              <option value="TKR (Teknik Kendaraan Ringan)">TKR – Teknik Kendaraan Ringan</option>
              <option value="TBSM (Teknik Bisnis Sepeda Motor)">TBSM – Teknik Bisnis Sepeda Motor</option>
              <option value="TITL (Teknik Instalasi Tenaga Listrik)">TITL – Teknik Instalasi Tenaga Listrik</option>
              <option value="TAV (Teknik Audio Video)">TAV – Teknik Audio Video</option>
              <option value="TP (Teknik Pemesinan)">TP – Teknik Pemesinan</option>
              <option value="AKL (Akuntansi dan Keuangan Lembaga)">AKL – Akuntansi dan Keuangan Lembaga</option>
              <option value="MPLB (Manajemen Perkantoran dan Layanan Bisnis)">MPLB – Manajemen Perkantoran dan Layanan Bisnis</option>
              <option value="Pemasaran">Pemasaran</option>
              <option value="Kuliner">Kuliner (Tata Boga)</option>
              <option value="Busana">Busana (Tata Busana)</option>
              <option value="Perhotelan">Perhotelan</option>
              <option value="Usaha Layanan Pariwisata">Usaha Layanan Pariwisata</option>
              <option value="Farmasi Klinis dan Komunitas">Farmasi Klinis dan Komunitas</option>
              <option value="Keperawatan">Keperawatan</option>
            </select>
          </div>
          <small class="field-hint">Pilih salah satu jurusan/kejuruan SMK sesuai minat Anda.</small>
          <small class="field-error" id="major-error"></small>
        </div>

        <div class="privacy-note"><span class="privacy-icon">♧</span><p><strong>Periksa kembali data Anda.</strong><br>Pastikan nama, alamat, tanggal lahir, dan pilihan kejuruan SMK sudah benar sebelum mengirim formulir.</p></div>
        <button class="button button-primary submit-button" type="submit" id="submit-button"><span>Kirim pendaftaran</span><span>→</span></button>
        <p class="form-footnote">Dengan mengirim formulir, Anda menyatakan bahwa data yang diberikan benar.</p>
      </form>

      <section class="success-panel hidden" id="success-panel" aria-live="polite">
        <div class="success-check">✓</div>
        <p class="eyebrow">PENDAFTARAN TERCATAT</p>
        <h2>Terima kasih telah mendaftar!</h2>
        <p>Data pendaftaran berhasil disimpan ke database. Simpan kode berikut sebagai referensi.</p>
        <div class="registration-code-box"><small>KODE PENDAFTARAN</small><strong id="generated-code">REG-2026-0001</strong><button type="button" id="copy-code" class="copy-code">Salin kode</button></div>
        <a class="button button-primary success-back" href="index.php">Kembali ke dashboard <span>→</span></a>
        <button type="button" class="text-button" id="register-again">Isi formulir baru</button>
      </section>
    </section>
  </main>
  <footer class="public-footer">© <span id="register-year"></span> EduSiswa · Student Registration Portal</footer>
  <div class="toast" id="toast" role="status" aria-live="polite"></div>
</body>
</html>
