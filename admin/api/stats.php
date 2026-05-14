<?php
/**
 * API Real-time - Trả về JSON stats + đơn hàng mới
 * Gọi bởi Dashboard AJAX polling
 */
if (session_status() === PHP_SESSION_NONE) session_start();
header('Content-Type: application/json; charset=utf-8');

// Auth check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

require_once '../../db_config.php';

try {
    $pdo = getDB();

    // === THỐNG KÊ TỔNG QUAN ===
    $totalOrders   = (int)$pdo->query("SELECT COUNT(*) FROM don_hang")->fetchColumn();
    $totalRevenue  = (int)$pdo->query("SELECT COALESCE(SUM(tong_tien),0) FROM don_hang WHERE trang_thai != 'Đã hủy'")->fetchColumn();
    $todayOrders   = (int)$pdo->query("SELECT COUNT(*) FROM don_hang WHERE DATE(ngay_dat) = CURDATE()")->fetchColumn();
    $pendingOrders = (int)$pdo->query("SELECT COUNT(*) FROM don_hang WHERE trang_thai = 'Chờ xác nhận'")->fetchColumn();
    $totalCustomers= (int)$pdo->query("SELECT COUNT(*) FROM khach_hang")->fetchColumn();

    // === ĐƠN HÀNG MỚI (kể từ timestamp cuối cùng client gửi lên) ===
    $since = isset($_GET['since']) ? (int)$_GET['since'] : 0;
    $newOrders = [];

    if ($since > 0) {
        $stmt = $pdo->prepare("
            SELECT dh.id, dh.tong_tien, dh.trang_thai,
                   kh.ho_ten AS ten_khach
            FROM don_hang dh
            LEFT JOIN khach_hang kh ON dh.khach_hang_id = kh.id
            WHERE UNIX_TIMESTAMP(dh.ngay_dat) > ?
            ORDER BY dh.ngay_dat DESC
        ");
        $stmt->execute([$since]);
        $newOrders = $stmt->fetchAll();
    }

    // === 10 ĐƠN HÀNG GẦN NHẤT ===
    $recentOrders = $pdo->query("
        SELECT dh.id, dh.ngay_dat, dh.tong_tien, dh.trang_thai, dh.phuong_thuc_tt,
               kh.ho_ten AS ten_khach
        FROM don_hang dh
        LEFT JOIN khach_hang kh ON dh.khach_hang_id = kh.id
        ORDER BY dh.ngay_dat DESC
        LIMIT 10
    ")->fetchAll();

    echo json_encode([
        'ok'        => true,
        'timestamp' => time(),
        'stats' => [
            'total_orders'    => $totalOrders,
            'total_revenue'   => $totalRevenue,
            'today_orders'    => $todayOrders,
            'pending_orders'  => $pendingOrders,
            'total_customers' => $totalCustomers,
        ],
        'new_orders'    => $newOrders,
        'recent_orders' => $recentOrders,
    ], JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>
