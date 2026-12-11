<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../Helpers/Auth.php';

class AdmincategoryController extends Controller {
    private $categoryModel;

    public function __construct() {
        Auth::requireAdmin();
        $this->categoryModel = $this->model('CategoryModel');
    }

    // 1. Danh sách danh mục: GET /admincategory
    public function index() {
        $keyword = trim($_GET['keyword'] ?? '');
        $status  = $_GET['status'] ?? '';

        $limit       = 5;
        $currentPage = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

        $totalRecords = $this->categoryModel->countCategoriesAdmin($keyword, $status);
        $totalPages   = max(1, (int)ceil($totalRecords / $limit));

        if ($currentPage > $totalPages) {
            $currentPage = $totalPages;
        }

        $offset     = ($currentPage - 1) * $limit;
        $categories = $this->categoryModel->getAllCategoriesAdmin($keyword, $status, $limit, $offset);

        $this->view('admin/categories/index', [
            'pageTitle'      => 'Quản lý danh mục thiết bị',
            'categories'     => $categories,
            'currentKeyword' => $keyword,
            'currentStatus'  => $status,
            'currentPage'    => $currentPage,
            'totalPages'     => $totalPages,
            'totalRecords'   => $totalRecords
        ]);
    }

    // 2. Thêm danh mục: GET/POST /admincategory/create
    public function create() {
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name   = trim($_POST['name'] ?? '');
            $status = (int)($_POST['status'] ?? 1);

            if (empty($name)) {
                $error = 'Vui lòng nhập tên danh mục!';
            } else {
                $this->categoryModel->create($name, $status);
                header('Location: /DOANBe1/admincategory?msg=created');
                exit;
            }
        }

        $this->view('admin/categories/create', [
            'pageTitle' => 'Thêm danh mục mới',
            'error'     => $error
        ]);
    }

    // 3. Chỉnh sửa danh mục: GET/POST /admincategory/edit/ID
    public function edit($id = null) {
        if (!$id) {
            header('Location: /DOANBe1/admincategory');
            exit;
        }

        $category = $this->categoryModel->getCategoryById($id);
        if (!$category) {
            header('Location: /DOANBe1/admincategory');
            exit;
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name   = trim($_POST['name'] ?? '');
            $status = (int)($_POST['status'] ?? 1);

            if (empty($name)) {
                $error = 'Vui lòng nhập tên danh mục!';
            } else {
                $this->categoryModel->update($id, $name, $status);
                header('Location: /DOANBe1/admincategory?msg=updated');
                exit;
            }
        }

        $this->view('admin/categories/edit', [
            'pageTitle' => 'Cập nhật danh mục #' . $id,
            'category'  => $category,
            'error'     => $error
        ]);
    }

    // 4. Xóa danh mục: GET /admincategory/delete/ID
    public function delete($id = null) {
        if ($id) {
            $this->categoryModel->delete($id);
        }
        header('Location: /DOANBe1/admincategory?msg=deleted');
        exit;
    }
}