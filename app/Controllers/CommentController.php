<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../Helpers/Auth.php';

class CommentController extends Controller {
    private $commentModel;

    public function __construct() {
        $this->commentModel = $this->model('CommentModel');
    }

    // Gửi bình luận: POST /comment/add
    public function add() {
        Auth::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId  = (int)($_POST['product_id'] ?? 0);
            $content    = trim($_POST['content'] ?? '');
            $ratingStar = (int)($_POST['rating_star'] ?? 5);
            $user       = Auth::user();

            if ($productId > 0 && !empty($content)) {
                $this->commentModel->addComment($user['id'], $productId, $content, $ratingStar);
            }

            header("Location: /DOANBe1/product/detail/{$productId}");
            exit;
        }
    }
}