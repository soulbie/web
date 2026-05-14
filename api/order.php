<?php
/**
 * API Tạo Đơn Hàng
 * POST /api/order.php
 * Body JSON: { ho_ten, so_dien_thoai, dia_chi, phuong_thuc_tt, items: [{sach_id, ten_sach, so_luong, don_gia}] }
 */
if (session_status() === PHP_SESSION_NONE) session_start();
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

// Chỉ chấp nhận POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Method not allowed']);
    exit;
}

require_once '../db_config.php';

// Đọc JSON body
$body = json_decode(file_get_contents('php://input'), true);

if (!$body) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => 'Dữ liệu không hợp lệ']);
    exit;
}

// Validate dữ liệu bắt buộc
$hoTen      = trim($body['ho_ten'] ?? '');
$soDt       = trim($body['so_dien_thoai'] ?? '');
$diaChi     = trim($body['dia_chi'] ?? '');
$phuongThuc = $body['phuong_thuc_tt'] ?? 'cod';
$items      = $body['items'] ?? [];

if (!$hoTen || !$soDt || !$diaChi) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => 'Vui lòng nhập đầy đủ Tên, SĐT và Địa chỉ']);
    exit;
}
if (empty($items)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => 'Giỏ hàng trống']);
    exit;
}

// Validate SĐT
if (!preg_match('/^(0|\+84)[0-9]{8,10}$/', $soDt)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => 'Số điện thoại không hợp lệ']);
    exit;
}

try {
    $pdo = getDB();
    $pdo->beginTransaction();

    // ===== 1. TÌM HOẶC TẠO KHÁCH HÀNG =====
    $kStmt = $pdo->prepare("SELECT id FROM khach_hang WHERE so_dien_thoai = ?");
    $kStmt->execute([$soDt]);
    $khachHang = $kStmt->fetch();

    if ($khachHang) {
        // Cập nhật tên và địa chỉ mới nhất
        $pdo->prepare("UPDATE khach_hang SET ho_ten = ?, dia_chi = ? WHERE id = ?")
            ->execute([$hoTen, $diaChi, $khachHang['id']]);
        $khachHangId = $khachHang['id'];
    } else {
        // Tạo khách hàng mới
        $pdo->prepare("INSERT INTO khach_hang (ho_ten, so_dien_thoai, dia_chi) VALUES (?, ?, ?)")
            ->execute([$hoTen, $soDt, $diaChi]);
        $khachHangId = $pdo->lastInsertId();
    }

    // ===== 2. TÍNH TỔNG TIỀN =====
    $tongTien = 0;
    foreach ($items as $item) {
        $tongTien += (int)($item['don_gia'] ?? 0) * (int)($item['so_luong'] ?? 1);
    }

    // ===== 3. TẠO ĐƠN HÀNG =====
    $pdo->prepare("
        INSERT INTO don_hang (khach_hang_id, ngay_dat, tong_tien, trang_thai, phuong_thuc_tt)
        VALUES (?, NOW(), ?, 'Chờ xác nhận', ?)
    ")->execute([$khachHangId, $tongTien, $phuongThuc]);
    $donHangId = $pdo->lastInsertId();

    // ===== 4. TẠO CHI TIẾT ĐƠN HÀNG =====
    $ctStmt = $pdo->prepare("
        INSERT INTO chi_tiet_don_hang (don_hang_id, sach_id, so_luong, don_gia)
        VALUES (?, ?, ?, ?)
    ");

    foreach ($items as $item) {
        $sachId  = (int)($item['sach_id'] ?? 0);
        $soLuong = max(1, (int)($item['so_luong'] ?? 1));
        $donGia  = (int)($item['don_gia'] ?? 0);
        $tenSach = trim($item['ten_sach'] ?? '');

        // Tìm sach_id theo tên trong DB (ưu tiên hơn ID từ JS vì JS và DB không đồng bộ)
        if ($tenSach !== '') {
            $findStmt = $pdo->prepare("SELECT id FROM sach WHERE ten_sach LIKE ? LIMIT 1");
            $findStmt->execute(['%' . $tenSach . '%']);
            $found = $findStmt->fetch();
            if ($found) {
                $sachId = $found['id'];
            }
        }

        // Fallback: kiểm tra sachId có tồn tại trong DB không
        if ($sachId > 0) {
            $checkStmt = $pdo->prepare("SELECT id FROM sach WHERE id = ?");
            $checkStmt->execute([$sachId]);
            if (!$checkStmt->fetch()) {
                $sachId = 0; // ID không tồn tại, bỏ qua
            }
        }

        if ($sachId > 0) {
            $ctStmt->execute([$donHangId, $sachId, $soLuong, $donGia]);
        }
    }


    $pdo->commit();

    echo json_encode([
        'ok'       => true,
        'order_id' => $donHangId,
        'message'  => "Đặt hàng thành công! Mã đơn hàng của bạn là #$donHangId",
    ], JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Lỗi hệ thống: ' . $e->getMessage()]);
}
?>
