<?php
require_once __DIR__ . '/../../core/Controller.php';

class CompareController extends Controller {
    private $productModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->productModel = $this->model('ProductModel');
    }

    // Trang bảng so sánh thiết bị: GET /compare
    public function index() {
        $ids      = $_SESSION['compare_products'] ?? [];
        $products = $this->productModel->getProductsByIds($ids);

        // Lấy tối đa 4 thiết bị gợi ý chưa có trong danh sách so sánh
        $allProducts       = $this->productModel->getFilteredProductsPaginated([], 12, 0);
        $suggestedProducts = [];
        foreach ($allProducts as $item) {
            if (!in_array((int)$item['id'], $ids, true)) {
                $suggestedProducts[] = $item;
                if (count($suggestedProducts) >= 4) {
                    break;
                }
            }
        }

        $this->view('compare/index', [
            'pageTitle'         => 'So sánh thông số & giá thiết bị',
            'products'          => $products,
            'suggestedProducts' => $suggestedProducts
        ]);
    }

    // Thêm thiết bị vào danh sách so sánh (tối đa 4 thiết bị): GET /compare/add/ID
    public function add($id = null) {
        if ($id) {
            $id   = (int)$id;
            $list = $_SESSION['compare_products'] ?? [];
            if (!in_array($id, $list, true)) {
                if (count($list) >= 4) {
                    array_shift($list);
                }
                $list[] = $id;
            }
            $_SESSION['compare_products'] = $list;
        }
        header('Location: /DOANBe1/compare');
        exit;
    }

    // Xóa 1 thiết bị khỏi bảng so sánh: GET /compare/remove/ID
    public function remove($id = null) {
        if ($id && isset($_SESSION['compare_products'])) {
            $_SESSION['compare_products'] = array_values(array_diff($_SESSION['compare_products'], [(int)$id]));
        }
        header('Location: /DOANBe1/compare');
        exit;
    }

    // Xóa toàn bộ bảng so sánh: GET /compare/clear
    public function clear() {
        unset($_SESSION['compare_products']);
        header('Location: /DOANBe1/compare');
        exit;
    }
}