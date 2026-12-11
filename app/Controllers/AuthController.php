<?php
require_once __DIR__ . '/../Helpers/Auth.php';
require_once __DIR__ . '/../Helpers/MailHelper.php';

class AuthController extends Controller {
    private $userModel;

    public function __construct() {
        $this->userModel = $this->model('UserModel');
    }

    /**
     * Tạo mật khẩu mới ngẫu nhiên, an toàn và dễ đọc (tránh ký tự gây nhầm như 0/O, 1/l/I)
     */
    private function generateNewPassword($length = 10) {
        $upper   = 'ABCDEFGHJKLMNPQRSTUVWXYZ';
        $lower   = 'abcdefghjkmnpqrstuvwxyz';
        $digits  = '23456789';
        $special = '@#$%!';
        $all     = $upper . $lower . $digits . $special;

        $chars = [
            $upper[random_int(0, strlen($upper) - 1)],
            $lower[random_int(0, strlen($lower) - 1)],
            $digits[random_int(0, strlen($digits) - 1)],
            $special[random_int(0, strlen($special) - 1)],
        ];

        for ($i = count($chars); $i < $length; $i++) {
            $chars[] = $all[random_int(0, strlen($all) - 1)];
        }

        for ($i = count($chars) - 1; $i > 0; $i--) {
            $j = random_int(0, $i);
            $tmp = $chars[$i];
            $chars[$i] = $chars[$j];
            $chars[$j] = $tmp;
        }

        return implode('', $chars);
    }

    // 1. Quên mật khẩu: tạo mật khẩu mới và gửi trực tiếp về hộp thư Gmail được nhập
    public function forgotPassword() {
        Auth::init();
        $error     = '';
        $success   = '';
        $oldEmail  = trim($_GET['email'] ?? '');
        $sentEmail = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = trim($_POST['email'] ?? '');
            $oldEmail = $email;

            if ($email === '') {
                $error = 'Vui lòng nhập địa chỉ Gmail / Email đã đăng ký!';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Địa chỉ Email không đúng định dạng!';
            } else {
                $user = $this->userModel->findByEmail($email);

                if (!$user) {
                    $error = 'Email này chưa được đăng ký trong hệ thống!';
                } elseif ((int)($user['status'] ?? 1) === 0) {
                    $error = 'Tài khoản này đang bị khóa. Vui lòng liên hệ quản trị viên để được hỗ trợ!';
                } else {
                    $newPassword = $this->generateNewPassword(10);

                    // Gửi mật khẩu mới về đúng hộp thư của email vừa nhập trước khi cập nhật DB
                    // (tránh làm mất mật khẩu cũ nếu gửi email thất bại)
                    $sendResult = MailHelper::sendNewPassword($email, $newPassword, $user['name'] ?? '');

                    if ($sendResult === true) {
                        $updated = $this->userModel->updatePasswordByEmail($email, $newPassword);
                        if ($updated) {
                            $sentEmail = $email;
                            $success   = 'Mật khẩu mới đã được gửi thành công về hộp thư ' . $email . '. Vui lòng kiểm tra Hộp thư đến (hoặc mục Thư rác/Spam) và đăng nhập lại.';
                        } else {
                            $error = 'Không thể cập nhật mật khẩu vào hệ thống. Vui lòng thử lại sau!';
                        }
                    } else {
                        $error = 'Không thể gửi email đến ' . $email . '. Vui lòng kiểm tra kết nối mạng hoặc cấu hình Gmail SMTP. (' . $sendResult . ')';
                    }
                }
            }
        }

        $this->view('auth/forgot_password', [
            'error'     => $error,
            'success'   => $success,
            'oldEmail'  => $oldEmail,
            'sentEmail' => $sentEmail
        ]);
    }

    // 2. Đặt lại mật khẩu qua mã 8 ký tự (giữ lại để tương thích nếu truy cập trực tiếp)
    public function resetPassword() {
        Auth::init();
        $email = $_SESSION['reset_email'] ?? '';
        if (empty($email)) {
            header('Location: /DOANBe1/auth/forgotPassword');
            exit;
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $code            = strtoupper(trim($_POST['code'] ?? ''));
            $newPassword     = trim($_POST['password'] ?? '');
            $confirmPassword = trim($_POST['confirm_password'] ?? '');

            if (empty($code) || empty($newPassword)) {
                $error = 'Vui lòng nhập đầy đủ thông tin!';
            } elseif (strlen($newPassword) < 6) {
                $error = 'Mật khẩu mới phải có ít nhất 6 ký tự!';
            } elseif ($newPassword !== $confirmPassword) {
                $error = 'Mật khẩu xác nhận không khớp!';
            } else {
                $valid = $this->userModel->verifyResetCode($email, $code);
                if ($valid) {
                    $this->userModel->updatePasswordByEmail($email, $newPassword);
                    unset($_SESSION['reset_email']);

                    header('Location: /DOANBe1/auth/login?reset_success=1&email=' . urlencode($email));
                    exit;
                } else {
                    $error = 'Mã xác nhận 8 ký tự không đúng hoặc đã hết hạn (sau 15 phút)!';
                }
            }
        }

        $this->view('auth/reset_password', [
            'email' => $email,
            'error' => $error
        ]);
    }

    // 3. Đăng nhập
    public function login() {
        if (Auth::check()) {
            header('Location: /DOANBe1/');
            exit;
        }

        $error    = '';
        $oldEmail = trim($_GET['email'] ?? '');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = trim($_POST['email'] ?? '');
            $password = trim($_POST['password'] ?? '');
            $oldEmail = $email;

            if ($email === '' || $password === '') {
                $error = 'Vui lòng nhập đầy đủ Email và mật khẩu!';
            } else {
                $user = $this->userModel->findByEmail($email);

                if ($user && password_verify($password, $user['password'])) {
                    if ((int)($user['status'] ?? 1) === 0) {
                        $this->view('auth/login', [
                            'error'    => 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ quản trị viên để được hỗ trợ!',
                            'oldEmail' => $email
                        ]);
                        return;
                    }

                    Auth::login($user);

                    if (Auth::isAdmin()) {
                        header('Location: /DOANBe1/admindashboard');
                    } else {
                        header('Location: /DOANBe1/');
                    }
                    exit;
                } else {
                    $error = 'Email hoặc mật khẩu không chính xác!';
                }
            }
        }

        $this->view('auth/login', [
            'error'    => $error,
            'oldEmail' => $oldEmail
        ]);
    }

    // 4. Đăng ký tài khoản
    public function register() {
        if (Auth::check()) {
            header('Location: /DOANBe1/');
            exit;
        }

        $error = '';
        $old   = [
            'name'  => '',
            'email' => '',
            'phone' => ''
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name            = trim($_POST['name'] ?? '');
            $email           = trim($_POST['email'] ?? '');
            $password        = trim($_POST['password'] ?? '');
            $confirmPassword = trim($_POST['confirm_password'] ?? '');
            $phone           = trim($_POST['phone'] ?? '');

            $old = [
                'name'  => $name,
                'email' => $email,
                'phone' => $phone
            ];

            if ($name === '' || $email === '' || $password === '') {
                $error = 'Vui lòng điền đầy đủ thông tin bắt buộc!';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Địa chỉ Email không đúng định dạng!';
            } elseif (strlen($password) < 6) {
                $error = 'Mật khẩu phải có ít nhất 6 ký tự!';
            } elseif (isset($_POST['confirm_password']) && $password !== $confirmPassword) {
                $error = 'Mật khẩu xác nhận không khớp!';
            } elseif ($this->userModel->findByEmail($email)) {
                $error = 'Email này đã được sử dụng!';
            } else {
                $success = $this->userModel->register([
                    'name'     => $name,
                    'email'    => $email,
                    'password' => $password,
                    'phone'    => $phone
                ]);

                if ($success) {
                    header('Location: /DOANBe1/auth/login?registered=1&email=' . urlencode($email));
                    exit;
                } else {
                    $error = 'Có lỗi xảy ra, vui lòng thử lại sau.';
                }
            }
        }

        $this->view('auth/register', [
            'error' => $error,
            'old'   => $old
        ]);
    }

    // 5. Đăng xuất
    public function logout() {
        Auth::logout();
        header('Location: /DOANBe1/');
        exit;
    }
}
