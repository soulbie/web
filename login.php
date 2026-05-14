<?php
session_start();
require_once 'db_config.php';

// Nếu đã login rồi thì redirect về trang tương ứng
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header('Location: admin/index.php');
    } else {
        header('Location: index.php');
    }
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $error = 'Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu.';
    } else {
        try {
            $pdo = getDB();
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                // Đăng nhập thành công
                $_SESSION['user_id']  = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['ho_ten']   = $user['ho_ten'] ?? $user['username'];
                $_SESSION['role']     = $user['role'];

                if ($user['role'] === 'admin') {
                    header('Location: admin/index.php');
                } else {
                    header('Location: index.php');
                }
                exit;
            } else {
                $error = 'Tên đăng nhập hoặc mật khẩu không đúng.';
            }
        } catch (PDOException $e) {
            $error = 'Lỗi hệ thống, vui lòng thử lại sau.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập - Ngọc Thạch Books</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: stretch;
            background: #0f1624;
            overflow: hidden;
        }

        /* ===== PANEL TRÁI - Minh họa ===== */
        .left-panel {
            flex: 1;
            background: linear-gradient(145deg, #1e3c72 0%, #2a5298 40%, #e67e22 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px 50px;
            position: relative;
            overflow: hidden;
        }
        .left-panel::before {
            content: '';
            position: absolute;
            width: 500px; height: 500px;
            border-radius: 50%;
            background: rgba(255,255,255,0.05);
            top: -100px; left: -100px;
        }
        .left-panel::after {
            content: '';
            position: absolute;
            width: 300px; height: 300px;
            border-radius: 50%;
            background: rgba(230,126,34,0.15);
            bottom: -80px; right: -80px;
        }
        .left-logo {
            font-size: 38px;
            font-weight: 800;
            color: #fff;
            text-align: center;
            margin-bottom: 16px;
            position: relative;
            z-index: 1;
        }
        .left-logo span { color: #f39c12; }
        .left-tagline {
            color: rgba(255,255,255,0.75);
            font-size: 16px;
            text-align: center;
            max-width: 320px;
            line-height: 1.7;
            position: relative;
            z-index: 1;
        }
        .book-icons {
            display: flex;
            gap: 20px;
            margin: 40px 0;
            position: relative;
            z-index: 1;
        }
        .book-icon-item {
            width: 70px; height: 90px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
            animation: float 3s ease-in-out infinite;
        }
        .book-icon-item:nth-child(1) { background: linear-gradient(135deg,#ff6b6b,#ee5a24); animation-delay: 0s; }
        .book-icon-item:nth-child(2) { background: linear-gradient(135deg,#a29bfe,#6c5ce7); animation-delay: 0.4s; margin-top: -20px; }
        .book-icon-item:nth-child(3) { background: linear-gradient(135deg,#55efc4,#00b894); animation-delay: 0.8s; }
        .book-icon-item:nth-child(4) { background: linear-gradient(135deg,#fdcb6e,#e17055); animation-delay: 1.2s; margin-top: -20px; }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-12px); }
        }
        .left-features { list-style: none; padding: 0; margin: 0; position: relative; z-index: 1; }
        .left-features li {
            color: rgba(255,255,255,0.85);
            font-size: 14px;
            padding: 8px 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .left-features li i { color: #f39c12; font-size: 16px; }

        /* ===== PANEL PHẢI - Form Login ===== */
        .right-panel {
            width: 480px;
            background: #fff;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 50px 50px;
            position: relative;
        }
        .form-title { font-size: 26px; font-weight: 800; color: #1a1f2e; margin-bottom: 6px; }
        .form-subtitle { color: #8e9aaf; font-size: 14px; margin-bottom: 35px; }

        .form-floating .form-control {
            border: 2px solid #e9ecef;
            border-radius: 12px;
            height: 58px;
            font-size: 15px;
            transition: border-color 0.3s, box-shadow 0.3s;
            padding-left: 50px;
        }
        .form-floating .form-control:focus {
            border-color: #e67e22;
            box-shadow: 0 0 0 4px rgba(230,126,34,0.12);
        }
        .form-floating label { padding-left: 50px; color: #aaa; }
        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #aaa;
            font-size: 18px;
            z-index: 10;
            pointer-events: none;
            transition: color 0.3s;
        }
        .input-wrapper { position: relative; }
        .input-wrapper:focus-within .input-icon { color: #e67e22; }

        .btn-login {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #e67e22, #d35400);
            border: none;
            border-radius: 12px;
            color: white;
            font-weight: 700;
            font-size: 16px;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
            box-shadow: 0 4px 20px rgba(230,126,34,0.4);
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(230,126,34,0.5);
        }
        .btn-login:active { transform: translateY(0); }

        .alert-error {
            background: #fff0f0;
            border: 1px solid #ffcdd2;
            border-left: 4px solid #e74c3c;
            border-radius: 10px;
            padding: 14px 16px;
            color: #c0392b;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            animation: shake 0.4s ease;
        }
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-8px); }
            75% { transform: translateX(8px); }
        }

        .divider { display: flex; align-items: center; gap: 15px; margin: 25px 0; color: #ccc; font-size: 13px; }
        .divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: #eee; }

        .back-link {
            text-align: center;
            margin-top: 30px;
            font-size: 14px;
            color: #8e9aaf;
        }
        .back-link a { color: #e67e22; font-weight: 600; text-decoration: none; }
        .back-link a:hover { text-decoration: underline; }

        .show-password-btn {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #aaa;
            cursor: pointer;
            z-index: 10;
            padding: 0;
            font-size: 16px;
            transition: color 0.3s;
        }
        .show-password-btn:hover { color: #e67e22; }

        @media (max-width: 768px) {
            body { flex-direction: column; overflow: auto; }
            .left-panel { display: none; }
            .right-panel { width: 100%; min-height: 100vh; }
        }
    </style>
</head>
<body>

<!-- Panel Trái -->
<div class="left-panel">
    <div class="left-logo">
        <i class="fa-solid fa-book-open"></i> Ngọc<span>Thạch</span>
    </div>
    <p class="left-tagline">Hệ thống quản lý đơn hàng dành cho nhân viên & quản trị viên</p>

    <div class="book-icons">
        <div class="book-icon-item">📦</div>
        <div class="book-icon-item">📊</div>
        <div class="book-icon-item">👥</div>
        <div class="book-icon-item">📋</div>
    </div>

    <ul class="left-features">
        <li><i class="fa-solid fa-check-circle"></i> Tra cứu đơn hàng nhanh chóng</li>
        <li><i class="fa-solid fa-check-circle"></i> Xem chi tiết từng đơn hàng</li>
        <li><i class="fa-solid fa-check-circle"></i> Lịch sử mua hàng của khách</li>
        <li><i class="fa-solid fa-check-circle"></i> Thống kê doanh thu & sách bán chạy</li>
    </ul>
</div>

<!-- Panel Phải - Form -->
<div class="right-panel">
    <div style="width:100%; max-width:360px;">
        <h2 class="form-title">Chào mừng trở lại 👋</h2>
        <p class="form-subtitle">Vui lòng đăng nhập để tiếp tục</p>

        <?php if ($error): ?>
        <div class="alert-error">
            <i class="fa-solid fa-circle-exclamation"></i>
            <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="login.php" autocomplete="off">
            <!-- Username -->
            <div class="input-wrapper mb-4">
                <i class="fa-solid fa-user input-icon"></i>
                <input
                    type="text"
                    id="username"
                    name="username"
                    class="form-control"
                    placeholder="Tên đăng nhập"
                    value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                    required
                    autofocus
                    style="padding-left:48px;"
                >
            </div>

            <!-- Password -->
            <div class="input-wrapper mb-3">
                <i class="fa-solid fa-lock input-icon"></i>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control"
                    placeholder="Mật khẩu"
                    required
                    style="padding-left:48px; padding-right:48px;"
                >
                <button type="button" class="show-password-btn" onclick="togglePassword()" title="Hiện/ẩn mật khẩu">
                    <i class="fa-solid fa-eye" id="eye-icon"></i>
                </button>
            </div>

            <button type="submit" class="btn-login">
                <i class="fa-solid fa-right-to-bracket me-2"></i>ĐĂNG NHẬP
            </button>
        </form>

        <div class="divider">hoặc</div>

        <div class="back-link">
            <a href="index.php"><i class="fa-solid fa-arrow-left me-1"></i>Quay về Trang chủ</a>
        </div>
    </div>
</div>

<script>
function togglePassword() {
    const pwdInput = document.getElementById('password');
    const eyeIcon = document.getElementById('eye-icon');
    if (pwdInput.type === 'password') {
        pwdInput.type = 'text';
        eyeIcon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        pwdInput.type = 'password';
        eyeIcon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>
</body>
</html>
