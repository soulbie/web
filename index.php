<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
$isAdmin    = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
$userName   = $_SESSION['ho_ten'] ?? '';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ngọc Thạch Books - Tiệm Sách Trực Tuyến</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* KHU VỰC VOUCHER KHUYẾN MÃI */
        .promo-banner {
            background: linear-gradient(135deg, #1e3c72, #2a5298, #e67e22);
            border-radius: 12px;
            padding: 30px;
            margin-top: 20px;
        }
        .voucher-card {
            background: #fff;
            border-radius: 8px;
            display: flex;
            height: 100%;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }
        .voucher-card:hover { transform: translateY(-3px); }
        
        .voucher-left {
            background-color: #fff9f0;
            width: 35%;
            border-right: 2px dashed #e67e22; /* Đường cắt răng cưa */
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 15px 10px;
            color: #e67e22;
        }
        .voucher-right {
            width: 65%;
            padding: 15px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .btn-save-voucher {
            background-color: #0d5cb6;
            color: white;
            font-size: 12px;
            font-weight: bold;
            padding: 5px 15px;
            border-radius: 20px;
            border: none;
            transition: 0.3s;
        }
        .btn-save-voucher:hover { background-color: #084285; color: white; }
        .btn-saved { background-color: #6c757d !important; pointer-events: none; }
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }

        /* NAVBAR & NÚT BẤM */
        .search-bar-custom { border: 1px solid #ced4da; border-radius: 8px !important; overflow: hidden; height: 40px; }
        .search-btn-custom { background-color: #e67e22; color: white; border: none; padding: 0 25px; transition: 0.3s; }
        .search-btn-custom:hover { background-color: #d35400; color: white; }
        .nt-header-item { display: flex; flex-direction: column; align-items: center; color: #555; transition: 0.2s; cursor: pointer; }
        .nt-header-icon { font-size: 22px; margin-bottom: 2px; }
        .nt-header-text { font-size: 12px; white-space: nowrap; }
        .nt-header-item:hover { color: #e67e22; }
        .btn-lang { border: 1px solid #ddd; border-radius: 6px; padding: 4px 8px; background: #fff; }

        /* HIỆU ỨNG HOVER DROPDOWN CHO GIỎ HÀNG VÀ THÔNG BÁO (ĐÃ FIX LỆCH & THÊM DELAY) */
        @media (min-width: 992px) {
            .nt-nav-dropdown .dropdown-menu { 
                display: block; 
                visibility: hidden; 
                opacity: 0; 
                margin-top: 15px; /* Hiệu ứng trượt từ dưới lên */
                
                /* Neo chặt góc phải của bảng vào mép phải của icon, đẩy bảng sang trái để không tràn màn hình */
                right: -10px; 
                left: auto;
                
                /* Tác dụng: Bỏ chuột ra sẽ đợi 0.5s rồi mới từ từ mờ đi */
                transition: visibility 0s linear 0.5s, opacity 0.3s ease 0.5s, margin-top 0.3s ease 0.5s; 
            }
            .nt-nav-dropdown:hover .dropdown-menu { 
                visibility: visible; 
                opacity: 1; 
                margin-top: 0;
                /* Di chuột vào là hiện ra ngay lập tức, không delay */
                transition: visibility 0s, opacity 0.2s ease, margin-top 0.2s ease; 
            }
        }
        .mini-cart-item { display: flex; align-items: center; gap: 10px; border-bottom: 1px dashed #eee; padding-bottom: 10px; margin-bottom: 10px; }
        .mini-cart-item:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
        
        .noti-item { padding: 12px 15px; border-bottom: 1px solid #f1f1f1; font-size: 13px; }
        .noti-item:last-child { border-bottom: none; }
        .noti-item:hover { background-color: #fdfdfd; }

        /* CAROUSEL */
        .carousel-control-prev, .carousel-control-next { width: 8% !important; opacity: 0.8; transition: opacity 0.3s; }
        .carousel-control-prev { justify-content: flex-start !important; padding-left: 15px !important; }
        .carousel-control-next { justify-content: flex-end !important; padding-right: 15px !important; }
        .carousel-control-prev:hover, .carousel-control-next:hover { opacity: 1; }
        .carousel-control-prev-icon, .carousel-control-next-icon { background-color: rgba(230, 126, 34, 0.7) !important; border-radius: 50%; padding: 10px; background-size: 60%; }
        
        @media (min-width: 768px) { .carousel-item .col-md-6.text-md-start { padding-left: 5rem !important; } }
        @media (max-width: 767.98px) { .carousel-item img { margin-top: 20px !important; max-height: 250px !important; } }

        /* CARD SẢN PHẨM */
        .book-card { transition: transform 0.3s ease, box-shadow 0.3s ease; border: 1px solid #f0f0f0; }
        .book-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; border-color: #e67e22; }
        .btn-add-cart { color: #e67e22; border: 2px solid #e67e22; background: transparent; transition: 0.3s; }
        .btn-add-cart:hover { background: #e67e22; color: #fff; }
        .book-cover { height: 250px; object-fit: contain; padding: 15px; background-color: #fafafa; }
        /* HIỆU ỨNG VÀ BỐ CỤC CHÂN TRANG (FOOTER) */
        .footer-newsletter { background-color: #aeb4b9; padding: 25px 0; border-top: 5px solid #e67e22; }
        .footer-newsletter input { border-radius: 4px 0 0 4px; border: none; height: 42px; padding-left: 20px; outline: none; }
        .footer-newsletter button { border-radius: 0 4px 4px 0; height: 42px; background-color: #e67e22; color: white; border: none; padding: 0 25px; font-weight: bold; transition: 0.3s; }
        .footer-newsletter button:hover { background-color: #d35400; }
        
        .footer-main { background-color: #fff; padding: 50px 0 30px 0; }
        .footer-title { font-size: 16px; font-weight: bold; margin-bottom: 20px; text-transform: uppercase; color: #242424; }
        .footer-link { display: block; color: #555; text-decoration: none; font-size: 14px; margin-bottom: 12px; transition: 0.2s; }
        .footer-link:hover { color: #e67e22; padding-left: 5px; }
        .footer-text { font-size: 13px; color: #666; line-height: 1.8; }
        
        .social-icon { display: inline-flex; width: 36px; height: 36px; background-color: #666; color: white; align-items: center; justify-content: center; border-radius: 50%; margin-right: 10px; text-decoration: none; transition: 0.3s; font-size: 18px; }
        .social-icon:hover { background-color: #e67e22; transform: translateY(-3px); }
        
        .partner-logo { max-height: 35px; margin-right: 20px; margin-bottom: 15px; filter: grayscale(100%); opacity: 0.6; transition: 0.3s; object-fit: contain; }
        .partner-logo:hover { filter: grayscale(0%); opacity: 1; }
    </style>
</head>
<body>
    <!-- POPUP QUẢNG CÁO TÂY DU KÝ - SIÊU SALE -->
    <div class="modal fade" id="promoModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 15px; border: 3px solid #e67e22; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.3);">
                
                <!-- Nút tắt (X) lơ lửng góc phải -->
                <button type="button" class="btn-close shadow-sm bg-white rounded-circle p-2" data-bs-dismiss="modal" aria-label="Close" style="position: absolute; top: 15px; right: 15px; z-index: 10; opacity: 1;"></button>
                
                <div class="modal-body p-0 text-center" style="background: linear-gradient(180deg, #fff9f0 0%, #ffffff 100%);">
                    
                    <!-- Ảnh bìa sách -->
                    <div class="pt-4 pb-2" style="background-image: radial-gradient(circle, #fce4ec 0%, #fff9f0 70%);">
                        <img src="https://cdn1.fahasa.com/media/catalog/product/t/a/tay_du_ky_tien_truyen_1_2021_05_07_15_42_45.jpg" alt="Tây Du Ký" class="img-fluid" style="max-height: 220px; border-radius: 5px; box-shadow: 0 8px 15px rgba(0,0,0,0.2);">
                    </div>
                    
                    <!-- Thông tin Sale -->
                    <div class="p-4 pt-2">
                        <div class="badge text-white mb-2 py-1 px-3" style="background-color: #ff424e; font-size: 13px; border-radius: 20px;">
                            <i class="fa-solid fa-fire-flame-curved"></i> ƯU ĐÃI ĐỘC QUYỀN
                        </div>
                        <h4 class="fw-bold text-dark mb-1">Tây Du Ký (Trọn Bộ)</h4>
                        <p class="text-muted small mb-3">Chuyến thỉnh kinh rẻ nhất lịch sử, đọc xong thành tiên!</p>
                        
                        <div class="d-flex justify-content-center align-items-center gap-3 mb-4 p-3 rounded-3" style="background-color: #fff0f1; border: 1px dashed #ff424e;">
                            <span class="fw-bold" style="color: #ff424e; font-size: 28px;">84.500 ₫</span>
                            <div class="text-start">
                                <div class="text-muted text-decoration-line-through" style="font-size: 13px;">169.000 ₫</div>
                                <div class="fw-bold" style="color: #ff424e; font-size: 14px;">GIẢM 50%</div>
                            </div>
                        </div>
                        
                        <!-- Nút mua bay thẳng sang trang chi tiết -->
                        <a href="chi-tiet.php?id=5" class="btn w-100 fw-bold py-3 fs-5" style="background-color: #ff424e; color: #fff; border-radius: 30px; text-transform: uppercase;">
                            CHỐT ĐƠN NGAY <i class="fa-solid fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>

    <header class="bg-white border-bottom pb-2 pt-3 sticky-top shadow-sm">
        <div class="container d-flex align-items-center justify-content-between gap-3">
            
            <div class="d-flex align-items-center gap-3">
                <a href="index.php" class="text-decoration-none fw-bold fs-3" style="color: #e67e22;">
                    <i class="fa-solid fa-book-open"></i> NgọcThạch
                </a>
                <div class="dropdown d-none d-lg-block">
                    <button class="btn btn-link border-0 text-secondary d-flex align-items-center gap-1 shadow-none" type="button" data-bs-toggle="dropdown">
                        <i class="fa-solid fa-border-all fs-4"></i> 
                        <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
                    </button>
                    <ul class="dropdown-menu shadow-sm mt-2">
                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="filterBooks('all')">Tất cả sách</a></li>
                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="filterBooks('trinh-tham')">Trinh thám</a></li>
                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="filterBooks('tieu-thuyet')">Tiểu thuyết</a></li>
                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="filterBooks('thieu-nhi')">Sách thiếu nhi</a></li>
                    </ul>
                </div>
            </div>

            <div class="flex-grow-1 mx-lg-4 d-none d-md-block">
                <form class="input-group search-bar-custom shadow-sm" onsubmit="searchBooks(event, 'search-input-desktop')">
                    <input type="text" id="search-input-desktop" class="form-control border-0 shadow-none px-3" placeholder="Tìm tên sách, tác giả...">
                    <button class="btn search-btn-custom" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                </form>
            </div>

            <div class="d-flex align-items-center gap-3 gap-lg-4">
                
               <div class="nav-item dropdown nt-nav-dropdown d-none d-lg-block">
    <a href="#" class="text-decoration-none nt-header-item position-relative">
        <i class="fa-regular fa-bell nt-header-icon"></i>
        <span id="noti-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger d-none" style="transform: translate(-30%, -10%) !important; font-size: 10px;">0</span>
        <div class="nt-header-text">Thông Báo</div>
    </a>
    <div class="dropdown-menu dropdown-menu-end shadow-lg p-0 border-0 rounded-3 mt-2" style="width: 340px;">
        <div class="p-3 border-bottom d-flex justify-content-between align-items-center" style="background-color: #f8f9fa; border-radius: 8px 8px 0 0;">
            <span class="fw-bold text-dark">Thông báo mới nhận</span>
            <a href="javascript:void(0)" class="text-decoration-none fw-normal" style="font-size: 12px; color: #0d5cb6;" onclick="markAllAsRead(event)">Đánh dấu tất cả đã đọc</a>
        </div>
        <div id="noti-list" style="max-height: 350px; overflow-y: auto;">
            </div>
    </div>
</div>
                
                <div class="nav-item dropdown nt-nav-dropdown">
                    <a href="gio-hang.php" class="text-decoration-none nt-header-item position-relative">
                        <i class="fa-solid fa-cart-shopping nt-header-icon"></i>
                        <span id="header-cart-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill text-white border border-white" style="background-color: #d35400; transform: translate(-30%, -10%) !important;">0</span>
                        <div class="nt-header-text d-none d-sm-block">Giỏ Hàng</div>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end shadow-lg p-3 border-0 rounded-3 mt-2" style="width: 330px;">
                        <div class="text-muted small fw-semibold mb-3 border-bottom pb-2">Sản phẩm mới thêm</div>
                        <div id="mini-cart-list" style="max-height: 250px; overflow-y: auto; padding-right: 5px;">
                            </div>
                        <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                            <span class="small text-muted fw-bold" id="mini-cart-total-items">0 sản phẩm</span>
                            <a href="gio-hang.php" class="btn btn-sm text-white fw-bold px-3 py-2 rounded-2" style="background-color: #e67e22;">XEM GIỎ HÀNG</a>
                        </div>
                    </div>
                </div>
                <!-- NÚT ĐĂNG NHẬP / TÀI KHOẢN -->
                <?php if ($isLoggedIn): ?>
                <div class="nav-item dropdown nt-nav-dropdown d-none d-lg-flex">
                    <a href="#" class="text-decoration-none nt-header-item position-relative">
                        <i class="fa-solid fa-circle-user nt-header-icon" style="color:#e67e22;"></i>
                        <div class="nt-header-text"><?= htmlspecialchars($userName) ?></div>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end shadow-lg p-2 border-0 rounded-3 mt-2" style="width:200px;">
                        <?php if ($isAdmin): ?>
                        <a class="dropdown-item rounded-2 py-2" href="admin/index.php">
                            <i class="fa-solid fa-gauge-high me-2" style="color:#e67e22;"></i>Trang Admin
                        </a>
                        <div class="dropdown-divider"></div>
                        <?php endif; ?>
                        <a class="dropdown-item rounded-2 py-2 text-danger" href="logout.php">
                            <i class="fa-solid fa-right-from-bracket me-2"></i>Đăng xuất
                        </a>
                    </div>
                </div>
                <?php else: ?>
                <a href="login.php" class="d-none d-lg-flex text-decoration-none nt-header-item">
                    <i class="fa-solid fa-right-to-bracket nt-header-icon"></i>
                    <div class="nt-header-text">Đăng nhập</div>
                </a>
                <?php endif; ?>

                <button class="navbar-toggler d-block d-lg-none border-0 shadow-none text-secondary fs-2 px-1" type="button" data-bs-toggle="collapse" data-bs-target="#menuMobile">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>
        </div>
        
        <div class="collapse d-lg-none mt-3 border-top pt-3" id="menuMobile">
            <div class="container">
                <form class="input-group search-bar-custom mb-3 shadow-sm" onsubmit="searchBooks(event, 'search-input-mobile')">
                    <input type="text" id="search-input-mobile" class="form-control border-0 shadow-none px-3" placeholder="Tìm kiếm sách, tác giả...">
                    <button class="btn search-btn-custom" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                </form>
                <ul class="list-unstyled mb-0 fw-semibold text-secondary">
                    <li class="py-2 border-bottom"><a href="#" class="text-decoration-none text-dark"><i class="fa-solid fa-fire text-danger me-2"></i> Trinh thám</a></li>
                    <li class="py-2 border-bottom"><a href="#" class="text-decoration-none text-dark"><i class="fa-solid fa-book text-primary me-2"></i> Tiểu thuyết</a></li>
                    <?php if ($isLoggedIn): ?>
                    <?php if ($isAdmin): ?>
                    <li class="py-2 border-bottom"><a href="admin/index.php" class="text-decoration-none text-dark"><i class="fa-solid fa-gauge-high me-2" style="color:#e67e22;"></i> Trang Admin</a></li>
                    <?php endif; ?>
                    <li class="py-2"><a href="logout.php" class="text-decoration-none text-danger"><i class="fa-solid fa-right-from-bracket me-2"></i> Đăng xuất</a></li>
                    <?php else: ?>
                    <li class="py-2"><a href="login.php" class="text-decoration-none text-dark"><i class="fa-solid fa-right-to-bracket me-2" style="color:#e67e22;"></i> Đăng nhập</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </header>

    <div class="container mt-4">
        <div id="bannerSach" class="carousel slide shadow-lg rounded overflow-hidden" data-bs-ride="carousel" data-bs-interval="3500">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#bannerSach" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#bannerSach" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#bannerSach" data-bs-slide-to="2" aria-label="Slide 3"></button>
                <button type="button" data-bs-target="#bannerSach" data-bs-slide-to="3" aria-label="Slide 4"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active" style="background: linear-gradient(135deg, #1e3c72, #2a5298); min-height: 400px;">
                    <div class="container h-100">
                        <div class="row h-100 align-items-center p-4 p-md-5">
                            <div class="col-md-6 text-white text-center text-md-start mb-4 mb-md-0">
                                <h2 class="display-5 fw-bold" style="color: #f1c40f;">Đêm Vô Tận</h2>
                                <p class="lead">Kỳ án bí ẩn của Agatha Christie</p>
                                <a href="chi-tiet.php?id=1" target="_blank" class="btn btn-warning btn-lg fw-bold mt-2 shadow-sm" style="background-color: #e67e22; color: #fff; border: none; z-index: 10;">XEM NGAY</a>
                            </div>
                            <div class="col-md-6 text-center"><img src="https://www.nxbtre.com.vn/Images/Book/nxbtre_full_24342019_043414.jpg" alt="Đêm Vô Tận" class="img-fluid rounded shadow" style="max-height: 320px; object-fit: contain;"></div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item" style="background: linear-gradient(135deg, #2c3e50, #000000); min-height: 400px;">
                    <div class="container h-100">
                        <div class="row h-100 align-items-center p-4 p-md-5">
                            <div class="col-md-6 text-white text-center text-md-start mb-4 mb-md-0">
                                <h2 class="display-5 fw-bold" style="color: #3498db;">Sherlock Holmes</h2>
                                <p class="lead">Bộ sưu tập hoàn chỉnh tuyệt đỉnh</p>
                                <a href="chi-tiet.php?id=2" target="_blank" class="btn btn-info btn-lg fw-bold mt-2 text-white shadow-sm" style="border: none; z-index: 10;">XEM NGAY</a>
                            </div>
                            <div class="col-md-6 text-center"><img src="https://product.hstatic.net/1000328521/product/thumnb_bo_trang_da_0a57e502363b4dd6b032dba3b27ca0b3_master.jpg" alt="Sherlock Holmes" class="img-fluid rounded shadow" style="max-height: 320px; object-fit: contain;"></div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item" style="background: linear-gradient(135deg, #b92b27, #1565C0); min-height: 400px;">
                    <div class="container h-100">
                        <div class="row h-100 align-items-center p-4 p-md-5">
                            <div class="col-md-6 text-white text-center text-md-start mb-4 mb-md-0">
                                <h2 class="display-5 fw-bold" style="color: #2ecc71;">Năm Chú Heo Con</h2>
                                <p class="lead">Kiệt tác trinh thám tâm lý</p>
                                <a href="chi-tiet.php?id=3" target="_blank" class="btn btn-success btn-lg fw-bold mt-2 shadow-sm" style="border: none; z-index: 10;">XEM NGAY</a>
                            </div>
                            <div class="col-md-6 text-center"><img src="https://www.nxbtre.com.vn/Images/Book/nxbtre_full_22292020_032939.jpg" alt="Năm Chú Heo Con" class="img-fluid rounded shadow" style="max-height: 320px; object-fit: contain;"></div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item" style="background: linear-gradient(135deg, #4b6cb7, #182848); min-height: 400px;">
                    <div class="container h-100">
                        <div class="row h-100 align-items-center p-4 p-md-5">
                            <div class="col-md-6 text-white text-center text-md-start mb-4 mb-md-0">
                                <h2 class="display-5 fw-bold" style="color: #e74c3c;">Ngòi bút tẩm độc</h2>
                                <p class="lead">Hồi hộp đến trang cuối cùng</p>
                                <a href="chi-tiet.php?id=4" target="_blank" class="btn btn-danger btn-lg fw-bold mt-2 shadow-sm" style="border: none; z-index: 10;">XEM NGAY</a>
                            </div>
                            <div class="col-md-6 text-center"><img src="https://static.oreka.vn/800-800_cd527af3-1b61-4e51-a081-9b0ee1f9fe17.webp" alt="Ngòi bút tẩm độc" class="img-fluid rounded shadow" style="max-height: 320px; object-fit: contain;"></div>
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#bannerSach" data-bs-slide="prev"><span class="carousel-control-prev-icon" aria-hidden="true"></span></button>
            <button class="carousel-control-next" type="button" data-bs-target="#bannerSach" data-bs-slide="next"><span class="carousel-control-next-icon" aria-hidden="true"></span></button>
        </div>
    </div>
    <div class="container mt-4">
        <div class="promo-banner shadow">
            <div class="text-center mb-4">
                <h2 class="fw-bold text-white mb-0" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">SINH NHẬT NGỌC THẠCH - KHUYẾN MÃI TUNG NÓC</h2>
                <p class="text-white-50 mt-1">Lưu ngay kẻo lỡ - Số lượng có hạn!</p>
            </div>
            
            <div class="row g-3">
                <div class="col-md-6 col-lg-3">
                    <div class="voucher-card">
                        <div class="voucher-left">
                            <i class="fa-solid fa-ticket fs-2 mb-1"></i>
                            <span class="fw-bold" style="font-size: 13px;">Mã giảm</span>
                        </div>
                        <div class="voucher-right">
                            <div>
                                <h6 class="fw-bold mb-1" style="font-size: 14px;">Giảm 10K Toàn Sàn</h6>
                                <p class="text-muted mb-0" style="font-size: 11px;">Đơn hàng từ 150K</p>
                            </div>
                            <div class="d-flex justify-content-between align-items-end mt-2">
                                <span class="text-primary" style="font-size: 11px;">HSD: 30/04</span>
                                <button class="btn-save-voucher" onclick="saveVoucher(this)">Lưu mã</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="voucher-card">
                        <div class="voucher-left">
                            <i class="fa-solid fa-ticket fs-2 mb-1"></i>
                            <span class="fw-bold" style="font-size: 13px;">Mã giảm</span>
                        </div>
                        <div class="voucher-right">
                            <div>
                                <h6 class="fw-bold mb-1" style="font-size: 14px;">Giảm 20K Toàn Sàn</h6>
                                <p class="text-muted mb-0" style="font-size: 11px;">Đơn hàng từ 300K</p>
                            </div>
                            <div class="d-flex justify-content-between align-items-end mt-2">
                                <span class="text-primary" style="font-size: 11px;">HSD: 30/04</span>
                                <button class="btn-save-voucher" onclick="saveVoucher(this)">Lưu mã</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="voucher-card">
                        <div class="voucher-left">
                            <i class="fa-solid fa-tags fs-2 mb-1"></i>
                            <span class="fw-bold" style="font-size: 13px;">Mã giảm</span>
                        </div>
                        <div class="voucher-right">
                            <div>
                                <h6 class="fw-bold mb-1" style="font-size: 14px;">Giảm 50K Toàn Sàn</h6>
                                <p class="text-muted mb-0" style="font-size: 11px;">Đơn hàng từ 500K</p>
                            </div>
                            <div class="d-flex justify-content-between align-items-end mt-2">
                                <span class="text-primary" style="font-size: 11px;">HSD: 30/04</span>
                                <button class="btn-save-voucher" onclick="saveVoucher(this)">Lưu mã</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="voucher-card">
                        <div class="voucher-left" style="background-color: #e8f5e9; border-right-color: #4caf50; color: #2e7d32;">
                            <i class="fa-solid fa-truck-fast fs-2 mb-1"></i>
                            <span class="fw-bold" style="font-size: 13px;">Freeship</span>
                        </div>
                        <div class="voucher-right">
                            <div>
                                <h6 class="fw-bold mb-1" style="font-size: 14px;">Freeship 20K</h6>
                                <p class="text-muted mb-0" style="font-size: 11px;">Mọi đơn hàng từ 200k</p>
                            </div>
                            <div class="d-flex justify-content-between align-items-end mt-2">
                                <span class="text-primary" style="font-size: 11px;">HSD: 30/04</span>
                                <button class="btn-save-voucher" onclick="saveVoucher(this)">Lưu mã</button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

   <div class="container mt-5 pt-3 mb-5">
        <div class="d-flex justify-content-between align-items-end mb-4 p-2 rounded" style="background-color: #f1f1f1; border-left: 5px solid #e67e22;">
            <h2 id="shelf-title" class="fw-bold m-0" style="color: #2c3e50; font-size: 24px;">TẤT CẢ SÁCH</h2>
           <a href="san-pham.php" class="text-decoration-none" style="color: #e67e22; font-weight: 600; font-size: 15px;">Xem tất cả <i class="fa-solid fa-angle-right"></i></a>
        </div>

        <div id="book-shelf" class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3 g-md-4">
            
        </div>
    </div>
    <!-- ================= CHATBOT BONG BÓNG ================= -->
    <div id="chat-widget" style="position: fixed; bottom: 25px; right: 25px; z-index: 9999;">
        
        <!-- Bảng Chat (Ẩn mặc định) -->
        <div id="chat-box" class="shadow-lg rounded-4 overflow-hidden d-none" style="width: 320px; background: #fff; border: 1px solid #ddd; margin-bottom: 15px; transition: 0.3s; box-shadow: 0 10px 25px rgba(0,0,0,0.2)!important;">
            
            <!-- Header Chat (Đã fix lỗi ảnh bằng icon FontAwesome) -->
            <div class="text-white p-3 d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #e67e22, #d35400);">
                <div class="fw-bold d-flex align-items-center gap-2">
                    <div class="bg-white rounded-circle d-flex align-items-center justify-content-center" style="width: 28px; height: 28px; color: #e67e22;">
                        <i class="fa-solid fa-robot"></i>
                    </div>
                    Jelly Chat Bot
                </div>
                <button class="btn-close btn-close-white shadow-none" onclick="toggleChat()" style="font-size: 12px;"></button>
            </div>
            
            <!-- Thân Chat -->
            <div class="p-3" style="height: 300px; overflow-y: auto; background-color: #f4f7f6; scroll-behavior: smooth;" id="chat-body">
                <div class="mb-3 d-flex justify-content-start">
                    <div class="text-dark p-2 rounded-3 text-wrap text-start shadow-sm" style="font-size: 13px; max-width: 85%; background-color: #fff; border-bottom-left-radius: 2px !important;">
                        Kính chào quý khách! 👋<br>Tôi là Jelly, trợ lý ảo của Ngọc Thạch Books. Quý khách cần hỗ trợ thông tin gì ạ?
                    </div>
                </div>
                <!-- Tin nhắn sẽ được nhét vào đây -->
                <div id="chat-messages"></div>
            </div>
            
            <!-- Chỗ gõ phím -->
            <div class="p-2 border-top bg-white d-flex align-items-center gap-2">
                <input type="text" id="chat-input" class="form-control shadow-none border-0 bg-light rounded-pill px-3" placeholder="Nhập tin nhắn..." onkeypress="if(event.key === 'Enter') sendMsg()">
                <button class="btn rounded-circle shadow-none d-flex justify-content-center align-items-center" onclick="sendMsg()" style="width: 38px; height: 38px; background-color: #e67e22; color: #fff;">
                    <i class="fa-solid fa-paper-plane" style="font-size: 14px; margin-left: -2px;"></i>
                </button>
            </div>
        </div>

        <!-- Nút bấm nổi -->
        <button onclick="toggleChat()" class="btn rounded-circle shadow-lg d-flex justify-content-center align-items-center" style="width: 60px; height: 60px; background-color: #e67e22; color: #fff; font-size: 26px; float: right; transition: transform 0.2s;">
            <i class="fa-solid fa-comments"></i>
        </button>
    </div>
    <!-- ================= FOOTER ================= -->
    <footer>
        <!-- Khu vực đăng ký nhận tin -->
        <div class="footer-newsletter">
            <div class="container">
                <div class="row align-items-center justify-content-center">
                    <div class="col-md-5 text-white d-flex align-items-center gap-3 mb-3 mb-md-0 justify-content-md-end">
                        <i class="fa-regular fa-envelope fs-2"></i>
                        <span class="fs-5 fw-bold" style="letter-spacing: 1px;">ĐĂNG KÝ NHẬN BẢN TIN</span>
                    </div>
                    <div class="col-md-6">
                        <form class="d-flex" onsubmit="event.preventDefault(); alert('Cảm ơn bạn! Ngọc Thạch Books đã ghi nhận Email này.');">
                            <input type="email" class="form-control shadow-none w-100" placeholder="Nhập địa chỉ email của bạn..." required>
                            <button type="submit" class="btn btn-warning flex-shrink-0">Đăng ký</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Nội dung chính -->
      <!-- Nội dung chính -->
        <div class="footer-main">
            <div class="container">
                <div class="row g-4">
                    <!-- Cột 1: Thông tin công ty & Fanpage -->
                    <div class="col-lg-4 border-end pe-lg-4">
                        <a href="index.php" class="text-decoration-none fw-bold fs-2 mb-3 d-block" style="color: #e67e22;">
                            <i class="fa-solid fa-book-open"></i> NgọcThạch
                        </a>
                        <p class="footer-text mb-4">
                            <strong>Công Ty Cổ Phần Phát Hành Sách Ngọc Thạch</strong><br>
                            Tầng 5, 120 Yên Lãng, Đống Đa, Hà Nội, Việt Nam<br><br>
                            NgọcThạch Books nhận đặt hàng trực tuyến và giao hàng tận nơi. KHÔNG hỗ trợ đặt mua và nhận hàng trực tiếp tại văn phòng.
                        </p>
                        <!-- Biểu tượng Bộ Công Thương -->
                        <div class="mb-4">
                            <img src="https://frontend.tikicdn.com/_desktop-next/static/img/footer/bo-cong-thuong-2.png" height="36" alt="Đã thông báo bộ công thương">
                        </div>
                        <!-- Mạng xã hội -->
                        <div class="mb-3">
                            <a href="#" class="social-icon"><i class="fa-brands fa-facebook-f"></i></a>
                            <a href="#" class="social-icon"><i class="fa-brands fa-instagram"></i></a>
                            <a href="#" class="social-icon"><i class="fa-brands fa-youtube"></i></a>
                            <a href="#" class="social-icon"><i class="fa-brands fa-tiktok"></i></a>
                        </div>
                        
                        <!-- Nhúng Fanpage Facebook (Đã sửa link thành soultothebee) -->
                        <div class="mt-4 rounded overflow-hidden shadow-sm" style="border: 1px solid #eee; background: #fff;">
                            <iframe 
                                src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2Fsoultothebee&tabs=&width=340&height=130&small_header=false&adapt_container_width=true&hide_cover=false&show_facepile=true&appId" 
                                width="100%" 
                                height="130" 
                                style="border:none;overflow:hidden" 
                                scrolling="no" 
                                frameborder="0" 
                                allowfullscreen="true" 
                                allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share">
                            </iframe>
                        </div>
                    </div>

                    <!-- Cột 2: Các đường link -->
                    <div class="col-lg-8 ps-lg-4 pt-2">
                        <div class="row">
                            <div class="col-sm-4 mb-4">
                                <h5 class="footer-title">DỊCH VỤ</h5>
                                <a href="#" class="footer-link">Điều khoản sử dụng</a>
                                <a href="#" class="footer-link">Chính sách bảo mật thông tin</a>
                                <a href="#" class="footer-link">Chính sách bảo mật thanh toán</a>
                                <a href="#" class="footer-link">Giới thiệu Ngọc Thạch Books</a>
                                <a href="#" class="footer-link">Hệ thống nhà sách</a>
                            </div>
                            <div class="col-sm-4 mb-4">
                                <h5 class="footer-title">HỖ TRỢ</h5>
                                <a href="#" class="footer-link">Chính sách đổi - trả - hoàn tiền</a>
                                <a href="#" class="footer-link">Chính sách bảo hành - bồi hoàn</a>
                                <a href="#" class="footer-link">Chính sách vận chuyển</a>
                                <a href="#" class="footer-link">Chính sách khách sỉ</a>
                            </div>
                            <div class="col-sm-4 mb-4">
                                <h5 class="footer-title">TÀI KHOẢN CỦA TÔI</h5>
                                <a href="#" class="footer-link">Đăng nhập/Tạo tài khoản</a>
                                <a href="#" class="footer-link">Thay đổi địa chỉ giao hàng</a>
                                <a href="#" class="footer-link">Chi tiết tài khoản</a>
                                <a href="#" class="footer-link">Lịch sử mua hàng</a>
                            </div>
                        </div>

                        <!-- Cột Liên hệ & Đối tác (Thanh toán, Bản đồ) -->
                        <div class="mt-4 pt-4 border-top">
                            <h5 class="footer-title mb-3">LIÊN HỆ MUA HÀNG</h5>
                            <div class="row footer-text mb-3 fw-semibold text-dark">
                                <div class="col-md-4 mb-2"><i class="fa-solid fa-location-dot me-2" style="color: #e67e22;"></i> 120 Yên Lãng, Đống Đa, Hà Nội</div>
                                <div class="col-md-4 mb-2"><i class="fa-solid fa-envelope me-2" style="color: #e67e22;"></i> cskh@ngocthach.com</div>
                                <div class="col-md-4 mb-2"><i class="fa-solid fa-phone me-2" style="color: #e67e22;"></i> Hotline: 1900 1234</div>
                            </div>
                            
                            <!-- Bản đồ -->
                            <div class="w-100 rounded-3 overflow-hidden shadow-sm mb-4" style="height: 200px; border: 1px solid #eee;">
                                <iframe 
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3724.554562856412!2d105.81226417575006!3d21.01048538063441!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3135ac9d65911ef1%3A0x6a4df45cca423e18!2zMTIwIFAuWcOqbiBMw6NuZywgVGjhu4tuaCBRdWFuZywgxJDhu5FuZyDEkGEsIEjDoCBO4buZaSAxMDAwMDAsIFZp4buHdCBOYW0!5e0!3m2!1svi!2s!4v1775140374358!5m2!1svi!2s" 
                                    width="100%" 
                                    height="100%" 
                                    style="border:0;" 
                                    allowfullscreen="" 
                                    loading="lazy" 
                                    referrerpolicy="no-referrer-when-downgrade">
                                </iframe>
                            </div>
                            

                            
                            <!-- Logo thanh toán -->
                            <div class="d-flex flex-wrap align-items-center mt-3">
                                <img src="https://cdn.haitrieu.com/wp-content/uploads/2022/10/Logo-VNPAY-QR-1.png" class="partner-logo" alt="VNPAY">
                                <img src="https://cdn.haitrieu.com/wp-content/uploads/2022/10/Logo-MoMo-Transparent.png" class="partner-logo" alt="MoMo">
                                <img src="https://cdn.haitrieu.com/wp-content/uploads/2022/10/Logo-ShopeePay-V.png" class="partner-logo" alt="ShopeePay">
                                <img src="https://cdn.haitrieu.com/wp-content/uploads/2022/10/Logo-ZaloPay.png" class="partner-logo" alt="ZaloPay">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Bản quyền cuối cùng -->
        <div class="text-center py-3 text-white" style="background-color: #242424; font-size: 13px;">
            © 2026 Bản quyền thuộc về Ngọc Thạch Books.
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Cần kho dữ liệu để mini-cart biết lấy ảnh và giá ở đâu
       // 1. DATABASE CỦA TRANG CHỦ (Đã phân loại danh mục)
        const dbSach = {
            "1": { ten: "Đêm Vô Tận", tacGia: "Agatha Christie", giaSale: "150.000 ₫", anhBia: "https://www.nxbtre.com.vn/Images/Book/nxbtre_full_24342019_043414.jpg", dm: "trinh-tham" },
            "2": { ten: "Sherlock Holmes Toàn Tập", tacGia: "Arthur Conan Doyle", giaSale: "249.000 ₫", anhBia: "https://product.hstatic.net/1000328521/product/thumnb_bo_trang_da_0a57e502363b4dd6b032dba3b27ca0b3_master.jpg", dm: "trinh-tham" },
            "3": { ten: "Năm Chú Heo Con", tacGia: "Agatha Christie", giaSale: "99.000 ₫", anhBia: "https://www.nxbtre.com.vn/Images/Book/nxbtre_full_22292020_032939.jpg", dm: "trinh-tham" },
            "4": { ten: "Ngòi bút tẩm độc", tacGia: "Agatha Christie", giaSale: "125.000 ₫", anhBia: "https://static.oreka.vn/800-800_cd527af3-1b61-4e51-a081-9b0ee1f9fe17.webp", dm: "trinh-tham" },
            "5": { ten: "Tây Du Ký (Trọn Bộ)", tacGia: "Ngô Thừa Ân", giaSale: "169.000 ₫", anhBia: "https://cdn1.fahasa.com/media/catalog/product/t/a/tay_du_ky_tien_truyen_1_2021_05_07_15_42_45.jpg", dm: "tieu-thuyet" },
            "6": { ten: "Tận cùng là cái chết", tacGia: "Agatha Christie", giaSale: "199.000 ₫", anhBia: "https://cdn1.fahasa.com/media/flashmagazine/images/page_images/tan_cung_la_cai_chet___death_comes_as_the_end_tai_ban_2026/2026_03_18_14_14_21_1-390x510.jpg", dm: "trinh-tham" },
            "7": { ten: "Ngôi nhà quái dị", tacGia: "Agatha Christie", giaSale: "219.000 ₫", anhBia: "https://cdn1.fahasa.com/media/flashmagazine/images/page_images/ngoi_nha_quai_di_tai_ban_2020/2021_06_11_15_57_25_1-390x510.jpg", dm: "trinh-tham" },
            "8": { ten: "Và rồi chẳng còn ai", tacGia: "Agatha Christie", giaSale: "200.000 ₫", anhBia: "https://cdn1.fahasa.com/media/flashmagazine/images/page_images/va_roi_chang_con_ai___and_then_there_were_none_tu_tua_cu_muoi_nguoi_da_den_nho/2024_02_29_17_38_24_1-390x510.jpg", dm: "trinh-tham" },
            "9": { ten: "Sau tang lễ", tacGia: "Agatha Christie", giaSale: "149.000 ₫", anhBia: "https://www.nxbtre.com.vn/Images/Book/nxbtre_full_15422022_094208.jpg", dm: "trinh-tham" },
            "10": { ten: "Trường ca Achilles", tacGia: "Madeline Miller", giaSale: "229.000 ₫", anhBia: "https://cdn1.fahasa.com/media/catalog/product/t/r/truong_ca_achilles_1_2021_12_09_15_24_44.jpg", dm: "tieu-thuyet" },
            "11": { ten: "Cô gái đến từ hôm qua", tacGia: "Nguyễn Nhật Ánh", giaSale: "29.000 ₫", anhBia: "https://cdn1.fahasa.com/media/flashmagazine/images/page_images/co_gai_den_tu_hom_qua_tai_ban_2022/2023_02_24_10_48_29_1-390x510.jpg", dm: "thieu-nhi" },
            "12": { ten: "Mưa đỏ", tacGia: "Chu Lai", giaSale: "200.000 ₫", anhBia: "https://cdn1.fahasa.com/media/catalog/product/m/u/muado_1.jpg", dm: "tieu-thuyet" },
            "13": { ten: "Tiểu Thuyết Conan", tacGia: "Gosho Aoyama", giaSale: "50.000 ₫", anhBia: "https://cdn1.fahasa.com/media/catalog/product/t/i/tieu_thuyet_tham_tu_lung_danh_conan_ngoi_sao_5_canh_1_trieu_do_bia.jpg", dm: "thieu-nhi" },
            "14": { ten: "Người Ếch", tacGia: "Shichiri Nakayama", giaSale: "137.000 ₫", anhBia: "https://cdn1.fahasa.com/media/catalog/product/b/i/bia1-nguoiech.png", dm: "trinh-tham" },
            "15": { ten: "Thiên sứ nhà bên (Tập 9)", tacGia: "Saekisan", giaSale: "149.000 ₫", anhBia: "https://cdn1.fahasa.com/media/catalog/product/t/h/thien_su_nha_ben_tap_9_ban_pho_thong.jpg", dm: "thieu-nhi" },
            "16": { ten: "Hannibal trỗi dậy", tacGia: "Thomas Harris", giaSale: "117.000 ₫", anhBia: "https://cdn1.fahasa.com/media/catalog/product/h/a/hannibal_troi_day-01.jpg", dm: "trinh-tham" }
        };

        // HÀM TỰ ĐỘNG IN SÁCH RA MÀN HÌNH THEO DANH MỤC
        function filterBooks(category) {
            const shelf = document.getElementById('book-shelf');
            shelf.innerHTML = ''; // Xóa sạch sách cũ trên kệ
            let count = 0;
            
            // Cập nhật cái tiêu đề cho ngầu
            let titleMap = {
                'all': 'TẤT CẢ SÁCH',
                'trinh-tham': 'KỆ SÁCH TRINH THÁM',
                'tieu-thuyet': 'TIỂU THUYẾT - KINH ĐIỂN',
                'thieu-nhi': 'SÁCH THIẾU NHI - TUỔI TEEN'
            };
            document.getElementById('shelf-title').innerText = titleMap[category];

            // Lặp qua từng cuốn, trùng danh mục thì in ra
            for(let id in dbSach) {
                let sach = dbSach[id];
                if(category === 'all' || sach.dm === category) {
                    shelf.innerHTML += `
                        <div class="col" style="animation: fadeIn 0.4s;">
                            <div class="card h-100 book-card shadow-sm border-0 rounded-3 overflow-hidden">
                                <a href="chi-tiet.php?id=${id}"><img src="${sach.anhBia}" class="card-img-top book-cover" alt="${sach.ten}"></a>
                                <div class="card-body text-center pb-0">
                                    <a href="chi-tiet.php?id=${id}" class="text-decoration-none text-dark">
                                        <h5 class="card-title fw-bold" style="font-size: 15px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; height: 36px; line-height: 18px;">${sach.ten}</h5>
                                    </a>
                                    <p class="text-muted small mb-2" style="font-size: 12px;">${sach.tacGia}</p>
                                    <h5 class="text-danger fw-bold mb-3" style="font-size: 16px;">${sach.giaSale}</h5>
                                </div>
                                <div class="card-footer bg-white border-0 pt-0 pb-3 text-center">
                                    <button class="btn btn-add-cart w-100 fw-bold rounded-pill shadow-sm" style="font-size: 13px; padding: 6px 12px;" onclick="addToCart('${id}')"><i class="fa-solid fa-cart-plus"></i> Thêm vào giỏ</button>
                                </div>
                            </div>
                        </div>
                    `;
                    count++;
                }
            }
            if(count === 0) shelf.innerHTML = `<div class="col-12 text-center py-5 text-muted">Chưa có sách trong danh mục này.</div>`;
        }

        // Chạy lệnh này đầu tiên khi web vừa bật lên để in "Tất cả sách" ra
        filterBooks('all');
       // 1. CHỨC NĂNG THÊM THÔNG BÁO (Đã nâng cấp thêm cờ 'read: false')
        function addNotification(sachName) {
            let notis = JSON.parse(localStorage.getItem('notifications')) || [];
            let now = new Date();
            let timeStr = ("0"+now.getHours()).slice(-2) + ":" + ("0"+now.getMinutes()).slice(-2) + " - " + ("0"+now.getDate()).slice(-2) + "/" + ("0"+(now.getMonth()+1)).slice(-2);
            
            // Đẩy thông báo mới lên đầu danh sách, mặc định là chưa đọc (read: false)
            notis.unshift({ 
                text: `Đã thêm thành công <b>${sachName}</b> vào giỏ hàng.`, 
                time: timeStr,
                read: false 
            });
            
            if(notis.length > 15) notis.pop(); // Giữ tối đa 15 cái
            localStorage.setItem('notifications', JSON.stringify(notis));
            renderNotis();
        }

        // 2. CHỨC NĂNG VẼ DANH SÁCH THÔNG BÁO (Đã thêm bộ lọc rác)
        function renderNotis() {
            let notis = JSON.parse(localStorage.getItem('notifications')) || [];
            
            // LỌC RÁC: Xóa bỏ những thông báo cũ bị lỗi (không có nội dung text)
            notis = notis.filter(n => n && n.text); 
            localStorage.setItem('notifications', JSON.stringify(notis)); // Lưu lại bản sạch

            let notiList = document.getElementById('noti-list');
            let notiBadge = document.getElementById('noti-badge');

            // Chỉ đếm những thông báo chưa đọc
            let unreadCount = notis.filter(n => !n.read).length;

            if(unreadCount > 0) {
                notiBadge.innerText = unreadCount;
                notiBadge.classList.remove('d-none');
            } else {
                notiBadge.classList.add('d-none'); 
            }

            if(notis.length > 0) {
                notiList.innerHTML = '';
                notis.forEach((n, index) => {
                    let bgStyle = n.read ? "background-color: #fff;" : "background-color: #f0f6ff;";
                    let dot = n.read ? "" : `<span class="text-primary" style="font-size: 8px;"><i class="fa-solid fa-circle"></i></span>`;
                    
                    notiList.innerHTML += `
                        <div class="noti-item" style="cursor: pointer; ${bgStyle}" onclick="markAsRead(${index}, event)">
                            <div class="d-flex justify-content-between align-items-start mb-1">
                                <div class="text-success fw-semibold"><i class="fa-solid fa-cart-plus"></i> Thêm vào giỏ</div>
                                ${dot}
                            </div>
                            <div class="text-dark">${n.text}</div>
                            <div class="text-muted mt-1" style="font-size: 11px;"><i class="fa-regular fa-clock"></i> ${n.time}</div>
                        </div>
                    `;
                });
            } else {
                notiList.innerHTML = '<div class="p-4 text-center text-muted small">Chưa có thông báo nào</div>';
            }
        }
        // 3. ĐÁNH DẤU 1 THÔNG BÁO LÀ ĐÃ ĐỌC (Khi click vào chính nó)
        function markAsRead(index, event) {
            event.stopPropagation(); // Giữ cho menu không bị cụp lại
            let notis = JSON.parse(localStorage.getItem('notifications')) || [];
            if(notis[index] && !notis[index].read) {
                notis[index].read = true;
                localStorage.setItem('notifications', JSON.stringify(notis));
                renderNotis(); // Vẽ lại để làm mất màu nền xanh
            }
        }

        // 4. ĐÁNH DẤU TẤT CẢ ĐÃ ĐỌC (Khi bấm nút "Đánh dấu tất cả đã đọc")
        function markAllAsRead(event) {
            event.stopPropagation(); // Giữ cho menu không bị cụp lại
            let notis = JSON.parse(localStorage.getItem('notifications')) || [];
            notis.forEach(n => n.read = true); // Biến tất cả thành true
            localStorage.setItem('notifications', JSON.stringify(notis));
            renderNotis(); // Vẽ lại để dọn sạch chuông đỏ
        }

        // 3. CHỨC NĂNG CẬP NHẬT GIỎ HÀNG THU NHỎ (Đã thêm nút XÓA)
        function renderMiniCart() {
            let cart = JSON.parse(localStorage.getItem('gioHang')) || {};
            let miniCartList = document.getElementById('mini-cart-list');
            let totalItems = 0;
            
            miniCartList.innerHTML = '';
            let hasItems = false;

            for (let id in cart) {
                hasItems = true;
                if(dbSach[id]) {
                    let sach = dbSach[id];
                    let qty = cart[id];
                    totalItems += qty;
                    
                    // Đã thêm cấu trúc d-flex và nút thùng rác (onclick="removeMiniCartItem(...)")
                    miniCartList.innerHTML += `
                        <div class="mini-cart-item d-flex align-items-center">
                            <img src="${sach.anhBia}" width="40" height="55" style="object-fit: cover; border-radius: 4px; margin-right: 10px;">
                            <div class="flex-grow-1 overflow-hidden">
                                <div class="text-truncate text-dark fw-semibold" style="font-size: 13px;">${sach.ten}</div>
                                <div class="text-danger fw-bold mt-1" style="font-size: 13px;">${sach.giaSale} <span class="text-muted fw-normal ms-1">x${qty}</span></div>
                            </div>
                            <button class="btn btn-sm text-danger border-0 shadow-none px-2" onclick="removeMiniCartItem('${id}', event)" title="Xóa khỏi giỏ">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </div>
                    `;
                }
            }

            if(!hasItems) {
                miniCartList.innerHTML = '<div class="text-center text-muted small py-4">Giỏ hàng của bạn đang trống</div>';
            }
            
            // Cập nhật con số trên Header Giỏ hàng
            let headerCartCount = document.getElementById('header-cart-count');
            if(headerCartCount) headerCartCount.innerText = totalItems;
            
            let miniCartTotal = document.getElementById('mini-cart-total-items');
            if(miniCartTotal) miniCartTotal.innerText = totalItems + " sản phẩm";
        }

        // 4. HÀM XÓA SẢN PHẨM TRỰC TIẾP TỪ MINI-CART
        function removeMiniCartItem(id, event) {
            // Lệnh này cực kỳ quan trọng: Ngăn không cho cái dropdown bị cụp lại khi click
            event.stopPropagation(); 
            
            let cart = JSON.parse(localStorage.getItem('gioHang')) || {};
            if(cart[id]) {
                delete cart[id]; // Xóa thẳng tay cuốn sách khỏi dữ liệu
                localStorage.setItem('gioHang', JSON.stringify(cart)); // Lưu lại vào bộ nhớ
                
                // Vẽ lại mini-cart ngay lập tức
                renderMiniCart(); 
                
                // Cập nhật lại chuông to bên ngoài (nếu dùng hàm updateCartCount)
                if(typeof updateCartCount === 'function') {
                    updateCartCount();
                }
            }
        }

        // 4. HÀM THÊM SẢN PHẨM GỐC CỦA TRANG CHỦ
        function addToCart(idSach) {
            let cart = JSON.parse(localStorage.getItem('gioHang')) || {};
            
            if(cart[idSach]) {
                cart[idSach] += 1;
            } else {
                cart[idSach] = 1;
            }
            localStorage.setItem('gioHang', JSON.stringify(cart));
            
            // Đã xóa cái alert() gây khó chịu, thay bằng hàm thả thông báo vào Chuông
            if(dbSach[idSach]) {
                addNotification(dbSach[idSach].ten);
            }
            
            // Vẽ lại mini-cart ngay lập tức
            renderMiniCart();
        }

        // Khởi chạy khi load trang
        renderNotis();
        renderMiniCart();
        // HÀM TÌM KIẾM SÁCH TỰ ĐỘNG
        function searchBooks(event, inputId) {
            // Chặn ngay cái vụ bấm Enter bị load lại trang web
            event.preventDefault(); 
            
            // Lấy chữ khách gõ, chuyển hết thành chữ thường và cắt khoảng trắng 2 đầu
            let keyword = document.getElementById(inputId).value.toLowerCase().trim();
            
            const shelf = document.getElementById('book-shelf');
            shelf.innerHTML = ''; // Xóa sạch kệ sách cũ
            let count = 0;
            
            // Cập nhật cái tiêu đề
            if(keyword === "") {
                document.getElementById('shelf-title').innerText = "TẤT CẢ SÁCH";
            } else {
                document.getElementById('shelf-title').innerText = `KẾT QUẢ TÌM KIẾM: "${keyword}"`;
            }

            // Móc kho dữ liệu ra dò từng cuốn
            for(let id in dbSach) {
                let sach = dbSach[id];
                // Nếu Tên sách HOẶC Tác giả có chứa từ khóa khách gõ -> In ra màn hình
                if(sach.ten.toLowerCase().includes(keyword) || sach.tacGia.toLowerCase().includes(keyword)) {
                    shelf.innerHTML += `
                        <div class="col" style="animation: fadeIn 0.4s;">
                            <div class="card h-100 book-card shadow-sm border-0 rounded-3 overflow-hidden">
                                <a href="chi-tiet.php?id=${id}"><img src="${sach.anhBia}" class="card-img-top book-cover" alt="${sach.ten}"></a>
                                <div class="card-body text-center pb-0">
                                    <a href="chi-tiet.php?id=${id}" class="text-decoration-none text-dark">
                                        <h5 class="card-title fw-bold" style="font-size: 15px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; height: 36px; line-height: 18px;">${sach.ten}</h5>
                                    </a>
                                    <p class="text-muted small mb-2" style="font-size: 12px;">${sach.tacGia}</p>
                                    <h5 class="text-danger fw-bold mb-3" style="font-size: 16px;">${sach.giaSale}</h5>
                                </div>
                                <div class="card-footer bg-white border-0 pt-0 pb-3 text-center">
                                    <button class="btn btn-add-cart w-100 fw-bold rounded-pill shadow-sm" style="font-size: 13px; padding: 6px 12px;" onclick="addToCart('${id}')"><i class="fa-solid fa-cart-plus"></i> Thêm vào giỏ</button>
                                </div>
                            </div>
                        </div>
                    `;
                    count++;
                }
            }
            
            // Nếu tìm không ra cuốn nào thì in câu xin lỗi thân thiện
            if(count === 0) {
                shelf.innerHTML = `
                    <div class="col-12 text-center py-5 text-muted w-100">
                        <i class="fa-solid fa-magnifying-glass fs-1 mb-3 text-secondary"></i>
                        <h5 class="fw-bold">Không tìm thấy sách!</h5>
                    </div>
                `;
            }
        }
        function saveVoucher(btnElement) {
            // Đổi chữ và màu nút
            btnElement.innerText = "Đã lưu";
            btnElement.classList.add("btn-saved");
            
            // Hiện thông báo
            alert("🎉 Chúc mừng! Bạn đã lưu mã giảm giá thành công. Mã sẽ được tự động áp dụng ở bước thanh toán.");
        }
        // POPUP QUẢNG CÁO TỰ ĐỘNG BẬT KHI VÀO TRANG
        window.addEventListener('load', function() {
            // Kiểm tra xem session này khách đã thấy chưa (tránh F5 hiện liên tục gây bực)
            if (!sessionStorage.getItem('daXemQuangCao')) {
                // Hẹn giờ 1 giây (1000ms) sau khi web load xong thì nổ popup
                setTimeout(function() {
                    var promoModal = new bootstrap.Modal(document.getElementById('promoModal'));
                    promoModal.show();
                    
                    // Đánh dấu là đã xem
                    sessionStorage.setItem('daXemQuangCao', 'true');
                }, 1000); 
            }
        });
        // BẬT TẮT KHUNG CHAT
        function toggleChat() {
            let chatBox = document.getElementById('chat-box');
            chatBox.classList.toggle('d-none');
        }

        // HÀM GỬI VÀ TỰ ĐỘNG TRẢ LỜI TIN NHẮN
        function toggleChat() {
            let chatBox = document.getElementById('chat-box');
            chatBox.classList.toggle('d-none');
        }

        // HÀM GỬI VÀ TỰ ĐỘNG TRẢ LỜI TIN NHẮN (GIẢ LẬP AI XỬ LÝ TỪ KHÓA)
        function sendMsg() {
            let input = document.getElementById('chat-input');
            let msg = input.value.trim();
            if(msg === "") return;

            let chatMessages = document.getElementById('chat-messages');
            let chatBody = document.getElementById('chat-body');
            
            // 1. In tin nhắn của khách lên
            chatMessages.innerHTML += `
                <div class="d-flex justify-content-end mb-3 animation-fade-in">
                    <div class="text-white p-2 rounded-3 text-wrap text-start shadow-sm" style="font-size: 13px; max-width: 85%; background-color: #0d5cb6; border-bottom-right-radius: 2px !important;">
                        ${msg}
                    </div>
                </div>
            `;
            input.value = ''; // Xóa ô nhập
            chatBody.scrollTop = chatBody.scrollHeight; // Cuộn xuống cuối
            
            // Hiện hiệu ứng "Jelly đang gõ..."
            let typingId = "typing-" + Date.now();
            chatMessages.innerHTML += `
                <div id="${typingId}" class="d-flex justify-content-start mb-3 animation-fade-in">
                    <div class="text-muted p-2 rounded-3 text-wrap text-start shadow-sm" style="font-size: 12px; max-width: 85%; background-color: #f1f1f1; border-bottom-left-radius: 2px !important; font-style: italic;">
                        Jelly đang suy nghĩ... 🤔
                    </div>
                </div>
            `;
            chatBody.scrollTop = chatBody.scrollHeight;

            // 2. BỘ NÃO GIẢ LẬP (Phân tích câu hỏi của khách)
            setTimeout(() => {
                document.getElementById(typingId).remove(); // Xóa chữ đang gõ
                
                let lowerMsg = msg.toLowerCase(); // Chuyển chữ thường để dễ soi
                let botReply = "";

                // Soi từ khóa để trả lời
                if (lowerMsg.includes("trinh thám") || lowerMsg.includes("giết người") || lowerMsg.includes("sherlock") || lowerMsg.includes("agatha")) {
                    botReply = "Jelly thấy bạn thích kịch tính nè! Ngọc Thạch đang có trọn bộ Sherlock Holmes và các siêu phẩm của Agatha Christie (như Đêm Vô Tận, Ngôi nhà quái dị). Bạn muốn Jelly lấy cuốn nào ạ?";
                } 
                else if (lowerMsg.includes("thiếu nhi") || lowerMsg.includes("trẻ em") || lowerMsg.includes("conan")) {
                    botReply = "Dạ mảng thiếu nhi bên Jelly đang hot bộ Conan và Cô gái đến từ hôm qua của bác Nguyễn Nhật Ánh ạ. Giá siêu rẻ luôn nha!";
                } 
                else if (lowerMsg.includes("giá") || lowerMsg.includes("nhiêu") || lowerMsg.includes("sale") || lowerMsg.includes("rẻ")) {
                    botReply = "Dạ, hiện tại cửa hàng đang có mã giảm giá 10K, 20K đến 50K ở ngay trang chủ. Ngoài ra Tây Du Ký đang sale 50% đó ạ!";
                } 
                else if (lowerMsg.includes("ship") || lowerMsg.includes("giao") || lowerMsg.includes("phí")) {
                    botReply = "Jelly báo tin vui: Ngọc Thạch Books freeship toàn quốc cho mọi đơn hàng từ 200k nha bạn ơi! Dưới 200k thì phí ship siêu hạt dẻ ạ.";
                } 
                else if (lowerMsg.includes("chào") || lowerMsg.includes("hi") || lowerMsg.includes("hello")) {
                    botReply = "Dạ Jelly chào bạn! Bạn đang tìm thể loại sách nào để Jelly tư vấn cho ạ?";
                } 
                else {
                    // Câu trả lời chốt sale mặc định nếu không hiểu
                    botReply = `Dạ Jelly đã ghi nhận yêu cầu về "${msg}". Để tư vấn chính xác nhất, bạn có thể để lại số điện thoại, nhân viên kho bên Jelly sẽ gọi chốt đơn ngay ạ! ❤️`;
                }

                // In câu trả lời lên
                chatMessages.innerHTML += `
                    <div class="d-flex justify-content-start mb-3 animation-fade-in">
                        <div class="text-dark p-2 rounded-3 text-wrap text-start shadow-sm" style="font-size: 13px; max-width: 85%; background-color: #fff; border-bottom-left-radius: 2px !important;">
                            ${botReply}
                        </div>
                    </div>
                `;
                chatBody.scrollTop = chatBody.scrollHeight; // Lại cuộn xuống cuối
            }, 1200); // Suy nghĩ 1.2s rồi mới đáp
        }
    </script>
</body>
</html>
