<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ Hàng - Ngọc Thạch Books</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f5f5fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .nt-header-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            color: #555;
            text-decoration: none;
            transition: 0.2s;
        }

        .nt-header-item:hover {
            color: #e67e22;
        }

        .cart-box {
            background: #fff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        .btn-checkout {
            background-color: #e67e22;
            color: #fff;
            font-weight: bold;
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 4px;
            transition: 0.3s;
        }

        .btn-checkout:hover {
            background-color: #d35400;
        }
    </style>
</head>

<body>

    <header class="bg-white border-bottom pb-2 pt-3 sticky-top shadow-sm mb-4">
        <div class="container d-flex align-items-center justify-content-between">
            <a href="index.php" class="text-decoration-none fw-bold fs-3" style="color: #e67e22;">
                <i class="fa-solid fa-book-open"></i> NgọcThạch
            </a>
            <h4 class="text-muted m-0"
                style="border-left: 1px solid #ccc; padding-left: 15px; margin-left: 15px !important;">Giỏ hàng</h4>
        </div>
    </header>

    <div class="container mb-5">
        <div class="row g-4">

            <div class="col-lg-8">
                <div class="cart-box">
                    <table class="table align-middle">
                        <thead>
                            <tr class="text-muted" style="font-size: 14px;">
                                <th scope="col" style="width: 50%;">Sản phẩm</th>
                                <th scope="col" class="text-center">Đơn giá</th>
                                <th scope="col" class="text-center">Số lượng</th>
                                <th scope="col" class="text-center">Thành tiền</th>
                                <th scope="col" class="text-center"><i class="fa-solid fa-trash-can"></i></th>
                            </tr>
                        </thead>
                        <tbody id="cart-items">
                        </tbody>
                    </table>

                    <div id="empty-cart" class="text-center py-5 d-none">
                        <img src="https://cdn0.fahasa.com/skin//frontend/ma_vanese/fahasa/images/ico_emptycart.svg"
                            width="160" class="mb-3">
                        <p class="text-muted">Chưa có sản phẩm trong giỏ hàng của bạn.</p>
                        <a href="index.php" class="btn btn-outline-warning"
                            style="border-color: #e67e22; color: #e67e22;">MUA SẮM NGAY</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="cart-box sticky-top" style="top: 80px;">
                    <div class="d-flex justify-content-between mb-2" style="font-size: 15px;">
                        <span class="text-muted">Tạm tính</span>
                        <span id="sub-total" class="fw-semibold">0 ₫</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3" style="font-size: 15px;">
                        <span class="text-muted">Giảm giá</span>
                        <span class="fw-semibold text-success">0 ₫</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="fw-bold">Tổng tiền</span>
                        <div class="text-end">
                            <span id="final-total" class="fw-bold fs-4 d-block"
                                style="color: #ff424e; line-height: 1;">0 ₫</span>
                            <small class="text-muted" style="font-size: 12px;">(Đã bao gồm VAT nếu có)</small>
                        </div>
                    </div>
                    <button class="btn-checkout" onclick="window.location.href='thanh-toan.php'">TIẾN HÀNH THANH
                        TOÁN</button>
                </div>
            </div>

        </div>
    </div>

    <script>
        // ÔNG BÊ NGUYÊN CỤC const dbSach = { ... } TỪ FILE chi-tiet.php SANG DÁN VÀO ĐÂY NHÉ!
        // (Để nó có dữ liệu đối chiếu tên, ảnh, giá)
        const dbSach = {
            // KHO DỮ LIỆU ĐỒNG BỘ CHO GIỎ HÀNG (Cần Tên, Giá Sale và Ảnh Bìa để hiển thị)
            "1": { ten: "Đêm Vô Tận", giaSale: "150.000 ₫", anhBia: "https://www.nxbtre.com.vn/Images/Book/nxbtre_full_24342019_043414.jpg" },
            "2": { ten: "Sherlock Holmes Toàn Tập", giaSale: "249.000 ₫", anhBia: "https://product.hstatic.net/1000328521/product/thumnb_bo_trang_da_0a57e502363b4dd6b032dba3b27ca0b3_master.jpg" },
            "3": { ten: "Năm Chú Heo Con", giaSale: "99.000 ₫", anhBia: "https://www.nxbtre.com.vn/Images/Book/nxbtre_full_22292020_032939.jpg" },
            "4": { ten: "Ngòi bút tẩm độc", giaSale: "125.000 ₫", anhBia: "https://static.oreka.vn/800-800_cd527af3-1b61-4e51-a081-9b0ee1f9fe17.webp" },
            "5": { ten: "Tây Du Ký (Trọn Bộ)", giaSale: "169.000 ₫", anhBia: "https://cdn1.fahasa.com/media/catalog/product/t/a/tay_du_ky_tien_truyen_1_2021_05_07_15_42_45.jpg" },
            "6": { ten: "Tận cùng là cái chết", giaSale: "199.000 ₫", anhBia: "https://cdn1.fahasa.com/media/flashmagazine/images/page_images/tan_cung_la_cai_chet___death_comes_as_the_end_tai_ban_2026/2026_03_18_14_14_21_1-390x510.jpg" },
            "7": { ten: "Ngôi nhà quái dị", giaSale: "219.000 ₫", anhBia: "https://cdn1.fahasa.com/media/flashmagazine/images/page_images/ngoi_nha_quai_di_tai_ban_2020/2021_06_11_15_57_25_1-390x510.jpg" },
            "8": { ten: "Và rồi chẳng còn ai", giaSale: "200.000 ₫", anhBia: "https://cdn1.fahasa.com/media/flashmagazine/images/page_images/va_roi_chang_con_ai___and_then_there_were_none_tu_tua_cu_muoi_nguoi_da_den_nho/2024_02_29_17_38_24_1-390x510.jpg" },
            "9": { ten: "Sau tang lễ", giaSale: "149.000 ₫", anhBia: "https://www.nxbtre.com.vn/Images/Book/nxbtre_full_15422022_094208.jpg" },
            "10": { ten: "Trường ca Achilles", giaSale: "229.000 ₫", anhBia: "https://cdn1.fahasa.com/media/catalog/product/t/r/truong_ca_achilles_1_2021_12_09_15_24_44.jpg" },
            "11": { ten: "Cô gái đến từ hôm qua", giaSale: "29.000 ₫", anhBia: "https://cdn1.fahasa.com/media/flashmagazine/images/page_images/co_gai_den_tu_hom_qua_tai_ban_2022/2023_02_24_10_48_29_1-390x510.jpg" },
            "12": { ten: "Mưa đỏ", giaSale: "200.000 ₫", anhBia: "https://cdn1.fahasa.com/media/catalog/product/m/u/muado_1.jpg" },
            "13": { ten: "Tiểu Thuyết Conan - Ngôi Sao 5 Cánh 1 Triệu Đô", giaSale: "50.000 ₫", anhBia: "https://cdn1.fahasa.com/media/catalog/product/t/i/tieu_thuyet_tham_tu_lung_danh_conan_ngoi_sao_5_canh_1_trieu_do_bia.jpg" },
            "14": { ten: "Người Ếch - Kẻ Giết Người Hàng Loạt", giaSale: "137.000 ₫", anhBia: "https://cdn1.fahasa.com/media/catalog/product/b/i/bia1-nguoiech.png" },
            "15": { ten: "Thiên sứ nhà bên (Tập 9)", giaSale: "149.000 ₫", anhBia: "https://cdn1.fahasa.com/media/catalog/product/t/h/thien_su_nha_ben_tap_9_ban_pho_thong.jpg" },
            "16": { ten: "Hannibal trỗi dậy", giaSale: "117.000 ₫", anhBia: "https://cdn1.fahasa.com/media/catalog/product/h/a/hannibal_troi_day-01.jpg" }
        };

        // Hàm đổi chuỗi "150.000 ₫" thành số nguyên 150000 để tính toán
        function convertPriceToNumber(priceStr) {
            return parseInt(priceStr.replace(/\./g, '').replace(' ₫', ''));
        }

        // Hàm format số nguyên 150000 thành "150.000 ₫" để hiển thị
        function formatPrice(number) {
            return number.toLocaleString('vi-VN') + ' ₫';
        }

        // Hàm vẽ giỏ hàng
        function renderCart() {
            let cart = JSON.parse(localStorage.getItem('gioHang')) || {};
            let tbody = document.getElementById('cart-items');
            let emptyMsg = document.getElementById('empty-cart');
            let totalPrice = 0;

            tbody.innerHTML = ''; // Xóa sạch dữ liệu cũ

            // Nếu giỏ trống
            if (Object.keys(cart).length === 0) {
                emptyMsg.classList.remove('d-none');
                document.querySelector('table').classList.add('d-none');
            } else {
                emptyMsg.classList.add('d-none');
                document.querySelector('table').classList.remove('d-none');

                // Lặp qua từng ID sách trong giỏ
                for (let id in cart) {
                    if (dbSach[id]) {
                        let sach = dbSach[id];
                        let qty = cart[id];
                        let price = convertPriceToNumber(sach.giaSale);
                        let subTotal = price * qty;
                        totalPrice += subTotal;

                        // Tạo 1 hàng trong bảng
                        tbody.innerHTML += `
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="${sach.anhBia}" alt="" style="width: 70px; height: 100px; object-fit: contain;">
                                        <a href="chi-tiet.php?id=${id}" class="text-decoration-none text-dark fw-semibold" style="font-size: 14px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">${sach.ten}</a>
                                    </div>
                                </td>
                                <td class="text-center fw-semibold" style="font-size: 15px;">${sach.giaSale}</td>
                                <td class="text-center">
                                    <span class="border px-3 py-1 rounded bg-light">${qty}</span>
                                </td>
                                <td class="text-center fw-bold text-danger" style="font-size: 15px;">${formatPrice(subTotal)}</td>
                                <td class="text-center">
                                    <button class="btn btn-sm text-muted" onclick="removeItem('${id}')"><i class="fa-solid fa-trash-can"></i></button>
                                </td>
                            </tr>
                        `;
                    }
                }
            }

            // Cập nhật tổng tiền
            document.getElementById('sub-total').innerText = formatPrice(totalPrice);
            document.getElementById('final-total').innerText = formatPrice(totalPrice);
        }

        // Hàm xóa 1 sản phẩm khỏi giỏ
        function removeItem(id) {
            let cart = JSON.parse(localStorage.getItem('gioHang')) || {};
            delete cart[id]; // Xóa ID đó khỏi Object
            localStorage.setItem('gioHang', JSON.stringify(cart)); // Lưu lại
            renderCart(); // Vẽ lại giao diện
        }

        // Chạy hàm vẽ khi tải trang
        renderCart();
    </script>
</body>

</html>
