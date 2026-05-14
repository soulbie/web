<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh Toán - Ngọc Thạch Books</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f5f5fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .checkout-box { background: #fff; border-radius: 8px; padding: 20px; box-shadow: 0 1px 2px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .box-title { font-size: 18px; font-weight: bold; margin-bottom: 20px; color: #333; }
        .btn-confirm { background-color: #e67e22; color: #fff; font-weight: bold; width: 100%; padding: 14px; border: none; border-radius: 8px; transition: 0.3s; font-size: 16px; }
        .btn-confirm:hover { background-color: #d35400; color: #fff; }
        
        /* Custom Radio Button */
        .payment-method { border: 1px solid #ddd; border-radius: 8px; padding: 15px; margin-bottom: 10px; cursor: pointer; transition: 0.2s; }
        .payment-method:hover { border-color: #e67e22; background-color: #fffaf5; }
        .payment-method input[type="radio"] { accent-color: #e67e22; transform: scale(1.2); margin-right: 10px; }
        
        /* QR Box ẩn mặc định */
        #qr-box { display: none; background-color: #f9f9f9; border: 1px dashed #ccc; border-radius: 8px; text-align: center; }
    </style>
</head>
<body>

    <header class="bg-white border-bottom pb-2 pt-3 sticky-top shadow-sm mb-4">
        <div class="container d-flex align-items-center justify-content-between">
            <a href="index.php" class="text-decoration-none fw-bold fs-3" style="color: #e67e22;">
                <i class="fa-solid fa-book-open"></i> NgọcThạch
            </a>
            </div>
    </header>

    <div class="container mb-5">
        <div class="row g-4">
            
            <div class="col-lg-8">
                
                <div class="checkout-box">
                    <div class="box-title"><i class="fa-solid fa-location-dot" style="color: #e67e22;"></i> Thông tin giao hàng</div>
                    <form>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label text-muted small mb-1">Họ và tên người nhận</label>
                                <input type="text" class="form-control shadow-none" placeholder="Nhập họ và tên" required id="c-name">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small mb-1">Số điện thoại</label>
                                <input type="tel" class="form-control shadow-none" placeholder="Ví dụ: 0912345678" required id="c-phone">
                            </div>
                            <div class="col-12">
                                <label class="form-label text-muted small mb-1">Địa chỉ nhận hàng (Số nhà, đường, phường/xã, quận/huyện, tỉnh/TP)</label>
                                <input type="text" class="form-control shadow-none" placeholder="Nhập địa chỉ chi tiết" required id="c-address">
                            </div>
                            <div class="col-12">
                                <label class="form-label text-muted small mb-1">Ghi chú cho shipper (Không bắt buộc)</label>
                                <textarea class="form-control shadow-none" rows="2" placeholder="Ví dụ: Giao giờ hành chính"></textarea>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="checkout-box">
                    <div class="box-title"><i class="fa-regular fa-credit-card" style="color: #e67e22;"></i> Phương thức thanh toán</div>
                    
                    <label class="payment-method d-flex align-items-center w-100">
                        <input type="radio" name="payment" value="cod" checked onchange="toggleQR()">
                        <div class="d-flex align-items-center gap-3">
                            <i class="fa-solid fa-money-bill-wave text-success fs-4"></i>
                            <div>
                                <div class="fw-bold text-dark">Thanh toán tiền mặt khi nhận hàng (COD)</div>
                                <div class="text-muted small">Kiểm tra sách trước, thanh toán sau.</div>
                            </div>
                        </div>
                    </label>

                    <label class="payment-method d-flex align-items-center w-100 mb-0">
                        <input type="radio" name="payment" value="qr" onchange="toggleQR()">
                        <div class="d-flex align-items-center gap-3">
                            <i class="fa-solid fa-qrcode text-primary fs-4"></i>
                            <div>
                                <div class="fw-bold text-dark">Chuyển khoản qua mã QR (Momo, ZaloPay, Bank...)</div>
                                <div class="text-muted small">Nhanh chóng, tiện lợi, không cần tiền mặt.</div>
                            </div>
                        </div>
                    </label>

                    <div id="qr-box" class="p-3 mt-2">
                        <p class="fw-semibold text-danger mb-2">Vui lòng quét mã QR dưới đây để thanh toán:</p>
                        <img src="https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEgb9rNyicVjcYTxzY4Of8ok4sjfxCDSns5rzm6805Gi8tcrzQyq6lkbge8pU6wGS76gVL9c4mV0D0e7RlW7rlcAZufvfecY8lQgvi7RcNTDBPwq3ZhsQj9bJ_RFFNYCqQUIsi5wQMrdZz4SQFnX9pREd4rC9xO-uSiWCWSCW1nEaT2uSBcogdv3vR_WZJQ/s320/QR.jpg" alt="Mã QR Thanh Toán" style="width: 200px; border-radius: 8px; border: 2px solid #e67e22; padding: 5px; background: #fff;">
                        <p class="small text-muted mt-2 mb-0">Nội dung chuyển khoản: <span class="fw-bold text-dark">SĐT CỦA BẠN - NGỌC THẠCH</span></p>
                    </div>

                </div>
            </div>

            <div class="col-lg-4">
                <div class="checkout-box sticky-top" style="top: 20px;">
                    <div class="box-title border-bottom pb-3 mb-3">Đơn hàng của bạn</div>
                    
                    <div id="checkout-items" class="mb-3" style="max-height: 250px; overflow-y: auto;">
                        </div>

                    <hr>
                    <div class="d-flex justify-content-between mb-2 text-muted" style="font-size: 14px;">
                        <span>Tạm tính</span>
                        <span id="ck-subtotal" class="fw-semibold">0 ₫</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 text-muted" style="font-size: 14px;">
                        <span>Phí vận chuyển</span>
                        <span class="fw-semibold text-success">Miễn phí</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-4 pt-2 border-top">
                        <span class="fw-bold">Tổng tiền</span>
                        <span id="ck-total" class="fw-bold fs-4 text-danger">0 ₫</span>
                    </div>
                    
                    <button class="btn btn-confirm" onclick="processOrder()">ĐẶT HÀNG NGAY</button>
                    <div class="text-center mt-3 small text-muted">
                        Bằng việc đặt hàng, bạn đồng ý với <a href="#" style="color: #e67e22;">Điều khoản sử dụng</a> của Ngọc Thạch Books.
                    </div>
                </div>
            </div>
            
        </div>
    </div>

    <script>
        // Cục Data 16 cuốn sách (Bắt buộc phải có để lấy tên và giá)
        const dbSach = {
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

        // Hàm ẩn/hiện mã QR
        function toggleQR() {
            let radios = document.getElementsByName('payment');
            let qrBox = document.getElementById('qr-box');
            for(let i=0; i<radios.length; i++) {
                if(radios[i].checked && radios[i].value === 'qr') {
                    qrBox.style.display = 'block';
                } else if(radios[i].checked && radios[i].value === 'cod') {
                    qrBox.style.display = 'none';
                }
            }
        }

        // Đổi chuỗi tiền thành số
        function convertPriceToNumber(priceStr) { return parseInt(priceStr.replace(/\./g, '').replace(' ₫', '')); }
        function formatPrice(number) { return number.toLocaleString('vi-VN') + ' ₫'; }

        // Load Giỏ hàng để tính tiền
        function renderCheckout() {
            let cart = JSON.parse(localStorage.getItem('gioHang')) || {};
            let itemList = document.getElementById('checkout-items');
            let totalPrice = 0;
            
            // Nếu giỏ hàng trống thì đá về trang chủ
            if(Object.keys(cart).length === 0) {
                alert("Giỏ hàng của bạn đang trống! Vui lòng chọn sách trước khi thanh toán.");
                window.location.href = "index.php";
                return;
            }

            itemList.innerHTML = '';
            for (let id in cart) {
                if (dbSach[id]) {
                    let sach = dbSach[id];
                    let qty = cart[id];
                    let price = convertPriceToNumber(sach.giaSale);
                    totalPrice += (price * qty);

                    itemList.innerHTML += `
                        <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                            <div class="d-flex align-items-center gap-2" style="width: 75%;">
                                <img src="${sach.anhBia}" width="40" height="55" style="object-fit: cover; border-radius: 4px;">
                                <div>
                                    <div class="fw-semibold text-dark text-truncate" style="font-size: 13px;">${sach.ten}</div>
                                    <div class="text-muted" style="font-size: 12px;">Số lượng: x${qty}</div>
                                </div>
                            </div>
                            <div class="fw-semibold text-dark" style="font-size: 14px;">${formatPrice(price * qty)}</div>
                        </div>
                    `;
                }
            }
            
            document.getElementById('ck-subtotal').innerText = formatPrice(totalPrice);
            document.getElementById('ck-total').innerText = formatPrice(totalPrice);
        }

        // Hàm chốt đơn THẬT - gọi API lưu database
        async function processOrder() {
            const name    = document.getElementById('c-name').value.trim();
            const phone   = document.getElementById('c-phone').value.trim();
            const address = document.getElementById('c-address').value.trim();
            const paymentEl = document.querySelector('input[name="payment"]:checked');
            const payment = paymentEl ? paymentEl.value : 'cod';

            if (!name || !phone || !address) {
                showError('⚠️ Vui lòng điền đầy đủ Tên, Số điện thoại và Địa chỉ giao hàng!');
                return;
            }
            if (!/^(0|\+84)[0-9]{8,10}$/.test(phone)) {
                showError('⚠️ Số điện thoại không đúng định dạng (VD: 0912345678)');
                return;
            }

            // Chuẩn bị danh sách sản phẩm
            const cart  = JSON.parse(localStorage.getItem('gioHang')) || {};
            const items = [];
            for (let id in cart) {
                if (dbSach[id]) {
                    items.push({
                        sach_id:  parseInt(id),
                        ten_sach: dbSach[id].ten,
                        so_luong: cart[id],
                        don_gia:  convertPriceToNumber(dbSach[id].giaSale)
                    });
                }
            }
            if (items.length === 0) {
                showError('Giỏ hàng của bạn đang trống!');
                return;
            }

            // Hiển thị loading
            const btn = document.querySelector('.btn-confirm');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Đang xử lý...';

            try {
                const res = await fetch('api/order.php', {
                    method:  'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        ho_ten:         name,
                        so_dien_thoai:  phone,
                        dia_chi:        address,
                        phuong_thuc_tt: payment,
                        items:          items
                    })
                });

                const data = await res.json();

                if (data.ok) {
                    // Xóa giỏ hàng
                    localStorage.removeItem('gioHang');
                    // Chuyển sang trang thành công
                    window.location.href = `dat-hang-thanh-cong.php?order_id=${data.order_id}&name=${encodeURIComponent(name)}&phone=${encodeURIComponent(phone)}`;
                } else {
                    showError('❌ ' + (data.message || 'Đặt hàng thất bại, vui lòng thử lại!'));
                    btn.disabled = false;
                    btn.innerHTML = 'ĐẶT HÀNG NGAY';
                }
            } catch (err) {
                showError('❌ Không kết nối được máy chủ. Vui lòng thử lại!');
                btn.disabled = false;
                btn.innerHTML = 'ĐẶT HÀNG NGAY';
            }
        }

        function showError(msg) {
            let el = document.getElementById('order-error');
            if (!el) {
                el = document.createElement('div');
                el.id = 'order-error';
                el.style = 'background:#ffebee;border-left:4px solid #e74c3c;border-radius:8px;padding:12px 16px;margin-top:12px;color:#c0392b;font-weight:600;font-size:14px;';
                document.querySelector('.btn-confirm').after(el);
            }
            el.textContent = msg;
            el.scrollIntoView({ behavior: 'smooth', block: 'center' });
            setTimeout(() => { if (el) el.remove(); }, 5000);
        }

        // Khởi chạy khi load trang
        renderCheckout();
    </script>
</body>
</html>
