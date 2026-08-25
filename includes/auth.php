<?php
/**
 * auth.php
 * Fungsi-fungsi terkait autentikasi & otorisasi (session based)
 */
require_once __DIR__ . '/config.php';

function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool {
    return isset($_SESSION['user']);
}

function is_admin(): bool {
    return is_logged_in() && (int)($_SESSION['user']['is_admin'] ?? 0) === 1;
}

function require_login(string $redirectTo = 'login.php'): void {
    if (!is_logged_in()) {
        header('Location: ' . BASE_PATH . '/' . $redirectTo);
        exit;
    }
}

function require_admin(): void {
    if (!is_logged_in() || !is_admin()) {
        header('Location: ' . BASE_PATH . '/login.php?msg=admin_only');
        exit;
    }
}

function attempt_login(PDO $pdo, string $username, string $password): ?array {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = :u LIMIT 1');
    $stmt->execute(['u' => $username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        unset($user['password']); // jangan simpan hash di session
        $_SESSION['user'] = $user;
        return $user;
    }
    return null;
}

function do_logout(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_check(): bool {
    return isset($_POST['csrf_token'], $_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
}
