<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_POST['id']) ? (int)$_POST['id'] : null);
$editUser = $id ? get_user_by_id($pdo, $id) : null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check()) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $isAdmin = isset($_POST['is_admin']) ? 1 : 0;

    if ($username === '') {
        $error = 'Username wajib diisi.';
    } else {
        try {
            if ($id) {
                if ($password !== '') {
                    $stmt = $pdo->prepare('UPDATE users SET username=:u, password=:p, is_admin=:a WHERE id=:id');
                    $stmt->execute(['u' => $username, 'p' => password_hash($password, PASSWORD_DEFAULT), 'a' => $isAdmin, 'id' => $id]);
                } else {
                    $stmt = $pdo->prepare('UPDATE users SET username=:u, is_admin=:a WHERE id=:id');
                    $stmt->execute(['u' => $username, 'a' => $isAdmin, 'id' => $id]);
                }
            } else {
                if ($password === '') {
                    $error = 'Password wajib diisi untuk user baru.';
                } else {
                    $stmt = $pdo->prepare('INSERT INTO users (username, password, is_admin, is_default) VALUES (:u, :p, :a, 0)');
                    $stmt->execute(['u' => $username, 'p' => password_hash($password, PASSWORD_DEFAULT), 'a' => $isAdmin]);
                }
            }
            if (!$error) {
                header('Location: ' . url('admin/index.php'));
                exit;
            }
        } catch (PDOException $e) {
            $error = str_contains($e->getMessage(), 'Duplicate') ? 'Username sudah digunakan.' : 'Terjadi kesalahan database.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title><?= $editUser ? 'Edit' : 'Tambah' ?> User - Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= url('assets/style.css') ?>">
</head>
<body style="align-items:flex-start; display:block;">
<div class="admin-wrap">
  <div class="admin-nav">
    <div class="brand">⚙️ Admin Panel</div>
    <div><a href="<?= url('admin/index.php') ?>">← Kembali</a></div>
  </div>
  <div class="admin-card" style="max-width:480px;">
    <h2><?= $editUser ? 'Edit User: ' . e($editUser['username']) : 'Tambah User Baru' ?></h2>
    <?php if ($error): ?><div class="auth-error"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <?php if ($id): ?><input type="hidden" name="id" value="<?= (int)$id ?>"><?php endif; ?>
      <label>Username</label>
      <input name="username" value="<?= e($editUser['username'] ?? '') ?>" required>
      <label>Password <?= $editUser ? '(kosongkan jika tidak diubah)' : '' ?></label>
      <input type="password" name="password" <?= $editUser ? '' : 'required' ?>>
      <label style="display:flex; align-items:center; gap:8px;">
        <input type="checkbox" name="is_admin" style="width:auto; margin:0;" <?= !empty($editUser['is_admin']) ? 'checked' : '' ?>>
        Jadikan Admin
      </label>
      <button type="submit" class="btn btn-primary" style="margin-top:8px;">Simpan</button>
    </form>
  </div>
</div>
</body>
</html>
