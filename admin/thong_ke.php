<?php
require_once 'includes/auth_check.php';
require_once '../db_config.php';

$pageTitle    = 'Thống Kê Doanh Thu';
$pageSubtitle = 'Phân tích doanh thu & sách bán chạy';
$currentPage  = 'thong_ke';

$pdo = getDB();

// ===== BỘ LỌC THỜI GIAN =====
$filterType = $_GET['filter'] ?? 'month'; // month | year | range
$selectedMonth = $_GET['thang'] ?? date('Y-m');
$selectedYear  = $_GET['nam'] ?? date('Y');
$tuNgay  = $_GET['tu_ngay'] ?? '';
$denNgay = $_GET['den_ngay'] ?? '';

// Xây dựng điều kiện WHERE cho khoảng thời gian
$timeWhere = "dh.trang_thai != 'Đã hủy'";
$timeParams = [];

if ($filterType === 'month') {
    $timeWhere .= " AND DATE_FORMAT(dh.ngay_dat, '%Y-%m') = ?";
    $timeParams[] = $selectedMonth;
} elseif ($filterType === 'year') {
    $timeWhere .= " AND YEAR(dh.ngay_dat) = ?";
    $timeParams[] = (int)$selectedYear;
} elseif ($filterType === 'range' && $tuNgay && $denNgay) {
    $timeWhere .= " AND DATE(dh.ngay_dat) BETWEEN ? AND ?";
    $timeParams[] = $tuNgay;
    $timeParams[] = $denNgay;
}

// ===== KPI SUMMARY =====
$kpiStmt = $pdo->prepare("
    SELECT COUNT(*) AS so_don, COALESCE(SUM(tong_tien),0) AS doanh_thu,
           COALESCE(AVG(tong_tien),0) AS trung_binh_don
    FROM don_hang dh WHERE $timeWhere
");
$kpiStmt->execute($timeParams);
$kpi = $kpiStmt->fetch();

// ===== DOANH THU THEO NGÀY (cho chart đường) =====
if ($filterType === 'month') {
    $chartStmt = $pdo->prepare("
        SELECT DATE_FORMAT(dh.ngay_dat, '%d/%m') AS nhan, SUM(dh.tong_tien) AS gia_tri
        FROM don_hang dh WHERE $timeWhere
        GROUP BY DATE(dh.ngay_dat), DATE_FORMAT(dh.ngay_dat, '%d/%m')
        ORDER BY DATE(dh.ngay_dat)
    ");
} elseif ($filterType === 'year') {
    $chartStmt = $pdo->prepare("
        SELECT DATE_FORMAT(dh.ngay_dat, '%m/%Y') AS nhan, SUM(dh.tong_tien) AS gia_tri
        FROM don_hang dh WHERE $timeWhere
        GROUP BY YEAR(dh.ngay_dat), MONTH(dh.ngay_dat), DATE_FORMAT(dh.ngay_dat, '%m/%Y')
        ORDER BY YEAR(dh.ngay_dat), MONTH(dh.ngay_dat)
    ");
} else {
    $chartStmt = $pdo->prepare("
        SELECT DATE_FORMAT(dh.ngay_dat, '%d/%m') AS nhan, SUM(dh.tong_tien) AS gia_tri
        FROM don_hang dh WHERE $timeWhere
        GROUP BY DATE(dh.ngay_dat), DATE_FORMAT(dh.ngay_dat, '%d/%m')
        ORDER BY DATE(dh.ngay_dat)
    ");
}
$chartStmt->execute($timeParams);
$chartData = $chartStmt->fetchAll();

// ===== TOP SÁCH BÁN CHẠY =====
$topBooksStmt = $pdo->prepare("
    SELECT s.ten_sach, s.tac_gia, s.anh_bia,
           SUM(ct.so_luong) AS tong_ban,
           SUM(ct.so_luong * ct.don_gia) AS doanh_thu_sach
    FROM chi_tiet_don_hang ct
    JOIN sach s ON ct.sach_id = s.id
    JOIN don_hang dh ON ct.don_hang_id = dh.id
    WHERE $timeWhere
    GROUP BY s.id, s.ten_sach, s.tac_gia, s.anh_bia
    ORDER BY tong_ban DESC LIMIT 10
");
$topBooksStmt->execute($timeParams);
$topBooks = $topBooksStmt->fetchAll();


// ===== PHÂN BỐ TRẠNG THÁI =====
$statusStmt = $pdo->prepare("
    SELECT trang_thai, COUNT(*) AS so_don
    FROM don_hang dh WHERE DATE_FORMAT(dh.ngay_dat, '%Y-%m') = ? OR ? = ''
    GROUP BY trang_thai
");
// Dùng toàn bộ thời gian cho status chart
$allStatusStmt = $pdo->query("SELECT trang_thai, COUNT(*) AS so_don FROM don_hang GROUP BY trang_thai");
$statusData = $allStatusStmt->fetchAll();

include 'includes/header.php';
?>

<!-- BỘ LỌC -->
<div class="admin-card mb-4">
    <div class="admin-card-header">
        <h5><i class="fa-solid fa-sliders me-2" style="color:#e67e22;"></i>Chọn khoảng thời gian</h5>
    </div>
    <div style="padding:20px 24px;">
        <form method="GET" class="search-form">
            <div class="row g-3 align-items-end">
                <div class="col-md-auto">
                    <label class="form-label" style="font-size:13px;font-weight:600;color:#3a3f50;">Kiểu lọc</label>
                    <select name="filter" class="form-select" onchange="toggleFilter(this.value)">
                        <option value="month" <?= $filterType==='month'?'selected':'' ?>>Theo tháng</option>
                        <option value="year"  <?= $filterType==='year' ?'selected':'' ?>>Theo năm</option>
                        <option value="range" <?= $filterType==='range'?'selected':'' ?>>Khoảng ngày</option>
                    </select>
                </div>
                <div class="col-md-auto" id="filter-month" style="<?= $filterType!=='month'?'display:none':'' ?>">
                    <label class="form-label" style="font-size:13px;font-weight:600;color:#3a3f50;">Tháng</label>
                    <input type="month" name="thang" class="form-control" value="<?= $selectedMonth ?>">
                </div>
                <div class="col-md-auto" id="filter-year" style="<?= $filterType!=='year'?'display:none':'' ?>">
                    <label class="form-label" style="font-size:13px;font-weight:600;color:#3a3f50;">Năm</label>
                    <input type="number" name="nam" class="form-control" value="<?= $selectedYear ?>" min="2020" max="2030" style="width:120px;">
                </div>
                <div class="col-md-auto" id="filter-range" style="<?= $filterType!=='range'?'display:none':'' ?>">
                    <label class="form-label" style="font-size:13px;font-weight:600;color:#3a3f50;">Từ ngày</label>
                    <input type="date" name="tu_ngay" class="form-control" value="<?= $tuNgay ?>">
                </div>
                <div class="col-md-auto" id="filter-range2" style="<?= $filterType!=='range'?'display:none':'' ?>">
                    <label class="form-label" style="font-size:13px;font-weight:600;color:#3a3f50;">Đến ngày</label>
                    <input type="date" name="den_ngay" class="form-control" value="<?= $denNgay ?>">
                </div>
                <div class="col-md-auto">
                    <button type="submit" class="btn-search"><i class="fa-solid fa-chart-bar me-1"></i>Xem thống kê</button>
                    <a href="thong_ke.php" class="btn-reset ms-2">Đặt lại</a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- KPI CARDS -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:linear-gradient(135deg,#f093fb,#f5576c);">💰</div>
            <div class="stat-info">
                <div class="value" style="font-size:20px;"><?= number_format($kpi['doanh_thu']) ?>₫</div>
                <div class="label">Tổng doanh thu</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:linear-gradient(135deg,#4facfe,#00f2fe);">📦</div>
            <div class="stat-info">
                <div class="value"><?= number_format($kpi['so_don']) ?></div>
                <div class="label">Số đơn hàng</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:linear-gradient(135deg,#43e97b,#38f9d7);">📈</div>
            <div class="stat-info">
                <div class="value" style="font-size:20px;"><?= number_format($kpi['trung_binh_don']) ?>₫</div>
                <div class="label">Trung bình / đơn</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- BIỂU ĐỒ DOANH THU -->
    <div class="col-xl-8">
        <div class="admin-card">
            <div class="admin-card-header">
                <h5><i class="fa-solid fa-chart-line me-2" style="color:#e67e22;"></i>Biểu đồ doanh thu</h5>
            </div>
            <div style="padding:20px;">
                <?php if (empty($chartData)): ?>
                <div class="empty-state"><i class="fa-solid fa-chart-area"></i><p>Không có dữ liệu trong khoảng thời gian này</p></div>
                <?php else: ?>
                <canvas id="revenueChart" style="max-height:280px;"></canvas>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- BIỂU ĐỒ TRẠNG THÁI -->
    <div class="col-xl-4">
        <div class="admin-card">
            <div class="admin-card-header">
                <h5><i class="fa-solid fa-chart-pie me-2" style="color:#e67e22;"></i>Phân bổ trạng thái</h5>
            </div>
            <div style="padding:20px;">
                <?php if (empty($statusData)): ?>
                <div class="empty-state"><i class="fa-solid fa-chart-pie"></i><p>Chưa có dữ liệu</p></div>
                <?php else: ?>
                <canvas id="statusChart" style="max-height:220px;"></canvas>
                <div style="margin-top:16px;display:flex;flex-direction:column;gap:8px;">
                    <?php
                    $statusColors = ['cho_xu_ly'=>'#f39c12','dang_giao'=>'#2196f3','hoan_thanh'=>'#27ae60','da_huy'=>'#e74c3c'];
                    $ttLabels = ['cho_xu_ly'=>'Chờ xử lý','dang_giao'=>'Đang giao','hoan_thanh'=>'Hoàn thành','da_huy'=>'Đã hủy'];
                    foreach ($statusData as $sd):
                    $color = $statusColors[$sd['trang_thai']] ?? '#999'; ?>
                    <div style="display:flex;align-items:center;justify-content:space-between;font-size:13px;">
                        <div style="display:flex;align-items:center;gap:8px;">
                            <div style="width:12px;height:12px;border-radius:50%;background:<?= $color ?>;"></div>
                            <span style="color:#3a3f50;"><?= $ttLabels[$sd['trang_thai']]??$sd['trang_thai'] ?></span>
                        </div>
                        <strong style="color:#1a1f2e;"><?= $sd['so_don'] ?></strong>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- TOP SÁCH BÁN CHẠY -->
<div class="admin-card">
    <div class="admin-card-header">
        <h5><i class="fa-solid fa-fire me-2" style="color:#e67e22;"></i>Top sách bán chạy nhất</h5>
    </div>
    <?php if (empty($topBooks)): ?>
    <div class="empty-state"><i class="fa-solid fa-book"></i><p>Chưa có dữ liệu</p></div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table admin-table">
            <thead>
                <tr>
                    <th style="width:50px;">#</th>
                    <th>Tên sách</th>
                    <th>Tác giả</th>
                    <th>Số cuốn đã bán</th>
                    <th>Doanh thu</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($topBooks as $i => $book): ?>
                <tr>
                    <td>
                        <?php if ($i === 0): ?>
                            <span style="font-size:20px;">🥇</span>
                        <?php elseif ($i === 1): ?>
                            <span style="font-size:20px;">🥈</span>
                        <?php elseif ($i === 2): ?>
                            <span style="font-size:20px;">🥉</span>
                        <?php else: ?>
                            <span style="font-weight:700;color:#8e9aaf;"><?= $i+1 ?></span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div style="display:flex;align-items:center;gap:12px;">
                            <?php if ($book['anh_bia']): ?>
                            <img src="<?= htmlspecialchars($book['anh_bia']) ?>" style="width:36px;height:48px;object-fit:cover;border-radius:4px;">
                            <?php endif; ?>
                            <strong><?= htmlspecialchars($book['ten_sach']) ?></strong>
                        </div>
                    </td>
                    <td style="color:#8e9aaf;font-size:13px;"><?= htmlspecialchars($book['tac_gia']??'') ?></td>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div style="width:80px;background:#f0f2f8;border-radius:20px;height:8px;overflow:hidden;">
                                <div style="height:100%;width:<?= ($book['tong_ban']/$topBooks[0]['tong_ban']*100) ?>%;background:linear-gradient(90deg,#e67e22,#d35400);border-radius:20px;"></div>
                            </div>
                            <strong style="color:#e67e22;"><?= $book['tong_ban'] ?> cuốn</strong>
                        </div>
                    </td>
                    <td><strong><?= number_format($book['doanh_thu_sach']) ?>₫</strong></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<script>
// Dữ liệu biểu đồ từ PHP
const chartLabels = <?= json_encode(array_column($chartData, 'nhan')) ?>;
const chartValues = <?= json_encode(array_map(fn($r) => (int)$r['gia_tri'], $chartData)) ?>;
const statusLabels = <?= json_encode(array_map(fn($r) => ['cho_xu_ly'=>'Chờ xử lý','dang_giao'=>'Đang giao','hoan_thanh'=>'Hoàn thành','da_huy'=>'Đã hủy'][$r['trang_thai']]??$r['trang_thai'], $statusData)) ?>;
const statusValues = <?= json_encode(array_column($statusData, 'so_don')) ?>;

// Biểu đồ doanh thu (đường)
if (document.getElementById('revenueChart')) {
    new Chart(document.getElementById('revenueChart'), {
        type: 'line',
        data: {
            labels: chartLabels,
            datasets: [{
                label: 'Doanh thu (₫)',
                data: chartValues,
                borderColor: '#e67e22',
                backgroundColor: 'rgba(230,126,34,0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#e67e22',
                pointRadius: 5,
                pointHoverRadius: 8
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: ctx => ' ' + ctx.parsed.y.toLocaleString('vi-VN') + '₫'
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#f0f2f8' },
                    ticks: { callback: v => (v/1000000).toFixed(1) + 'M₫', font: {size: 11} }
                },
                x: { grid: { display: false }, ticks: { font: {size: 11} } }
            }
        }
    });
}

// Biểu đồ trạng thái (doughnut)
if (document.getElementById('statusChart')) {
    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: statusLabels,
            datasets: [{
                data: statusValues,
                backgroundColor: ['#f39c12','#2196f3','#27ae60','#e74c3c'],
                borderWidth: 0,
                hoverOffset: 6
            }]
        },
        options: {
            responsive: true,
            cutout: '65%',
            plugins: { legend: { display: false } }
        }
    });
}

// Toggle bộ lọc
function toggleFilter(val) {
    document.getElementById('filter-month').style.display  = val==='month' ? '' : 'none';
    document.getElementById('filter-year').style.display   = val==='year'  ? '' : 'none';
    document.getElementById('filter-range').style.display  = val==='range' ? '' : 'none';
    document.getElementById('filter-range2').style.display = val==='range' ? '' : 'none';
}
</script>

<?php include 'includes/footer.php'; ?>
