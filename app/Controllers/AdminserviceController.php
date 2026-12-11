<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../Helpers/Auth.php';

class AdminserviceController extends Controller {
    private $serviceModel;
    private $allowedUnits = ['ngày', 'sự kiện', 'tháng'];

    public function __construct() {
        Auth::requireAdmin();
        $this->serviceModel = $this->model('ServicePackageModel');
    }

    // 1. Danh sách gói dịch vụ: GET /adminservice
    public function index() {
        $keyword = trim($_GET['keyword'] ?? '');
        $status  = isset($_GET['status']) && in_array($_GET['status'], ['0', '1'], true)
            ? $_GET['status']
            : '';

        $limit       = 5;
        $currentPage = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

        $totalRecords = $this->serviceModel->countPackagesAdmin($keyword, $status);
        $totalPages   = max(1, (int)ceil($totalRecords / $limit));

        if ($currentPage > $totalPages) {
            $currentPage = $totalPages;
        }

        $offset   = ($currentPage - 1) * $limit;
        $packages = $this->serviceModel->getAllPackagesAdmin($keyword, $status, $limit, $offset);

        $this->view('admin/services/index', [
            'pageTitle'      => 'Quản lý gói dịch vụ trọn gói',
            'packages'       => $packages,
            'currentKeyword' => $keyword,
            'currentStatus'  => $status,
            'currentPage'    => $currentPage,
            'totalPages'     => $totalPages,
            'totalRecords'   => $totalRecords
        ]);
    }

    // 2. Thêm gói dịch vụ: GET/POST /adminservice/create
    public function create() {
        $error    = '';
        $oldInput = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name         = trim($_POST['name'] ?? '');
            $priceRaw     = trim($_POST['price'] ?? '');
            $price        = is_numeric($priceRaw) ? (float)$priceRaw : -1;
            $durationUnit = trim($_POST['duration_unit'] ?? 'ngày');
            if (!in_array($durationUnit, $this->allowedUnits, true)) {
                $durationUnit = 'ngày';
            }

            $oldInput = [
                'name'           => $name,
                'price'          => $priceRaw,
                'duration_unit'  => $durationUnit,
                'description'    => trim($_POST['description'] ?? ''),
                'included_items' => trim($_POST['included_items'] ?? ''),
                'is_popular'     => isset($_POST['is_popular']) ? 1 : 0,
                'status'         => (int)($_POST['status'] ?? 1) === 1 ? 1 : 0
            ];

            if ($name === '' || $price <= 0) {
                $error = 'Vui lòng nhập tên gói dịch vụ và đơn giá lớn hơn 0!';
            } else {
                $this->serviceModel->create([
                    'name'           => $oldInput['name'],
                    'price'          => $price,
                    'duration_unit'  => $oldInput['duration_unit'],
                    'description'    => $oldInput['description'],
                    'included_items' => $oldInput['included_items'],
                    'is_popular'     => $oldInput['is_popular'],
                    'status'         => $oldInput['status']
                ]);
                header('Location: /DOANBe1/adminservice?msg=created');
                exit;
            }
        }

        $this->view('admin/services/create', [
            'pageTitle' => 'Thêm gói dịch vụ mới',
            'error'     => $error,
            'oldInput'  => $oldInput
        ]);
    }

    // 3. Sửa gói dịch vụ: GET/POST /adminservice/edit/ID
    public function edit($id = null) {
        $id = (int)$id;
        if ($id <= 0) {
            header('Location: /DOANBe1/adminservice');
            exit;
        }

        $package = $this->serviceModel->getPackageById($id);
        if (!$package) {
            header('Location: /DOANBe1/adminservice');
            exit;
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name         = trim($_POST['name'] ?? '');
            $priceRaw     = trim($_POST['price'] ?? '');
            $price        = is_numeric($priceRaw) ? (float)$priceRaw : -1;
            $durationUnit = trim($_POST['duration_unit'] ?? 'ngày');
            if (!in_array($durationUnit, $this->allowedUnits, true)) {
                $durationUnit = 'ngày';
            }

            $formData = [
                'name'           => $name,
                'price'          => $price > 0 ? $price : $priceRaw,
                'duration_unit'  => $durationUnit,
                'description'    => trim($_POST['description'] ?? ''),
                'included_items' => trim($_POST['included_items'] ?? ''),
                'is_popular'     => isset($_POST['is_popular']) ? 1 : 0,
                'status'         => (int)($_POST['status'] ?? 1) === 1 ? 1 : 0
            ];

            if ($name === '' || $price <= 0) {
                $error   = 'Vui lòng nhập tên gói dịch vụ và đơn giá lớn hơn 0!';
                $package = array_merge($package, $formData);
            } else {
                $formData['price'] = $price;
                $this->serviceModel->update($id, $formData);
                header('Location: /DOANBe1/adminservice?msg=updated');
                exit;
            }
        }

        $this->view('admin/services/edit', [
            'pageTitle' => 'Cập nhật gói dịch vụ #' . $id,
            'package'   => $package,
            'error'     => $error
        ]);
    }

    // 4. Đổi nhanh trạng thái cung cấp: GET /adminservice/toggleStatus/ID
    public function toggleStatus($id = null) {
        $id = (int)$id;
        if ($id > 0) {
            $this->serviceModel->toggleStatus($id);
        }
        header('Location: /DOANBe1/adminservice?msg=toggled');
        exit;
    }

    // 5. Xóa gói dịch vụ: GET /adminservice/delete/ID
    public function delete($id = null) {
        $id = (int)$id;
        if ($id > 0) {
            $this->serviceModel->delete($id);
        }
        header('Location: /DOANBe1/adminservice?msg=deleted');
        exit;
    }
}