<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$users = $pdo->query('SELECT u.*, (c.id IS NOT NULL) AS has_cv FROM users u LEFT JOIN cv_data c ON c.user_id = u.id ORDER BY u.id ASC')->fetchAll();
$admin = current_user();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Admin - Aplikasi CV</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= url('assets/style.css') ?>">
</head>
<body style="align-items:flex-start; display:block;">
<div class="admin-wrap">
  <div class="admin-nav">
    <div class="brand">⚙️ Admin Panel</div>
    <div>
      <span style="margin-right:18px; color:rgba(255,255,255,.6); font-size:13px;">Halo, <?= e($admin['username']) ?></span>
      <a href="<?= url('') ?>">Lihat CV Default</a>
      <a href="<?= url('admin/user_form.php') ?>">+ Tambah User</a>
      <a href="<?= url('logout.php') ?>">Logout</a>
    </div>
  </div>

  <div class="admin-card">
    <h2>Daftar User & CV</h2>
    <table class="admin-table">
      <thead>
        <tr><th>ID</th><th>Username</th><th>Role</th><th>CV</th><th>Default</th><th>URL Publik</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        <?php foreach ($users as $u): ?>
        <tr>
          <td><?= (int)$u['id'] ?></td>
          <td><strong><?= e($u['username']) ?></strong></td>
          <td><?php if ($u['is_admin']): ?><span class="badge-pill badge-admin">Admin</span><?php else: ?><span class="badge-pill badge-user">User</span><?php endif; ?></td>
          <td><?= $u['has_cv'] ? '✅ Ada' : '— Belum diisi' ?></td>
          <td><?php if ($u['is_default']): ?><span class="badge-pill badge-default">★ Default</span><?php else: ?>
                <form method="post" action="<?= url('admin/set_default.php') ?>" style="display:inline;">
                  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                  <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                  <button type="submit" class="btn btn-default">Jadikan Default</button>
                </form>
              <?php endif; ?>
          </td>
          <td><a href="<?= url($u['username']) ?>" target="_blank">/project_cv/<?= e($u['username']) ?></a></td>
          <td>
            <a class="btn btn-edit" href="<?= url('admin/edit_cv.php?id=' . $u['id']) ?>">Edit CV</a>
            <a class="btn btn-edit" href="<?= url('admin/user_form.php?id=' . $u['id']) ?>">Edit User</a>
            <?php if ($u['id'] != $admin['id']): ?>
            <form method="post" action="<?= url('admin/delete_user.php') ?>" style="display:inline;" onsubmit="return confirm('Hapus user ini beserta CV-nya?');">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
              <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
              <button type="submit" class="btn btn-delete">Hapus</button>
            </form>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
