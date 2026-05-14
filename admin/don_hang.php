<?php
require_once 'includes/auth_check.php';
require_once '../db_config.php';

$pageTitle    = 'Tra Cứu Đơn Hàng';
$pageSubtitle = 'Tìm kiếm và quản lý đơn hàng';
$currentPage  = 'don_hang';

$pdo = getDB();

// ===== PHÂN TRANG =====
$perPage = 15;
$page    = max(1, (int)($_GET['page'] ?? 1));
$offset  = ($page - 1) * $perPage;

// ===== TỪ KHÓA TÌM KIẾM =====
$searchId     = trim($_GET['id'] ?? '');
$searchKhach  = trim($_GET['khach'] ?? '');
$searchSdt    = trim($_GET['sdt'] ?? '');
$searchTrangThai = $_GET['trang_thai'] ?? '';
$searchTuNgay = $_GET['tu_ngay'] ?? '';
$searchDenNgay= $_GET['den_ngay'] ?? '';

// ===== XÂY DỰNG QUERY =====
$where = ['1=1'];
$params = [];

if ($searchId !== '') {
    $where[] = 'dh.id = ?';
    $params[] = (int)$searchId;
}
if ($searchKhach !== '') {
    $where[] = 'kh.ho_ten LIKE ?';
    $params[] = "%$searchKhach%";
}
if ($searchSdt !== '') {
    $where[] = 'kh.so_dien_thoai LIKE ?';
    $params[] = "%$searchSdt%";
}
if ($searchTrangThai !== '') {
    $where[] = 'dh.trang_thai = ?';
    $params[] = $searchTrangThai;
}
if ($searchTuNgay !== '') {
    $where[] = 'DATE(dh.ngay_dat) >= ?';
    $params[] = $searchTuNgay;
}
if ($searchDenNgay !== '') {
    $where[] = 'DATE(dh.ngay_dat) <= ?';
    $params[] = $searchDenNgay;
}

$whereStr = implode(' AND ', $where);

// Đếm tổng
$countStmt = $pdo->prepare("
    SELECT COUNT(*) FROM don_hang dh
    LEFT JOIN khach_hang kh ON dh.khach_hang_id = kh.id
    WHERE $whereStr
");
$countStmt->execute($params);
$totalRows = $countStmt->fetchColumn();
$totalPages = ceil($totalRows / $perPage);

// Lấy dữ liệu
$stmt = $pdo->prepare("
    SELECT dh.id, dh.ngay_dat, dh.tong_tien, dh.trang_thai, dh.phuong_thuc_tt,
           kh.ho_ten AS ten_khach, kh.so_dien_thoai, kh.dia_chi,
           COUNT(ct.sach_id) AS so_san_pham
    FROM don_hang dh
    LEFT JOIN khach_hang kh ON dh.khach_hang_id = kh.id
    LEFT JOIN chi_tiet_don_hang ct ON dh.id = ct.don_hang_id
    WHERE $whereStr
    GROUP BY dh.id
    ORDER BY dh.ngay_dat DESC
    LIMIT $perPage OFFSET $offset
");
$stmt->execute($params);
$orders = $stmt->fetchAll();

// ===== CẬP NHẬT TRẠNG THÁI =====
$updateMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $orderId    = (int)$_POST['order_id'];
    $newStatus  = $_POST['new_status'];
    $allowed    = ['Chờ xác nhận', 'Đang giao', 'Hoàn thành', 'Đã hủy'];
    if (in_array($newStatus, $allowed)) {
        $upStmt = $pdo->prepare("UPDATE don_hang SET trang_thai = ? WHERE id = ?");
        $upStmt->execute([$newStatus, $orderId]);
        $updateMsg = "✅ Đã cập nhật trạng thái đơn #$orderId thành công!";
        header("Location: don_hang.php?" . http_build_query(array_filter([
            'id'=> $searchId, 'khach'=> $searchKhach, 'sdt'=> $searchSdt,
            'trang_thai'=> $searchTrangThai, 'tu_ngay'=> $searchTuNgay, 'den_ngay'=> $searchDenNgay,
            'page'=> $page, 'success'=> 1
        ])));
        exit;
    }
}
if (isset($_GET['success'])) {
    $updateMsg = '✅ Cập nhật trạng thái thành công!';
}

$ttLabels = [
    'Chờ xác nhận' => 'Chờ xác nhận',
    'Đang giao'    => 'Đang giao',
    'Hoàn thành'   => 'Hoàn thành',
    'Đã hủy'       => 'Đã hủy',
];

include 'includes/header.php';
?>

<!-- FILTER FORM -->
<div class="admin-card mb-4">
    <div class="admin-card-header">
        <h5><i class="fa-solid fa-filter me-2" style="color:#e67e22;"></i>Bộ lọc tìm kiếm</h5>
    </div>
    <div style="padding:20px 24px;">
        <form method="GET" class="search-form">
            <div class="row g-3">
                <div class="col-md-2">
                    <label class="form-label fw-600" style="font-size:13px;font-weight:600;color:#3a3f50;">Mã đơn #ID</label>
                    <input type="number" name="id" class="form-control" placeholder="Nhập ID..." value="<?= htmlspecialchars($searchId) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-600" style="font-size:13px;font-weight:600;color:#3a3f50;">Tên khách hàng</label>
                    <input type="text" name="khach" class="form-control" placeholder="Tìm theo tên..." value="<?= htmlspecialchars($searchKhach) ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-600" style="font-size:13px;font-weight:600;color:#3a3f50;">Số điện thoại</label>
                    <input type="text" name="sdt" class="form-control" placeholder="SĐT..." value="<?= htmlspecialchars($searchSdt) ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-600" style="font-size:13px;font-weight:600;color:#3a3f50;">Trạng thái</label>
                    <select name="trang_thai" class="form-select">
                        <option value="">-- Tất cả --</option>
                        <?php foreach ($ttLabels as $val => $lbl): ?>
                        <option value="<?= $val ?>" <?= $searchTrangThai === $val ? 'selected' : '' ?>><?= $lbl ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-600" style="font-size:13px;font-weight:600;color:#3a3f50;">Từ ngày</label>
                    <input type="date" name="tu_ngay" class="form-control" value="<?= htmlspecialchars($searchTuNgay) ?>">
                </div>
                <div class="col-md-1">
                    <label class="form-label fw-600" style="font-size:13px;font-weight:600;color:#3a3f50;">Đến ngày</label>
                    <input type="date" name="den_ngay" class="form-control" value="<?= htmlspecialchars($searchDenNgay) ?>">
                </div>
            </div>
            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn-search"><i class="fa-solid fa-magnifying-glass me-1"></i>Tìm kiếm</button>
                <a href="don_hang.php" class="btn-reset"><i class="fa-solid fa-rotate-left me-1"></i>Đặt lại</a>
            </div>
        </form>
    </div>
</div>

<?php if ($updateMsg): ?>
<div style="background:#e8f5e9;border-left:4px solid #27ae60;border-radius:10px;padding:14px 20px;margin-bottom:20px;color:#1e7e34;font-weight:600;">
    <?= $updateMsg ?>
</div>
<?php endif; ?>

<!-- KẾT QUẢ -->
<div class="admin-card">
    <div class="admin-card-header">
        <h5><i class="fa-solid fa-list me-2" style="color:#e67e22;"></i>
            Kết quả: <span style="color:#e67e22;"><?= number_format($totalRows) ?></span> đơn hàng
        </h5>
    </div>
    <?php if (empty($orders)): ?>
    <div class="empty-state">
        <i class="fa-solid fa-box-open"></i>
        <p>Không tìm thấy đơn hàng nào phù hợp</p>
    </div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table admin-table">
            <thead>
                <tr>
                    <th>#ID</th>
                    <th>Khách hàng</th>
                    <th>SĐT</th>
                    <th>Ngày đặt</th>
                    <th>Sản phẩm</th>
                    <th>Tổng tiền</th>
                    <th>Thanh toán</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                <tr>
                    <td><strong style="color:#e67e22;">#<?= $order['id'] ?></strong></td>
                    <td>
                        <strong><?= htmlspecialchars($order['ten_khach'] ?? 'N/A') ?></strong>
                        <?php if ($order['dia_chi']): ?>
                        <div style="font-size:12px;color:#8e9aaf;margin-top:2px;"><?= htmlspecialchars(mb_substr($order['dia_chi'], 0, 35)) ?>...</div>
                        <?php endif; ?>
                    </td>
                    <td style="font-size:13px;"><?= htmlspecialchars($order['so_dien_thoai'] ?? '') ?></td>
                    <td style="font-size:13px;color:#8e9aaf;"><?= date('d/m/Y', strtotime($order['ngay_dat'])) ?><br><small><?= date('H:i', strtotime($order['ngay_dat'])) ?></small></td>
                    <td style="text-align:center;"><span style="background:#eef2ff;color:#4361ee;padding:4px 10px;border-radius:20px;font-size:13px;font-weight:700;"><?= $order['so_san_pham'] ?></span></td>
                    <td><strong><?= number_format($order['tong_tien']) ?>₫</strong></td>
                    <td style="font-size:13px;"><?= htmlspecialchars($order['phuong_thuc_tt'] ?? '') ?></td>
                    <td>
                        <?php $tt = $order['trang_thai']; ?>
                        <span class="badge-trang-thai badge-<?= ttCssClass($tt) ?>"><?= htmlspecialchars($tt) ?></span>
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;align-items:center;">
                            <a href="chi_tiet_don_hang.php?id=<?= $order['id'] ?>" class="btn-detail" title="Xem chi tiết">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                            <!-- Nút cập nhật trạng thái -->
                            <button type="button" class="btn-detail" style="background:#e8f5e9;color:#27ae60;border:none;cursor:pointer;"
                                onclick="openStatusModal(<?= $order['id'] ?>, '<?= $order['trang_thai'] ?>')" title="Cập nhật trạng thái">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- PHÂN TRANG -->
    <?php if ($totalPages > 1): ?>
    <div style="padding:16px 20px;border-top:1px solid #f0f2f8;">
        <nav>
            <ul class="pagination mb-0">
                <?php
                $queryBase = http_build_query(array_filter([
                    'id'=> $searchId, 'khach'=> $searchKhach, 'sdt'=> $searchSdt,
                    'trang_thai'=> $searchTrangThai, 'tu_ngay'=> $searchTuNgay, 'den_ngay'=> $searchDenNgay
                ]));
                ?>
                <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link" href="?<?= $queryBase ?>&page=<?= $page - 1 ?>">‹</a>
                </li>
                <?php for ($i = max(1, $page-2); $i <= min($totalPages, $page+2); $i++): ?>
                <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                    <a class="page-link" href="?<?= $queryBase ?>&page=<?= $i ?>"><?= $i ?></a>
                </li>
                <?php endfor; ?>
                <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                    <a class="page-link" href="?<?= $queryBase ?>&page=<?= $page + 1 ?>">›</a>
                </li>
            </ul>
        </nav>
    </div>
    <?php endif; ?>
    <?php endif; ?>
</div>

<!-- MODAL CẬP NHẬT TRẠNG THÁI -->
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:16px;border:none;box-shadow:0 20px 60px rgba(0,0,0,0.2);">
            <div class="modal-header" style="border-bottom:1px solid #f0f2f8;padding:20px 24px;">
                <h5 class="modal-title fw-bold" style="color:#1a1f2e;">
                    <i class="fa-solid fa-pen-to-square me-2" style="color:#e67e22;"></i>
                    Cập nhật trạng thái đơn <span id="modal-order-id"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <input type="hidden" name="update_status" value="1">
                <input type="hidden" name="order_id" id="modal-hidden-id">
                <div class="modal-body" style="padding:24px;">
                    <label class="form-label fw-bold mb-2" style="color:#3a3f50;">Trạng thái mới</label>
                    <select name="new_status" id="modal-status-select" class="form-select" style="border:2px solid #edf0f7;border-radius:10px;padding:12px 16px;font-size:15px;">
                        <?php foreach ($ttLabels as $val => $lbl): ?>
                        <option value="<?= $val ?>"><?= $lbl ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="modal-footer" style="border-top:1px solid #f0f2f8;padding:16px 24px;">
                    <button type="button" class="btn-reset" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn-search ms-2">
                        <i class="fa-solid fa-check me-1"></i>Lưu thay đổi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openStatusModal(orderId, currentStatus) {
    document.getElementById('modal-order-id').textContent = '#' + orderId;
    document.getElementById('modal-hidden-id').value = orderId;
    document.getElementById('modal-status-select').value = currentStatus;
    new bootstrap.Modal(document.getElementById('statusModal')).show();
}
</script>

<?php include 'includes/footer.php'; ?>
