<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sản Phẩm - Ngọc Thạch Books</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }

        /* NAVBAR & NÚT BẤM (Kế thừa từ trang chủ) */
        .search-bar-custom { border: 1px solid #ced4da; border-radius: 8px !important; overflow: hidden; height: 40px; }
        .search-btn-custom { background-color: #e67e22; color: white; border: none; padding: 0 25px; transition: 0.3s; }
        .search-btn-custom:hover { background-color: #d35400; color: white; }
        .nt-header-item { display: flex; flex-direction: column; align-items: center; color: #555; transition: 0.2s; cursor: pointer; }
        .nt-header-icon { font-size: 22px; margin-bottom: 2px; }
        .nt-header-text { font-size: 12px; white-space: nowrap; }
        .nt-header-item:hover { color: #e67e22; }

        @media (min-width: 992px) {
            .nt-nav-dropdown .dropdown-menu { display: block; visibility: hidden; opacity: 0; margin-top: 15px; right: -10px; left: auto; transition: visibility 0s linear 0.5s, opacity 0.3s ease 0.5s, margin-top 0.3s ease 0.5s; }
            .nt-nav-dropdown:hover .dropdown-menu { visibility: visible; opacity: 1; margin-top: 0; transition: visibility 0s, opacity 0.2s ease, margin-top 0.2s ease; }
        }
        .mini-cart-item { display: flex; align-items: center; gap: 10px; border-bottom: 1px dashed #eee; padding-bottom: 10px; margin-bottom: 10px; }
        .noti-item { padding: 12px 15px; border-bottom: 1px solid #f1f1f1; font-size: 13px; }

        /* FOOTER */
        .footer-newsletter { background-color: #aeb4b9; padding: 25px 0; border-top: 5px solid #e67e22; }
        .footer-newsletter input { border-radius: 4px 0 0 4px; border: none; height: 42px; padding-left: 20px; outline: none; }
        .footer-newsletter button { border-radius: 0 4px 4px 0; height: 42px; background-color: #e67e22; color: white; border: none; padding: 0 25px; font-weight: bold; transition: 0.3s; }
        .footer-main { background-color: #fff; padding: 50px 0 30px 0; }
        .footer-title { font-size: 16px; font-weight: bold; margin-bottom: 20px; text-transform: uppercase; color: #242424; }
        .footer-link { display: block; color: #555; text-decoration: none; font-size: 14px; margin-bottom: 12px; transition: 0.2s; }
        .footer-link:hover { color: #e67e22; padding-left: 5px; }
        .social-icon { display: inline-flex; width: 36px; height: 36px; background-color: #666; color: white; align-items: center; justify-content: center; border-radius: 50%; margin-right: 10px; text-decoration: none; transition: 0.3s; font-size: 18px; }
        .social-icon:hover { background-color: #e67e22; transform: translateY(-3px); }

        /* CARD SẢN PHẨM */
        .book-card { transition: transform 0.3s ease, box-shadow 0.3s ease; border: 1px solid #f0f0f0; }
        .book-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; border-color: #e67e22; }
        .btn-add-cart { color: #e67e22; border: 2px solid #e67e22; background: transparent; transition: 0.3s; }
        .btn-add-cart:hover { background: #e67e22; color: #fff; }
        .book-cover { height: 250px; object-fit: contain; padding: 15px; background-color: #fafafa; }

        /* DANH MỤC TRANG SẢN PHẨM */
        .category-list .list-group-item { border: none; padding: 12px 20px; transition: 0.2s; color: #444; font-weight: 500; cursor: pointer; }
        .category-list .list-group-item:hover { color: #e67e22; background-color: #fff9f0; }
        .category-list .list-group-item.active { background-color: #e67e22; color: #fff; border-color: #e67e22; border-radius: 8px; }
    </style>
</head>
<body>

    <!-- HEADER TỐI GIẢN CHUẨN -->
    <header class="bg-white border-bottom pb-2 pt-3 sticky-top shadow-sm">
        <div class="container d-flex align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <a href="index.php" class="text-decoration-none fw-bold fs-3" style="color: #e67e22;">
                    <i class="fa-solid fa-book-open"></i> NgọcThạch
                </a>
            </div>

            <div class="flex-grow-1 mx-lg-4 d-none d-md-block">
                <form class="input-group search-bar-custom shadow-sm" onsubmit="searchBooks(event, 'search-input-desktop')">
                    <input type="text" id="search-input-desktop" class="form-control border-0 shadow-none px-3" placeholder="Tìm tên sách, tác giả...">
                    <button class="btn search-btn-custom" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                </form>
            </div>

            <div class="d-flex align-items-center gap-3 gap-lg-4">
                <div class="nav-item dropdown nt-nav-dropdown d-none d-lg-block">
                    <a href="javascript:void(0)" class="text-decoration-none nt-header-item position-relative">
                        <i class="fa-regular fa-bell nt-header-icon"></i>
                        <span id="noti-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger d-none" style="transform: translate(-30%, -10%) !important; font-size: 10px;">0</span>
                        <div class="nt-header-text">Thông Báo</div>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end shadow-lg p-0 border-0 rounded-3 mt-2" style="width: 340px;">
                        <div class="p-3 border-bottom d-flex justify-content-between align-items-center" style="background-color: #f8f9fa; border-radius: 8px 8px 0 0;">
                            <span class="fw-bold text-dark">Thông báo mới nhận</span>
                            <a href="javascript:void(0)" class="text-decoration-none fw-normal" style="font-size: 12px; color: #0d5cb6;" onclick="markAllAsRead(event)">Đánh dấu tất cả đã đọc</a>
                        </div>
                        <div id="noti-list" style="max-height: 350px; overflow-y: auto;"></div>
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
                        <div id="mini-cart-list" style="max-height: 250px; overflow-y: auto; padding-right: 5px;"></div>
                        <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                            <span class="small text-muted fw-bold" id="mini-cart-total-items">0 sản phẩm</span>
                            <a href="gio-hang.php" class="btn btn-sm text-white fw-bold px-3 py-2 rounded-2" style="background-color: #e67e22;">XEM GIỎ HÀNG</a>
                        </div>
                    </div>
                </div>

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
            </div>
        </div>
    </header>

    <!-- NỘI DUNG TRANG SẢN PHẨM -->
    <div class="container my-4">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4 bg-white p-3 rounded shadow-sm">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none text-muted"><i class="fa-solid fa-house"></i> Trang chủ</a></li>
                <li class="breadcrumb-item active text-warning fw-bold" aria-current="page">Sản phẩm</li>
            </ol>
        </nav>

        <div class="row">
            <!-- CỘT TRÁI: DANH MỤC LỌC -->
            <div class="col-lg-3 mb-4">
                <div class="bg-white p-3 rounded shadow-sm">
                    <h5 class="fw-bold mb-3 border-bottom pb-2"><i class="fa-solid fa-list me-2" style="color:#e67e22;"></i> DANH MỤC</h5>
                    <div class="list-group category-list">
                        <div class="list-group-item active" onclick="filterBooksPage('all', this)">Tất cả sách</div>
                        <div class="list-group-item" onclick="filterBooksPage('trinh-tham', this)">Sách Trinh Thám</div>
                        <div class="list-group-item" onclick="filterBooksPage('tieu-thuyet', this)">Tiểu Thuyết - Văn Học</div>
                        <div class="list-group-item" onclick="filterBooksPage('thieu-nhi', this)">Sách Thiếu Nhi</div>
                    </div>
                </div>
            </div>

            <!-- CỘT PHẢI: LƯỚI SẢN PHẨM -->
            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-4 p-3 rounded shadow-sm bg-white">
                    <h2 id="page-title" class="fw-bold m-0" style="color: #2c3e50; font-size: 22px;">TẤT CẢ SÁCH</h2>
                    <span id="product-count" class="text-muted small">Đang hiển thị...</span>
                </div>

                <!-- Lưới hiển thị sách -->
                <div id="book-shelf" class="row row-cols-2 row-cols-md-3 row-cols-lg-3 g-3 g-md-4 mb-5">
                    <!-- Javascript sẽ nhét sách vào đây -->
                </div>
            </div>
        </div>
    </div>

    <!-- ================= FOOTER (Y hệt trang chủ) ================= -->
    <footer>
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
        <div class="footer-main">
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-4 border-end pe-lg-4">
                        <a href="index.php" class="text-decoration-none fw-bold fs-2 mb-3 d-block" style="color: #e67e22;">
                            <i class="fa-solid fa-book-open"></i> NgọcThạch
                        </a>
                        <p class="footer-text mb-4">
                            <strong>Công Ty Cổ Phần Phát Hành Sách Ngọc Thạch</strong><br>
                            Tầng 5, 120 Yên Lãng, Đống Đa, Hà Nội, Việt Nam<br><br>
                            NgọcThạch Books nhận đặt hàng trực tuyến và giao hàng tận nơi. KHÔNG hỗ trợ đặt mua và nhận hàng trực tiếp tại văn phòng.
                        </p>
                    </div>
                    <div class="col-lg-8 ps-lg-4 pt-2">
                        <div class="row">
                            <div class="col-sm-4 mb-4">
                                <h5 class="footer-title">DỊCH VỤ</h5>
                                <a href="#" class="footer-link">Điều khoản sử dụng</a>
                                <a href="#" class="footer-link">Giới thiệu Ngọc Thạch Books</a>
                            </div>
                            <div class="col-sm-4 mb-4">
                                <h5 class="footer-title">HỖ TRỢ</h5>
                                <a href="#" class="footer-link">Chính sách đổi - trả - hoàn tiền</a>
                                <a href="#" class="footer-link">Chính sách vận chuyển</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // BỘ NÃO DỮ LIỆU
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

        // HÀM LỌC SÁCH TRANG SẢN PHẨM (Có xử lý active menu bên trái)
        function filterBooksPage(category, element) {
            // Đổi màu menu bên trái
            if(element) {
                let items = document.querySelectorAll('.category-list .list-group-item');
                items.forEach(i => i.classList.remove('active'));
                element.classList.add('active');
            }

            const shelf = document.getElementById('book-shelf');
            shelf.innerHTML = ''; 
            let count = 0;
            
            let titleMap = {
                'all': 'TẤT CẢ SÁCH',
                'trinh-tham': 'SÁCH TRINH THÁM',
                'tieu-thuyet': 'TIỂU THUYẾT - VĂN HỌC',
                'thieu-nhi': 'SÁCH THIẾU NHI'
            };
            document.getElementById('page-title').innerText = titleMap[category];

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
            document.getElementById('product-count').innerText = `Hiển thị ${count} sản phẩm`;
        }

        // HÀM TÌM KIẾM CHO TRANG SẢN PHẨM
        function searchBooks(event, inputId) {
            event.preventDefault(); 
            let keyword = document.getElementById(inputId).value.toLowerCase().trim();
            const shelf = document.getElementById('book-shelf');
            shelf.innerHTML = ''; 
            let count = 0;
            
            // Xóa active ở cột trái đi vì đang tìm kiếm chung
            let items = document.querySelectorAll('.category-list .list-group-item');
            items.forEach(i => i.classList.remove('active'));

            document.getElementById('page-title').innerText = keyword === "" ? "TẤT CẢ SÁCH" : `KẾT QUẢ TÌM KIẾM: "${keyword}"`;

            for(let id in dbSach) {
                let sach = dbSach[id];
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
            if(count === 0) shelf.innerHTML = `<div class="col-12 text-center py-5 text-muted w-100">Không tìm thấy sản phẩm nào khớp với "${keyword}".</div>`;
            document.getElementById('product-count').innerText = `Tìm thấy ${count} sản phẩm`;
        }

        // CÁC HÀM XỬ LÝ GIỎ HÀNG VÀ THÔNG BÁO (Bê nguyên từ trang chủ qua)
        function addNotification(sachName) {
            let notis = JSON.parse(localStorage.getItem('notifications')) || [];
            let now = new Date();
            let timeStr = ("0"+now.getHours()).slice(-2) + ":" + ("0"+now.getMinutes()).slice(-2) + " - " + ("0"+now.getDate()).slice(-2) + "/" + ("0"+(now.getMonth()+1)).slice(-2);
            notis.unshift({ text: `Đã thêm <b>${sachName}</b> vào giỏ hàng.`, time: timeStr, read: false });
            if(notis.length > 15) notis.pop();
            localStorage.setItem('notifications', JSON.stringify(notis));
            renderNotis();
        }

        function renderNotis() {
            let notis = JSON.parse(localStorage.getItem('notifications')) || [];
            notis = notis.filter(n => n && n.text); 
            localStorage.setItem('notifications', JSON.stringify(notis));
            let notiList = document.getElementById('noti-list');
            let notiBadge = document.getElementById('noti-badge');
            let unreadCount = notis.filter(n => !n.read).length;
            
            if(unreadCount > 0) { notiBadge.innerText = unreadCount; notiBadge.classList.remove('d-none'); } 
            else { notiBadge.classList.add('d-none'); }

            if(notis.length > 0) {
                notiList.innerHTML = '';
                notis.forEach((n, index) => {
                    let bgStyle = n.read ? "background-color: #fff;" : "background-color: #f0f6ff;";
                    let dot = n.read ? "" : `<span class="text-primary" style="font-size: 8px;"><i class="fa-solid fa-circle"></i></span>`;
                    notiList.innerHTML += `
                        <div class="noti-item" style="cursor: pointer; ${bgStyle}" onclick="markAsRead(${index}, event)">
                            <div class="d-flex justify-content-between align-items-start mb-1"><div class="text-success fw-semibold"><i class="fa-solid fa-cart-plus"></i> Thông báo</div>${dot}</div>
                            <div class="text-dark">${n.text}</div>
                            <div class="text-muted mt-1" style="font-size: 11px;">${n.time}</div>
                        </div>`;
                });
            } else { notiList.innerHTML = '<div class="p-4 text-center text-muted small">Chưa có thông báo</div>'; }
        }

        function markAsRead(index, event) {
            event.stopPropagation();
            let notis = JSON.parse(localStorage.getItem('notifications')) || [];
            if(notis[index] && !notis[index].read) {
                notis[index].read = true;
                localStorage.setItem('notifications', JSON.stringify(notis));
                renderNotis();
            }
        }

        function markAllAsRead(event) {
            event.stopPropagation();
            let notis = JSON.parse(localStorage.getItem('notifications')) || [];
            notis.forEach(n => n.read = true);
            localStorage.setItem('notifications', JSON.stringify(notis));
            renderNotis();
        }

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
                    miniCartList.innerHTML += `
                        <div class="mini-cart-item d-flex align-items-center">
                            <img src="${sach.anhBia}" width="40" height="55" style="object-fit: cover; border-radius: 4px; margin-right: 10px;">
                            <div class="flex-grow-1 overflow-hidden">
                                <div class="text-truncate text-dark fw-semibold" style="font-size: 13px;">${sach.ten}</div>
                                <div class="text-danger fw-bold mt-1" style="font-size: 13px;">${sach.giaSale} <span class="text-muted fw-normal ms-1">x${qty}</span></div>
                            </div>
                            <button class="btn btn-sm text-danger border-0 shadow-none px-2" onclick="removeMiniCartItem('${id}', event)"><i class="fa-solid fa-trash-can"></i></button>
                        </div>`;
                }
            }
            if(!hasItems) miniCartList.innerHTML = '<div class="text-center text-muted small py-4">Giỏ hàng trống</div>';
            let headerCartCount = document.getElementById('header-cart-count');
            if(headerCartCount) headerCartCount.innerText = totalItems;
            let miniCartTotal = document.getElementById('mini-cart-total-items');
            if(miniCartTotal) miniCartTotal.innerText = totalItems + " sản phẩm";
        }

        function removeMiniCartItem(id, event) {
            event.stopPropagation(); 
            let cart = JSON.parse(localStorage.getItem('gioHang')) || {};
            if(cart[id]) { delete cart[id]; localStorage.setItem('gioHang', JSON.stringify(cart)); renderMiniCart(); }
        }

        function addToCart(idSach) {
            let cart = JSON.parse(localStorage.getItem('gioHang')) || {};
            if(cart[idSach]) cart[idSach] += 1; else cart[idSach] = 1;
            localStorage.setItem('gioHang', JSON.stringify(cart));
            if(dbSach[idSach]) addNotification(dbSach[idSach].ten);
            renderMiniCart();
        }

        // Chạy lệnh khi web vừa load
        filterBooksPage('all');
        renderNotis();
        renderMiniCart();
    </script>
</body>
</html>
