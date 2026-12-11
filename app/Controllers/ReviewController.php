<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../Helpers/Auth.php';

class ReviewController extends Controller {
    private $reviewModel;

    public function __construct() {
        Auth::requireLogin();
        $this->reviewModel = $this->model('ReviewModel');
    }

    // Gửi đánh giá sao: POST /review/add
    public function add() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId = (int)($_POST['product_id'] ?? 0);
            $rating    = (int)($_POST['rating'] ?? 5);
            $comment   = trim($_POST['comment'] ?? '');
            $user      = Auth::user();

            if ($productId > 0) {
                $this->reviewModel->addReview($productId, $user['id'], $rating, $comment);
                header("Location: /DOANBe1/product/detail/{$productId}?reviewed=1#reviews");
                exit;
            }
        }
        header('Location: /DOANBe1/product');
        exit;
    }
}