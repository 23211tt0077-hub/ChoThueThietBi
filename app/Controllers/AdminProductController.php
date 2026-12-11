<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../Helpers/Auth.php';

class AdminproductController extends Controller {
    private $productModel;

    public function __construct() {
        Auth::requireAdmin();
        $this->productModel = $this->model('ProductModel');
    }

    // Hàm xử lý upload hình ảnh vào public/uploads/
    private function handleImageUpload($fileInputName, $currentImage = null, &$errorMsg = '') {
        $imageUrlInput = trim($_POST['image_url'] ?? '');

        // 1. Ưu tiên tệp ảnh upload từ máy tính
        if (isset($_FILES[$fileInputName]) && $_FILES[$fileInputName]['error'] !== UPLOAD_ERR_NO_FILE) {
            $file = $_FILES[$fileInputName];
            if ($file['error'] !== UPLOAD_ERR_OK) {
                $errorMsg = 'Lỗi tải tệp hình ảnh lên máy chủ (Mã lỗi: ' . $file['error'] . ').';
                return $currentImage;
            }

            $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'];
            $nameParts   = explode('.', $file['name']);
            $ext         = count($nameParts) > 1 ? strtolower((string)end($nameParts)) : '';
            if (!in_array($ext, $allowedExts, true)) {
                $errorMsg = 'Định dạng ảnh không hợp lệ! Chỉ chấp nhận JPG, PNG, WEBP, GIF hoặc SVG.';
                return $currentImage;
            }

            if ($file['size'] > 5 * 1024 * 1024) {
                $errorMsg = 'Dung lượng hình ảnh không được vượt quá 5MB.';
                return $currentImage;
            }

            $uploadDir = __DIR__ . '/../../public/uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $newFileName = 'prod_' . time() . '_' . mt_rand(1000, 9999) . '.' . $ext;
            if (move_uploaded_file($file['tmp_name'], $uploadDir . $newFileName)) {
                if (!empty($currentImage) && stripos($currentImage, 'http://') !== 0 && stripos($currentImage, 'https://') !== 0) {
                    $oldPath = $uploadDir . $currentImage;
                    if (file_exists($oldPath)) {
                        @unlink($oldPath);
                    }
                }
                return $newFileName;
            } else {
                $errorMsg = 'Không thể lưu tệp ảnh vào thư mục public/uploads/.';
                return $currentImage;
            }
        }

        // 2. Nếu có tick chọn xóa ảnh hiện tại
        if (!empty($_POST['remove_image'])) {
            if (!empty($currentImage) && stripos($currentImage, 'http://') !== 0 && stripos($currentImage, 'https://') !== 0) {
                $oldPath = __DIR__ . '/../../public/uploads/' . $currentImage;
                if (file_exists($oldPath)) {
                    @unlink($oldPath);
                }
            }
            return null;
        }

        // 3. Nếu người dùng nhập link URL ảnh ngoài
        if ($imageUrlInput !== '') {
            return $imageUrlInput;
        }

        return $currentImage;
    }

    // 1. Danh sách sản phẩm có phân trang (20 sản phẩm/trang): GET /adminproduct
    public function index() {
        $keyword         = trim($_GET['keyword'] ?? '');
        $currentCategory = !empty($_GET['category_id']) ? (int)$_GET['category_id'] : null;

        $perPage       = 20;
        $totalProducts = $this->productModel->countAllAdmin($keyword, $currentCategory);
        $totalPages    = max(1, (int)ceil($totalProducts / $perPage));
        $currentPage   = max(1, min($totalPages, (int)($_GET['page'] ?? 1)));
        $offset        = ($currentPage - 1) * $perPage;

        $products   = $this->productModel->getPaginatedAdmin($keyword, $currentCategory, $perPage, $offset);
        $categories = $this->productModel->getAllCategories();

        $this->view('admin/products/index', [
            'pageTitle'       => 'Quản lý thiết bị & sản phẩm',
            'products'        => $products,
            'categories'      => $categories,
            'currentKeyword'  => $keyword,
            'currentCategory' => $currentCategory,
            'totalProducts'   => $totalProducts,
            'currentPage'     => $currentPage,
            'totalPages'      => $totalPages,
            'perPage'         => $perPage
        ]);
    }

    // 2. Thêm sản phẩm: GET/POST /adminproduct/create
    public function create() {
        $categories = $this->productModel->getAllCategories();
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name      = trim($_POST['name'] ?? '');
            $priceSale = (float)($_POST['price_sale'] ?? 0);
            $priceRent = (float)($_POST['price_rent_1_month'] ?? 0);

            if (empty($name) || $priceSale < 0 || $priceRent < 0) {
                $error = 'Vui lòng nhập tên thiết bị và đơn giá hợp lệ!';
            } else {
                $imageName = $this->handleImageUpload('image_file', null, $error);

                if (empty($error)) {
                    $this->productModel->createProduct([
                        'category_id'        => $_POST['category_id'] ?? null,
                        'name'               => $name,
                        'image'              => $imageName,
                        'price_sale'         => $priceSale,
                        'price_rent_1_month' => $priceRent,
                        'stock'              => (int)($_POST['stock'] ?? 0),
                        'specs'              => trim($_POST['specs'] ?? ''),
                        'status'             => $_POST['status'] ?? 'available'
                    ]);

                    header('Location: /DOANBe1/adminproduct?msg=created');
                    exit;
                }
            }
        }

        $this->view('admin/products/create', [
            'pageTitle'  => 'Thêm thiết bị mới',
            'categories' => $categories,
            'error'      => $error
        ]);
    }

    // 3. Chỉnh sửa sản phẩm: GET/POST /adminproduct/edit/ID
    public function edit($id = null) {
        if (!$id) {
            header('Location: /DOANBe1/adminproduct');
            exit;
        }

        $product = $this->productModel->getProductById($id);
        if (!$product) {
            header('Location: /DOANBe1/adminproduct');
            exit;
        }

        $categories = $this->productModel->getAllCategories();
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name      = trim($_POST['name'] ?? '');
            $priceSale = (float)($_POST['price_sale'] ?? 0);
            $priceRent = (float)($_POST['price_rent_1_month'] ?? 0);

            if (empty($name) || $priceSale < 0 || $priceRent < 0) {
                $error = 'Vui lòng nhập tên thiết bị và đơn giá hợp lệ!';
            } else {
                $imageName = $this->handleImageUpload('image_file', $product['image'] ?? null, $error);

                if (empty($error)) {
                    $this->productModel->updateProduct($id, [
                        'category_id'        => $_POST['category_id'] ?? null,
                        'name'               => $name,
                        'image'              => $imageName,
                        'price_sale'         => $priceSale,
                        'price_rent_1_month' => $priceRent,
                        'stock'              => (int)($_POST['stock'] ?? 0),
                        'specs'              => trim($_POST['specs'] ?? ''),
                        'status'             => $_POST['status'] ?? 'available'
                    ]);

                    header('Location: /DOANBe1/adminproduct?msg=updated');
                    exit;
                }
            }
        }

        $this->view('admin/products/edit', [
            'pageTitle'  => 'Cập nhật thiết bị #' . $id,
            'product'    => $product,
            'categories' => $categories,
            'error'      => $error
        ]);
    }

    // 4. Xóa sản phẩm: GET /adminproduct/delete/ID
    public function delete($id = null) {
        if ($id) {
            $product = $this->productModel->getProductById($id);
            if ($product && !empty($product['image']) && stripos($product['image'], 'http://') !== 0 && stripos($product['image'], 'https://') !== 0) {
                $filePath = __DIR__ . '/../../public/uploads/' . $product['image'];
                if (file_exists($filePath)) {
                    @unlink($filePath);
                }
            }
            $this->productModel->deleteProduct($id);
        }
        header('Location: /DOANBe1/adminproduct?msg=deleted');
        exit;
    }
}