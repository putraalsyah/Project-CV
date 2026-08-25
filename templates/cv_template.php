<?php
/**
 * cv_template.php
 * Menerima variabel: $user (array), $cv (array)
 * Merender tampilan CV (Front End) sesuai desain asli, tapi data dinamis dari database.
 */
require_once __DIR__ . '/../includes/functions.php';
$skills = $cv['keahlian'] ?? [];
$edu    = $cv['pendidikan'] ?? [];
$exp    = $cv['pengalaman'] ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CV – <?= e($cv['nama_lengkap'] ?? $user['username']) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= url('assets/style.css') ?>">
</head>
<body>

<div class="cv-topbar">
  <span></span>
  <?php if (is_logged_in() && ($_SESSION['user']['id'] == $user['id'] || is_admin())): ?>
    <a href="<?= url(is_admin() ? 'admin/edit_cv.php?id=' . $user['id'] : 'edit_cv.php') ?>">✏️ Edit CV Ini</a>
  <?php elseif (!is_logged_in()): ?>
    <a href="<?= url('login.php') ?>">🔐 Login</a>
  <?php else: ?>
    <a href="<?= url('logout.php') ?>">Logout</a>
  <?php endif; ?>
</div>

<div class="page">

  <aside class="sidebar">
    <div class="photo-wrap">
      <div class="photo-frame">
        <div class="photo-placeholder"><?= e(initials($cv['nama_lengkap'] ?? $user['username'])) ?></div>
      </div>
      <div class="name-block">
        <h1><?= nl2br(e($cv['nama_lengkap'] ?? $user['username'])) ?></h1>
        <div class="subtitle"><?= e($cv['subtitle'] ?? '') ?></div>
      </div>
    </div>

    <div class="divider"></div>

    <div class="sidebar-section">
      <div class="s-label">Data Pribadi</div>
      <div class="info-row">
        <div class="label">Tempat, Tgl Lahir</div>
        <div class="value"><?= e($cv['tempat_lahir'] ?? '-') ?>, <?= e($cv['tanggal_lahir'] ?? '-') ?></div>
      </div>
      <div class="info-row">
        <div class="label">Jenis Kelamin</div>
        <div class="value"><?= e($cv['jenis_kelamin'] ?? '-') ?></div>
      </div>
      <div class="info-row">
        <div class="label">Status</div>
        <div class="value"><?= e($cv['status'] ?? '-') ?></div>
      </div>
      <div class="info-row">
        <div class="label">Alamat</div>
        <div class="value"><?= nl2br(e($cv['alamat'] ?? '-')) ?></div>
      </div>
    </div>

    <div class="divider"></div>

    <div class="sidebar-section">
      <div class="s-label">Kontak</div>
      <div class="contact-item"><div class="icon">📞</div><?= e($cv['telepon'] ?? '-') ?></div>
      <div class="contact-item"><div class="icon">✉️</div><?= e($cv['email'] ?? '-') ?></div>
    </div>

    <div class="divider"></div>

    <div class="sidebar-section">
      <div class="s-label">Keahlian</div>
      <?php foreach ($skills as $s): ?>
        <div class="skill-item">
          <div class="skill-top">
            <span class="skill-name"><?= e($s['nama'] ?? '') ?></span>
            <span class="skill-pct"><?= (int)($s['persen'] ?? 0) ?>%</span>
          </div>
          <div class="skill-bar"><div class="skill-fill" style="width:<?= (int)($s['persen'] ?? 0) ?>%"></div></div>
        </div>
      <?php endforeach; ?>
      <?php if (empty($skills)): ?><p style="color:rgba(255,255,255,.5); font-size:12px;">Belum ada data.</p><?php endif; ?>
    </div>
  </aside>

  <main class="main">
    <div class="main-header">
      <div class="eyebrow">Curriculum Vitae</div>
      <h2><?= e(explode(' ', $cv['nama_lengkap'] ?? $user['username'])[0] ?? '') ?> <span><?= e(implode(' ', array_slice(explode(' ', $cv['nama_lengkap'] ?? ''), 1))) ?></span></h2>
      <p class="tagline"><?= nl2br(e($cv['tagline'] ?? '')) ?></p>
    </div>

    <section>
      <div class="section-title">Riwayat Pendidikan</div>
      <div class="timeline">
        <?php foreach ($edu as $item): ?>
          <div class="tl-item">
            <div class="tl-year"><?= e(str_replace(' - ', "<br>—<br>", $item['tahun'] ?? '')) ?></div>
            <div class="tl-body">
              <div class="tl-title"><?= e($item['nama_sekolah'] ?? '') ?></div>
              <div class="tl-sub"><?= e($item['jenjang'] ?? '') ?></div>
              <?php if (!empty($item['keterangan'])): ?><span class="tl-tag"><?= e($item['keterangan']) ?></span><?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
        <?php if (empty($edu)): ?><p style="color:var(--muted); font-size:13px;">Belum ada data pendidikan.</p><?php endif; ?>
      </div>
    </section>

    <section>
      <div class="section-title">Pengalaman</div>
      <div class="exp-grid">
        <?php foreach ($exp as $item): ?>
          <div class="exp-card">
            <div class="exp-icon">💼</div>
            <div>
              <h4><?= e($item['judul'] ?? '') ?></h4>
              <p><?= e($item['deskripsi'] ?? '') ?></p>
            </div>
            <div class="exp-year"><?= e($item['tahun'] ?? '') ?></div>
          </div>
        <?php endforeach; ?>
        <?php if (empty($exp)): ?><p style="color:var(--muted); font-size:13px;">Belum ada data pengalaman.</p><?php endif; ?>
      </div>
    </section>

    <div class="cv-footer">
      <span class="note">Dokumen ini dibuat untuk keperluan lamaran kerja</span>
      <span class="badge"><?= date('Y') ?> · Bandung</span>
    </div>
  </main>

</div>
</body>
</html>
