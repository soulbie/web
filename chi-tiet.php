<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title id="page-title">Chi Tiết Sách - Ngọc Thạch Books</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* CSS CHO PHẦN ĐÁNH GIÁ - BÌNH LUẬN */
        .star-rating i {
            cursor: pointer;
            color: #ddd;
            font-size: 24px;
            transition: color 0.2s;
            margin-right: 3px;
        }

        .star-rating i.hovered,
        .star-rating i.selected {
            color: #f39c12;
        }

        .review-item {
            border-bottom: 1px solid #f1f1f1;
            padding: 15px 0;
            animation: fadeIn 0.5s;
        }

        .review-item:last-child {
            border-bottom: none;
        }

        .review-avatar {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, #e67e22, #d35400);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 18px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        body {
            background-color: #f5f5fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .search-bar-custom {
            border: 1px solid #ced4da;
            border-radius: 8px !important;
            overflow: hidden;
            height: 40px;
        }

        .search-btn-custom {
            background-color: #e67e22;
            color: white;
            border: none;
            padding: 0 25px;
            transition: 0.3s;
        }

        .search-btn-custom:hover {
            background-color: #d35400;
            color: white;
        }

        .nt-header-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            color: #555;
            transition: 0.2s;
        }

        .nt-header-icon {
            font-size: 22px;
            margin-bottom: 2px;
        }

        .nt-header-text {
            font-size: 12px;
            white-space: nowrap;
        }

        .nt-header-item:hover {
            color: #e67e22;
        }

        .product-image-frame {
            border: 1px solid #ebebf0;
            border-radius: 8px;
            padding: 20px;
            background: #fff;
            text-align: center;
        }

        .price-box {
            background-color: #fafafa;
            border-radius: 8px;
            padding: 15px 20px;
        }

        .discount-badge {
            background-color: #ff424e;
            color: #fff;
            border-radius: 4px;
            padding: 2px 6px;
            font-size: 14px;
            font-weight: bold;
            margin-left: 10px;
        }

        .star-rating-display {
            color: #fdd836;
            font-size: 14px;
        }

        .quantity-control {
            width: 130px;
        }

        .quantity-control input {
            text-align: center;
            font-weight: bold;
            border-left: none;
            border-right: none;
            height: 40px;
        }

        .quantity-control button {
            background: #fff;
            border: 1px solid #ced4da;
            color: #555;
            width: 35px;
            transition: 0.2s;
        }

        .quantity-control button:hover {
            background: #f1f1f1;
        }

        .policy-box {
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 15px;
        }

        .policy-item {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .policy-item:last-child {
            margin-bottom: 0;
        }

        .policy-item i {
            color: #e67e22;
            font-size: 18px;
            width: 20px;
            text-align: center;
        }

        .btn-add-cart {
            border: 2px solid #e67e22;
            color: #e67e22;
            background: transparent;
            font-weight: bold;
            height: 48px;
        }

        .btn-add-cart:hover {
            background: rgba(230, 126, 34, 0.1);
            color: #e67e22;
        }

        .btn-buy-now {
            background: #e67e22;
            color: #fff;
            font-weight: bold;
            height: 48px;
            border: none;
        }

        .btn-buy-now:hover {
            background: #d35400;
            color: #fff;
        }

        .table-specs th {
            background-color: #f8f9fa;
            width: 30%;
            font-weight: 500;
            color: #555;
        }
    </style>
</head>

<body>

    <header class="bg-white border-bottom pb-2 pt-3 sticky-top shadow-sm">
        <div class="container d-flex align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <a href="index.php" class="text-decoration-none fw-bold fs-3" style="color: #e67e22;">
                    <i class="fa-solid fa-book-open"></i> NgọcThạch
                </a>
            </div>
            <div class="flex-grow-1 mx-lg-4 d-none d-md-block">
                <form class="input-group search-bar-custom shadow-sm">
                    <input type="text" class="form-control border-0 shadow-none px-3"
                        placeholder="Tìm tên sách, tác giả...">
                    <button class="btn search-btn-custom" type="submit"><i
                            class="fa-solid fa-magnifying-glass"></i></button>
                </form>
            </div>
            <div class="d-flex align-items-center gap-3 gap-lg-4">
                <a href="gio-hang.php" class="text-decoration-none nt-header-item position-relative">
                    <i class="fa-solid fa-cart-shopping nt-header-icon"></i>
                    <span
                        class="position-absolute top-0 start-100 translate-middle badge rounded-pill text-white border border-white"
                        style="background-color: #d35400; transform: translate(-30%, -10%) !important;">0</span>
                    <div class="nt-header-text d-none d-sm-block">Giỏ Hàng</div>
                </a>
                <a href="#" class="text-decoration-none nt-header-item d-none d-sm-flex">
                    <i class="fa-regular fa-user nt-header-icon"></i>
                    <div class="nt-header-text">Tài khoản</div>
                </a>
            </div>
        </div>
    </header>

    <div class="container mt-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="font-size: 14px;">
                <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none text-muted">Trang chủ</a>
                </li>
                <li class="breadcrumb-item"><a href="san-pham.php" class="text-decoration-none text-muted">Sản phẩm</a>
                </li>
                <li class="breadcrumb-item active fw-semibold" aria-current="page" style="color: #e67e22;"
                    id="bc-title">Đang tải...</li>
            </ol>
        </nav>
    </div>

    <!-- KHỐI THÔNG TIN SẢN PHẨM -->
    <div class="container mt-3">
        <div class="bg-white p-4 rounded-3 shadow-sm">
            <div class="row g-5">
                <div class="col-md-5 col-lg-4">
                    <div class="product-image-frame">
                        <img id="b-image" src="" alt="Bìa sách" class="img-fluid"
                            style="max-height: 400px; object-fit: contain;">
                    </div>
                </div>

                <div class="col-md-7 col-lg-5">
                    <h1 id="b-title-full" class="fw-bold mb-2" style="font-size: 24px; color: #242424;">Đang tải...</h1>

                    <div class="d-flex align-items-center mb-3" style="font-size: 14px;">
                        <div class="star-rating-display me-2">
                            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                class="fa-solid fa-star-half-stroke"></i>
                        </div>
                        <span class="text-muted border-end pe-2 me-2">(Đánh giá)</span>
                        <span class="text-muted">Đã bán 500+</span>
                    </div>

                    <div class="d-flex align-items-center gap-4 mb-3" style="font-size: 14px;">
                        <div>Tác giả: <a href="#" id="b-author" class="text-decoration-none fw-semibold"
                                style="color: #0d5cb6;">Đang tải...</a></div>
                        <div>Nhà xuất bản: <span id="b-publisher" class="fw-semibold text-dark">Đang tải...</span></div>
                    </div>

                    <div class="price-box mb-4">
                        <div class="d-flex align-items-end gap-3">
                            <span id="b-price" class="fw-bold"
                                style="font-size: 32px; color: #ff424e; line-height: 1;">0 ₫</span>
                            <span id="b-old-price" class="text-muted text-decoration-line-through mb-1"
                                style="font-size: 16px;">0 ₫</span>
                            <span id="b-discount" class="discount-badge mb-1">-0%</span>
                        </div>
                    </div>

                    <div class="mb-4">
                        <p class="fw-semibold mb-2" style="font-size: 15px;">Số lượng:</p>
                        <div class="input-group quantity-control">
                            <button class="btn btn-outline-secondary" type="button"
                                onclick="let q=document.getElementById('qty-input'); if(q.value>1) q.value--;"><i
                                    class="fa-solid fa-minus"></i></button>
                            <input type="text" id="qty-input" class="form-control" value="1">
                            <button class="btn btn-outline-secondary" type="button"
                                onclick="document.getElementById('qty-input').value++;"><i
                                    class="fa-solid fa-plus"></i></button>
                        </div>
                    </div>

                    <div class="d-flex gap-2 w-100">
                        <button id="btn-add"
                            class="btn btn-add-cart w-50 rounded-2 shadow-sm d-flex flex-column align-items-center justify-content-center">
                            <div class="d-flex align-items-center gap-2"><i class="fa-solid fa-cart-plus fs-5"></i> THÊM
                                VÀO GIỎ</div>
                        </button>
                        <button id="btn-buy-now"
                            class="btn btn-buy-now w-50 rounded-2 shadow-sm d-flex flex-column align-items-center justify-content-center">
                            MUA NGAY
                        </button>
                    </div>
                </div>

                <div class="col-lg-3 d-none d-lg-block">
                    <div class="policy-box">
                        <h6 class="fw-bold mb-3 text-dark">Cam kết từ Ngọc Thạch Books</h6>
                        <div class="policy-item"><i class="fa-solid fa-truck-fast"></i>
                            <div>Giao hàng nhanh<br><small class="text-muted">Freeship đơn từ 200k</small></div>
                        </div>
                        <div class="policy-item"><i class="fa-solid fa-box-open"></i>
                            <div>Bọc Plastic miễn phí<br><small class="text-muted">Bảo vệ sách tuyệt đối</small></div>
                        </div>
                        <div class="policy-item"><i class="fa-solid fa-rotate-left"></i>
                            <div>Đổi trả trong 7 ngày<br><small class="text-muted">Nếu có lỗi từ NXB</small></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- KHỐI MÔ TẢ -->
    <div class="container mt-3">
        <div class="bg-white p-4 rounded-3 shadow-sm">
            <h4 class="fw-bold mb-4" style="color: #242424; text-transform: uppercase;">Thông tin chi tiết</h4>
            <div class="row mb-4">
                <div class="col-md-8">
                    <table class="table table-bordered table-specs">
                        <tbody>
                            <tr>
                                <th>Mã hàng</th>
                                <td id="b-sku"></td>
                            </tr>
                            <tr>
                                <th>Tác giả</th>
                                <td id="b-author-table"></td>
                            </tr>
                            <tr>
                                <th>Kích thước</th>
                                <td id="b-size"></td>
                            </tr>
                            <tr>
                                <th>Số trang</th>
                                <td id="b-pages"></td>
                            </tr>
                            <tr>
                                <th>Hình thức</th>
                                <td id="b-format"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <h4 class="fw-bold mb-3 mt-5" style="color: #242424; text-transform: uppercase;">Mô tả sản phẩm</h4>
            <div id="b-description" class="text-justify" style="color: #444; line-height: 1.8; font-size: 15px;">
                Đang tải mô tả...
            </div>
        </div>
    </div>

    <!-- KHỐI ĐÁNH GIÁ & BÌNH LUẬN -->
    <div class="container mt-4 mb-5 p-4 bg-white rounded-3 shadow-sm" style="border: 1px solid #eee;">
        <h4 class="fw-bold mb-4 border-bottom pb-3"><i class="fa-solid fa-comments me-2" style="color: #e67e22;"></i>
            Đánh giá & Bình luận</h4>

        <div class="row g-4">
            <!-- Form viết đánh giá -->
            <div class="col-md-5 border-end pe-md-4">
                <div class="bg-light p-3 rounded-3 border">
                    <h6 class="fw-bold mb-3 text-dark">Gửi đánh giá của bạn</h6>

                    <!-- Chọn Sao -->
                    <div class="mb-3 text-center bg-white p-2 rounded border">
                        <span class="text-muted small d-block mb-2">Bạn chấm cuốn sách này mấy sao?</span>
                        <div class="star-rating" id="star-selector">
                            <i class="fa-solid fa-star" data-rating="1"></i>
                            <i class="fa-solid fa-star" data-rating="2"></i>
                            <i class="fa-solid fa-star" data-rating="3"></i>
                            <i class="fa-solid fa-star" data-rating="4"></i>
                            <i class="fa-solid fa-star" data-rating="5"></i>
                        </div>
                        <input type="hidden" id="current-rating" value="0">
                    </div>

                    <!-- Nhập thông tin -->
                    <div class="mb-3">
                        <input type="text" id="reviewer-name"
                            class="form-control mb-2 shadow-none border-secondary-subtle"
                            placeholder="Nhập tên của bạn...">
                        <textarea id="review-text" class="form-control shadow-none border-secondary-subtle" rows="3"
                            placeholder="Chia sẻ cảm nhận của bạn về cuốn sách..."></textarea>
                    </div>
                    <button class="btn w-100 fw-bold text-white py-2 shadow-sm"
                        style="background-color: #e67e22; border-radius: 8px;" onclick="submitReview()">
                        <i class="fa-solid fa-paper-plane me-1"></i> GỬI ĐÁNH GIÁ
                    </button>
                </div>
            </div>

            <!-- Danh sách bình luận -->
            <div class="col-md-7 ps-md-4">
                <h6 class="fw-bold mb-3 text-dark">
                    Cộng đồng độc giả (<span id="review-count" class="text-danger">0</span>)
                </h6>
                <div id="review-list" style="max-height: 400px; overflow-y: auto; padding-right: 10px;">
                    <!-- Javascript sẽ nhét bình luận vào đây -->
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // 1. KHO DỮ LIỆU
        const dbSach = {
            "1": {
                ten: "Đêm Vô Tận",
                tacGia: "Agatha Christie",
                nxb: "NXB Trẻ",
                giaSale: "150.000 ₫",
                giaGoc: "180.000 ₫",
                giamGia: "-17%",
                anhBia: "https://www.nxbtre.com.vn/Images/Book/nxbtre_full_24342019_043414.jpg",
                maHang: "8934974158490",
                kichThuoc: "13 x 20 cm",
                soTrang: "350",
                hinhThuc: "Bìa Mềm",
                moTa: "<p><strong>Đêm Vô Tận</strong> là một tiểu thuyết trinh thám tâm lý đầy ám ảnh. Câu chuyện bắt đầu với Michael Rogers, một thanh niên trẻ khao khát xây dựng ngôi nhà trên mảnh đất bị nguyền rủa Gypsy's Acre...</p>"
            },
            "2": {
                ten: "Sherlock Holmes Toàn Tập",
                tacGia: "Arthur Conan Doyle",
                nxb: "NXB Văn Học",
                giaSale: "249.000 ₫",
                giaGoc: "300.000 ₫",
                giamGia: "-17%",
                anhBia: "https://product.hstatic.net/1000328521/product/thumnb_bo_trang_da_0a57e502363b4dd6b032dba3b27ca0b3_master.jpg",
                maHang: "8931234567890",
                kichThuoc: "16 x 24 cm",
                soTrang: "1200",
                hinhThuc: "Bìa Cứng Hộp Carton",
                moTa: "<p><strong>Sherlock Holmes Toàn Tập</strong> là bộ sưu tập đầy đủ nhất về vị thám tử tài ba nhất mọi thời đại. Tập hợp tất cả các tiểu thuyết và truyện ngắn kinh điển...</p>"
            },
            "3": {
                ten: "Năm Chú Heo Con",
                tacGia: "Agatha Christie",
                nxb: "NXB Trẻ",
                giaSale: "99.000 ₫",
                giaGoc: "120.000 ₫",
                giamGia: "-17%",
                anhBia: "https://www.nxbtre.com.vn/Images/Book/nxbtre_full_22292020_032939.jpg",
                maHang: "8934974158500",
                kichThuoc: "13 x 20 cm",
                soTrang: "280",
                hinhThuc: "Bìa Mềm",
                moTa: "<p><strong>Năm Chú Heo Con</strong> (Five Little Pigs) là một kiệt tác trinh thám tâm lý xuất sắc. Mười sáu năm trước, Caroline Crale bị kết án vì tội sát hại chồng mình, họa sĩ Amyas Crale...</p>"
            },
            "4": {
                ten: "Ngòi bút tẩm độc",
                tacGia: "Agatha Christie",
                nxb: "NXB Trẻ",
                giaSale: "125.000 ₫",
                giaGoc: "150.000 ₫",
                giamGia: "-17%",
                anhBia: "https://static.oreka.vn/800-800_cd527af3-1b61-4e51-a081-9b0ee1f9fe17.webp",
                maHang: "8934974158517",
                kichThuoc: "13 x 20 cm",
                soTrang: "320",
                hinhThuc: "Bìa Mềm",
                moTa: "<p><strong>Ngòi bút tẩm độc</strong> (The Moving Finger) mở ra khi những bức thư nặc danh với lời lẽ thâm độc và cáo buộc vô căn cứ bắt đầu xuất hiện tại thị trấn yên tĩnh Lymstock...</p>"
            },
            "5": {
                ten: "Tây Du Ký (Trọn Bộ)",
                tacGia: "Ngô Thừa Ân",
                nxb: "NXB Văn Học",
                giaSale: "169.000 ₫",
                giaGoc: "210.000 ₫",
                giamGia: "-19%",
                anhBia: "https://cdn1.fahasa.com/media/catalog/product/t/a/tay_du_ky_tien_truyen_1_2021_05_07_15_42_45.jpg",
                maHang: "8935235226272",
                kichThuoc: "16 x 24 cm",
                soTrang: "1500",
                hinhThuc: "Bìa Mềm Hộp Carton",
                moTa: "<p><strong>Tây Du Ký</strong> là một trong Tứ đại danh tác của văn học cổ điển Trung Hoa do Ngô Thừa Ân chấp bút.</p>"
            },
            "6": {
                ten: "Tận cùng là cái chết",
                tacGia: "Agatha Christie",
                nxb: "NXB Trẻ",
                giaSale: "199.000 ₫",
                giaGoc: "240.000 ₫",
                giamGia: "-17%",
                anhBia: "https://cdn1.fahasa.com/media/flashmagazine/images/page_images/tan_cung_la_cai_chet___death_comes_as_the_end_tai_ban_2026/2026_03_18_14_14_21_1-390x510.jpg",
                maHang: "8934974158622",
                kichThuoc: "13 x 20 cm",
                soTrang: "330",
                hinhThuc: "Bìa Mềm",
                moTa: "<p><strong>Tận cùng là cái chết</strong> (Death Comes as the End) là tiểu thuyết trinh thám lịch sử duy nhất của bà...</p>"
            },
            "7": {
                ten: "Ngôi nhà quái dị",
                tacGia: "Agatha Christie",
                nxb: "NXB Trẻ",
                giaSale: "219.000 ₫",
                giaGoc: "260.000 ₫",
                giamGia: "-16%",
                anhBia: "https://cdn1.fahasa.com/media/flashmagazine/images/page_images/ngoi_nha_quai_di_tai_ban_2020/2021_06_11_15_57_25_1-390x510.jpg",
                maHang: "8934974158653",
                kichThuoc: "13 x 20 cm",
                soTrang: "300",
                hinhThuc: "Bìa Mềm",
                moTa: "<p><strong>Ngôi nhà quái dị</strong> (Crooked House) là một trong những tác phẩm mà chính Agatha Christie yêu thích nhất.</p>"
            },
            "8": {
                ten: "Và rồi chẳng còn ai",
                tacGia: "Agatha Christie",
                nxb: "NXB Trẻ",
                giaSale: "200.000 ₫",
                giaGoc: "250.000 ₫",
                giamGia: "-20%",
                anhBia: "https://cdn1.fahasa.com/media/flashmagazine/images/page_images/va_roi_chang_con_ai___and_then_there_were_none_tu_tua_cu_muoi_nguoi_da_den_nho/2024_02_29_17_38_24_1-390x510.jpg",
                maHang: "8934974158660",
                kichThuoc: "13 x 20 cm",
                soTrang: "340",
                hinhThuc: "Bìa Mềm",
                moTa: "<p><strong>Và rồi chẳng còn ai</strong> (And Then There Were None) là tiểu thuyết hình sự xuất sắc nhất và bán chạy nhất...</p>"
            },
            "9": {
                ten: "Sau tang lễ",
                tacGia: "Agatha Christie",
                nxb: "NXB Trẻ",
                giaSale: "149.000 ₫",
                giaGoc: "180.000 ₫",
                giamGia: "-17%",
                anhBia: "https://www.nxbtre.com.vn/Images/Book/nxbtre_full_15422022_094208.jpg",
                maHang: "8934974158677",
                kichThuoc: "13 x 20 cm",
                soTrang: "310",
                hinhThuc: "Bìa Mềm",
                moTa: "<p><strong>Sau tang lễ</strong> (After the Funeral) bắt đầu sau cái chết của vị trưởng tộc giàu có...</p>"
            },
            "10": {
                ten: "Trường ca Achilles",
                tacGia: "Madeline Miller",
                nxb: "NXB Thế Giới",
                giaSale: "229.000 ₫",
                giaGoc: "269.000 ₫",
                giamGia: "-15%",
                anhBia: "https://cdn1.fahasa.com/media/catalog/product/t/r/truong_ca_achilles_1_2021_12_09_15_24_44.jpg",
                maHang: "8935325002704",
                kichThuoc: "14.5 x 20.5 cm",
                soTrang: "424",
                hinhThuc: "Bìa Mềm",
                moTa: "<p><strong>Trường ca Achilles</strong> (The Song of Achilles) là cuốn tiểu thuyết đầu tay xuất sắc...</p>"
            },
            "11": {
                ten: "Cô gái đến từ hôm qua",
                tacGia: "Nguyễn Nhật Ánh",
                nxb: "NXB Trẻ",
                giaSale: "29.000 ₫",
                giaGoc: "45.000 ₫",
                giamGia: "-35%",
                anhBia: "https://cdn1.fahasa.com/media/flashmagazine/images/page_images/co_gai_den_tu_hom_qua_tai_ban_2022/2023_02_24_10_48_29_1-390x510.jpg",
                maHang: "8934974158813",
                kichThuoc: "13 x 20 cm",
                soTrang: "220",
                hinhThuc: "Bìa Mềm",
                moTa: "<p><strong>Cô gái đến từ hôm qua</strong> là một trong những truyện dài nổi tiếng nhất của nhà văn Nguyễn Nhật Ánh.</p>"
            },
            "12": {
                ten: "Mưa đỏ",
                tacGia: "Chu Lai",
                nxb: "NXB Trẻ",
                giaSale: "200.000 ₫",
                giaGoc: "250.000 ₫",
                giamGia: "-20%",
                anhBia: "https://cdn1.fahasa.com/media/catalog/product/m/u/muado_1.jpg",
                maHang: "8934974158905",
                kichThuoc: "15.5 x 23 cm",
                soTrang: "600",
                hinhThuc: "Bìa Mềm",
                moTa: "<p><strong>Mưa đỏ</strong> là cuốn tiểu thuyết sử thi bi tráng của nhà văn Chu Lai...</p>"
            },
            "13": {
                ten: "Tiểu Thuyết Conan",
                tacGia: "Gosho Aoyama",
                nxb: "NXB Kim Đồng",
                giaSale: "50.000 ₫",
                giaGoc: "60.000 ₫",
                giamGia: "-16%",
                anhBia: "https://cdn1.fahasa.com/media/catalog/product/t/i/tieu_thuyet_tham_tu_lung_danh_conan_ngoi_sao_5_canh_1_trieu_do_bia.jpg",
                maHang: "8935244884210",
                kichThuoc: "13 x 19 cm",
                soTrang: "250",
                hinhThuc: "Bìa Mềm",
                moTa: "<p><strong>Tiểu Thuyết Thám Tử Lừng Danh Conan</strong> chuyển thể từ bộ phim điện ảnh thứ 27...</p>"
            },
            "14": {
                ten: "Người Ếch",
                tacGia: "Shichiri Nakayama",
                nxb: "NXB Thanh Niên",
                giaSale: "137.000 ₫",
                giaGoc: "165.000 ₫",
                giamGia: "-17%",
                anhBia: "https://cdn1.fahasa.com/media/catalog/product/b/i/bia1-nguoiech.png",
                maHang: "8935325001234",
                kichThuoc: "14.5 x 20.5 cm",
                soTrang: "412",
                hinhThuc: "Bìa Mềm",
                moTa: "<p><strong>Người Ếch</strong> là một cuốn tiểu thuyết trinh thám tâm lý tội phạm cực kỳ giật gân...</p>"
            },
            "15": {
                ten: "Thiên sứ nhà bên (Tập 9)",
                tacGia: "Saekisan",
                nxb: "Kim Đồng",
                giaSale: "149.000 ₫",
                giaGoc: "175.000 ₫",
                giamGia: "-15%",
                anhBia: "https://cdn1.fahasa.com/media/catalog/product/t/h/thien_su_nha_ben_tap_9_ban_pho_thong.jpg",
                maHang: "8935244885555",
                kichThuoc: "13 x 19 cm",
                soTrang: "350",
                hinhThuc: "Bìa Mềm",
                moTa: "<p><strong>Thiên sứ nhà bên</strong> tiếp tục câu chuyện tình cảm lãng mạn, ngọt ngào...</p>"
            },
            "16": {
                ten: "Hannibal trỗi dậy",
                tacGia: "Thomas Harris",
                nxb: "NXB Hội Nhà Văn",
                giaSale: "117.000 ₫",
                giaGoc: "145.000 ₫",
                giamGia: "-19%",
                anhBia: "https://cdn1.fahasa.com/media/catalog/product/h/a/hannibal_troi_day-01.jpg",
                maHang: "8935235226210",
                kichThuoc: "14 x 20.5 cm",
                soTrang: "380",
                hinhThuc: "Bìa Mềm",
                moTa: "<p><strong>Hannibal trỗi dậy</strong> (Hannibal Rising) giải mã nguồn gốc tên sát nhân hàng loạt...</p>"
            }
        };

        // 2. Lấy cái ID từ thanh địa chỉ URL
        const params = new URLSearchParams(window.location.search);
        let idSach = params.get('id');
        if (!idSach) { idSach = "1"; }

        // 3. Bơm dữ liệu vào khung HTML
        const sach = dbSach[idSach];
        if (sach) {
            document.getElementById('page-title').innerText = sach.ten + " - Ngọc Thạch Books";
            document.getElementById('bc-title').innerText = sach.ten;
            document.getElementById('b-title-full').innerText = sach.ten + " - " + sach.tacGia;
            document.getElementById('b-author').innerText = sach.tacGia;
            document.getElementById('b-author-table').innerText = sach.tacGia;
            document.getElementById('b-publisher').innerText = sach.nxb;
            document.getElementById('b-price').innerText = sach.giaSale;
            document.getElementById('b-old-price').innerText = sach.giaGoc;
            document.getElementById('b-discount').innerText = sach.giamGia;
            document.getElementById('b-image').src = sach.anhBia;
            document.getElementById('b-sku').innerText = sach.maHang;
            document.getElementById('b-size').innerText = sach.kichThuoc;
            document.getElementById('b-pages').innerText = sach.soTrang;
            document.getElementById('b-format').innerText = sach.hinhThuc;
            document.getElementById('b-description').innerHTML = sach.moTa;
        } else {
            document.getElementById('b-title-full').innerText = "Sản phẩm không tồn tại!";
        }

        // ================= XỬ LÝ NÚT GIỎ HÀNG =================
        document.getElementById('btn-add').addEventListener('click', function () {
            let cart = JSON.parse(localStorage.getItem('gioHang')) || {};
            let qty = parseInt(document.getElementById('qty-input').value);
            if (qty > 0) {
                if (cart[idSach]) { cart[idSach] += qty; }
                else { cart[idSach] = qty; }
                localStorage.setItem('gioHang', JSON.stringify(cart));
                alert('Đã thêm "' + sach.ten + '" vào giỏ hàng thành công! 🛒');
                updateCartCount();
            }
        });

        document.getElementById('btn-buy-now').addEventListener('click', function () {
            let cart = JSON.parse(localStorage.getItem('gioHang')) || {};
            let qty = parseInt(document.getElementById('qty-input').value);
            if (qty > 0) {
                if (cart[idSach]) { cart[idSach] += qty; }
                else { cart[idSach] = qty; }
                localStorage.setItem('gioHang', JSON.stringify(cart));
                window.location.href = 'thanh-toan.php';
            }
        });

        function updateCartCount() {
            let cart = JSON.parse(localStorage.getItem('gioHang')) || {};
            let totalItems = 0;
            for (let id in cart) { totalItems += cart[id]; }
            document.querySelector('.fa-cart-shopping').nextElementSibling.innerText = totalItems;
        }
        updateCartCount();


        // ================= XỬ LÝ ĐÁNH GIÁ SAO VÀ BÌNH LUẬN =================
        const stars = document.querySelectorAll('#star-selector i');
        const ratingInput = document.getElementById('current-rating');

        // Hiệu ứng rê chuột
        stars.forEach(star => {
            star.addEventListener('mouseover', function () {
                let val = this.getAttribute('data-rating');
                stars.forEach(s => {
                    if (s.getAttribute('data-rating') <= val) s.classList.add('hovered');
                    else s.classList.remove('hovered');
                });
            });

            star.addEventListener('mouseout', function () {
                stars.forEach(s => s.classList.remove('hovered'));
            });

            star.addEventListener('click', function () {
                let val = this.getAttribute('data-rating');
                ratingInput.value = val;
                stars.forEach(s => {
                    if (s.getAttribute('data-rating') <= val) s.classList.add('selected');
                    else s.classList.remove('selected');
                });
            });
        });

        // Tải bình luận
        function loadReviews() {
            let allReviews = JSON.parse(localStorage.getItem('bookReviews')) || {};
            let bookReviews = allReviews[idSach] || [];
            let reviewList = document.getElementById('review-list');
            let reviewCount = document.getElementById('review-count');

            reviewCount.innerText = bookReviews.length;

            if (bookReviews.length === 0) {
                reviewList.innerHTML = `
                    <div class="text-center text-muted py-5" style="background-color: #f8f9fa; border-radius: 8px;">
                        <i class="fa-regular fa-comments fs-1 mb-3 opacity-50"></i>
                        <br>Chưa có đánh giá nào. Hãy là người đầu tiên "bóc tem" cuốn sách này nhé!
                    </div>`;
                return;
            }

            reviewList.innerHTML = '';
            bookReviews.slice().reverse().forEach(rev => {
                let starsHtml = '';
                for (let i = 1; i <= 5; i++) {
                    starsHtml += `<i class="fa-solid fa-star" style="color: ${i <= rev.rating ? '#f39c12' : '#e0e0e0'}; font-size: 13px;"></i>`;
                }

                reviewList.innerHTML += `
                    <div class="review-item">
                        <div class="d-flex gap-3">
                            <div class="review-avatar">${rev.name.charAt(0).toUpperCase()}</div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-bold text-dark" style="font-size: 14px;">${rev.name}</span>
                                    <span class="text-muted" style="font-size: 11px;"><i class="fa-regular fa-clock me-1"></i> ${rev.date}</span>
                                </div>
                                <div class="mb-2">${starsHtml}</div>
                                <p class="mb-0 text-secondary" style="font-size: 13px; line-height: 1.6;">${rev.text}</p>
                            </div>
                        </div>
                    </div>
                `;
            });
        }

        // Đẩy bình luận mới lên
        function submitReview() {
            let name = document.getElementById('reviewer-name').value.trim();
            let text = document.getElementById('review-text').value.trim();
            let rating = parseInt(ratingInput.value);

            if (!name || !text || rating === 0) {
                alert("⚠️ Khoan đã! Bạn vui lòng nhập đủ Tên, Cảm nhận và chấm số Sao trước khi gửi nhé!");
                return;
            }

            let allReviews = JSON.parse(localStorage.getItem('bookReviews')) || {};
            if (!allReviews[idSach]) allReviews[idSach] = [];

            let now = new Date();
            let dateStr = ("0" + now.getDate()).slice(-2) + "/" + ("0" + (now.getMonth() + 1)).slice(-2) + "/" + now.getFullYear() + " " + ("0" + now.getHours()).slice(-2) + ":" + ("0" + now.getMinutes()).slice(-2);

            allReviews[idSach].push({
                name: name,
                text: text,
                rating: rating,
                date: dateStr
            });

            localStorage.setItem('bookReviews', JSON.stringify(allReviews));

            // Xóa form
            document.getElementById('reviewer-name').value = '';
            document.getElementById('review-text').value = '';
            ratingInput.value = '0';
            stars.forEach(s => s.classList.remove('selected'));

            loadReviews();
        }

        // Load khi trang vừa mở
        loadReviews();
    </script>
</body>

</html>
