<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check()) {
    $id = (int)($_POST['id'] ?? 0);
    if ($id) {
        $pdo->beginTransaction();
        $pdo->exec('UPDATE users SET is_default = 0');
        $stmt = $pdo->prepare('UPDATE users SET is_default = 1 WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $pdo->commit();
    }
}
header('Location: ' . url('admin/index.php'));
exit;
