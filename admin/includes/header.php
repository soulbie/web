<?php
/**
 * Sidebar & Header dùng chung cho tất cả trang Admin
 * Cần define $currentPage trước khi include
 */
$currentPage = $currentPage ?? '';
$adminName   = $_SESSION['ho_ten'] ?? 'Admin';

// ===== MAPPING TRẠNG THÁI =====
// DB lưu tiếng Việt, map sang CSS class
if (!function_exists('ttCssClass')) {
    function ttCssClass(string $val): string {
        $map = [
            'Chờ xác nhận' => 'cho_xu_ly',
            'Đang giao'    => 'dang_giao',
            'Hoàn thành'   => 'hoan_thanh',
            'Đã hủy'       => 'da_huy',
        ];
        return $map[$val] ?? 'cho_xu_ly';
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Admin' ?> - Ngọc Thạch Books</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        :root {
            --sidebar-bg: #1a1f2e;
            --sidebar-hover: #252d40;
            --sidebar-active: #e67e22;
            --accent: #e67e22;
            --accent-dark: #d35400;
            --text-muted-custom: #8e9aaf;
            --card-shadow: 0 4px 20px rgba(0,0,0,0.07);
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: #f4f6fb;
            margin: 0;
            display: flex;
            min-height: 100vh;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 260px;
            background: var(--sidebar-bg);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 1000;
            transition: width 0.3s;
            overflow-x: hidden;
        }
        .sidebar-logo {
            padding: 28px 24px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.07);
        }
        .sidebar-logo a {
            text-decoration: none;
            font-size: 22px;
            font-weight: 800;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .sidebar-logo span { color: var(--accent); }
        .sidebar-badge {
            font-size: 10px;
            background: var(--accent);
            color: #fff;
            padding: 2px 8px;
            border-radius: 20px;
            font-weight: 600;
            letter-spacing: 0.5px;
            margin-left: 4px;
        }

        .sidebar-section-title {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: rgba(255,255,255,0.3);
            text-transform: uppercase;
            padding: 20px 24px 8px;
        }

        .nav-link-admin {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 24px;
            color: rgba(255,255,255,0.65);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            border-left: 3px solid transparent;
            transition: all 0.2s;
            white-space: nowrap;
        }
        .nav-link-admin i {
            width: 20px;
            text-align: center;
            font-size: 16px;
            flex-shrink: 0;
        }
        .nav-link-admin:hover {
            background: var(--sidebar-hover);
            color: #fff;
            border-left-color: rgba(230,126,34,0.5);
        }
        .nav-link-admin.active {
            background: rgba(230,126,34,0.12);
            color: var(--accent);
            border-left-color: var(--accent);
            font-weight: 700;
        }

        .sidebar-footer {
            margin-top: auto;
            padding: 20px 24px;
            border-top: 1px solid rgba(255,255,255,0.07);
        }
        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .sidebar-avatar {
            width: 38px; height: 38px;
            background: linear-gradient(135deg, var(--accent), var(--accent-dark));
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: white; font-weight: 700; font-size: 15px;
            flex-shrink: 0;
        }
        .sidebar-user-info .name { font-size: 14px; font-weight: 600; color: #fff; }
        .sidebar-user-info .role { font-size: 11px; color: var(--text-muted-custom); }
        .btn-logout-sidebar {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 9px 16px;
            background: rgba(231,76,60,0.1);
            border: 1px solid rgba(231,76,60,0.2);
            border-radius: 8px;
            color: #e74c3c;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.2s;
            margin-top: 12px;
        }
        .btn-logout-sidebar:hover {
            background: rgba(231,76,60,0.2);
            color: #c0392b;
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            margin-left: 260px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        /* ===== TOP BAR ===== */
        .topbar {
            background: #fff;
            padding: 16px 30px;
            border-bottom: 1px solid #edf0f7;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        }
        .topbar-title { font-size: 20px; font-weight: 800; color: #1a1f2e; }
        .topbar-title small { font-size: 13px; color: var(--text-muted-custom); font-weight: 400; display: block; margin-top: 2px; }
        .topbar-right { display: flex; align-items: center; gap: 16px; }
        .topbar-time { font-size: 13px; color: var(--text-muted-custom); }
        .topbar-home {
            padding: 8px 18px;
            background: var(--accent);
            color: #fff;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.2s;
        }
        .topbar-home:hover { background: var(--accent-dark); color: #fff; }

        /* ===== PAGE BODY ===== */
        .page-body { padding: 28px 30px; flex: 1; }

        /* ===== STAT CARDS ===== */
        .stat-card {
            background: #fff;
            border-radius: 16px;
            padding: 24px;
            box-shadow: var(--card-shadow);
            display: flex;
            align-items: center;
            gap: 18px;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .stat-icon {
            width: 56px; height: 56px;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 24px;
            flex-shrink: 0;
        }
        .stat-info .value { font-size: 28px; font-weight: 800; color: #1a1f2e; line-height: 1; }
        .stat-info .label { font-size: 13px; color: var(--text-muted-custom); margin-top: 4px; font-weight: 500; }

        /* ===== TABLE ===== */
        .admin-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
        }
        .admin-card-header {
            padding: 20px 24px;
            border-bottom: 1px solid #f0f2f8;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .admin-card-header h5 { font-size: 16px; font-weight: 700; color: #1a1f2e; margin: 0; }
        .admin-table { margin: 0; }
        .admin-table thead th {
            background: #f8f9fd;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            color: var(--text-muted-custom);
            padding: 14px 20px;
            border-bottom: 1px solid #edf0f7;
        }
        .admin-table tbody td {
            padding: 14px 20px;
            font-size: 14px;
            vertical-align: middle;
            border-bottom: 1px solid #f5f6fa;
            color: #3a3f50;
        }
        .admin-table tbody tr:last-child td { border-bottom: none; }
        .admin-table tbody tr:hover td { background: #fafbff; }

        /* ===== BADGES ===== */
        .badge-trang-thai {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-cho_xu_ly { background: #fff8e1; color: #f39c12; }
        .badge-dang_giao { background: #e3f2fd; color: #2196f3; }
        .badge-hoan_thanh { background: #e8f5e9; color: #27ae60; }
        .badge-da_huy { background: #ffebee; color: #e74c3c; }

        /* ===== FORM SEARCH ===== */
        .search-form .form-control, .search-form .form-select {
            border: 2px solid #edf0f7;
            border-radius: 10px;
            padding: 10px 16px;
            font-size: 14px;
            transition: border-color 0.2s;
        }
        .search-form .form-control:focus, .search-form .form-select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(230,126,34,0.12);
        }
        .btn-search {
            background: var(--accent);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 10px 22px;
            font-weight: 600;
            font-size: 14px;
            transition: 0.2s;
        }
        .btn-search:hover { background: var(--accent-dark); }
        .btn-reset {
            background: #f4f6fb;
            color: #6c757d;
            border: 2px solid #edf0f7;
            border-radius: 10px;
            padding: 10px 18px;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            transition: 0.2s;
        }
        .btn-reset:hover { background: #e9ecef; color: #495057; }
        .btn-detail {
            background: #eef2ff;
            color: #4361ee;
            border: none;
            border-radius: 8px;
            padding: 6px 14px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.2s;
        }
        .btn-detail:hover { background: #4361ee; color: #fff; }
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-muted-custom);
        }
        .empty-state i { font-size: 48px; margin-bottom: 16px; opacity: 0.4; }
        .empty-state p { font-size: 15px; }

        /* ===== PAGINATION ===== */
        .pagination .page-link {
            border: 2px solid #edf0f7;
            color: #3a3f50;
            font-weight: 600;
            font-size: 13px;
            border-radius: 8px !important;
            margin: 0 3px;
            padding: 6px 13px;
        }
        .pagination .page-item.active .page-link {
            background: var(--accent);
            border-color: var(--accent);
            color: #fff;
        }
        .pagination .page-link:hover { border-color: var(--accent); color: var(--accent); }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<nav class="sidebar">
    <div class="sidebar-logo">
        <a href="../index.php">
            <i class="fa-solid fa-book-open"></i>
            Ngọc<span>Thạch</span>
        </a>
        <span class="sidebar-badge">ADMIN</span>
    </div>

    <div class="sidebar-section-title">Quản lý</div>
    <a href="index.php" class="nav-link-admin <?= $currentPage === 'dashboard' ? 'active' : '' ?>">
        <i class="fa-solid fa-gauge-high"></i> Dashboard
    </a>
    <a href="don_hang.php" class="nav-link-admin <?= $currentPage === 'don_hang' ? 'active' : '' ?>">
        <i class="fa-solid fa-magnifying-glass"></i> Tra cứu đơn hàng
    </a>
    <a href="lich_su_khach.php" class="nav-link-admin <?= $currentPage === 'lich_su_khach' ? 'active' : '' ?>">
        <i class="fa-solid fa-clock-rotate-left"></i> Lịch sử mua hàng khách
    </a>
    <a href="thong_ke.php" class="nav-link-admin <?= $currentPage === 'thong_ke' ? 'active' : '' ?>">
        <i class="fa-solid fa-chart-line"></i> Thống kê doanh thu
    </a>

    <div class="sidebar-section-title">Hệ thống</div>
    <a href="../index.php" class="nav-link-admin">
        <i class="fa-solid fa-store"></i> Về trang cửa hàng
    </a>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="sidebar-avatar"><?= strtoupper(mb_substr($adminName, 0, 1)) ?></div>
            <div class="sidebar-user-info">
                <div class="name"><?= htmlspecialchars($adminName) ?></div>
                <div class="role">Quản trị viên</div>
            </div>
        </div>
        <a href="../logout.php" class="btn-logout-sidebar">
            <i class="fa-solid fa-right-from-bracket"></i> Đăng xuất
        </a>
    </div>
</nav>

<!-- MAIN CONTENT -->
<div class="main-content">
    <!-- TOP BAR -->
    <div class="topbar">
        <div class="topbar-title">
            <?= $pageTitle ?? 'Dashboard' ?>
            <small><?= $pageSubtitle ?? '' ?></small>
        </div>
        <div class="topbar-right">
            <span class="topbar-time" id="topbar-clock"></span>
            <a href="../index.php" class="topbar-home">
                <i class="fa-solid fa-house me-1"></i> Trang chủ
            </a>
        </div>
    </div>

<!-- TOAST CONTAINER - Dùng chung cho mọi trang admin -->
<div id="toast-container" style="
    position: fixed;
    bottom: 24px;
    right: 24px;
    z-index: 9999;
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    pointer-events: none;
">
</div>
<style>
#toast-container > div { pointer-events: all; }
@keyframes livePulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.3; transform: scale(0.7); }
}
</style>

    <!-- PAGE BODY starts here -->
    <div class="page-body">
