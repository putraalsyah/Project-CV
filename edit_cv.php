<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
require_login();

$user = current_user();
$cv = get_cv_by_user_id($pdo, (int)$user['id']) ?? [];
$saved = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (csrf_check()) {
        $edu = [];
        foreach ($_POST['edu_tahun'] ?? [] as $i => $v) {
            if (trim($v) === '' && trim($_POST['edu_nama'][$i] ?? '') === '') continue;
            $edu[] = [
                'tahun' => trim($v),
                'jenjang' => trim($_POST['edu_jenjang'][$i] ?? ''),
                'nama_sekolah' => trim($_POST['edu_nama'][$i] ?? ''),
                'keterangan' => trim($_POST['edu_ket'][$i] ?? ''),
            ];
        }
        $exp = [];
        foreach ($_POST['exp_tahun'] ?? [] as $i => $v) {
            if (trim($v) === '' && trim($_POST['exp_judul'][$i] ?? '') === '') continue;
            $exp[] = [
                'tahun' => trim($v),
                'judul' => trim($_POST['exp_judul'][$i] ?? ''),
                'deskripsi' => trim($_POST['exp_desc'][$i] ?? ''),
            ];
        }
        $skills = [];
        foreach ($_POST['skill_nama'] ?? [] as $i => $v) {
            if (trim($v) === '') continue;
            $skills[] = ['nama' => trim($v), 'persen' => (int)($_POST['skill_persen'][$i] ?? 0)];
        }

        save_cv($pdo, (int)$user['id'], [
            'nama_lengkap'  => trim($_POST['nama_lengkap'] ?? ''),
            'subtitle'      => trim($_POST['subtitle'] ?? ''),
            'tempat_lahir'  => trim($_POST['tempat_lahir'] ?? ''),
            'tanggal_lahir' => trim($_POST['tanggal_lahir'] ?? ''),
            'jenis_kelamin' => trim($_POST['jenis_kelamin'] ?? ''),
            'status'        => trim($_POST['status'] ?? ''),
            'alamat'        => trim($_POST['alamat'] ?? ''),
            'telepon'       => trim($_POST['telepon'] ?? ''),
            'email'         => trim($_POST['email'] ?? ''),
            'tagline'       => trim($_POST['tagline'] ?? ''),
            'pendidikan'    => $edu,
            'pengalaman'    => $exp,
            'keahlian'      => $skills,
        ]);
        $cv = get_cv_by_user_id($pdo, (int)$user['id']);
        $saved = true;
    }
}

$edu = $cv['pendidikan'] ?? [[]];
$exp = $cv['pengalaman'] ?? [[]];
$skills = $cv['keahlian'] ?? [[]];
if (empty($edu)) $edu = [[]];
if (empty($exp)) $exp = [[]];
if (empty($skills)) $skills = [[]];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit CV Saya</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= url('assets/style.css') ?>">
</head>
<body style="align-items:flex-start; display:block;">
<div class="admin-wrap">
  <div class="admin-nav">
    <div class="brand">Edit CV Saya</div>
    <div>
      <a href="<?= url($user['username']) ?>">👁 Lihat CV</a>
      <a href="<?= url('logout.php') ?>">Logout</a>
    </div>
  </div>

  <?php if ($saved): ?><div class="auth-msg" style="max-width:100%;">CV berhasil disimpan.</div><?php endif; ?>

  <form method="post">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

    <div class="admin-card">
      <h2>Data Pribadi</h2>
      <div class="form-grid">
        <div><label>Nama Lengkap</label><input name="nama_lengkap" value="<?= e($cv['nama_lengkap'] ?? '') ?>" required></div>
        <div><label>Subtitle (mis. Fresh Graduate · IPA)</label><input name="subtitle" value="<?= e($cv['subtitle'] ?? '') ?>"></div>
        <div><label>Tempat Lahir</label><input name="tempat_lahir" value="<?= e($cv['tempat_lahir'] ?? '') ?>"></div>
        <div><label>Tanggal Lahir</label><input name="tanggal_lahir" value="<?= e($cv['tanggal_lahir'] ?? '') ?>"></div>
        <div><label>Jenis Kelamin</label><input name="jenis_kelamin" value="<?= e($cv['jenis_kelamin'] ?? '') ?>"></div>
        <div><label>Status</label><input name="status" value="<?= e($cv['status'] ?? '') ?>"></div>
        <div class="full"><label>Alamat</label><textarea name="alamat" rows="2"><?= e($cv['alamat'] ?? '') ?></textarea></div>
        <div><label>Telepon</label><input name="telepon" value="<?= e($cv['telepon'] ?? '') ?>"></div>
        <div><label>Email</label><input name="email" value="<?= e($cv['email'] ?? '') ?>"></div>
        <div class="full"><label>Tagline / Ringkasan</label><textarea name="tagline" rows="2"><?= e($cv['tagline'] ?? '') ?></textarea></div>
      </div>
    </div>

    <div class="admin-card">
      <h2>Riwayat Pendidikan</h2>
      <div id="edu-wrap">
        <?php foreach ($edu as $i => $item): ?>
        <div class="repeat-block">
          <button type="button" class="repeat-remove" onclick="this.parentElement.remove()">Hapus</button>
          <div class="form-grid">
            <div><label>Tahun (mis. 2020 - 2023)</label><input name="edu_tahun[]" value="<?= e($item['tahun'] ?? '') ?>"></div>
            <div><label>Jenjang</label><input name="edu_jenjang[]" value="<?= e($item['jenjang'] ?? '') ?>"></div>
            <div><label>Nama Sekolah</label><input name="edu_nama[]" value="<?= e($item['nama_sekolah'] ?? '') ?>"></div>
            <div><label>Keterangan</label><input name="edu_ket[]" value="<?= e($item['keterangan'] ?? '') ?>"></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <button type="button" class="add-block-btn" onclick="addBlock('edu-wrap','edu')">+ Tambah Pendidikan</button>
    </div>

    <div class="admin-card">
      <h2>Pengalaman</h2>
      <div id="exp-wrap">
        <?php foreach ($exp as $i => $item): ?>
        <div class="repeat-block">
          <button type="button" class="repeat-remove" onclick="this.parentElement.remove()">Hapus</button>
          <div class="form-grid">
            <div><label>Tahun</label><input name="exp_tahun[]" value="<?= e($item['tahun'] ?? '') ?>"></div>
            <div><label>Judul</label><input name="exp_judul[]" value="<?= e($item['judul'] ?? '') ?>"></div>
            <div class="full"><label>Deskripsi</label><input name="exp_desc[]" value="<?= e($item['deskripsi'] ?? '') ?>"></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <button type="button" class="add-block-btn" onclick="addBlock('exp-wrap','exp')">+ Tambah Pengalaman</button>
    </div>

    <div class="admin-card">
      <h2>Keahlian</h2>
      <div id="skill-wrap">
        <?php foreach ($skills as $i => $item): ?>
        <div class="repeat-block">
          <button type="button" class="repeat-remove" onclick="this.parentElement.remove()">Hapus</button>
          <div class="form-grid">
            <div><label>Nama Keahlian</label><input name="skill_nama[]" value="<?= e($item['nama'] ?? '') ?>"></div>
            <div><label>Persentase (0-100)</label><input type="number" min="0" max="100" name="skill_persen[]" value="<?= e((string)($item['persen'] ?? '')) ?>"></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <button type="button" class="add-block-btn" onclick="addBlock('skill-wrap','skill')">+ Tambah Keahlian</button>
    </div>

    <button type="submit" class="btn btn-primary">💾 Simpan CV</button>
  </form>
</div>

<script>
function addBlock(wrapId, prefix) {
  const wrap = document.getElementById(wrapId);
  const block = document.createElement('div');
  block.className = 'repeat-block';
  let fields = '';
  if (prefix === 'edu') {
    fields = `<div class="form-grid">
      <div><label>Tahun</label><input name="edu_tahun[]"></div>
      <div><label>Jenjang</label><input name="edu_jenjang[]"></div>
      <div><label>Nama Sekolah</label><input name="edu_nama[]"></div>
      <div><label>Keterangan</label><input name="edu_ket[]"></div></div>`;
  } else if (prefix === 'exp') {
    fields = `<div class="form-grid">
      <div><label>Tahun</label><input name="exp_tahun[]"></div>
      <div><label>Judul</label><input name="exp_judul[]"></div>
      <div class="full"><label>Deskripsi</label><input name="exp_desc[]"></div></div>`;
  } else {
    fields = `<div class="form-grid">
      <div><label>Nama Keahlian</label><input name="skill_nama[]"></div>
      <div><label>Persentase (0-100)</label><input type="number" min="0" max="100" name="skill_persen[]"></div></div>`;
  }
  block.innerHTML = `<button type="button" class="repeat-remove" onclick="this.parentElement.remove()">Hapus</button>` + fields;
  wrap.appendChild(block);
}
</script>
</body>
</html>
