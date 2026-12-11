<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../Helpers/Auth.php';

class SupportController extends Controller {
    private $supportModel;

    public function __construct() {
        $this->supportModel = $this->model('SupportModel');
    }

    // Trang gửi yêu cầu hỗ trợ & xem phản hồi: GET/POST /support
    public function index() {
        $user       = Auth::user();
        $successMsg = '';
        $errorMsg   = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name    = trim($_POST['customer_name'] ?? '');
            $email   = trim($_POST['customer_email'] ?? '');
            $phone   = trim($_POST['customer_phone'] ?? '');
            $subject = trim($_POST['subject'] ?? '');
            $message = trim($_POST['message'] ?? '');

            if (empty($name) || empty($email) || empty($subject) || empty($message)) {
                $errorMsg = 'Vui lòng nhập đầy đủ họ tên, email, chủ đề và nội dung cần hỗ trợ!';
            } else {
                $this->supportModel->createTicket([
                    'user_id'        => $user['id'] ?? null,
                    'customer_name'  => $name,
                    'customer_email' => $email,
                    'customer_phone' => $phone,
                    'subject'        => $subject,
                    'message'        => $message
                ]);
                $successMsg = 'Yêu cầu hỗ trợ của bạn đã được gửi thành công! Bộ phận kỹ thuật ChoThueThietBi sẽ phản hồi sớm nhất.';
            }
        }

        $myTickets = $user ? $this->supportModel->getTicketsByUser($user['id']) : [];

        $this->view('support/index', [
            'pageTitle'  => 'Trung tâm Hỗ trợ khách hàng & Kỹ thuật',
            'user'       => $user,
            'myTickets'  => $myTickets,
            'successMsg' => $successMsg,
            'errorMsg'   => $errorMsg
        ]);
    }
}