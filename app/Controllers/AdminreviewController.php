<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../Helpers/Auth.php';

class AdminreviewController extends Controller {
    private $reviewModel;

    public function __construct() {
        Auth::requireAdmin();
        $this->reviewModel = $this->model('ReviewModel');
    }

    public function index() {
        $keyword     = trim($_GET['keyword'] ?? '');
        $rating      = !empty($_GET['rating']) ? (int)$_GET['rating'] : null;
        $limit       = 10;
        $currentPage = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

        $totalRecords = $this->reviewModel->countReviewsAdmin($keyword, $rating);
        $totalPages   = max(1, (int)ceil($totalRecords / $limit));

        if ($currentPage > $totalPages) {
            $currentPage = $totalPages;
        }

        $offset  = ($currentPage - 1) * $limit;
        $reviews = $this->reviewModel->getAllReviewsAdmin($keyword, $rating, $limit, $offset);

        $this->view('admin/reviews/index', [
            'pageTitle'      => 'Quản lý đánh giá sản phẩm',
            'reviews'        => $reviews,
            'currentKeyword' => $keyword,
            'currentRating'  => $rating,
            'currentPage'    => $currentPage,
            'totalPages'     => $totalPages,
            'totalRecords'   => $totalRecords
        ]);
    }

    public function toggleStatus($id = null, $status = 1) {
        if ($id) {
            $this->reviewModel->toggleStatus($id, $status);
        }
        header('Location: /DOANBe1/adminreview?msg=updated');
        exit;
    }

    public function delete($id = null) {
        if ($id) {
            $this->reviewModel->delete($id);
        }
        header('Location: /DOANBe1/adminreview?msg=deleted');
        exit;
    }
}