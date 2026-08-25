<?php
/**
 * index.php
 * - http://localhost/project_cv/           -> tampilkan CV default (ditentukan Admin)
 * - http://localhost/project_cv/{username}  -> tampilkan CV milik {username} (via .htaccess rewrite)
 */
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$usernameParam = $_GET['user'] ?? null;

if ($usernameParam) {
    $user = get_user_by_username($pdo, $usernameParam);
} else {
    $user = get_default_user($pdo);
}

if (!$user) {
    http_response_code(404);
    ?>
    <!DOCTYPE html><html lang="id"><head><meta charset="UTF-8">
    <title>CV Tidak Ditemukan</title>
    <link rel="stylesheet" href="<?= url('assets/style.css') ?>"></head>
    <body>
      <div class="not-found">
        <h1>404</h1>
        <p>CV dengan username "<?= e($usernameParam ?? '') ?>" tidak ditemukan, atau belum ada CV default yang diatur Admin.</p>
        <p style="margin-top:16px;"><a href="<?= url('login.php') ?>">Login</a> · <a href="<?= url('') ?>">Beranda</a></p>
      </div>
    </body></html>
    <?php
    exit;
}

$cv = get_cv_by_user_id($pdo, (int)$user['id']);

if (!$cv) {
    $cv = ['nama_lengkap' => $user['username']];
}

require __DIR__ . '/templates/cv_template.php';
