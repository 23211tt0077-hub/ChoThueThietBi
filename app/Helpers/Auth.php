<?php
class Auth {
    public static function init() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    // Lưu thông tin user vào Session khi đăng nhập
    public static function login($user) {
        self::init();
        unset($user['password']); // Không lưu mật khẩu trong session
        $_SESSION['user'] = $user;
    }

    // Đăng xuất
    public static function logout() {
        self::init();
        unset($_SESSION['user']);
    }

    // Kiểm tra đã đăng nhập chưa
    public static function check() {
        self::init();
        return isset($_SESSION['user']);
    }

    // Lấy thông tin user hiện tại
    public static function user() {
        self::init();
        return $_SESSION['user'] ?? null;
    }

    // Kiểm tra quyền Quản trị viên cao nhất (chỉ Admin)
    public static function isOnlyAdmin() {
        $user = self::user();
        return $user && (($user['role'] ?? '') === 'admin');
    }

    // Kiểm tra quyền truy cập khu vực quản trị (Admin hoặc Staff)
    public static function isAdmin() {
        $user = self::user();
        return $user && in_array($user['role'] ?? '', ['admin', 'staff'], true);
    }

    // Bắt buộc đăng nhập
    public static function requireLogin() {
        if (!self::check()) {
            header('Location: /DOANBe1/auth/login');
            exit;
        }
    }

    // Bắt buộc quyền Admin hoặc Staff (dùng cho Sản phẩm, Đơn hàng, Kho Seri, Hỗ trợ...)
    public static function requireAdmin() {
        self::requireLogin();
        if (!self::isAdmin()) {
            header('Location: /DOANBe1/');
            exit;
        }
    }

    // Bắt buộc quyền Admin cao nhất (dùng cho Quản lý & Phân quyền người dùng, Voucher...)
    public static function requireOnlyAdmin() {
        self::requireLogin();
        if (!self::isOnlyAdmin()) {
            header('Location: /DOANBe1/admindashboard?err=forbidden');
            exit;
        }
    }
}