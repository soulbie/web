<?php
require_once 'includes/auth_check.php';
require_once '../db_config.php';

$pageTitle    = 'Chi Tiết Đơn Hàng';
$pageSubtitle = 'Thông tin đầy đủ của đơn hàng';
$currentPage  = 'don_hang';

$pdo = getDB();

$orderId = (int)($_GET['id'] ?? 0);
if ($orderId <= 0) {
    header('Location: don_hang.php');
    exit;
}

// Thông tin đơn hàng + khách hàng
$stmt = $pdo->prepare("
    SELECT dh.*, kh.ho_ten AS ten_khach, kh.so_dien_thoai, kh.dia_chi
    FROM don_hang dh
    LEFT JOIN khach_hang kh ON dh.khach_hang_id = kh.id
    WHERE dh.id = ?
");
$stmt->execute([$orderId]);
$order = $stmt->fetch();

if (!$order) {
    echo '<div style="padding:40px;text-align:center;font-family:sans-serif;"><h3>❌ Không tìm thấy đơn hàng #' . $orderId . '</h3><a href="don_hang.php">← Quay lại</a></div>';
    exit;
}

// Chi tiết sản phẩm trong đơn
$detailStmt = $pdo->prepare("
    SELECT ct.so_luong, ct.don_gia,
           s.ten_sach, s.tac_gia, s.anh_bia,
           (ct.so_luong * ct.don_gia) AS thanh_tien
    FROM chi_tiet_don_hang ct
    JOIN sach s ON ct.sach_id = s.id
    WHERE ct.don_hang_id = ?
");
$detailStmt->execute([$orderId]);
$details = $detailStmt->fetchAll();

// Tổng số lượng
$totalQty = array_sum(array_column($details, 'so_luong'));

$ttLabels = [
    'Chờ xác nhận' => 'Chờ xác nhận',
    'Đang giao'    => 'Đang giao',
    'Hoàn thành'   => 'Hoàn thành',
    'Đã hủy'       => 'Đã hủy',
];
$ttColors = [
    'Chờ xác nhận' => '#f39c12',
    'Đang giao'    => '#2196f3',
    'Hoàn thành'   => '#27ae60',
    'Đã hủy'       => '#e74c3c',
];

include 'includes/header.php';
?>

<!-- BREADCRUMB -->
<nav style="margin-bottom:20px;">
    <a href="don_hang.php" style="color:#8e9aaf;text-decoration:none;font-size:14px;">
        <i class="fa-solid fa-arrow-left me-1"></i> Quay lại danh sách đơn hàng
    </a>
</nav>

<div class="row g-4">
    <!-- CỘT TRÁI: Thông tin đơn + Sản phẩm -->
    <div class="col-lg-8">

        <!-- Tiêu đề đơn hàng -->
        <div class="admin-card mb-4">
            <div style="padding:24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
                <div>
                    <h4 style="font-size:22px;font-weight:800;color:#1a1f2e;margin:0;">
                        Đơn hàng <span style="color:#e67e22;">#<?= $order['id'] ?></span>
                    </h4>
                    <p style="font-size:13px;color:#8e9aaf;margin:4px 0 0;">
                        <i class="fa-regular fa-calendar me-1"></i>
                        Đặt lúc <?= date('H:i - d/m/Y', strtotime($order['ngay_dat'])) ?>
                    </p>
                </div>
                <div style="display:flex;gap:12px;align-items:center;">
                    <span style="padding:8px 20px;border-radius:30px;font-weight:700;font-size:14px;
                        background: <?php $tt=$order['trang_thai']; echo ($ttColors[$tt]??'#666').'22'; ?>;
                        color: <?= $ttColors[$tt]??'#666' ?>;">
                        <?= $ttLabels[$tt] ?? $tt ?>
                    </span>
                    <button type="button" class="btn-search" onclick="openStatusModal(<?= $order['id'] ?>, '<?= $order['trang_thai'] ?>')">
                        <i class="fa-solid fa-pen-to-square me-1"></i>Cập nhật
                    </button>
                </div>
            </div>
        </div>

        <!-- Danh sách sản phẩm -->
        <div class="admin-card mb-4">
            <div class="admin-card-header">
                <h5><i class="fa-solid fa-book me-2" style="color:#e67e22;"></i>Sản phẩm trong đơn</h5>
                <span style="background:#eef2ff;color:#4361ee;padding:5px 14px;border-radius:20px;font-size:13px;font-weight:700;">
                    <?= $totalQty ?> cuốn
                </span>
            </div>
            <?php if (empty($details)): ?>
            <div class="empty-state">
                <i class="fa-solid fa-box-open"></i><p>Không có sản phẩm</p>
            </div>
            <?php else: ?>
            <div style="padding:0;">
                <?php foreach ($details as $i => $item): ?>
                <div style="display:flex;align-items:center;gap:16px;padding:18px 24px;border-bottom:1px solid #f0f2f8;<?= $i===count($details)-1?'border-bottom:none':'' ?>">
                    <?php if ($item['anh_bia']): ?>
                    <img src="<?= htmlspecialchars($item['anh_bia']) ?>" alt="" style="width:60px;height:80px;object-fit:cover;border-radius:8px;box-shadow:0 4px 10px rgba(0,0,0,0.1);">
                    <?php else: ?>
                    <div style="width:60px;height:80px;border-radius:8px;background:#f4f6fb;display:flex;align-items:center;justify-content:center;color:#ccc;font-size:24px;">📚</div>
                    <?php endif; ?>
                    <div style="flex:1;">
                        <div style="font-weight:700;color:#1a1f2e;font-size:15px;margin-bottom:4px;"><?= htmlspecialchars($item['ten_sach']) ?></div>
                        <div style="font-size:13px;color:#8e9aaf;">Tác giả: <?= htmlspecialchars($item['tac_gia'] ?? '') ?></div>
                        <div style="font-size:13px;color:#8e9aaf;margin-top:2px;">
                            Đơn giá: <strong style="color:#e67e22;"><?= number_format($item['don_gia']) ?>₫</strong>
                            × <?= $item['so_luong'] ?> cuốn
                        </div>
                    </div>
                    <div style="text-align:right;">
                        <div style="font-size:18px;font-weight:800;color:#1a1f2e;"><?= number_format($item['thanh_tien']) ?>₫</div>
                    </div>
                </div>
                <?php endforeach; ?>

                <!-- Tổng cộng -->
                <div style="padding:18px 24px;background:#fafbff;border-top:2px solid #edf0f7;display:flex;justify-content:flex-end;align-items:center;gap:20px;">
                    <span style="font-size:15px;color:#8e9aaf;font-weight:600;">Tổng cộng:</span>
                    <span style="font-size:24px;font-weight:800;color:#e67e22;"><?= number_format($order['tong_tien']) ?>₫</span>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- CỘT PHẢI: Thông tin khách + Thanh toán -->
    <div class="col-lg-4">

        <!-- Thông tin khách hàng -->
        <div class="admin-card mb-4">
            <div class="admin-card-header">
                <h5><i class="fa-solid fa-user me-2" style="color:#e67e22;"></i>Thông tin khách hàng</h5>
                <?php if ($order['khach_hang_id']): ?>
                <a href="lich_su_khach.php?khach_hang_id=<?= $order['khach_hang_id'] ?>" class="btn-detail">Lịch sử →</a>
                <?php endif; ?>
            </div>
            <div style="padding:20px;">
                <?php if ($order['ten_khach']): ?>
                <div style="display:flex;align-items:center;gap:14px;margin-bottom:18px;">
                    <div style="width:48px;height:48px;border-radius:50%;background:linear-gradient(135deg,#e67e22,#d35400);display:flex;align-items:center;justify-content:center;color:white;font-weight:800;font-size:18px;">
                        <?= strtoupper(mb_substr($order['ten_khach'], 0, 1)) ?>
                    </div>
                    <div>
                        <div style="font-weight:700;color:#1a1f2e;font-size:16px;"><?= htmlspecialchars($order['ten_khach']) ?></div>
                        <div style="font-size:12px;color:#8e9aaf;">Khách hàng ID #<?= $order['khach_hang_id'] ?></div>
                    </div>
                </div>
                <div style="display:flex;flex-direction:column;gap:12px;">
                    <div style="display:flex;align-items:flex-start;gap:10px;font-size:14px;">
                        <i class="fa-solid fa-phone" style="color:#e67e22;margin-top:2px;width:16px;"></i>
                        <span><?= htmlspecialchars($order['so_dien_thoai'] ?? 'Chưa có') ?></span>
                    </div>
                    <div style="display:flex;align-items:flex-start;gap:10px;font-size:14px;">
                        <i class="fa-solid fa-location-dot" style="color:#e67e22;margin-top:2px;width:16px;"></i>
                        <span><?= htmlspecialchars($order['dia_chi'] ?? 'Chưa có') ?></span>
                    </div>
                </div>
                <?php else: ?>
                <div style="text-align:center;color:#8e9aaf;padding:20px 0;">
                    <i class="fa-solid fa-user-slash" style="font-size:32px;opacity:0.3;"></i>
                    <p style="margin-top:10px;">Không có thông tin khách hàng</p>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Thông tin thanh toán -->
        <div class="admin-card">
            <div class="admin-card-header">
                <h5><i class="fa-solid fa-credit-card me-2" style="color:#e67e22;"></i>Thanh toán</h5>
            </div>
            <div style="padding:20px;display:flex;flex-direction:column;gap:14px;">
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span style="font-size:14px;color:#8e9aaf;">Phương thức</span>
                    <span style="font-weight:600;font-size:14px;"><?= htmlspecialchars($order['phuong_thuc_tt'] ?? 'N/A') ?></span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span style="font-size:14px;color:#8e9aaf;">Trạng thái đơn</span>
                    <?php $tt=$order['trang_thai']; ?>
                    <span class="badge-trang-thai badge-<?= $tt ?>"><?= $ttLabels[$tt]??$tt ?></span>
                </div>
                <div style="border-top:2px solid #f0f2f8;padding-top:14px;display:flex;justify-content:space-between;align-items:center;">
                    <span style="font-size:15px;font-weight:700;color:#1a1f2e;">Tổng thanh toán</span>
                    <span style="font-size:20px;font-weight:800;color:#e67e22;"><?= number_format($order['tong_tien']) ?>₫</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL CẬP NHẬT TRẠNG THÁI -->
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:16px;border:none;box-shadow:0 20px 60px rgba(0,0,0,0.2);">
            <div class="modal-header" style="border-bottom:1px solid #f0f2f8;padding:20px 24px;">
                <h5 class="modal-title fw-bold" style="color:#1a1f2e;">
                    <i class="fa-solid fa-pen-to-square me-2" style="color:#e67e22;"></i>
                    Cập nhật trạng thái đơn #<?= $orderId ?>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="don_hang.php">
                <input type="hidden" name="update_status" value="1">
                <input type="hidden" name="order_id" value="<?= $orderId ?>">
                <div class="modal-body" style="padding:24px;">
                    <label class="form-label fw-bold mb-2" style="color:#3a3f50;">Trạng thái mới</label>
                    <select name="new_status" id="modal-status-select" class="form-select" style="border:2px solid #edf0f7;border-radius:10px;padding:12px 16px;font-size:15px;">
                        <?php foreach ($ttLabels as $val => $lbl): ?>
                        <option value="<?= $val ?>" <?= $order['trang_thai']===$val?'selected':'' ?>><?= $lbl ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="modal-footer" style="border-top:1px solid #f0f2f8;padding:16px 24px;">
                    <button type="button" class="btn-reset" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn-search ms-2"><i class="fa-solid fa-check me-1"></i>Lưu</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
function openStatusModal(orderId, currentStatus) {
    document.getElementById('modal-status-select').value = currentStatus;
    new bootstrap.Modal(document.getElementById('statusModal')).show();
}
</script>

<?php include 'includes/footer.php'; ?>
