<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../Helpers/Auth.php';

class NotificationController extends Controller {
    private $notificationModel;

    public function __construct() {
        Auth::requireLogin();
        $this->notificationModel = $this->model('NotificationModel');
    }

    // 1. Danh sách thông báo có phân trang (5 thông báo / trang): GET /notification
    public function index() {
        $user   = Auth::user();
        $userId = (int)$user['id'];

        $limit       = 5;
        $currentPage = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

        $totalRecords = $this->notificationModel->countNotificationsByUser($userId);
        $totalPages   = max(1, (int)ceil($totalRecords / $limit));

        if ($currentPage > $totalPages) {
            $currentPage = $totalPages;
        }

        $offset        = ($currentPage - 1) * $limit;
        $notifications = $this->notificationModel->getNotificationsByUser($userId, $limit, $offset);
        $unreadCount   = $this->notificationModel->getUnreadCount($userId);

        $viewPath = file_exists(__DIR__ . '/../Views/notification/index.php')
            ? 'notification/index'
            : 'notifications/index';

        $this->view($viewPath, [
            'pageTitle'     => 'Thông báo của bạn',
            'notifications' => $notifications,
            'unreadCount'   => $unreadCount,
            'currentPage'   => $currentPage,
            'totalPages'    => $totalPages,
            'totalRecords'  => $totalRecords,
            'limit'         => $limit
        ]);
    }

    // 2. Đánh dấu đã đọc 1 thông báo (và mở liên kết nếu có): GET /notification/read/ID
    public function read($id = null) {
        $user   = Auth::user();
        $userId = (int)$user['id'];
        $notiId = (int)$id;
        $page   = max(1, (int)($_GET['page'] ?? 1));

        if ($notiId > 0) {
            $noti = $this->notificationModel->getNotificationById($notiId, $userId);
            if ($noti) {
                $this->notificationModel->markAsRead($notiId, $userId);
                $targetLink = trim($noti['link'] ?? $noti['url'] ?? '');
                if ($targetLink !== '' && empty($_GET['stay'])) {
                    header('Location: ' . $targetLink);
                    exit;
                }
            }
        }

        header('Location: /DOANBe1/notification?page=' . $page);
        exit;
    }

    // 3. Đánh dấu tất cả thông báo đã đọc: GET /notification/markAllRead
    public function markAllRead() {
        $user = Auth::user();
        $page = max(1, (int)($_GET['page'] ?? 1));

        $this->notificationModel->markAllAsRead((int)$user['id']);
        header('Location: /DOANBe1/notification?page=' . $page);
        exit;
    }

    // 4. Xóa 1 thông báo: GET /notification/delete/ID
    public function delete($id = null) {
        $user   = Auth::user();
        $notiId = (int)$id;
        $page   = max(1, (int)($_GET['page'] ?? 1));

        if ($notiId > 0) {
            $this->notificationModel->deleteNotification($notiId, (int)$user['id']);
        }

        header('Location: /DOANBe1/notification?page=' . $page);
        exit;
    }

    // 5. Xóa tất cả thông báo: GET /notification/deleteAll
    public function deleteAll() {
        $user = Auth::user();
        $this->notificationModel->deleteAllNotifications((int)$user['id']);
        header('Location: /DOANBe1/notification');
        exit;
    }
}