<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../Helpers/Auth.php';

class WishlistController extends Controller {
    private $wishlistModel;

    public function __construct() {
        Auth::requireLogin();
        $this->wishlistModel = $this->model('WishlistModel');
    }

    // Trang danh sách sản phẩm yêu thích: GET /wishlist
    public function index() {
        $user  = Auth::user();
        $items = $this->wishlistModel->getWishlistByUser($user['id']);

        $this->view('wishlist/index', [
            'pageTitle' => 'Thiết bị yêu thích của tôi',
            'items'     => $items
        ]);
    }

    // Thêm / Bỏ yêu thích: GET /wishlist/toggle/PRODUCT_ID
    public function toggle($productId = null) {
        if ($productId) {
            $user = Auth::user();
            $this->wishlistModel->toggle($user['id'], $productId);
            header("Location: /DOANBe1/product/detail/{$productId}");
            exit;
        }
        header('Location: /DOANBe1/wishlist');
        exit;
    }

    // Xóa khỏi danh sách yêu thích: GET /wishlist/remove/PRODUCT_ID
    public function remove($productId = null) {
        if ($productId) {
            $user = Auth::user();
            $this->wishlistModel->remove($user['id'], $productId);
        }
        header('Location: /DOANBe1/wishlist');
        exit;
    }
}