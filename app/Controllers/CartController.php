<?php
require_once __DIR__ . '/../../core/Controller.php';

class CartController extends Controller {
    private $productModel;

    public function __construct() {
        $this->productModel = $this->model('ProductModel');
        if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    // Tính lại tổng tiền & cập nhật mã giảm giá (nếu có) khi giỏ hàng thay đổi
    private function syncCartVoucher() {
        if (empty($_SESSION['cart'])) {
            unset($_SESSION['applied_voucher']);
            return;
        }

        if (!empty($_SESSION['applied_voucher']['code'])) {
            $totalPrice = 0;
            foreach ($_SESSION['cart'] as $item) {
                $totalPrice += ((float)($item['price'] ?? 0) * (int)($item['quantity'] ?? 1));
            }

            $voucherModel = $this->model('VoucherModel');
            $check = $voucherModel->validateAndCalculate($_SESSION['applied_voucher']['code'], $totalPrice);
            if (!empty($check['valid'])) {
                $_SESSION['applied_voucher'] = [
                    'id'              => $check['id'],
                    'code'            => $check['code'],
                    'discount_amount' => $check['discount_amount']
                ];
            } else {
                unset($_SESSION['applied_voucher']);
                $_SESSION['cart_notice'] = [
                    'type' => 'warn',
                    'text' => 'Mã ưu đãi đã được gỡ do giá trị đơn hàng thay đổi: ' . ($check['message'] ?? 'Không đủ điều kiện áp dụng.')
                ];
            }
        }
    }

    // 1. Hiển thị trang giỏ hàng: GET /cart
    public function index() {
        $cartItems  = $_SESSION['cart'] ?? [];
        $totalPrice = 0;

        foreach ($cartItems as $item) {
            $totalPrice += ((float)($item['price'] ?? 0) * (int)($item['quantity'] ?? 1));
        }

        $appliedVoucher = $_SESSION['applied_voucher'] ?? null;
        $discountAmount = (float)($appliedVoucher['discount_amount'] ?? 0);
        if ($discountAmount > $totalPrice) {
            $discountAmount = $totalPrice;
        }
        $finalPrice = max(0, $totalPrice - $discountAmount);

        $this->view('cart/index', [
            'pageTitle'      => 'Giỏ hàng của bạn',
            'cartItems'      => $cartItems,
            'totalPrice'     => $totalPrice,
            'appliedVoucher' => $appliedVoucher,
            'discountAmount' => $discountAmount,
            'finalPrice'     => $finalPrice
        ]);
    }

    // 2. Thêm vào giỏ hàng (ở lại trang hiện tại) hoặc Mua ngay / Thuê ngay (chuyển đến /checkout)
    public function add($productId = null) {
        $id       = (int)($productId ?? $_POST['product_id'] ?? $_GET['product_id'] ?? 0);
        $type     = trim($_POST['type'] ?? $_GET['type'] ?? 'buy');
        $type     = ($type === 'rent') ? 'rent' : 'buy';
        $quantity = max(1, min(99, (int)($_POST['quantity'] ?? $_GET['quantity'] ?? 1)));
        $months   = ($type === 'rent') ? max(1, min(36, (int)($_POST['months'] ?? $_GET['months'] ?? 1))) : 1;
        $action   = trim($_POST['action'] ?? $_GET['action'] ?? 'add_to_cart');

        $isAjax = (
            (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
            || (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false)
        );

        $product = $id > 0 ? $this->productModel->getProductById($id) : null;
        if (!$product) {
            if ($isAjax) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['success' => false, 'message' => 'Không tìm thấy thiết bị!']);
                exit;
            }
            header('Location: /DOANBe1/product');
            exit;
        }

        $buyPrice  = (float)($product['price_sale'] ?? $product['price'] ?? $product['buy_price'] ?? 0);
        $rentPrice = (float)($product['price_rent_1_month'] ?? $product['rent_price'] ?? $product['rental_price'] ?? 0);

        if ($type === 'rent' && $rentPrice <= 0 && $buyPrice > 0) {
            $type = 'buy';
        } elseif ($type === 'buy' && $buyPrice <= 0 && $rentPrice > 0) {
            $type   = 'rent';
            $months = max(1, $months);
        }

        $unitPrice = ($type === 'rent') ? $rentPrice : $buyPrice;
        $itemPrice = ($type === 'rent') ? ($unitPrice * $months) : $unitPrice;
        $cartKey   = $id . '_' . $type;

        if (isset($_SESSION['cart'][$cartKey])) {
            $_SESSION['cart'][$cartKey]['quantity'] += $quantity;
            if ($type === 'rent') {
                $_SESSION['cart'][$cartKey]['months']     = $months;
                $_SESSION['cart'][$cartKey]['unit_price'] = $unitPrice;
                $_SESSION['cart'][$cartKey]['price']      = $unitPrice * $months;
            }
        } else {
            $_SESSION['cart'][$cartKey] = [
                'product_id' => $id,
                'name'       => $product['name'] ?? 'Thiết bị',
                'image'      => $product['image'] ?? '',
                'type'       => $type,
                'months'     => $months,
                'unit_price' => $unitPrice,
                'price'      => $itemPrice,
                'quantity'   => $quantity
            ];
        }

        $this->syncCartVoucher();

        $cartCount = count($_SESSION['cart']);
        $modeText  = ($type === 'rent') ? "Thuê {$months} tháng" : "Mua hẳn";
        $msg       = "Đã thêm \"{$product['name']}\" ({$modeText} × {$quantity}) vào giỏ hàng!";

        if ($action === 'buy_now') {
            header('Location: /DOANBe1/checkout');
            exit;
        }

        if ($isAjax) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'success'   => true,
                'message'   => $msg,
                'cartCount' => $cartCount
            ]);
            exit;
        }

        $_SESSION['cart_toast_msg'] = $msg;
        $redirectBack = trim($_POST['redirect_url'] ?? $_SERVER['HTTP_REFERER'] ?? '/DOANBe1/product');
        header('Location: ' . $redirectBack);
        exit;
    }

    // 3. Đổi hình thức mua hàng (Mua hẳn <-> Thuê thiết bị) ngay trong giỏ hàng: POST /cart/changeType
    public function changeType() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /DOANBe1/cart');
            exit;
        }

        $oldKey  = trim($_POST['key'] ?? '');
        $newType = (trim($_POST['type'] ?? 'buy') === 'rent') ? 'rent' : 'buy';

        if ($oldKey === '' || !isset($_SESSION['cart'][$oldKey])) {
            header('Location: /DOANBe1/cart');
            exit;
        }

        $currentItem = $_SESSION['cart'][$oldKey];
        $oldType     = ($currentItem['type'] ?? 'buy') === 'rent' ? 'rent' : 'buy';

        if ($oldType === $newType) {
            header('Location: /DOANBe1/cart');
            exit;
        }

        $productId = (int)($currentItem['product_id'] ?? 0);
        $product   = $productId > 0 ? $this->productModel->getProductById($productId) : null;

        if (!$product) {
            $_SESSION['cart_notice'] = [
                'type' => 'err',
                'text' => 'Không tìm thấy thông tin thiết bị để chuyển đổi hình thức!'
            ];
            header('Location: /DOANBe1/cart');
            exit;
        }

        $buyPrice  = (float)($product['price_sale'] ?? $product['price'] ?? $product['buy_price'] ?? 0);
        $rentPrice = (float)($product['price_rent_1_month'] ?? $product['rent_price'] ?? $product['rental_price'] ?? 0);

        if ($newType === 'rent' && $rentPrice <= 0) {
            $_SESSION['cart_notice'] = [
                'type' => 'err',
                'text' => "Thiết bị \"{$product['name']}\" hiện chỉ hỗ trợ bán, không áp dụng hình thức cho thuê."
            ];
            header('Location: /DOANBe1/cart');
            exit;
        }

        if ($newType === 'buy' && $buyPrice <= 0) {
            $_SESSION['cart_notice'] = [
                'type' => 'err',
                'text' => "Thiết bị \"{$product['name']}\" hiện chỉ hỗ trợ cho thuê, không áp dụng hình thức mua hẳn."
            ];
            header('Location: /DOANBe1/cart');
            exit;
        }

        $months    = ($newType === 'rent') ? max(1, (int)($currentItem['months'] ?? 1)) : 1;
        $unitPrice = ($newType === 'rent') ? $rentPrice : $buyPrice;
        $itemPrice = ($newType === 'rent') ? ($unitPrice * $months) : $unitPrice;
        $quantity  = max(1, (int)($currentItem['quantity'] ?? 1));
        $newKey    = $productId . '_' . $newType;

        // Giữ nguyên vị trí dòng sản phẩm trong bảng giỏ hàng khi đổi key
        $updatedCart = [];
        $merged      = isset($_SESSION['cart'][$newKey]);

        foreach ($_SESSION['cart'] as $k => $item) {
            if ($k === $oldKey) {
                if (!$merged) {
                    $updatedCart[$newKey] = [
                        'product_id' => $productId,
                        'name'       => $product['name'] ?? ($item['name'] ?? 'Thiết bị'),
                        'image'      => $product['image'] ?? ($item['image'] ?? ''),
                        'type'       => $newType,
                        'months'     => $months,
                        'unit_price' => $unitPrice,
                        'price'      => $itemPrice,
                        'quantity'   => $quantity
                    ];
                }
                continue;
            }

            if ($k === $newKey && $merged) {
                $totalQty           = min(99, (int)$item['quantity'] + $quantity);
                $item['quantity']   = $totalQty;
                $item['unit_price'] = $unitPrice;
                $item['months']     = ($newType === 'rent') ? max(1, (int)($item['months'] ?? 1)) : 1;
                $item['price']      = ($newType === 'rent') ? ($unitPrice * $item['months']) : $unitPrice;
            }

            $updatedCart[$k] = $item;
        }

        $_SESSION['cart'] = $updatedCart;
        $this->syncCartVoucher();

        $modeLabel = ($newType === 'rent') ? 'Thuê thiết bị' : 'Mua hẳn';
        $_SESSION['cart_notice'] = [
            'type' => 'ok',
            'text' => "Đã chuyển \"{$product['name']}\" sang hình thức {$modeLabel}."
        ];

        header('Location: /DOANBe1/cart');
        exit;
    }

    // 4. Cập nhật số lượng / số tháng thuê trong giỏ hàng: POST /cart/update
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $key      = trim($_POST['key'] ?? '');
            $quantity = max(1, min(99, (int)($_POST['quantity'] ?? 1)));
            $months   = max(1, min(36, (int)($_POST['months'] ?? 1)));

            if ($key !== '' && isset($_SESSION['cart'][$key])) {
                $_SESSION['cart'][$key]['quantity'] = $quantity;
                if (($_SESSION['cart'][$key]['type'] ?? 'buy') === 'rent') {
                    $unitPrice = (float)($_SESSION['cart'][$key]['unit_price'] ?? 0);
                    $_SESSION['cart'][$key]['months'] = $months;
                    $_SESSION['cart'][$key]['price']  = $unitPrice * $months;
                }
                $this->syncCartVoucher();
            }
        }
        header('Location: /DOANBe1/cart');
        exit;
    }

    // 5. Xóa 1 mục khỏi giỏ hàng: GET /cart/remove/KEY
    public function remove($key = null) {
        $key = urldecode((string)$key);
        if ($key !== '' && isset($_SESSION['cart'][$key])) {
            unset($_SESSION['cart'][$key]);
        }
        $this->syncCartVoucher();
        header('Location: /DOANBe1/cart');
        exit;
    }

    // 6. Xóa toàn bộ giỏ hàng: GET /cart/clear
    public function clear() {
        $_SESSION['cart'] = [];
        unset($_SESSION['applied_voucher']);
        header('Location: /DOANBe1/cart');
        exit;
    }

    // 7. Áp dụng mã giảm giá: POST /cart/applyVoucher
    public function applyVoucher() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $code = strtoupper(trim($_POST['voucher_code'] ?? ''));
            $totalPrice = 0;
            foreach ($_SESSION['cart'] as $item) {
                $totalPrice += ((float)($item['price'] ?? 0) * (int)($item['quantity'] ?? 1));
            }

            if ($code === '') {
                $_SESSION['voucher_msg'] = ['type' => 'err', 'text' => 'Vui lòng nhập mã giảm giá!'];
            } else {
                $voucherModel = $this->model('VoucherModel');
                $check = $voucherModel->validateAndCalculate($code, $totalPrice);
                if (!empty($check['valid'])) {
                    $_SESSION['applied_voucher'] = [
                        'id'              => $check['id'],
                        'code'            => $check['code'],
                        'discount_amount' => $check['discount_amount']
                    ];
                    $_SESSION['voucher_msg'] = ['type' => 'ok', 'text' => 'Áp dụng mã ' . $check['code'] . ' thành công!'];
                } else {
                    unset($_SESSION['applied_voucher']);
                    $_SESSION['voucher_msg'] = ['type' => 'err', 'text' => $check['message'] ?? 'Mã giảm giá không hợp lệ!'];
                }
            }
        }
        header('Location: /DOANBe1/cart');
        exit;
    }

    // 8. Gỡ mã giảm giá: GET /cart/removeVoucher
    public function removeVoucher() {
        unset($_SESSION['applied_voucher']);
        $_SESSION['voucher_msg'] = ['type' => 'ok', 'text' => 'Đã gỡ mã giảm giá.'];
        header('Location: /DOANBe1/cart');
        exit;
    }
}