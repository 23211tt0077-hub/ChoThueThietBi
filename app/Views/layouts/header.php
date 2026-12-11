<?php
require_once __DIR__ . '/../../Helpers/Auth.php';
$currentUser = Auth::user();

$currentPath  = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?? '';
$cartCount    = !empty($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
$compareCount = !empty($_SESSION['compare_products']) ? count($_SESSION['compare_products']) : 0;
$unreadNoti   = 0;

$cartToastMsg = $_SESSION['cart_toast_msg'] ?? null;
unset($_SESSION['cart_toast_msg']);

if ($currentUser) {
    try {
        require_once __DIR__ . '/../../Models/NotificationModel.php';
        $notiModel  = new NotificationModel();
        $unreadNoti = $notiModel->getUnreadCount($currentUser['id']);
    } catch (Throwable $e) {
        $unreadNoti = 0;
    }
}

$isAdminOrStaff = $currentUser && in_array($currentUser['role'] ?? '', ['admin', 'staff'], true);

$isActive = function ($prefix) use ($currentPath) {
    if ($prefix === '/DOANBe1') {
        return ($currentPath === '/DOANBe1' || $currentPath === '/DOANBe1/') ? 'active' : '';
    }
    return strpos($currentPath, $prefix) === 0 ? 'active' : '';
};
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="/DOANBe1/public/images/favicon.avif">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'ChoThueThietBi - Mua bán & Cho thuê thiết bị công nghệ') ?></title>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="/DOANBe1/public/images/favicon.avif">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'ChoThueThietBi - Mua bán & Cho thuê thiết bị công nghệ') ?></title>
    <link rel="icon" type="image/jpg" href="/DOANBe1/public/images/favicon.avif">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f4f6f9; color: #333; line-height: 1.6; }

        .navbar {
            background: #1a252f;
            color: #fff;
            padding: 0 30px;
            min-height: 62px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .logo {
            font-size: 22px;
            font-weight: 700;
            color: #3498db !important;
            text-decoration: none;
            letter-spacing: 0.4px;
            white-space: nowrap;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .nav-link {
            color: #ecf0f1;
            text-decoration: none;
            padding: 8px 13px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            transition: background 0.2s, color 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #3498db;
        }

        .nav-link.active {
            background: rgba(52, 152, 219, 0.18);
            color: #3498db;
            font-weight: 600;
        }

        .nav-divider {
            width: 1px;
            height: 22px;
            background: rgba(255, 255, 255, 0.15);
            margin: 0 6px;
        }

        .badge-cart {
            background: #e74c3c;
            color: #fff;
            border-radius: 999px;
            padding: 1px 7px;
            font-size: 11.5px;
            font-weight: 700;
            line-height: 1.4;
        }

        .badge-info {
            background: #2980b9;
            color: #fff;
            border-radius: 999px;
            padding: 1px 7px;
            font-size: 11.5px;
            font-weight: 700;
            line-height: 1.4;
        }

        .btn-auth-login {
            color: #ecf0f1;
            text-decoration: none;
            padding: 7px 14px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            border: 1px solid rgba(255, 255, 255, 0.25);
            transition: 0.2s;
            white-space: nowrap;
        }

        .btn-auth-login:hover {
            border-color: #3498db;
            color: #3498db;
        }

        .btn-auth-register {
            background: #3498db;
            color: #fff;
            text-decoration: none;
            padding: 7px 15px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            transition: 0.2s;
            white-space: nowrap;
        }

        .btn-auth-register:hover {
            background: #2980b9;
        }

        .user-dropdown {
            position: relative;
        }

        .user-trigger {
            background: rgba(255, 255, 255, 0.08);
            color: #ecf0f1;
            border: 1px solid rgba(255, 255, 255, 0.15);
            padding: 7px 14px;
            border-radius: 6px;
            font-size: 13.5px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-family: inherit;
            white-space: nowrap;
            transition: 0.2s;
        }

        .user-trigger:hover {
            border-color: #3498db;
            background: rgba(255, 255, 255, 0.12);
        }

        .user-menu {
            display: none;
            position: absolute;
            right: 0;
            top: calc(100% + 8px);
            background: #fff;
            min-width: 225px;
            border-radius: 8px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.16);
            border: 1px solid #e1e4e8;
            overflow: hidden;
            z-index: 1000;
        }

        .user-dropdown.open .user-menu {
            display: block;
        }

        .user-menu a {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 15px;
            color: #2c3e50;
            text-decoration: none;
            font-size: 13.5px;
            border-bottom: 1px solid #f1f2f6;
            transition: background 0.15s;
        }

        .user-menu a:hover {
            background: #f4f8fb;
            color: #2980b9;
        }

        .user-menu a.admin-item {
            background: #fffbeb;
            color: #b45309;
            font-weight: 600;
        }

        .user-menu a.admin-item:hover {
            background: #fef3c7;
            color: #92400e;
        }

        .user-menu a.logout-item {
            color: #e74c3c;
            font-weight: 600;
            border-bottom: none;
        }

        .user-menu a.logout-item:hover {
            background: #fdf2f2;
        }

        .nav-toggle {
            display: none;
            background: none;
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #fff;
            font-size: 20px;
            padding: 4px 10px;
            border-radius: 5px;
            cursor: pointer;
        }

        /* Thông báo nổi khi thêm vào giỏ hàng */
        .cart-toast-container {
            position: fixed;
            top: 76px;
            right: 22px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 10px;
            max-width: 380px;
        }
        .cart-toast {
            background: #1e293b;
            color: #fff;
            border-left: 5px solid #22c55e;
            padding: 13px 16px;
            border-radius: 8px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.22);
            font-size: 13.5px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            animation: slideInToast 0.25s ease-out;
        }
        .cart-toast.error {
            border-left-color: #ef4444;
        }
        .cart-toast a {
            color: #38bdf8;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
        }
        @keyframes slideInToast {
            from { opacity: 0; transform: translateX(30px); }
            to   { opacity: 1; transform: translateX(0); }
        }

        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }

        @media (max-width: 1024px) {
            .navbar { flex-wrap: wrap; padding: 12px 18px; }
            .nav-toggle { display: block; }
            .nav-menu {
                display: none;
                width: 100%;
                flex-direction: column;
                align-items: flex-start;
                padding-top: 12px;
                gap: 4px;
            }
            .navbar.mobile-open .nav-menu {
                display: flex;
            }
            .nav-divider { display: none; }
            .nav-link, .user-dropdown { width: 100%; }
            .user-trigger { width: 100%; justify-content: space-between; }
            .user-menu { position: static; width: 100%; margin-top: 6px; box-shadow: none; }
        }
    </style>
</head>
<body>
    <nav class="navbar" id="mainNavbar">
        <a href="/DOANBe1" class="logo">ChoThueThietBi</a>

        <button type="button" class="nav-toggle" onclick="document.getElementById('mainNavbar').classList.toggle('mobile-open')" aria-label="Mở menu">☰</button>

        <div class="nav-menu">
            <a href="/DOANBe1" class="nav-link <?= $isActive('/DOANBe1') ?>">Trang chủ</a>
            <a href="/DOANBe1/product" class="nav-link <?= $isActive('/DOANBe1/product') ?>">Sản phẩm & Cho thuê</a>
            <a href="/DOANBe1/service" class="nav-link <?= $isActive('/DOANBe1/service') ?>">Gói dịch vụ</a>
            <a href="/DOANBe1/compare" class="nav-link <?= $isActive('/DOANBe1/compare') ?>">
                So sánh
                <?php if ($compareCount > 0): ?>
                    <span class="badge-info"><?= $compareCount ?></span>
                <?php endif; ?>
            </a>
            <a href="/DOANBe1/support" class="nav-link <?= $isActive('/DOANBe1/support') ?>">Hỗ trợ</a>
            <a href="/DOANBe1/cart" class="nav-link <?= $isActive('/DOANBe1/cart') ?>">
                🛒 Giỏ hàng
                <span class="badge-cart" id="headerCartBadge" style="display: <?= $cartCount > 0 ? 'inline-block' : 'none' ?>;">
                    <?= $cartCount ?>
                </span>
            </a>

            <span class="nav-divider"></span>

            <?php if ($currentUser): ?>
                <div class="user-dropdown" id="userDropdown">
                    <button type="button" class="user-trigger" onclick="toggleUserMenu(event)">
                        <span>Xin chào, <strong><?= htmlspecialchars($currentUser['name']) ?></strong></span>
                        <?php if ($unreadNoti > 0): ?>
                            <span class="badge-cart"><?= $unreadNoti ?></span>
                        <?php endif; ?>
                        <span>▾</span>
                    </button>
                    <div class="user-menu">
                        <?php if ($isAdminOrStaff): ?>
                            <a href="/DOANBe1/admindashboard" class="admin-item">⚙ Quản trị Admin</a>
                        <?php endif; ?>
                        <a href="/DOANBe1/profile">👤 Tài khoản cá nhân</a>
                        <a href="/DOANBe1/order/history">🧾 Lịch sử đơn hàng</a>
                        <a href="/DOANBe1/wishlist">❤️ Thiết bị yêu thích</a>
                        <a href="/DOANBe1/notification">
                            <span>🔔 Thông báo</span>
                            <?php if ($unreadNoti > 0): ?>
                                <span class="badge-cart"><?= $unreadNoti ?></span>
                            <?php endif; ?>
                        </a>
                        <a href="/DOANBe1/auth/logout" class="logout-item">🚪 Đăng xuất</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="/DOANBe1/auth/login" class="btn-auth-login">Đăng nhập</a>
                <a href="/DOANBe1/auth/register" class="btn-auth-register">Đăng ký</a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="cart-toast-container" id="cartToastContainer"></div>

    <script>
        function toggleUserMenu(e) {
            e.stopPropagation();
            const dropdown = document.getElementById('userDropdown');
            if (dropdown) dropdown.classList.toggle('open');
        }
        document.addEventListener('click', function () {
            const dropdown = document.getElementById('userDropdown');
            if (dropdown) dropdown.classList.remove('open');
        });

        function showCartToast(message, isError = false) {
            const container = document.getElementById('cartToastContainer');
            if (!container) return;

            const toast = document.createElement('div');
            toast.className = 'cart-toast' + (isError ? ' error' : '');
            toast.innerHTML = `
                <span>${isError ? '✕' : '✓'} ${message}</span>
                ${!isError ? '<a href="/DOANBe1/cart">Xem giỏ →</a>' : ''}
            `;
            container.appendChild(toast);

            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transition = 'opacity 0.25s';
                setTimeout(() => toast.remove(), 260);
            }, 3500);
        }

        function updateHeaderCartBadge(count) {
            const badge = document.getElementById('headerCartBadge');
            if (!badge) return;
            const num = parseInt(count, 10) || 0;
            badge.textContent = num;
            badge.style.display = num > 0 ? 'inline-block' : 'none';
        }
    </script>

    <?php if (!empty($cartToastMsg)): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                showCartToast(<?= json_encode($cartToastMsg, JSON_UNESCAPED_UNICODE) ?>);
            });
        </script>
    <?php endif; ?>

    <div class="container">