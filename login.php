<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$error = null;
$msg = $_GET['msg'] ?? null;

if (is_logged_in()) {
    $u = current_user();
    header('Location: ' . url(is_admin() ? 'admin/index.php' : $u['username']));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check()) {
        $error = 'Sesi tidak valid, silakan coba lagi.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $user = attempt_login($pdo, $username, $password);

        if ($user) {
            header('Location: ' . url($user['is_admin'] ? 'admin/index.php' : $user['username']));
            exit;
        } else {
            $error = 'Username atau password salah.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Aplikasi CV</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= url('assets/style.css') ?>">
</head>
<body style="align-items:center;">
  <div class="auth-wrap">
    <h1>Masuk</h1>
    <p class="hint">Login untuk mengelola CV Anda.</p>

    <?php if ($error): ?><div class="auth-error"><?= e($error) ?></div><?php endif; ?>
    <?php if ($msg === 'admin_only'): ?><div class="auth-error">Halaman tersebut khusus Admin.</div><?php endif; ?>
    <?php if ($msg === 'logout'): ?><div class="auth-msg">Anda berhasil logout.</div><?php endif; ?>

    <form method="post">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <label for="username">Username</label>
      <input type="text" id="username" name="username" required autofocus>
      <label for="password">Password</label>
      <input type="password" id="password" name="password" required>
      <button type="submit">Login</button>
    </form>
    <p style="margin-top:18px; font-size:12px; color:var(--muted);">
      Belum punya CV? Hubungi Admin untuk dibuatkan akun.<br>
      <a href="<?= url('') ?>" style="color:var(--accent);">← Kembali ke Beranda</a>
    </p>
  </div>
</body>
</html>
