<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check()) {
    $id = (int)($_POST['id'] ?? 0);
    $admin = current_user();
    if ($id && $id !== (int)$admin['id']) {
        $stmt = $pdo->prepare('DELETE FROM users WHERE id = :id');
        $stmt->execute(['id' => $id]); // cv_data ikut terhapus via ON DELETE CASCADE
    }
}
header('Location: ' . url('admin/index.php'));
exit;
