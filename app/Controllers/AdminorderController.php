<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../Helpers/Auth.php';

class AdminorderController extends Controller {
    private $orderModel;

    public function __construct() {
        Auth::requireAdmin();
        $this->orderModel = $this->model('OrderModel');
    }

    // 1. Danh sách đơn hàng: GET /adminorder
    public function index() {
        $keyword   = trim($_GET['keyword'] ?? '');
        $orderType = trim($_GET['order_type'] ?? '');
        $status    = trim($_GET['status'] ?? '');

        $limit       = 5;
        $currentPage = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

        $totalRecords = $this->orderModel->countOrdersAdmin($keyword, $orderType, $status);
        $totalPages   = max(1, (int)ceil($totalRecords / $limit));

        if ($currentPage > $totalPages) {
            $currentPage = $totalPages;
        }

        $offset = ($currentPage - 1) * $limit;
        $orders = $this->orderModel->getAllOrdersAdmin($keyword, $orderType, $status, $limit, $offset);

        $this->view('admin/orders/index', [
            'pageTitle'        => 'Quản lý đơn hàng & Hợp đồng thuê',
            'orders'           => $orders,
            'currentKeyword'   => $keyword,
            'currentOrderType' => $orderType,
            'currentStatus'    => $status,
            'currentPage'      => $currentPage,
            'totalPages'       => $totalPages,
            'totalRecords'     => $totalRecords
        ]);
    }

    // 2. Tra cứu & tìm kiếm khách thuê thiết bị (có phân trang): GET /adminorder/renters
    public function renters() {
        $keyword    = trim($_GET['keyword'] ?? '');
        $rentFilter = trim($_GET['rent_filter'] ?? '');

        $limit       = 5;
        $currentPage = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

        $totalRecords = $this->orderModel->countRentersAdmin($keyword, $rentFilter);
        $totalPages   = max(1, (int)ceil($totalRecords / $limit));

        if ($currentPage > $totalPages) {
            $currentPage = $totalPages;
        }

        $offset  = ($currentPage - 1) * $limit;
        $renters = $this->orderModel->getRentersAdmin($keyword, $rentFilter, $limit, $offset);

        $this->view('admin/orders/renters', [
            'pageTitle'      => 'Tra cứu & Quản lý khách thuê thiết bị',
            'renters'        => $renters,
            'currentKeyword' => $keyword,
            'currentFilter'  => $rentFilter,
            'currentPage'    => $currentPage,
            'totalPages'     => $totalPages,
            'totalRecords'   => $totalRecords,
            'limit'          => $limit
        ]);
    }

    // 3. Chi tiết đơn hàng: GET /adminorder/detail/ID
    public function detail($id = null) {
        if (!$id) {
            header('Location: /DOANBe1/adminorder');
            exit;
        }

        $order = $this->orderModel->getOrderById($id);
        if (!$order) {
            header('Location: /DOANBe1/adminorder');
            exit;
        }

        $items = $this->orderModel->getOrderItems($id);

        $this->view('admin/orders/detail', [
            'pageTitle' => 'Chi tiết đơn hàng #' . $id,
            'order'     => $order,
            'items'     => $items
        ]);
    }

    // 4. Cập nhật trạng thái đơn: POST /adminorder/updateStatus
    public function updateStatus() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $orderId = (int)($_POST['order_id'] ?? 0);
            $status  = $_POST['status'] ?? 'pending';

            if ($orderId > 0) {
                $this->orderModel->updateStatus($orderId, $status);
                header("Location: /DOANBe1/adminorder/detail/{$orderId}?msg=updated");
                exit;
            }
        }
        header('Location: /DOANBe1/adminorder');
        exit;
    }

    // 5. Xóa đơn hàng: GET /adminorder/delete/ID
    public function delete($id = null) {
        if ($id) {
            if ($this->orderModel->deleteOrder($id)) {
                header('Location: /DOANBe1/adminorder?msg=deleted');
            } else {
                header('Location: /DOANBe1/adminorder?msg=delete_error');
            }
            exit;
        }
        header('Location: /DOANBe1/adminorder');
        exit;
    }
}