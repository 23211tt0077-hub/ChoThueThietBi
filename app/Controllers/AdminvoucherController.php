<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../Helpers/Auth.php';

class AdminvoucherController extends Controller {
    /** @var VoucherModel */
    private $voucherModel;

    /** @var NewsletterModel */
    private $newsletterModel;

    public function __construct() {
        Auth::requireAdmin();
        $this->voucherModel    = $this->model('VoucherModel');
        $this->newsletterModel = $this->model('NewsletterModel');
    }

    public function index() {
        $keyword     = trim($_GET['keyword'] ?? '');
        $limit       = 10;
        $currentPage = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

        $totalRecords = $this->voucherModel->countVouchersAdmin($keyword);
        $totalPages   = max(1, (int)ceil($totalRecords / $limit));

        if ($currentPage > $totalPages) {
            $currentPage = $totalPages;
        }

        $offset      = ($currentPage - 1) * $limit;
        $vouchers    = $this->voucherModel->getAllVouchersAdmin($keyword, $limit, $offset);
        $editVoucher = !empty($_GET['edit']) ? $this->voucherModel->getById((int)$_GET['edit']) : null;
        $subscribers = $this->newsletterModel->getAllSubscribers();

        $this->view('admin/vouchers/index', [
            'pageTitle'      => 'Quản lý mã giảm giá (Voucher) & Bản tin Email',
            'vouchers'       => $vouchers,
            'editVoucher'    => $editVoucher,
            'subscribers'    => $subscribers,
            'currentKeyword' => $keyword,
            'currentPage'    => $currentPage,
            'totalPages'     => $totalPages,
            'totalRecords'   => $totalRecords
        ]);
    }

    public function save() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /DOANBe1/adminvoucher');
            exit;
        }

        $id            = (int)($_POST['id'] ?? 0);
        $code          = strtoupper(trim($_POST['code'] ?? ''));
        $discountType  = ($_POST['discount_type'] ?? 'fixed') === 'percent' ? 'percent' : 'fixed';
        $discountValue = (float)($_POST['discount_value'] ?? 0);
        $minOrderValue = max(0, (float)($_POST['min_order_value'] ?? 0));
        $quantity      = max(0, (int)($_POST['quantity'] ?? 0));
        $expiredRaw    = trim($_POST['expired_at'] ?? '');

        if ($code === '' || $discountValue <= 0 || $expiredRaw === '') {
            header('Location: /DOANBe1/adminvoucher?msg=invalid' . ($id > 0 ? '&edit=' . $id : ''));
            exit;
        }

        if ($discountType === 'percent' && $discountValue > 100) {
            header('Location: /DOANBe1/adminvoucher?msg=invalid_percent' . ($id > 0 ? '&edit=' . $id : ''));
            exit;
        }

        if ($this->voucherModel->codeExists($code, $id)) {
            header('Location: /DOANBe1/adminvoucher?msg=duplicate' . ($id > 0 ? '&edit=' . $id : ''));
            exit;
        }

        $payload = [
            'code'            => $code,
            'discount_type'   => $discountType,
            'discount_value'  => $discountValue,
            'min_order_value' => $minOrderValue,
            'quantity'        => $quantity,
            'expired_at'      => date('Y-m-d H:i:s', strtotime($expiredRaw))
        ];

        if ($id > 0) {
            $this->voucherModel->update($id, $payload);
            header('Location: /DOANBe1/adminvoucher?msg=updated');
        } else {
            $this->voucherModel->create($payload);
            header('Location: /DOANBe1/adminvoucher?msg=created');
        }
        exit;
    }

    public function delete($id = null) {
        if ($id) {
            $this->voucherModel->delete((int)$id);
        }
        header('Location: /DOANBe1/adminvoucher?msg=deleted');
        exit;
    }
}