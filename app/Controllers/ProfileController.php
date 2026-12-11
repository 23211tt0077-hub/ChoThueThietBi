<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../Helpers/Auth.php';

class ProfileController extends Controller {
    private $userModel;
    private $orderModel;

    public function __construct() {
        Auth::requireLogin();
        $this->userModel  = $this->model('UserModel');
        $this->orderModel = $this->model('OrderModel');
    }

    // 1. Xem thông tin tài khoản: GET /profile
    public function index() {
        $sessionUser = Auth::user();
        $user        = $this->userModel->findById($sessionUser['id']);
        $orders      = $this->orderModel->getOrdersByUserId($sessionUser['id']);

        $totalSpent = 0;
        foreach ($orders as $o) {
            if (($o['status'] ?? '') !== 'cancelled') {
                $totalSpent += (float)($o['total_price'] ?? 0);
            }
        }

        $this->view('profile/index', [
            'pageTitle'  => 'Thông tin tài khoản cá nhân',
            'user'       => $user,
            'orderCount' => count($orders),
            'totalSpent' => $totalSpent
        ]);
    }

    // 2. Cập nhật thông tin tài khoản: POST /profile/update
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /DOANBe1/profile');
            exit;
        }

        $sessionUser = Auth::user();
        $name        = trim($_POST['name'] ?? '');
        $phone       = trim($_POST['phone'] ?? '');
        $address     = trim($_POST['address'] ?? '');

        if (empty($name)) {
            $_SESSION['profile_error'] = 'Họ và tên không được để trống!';
            header('Location: /DOANBe1/profile');
            exit;
        }

        if ($this->userModel->updateProfile($sessionUser['id'], $name, $phone, $address)) {
            // Làm mới dữ liệu người dùng trong Session
            $freshUser = $this->userModel->findById($sessionUser['id']);
            if ($freshUser) {
                Auth::login($freshUser);
            }
            $_SESSION['profile_success'] = 'Cập nhật thông tin tài khoản thành công!';
        } else {
            $_SESSION['profile_error'] = 'Không thể cập nhật thông tin. Vui lòng thử lại!';
        }

        header('Location: /DOANBe1/profile');
        exit;
    }

    // 3. Đổi mật khẩu: POST /profile/changePassword
    public function changePassword() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /DOANBe1/profile');
            exit;
        }

        $sessionUser     = Auth::user();
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword     = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
            $_SESSION['pwd_error'] = 'Vui lòng nhập đầy đủ các trường mật khẩu!';
            header('Location: /DOANBe1/profile#password');
            exit;
        }

        if (strlen($newPassword) < 6) {
            $_SESSION['pwd_error'] = 'Mật khẩu mới phải có ít nhất 6 ký tự!';
            header('Location: /DOANBe1/profile#password');
            exit;
        }

        if ($newPassword !== $confirmPassword) {
            $_SESSION['pwd_error'] = 'Xác nhận mật khẩu mới không khớp!';
            header('Location: /DOANBe1/profile#password');
            exit;
        }

        $result = $this->userModel->changePassword($sessionUser['id'], $currentPassword, $newPassword);

        if ($result === 'success') {
            $_SESSION['pwd_success'] = 'Đổi mật khẩu thành công!';
        } elseif ($result === 'wrong_current') {
            $_SESSION['pwd_error'] = 'Mật khẩu hiện tại không chính xác!';
        } else {
            $_SESSION['pwd_error'] = 'Có lỗi xảy ra khi đổi mật khẩu!';
        }

        header('Location: /DOANBe1/profile#password');
        exit;
    }
}