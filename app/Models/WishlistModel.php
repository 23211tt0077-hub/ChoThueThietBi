<?php
require_once __DIR__ . '/../../config/Database.php';

class WishlistModel {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    // Kiểm tra sản phẩm đã nằm trong danh sách yêu thích chưa
    public function isFavorite($userId, $productId) {
        $sql = "SELECT id FROM wishlists WHERE user_id = :user_id AND product_id = :product_id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':user_id'    => (int)$userId,
            ':product_id' => (int)$productId
        ]);
        return (bool)$stmt->fetch();
    }

    // Thêm hoặc bỏ yêu thích (Toggle)
    public function toggle($userId, $productId) {
        if ($this->isFavorite($userId, $productId)) {
            $sql = "DELETE FROM wishlists WHERE user_id = :user_id AND product_id = :product_id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':user_id'    => (int)$userId,
                ':product_id' => (int)$productId
            ]);
            return 'removed';
        } else {
            $sql = "INSERT INTO wishlists (user_id, product_id) VALUES (:user_id, :product_id)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':user_id'    => (int)$userId,
                ':product_id' => (int)$productId
            ]);
            return 'added';
        }
    }

    // Lấy danh sách thiết bị yêu thích của khách hàng
    public function getWishlistByUser($userId) {
        $sql = "SELECT w.id AS wishlist_id, w.created_at AS liked_at, 
                       p.id, p.name, p.price_sale, p.price_rent_1_month, p.stock, c.name AS category_name
                FROM wishlists w
                JOIN products p ON w.product_id = p.id
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE w.user_id = :user_id
                ORDER BY w.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => (int)$userId]);
        return $stmt->fetchAll();
    }

    // Xóa 1 mục khỏi yêu thích
    public function remove($userId, $productId) {
        $sql = "DELETE FROM wishlists WHERE user_id = :user_id AND product_id = :product_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':user_id'    => (int)$userId,
            ':product_id' => (int)$productId
        ]);
    }
}