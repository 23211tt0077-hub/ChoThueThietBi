<?php
require_once __DIR__ . '/../../config/Database.php';

class SupportModel {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    // Gửi yêu cầu hỗ trợ mới
    public function createTicket($data) {
        $sql = "INSERT INTO support_tickets (user_id, customer_name, customer_email, customer_phone, subject, message, status) 
                VALUES (:user_id, :customer_name, :customer_email, :customer_phone, :subject, :message, 'open')";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':user_id'        => !empty($data['user_id']) ? (int)$data['user_id'] : null,
            ':customer_name'  => $data['customer_name'],
            ':customer_email' => $data['customer_email'],
            ':customer_phone' => $data['customer_phone'],
            ':subject'        => $data['subject'],
            ':message'        => $data['message']
        ]);
    }

    // Lấy lịch sử yêu cầu hỗ trợ của 1 khách hàng
    public function getTicketsByUser($userId) {
        $sql = "SELECT * FROM support_tickets WHERE user_id = :user_id ORDER BY id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => (int)$userId]);
        return $stmt->fetchAll();
    }

    // Đếm tổng số yêu cầu hỗ trợ phục vụ phân trang Admin
    public function countTicketsAdmin($keyword = '', $status = '') {
        $sql = "SELECT COUNT(*) FROM support_tickets WHERE 1=1";
        $params = [];

        if (!empty($keyword)) {
            $sql .= " AND (customer_name LIKE :kw1 OR customer_email LIKE :kw2 OR subject LIKE :kw3)";
            $params[':kw1'] = '%' . $keyword . '%';
            $params[':kw2'] = '%' . $keyword . '%';
            $params[':kw3'] = '%' . $keyword . '%';
        }

        if (!empty($status)) {
            $sql .= " AND status = :status";
            $params[':status'] = $status;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    // Lấy danh sách yêu cầu hỗ trợ cho Admin (kèm tìm kiếm, lọc & phân trang)
    public function getAllTicketsAdmin($keyword = '', $status = '', $limit = null, $offset = 0) {
        $sql = "SELECT * FROM support_tickets WHERE 1=1";
        $params = [];

        if (!empty($keyword)) {
            $sql .= " AND (customer_name LIKE :kw1 OR customer_email LIKE :kw2 OR subject LIKE :kw3)";
            $params[':kw1'] = '%' . $keyword . '%';
            $params[':kw2'] = '%' . $keyword . '%';
            $params[':kw3'] = '%' . $keyword . '%';
        }

        if (!empty($status)) {
            $sql .= " AND status = :status";
            $params[':status'] = $status;
        }

        $sql .= " ORDER BY id DESC";

        if ($limit !== null) {
            $sql .= " LIMIT :limit OFFSET :offset";
        }

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val, PDO::PARAM_STR);
        }

        if ($limit !== null) {
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        }

        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getTicketById($id) {
        $sql = "SELECT * FROM support_tickets WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => (int)$id]);
        return $stmt->fetch();
    }

    // Admin phản hồi yêu cầu hỗ trợ
    public function replyTicket($id, $replyContent) {
        $sql = "UPDATE support_tickets 
                SET admin_reply = :reply, status = 'replied', replied_at = NOW() 
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':reply' => $replyContent,
            ':id'    => (int)$id
        ]);
    }

    public function deleteTicket($id) {
        $sql = "DELETE FROM support_tickets WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => (int)$id]);
    }
}