<?php
/**
 * SETUP SCRIPT - Chỉ chạy 1 lần để tạo bảng users
 * Sau khi chạy xong, XÓA file này đi hoặc đổi tên!
 * Truy cập: http://localhost/Web2/setup.php
 */
require_once 'db_config.php';

$messages = [];
$success = true;

try {
    $pdo = getDB();

    // Tạo bảng users
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `users` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `username` VARCHAR(50) UNIQUE NOT NULL,
            `password` VARCHAR(255) NOT NULL,
            `ho_ten` VARCHAR(100) DEFAULT NULL,
            `role` ENUM('admin', 'customer') NOT NULL DEFAULT 'customer',
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    $messages[] = ['type' => 'success', 'text' => '✅ Tạo bảng <code>users</code> thành công!'];

    // Kiểm tra đã có admin chưa
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = 'admin'");
    $stmt->execute();
    $count = $stmt->fetchColumn();

    if ($count == 0) {
        $hashedPassword = password_hash('Admin@123', PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("INSERT INTO users (username, password, ho_ten, role) VALUES (?, ?, ?, 'admin')");
        $stmt->execute(['admin', $hashedPassword, 'Quản Trị Viên']);
        $messages[] = ['type' => 'success', 'text' => '✅ Tạo tài khoản admin thành công! <br>&nbsp;&nbsp;&nbsp;Username: <strong>admin</strong> | Password: <strong>Admin@123</strong>'];
    } else {
        $messages[] = ['type' => 'info', 'text' => 'ℹ️ Tài khoản admin đã tồn tại, bỏ qua bước này.'];
    }

} catch (PDOException $e) {
    $success = false;
    $messages[] = ['type' => 'error', 'text' => '❌ Lỗi: ' . htmlspecialchars($e->getMessage())];
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Setup - Ngọc Thạch Books</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #f5f6fa; display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 20px; }
        .card { background: #fff; border-radius: 16px; padding: 40px; max-width: 600px; width: 100%; box-shadow: 0 10px 40px rgba(0,0,0,0.12); }
        .logo { font-size: 28px; font-weight: 800; color: #e67e22; margin-bottom: 8px; }
        h2 { color: #2c3e50; font-size: 20px; margin-bottom: 25px; border-bottom: 2px solid #f0f0f0; padding-bottom: 15px; }
        .msg { padding: 14px 18px; border-radius: 10px; margin-bottom: 12px; font-size: 15px; line-height: 1.6; }
        .msg.success { background: #e8f5e9; border-left: 4px solid #27ae60; color: #1e7e34; }
        .msg.info { background: #e3f2fd; border-left: 4px solid #2196f3; color: #0d47a1; }
        .msg.error { background: #ffebee; border-left: 4px solid #e74c3c; color: #c0392b; }
        .warning-box { background: #fff8e1; border: 2px dashed #f39c12; border-radius: 10px; padding: 18px; margin-top: 20px; }
        .warning-box p { color: #856404; font-size: 14px; line-height: 1.7; }
        .btn { display: inline-block; margin-top: 20px; padding: 12px 30px; background: #e67e22; color: white; text-decoration: none; border-radius: 30px; font-weight: bold; font-size: 15px; transition: 0.3s; }
        .btn:hover { background: #d35400; }
    </style>
</head>
<body>
<div class="card">
    <div class="logo">📚 NgọcThạch Books</div>
    <h2>🔧 Thiết lập Hệ thống</h2>
    
    <?php foreach ($messages as $msg): ?>
        <div class="msg <?= $msg['type'] ?>"><?= $msg['text'] ?></div>
    <?php endforeach; ?>

    <?php if ($success): ?>
    <div class="warning-box">
        <p>⚠️ <strong>Quan trọng:</strong> Sau khi setup xong, hãy <strong>xóa file <code>setup.php</code></strong> này khỏi server để bảo mật!</p>
        <p style="margin-top:8px;">🔐 Tài khoản admin mặc định:<br>
            &nbsp;&nbsp;• Username: <strong>admin</strong><br>
            &nbsp;&nbsp;• Password: <strong>Admin@123</strong><br>
            (Đổi mật khẩu sau khi đăng nhập lần đầu)
        </p>
    </div>
    <a href="login.php" class="btn">🚀 Đến trang Đăng nhập</a>
    <?php endif; ?>
</div>
</body>
</html>
