<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../Helpers/Auth.php';

class ProductController extends Controller {
    private $productModel;
    private $categoryModel;

    public function __construct() {
        $this->productModel  = $this->model('ProductModel');
        $this->categoryModel = $this->model('CategoryModel');
    }

    // 1. Danh sách thiết bị có Lọc nâng cao, Phân trang & Đã xem gần đây: GET /product
    public function index() {
        $filters = [
            'keyword'     => trim($_GET['keyword'] ?? ''),
            'category_id' => !empty($_GET['category_id']) ? (int)$_GET['category_id'] : null,
            'mode'        => trim($_GET['mode'] ?? ''),
            'min_price'   => !empty($_GET['min_price']) ? (float)$_GET['min_price'] : null,
            'max_price'   => !empty($_GET['max_price']) ? (float)$_GET['max_price'] : null,
            'sort'        => trim($_GET['sort'] ?? '')
        ];

        $limit       = 5;
        $currentPage = max(1, (int)($_GET['page'] ?? 1));
        $totalItems  = $this->productModel->countFilteredProducts($filters);
        $totalPages  = max(1, (int)ceil($totalItems / $limit));
        if ($currentPage > $totalPages) {
            $currentPage = $totalPages;
        }
        $offset = ($currentPage - 1) * $limit;

        $products   = $this->productModel->getFilteredProductsPaginated($filters, $limit, $offset);
        $categories = $this->categoryModel->getAllCategories();

        // Lấy danh sách sản phẩm đã xem gần đây từ Session
        $recentIds      = $_SESSION['recently_viewed'] ?? [];
        $recentProducts = $this->productModel->getProductsByIds(array_slice($recentIds, 0, 4));

        $this->view('products/index', [
            'pageTitle'       => 'Danh sách thiết bị ChoThueThietBi',
            'products'        => $products,
            'categories'      => $categories,
            'filters'         => $filters,
            'currentPage'     => $currentPage,
            'totalPages'      => $totalPages,
            'totalItems'      => $totalItems,
            'recentProducts'  => $recentProducts,
            'compareCount'    => count($_SESSION['compare_products'] ?? [])
        ]);
    }

    // 2. Chi tiết sản phẩm, Lưu đã xem, Liên quan, Yêu thích & Đánh giá: GET /product/detail/ID
    public function detail($id = null) {
        if (!$id) {
            header('Location: /DOANBe1/product');
            exit;
        }

        $product = $this->productModel->getProductById($id);
        if (!$product) {
            header('Location: /DOANBe1/product');
            exit;
        }

        // Lưu ID sản phẩm vào danh sách đã xem gần đây (tối đa 8 sản phẩm)
        $recent = $_SESSION['recently_viewed'] ?? [];
        $recent = array_values(array_diff($recent, [(int)$id]));
        array_unshift($recent, (int)$id);
        $_SESSION['recently_viewed'] = array_slice($recent, 0, 8);

        $reviewModel   = $this->model('ReviewModel');
        $wishlistModel = $this->model('WishlistModel');
        $currentUser   = Auth::user();

        // Lấy bình luận nếu hệ thống có CommentModel
        $comments = [];
        if (file_exists(__DIR__ . '/../Models/CommentModel.php')) {
            $commentModel = $this->model('CommentModel');
            if (method_exists($commentModel, 'getCommentsByProduct')) {
                $comments = $commentModel->getCommentsByProduct($id);
            }
        }

        $reviews         = $reviewModel->getReviewsByProduct($id);
        $ratingSummary   = $reviewModel->getRatingSummary($id);
        $isFavorite      = $currentUser ? $wishlistModel->isFavorite($currentUser['id'], $id) : false;
        $relatedProducts = $this->productModel->getRelatedProducts($product['category_id'], $id, 4);
        $recentProducts  = $this->productModel->getProductsByIds(array_slice(array_diff($_SESSION['recently_viewed'], [(int)$id]), 0, 4));

        $this->view('products/detail', [
            'pageTitle'       => $product['name'],
            'product'         => $product,
            'currentUser'     => $currentUser,
            'reviews'         => $reviews,
            'ratingSummary'   => $ratingSummary,
            'comments'        => $comments,
            'isFavorite'      => $isFavorite,
            'relatedProducts' => $relatedProducts,
            'recentProducts'  => $recentProducts
        ]);
    }
}