<?php
require_once 'includes/auth_check.php';
require_once '../db_config.php';

$pageTitle    = 'Lịch Sử Mua Hàng';
$pageSubtitle = 'Tra cứu lịch sử mua hàng của từng khách';
$currentPage  = 'lich_su_khach';

$pdo = getDB();

$searchName     = trim($_GET['ten'] ?? '');
$searchSdt      = trim($_GET['sdt'] ?? '');
$khachHangId    = (int)($_GET['khach_hang_id'] ?? 0);

$customers      = [];
$selectedKhach  = null;
$orderHistory   = [];
$tongChiTieu    = 0;

// ===== TÌM KIẾM KHÁCH =====
if ($searchName !== '' || $searchSdt !== '') {
    $where = ['1=1'];
    $params = [];
    if ($searchName !== '') { $where[] = 'ho_ten LIKE ?'; $params[] = "%$searchName%"; }
    if ($searchSdt !== '')  { $where[] = 'so_dien_thoai LIKE ?'; $params[] = "%$searchSdt%"; }
    $stmt = $pdo->prepare("SELECT * FROM khach_hang WHERE " . implode(' AND ', $where) . " ORDER BY ho_ten LIMIT 50");
    $stmt->execute($params);
    $customers = $stmt->fetchAll();

    // Nếu chỉ có 1 kết quả thì tự chọn luôn
    if (count($customers) === 1) {
        $khachHangId = $customers[0]['id'];
    }
}

// ===== XEM LỊCH SỬ THEO khach_hang_id =====
if ($khachHangId > 0) {
    $kStmt = $pdo->prepare("SELECT * FROM khach_hang WHERE id = ?");
    $kStmt->execute([$khachHangId]);
    $selectedKhach = $kStmt->fetch();

    if ($selectedKhach) {
        $hStmt = $pdo->prepare("
            SELECT dh.id, dh.ngay_dat, dh.tong_tien, dh.trang_thai, dh.phuong_thuc_tt,
                   GROUP_CONCAT(s.ten_sach SEPARATOR ', ') AS ds_sach,
                   SUM(ct.so_luong) AS tong_so_luong
            FROM don_hang dh
            LEFT JOIN chi_tiet_don_hang ct ON dh.id = ct.don_hang_id
            LEFT JOIN sach s ON ct.sach_id = s.id
            WHERE dh.khach_hang_id = ?
            GROUP BY dh.id
            ORDER BY dh.ngay_dat DESC
        ");
        $hStmt->execute([$khachHangId]);
        $orderHistory = $hStmt->fetchAll();

        // Tổng chi tiêu (chỉ tính đơn không bị hủy)
        $tongStmt = $pdo->prepare("SELECT COALESCE(SUM(tong_tien),0) FROM don_hang WHERE khach_hang_id = ? AND trang_thai != 'da_huy'");
        $tongStmt->execute([$khachHangId]);
        $tongChiTieu = $tongStmt->fetchColumn();
    }
}

$ttLabels = [
    'Chờ xác nhận' => 'Chờ xác nhận',
    'Đang giao'    => 'Đang giao',
    'Hoàn thành'   => 'Hoàn thành',
    'Đã hủy'       => 'Đã hủy',
];

include 'includes/header.php';
?>

<!-- FORM TÌM KIẾM KHÁCH -->
<div class="admin-card mb-4">
    <div class="admin-card-header">
        <h5><i class="fa-solid fa-user-magnifying-glass me-2" style="color:#e67e22;"></i>Tìm kiếm khách hàng</h5>
    </div>
    <div style="padding:20px 24px;">
        <form method="GET" class="search-form">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label" style="font-size:13px;font-weight:600;color:#3a3f50;">Tên khách hàng</label>
                    <input type="text" name="ten" class="form-control" placeholder="Nhập tên khách..." value="<?= htmlspecialchars($searchName) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label" style="font-size:13px;font-weight:600;color:#3a3f50;">Số điện thoại</label>
                    <input type="text" name="sdt" class="form-control" placeholder="Nhập SĐT..." value="<?= htmlspecialchars($searchSdt) ?>">
                </div>
                <div class="col-md-auto">
                    <button type="submit" class="btn-search"><i class="fa-solid fa-magnifying-glass me-1"></i>Tìm kiếm</button>
                    <a href="lich_su_khach.php" class="btn-reset ms-2">Đặt lại</a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- DANH SÁCH KHÁCH TÌM ĐƯỢC -->
<?php if (!empty($customers) && $khachHangId === 0): ?>
<div class="admin-card mb-4">
    <div class="admin-card-header">
        <h5><i class="fa-solid fa-users me-2" style="color:#e67e22;"></i>Kết quả tìm kiếm: <?= count($customers) ?> khách</h5>
    </div>
    <div class="table-responsive">
        <table class="table admin-table">
            <thead>
                <tr><th>ID</th><th>Họ tên</th><th>SĐT</th><th>Địa chỉ</th><th></th></tr>
            </thead>
            <tbody>
                <?php foreach ($customers as $kh): ?>
                <tr>
                    <td>#<?= $kh['id'] ?></td>
                    <td><strong><?= htmlspecialchars($kh['ho_ten']) ?></strong></td>
                    <td><?= htmlspecialchars($kh['so_dien_thoai'] ?? '') ?></td>
                    <td style="font-size:13px;color:#8e9aaf;"><?= htmlspecialchars(mb_substr($kh['dia_chi']??'',0,50)) ?><?= strlen($kh['dia_chi']??'')>50?'...':'' ?></td>
                    <td><a href="lich_su_khach.php?khach_hang_id=<?= $kh['id'] ?>" class="btn-detail">Xem lịch sử →</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<!-- LỊCH SỬ ĐƠN HÀNG CỦA KHÁCH -->
<?php if ($selectedKhach): ?>

<!-- Thẻ thông tin khách -->
<div class="admin-card mb-4">
    <div style="padding:24px;display:flex;align-items:center;gap:20px;flex-wrap:wrap;">
        <div style="width:64px;height:64px;border-radius:50%;background:linear-gradient(135deg,#e67e22,#d35400);display:flex;align-items:center;justify-content:center;color:white;font-weight:800;font-size:24px;flex-shrink:0;">
            <?= strtoupper(mb_substr($selectedKhach['ho_ten'], 0, 1)) ?>
        </div>
        <div style="flex:1;">
            <h4 style="font-size:20px;font-weight:800;color:#1a1f2e;margin:0;"><?= htmlspecialchars($selectedKhach['ho_ten']) ?></h4>
            <div style="display:flex;gap:20px;margin-top:6px;flex-wrap:wrap;">
                <span style="font-size:14px;color:#8e9aaf;"><i class="fa-solid fa-phone me-1"></i><?= htmlspecialchars($selectedKhach['so_dien_thoai']??'N/A') ?></span>
                <span style="font-size:14px;color:#8e9aaf;"><i class="fa-solid fa-location-dot me-1"></i><?= htmlspecialchars($selectedKhach['dia_chi']??'N/A') ?></span>
            </div>
        </div>
        <div style="display:flex;gap:24px;text-align:center;">
            <div>
                <div style="font-size:28px;font-weight:800;color:#e67e22;"><?= count($orderHistory) ?></div>
                <div style="font-size:12px;color:#8e9aaf;font-weight:600;">Tổng đơn</div>
            </div>
            <div style="width:1px;background:#f0f2f8;"></div>
            <div>
                <div style="font-size:20px;font-weight:800;color:#27ae60;"><?= number_format($tongChiTieu) ?>₫</div>
                <div style="font-size:12px;color:#8e9aaf;font-weight:600;">Tổng chi tiêu</div>
            </div>
        </div>
    </div>
</div>

<!-- Lịch sử đơn -->
<div class="admin-card">
    <div class="admin-card-header">
        <h5><i class="fa-solid fa-clock-rotate-left me-2" style="color:#e67e22;"></i>Lịch sử mua hàng</h5>
    </div>
    <?php if (empty($orderHistory)): ?>
    <div class="empty-state">
        <i class="fa-solid fa-cart-shopping"></i>
        <p>Khách này chưa có đơn hàng nào</p>
    </div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table admin-table">
            <thead>
                <tr><th>#Đơn</th><th>Ngày đặt</th><th>Sản phẩm</th><th>Số lượng</th><th>Tổng tiền</th><th>TT</th><th>Thanh toán</th><th></th></tr>
            </thead>
            <tbody>
                <?php foreach ($orderHistory as $order): ?>
                <tr>
                    <td><strong style="color:#e67e22;">#<?= $order['id'] ?></strong></td>
                    <td style="font-size:13px;color:#8e9aaf;"><?= date('d/m/Y H:i', strtotime($order['ngay_dat'])) ?></td>
                    <td style="font-size:13px;max-width:200px;">
                        <div style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="<?= htmlspecialchars($order['ds_sach']??'') ?>">
                            <?= htmlspecialchars(mb_substr($order['ds_sach']??'',0,60)) ?><?= mb_strlen($order['ds_sach']??'')>60?'...':'' ?>
                        </div>
                    </td>
                    <td style="text-align:center;"><span style="background:#eef2ff;color:#4361ee;padding:3px 10px;border-radius:20px;font-size:13px;font-weight:700;"><?= $order['tong_so_luong'] ?></span></td>
                    <td><strong><?= number_format($order['tong_tien']) ?>₫</strong></td>
                    <td>
                        <?php $tt = $order['trang_thai']; ?>
                        <span class="badge-trang-thai badge-<?= $tt ?>"><?= $ttLabels[$tt]??$tt ?></span>
                    </td>
                    <td style="font-size:13px;"><?= htmlspecialchars($order['phuong_thuc_tt']??'') ?></td>
                    <td><a href="chi_tiet_don_hang.php?id=<?= $order['id'] ?>" class="btn-detail">Chi tiết</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php elseif (($searchName !== '' || $searchSdt !== '') && empty($customers)): ?>
<div style="background:#fff;border-radius:16px;padding:60px 20px;text-align:center;box-shadow:0 4px 20px rgba(0,0,0,0.07);">
    <i class="fa-solid fa-user-slash" style="font-size:48px;color:#ddd;"></i>
    <p style="margin-top:16px;color:#8e9aaf;font-size:15px;">Không tìm thấy khách hàng nào</p>
</div>
<?php elseif ($khachHangId === 0 && $searchName === '' && $searchSdt === ''): ?>
<div style="background:#fff;border-radius:16px;padding:60px 20px;text-align:center;box-shadow:0 4px 20px rgba(0,0,0,0.07);">
    <i class="fa-solid fa-magnifying-glass" style="font-size:48px;color:#ddd;"></i>
    <p style="margin-top:16px;color:#8e9aaf;font-size:15px;">Nhập tên hoặc SĐT để tìm kiếm khách hàng</p>
</div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
