<?php
require_once 'includes/auth_check.php';
require_once '../db_config.php';

$pageTitle    = 'Dashboard';
$pageSubtitle = 'Tổng quan hệ thống quản lý đơn hàng';
$currentPage  = 'dashboard';

$pdo = getDB();

// ===== THỐNG KÊ NHANH =====
$totalOrders    = $pdo->query("SELECT COUNT(*) FROM don_hang")->fetchColumn();
$totalRevenue   = $pdo->query("SELECT COALESCE(SUM(tong_tien), 0) FROM don_hang WHERE trang_thai != 'Đã hủy'")->fetchColumn();
$todayOrders    = $pdo->query("SELECT COUNT(*) FROM don_hang WHERE DATE(ngay_dat) = CURDATE()")->fetchColumn();
$pendingOrders  = $pdo->query("SELECT COUNT(*) FROM don_hang WHERE trang_thai = 'Chờ xác nhận'")->fetchColumn();
$totalCustomers = $pdo->query("SELECT COUNT(*) FROM khach_hang")->fetchColumn();

// 10 đơn hàng mới nhất
$recentOrders = $pdo->query("
    SELECT dh.id, dh.ngay_dat, dh.tong_tien, dh.trang_thai, dh.phuong_thuc_tt,
           kh.ho_ten AS ten_khach
    FROM don_hang dh
    LEFT JOIN khach_hang kh ON dh.khach_hang_id = kh.id
    ORDER BY dh.ngay_dat DESC
    LIMIT 10
")->fetchAll();

// Top 5 sách bán chạy
$topBooks = $pdo->query("
    SELECT s.ten_sach, SUM(ct.so_luong) AS tong_ban
    FROM chi_tiet_don_hang ct
    JOIN sach s ON ct.sach_id = s.id
    JOIN don_hang dh ON ct.don_hang_id = dh.id
    WHERE dh.trang_thai != 'Đã hủy'
    GROUP BY s.id, s.ten_sach
    ORDER BY tong_ban DESC
    LIMIT 5
")->fetchAll();

$ttLabels = [
    'Chờ xác nhận' => 'Chờ xác nhận',
    'Đang giao'    => 'Đang giao',
    'Hoàn thành'   => 'Hoàn thành',
    'Đã hủy'       => 'Đã hủy',
];

include 'includes/header.php';
?>

<!-- ===== STAT CARDS ===== -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon" style="background:linear-gradient(135deg,#667eea,#764ba2);">📦</div>
            <div class="stat-info">
                <div class="value" id="rt-total-orders"><?= number_format($totalOrders) ?></div>
                <div class="label">Tổng đơn hàng</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon" style="background:linear-gradient(135deg,#f093fb,#f5576c);">💰</div>
            <div class="stat-info">
                <div class="value" id="rt-total-revenue" style="font-size:20px;"><?= number_format($totalRevenue) ?>₫</div>
                <div class="label">Tổng doanh thu</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon" style="background:linear-gradient(135deg,#4facfe,#00f2fe);">📋</div>
            <div class="stat-info">
                <div class="value" id="rt-today-orders"><?= number_format($todayOrders) ?></div>
                <div class="label">Đơn hàng hôm nay</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon" style="background:linear-gradient(135deg,#43e97b,#38f9d7);">👥</div>
            <div class="stat-info">
                <div class="value" id="rt-total-customers"><?= number_format($totalCustomers) ?></div>
                <div class="label">Khách hàng</div>
            </div>
        </div>
    </div>
</div>

<!-- PENDING ALERT -->
<div id="pending-alert" style="<?= $pendingOrders > 0 ? '' : 'display:none;' ?>background:#fff8e1;border-left:4px solid #f39c12;border-radius:10px;padding:14px 20px;margin-bottom:24px;display:flex;align-items:center;gap:12px;">
    <i class="fa-solid fa-triangle-exclamation" style="color:#f39c12;font-size:20px;"></i>
    <span style="color:#856404;font-weight:600;">Có <strong id="rt-pending-count"><?= $pendingOrders ?></strong> đơn hàng đang chờ xử lý!</span>
    <a href="don_hang.php?trang_thai=cho_xu_ly" style="margin-left:auto;color:#e67e22;font-weight:700;text-decoration:none;">Xem ngay →</a>
</div>

<div class="row g-4">
    <!-- Bảng đơn hàng mới nhất -->
    <div class="col-xl-8">
        <div class="admin-card">
            <div class="admin-card-header">
                <h5>
                    <i class="fa-solid fa-clock-rotate-left me-2" style="color:#e67e22;"></i>Đơn hàng mới nhất
                    <!-- LIVE BADGE -->
                    <span id="live-badge" style="display:inline-flex;align-items:center;gap:5px;background:#e8f5e9;color:#27ae60;font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;margin-left:8px;vertical-align:middle;">
                        <span id="live-dot" style="width:7px;height:7px;background:#27ae60;border-radius:50%;display:inline-block;animation:livePulse 1.2s infinite;"></span>
                        LIVE
                    </span>
                    <span id="last-update" style="font-size:11px;color:#8e9aaf;font-weight:400;margin-left:8px;vertical-align:middle;"></span>
                </h5>
                <a href="don_hang.php" class="btn-detail">Xem tất cả →</a>
            </div>
            <div id="recent-orders-wrapper">
                <?php if (empty($recentOrders)): ?>
                <div class="empty-state">
                    <i class="fa-solid fa-box-open"></i>
                    <p>Chưa có đơn hàng nào</p>
                </div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table admin-table">
                        <thead>
                            <tr>
                                <th>#ID</th>
                                <th>Khách hàng</th>
                                <th>Ngày đặt</th>
                                <th>Tổng tiền</th>
                                <th>Trạng thái</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="recent-orders-body">
                            <?php foreach ($recentOrders as $order):
                                $tt = $order['trang_thai'];
                                $label = $ttLabels[$tt] ?? $tt;
                            ?>
                            <tr>
                                <td><strong>#<?= $order['id'] ?></strong></td>
                                <td><?= htmlspecialchars($order['ten_khach'] ?? 'N/A') ?></td>
                                <td style="font-size:13px;color:#8e9aaf;"><?= date('d/m/Y H:i', strtotime($order['ngay_dat'])) ?></td>
                                <td><strong><?= number_format($order['tong_tien']) ?>₫</strong></td>
                                <td><span class="badge-trang-thai badge-<?= $tt ?>"><?= $label ?></span></td>
                                <td><a href="chi_tiet_don_hang.php?id=<?= $order['id'] ?>" class="btn-detail">Chi tiết</a></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Top sách bán chạy -->
    <div class="col-xl-4">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <h5><i class="fa-solid fa-fire me-2" style="color:#e67e22;"></i>Sách bán chạy</h5>
                <a href="thong_ke.php" class="btn-detail">Thống kê →</a>
            </div>
            <div style="padding:20px;">
                <?php if (empty($topBooks)): ?>
                <div class="empty-state"><i class="fa-solid fa-book"></i><p>Chưa có dữ liệu</p></div>
                <?php else: ?>
                <?php
                $maxSold = $topBooks[0]['tong_ban'];
                $colors  = ['#e67e22','#3498db','#27ae60','#9b59b6','#e74c3c'];
                foreach ($topBooks as $i => $book): ?>
                <div style="margin-bottom:18px;">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                        <span style="font-size:14px;font-weight:600;color:#1a1f2e;max-width:65%;overflow:hidden;white-space:nowrap;text-overflow:ellipsis;" title="<?= htmlspecialchars($book['ten_sach']) ?>">
                            <?= htmlspecialchars($book['ten_sach']) ?>
                        </span>
                        <span style="font-size:13px;font-weight:700;color:<?= $colors[$i] ?>;"><?= $book['tong_ban'] ?> cuốn</span>
                    </div>
                    <div style="background:#f0f2f8;border-radius:20px;height:8px;overflow:hidden;">
                        <div style="height:100%;width:<?= ($book['tong_ban']/$maxSold*100) ?>%;background:<?= $colors[$i] ?>;border-radius:20px;"></div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
@keyframes livePulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.3; transform: scale(0.8); }
}
@keyframes slideInRow {
    from { background: rgba(230,126,34,0.15); }
    to   { background: transparent; }
}
.new-order-row { animation: slideInRow 3s ease forwards; }
</style>

<script>
const POLL_INTERVAL = 15000; // 15 giây
const ttLabels = {
    cho_xu_ly: 'Chờ xử lý', dang_giao: 'Đang giao',
    hoan_thanh: 'Hoàn thành', da_huy: 'Đã hủy'
};
let lastTimestamp = <?= time() ?>;
let isConnected = true;

// === FORMAT SỐ THEO LOCALE VIỆT NAM ===
function fmtNum(n) {
    return Number(n).toLocaleString('vi-VN');
}
function fmtDate(dateStr) {
    const d = new Date(dateStr.replace(' ', 'T'));
    return d.toLocaleDateString('vi-VN') + ' ' + d.toLocaleTimeString('vi-VN', {hour:'2-digit',minute:'2-digit'});
}

// === TOAST NOTIFICATION ===
function showToast(title, body, type = 'info') {
    const colors = {
        info:    { bg: '#eef2ff', border: '#4361ee', icon: '📦', text: '#4361ee' },
        success: { bg: '#e8f5e9', border: '#27ae60', icon: '✅', text: '#27ae60' },
        warning: { bg: '#fff8e1', border: '#f39c12', icon: '⚠️', text: '#856404' },
        danger:  { bg: '#ffebee', border: '#e74c3c', icon: '🔴', text: '#c0392b' },
    };
    const c = colors[type] || colors.info;
    const container = document.getElementById('toast-container');
    const id = 'toast-' + Date.now();
    const html = `
        <div id="${id}" style="
            background:${c.bg}; border-left:4px solid ${c.border};
            border-radius:12px; padding:14px 18px; margin-bottom:10px;
            box-shadow:0 6px 25px rgba(0,0,0,0.12); max-width:340px;
            animation: toastIn 0.4s ease; position:relative;
            display:flex; align-items:flex-start; gap:12px;
        ">
            <span style="font-size:22px;flex-shrink:0;">${c.icon}</span>
            <div style="flex:1;">
                <div style="font-weight:700;color:${c.text};font-size:14px;margin-bottom:2px;">${title}</div>
                <div style="font-size:13px;color:#555;">${body}</div>
            </div>
            <button onclick="this.parentElement.remove()" style="background:none;border:none;color:#aaa;font-size:18px;cursor:pointer;padding:0;line-height:1;flex-shrink:0;">×</button>
        </div>`;
    container.insertAdjacentHTML('beforeend', html);
    setTimeout(() => {
        const el = document.getElementById(id);
        if (el) { el.style.opacity = '0'; el.style.transform = 'translateX(30px)'; el.style.transition = '0.4s'; setTimeout(() => el.remove(), 400); }
    }, 5000);
}

// === CẬP NHẬT STAT CARDS ===
function updateStats(stats) {
    const els = {
        'rt-total-orders':    fmtNum(stats.total_orders),
        'rt-today-orders':    fmtNum(stats.today_orders),
        'rt-total-customers': fmtNum(stats.total_customers),
        'rt-total-revenue':   fmtNum(stats.total_revenue) + '₫',
    };
    for (const [id, val] of Object.entries(els)) {
        const el = document.getElementById(id);
        if (el && el.textContent !== val) {
            el.textContent = val;
            el.style.animation = 'none';
            el.offsetHeight; // trigger reflow
            el.style.animation = 'numPop 0.4s ease';
        }
    }
    // Cập nhật pending alert
    const pendingEl = document.getElementById('rt-pending-count');
    const alertEl   = document.getElementById('pending-alert');
    if (pendingEl) pendingEl.textContent = stats.pending_orders;
    if (alertEl)   alertEl.style.display = stats.pending_orders > 0 ? 'flex' : 'none';
}

// === CẬP NHẬT BẢNG ĐƠN HÀNG ===
function updateRecentOrders(orders) {
    const tbody = document.getElementById('recent-orders-body');
    if (!tbody || !orders.length) return;
    tbody.innerHTML = orders.map(o => `
        <tr>
            <td><strong>#${o.id}</strong></td>
            <td>${o.ten_khach || 'N/A'}</td>
            <td style="font-size:13px;color:#8e9aaf;">${fmtDate(o.ngay_dat)}</td>
            <td><strong>${fmtNum(o.tong_tien)}₫</strong></td>
            <td><span class="badge-trang-thai badge-${o.trang_thai}">${ttLabels[o.trang_thai] || o.trang_thai}</span></td>
            <td><a href="chi_tiet_don_hang.php?id=${o.id}" class="btn-detail">Chi tiết</a></td>
        </tr>
    `).join('');
}

// === STATUS BADGE ===
function setLiveStatus(online) {
    const dot   = document.getElementById('live-dot');
    const badge = document.getElementById('live-badge');
    if (!dot || !badge) return;
    if (online) {
        dot.style.background   = '#27ae60';
        badge.style.background = '#e8f5e9';
        badge.style.color      = '#27ae60';
        badge.innerHTML = `<span style="width:7px;height:7px;background:#27ae60;border-radius:50%;display:inline-block;animation:livePulse 1.2s infinite;" id="live-dot"></span> LIVE`;
    } else {
        badge.style.background = '#ffebee';
        badge.style.color      = '#e74c3c';
        badge.innerHTML = `<span style="width:7px;height:7px;background:#e74c3c;border-radius:50%;display:inline-block;" id="live-dot"></span> OFFLINE`;
    }
}

// === MAIN POLLING FUNCTION ===
async function pollStats() {
    try {
        const res  = await fetch(`api/stats.php?since=${lastTimestamp}&_=${Date.now()}`);
        if (!res.ok) throw new Error('HTTP ' + res.status);
        const data = await res.json();
        if (!data.ok) throw new Error('API error');

        // Cập nhật thống kê
        updateStats(data.stats);
        updateRecentOrders(data.recent_orders);

        // Kiểm tra đơn mới
        if (data.new_orders && data.new_orders.length > 0) {
            const count = data.new_orders.length;
            showToast(
                `🆕 ${count} đơn hàng mới!`,
                data.new_orders.map(o => `#${o.id} - ${o.ten_khach || 'Khách lẻ'} (${fmtNum(o.tong_tien)}₫)`).join('<br>'),
                'info'
            );
            // Highlight rows
            setTimeout(() => {
                data.new_orders.forEach(o => {
                    const rows = document.querySelectorAll('#recent-orders-body tr');
                    rows.forEach(r => { if (r.textContent.includes('#' + o.id)) r.classList.add('new-order-row'); });
                });
            }, 200);
        }

        // Cập nhật timestamp
        lastTimestamp = data.timestamp;

        // Cập nhật last-update text
        const lastEl = document.getElementById('last-update');
        if (lastEl) lastEl.textContent = 'Cập nhật: ' + new Date().toLocaleTimeString('vi-VN');

        if (!isConnected) {
            isConnected = true;
            setLiveStatus(true);
            showToast('Đã kết nối lại', 'Dữ liệu real-time đang hoạt động.', 'success');
        }

    } catch (err) {
        console.warn('Poll error:', err);
        if (isConnected) {
            isConnected = false;
            setLiveStatus(false);
            showToast('Mất kết nối', 'Đang thử kết nối lại...', 'danger');
        }
    }
}

// CSS animation cho số
const style = document.createElement('style');
style.textContent = `
    @keyframes toastIn { from { opacity:0; transform:translateX(30px); } to { opacity:1; transform:translateX(0); } }
    @keyframes numPop  { 0%,100% { transform:scale(1); } 50% { transform:scale(1.15); color:#e67e22; } }
`;
document.head.appendChild(style);

// Bắt đầu polling sau 15 giây
setInterval(pollStats, POLL_INTERVAL);
// Cũng poll ngay khi load xong 2 giây
setTimeout(pollStats, 2000);
</script>

<?php include 'includes/footer.php'; ?>
