<?php
require_once __DIR__ . '/../../config/Database.php';

class ReviewModel {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    // Thêm đánh giá sao cho thiết bị
    public function addReview($productId, $userId, $rating, $comment) {
        $rating = max(1, min(5, (int)$rating));
        $sql = "INSERT INTO product_reviews (product_id, user_id, rating, comment, status) 
                VALUES (:product_id, :user_id, :rating, :comment, 1)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':product_id' => (int)$productId,
            ':user_id'    => (int)$userId,
            ':rating'     => $rating,
            ':comment'    => $comment
        ]);
    }

    // Lấy danh sách đánh giá hiển thị theo thiết bị
    public function getReviewsByProduct($productId) {
        $sql = "SELECT r.*, u.name AS user_name 
                FROM product_reviews r
                JOIN users u ON r.user_id = u.id
                WHERE r.product_id = :product_id AND r.status = 1
                ORDER BY r.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':product_id' => (int)$productId]);
        return $stmt->fetchAll();
    }

    // Tính điểm sao trung bình & tổng lượt đánh giá
    public function getRatingSummary($productId) {
        $sql = "SELECT COUNT(*) AS total_reviews, COALESCE(ROUND(AVG(rating), 1), 0) AS avg_rating 
                FROM product_reviews 
                WHERE product_id = :product_id AND status = 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':product_id' => (int)$productId]);
        return $stmt->fetch();
    }

    // Đếm tổng số đánh giá phục vụ phân trang Admin
    public function countReviewsAdmin($keyword = '', $rating = null) {
        $sql = "SELECT COUNT(*)
                FROM product_reviews r
                JOIN products p ON r.product_id = p.id
                JOIN users u ON r.user_id = u.id
                WHERE 1=1";
        $params = [];

        if (!empty($keyword)) {
            $sql .= " AND (p.name LIKE :kw1 OR u.name LIKE :kw2 OR r.comment LIKE :kw3)";
            $params[':kw1'] = '%' . $keyword . '%';
            $params[':kw2'] = '%' . $keyword . '%';
            $params[':kw3'] = '%' . $keyword . '%';
        }

        if (!empty($rating)) {
            $sql .= " AND r.rating = :rating";
            $params[':rating'] = (int)$rating;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    // Lấy toàn bộ đánh giá cho Admin (kèm tìm kiếm, lọc & phân trang)
    public function getAllReviewsAdmin($keyword = '', $rating = null, $limit = null, $offset = 0) {
        $sql = "SELECT r.*, p.name AS product_name, u.name AS user_name, u.email AS user_email
                FROM product_reviews r
                JOIN products p ON r.product_id = p.id
                JOIN users u ON r.user_id = u.id
                WHERE 1=1";
        $params = [];

        if (!empty($keyword)) {
            $sql .= " AND (p.name LIKE :kw1 OR u.name LIKE :kw2 OR r.comment LIKE :kw3)";
            $params[':kw1'] = '%' . $keyword . '%';
            $params[':kw2'] = '%' . $keyword . '%';
            $params[':kw3'] = '%' . $keyword . '%';
        }

        if (!empty($rating)) {
            $sql .= " AND r.rating = :rating";
            $params[':rating'] = (int)$rating;
        }

        $sql .= " ORDER BY r.id DESC";

        if ($limit !== null) {
            $sql .= " LIMIT :limit OFFSET :offset";
        }

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $val) {
            if ($key === ':rating') {
                $stmt->bindValue($key, (int)$val, PDO::PARAM_INT);
            } else {
                $stmt->bindValue($key, $val, PDO::PARAM_STR);
            }
        }

        if ($limit !== null) {
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        }

        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Ẩn / Hiện đánh giá (Admin)
    public function toggleStatus($id, $currentStatus) {
        $newStatus = ((int)$currentStatus === 1) ? 0 : 1;
        $sql = "UPDATE product_reviews SET status = :status WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':status' => $newStatus,
            ':id'     => (int)$id
        ]);
    }

    // Xóa đánh giá (Admin)
    public function delete($id) {
        $sql = "DELETE FROM product_reviews WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => (int)$id]);
    }
}