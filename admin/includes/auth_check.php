<?php
/**
 * Auth Guard - Include ở đầu mỗi trang admin
 * Kiểm tra session + role, nếu không hợp lệ thì redirect về login
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}
?>
