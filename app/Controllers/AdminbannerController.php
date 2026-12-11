<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../Helpers/Auth.php';

class AdminbannerController extends Controller {
    private $bannerModel;

    public function __construct() {
        Auth::requireAdmin();
        $this->bannerModel = $this->model('BannerModel');
    }

    // Xử lý upload ảnh banner hoặc lấy URL nhập tay
    private function handleBannerImage($existingUrl = '') {
        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../../public/uploads/banners/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $ext = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            if (in_array($ext, $allowed, true)) {
                $fileName = 'banner_' . time() . '_' . rand(100, 999) . '.' . $ext;
                if (move_uploaded_file($_FILES['image_file']['tmp_name'], $uploadDir . $fileName)) {
                    return '/DOANBe1/public/uploads/banners/' . $fileName;
                }
            }
        }

        $inputUrl = trim($_POST['image_url'] ?? '');
        return !empty($inputUrl) ? $inputUrl : $existingUrl;
    }

    // 1. Danh sách banner: GET /adminbanner
    public function index() {
        $keyword = trim($_GET['keyword'] ?? '');
        $status  = $_GET['status'] ?? '';

        $limit       = 5;
        $currentPage = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

        $totalRecords = $this->bannerModel->countBannersAdmin($keyword, $status);
        $totalPages   = max(1, (int)ceil($totalRecords / $limit));

        if ($currentPage > $totalPages) {
            $currentPage = $totalPages;
        }

        $offset  = ($currentPage - 1) * $limit;
        $banners = $this->bannerModel->getAllBannersAdmin($keyword, $status, $limit, $offset);

        $this->view('admin/banners/index', [
            'pageTitle'      => 'Quản lý Banner quảng cáo',
            'banners'        => $banners,
            'currentKeyword' => $keyword,
            'currentStatus'  => $status,
            'currentPage'    => $currentPage,
            'totalPages'     => $totalPages,
            'totalRecords'   => $totalRecords
        ]);
    }
    // 2. Thêm banner: GET/POST /adminbanner/create
    public function create() {
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title    = trim($_POST['title'] ?? '');
            $imageUrl = $this->handleBannerImage();

            if (empty($title) || empty($imageUrl)) {
                $error = 'Vui lòng nhập tiêu đề và chọn ảnh hoặc nhập URL ảnh banner!';
            } else {
                $this->bannerModel->create([
                    'title'      => $title,
                    'subtitle'   => trim($_POST['subtitle'] ?? ''),
                    'image_url'  => $imageUrl,
                    'link_url'   => trim($_POST['link_url'] ?? '/DOANBe1/product'),
                    'sort_order' => (int)($_POST['sort_order'] ?? 0),
                    'status'     => (int)($_POST['status'] ?? 1)
                ]);
                header('Location: /DOANBe1/adminbanner?msg=created');
                exit;
            }
        }

        $this->view('admin/banners/create', [
            'pageTitle' => 'Thêm Banner mới',
            'error'     => $error
        ]);
    }

    // 3. Sửa banner: GET/POST /adminbanner/edit/ID
    public function edit($id = null) {
        if (!$id) {
            header('Location: /DOANBe1/adminbanner');
            exit;
        }

        $banner = $this->bannerModel->getBannerById($id);
        if (!$banner) {
            header('Location: /DOANBe1/adminbanner');
            exit;
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title    = trim($_POST['title'] ?? '');
            $imageUrl = $this->handleBannerImage($banner['image_url']);

            if (empty($title) || empty($imageUrl)) {
                $error = 'Vui lòng nhập tiêu đề và hình ảnh banner!';
            } else {
                $this->bannerModel->update($id, [
                    'title'      => $title,
                    'subtitle'   => trim($_POST['subtitle'] ?? ''),
                    'image_url'  => $imageUrl,
                    'link_url'   => trim($_POST['link_url'] ?? '/DOANBe1/product'),
                    'sort_order' => (int)($_POST['sort_order'] ?? 0),
                    'status'     => (int)($_POST['status'] ?? 1)
                ]);
                header('Location: /DOANBe1/adminbanner?msg=updated');
                exit;
            }
        }

        $this->view('admin/banners/edit', [
            'pageTitle' => 'Cập nhật Banner #' . $id,
            'banner'    => $banner,
            'error'     => $error
        ]);
    }

    // 4. Xóa banner: GET /adminbanner/delete/ID
    public function delete($id = null) {
        if ($id) {
            $this->bannerModel->delete($id);
        }
        header('Location: /DOANBe1/adminbanner?msg=deleted');
        exit;
    }
}