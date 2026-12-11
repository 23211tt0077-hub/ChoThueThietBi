<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../Helpers/Auth.php';

class AdminserialController extends Controller {
    private $serialModel;
    private $productModel;

    public function __construct() {
        Auth::requireAdmin();
        $this->serialModel  = $this->model('SerialModel');
        $this->productModel = $this->model('ProductModel');
    }

    // 1. Danh sách & Tìm kiếm số Seri: GET /adminserial
    public function index() {
        $keyword     = trim($_GET['keyword'] ?? '');
        $productId   = !empty($_GET['product_id']) ? (int)$_GET['product_id'] : null;
        $status      = trim($_GET['status'] ?? '');
        $limit       = 10;
        $currentPage = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

        $totalRecords = $this->serialModel->countSerialsAdmin($keyword, $productId, $status);
        $totalPages   = max(1, (int)ceil($totalRecords / $limit));

        if ($currentPage > $totalPages) {
            $currentPage = $totalPages;
        }

        $offset   = ($currentPage - 1) * $limit;
        $serials  = $this->serialModel->getAllSerialsAdmin($keyword, $productId, $status, $limit, $offset);
        $products = $this->productModel->getAllProductsAdmin();

        $this->view('admin/serials/index', [
            'pageTitle'      => 'Quản lý & Tra cứu số Seri thiết bị',
            'serials'        => $serials,
            'products'       => $products,
            'currentKeyword' => $keyword,
            'currentProduct' => $productId,
            'currentStatus'  => $status,
            'currentPage'    => $currentPage,
            'totalPages'     => $totalPages,
            'totalRecords'   => $totalRecords
        ]);
    }

    // Chuẩn hóa mã đơn hàng từ input (bỏ dấu '#', trả về null nếu để trống)
    private function parseOrderId($rawOrder) {
        $digits = preg_replace('/[^0-9]/', '', (string)($rawOrder ?? ''));
        return ($digits !== '' && (int)$digits > 0) ? (int)$digits : null;
    }

    // 2. Thêm mã Seri mới: POST /adminserial/create
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId    = (int)($_POST['product_id'] ?? 0);
            $serialNumber = strtoupper(trim($_POST['serial_number'] ?? ''));
            $orderId      = $this->parseOrderId($_POST['order_id'] ?? null);

            if ($productId <= 0 || empty($serialNumber)) {
                header('Location: /DOANBe1/adminserial?msg=invalid');
                exit;
            }

            if ($this->serialModel->existsSerialNumber($serialNumber)) {
                header('Location: /DOANBe1/adminserial?msg=duplicate');
                exit;
            }

            if ($orderId !== null && !$this->serialModel->orderExists($orderId)) {
                header('Location: /DOANBe1/adminserial?msg=order_not_found');
                exit;
            }

            $created = $this->serialModel->create([
                'product_id'    => $productId,
                'serial_number' => $serialNumber,
                'order_id'      => $orderId,
                'status'        => $_POST['status'] ?? 'in_stock',
                'notes'         => $_POST['notes'] ?? ''
            ]);

            header('Location: /DOANBe1/adminserial?msg=' . ($created ? 'created' : 'invalid'));
            exit;
        }
        header('Location: /DOANBe1/adminserial');
        exit;
    }

    // 3. Cập nhật thông tin số Seri: GET/POST /adminserial/edit/ID
    public function edit($id = null) {
        if (!$id) {
            header('Location: /DOANBe1/adminserial');
            exit;
        }

        $serial = $this->serialModel->getSerialById($id);
        if (!$serial) {
            header('Location: /DOANBe1/adminserial');
            exit;
        }

        $products = $this->productModel->getAllProductsAdmin();
        $error    = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId    = (int)($_POST['product_id'] ?? 0);
            $serialNumber = strtoupper(trim($_POST['serial_number'] ?? ''));
            $orderId      = $this->parseOrderId($_POST['order_id'] ?? null);

            if ($productId <= 0 || empty($serialNumber)) {
                $error = 'Vui lòng chọn thiết bị và nhập mã số Seri!';
            } elseif ($this->serialModel->existsSerialNumber($serialNumber, $id)) {
                $error = "Mã số Seri '{$serialNumber}' đã tồn tại trên một thiết bị khác!";
            } elseif ($orderId !== null && !$this->serialModel->orderExists($orderId)) {
                $error = "Mã đơn hàng #{$orderId} không tồn tại trong hệ thống!";
            } else {
                $this->serialModel->update($id, [
                    'product_id'    => $productId,
                    'serial_number' => $serialNumber,
                    'order_id'      => $orderId,
                    'status'        => $_POST['status'] ?? 'in_stock',
                    'notes'         => $_POST['notes'] ?? ''
                ]);
                header('Location: /DOANBe1/adminserial?msg=updated');
                exit;
            }
        }

        $this->view('admin/serials/edit', [
            'pageTitle' => 'Cập nhật số Seri #' . $id,
            'serial'    => $serial,
            'products'  => $products,
            'error'     => $error
        ]);
    }

    // 4. Xóa mã Seri: GET /adminserial/delete/ID
    public function delete($id = null) {
        if ($id) {
            $this->serialModel->delete($id);
        }
        header('Location: /DOANBe1/adminserial?msg=deleted');
        exit;
    }
}