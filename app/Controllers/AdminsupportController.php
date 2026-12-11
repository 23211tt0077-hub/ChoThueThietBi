<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../Helpers/Auth.php';

class AdminsupportController extends Controller {
    private $supportModel;
    private $notificationModel;

    public function __construct() {
        Auth::requireAdmin();
        $this->supportModel      = $this->model('SupportModel');
        $this->notificationModel = $this->model('NotificationModel');
    }

    public function index() {
        $keyword     = trim($_GET['keyword'] ?? '');
        $status      = trim($_GET['status'] ?? '');
        $limit       = 10;
        $currentPage = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

        $totalRecords = $this->supportModel->countTicketsAdmin($keyword, $status);
        $totalPages   = max(1, (int)ceil($totalRecords / $limit));

        if ($currentPage > $totalPages) {
            $currentPage = $totalPages;
        }

        $offset  = ($currentPage - 1) * $limit;
        $tickets = $this->supportModel->getAllTicketsAdmin($keyword, $status, $limit, $offset);

        $this->view('admin/supports/index', [
            'pageTitle'      => 'Quản lý yêu cầu hỗ trợ khách hàng',
            'tickets'        => $tickets,
            'currentKeyword' => $keyword,
            'currentStatus'  => $status,
            'currentPage'    => $currentPage,
            'totalPages'     => $totalPages,
            'totalRecords'   => $totalRecords
        ]);
    }

    public function reply() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ticketId = (int)($_POST['ticket_id'] ?? 0);
            $reply    = trim($_POST['admin_reply'] ?? '');

            if ($ticketId > 0 && !empty($reply)) {
                $ticket = $this->supportModel->getTicketById($ticketId);
                $this->supportModel->replyTicket($ticketId, $reply);

                // Gửi thông báo tự động cho khách hàng nếu có tài khoản
                if ($ticket && !empty($ticket['user_id'])) {
                    $this->notificationModel->createNotification(
                        $ticket['user_id'],
                        'Phản hồi yêu cầu hỗ trợ #' . $ticketId,
                        "Kỹ thuật viên ChoThueThietBi đã trả lời yêu cầu \"{$ticket['subject']}\".",
                        '/DOANBe1/support'
                    );
                }

                header('Location: /DOANBe1/adminsupport?msg=replied');
                exit;
            }
        }
        header('Location: /DOANBe1/adminsupport');
        exit;
    }

    public function delete($id = null) {
        if ($id) {
            $this->supportModel->deleteTicket($id);
        }
        header('Location: /DOANBe1/adminsupport?msg=deleted');
        exit;
    }
}