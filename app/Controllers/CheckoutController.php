<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../Helpers/Auth.php';

class CheckoutController extends Controller {
    private $orderModel;
    private $voucherModel;
    private $notificationModel;

    public function __construct() {
        Auth::requireLogin();
        $this->orderModel        = $this->model('OrderModel');
        $this->voucherModel      = $this->model('VoucherModel');
        $this->notificationModel = $this->model('NotificationModel');
    }

    // Chuẩn hóa họ tên chủ thẻ / chủ ví (bỏ dấu tiếng Việt, viết hoa, gom khoảng trắng)
    private function normalizeHolderName($name) {
        $name = trim((string)$name);
        $map = [
            'à'=>'a','á'=>'a','ạ'=>'a','ả'=>'a','ã'=>'a','â'=>'a','ầ'=>'a','ấ'=>'a','ậ'=>'a','ẩ'=>'a','ẫ'=>'a','ă'=>'a','ằ'=>'a','ắ'=>'a','ặ'=>'a','ẳ'=>'a','ẵ'=>'a',
            'À'=>'A','Á'=>'A','Ạ'=>'A','Ả'=>'A','Ã'=>'A','Â'=>'A','Ầ'=>'A','Ấ'=>'A','Ậ'=>'A','Ẩ'=>'A','Ẫ'=>'A','Ă'=>'A','Ằ'=>'A','Ắ'=>'A','Ặ'=>'A','Ẳ'=>'A','Ẵ'=>'A',
            'è'=>'e','é'=>'e','ẹ'=>'e','ẻ'=>'e','ẽ'=>'e','ê'=>'e','ề'=>'e','ế'=>'e','ệ'=>'e','ể'=>'e','ễ'=>'e',
            'È'=>'E','É'=>'E','Ẹ'=>'E','Ẻ'=>'E','Ẽ'=>'E','Ê'=>'E','Ề'=>'E','Ế'=>'E','Ệ'=>'E','Ể'=>'E','Ễ'=>'E',
            'ì'=>'i','í'=>'i','ị'=>'i','ỉ'=>'i','ĩ'=>'i',
            'Ì'=>'I','Í'=>'I','Ị'=>'I','Ỉ'=>'I','Ĩ'=>'I',
            'ò'=>'o','ó'=>'o','ọ'=>'o','ỏ'=>'o','õ'=>'o','ô'=>'o','ồ'=>'o','ố'=>'o','ộ'=>'o','ổ'=>'o','ỗ'=>'o','ơ'=>'o','ờ'=>'o','ớ'=>'o','ợ'=>'o','ở'=>'o','ỡ'=>'o',
            'Ò'=>'O','Ó'=>'O','Ọ'=>'O','Ỏ'=>'O','Õ'=>'O','Ô'=>'O','Ồ'=>'O','Ố'=>'O','Ộ'=>'O','Ổ'=>'O','Ỗ'=>'O','Ơ'=>'O','Ờ'=>'O','Ớ'=>'O','Ợ'=>'O','Ở'=>'O','Ỡ'=>'O',
            'ù'=>'u','ú'=>'u','ụ'=>'u','ủ'=>'u','ũ'=>'u','ư'=>'u','ừ'=>'u','ứ'=>'u','ự'=>'u','ử'=>'u','ữ'=>'u',
            'Ù'=>'U','Ú'=>'U','Ụ'=>'U','Ủ'=>'U','Ũ'=>'U','Ư'=>'U','Ừ'=>'U','Ứ'=>'U','Ự'=>'U','Ử'=>'U','Ữ'=>'U',
            'ỳ'=>'y','ý'=>'y','ỵ'=>'y','ỷ'=>'y','ỹ'=>'y',
            'Ỳ'=>'Y','Ý'=>'Y','Ỵ'=>'Y','Ỷ'=>'Y','Ỹ'=>'Y',
            'đ'=>'d','Đ'=>'D'
        ];
        $ascii = strtr($name, $map);
        $ascii = preg_replace('/\s+/', ' ', $ascii);
        return strtoupper(trim($ascii));
    }

    // Danh sách thẻ / tài khoản ngân hàng Sandbox hợp lệ
    private function getSandboxBankCards() {
        return [
            '9704366812345678' => [
                'bank'       => 'Vietcombank',
                'holder'     => 'NGUYEN VAN AN',
                'issue_date' => '05/23',
                'balance'    => 50000000,
                'status'     => 'ACTIVE'
            ],
            '9704078899001122' => [
                'bank'       => 'Techcombank',
                'holder'     => 'TRAN THI BINH',
                'issue_date' => '11/24',
                'balance'    => 30000000,
                'status'     => 'ACTIVE'
            ],
            '9704229200112233' => [
                'bank'       => 'MB Bank',
                'holder'     => 'LE HOANG CUONG',
                'issue_date' => '08/22',
                'balance'    => 25000000,
                'status'     => 'ACTIVE'
            ],
            '9704180044556677' => [
                'bank'       => 'BIDV',
                'holder'     => 'PHAM MINH DUNG',
                'issue_date' => '03/21',
                'balance'    => 15000000,
                'status'     => 'LOCKED'
            ],
            '9704161122334455' => [
                'bank'       => 'ACB',
                'holder'     => 'VO THU HA',
                'issue_date' => '09/25',
                'balance'    => 200000,
                'status'     => 'ACTIVE'
            ]
        ];
    }

    // Danh sách ví MoMo Sandbox hợp lệ
    private function getSandboxMomoWallets() {
        return [
            '0909123456' => [
                'holder'  => 'NGUYEN VAN AN',
                'otp'     => '123456',
                'balance' => 50000000,
                'status'  => 'ACTIVE'
            ],
            '0918222333' => [
                'holder'  => 'TRAN THI BINH',
                'otp'     => '123456',
                'balance' => 15000,
                'status'  => 'ACTIVE'
            ],
            '0933444555' => [
                'holder'  => 'LE HOANG CUONG',
                'otp'     => '123456',
                'balance' => 10000000,
                'status'  => 'LOCKED'
            ]
        ];
    }

    // 1. Hiển thị trang thanh toán: GET /checkout
    public function index() {
        $cartItems = $_SESSION['cart'] ?? [];
        if (empty($cartItems)) {
            header('Location: /DOANBe1/cart');
            exit;
        }

        $subtotal = 0;
        $hasRent  = false;
        foreach ($cartItems as $item) {
            $subtotal += ((float)$item['price'] * (int)$item['quantity']);
            if (($item['type'] ?? 'buy') === 'rent') {
                $hasRent = true;
            }
        }

        $appliedVoucher = null;
        $discountAmount = 0;
        $voucherNotice  = '';

        if (!empty($_SESSION['applied_voucher']['code'])) {
            $check = $this->voucherModel->validateAndCalculate($_SESSION['applied_voucher']['code'], $subtotal);
            if ($check['valid']) {
                $appliedVoucher = [
                    'id'              => $check['id'],
                    'code'            => $check['code'],
                    'discount_amount' => $check['discount_amount']
                ];
                $discountAmount = (float)$check['discount_amount'];
                $_SESSION['applied_voucher'] = $appliedVoucher;
            } else {
                unset($_SESSION['applied_voucher']);
                $voucherNotice = 'Mã giảm giá trước đó không còn hợp lệ: ' . $check['message'];
            }
        }

        $totalPrice = max(0, $subtotal - $discountAmount);
        $oldInput   = $_SESSION['checkout_old'] ?? [];
        unset($_SESSION['checkout_old']);

        $this->view('checkout/index', [
            'pageTitle'      => 'Thanh toán & Xác nhận đơn hàng',
            'user'           => Auth::user(),
            'cartItems'      => $cartItems,
            'subtotal'       => $subtotal,
            'discountAmount' => $discountAmount,
            'appliedVoucher' => $appliedVoucher,
            'voucherNotice'  => $voucherNotice,
            'totalPrice'     => $totalPrice,
            'hasRent'        => $hasRent,
            'oldInput'       => $oldInput
        ]);
    }

    // 2. Xử lý tạo đơn hàng: POST /checkout/process
    public function process() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /DOANBe1/checkout');
            exit;
        }

        $cartItems = $_SESSION['cart'] ?? [];
        if (empty($cartItems)) {
            header('Location: /DOANBe1/cart');
            exit;
        }

        $user          = Auth::user();
        $receiverName  = trim($_POST['receiver_name'] ?? ($user['name'] ?? ''));
        $receiverPhone = trim($_POST['receiver_phone'] ?? '');
        $address       = trim($_POST['shipping_address'] ?? '');
        $note          = trim($_POST['note'] ?? '');
        $paymentMethod = trim($_POST['payment_method'] ?? 'COD - Thanh toán khi nhận hàng');

        $allowedPayments = [
            'COD - Thanh toán khi nhận hàng',
            'Chuyển khoản ngân hàng',
            'Ví điện tử MoMo / VNPay'
        ];
        if (!in_array($paymentMethod, $allowedPayments, true)) {
            $paymentMethod = 'COD - Thanh toán khi nhận hàng';
        }

        $_SESSION['checkout_old'] = [
            'receiver_name'    => $receiverName,
            'receiver_phone'   => $receiverPhone,
            'shipping_address' => $address,
            'note'             => $note,
            'payment_method'   => $paymentMethod
        ];

        if ($receiverName === '' || $receiverPhone === '' || $address === '') {
            $_SESSION['checkout_error'] = 'Vui lòng nhập đầy đủ họ tên, số điện thoại và địa chỉ giao/lắp đặt thiết bị!';
            header('Location: /DOANBe1/checkout');
            exit;
        }

        if (!preg_match('/^[0-9\+\-\s]{8,15}$/', $receiverPhone)) {
            $_SESSION['checkout_error'] = 'Số điện thoại liên hệ không hợp lệ!';
            header('Location: /DOANBe1/checkout');
            exit;
        }

        $subtotal = 0;
        $hasBuy   = false;
        $hasRent  = false;
        foreach ($cartItems as $item) {
            $subtotal += ((float)$item['price'] * (int)$item['quantity']);
            if (($item['type'] ?? 'buy') === 'rent') {
                $hasRent = true;
            } else {
                $hasBuy = true;
            }
        }
        $orderType = $hasRent ? 'rent' : 'buy';

        $voucherId      = 0;
        $voucherCode    = '';
        $discountAmount = 0;

        if (!empty($_SESSION['applied_voucher']['code'])) {
            $check = $this->voucherModel->validateAndCalculate($_SESSION['applied_voucher']['code'], $subtotal);
            if ($check['valid']) {
                $voucherId      = (int)$check['id'];
                $voucherCode    = $check['code'];
                $discountAmount = (float)$check['discount_amount'];
            } else {
                unset($_SESSION['applied_voucher']);
                $_SESSION['checkout_error'] = 'Mã ưu đãi không còn hợp lệ: ' . $check['message'];
                header('Location: /DOANBe1/checkout');
                exit;
            }
        }

        $totalPrice = max(0, $subtotal - $discountAmount);

        $fullShippingInfo = "Người nhận: {$receiverName} | SĐT: {$receiverPhone} | Đ/C: {$address}";
        if ($voucherCode !== '' && $discountAmount > 0) {
            $fullShippingInfo .= " | Voucher: {$voucherCode} (-" . number_format($discountAmount) . " đ)";
        }
        if ($hasBuy && $hasRent) {
            $fullShippingInfo .= " | Đơn kết hợp Mua & Thuê";
        }
        if ($note !== '') {
            $fullShippingInfo .= " (Ghi chú: {$note})";
        }

        $result = $this->orderModel->createOrder(
            $user['id'],
            $orderType,
            $fullShippingInfo,
            $paymentMethod,
            $cartItems,
            $totalPrice,
            $voucherId
        );

        if (is_array($result) && !empty($result['success'])) {
            $orderId = (int)$result['order_id'];
            unset($_SESSION['cart'], $_SESSION['applied_voucher'], $_SESSION['checkout_old']);

            // Nếu thanh toán online (Ngân hàng / MoMo) -> mở cổng thanh toán đối soát
            if ($paymentMethod !== 'COD - Thanh toán khi nhận hàng') {
                header("Location: /DOANBe1/checkout/gateway/{$orderId}");
                exit;
            }

            $this->notificationModel->createNotification(
                $user['id'],
                'Đặt hàng thành công #' . $orderId,
                'Đơn hàng #' . $orderId . ' trị giá ' . number_format($totalPrice) . ' VNĐ (COD) đã được tiếp nhận.',
                '/DOANBe1/order/detail/' . $orderId
            );

            header("Location: /DOANBe1/checkout/success/{$orderId}");
            exit;
        }

        $_SESSION['checkout_error'] = is_array($result) && !empty($result['message'])
            ? $result['message']
            : 'Có lỗi xảy ra trong quá trình tạo đơn hàng. Vui lòng thử lại!';
        header('Location: /DOANBe1/checkout');
        exit;
    }

    // 3. Cổng thanh toán Ngân hàng & MoMo yêu cầu đối soát thẻ/ví: GET /checkout/gateway/ID
    public function gateway($orderId = null) {
        $orderId = (int)$orderId;
        if ($orderId <= 0) {
            header('Location: /DOANBe1/order/history');
            exit;
        }

        $user  = Auth::user();
        $order = $this->orderModel->getOrderById($orderId);

        if (!$order || (int)$order['user_id'] !== (int)$user['id']) {
            header('Location: /DOANBe1/order/history');
            exit;
        }

        if (in_array($order['status'], ['approved', 'shipping', 'completed', 'cancelled'], true)) {
            header("Location: /DOANBe1/checkout/success/{$orderId}");
            exit;
        }

        $isMomo    = stripos($order['payment_method'] ?? '', 'MoMo') !== false;
        $simResult = $_SESSION['payment_sim_result'] ?? null;
        $oldInput  = $_SESSION['gateway_old_input'] ?? [];
        unset($_SESSION['payment_sim_result'], $_SESSION['gateway_old_input']);

        $this->view('checkout/gateway', [
            'pageTitle'      => ($isMomo ? 'Thanh toán Ví MoMo' : 'Thanh toán Thẻ / Chuyển khoản Ngân hàng') . ' - Đơn #' . $orderId,
            'order'          => $order,
            'user'           => $user,
            'isMomo'         => $isMomo,
            'simResult'      => $simResult,
            'oldInput'       => $oldInput,
            'sandboxCards'   => $this->getSandboxBankCards(),
            'sandboxWallets' => $this->getSandboxMomoWallets()
        ]);
    }

    // 4. Kiểm tra chặt chẽ dữ liệu thẻ/tài khoản (số thẻ, họ tên, ngày phát hành) & ví MoMo: POST /checkout/simulatePayment
    public function simulatePayment() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /DOANBe1/order/history');
            exit;
        }

        $user    = Auth::user();
        $orderId = (int)($_POST['order_id'] ?? 0);
        $action  = trim($_POST['action'] ?? 'submit');

        $order = $this->orderModel->getOrderById($orderId);
        if (!$order || (int)$order['user_id'] !== (int)$user['id']) {
            header('Location: /DOANBe1/order/history');
            exit;
        }

        $total    = (float)($order['total_price'] ?? 0);
        $isMomo   = stripos($order['payment_method'] ?? '', 'MoMo') !== false;
        $txSuffix = date('ymd') . rand(1000, 9999);

        // Khách chủ động đổi sang COD
        if ($action === 'switch_cod') {
            $this->orderModel->updatePaymentResult($orderId, 'pending', 'COD - Thanh toán khi nhận hàng (Chuyển từ Online)');
            header("Location: /DOANBe1/checkout/success/{$orderId}");
            exit;
        }

        // Khách hủy giao dịch trên cổng thanh toán
        if ($action === 'cancel_tx') {
            $txId  = ($isMomo ? 'MOMO' : 'FT') . $txSuffix;
            $label = ($isMomo ? 'Ví điện tử MoMo' : 'Thanh toán Ngân hàng') . " (Người dùng hủy giao dịch - Mã GD: {$txId})";
            $this->orderModel->updatePaymentResult($orderId, 'pending', $label);

            $_SESSION['payment_sim_result'] = [
                'type'   => 'err',
                'tx_id'  => $txId,
                'title'  => 'Giao dịch đã bị hủy bởi người dùng',
                'detail' => "Đơn hàng #{$orderId} chưa được thanh toán. Vui lòng nhập đúng thông tin thẻ/ví để thanh toán hoặc đổi sang COD."
            ];
            header("Location: /DOANBe1/checkout/gateway/{$orderId}");
            exit;
        }

        // ============================================================
        // LUỒNG 1: ĐỐI SOÁT DỮ LIỆU VÍ ĐIỆN TỬ MOMO
        // ============================================================
        if ($isMomo) {
            $momoPhone  = preg_replace('/\s+/', '', trim($_POST['momo_phone'] ?? ''));
            $momoHolder = trim($_POST['momo_holder'] ?? '');
            $momoOtp    = trim($_POST['momo_otp'] ?? '');
            $momoNote   = trim($_POST['momo_note'] ?? ('THANHTOAN DH' . $orderId));
            $momoTxId   = 'MOMO' . $txSuffix;

            $_SESSION['gateway_old_input'] = [
                'momo_phone'  => $momoPhone,
                'momo_holder' => $momoHolder,
                'momo_otp'    => $momoOtp,
                'momo_note'   => $momoNote
            ];

            if (!preg_match('/^0[0-9]{9}$/', $momoPhone)) {
                $_SESSION['payment_sim_result'] = [
                    'type'   => 'err',
                    'tx_id'  => $momoTxId,
                    'title'  => 'Số điện thoại ví MoMo không đúng định dạng',
                    'detail' => 'Số điện thoại ví phải gồm đúng 10 chữ số và bắt đầu bằng số 0.'
                ];
                header("Location: /DOANBe1/checkout/gateway/{$orderId}");
                exit;
            }

            $wallets = $this->getSandboxMomoWallets();
            if (!isset($wallets[$momoPhone])) {
                $_SESSION['payment_sim_result'] = [
                    'type'   => 'err',
                    'tx_id'  => $momoTxId,
                    'title'  => 'Số điện thoại chưa đăng ký Ví MoMo',
                    'detail' => "Không tìm thấy tài khoản Ví MoMo gắn với số {$momoPhone} trên hệ thống."
                ];
                header("Location: /DOANBe1/checkout/gateway/{$orderId}");
                exit;
            }

            $wallet = $wallets[$momoPhone];
            if ($this->normalizeHolderName($momoHolder) !== $wallet['holder']) {
                $_SESSION['payment_sim_result'] = [
                    'type'   => 'err',
                    'tx_id'  => $momoTxId,
                    'title'  => 'Họ và tên chủ ví không khớp với SĐT đăng ký',
                    'detail' => 'Họ và tên chủ ví bạn nhập không trùng khớp với thông tin định danh trên Ví MoMo.'
                ];
                header("Location: /DOANBe1/checkout/gateway/{$orderId}");
                exit;
            }

            if ($wallet['status'] !== 'ACTIVE') {
                $_SESSION['payment_sim_result'] = [
                    'type'   => 'err',
                    'tx_id'  => $momoTxId,
                    'title'  => 'Tài khoản Ví MoMo đang tạm khóa',
                    'detail' => "Ví MoMo {$momoPhone} hiện đang bị hạn chế giao dịch trực tuyến."
                ];
                header("Location: /DOANBe1/checkout/gateway/{$orderId}");
                exit;
            }

            if ($momoOtp !== $wallet['otp']) {
                $_SESSION['payment_sim_result'] = [
                    'type'   => 'err',
                    'tx_id'  => $momoTxId,
                    'title'  => 'Mã xác thực OTP không chính xác',
                    'detail' => 'Mã OTP gồm 6 chữ số bạn nhập không đúng. Giao dịch bị từ chối.'
                ];
                header("Location: /DOANBe1/checkout/gateway/{$orderId}");
                exit;
            }

            if ((float)$wallet['balance'] < $total) {
                $shortage = $total - (float)$wallet['balance'];
                $label    = "Ví MoMo (Thất bại - Không đủ số dư - SĐT: {$momoPhone} - Mã GD: {$momoTxId})";
                $this->orderModel->updatePaymentResult($orderId, 'pending', $label);

                $_SESSION['payment_sim_result'] = [
                    'type'   => 'err',
                    'tx_id'  => $momoTxId,
                    'title'  => 'Số dư ví MoMo không đủ để thanh toán',
                    'detail' => 'Số dư thực tế của ví ' . $momoPhone . ' là ' . number_format($wallet['balance']) . ' VNĐ, còn thiếu ' . number_format($shortage) . ' VNĐ.'
                ];
                header("Location: /DOANBe1/checkout/gateway/{$orderId}");
                exit;
            }

            $label = "Ví MoMo (Đã TT " . number_format($total) . "đ - Chủ ví: {$wallet['holder']} - SĐT: {$momoPhone} - Mã GD: {$momoTxId})";
            $this->orderModel->updatePaymentResult($orderId, 'approved', $label);
            unset($_SESSION['gateway_old_input']);

            $this->notificationModel->createNotification(
                $user['id'],
                "Thanh toán MoMo thành công đơn #{$orderId}",
                "Ví MoMo {$momoPhone} ({$wallet['holder']}) đã thanh toán " . number_format($total) . " VNĐ (Mã GD: {$momoTxId}). Đơn hàng đã được duyệt.",
                "/DOANBe1/order/detail/{$orderId}"
            );

            header("Location: /DOANBe1/checkout/success/{$orderId}");
            exit;
        }

        // ============================================================
        // LUỒNG 2: ĐỐI SOÁT THẺ / TÀI KHOẢN NGÂN HÀNG
        // ============================================================
        $senderBank     = trim($_POST['sender_bank'] ?? '');
        $cardNumber     = preg_replace('/\s+/', '', trim($_POST['card_number'] ?? ''));
        $cardHolder     = trim($_POST['card_holder'] ?? '');
        $issueDate      = trim($_POST['issue_date'] ?? '');
        $transferAmount = (float)str_replace([',', '.', ' '], '', trim($_POST['transfer_amount'] ?? '0'));
        $transferMemo   = trim($_POST['transfer_memo'] ?? '');
        $bankTxId       = 'FT' . $txSuffix;
        $expectedMemo   = 'THANHTOAN DH' . $orderId;

        $_SESSION['gateway_old_input'] = [
            'sender_bank'     => $senderBank,
            'card_number'     => $cardNumber,
            'card_holder'     => $cardHolder,
            'issue_date'      => $issueDate,
            'transfer_amount' => $transferAmount,
            'transfer_memo'   => $transferMemo
        ];

        // 1. Kiểm tra nhập đủ các trường bắt buộc
        if ($senderBank === '' || $cardNumber === '' || $cardHolder === '' || $issueDate === '') {
            $_SESSION['payment_sim_result'] = [
                'type'   => 'err',
                'tx_id'  => $bankTxId,
                'title'  => 'Vui lòng nhập đầy đủ thông tin thẻ / tài khoản',
                'detail' => 'Ngân hàng, Số thẻ/STK, Họ tên chủ thẻ và Ngày phát hành thẻ (MM/YY) đều bắt buộc.'
            ];
            header("Location: /DOANBe1/checkout/gateway/{$orderId}");
            exit;
        }

        // 2. Kiểm tra định dạng số thẻ / số tài khoản (8-19 chữ số)
        if (!preg_match('/^[0-9]{8,19}$/', $cardNumber)) {
            $_SESSION['payment_sim_result'] = [
                'type'   => 'err',
                'tx_id'  => $bankTxId,
                'title'  => 'Số thẻ / Số tài khoản không hợp lệ',
                'detail' => 'Số thẻ / số tài khoản chỉ được chứa từ 8 đến 19 chữ số (không nhập chữ cái hoặc ký tự đặc biệt).'
            ];
            header("Location: /DOANBe1/checkout/gateway/{$orderId}");
            exit;
        }

        // 3. Kiểm tra định dạng họ và tên chủ thẻ
        $normalizedHolder = $this->normalizeHolderName($cardHolder);
        if (!preg_match('/^[A-Z]{2,}(\s+[A-Z]{1,})+$/', $normalizedHolder)) {
            $_SESSION['payment_sim_result'] = [
                'type'   => 'err',
                'tx_id'  => $bankTxId,
                'title'  => 'Họ và tên chủ thẻ không hợp lệ',
                'detail' => 'Vui lòng nhập đầy đủ Họ và Tên in trên thẻ (ít nhất 2 từ, không chứa chữ số hay ký tự lạ).'
            ];
            header("Location: /DOANBe1/checkout/gateway/{$orderId}");
            exit;
        }

        // 4. Kiểm tra định dạng & tính hợp lệ của Ngày phát hành thẻ (MM/YY)
        if (!preg_match('/^(0[1-9]|1[0-2])\/([0-9]{2})$/', $issueDate, $m)) {
            $_SESSION['payment_sim_result'] = [
                'type'   => 'err',
                'tx_id'  => $bankTxId,
                'title'  => 'Ngày phát hành thẻ sai định dạng',
                'detail' => 'Ngày phát hành thẻ phải nhập theo định dạng MM/YY (ví dụ: 05/23).'
            ];
            header("Location: /DOANBe1/checkout/gateway/{$orderId}");
            exit;
        }

        $issueMonth = (int)$m[1];
        $issueYear  = 2000 + (int)$m[2];
        $curYear    = (int)date('Y');
        $curMonth   = (int)date('m');
        if ($issueYear > $curYear || ($issueYear === $curYear && $issueMonth > $curMonth)) {
            $_SESSION['payment_sim_result'] = [
                'type'   => 'err',
                'tx_id'  => $bankTxId,
                'title'  => 'Ngày phát hành thẻ không hợp lệ',
                'detail' => "Ngày phát hành {$issueDate} không thể lớn hơn tháng/năm hiện tại (" . date('m/y') . ")."
            ];
            header("Location: /DOANBe1/checkout/gateway/{$orderId}");
            exit;
        }

        // 5. Đối soát với cơ sở dữ liệu thẻ/tài khoản ngân hàng Sandbox
        $cards = $this->getSandboxBankCards();
        if (!isset($cards[$cardNumber])) {
            $_SESSION['payment_sim_result'] = [
                'type'   => 'err',
                'tx_id'  => $bankTxId,
                'title'  => 'Số thẻ / Số tài khoản không tồn tại',
                'detail' => "Không tìm thấy số thẻ/tài khoản {$cardNumber} trên hệ thống ngân hàng. Vui lòng kiểm tra lại."
            ];
            header("Location: /DOANBe1/checkout/gateway/{$orderId}");
            exit;
        }

        $card = $cards[$cardNumber];

        if ($card['bank'] !== $senderBank) {
            $_SESSION['payment_sim_result'] = [
                'type'   => 'err',
                'tx_id'  => $bankTxId,
                'title'  => 'Số thẻ không thuộc ngân hàng đã chọn',
                'detail' => "Số thẻ {$cardNumber} không thuộc ngân hàng {$senderBank}. Vui lòng chọn đúng ngân hàng phát hành thẻ."
            ];
            header("Location: /DOANBe1/checkout/gateway/{$orderId}");
            exit;
        }

        if ($normalizedHolder !== $card['holder']) {
            $_SESSION['payment_sim_result'] = [
                'type'   => 'err',
                'tx_id'  => $bankTxId,
                'title'  => 'Họ và tên chủ thẻ không trùng khớp',
                'detail' => 'Họ và tên bạn nhập không khớp với tên chủ thẻ/tài khoản đã đăng ký tại ngân hàng.'
            ];
            header("Location: /DOANBe1/checkout/gateway/{$orderId}");
            exit;
        }

        if ($issueDate !== $card['issue_date']) {
            $_SESSION['payment_sim_result'] = [
                'type'   => 'err',
                'tx_id'  => $bankTxId,
                'title'  => 'Ngày phát hành thẻ không chính xác',
                'detail' => "Ngày phát hành ({$issueDate}) không khớp với thông tin in trên thẻ ngân hàng."
            ];
            header("Location: /DOANBe1/checkout/gateway/{$orderId}");
            exit;
        }

        if ($card['status'] !== 'ACTIVE') {
            $_SESSION['payment_sim_result'] = [
                'type'   => 'err',
                'tx_id'  => $bankTxId,
                'title'  => 'Thẻ / Tài khoản đang bị khóa giao dịch',
                'detail' => "Thẻ {$cardNumber} ({$card['bank']}) hiện đang tạm khóa chức năng thanh toán trực tuyến."
            ];
            header("Location: /DOANBe1/checkout/gateway/{$orderId}");
            exit;
        }

        // 6. Kiểm tra số tiền & số dư thẻ/tài khoản
        if ($transferAmount <= 0) {
            $_SESSION['payment_sim_result'] = [
                'type'   => 'err',
                'tx_id'  => $bankTxId,
                'title'  => 'Số tiền thanh toán không hợp lệ',
                'detail' => 'Vui lòng nhập số tiền thanh toán lớn hơn 0 VNĐ.'
            ];
            header("Location: /DOANBe1/checkout/gateway/{$orderId}");
            exit;
        }

        if ($transferAmount > (float)$card['balance']) {
            $_SESSION['payment_sim_result'] = [
                'type'   => 'err',
                'tx_id'  => $bankTxId,
                'title'  => 'Số dư thẻ / tài khoản không đủ',
                'detail' => 'Số dư khả dụng của thẻ chỉ còn ' . number_format($card['balance']) . ' VNĐ, không đủ để thanh toán ' . number_format($transferAmount) . ' VNĐ.'
            ];
            header("Location: /DOANBe1/checkout/gateway/{$orderId}");
            exit;
        }

        if ($transferAmount < $total) {
            $shortage = $total - $transferAmount;
            $label    = "CK {$senderBank} (Thiếu " . number_format($shortage) . "đ - Thực nhận: " . number_format($transferAmount) . "đ - Mã GD: {$bankTxId})";
            $this->orderModel->updatePaymentResult($orderId, 'pending', $label);

            $_SESSION['payment_sim_result'] = [
                'type'   => 'warn',
                'tx_id'  => $bankTxId,
                'title'  => 'Số tiền chuyển chưa đủ giá trị đơn hàng',
                'detail' => 'Hệ thống ghi nhận bạn chuyển ' . number_format($transferAmount) . ' VNĐ, còn thiếu ' . number_format($shortage) . ' VNĐ so với tổng đơn (' . number_format($total) . ' VNĐ).'
            ];
            header("Location: /DOANBe1/checkout/gateway/{$orderId}");
            exit;
        }

        // 7. Kiểm tra nội dung chuyển khoản
        if (stripos($transferMemo, $expectedMemo) === false) {
            $safeMemo = $transferMemo !== '' ? $transferMemo : '(Trống)';
            $label    = "CK {$senderBank} (Chờ đối soát - Sai nội dung: \"{$safeMemo}\" - Mã GD: {$bankTxId})";
            $this->orderModel->updatePaymentResult($orderId, 'pending', $label);

            $_SESSION['payment_sim_result'] = [
                'type'   => 'warn',
                'tx_id'  => $bankTxId,
                'title'  => 'Nội dung chuyển khoản không khớp cú pháp tự động',
                'detail' => "Bạn nhập nội dung \"{$safeMemo}\" thay vì \"{$expectedMemo}\". Giao dịch đang chờ Admin đối soát thủ công."
            ];
            header("Location: /DOANBe1/checkout/gateway/{$orderId}");
            exit;
        }

        // 8. Tất cả thông tin chính xác -> Thanh toán thành công & duyệt đơn
        $maskedCard = str_repeat('*', max(0, strlen($cardNumber) - 4)) . substr($cardNumber, -4);
        $label      = "Thẻ/CK {$senderBank} (Đã TT " . number_format($transferAmount) . "đ - Chủ thẻ: {$card['holder']} - Số thẻ: {$maskedCard} - Phát hành: {$issueDate} - Mã GD: {$bankTxId})";
        $this->orderModel->updatePaymentResult($orderId, 'approved', $label);
        unset($_SESSION['gateway_old_input']);

        $this->notificationModel->createNotification(
            $user['id'],
            "Thanh toán thành công đơn #{$orderId}",
            "Đã thanh toán " . number_format($transferAmount) . " VNĐ qua {$senderBank} (Chủ thẻ: {$card['holder']}, Mã GD: {$bankTxId}). Đơn hàng đã được duyệt.",
            "/DOANBe1/order/detail/{$orderId}"
        );

        header("Location: /DOANBe1/checkout/success/{$orderId}");
        exit;
    }

    // 5. Trang thông báo kết quả đặt hàng: GET /checkout/success/ID
    public function success($orderId = null) {
        $orderId = (int)$orderId;
        if ($orderId <= 0) {
            header('Location: /DOANBe1/order/history');
            exit;
        }

        $user  = Auth::user();
        $order = $this->orderModel->getOrderById($orderId);

        if (!$order || (int)$order['user_id'] !== (int)$user['id']) {
            header('Location: /DOANBe1/order/history');
            exit;
        }

        $this->view('checkout/success', [
            'pageTitle' => 'Kết quả đơn hàng #' . $orderId,
            'order'     => $order
        ]);
    }
}