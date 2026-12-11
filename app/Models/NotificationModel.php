<?php
require_once __DIR__ . '/../../config/Database.php';

class NotificationModel {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    // Tạo thông báo mới
    public function createNotification($userId, $title, $message, $link = null) {
        $sql = "INSERT INTO notifications (user_id, title, message, link, is_read, created_at)
                VALUES (:user_id, :title, :message, :link, 0, NOW())";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':user_id' => (int)$userId,
            ':title'   => $title,
            ':message' => $message,
            ':link'    => $link
        ]);
    }

    // Đếm tổng số thông báo của người dùng (phục vụ phân trang)
    public function countNotificationsByUser($userId) {
        $sql = "SELECT COUNT(*) FROM notifications WHERE user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':user_id', (int)$userId, PDO::PARAM_INT);
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    // Lấy danh sách thông báo theo trang (mỗi trang 5 thông báo)
    public function getNotificationsByUser($userId, $limit = 5, $offset = 0) {
        $sql = "SELECT * FROM notifications
                WHERE user_id = :user_id
                ORDER BY created_at DESC, id DESC
                LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':user_id', (int)$userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Đếm số thông báo chưa đọc
    public function getUnreadCount($userId) {
        $sql = "SELECT COUNT(*) FROM notifications WHERE user_id = :user_id AND is_read = 0";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':user_id', (int)$userId, PDO::PARAM_INT);
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    // Lấy chi tiết 1 thông báo của người dùng
    public function getNotificationById($id, $userId) {
        $sql = "SELECT * FROM notifications WHERE id = :id AND user_id = :user_id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id'      => (int)$id,
            ':user_id' => (int)$userId
        ]);
        return $stmt->fetch();
    }

    // Đánh dấu 1 thông báo đã đọc
    public function markAsRead($id, $userId) {
        $sql = "UPDATE notifications SET is_read = 1 WHERE id = :id AND user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'      => (int)$id,
            ':user_id' => (int)$userId
        ]);
    }

    // Đánh dấu tất cả thông báo của người dùng đã đọc
    public function markAllAsRead($userId) {
        $sql = "UPDATE notifications SET is_read = 1 WHERE user_id = :user_id AND is_read = 0";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':user_id' => (int)$userId]);
    }

    // Xóa 1 thông báo
    public function deleteNotification($id, $userId) {
        $sql = "DELETE FROM notifications WHERE id = :id AND user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'      => (int)$id,
            ':user_id' => (int)$userId
        ]);
    }

    // Xóa tất cả thông báo của người dùng
    public function deleteAllNotifications($userId) {
        $sql = "DELETE FROM notifications WHERE user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':user_id' => (int)$userId]);
    }
}