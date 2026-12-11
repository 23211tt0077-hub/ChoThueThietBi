<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../Helpers/Auth.php';

class OrderController extends Controller {
    private $orderModel;

    public function __construct() {
        Auth::requireLogin();
        $this->orderModel = $this->model('OrderModel');
    }

    // Trang lịch sử đơn hàng: GET /order/history
    public function history() {
        $user = Auth::user();
        $orders = $this->orderModel->getOrdersByUserId($user['id']);

        $this->view('orders/history', [
            'pageTitle' => 'Lịch sử mua hàng & Thuê thiết bị',
            'orders'    => $orders
        ]);
    }

    // Xem chi tiết 1 đơn hàng của chính mình: GET /order/detail/ID
    public function detail($id = null) {
        if (!$id) {
            header('Location: /DOANBe1/order/history');
            exit;
        }

        $user = Auth::user();
        $order = $this->orderModel->getOrderById($id);

        // Bảo mật: Không cho xem đơn hàng của người khác
        if (!$order || (int)$order['user_id'] !== (int)$user['id']) {
            die("Bạn không có quyền xem đơn hàng này.");
        }

        $items = $this->orderModel->getOrderItems($id);

        $this->view('orders/detail', [
            'pageTitle' => 'Chi tiết đơn hàng #' . $id,
            'order'     => $order,
            'items'     => $items
        ]);
    }
}