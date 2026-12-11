<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../Helpers/Auth.php';

class AdminuserController extends Controller {
    private $userModel;
    private $orderModel;

    public function __construct() {
        Auth::requireOnlyAdmin();
        $this->userModel  = $this->model('UserModel');
        $this->orderModel = $this->model('OrderModel');
    }

    // 1. Danh sách tài khoản: GET /adminuser
    public function index() {
        $keyword     = trim($_GET['keyword'] ?? '');
        $role        = trim($_GET['role'] ?? '');
        $status      = $_GET['status'] ?? '';
        $limit       = 10;
        $currentPage = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

        $totalRecords = $this->userModel->countUsersAdmin($keyword, $role, $status);
        $totalPages   = max(1, (int)ceil($totalRecords / $limit));

        if ($currentPage > $totalPages) {
            $currentPage = $totalPages;
        }

        $offset = ($currentPage - 1) * $limit;
        $users  = $this->userModel->getAllUsersAdmin($keyword, $role, $status, $limit, $offset);

        $this->view('admin/users/index', [
            'pageTitle'      => 'Quản lý tài khoản & Phân quyền',
            'users'          => $users,
            'currentUser'    => Auth::user(),
            'currentKeyword' => $keyword,
            'currentRole'    => $role,
            'currentStatus'  => $status,
            'currentPage'    => $currentPage,
            'totalPages'     => $totalPages,
            'totalRecords'   => $totalRecords
        ]);
    }

    // 2. Xem chi tiết người dùng & lịch sử giao dịch: GET /adminuser/detail/ID
    public function detail($id = null) {
        if (!$id) {
            header('Location: /DOANBe1/adminuser');
            exit;
        }

        $user = $this->userModel->findById($id);
        if (!$user) {
            header('Location: /DOANBe1/adminuser');
            exit;
        }

        $orders = $this->orderModel->getOrdersByUserId($id);
        $totalSpent = 0;
        foreach ($orders as $o) {
            if (($o['status'] ?? '') !== 'cancelled') {
                $totalSpent += (float)($o['total_price'] ?? 0);
            }
        }

        $this->view('admin/users/detail', [
            'pageTitle'   => 'Chi tiết người dùng #' . $id,
            'user'        => $user,
            'orders'      => $orders,
            'totalSpent'  => $totalSpent,
            'currentUser' => Auth::user()
        ]);
    }

   // 3. Cập nhật vai trò: POST /adminuser/updateRole
    public function updateRole() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId      = (int)($_POST['user_id'] ?? 0);
            $role        = trim($_POST['role'] ?? 'customer');
            $currentUser = Auth::user();

            if ($userId > 0) {
                if ($currentUser && (int)$currentUser['id'] === $userId && $role !== 'admin') {
                    header('Location: /DOANBe1/adminuser?msg=self_error');
                    exit;
                }

                $targetUser = $this->userModel->findById($userId);
                if ($targetUser && ($targetUser['role'] ?? '') === 'admin' && $role !== 'admin') {
                    if ($this->userModel->countActiveAdmins() <= 1) {
                        header('Location: /DOANBe1/adminuser?msg=last_admin_error');
                        exit;
                    }
                }

                $this->userModel->updateRole($userId, $role);
                header('Location: /DOANBe1/adminuser?msg=role_updated');
                exit;
            }
        }
        header('Location: /DOANBe1/adminuser');
        exit;
    }

    // 4. Khóa / Mở khóa tài khoản: GET /adminuser/toggleStatus/ID/CURRENT_STATUS
    public function toggleStatus($id = null, $status = 1) {
        if ($id) {
            $currentUser = Auth::user();

            if ($currentUser && (int)$currentUser['id'] === (int)$id) {
                header('Location: /DOANBe1/adminuser?msg=self_error');
                exit;
            }

            $targetUser = $this->userModel->findById($id);
            if ($targetUser && ($targetUser['role'] ?? '') === 'admin' && (int)$status === 1) {
                if ($this->userModel->countActiveAdmins() <= 1) {
                    header('Location: /DOANBe1/adminuser?msg=last_admin_error');
                    exit;
                }
            }

            $this->userModel->toggleStatus($id, $status);
            header('Location: /DOANBe1/adminuser?msg=status_updated');
            exit;
        }
        header('Location: /DOANBe1/adminuser');
        exit;
    }

    // 5. Xóa người dùng: GET /adminuser/delete/ID
    public function delete($id = null) {
        if ($id) {
            $currentUser = Auth::user();

            // Không cho tự xóa chính mình
            if ($currentUser && (int)$currentUser['id'] === (int)$id) {
                header('Location: /DOANBe1/adminuser?msg=self_error');
                exit;
            }

            if ($this->userModel->deleteUser($id)) {
                header('Location: /DOANBe1/adminuser?msg=deleted');
            } else {
                header('Location: /DOANBe1/adminuser?msg=delete_fk_error');
            }
            exit;
        }
        header('Location: /DOANBe1/adminuser');
        exit;
    }
}