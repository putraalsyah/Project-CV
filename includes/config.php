<?php
/**
 * config.php
 * Konfigurasi koneksi database (PDO + MySQL)
 * Sesuaikan DB_HOST / DB_NAME / DB_USER / DB_PASS dengan environment Anda (XAMPP/Laragon default: user=root, pass=kosong)
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'project_cv');
define('DB_USER', 'root');
define('DB_PASS', '');

// Base path aplikasi, dipakai untuk membangun URL (tanpa trailing slash)
// Contoh: jika diakses di http://localhost/project_cv maka isi '/project_cv'
define('BASE_PATH', '/project_cv');

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die('Koneksi database gagal: ' . htmlspecialchars($e->getMessage()) .
        '<br>Pastikan Anda sudah membuat database "project_cv" dan mengimpor file database.sql');
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
