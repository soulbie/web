<?php
/**
 * Cấu hình kết nối Database - Ngọc Thạch Books
 * Database: web | Host: localhost | User: root
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'web');
define('DB_USER', 'root');
define('DB_PASS', 'soulbie');
define('DB_CHARSET', 'utf8mb4');

function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die('<div style="font-family:sans-serif;padding:30px;background:#fff0f0;border-left:5px solid #e74c3c;margin:20px;">
                <h3 style="color:#e74c3c;">⛔ Lỗi kết nối Database</h3>
                <p>' . htmlspecialchars($e->getMessage()) . '</p>
                <p style="color:#666;">Kiểm tra lại thông tin trong <code>db_config.php</code></p>
            </div>');
        }
    }
    return $pdo;
}
?>
