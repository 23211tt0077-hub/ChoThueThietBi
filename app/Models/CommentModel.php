<?php
require_once __DIR__ . '/../../config/Database.php';

class CommentModel {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getCommentsByProductId($productId) {
        try {
            $sql = "SELECT c.*, u.name AS user_name 
                    FROM comments c 
                    JOIN users u ON c.user_id = u.id 
                    WHERE c.product_id = :product_id 
                    ORDER BY c.id DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':product_id' => $productId]);
            return $stmt->fetchAll();
        } catch (Exception $e) {
            return [];
        }
    }

    public function addComment($userId, $productId, $content) {
        try {
            $sql = "INSERT INTO comments (user_id, product_id, content) VALUES (:user_id, :product_id, :content)";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':user_id'    => $userId,
                ':product_id' => $productId,
                ':content'    => $content
            ]);
        } catch (Exception $e) {
            return false;
        }
    }
}