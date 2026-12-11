<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../Helpers/Auth.php';

class ServiceController extends Controller {
    private $serviceModel;
    private $supportModel;
    private $notificationModel;

    public function __construct() {
        $this->serviceModel      = $this->model('ServicePackageModel');
        $this->supportModel      = $this->model('SupportModel');
        $this->notificationModel = $this->model('NotificationModel');
    }

    // Xem danh sách gói dịch vụ: GET /service
    public function index() {
        $packages = $this->serviceModel->getActivePackages();

        $this->view('services/index', [
            'pageTitle' => 'Gói dịch vụ cho thuê thiết bị trọn gói',
            'packages'  => $packages
        ]);
    }

    // Xem chi tiết & gửi yêu cầu đặt gói dịch vụ: GET/POST /service/detail/ID
    public function detail($id = null) {
        $id = (int)$id;
        if ($id <= 0) {
            header('Location: /DOANBe1/service');
            exit;
        }

        $package = $this->serviceModel->getPackageById($id);
        if (!$package || (int)($package['status'] ?? 0) !== 1) {
            header('Location: /DOANBe1/service');
            exit;
        }

        $currentUser = Auth::user();
        $errorMsg    = '';
        $successMsg  = $_SESSION['service_booking_success'] ?? '';
        unset($_SESSION['service_booking_success']);

        $formInput = [
            'customer_name'  => $currentUser['name'] ?? '',
            'customer_email' => $currentUser['email'] ?? '',
            'customer_phone' => $currentUser['phone'] ?? '',
            'duration_qty'   => 1,
            'event_note'     => ''
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $customerName  = trim($_POST['customer_name'] ?? '');
            $customerEmail = trim($_POST['customer_email'] ?? '');
            $customerPhone = trim($_POST['customer_phone'] ?? '');
            $durationQty   = max(1, (int)($_POST['duration_qty'] ?? 1));
            $eventNote     = trim($_POST['event_note'] ?? '');

            $formInput = [
                'customer_name'  => $customerName,
                'customer_email' => $customerEmail,
                'customer_phone' => $customerPhone,
                'duration_qty'   => $durationQty,
                'event_note'     => $eventNote
            ];

            if ($customerName === '' || $customerPhone === '') {
                $errorMsg = 'Vui lòng nhập đầy đủ họ tên và số điện thoại liên hệ!';
            } elseif ($customerEmail !== '' && !filter_var($customerEmail, FILTER_VALIDATE_EMAIL)) {
                $errorMsg = 'Địa chỉ email không đúng định dạng!';
            } elseif ($eventNote === '') {
                $errorMsg = 'Vui lòng nhập thời gian và địa điểm dự kiến tổ chức!';
            } else {
                $unit          = $package['duration_unit'] ?? 'ngày';
                $unitPrice     = (float)($package['price'] ?? 0);
                $estimatedCost = $unitPrice * $durationQty;

                $subject = "[Đặt gói dịch vụ #{$package['id']}] {$package['name']}";
                $message = "YÊU CẦU THUÊ GÓI DỊCH VỤ TRỌN GÓI\n"
                         . "- Gói đăng ký: {$package['name']} (#{$package['id']})\n"
                         . "- Đơn giá: " . number_format($unitPrice) . " VNĐ / {$unit}\n"
                         . "- Thời lượng thuê: {$durationQty} {$unit}\n"
                         . "- Chi phí tạm tính: " . number_format($estimatedCost) . " VNĐ\n"
                         . "- Thời gian & Địa điểm tổ chức: {$eventNote}";

                $this->supportModel->createTicket([
                    'user_id'        => $currentUser['id'] ?? null,
                    'customer_name'  => $customerName,
                    'customer_email' => $customerEmail !== '' ? $customerEmail : 'khach-dat-goi@chothuethietbi.vn',
                    'customer_phone' => $customerPhone,
                    'subject'        => $subject,
                    'message'        => $message
                ]);

                if (!empty($currentUser['id'])) {
                    $this->notificationModel->createNotification(
                        $currentUser['id'],
                        'Đã tiếp nhận yêu cầu đặt gói dịch vụ',
                        "Yêu cầu thuê \"{$package['name']}\" ({$durationQty} {$unit}) đã được chuyển tới bộ phận kỹ thuật.",
                        '/DOANBe1/support'
                    );
                }

                $_SESSION['service_booking_success'] = "Đã tiếp nhận yêu cầu đặt gói \"{$package['name']}\" ({$durationQty} {$unit} — tạm tính " . number_format($estimatedCost) . " VNĐ)! Bộ phận kỹ thuật ChoThueThietBi sẽ liên hệ số {$customerPhone} trong 15 phút.";
                header("Location: /DOANBe1/service/detail/{$id}");
                exit;
            }
        }

        $this->view('services/detail', [
            'pageTitle'   => $package['name'],
            'package'     => $package,
            'currentUser' => $currentUser,
            'formInput'   => $formInput,
            'successMsg'  => $successMsg,
            'errorMsg'    => $errorMsg
        ]);
    }
}