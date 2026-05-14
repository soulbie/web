<?php
$orderId = (int)($_GET['order_id'] ?? 0);
$name    = htmlspecialchars($_GET['name'] ?? 'Quý khách');
$phone   = htmlspecialchars($_GET['phone'] ?? '');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt Hàng Thành Công - Ngọc Thạch Books</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #f5f7fa 0%, #ffe8d6 100%); min-height: 100vh; font-family: 'Inter', sans-serif; display: flex; align-items: center; justify-content: center; }
        .success-card {
            background: #fff;
            border-radius: 24px;
            padding: 56px 48px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 500px;
            width: 90%;
            animation: popIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        @keyframes popIn { from { opacity:0; transform:scale(0.8); } to { opacity:1; transform:scale(1); } }
        .check-circle {
            width: 100px; height: 100px;
            background: linear-gradient(135deg, #43e97b, #38f9d7);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 28px;
            box-shadow: 0 10px 30px rgba(67,233,123,0.4);
            animation: bounceIn 0.6s 0.2s both;
        }
        @keyframes bounceIn { 0% { transform: scale(0); } 60% { transform: scale(1.1); } 100% { transform: scale(1); } }
        .check-circle i { font-size: 48px; color: #fff; }
        h1 { font-size: 28px; font-weight: 800; color: #1a1f2e; margin-bottom: 8px; }
        .order-id { background: linear-gradient(135deg, #e67e22, #d35400); color: #fff; display: inline-block; padding: 8px 24px; border-radius: 30px; font-weight: 800; font-size: 18px; margin: 16px 0; letter-spacing: 1px; }
        .info-box { background: #f8f9fd; border-radius: 14px; padding: 20px 24px; text-align: left; margin: 20px 0; }
        .info-row { display: flex; align-items: center; gap: 12px; padding: 8px 0; border-bottom: 1px solid #edf0f7; font-size: 14px; color: #3a3f50; }
        .info-row:last-child { border-bottom: none; }
        .info-row i { color: #e67e22; width: 18px; text-align: center; }
        .btn-home { background: #e67e22; color: #fff; border: none; border-radius: 12px; padding: 14px 32px; font-weight: 700; font-size: 15px; text-decoration: none; display: inline-block; transition: 0.2s; margin-top: 8px; }
        .btn-home:hover { background: #d35400; color: #fff; transform: translateY(-2px); }
        .confetti { position: fixed; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: -1; }
    </style>
</head>
<body>

<div class="success-card">
    <div class="check-circle">
        <i class="fa-solid fa-check"></i>
    </div>

    <h1>Đặt hàng thành công! 🎉</h1>
    <p style="color:#8e9aaf;font-size:15px;margin-bottom:4px;">Cảm ơn bạn đã tin tưởng Ngọc Thạch Books</p>

    <?php if ($orderId > 0): ?>
    <div class="order-id">#<?= $orderId ?></div>
    <?php endif; ?>

    <div class="info-box">
        <div class="info-row">
            <i class="fa-solid fa-user"></i>
            <span>Người nhận: <strong><?= $name ?></strong></span>
        </div>
        <?php if ($phone): ?>
        <div class="info-row">
            <i class="fa-solid fa-phone"></i>
            <span>Liên hệ: <strong><?= $phone ?></strong></span>
        </div>
        <?php endif; ?>
        <div class="info-row">
            <i class="fa-solid fa-clock"></i>
            <span>Trạng thái: <strong style="color:#f39c12;">Chờ xử lý</strong></span>
        </div>
        <div class="info-row">
            <i class="fa-solid fa-truck"></i>
            <span>Dự kiến giao hàng: <strong>2–4 ngày làm việc</strong></span>
        </div>
    </div>

    <p style="font-size:13px;color:#8e9aaf;margin-bottom:20px;">
        Chúng tôi sẽ liên hệ qua số điện thoại để xác nhận đơn hàng trong vòng <strong>24 giờ</strong>.
    </p>

    <a href="index.php" class="btn-home">
        <i class="fa-solid fa-house me-2"></i>Tiếp tục mua sắm
    </a>
</div>

<script>
// Hiệu ứng confetti nhỏ
(function() {
    const colors = ['#e67e22','#3498db','#27ae60','#e74c3c','#9b59b6','#f39c12'];
    for (let i = 0; i < 80; i++) {
        setTimeout(() => {
            const el = document.createElement('div');
            const size = Math.random() * 10 + 6;
            el.style.cssText = `
                position: fixed;
                width: ${size}px; height: ${size}px;
                background: ${colors[Math.floor(Math.random() * colors.length)]};
                border-radius: ${Math.random() > 0.5 ? '50%' : '2px'};
                top: -20px;
                left: ${Math.random() * 100}vw;
                opacity: 1;
                pointer-events: none;
                z-index: 9999;
                transition: top ${2 + Math.random()*2}s linear, opacity 0.5s ${1.5+Math.random()}s;
                transform: rotate(${Math.random()*360}deg);
            `;
            document.body.appendChild(el);
            requestAnimationFrame(() => {
                el.style.top = '110vh';
                setTimeout(() => el.remove(), 4000);
            });
        }, i * 40);
    }
})();
</script>
</body>
</html>
