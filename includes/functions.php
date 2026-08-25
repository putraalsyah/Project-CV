<?php
/**
 * functions.php
 * Fungsi bantu untuk mengambil / menyimpan data CV
 */
require_once __DIR__ . '/config.php';

function url(string $path = ''): string {
    return BASE_PATH . '/' . ltrim($path, '/');
}

function get_user_by_username(PDO $pdo, string $username): ?array {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = :u LIMIT 1');
    $stmt->execute(['u' => $username]);
    $u = $stmt->fetch();
    return $u ?: null;
}

function get_user_by_id(PDO $pdo, int $id): ?array {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $id]);
    $u = $stmt->fetch();
    return $u ?: null;
}

function get_default_user(PDO $pdo): ?array {
    $stmt = $pdo->query('SELECT * FROM users WHERE is_default = 1 LIMIT 1');
    $u = $stmt->fetch();
    return $u ?: null;
}

function get_cv_by_user_id(PDO $pdo, int $userId): ?array {
    $stmt = $pdo->prepare('SELECT * FROM cv_data WHERE user_id = :id LIMIT 1');
    $stmt->execute(['id' => $userId]);
    $cv = $stmt->fetch();
    if (!$cv) return null;

    foreach (['pendidikan', 'pengalaman', 'keahlian'] as $jsonField) {
        $cv[$jsonField] = json_decode($cv[$jsonField] ?? '[]', true) ?: [];
    }
    return $cv;
}

function save_cv(PDO $pdo, int $userId, array $data): void {
    $existing = get_cv_by_user_id($pdo, $userId);

    $fields = [
        'nama_lengkap'   => $data['nama_lengkap'] ?? '',
        'subtitle'       => $data['subtitle'] ?? '',
        'tempat_lahir'   => $data['tempat_lahir'] ?? '',
        'tanggal_lahir'  => $data['tanggal_lahir'] ?? '',
        'jenis_kelamin'  => $data['jenis_kelamin'] ?? '',
        'status'         => $data['status'] ?? '',
        'alamat'         => $data['alamat'] ?? '',
        'telepon'        => $data['telepon'] ?? '',
        'email'          => $data['email'] ?? '',
        'tagline'        => $data['tagline'] ?? '',
        'pendidikan'     => json_encode($data['pendidikan'] ?? [], JSON_UNESCAPED_UNICODE),
        'pengalaman'     => json_encode($data['pengalaman'] ?? [], JSON_UNESCAPED_UNICODE),
        'keahlian'       => json_encode($data['keahlian'] ?? [], JSON_UNESCAPED_UNICODE),
    ];

    if ($existing) {
        $set = implode(', ', array_map(fn($k) => "$k = :$k", array_keys($fields)));
        $stmt = $pdo->prepare("UPDATE cv_data SET $set WHERE user_id = :user_id");
        $fields['user_id'] = $userId;
        $stmt->execute($fields);
    } else {
        $fields['user_id'] = $userId;
        $cols = implode(', ', array_keys($fields));
        $placeholders = implode(', ', array_map(fn($k) => ":$k", array_keys($fields)));
        $stmt = $pdo->prepare("INSERT INTO cv_data ($cols) VALUES ($placeholders)");
        $stmt->execute($fields);
    }
}

function e(?string $str): string {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

function initials(string $name): string {
    $parts = preg_split('/\s+/', trim($name));
    $ini = '';
    foreach (array_slice($parts, 0, 2) as $p) {
        if ($p !== '') {
            $ini .= strtoupper(substr($p, 0, 1));
        }
    }
    return $ini !== '' ? $ini : '?';
}
