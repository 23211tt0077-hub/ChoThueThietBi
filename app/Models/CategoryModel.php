<?php
require_once __DIR__ . '/../../config/Database.php';

class CategoryModel {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    // Chuyển tiếng Việt có dấu thành slug chuẩn URL
    private function createSlug($str) {
        $str = mb_strtolower(trim($str), 'UTF-8');
        $unicode = [
            'a' => 'á|à|ả|ã|ạ|ă|ắ|ằ|ẳ|ẵ|ặ|â|ấ|ầ|ẩ|ẫ|ậ',
            'd' => 'đ',
            'e' => 'é|è|ẻ|ẽ|ẹ|ê|ế|ề|ể|ễ|ệ',
            'i' => 'í|ì|ỉ|ĩ|ị',
            'o' => 'ó|ò|ỏ|õ|ọ|ô|ố|ồ|ổ|ỗ|ộ|ơ|ớ|ờ|ở|ỡ|ợ',
            'u' => 'ú|ù|ủ|ũ|ụ|ư|ứ|ừ|ử|ữ|ự',
            'y' => 'ý|ỳ|ỷ|ỹ|ỵ',
        ];
        foreach ($unicode as $nonUnicode => $uni) {
            $str = preg_replace("/($uni)/i", $nonUnicode, $str);
        }
        $str = preg_replace('/[^a-z0-9-]+/', '-', $str);
        return trim($str, '-');
    }

    // Lấy toàn bộ danh mục (dùng cho trang chủ / bộ lọc)
    public function getAllCategories() {
        $sql = "SELECT c.*, COUNT(p.id) AS product_count 
                FROM categories c 
                LEFT JOIN products p ON c.id = p.category_id 
                GROUP BY c.id 
                ORDER BY c.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Lấy danh mục cho Admin (kèm tìm kiếm từ khóa & lọc trạng thái)
// Đếm tổng số danh mục phục vụ phân trang Admin
    public function countCategoriesAdmin($keyword = '', $status = '') {
        $sql = "SELECT COUNT(*) FROM categories WHERE 1=1";
        $params = [];

        if (!empty($keyword)) {
            $sql .= " AND (name LIKE :kw_name OR slug LIKE :kw_slug)";
            $params[':kw_name'] = '%' . $keyword . '%';
            $params[':kw_slug'] = '%' . $keyword . '%';
        }

        if ($status !== '' && $status !== null) {
            $sql .= " AND status = :status";
            $params[':status'] = (int)$status;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    // Lấy danh mục cho Admin có tìm kiếm, lọc trạng thái và phân trang
    public function getAllCategoriesAdmin($keyword = '', $status = '', $limit = 5, $offset = 0) {
        $sql = "SELECT c.*, COUNT(p.id) AS product_count 
                FROM categories c 
                LEFT JOIN products p ON c.id = p.category_id 
                WHERE 1=1";
        $params = [];

        if (!empty($keyword)) {
            $sql .= " AND (c.name LIKE :kw_name OR c.slug LIKE :kw_slug)";
            $params[':kw_name'] = '%' . $keyword . '%';
            $params[':kw_slug'] = '%' . $keyword . '%';
        }

        if ($status !== '' && $status !== null) {
            $sql .= " AND c.status = :status";
            $params[':status'] = (int)$status;
        }

        $sql .= " GROUP BY c.id ORDER BY c.id DESC LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val, is_int($val) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getCategoryById($id) {
        $sql = "SELECT * FROM categories WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => (int)$id]);
        return $stmt->fetch();
    }

    public function create($name, $status = 1) {
        $slug = $this->createSlug($name);
        $sql = "INSERT INTO categories (name, slug, status) VALUES (:name, :slug, :status)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':name'   => $name,
            ':slug'   => $slug,
            ':status' => (int)$status
        ]);
    }

    public function update($id, $name, $status = 1) {
        $slug = $this->createSlug($name);
        $sql = "UPDATE categories SET name = :name, slug = :slug, status = :status WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'     => (int)$id,
            ':name'   => $name,
            ':slug'   => $slug,
            ':status' => (int)$status
        ]);
    }

    public function delete($id) {
        $sql = "DELETE FROM categories WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => (int)$id]);
    }
    
}