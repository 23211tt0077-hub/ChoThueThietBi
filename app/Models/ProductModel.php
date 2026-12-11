<?php
require_once __DIR__ . '/../../config/Database.php';

class ProductModel {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    // 1. Lấy toàn bộ sản phẩm (Trang chủ / Danh sách mặc định)
    public function getAllProducts() {
        $sql = "SELECT p.*, c.name AS category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                ORDER BY p.id DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    // 2. Lấy chi tiết 1 sản phẩm theo ID
    public function getProductById($id) {
        $sql = "SELECT p.*, c.name AS category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => (int)$id]);
        return $stmt->fetch();
    }

    // 3. Tìm kiếm & lọc cơ bản
    public function searchAndFilter($keyword = '', $categoryId = null) {
        $sql = "SELECT p.*, c.name AS category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE 1=1";
        $params = [];

        if (!empty($keyword)) {
            $sql .= " AND p.name LIKE :keyword";
            $params[':keyword'] = '%' . $keyword . '%';
        }

        if (!empty($categoryId)) {
            $sql .= " AND p.category_id = :category_id";
            $params[':category_id'] = (int)$categoryId;
        }

        $sql .= " ORDER BY p.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // 4. Đếm tổng số thiết bị thỏa điều kiện lọc nâng cao (Phục vụ phân trang)
    public function countFilteredProducts($filters = []) {
        $sql = "SELECT COUNT(*) AS total FROM products p WHERE 1=1";
        $params = [];

        if (!empty($filters['keyword'])) {
            $sql .= " AND p.name LIKE :keyword";
            $params[':keyword'] = '%' . $filters['keyword'] . '%';
        }

        if (!empty($filters['category_id'])) {
            $sql .= " AND p.category_id = :category_id";
            $params[':category_id'] = (int)$filters['category_id'];
        }

        if (($filters['mode'] ?? '') === 'buy') {
            $sql .= " AND p.price_sale > 0";
        } elseif (($filters['mode'] ?? '') === 'rent') {
            $sql .= " AND p.price_rent_1_month > 0";
        }

        $priceCol = (($filters['mode'] ?? '') === 'rent') ? 'p.price_rent_1_month' : 'p.price_sale';

        if (!empty($filters['min_price'])) {
            $sql .= " AND {$priceCol} >= :min_price";
            $params[':min_price'] = (float)$filters['min_price'];
        }

        if (!empty($filters['max_price'])) {
            $sql .= " AND {$priceCol} <= :max_price";
            $params[':max_price'] = (float)$filters['max_price'];
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return (int)($row['total'] ?? 0);
    }

    // 5. Lấy danh sách thiết bị có Lọc nâng cao + Sắp xếp + Phân trang
    public function getFilteredProductsPaginated($filters = [], $limit = 8, $offset = 0) {
        $sql = "SELECT p.*, c.name AS category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE 1=1";
        $params = [];

        if (!empty($filters['keyword'])) {
            $sql .= " AND p.name LIKE :keyword";
            $params[':keyword'] = '%' . $filters['keyword'] . '%';
        }

        if (!empty($filters['category_id'])) {
            $sql .= " AND p.category_id = :category_id";
            $params[':category_id'] = (int)$filters['category_id'];
        }

        if (($filters['mode'] ?? '') === 'buy') {
            $sql .= " AND p.price_sale > 0";
        } elseif (($filters['mode'] ?? '') === 'rent') {
            $sql .= " AND p.price_rent_1_month > 0";
        }

        $priceCol = (($filters['mode'] ?? '') === 'rent') ? 'p.price_rent_1_month' : 'p.price_sale';

        if (!empty($filters['min_price'])) {
            $sql .= " AND {$priceCol} >= :min_price";
            $params[':min_price'] = (float)$filters['min_price'];
        }

        if (!empty($filters['max_price'])) {
            $sql .= " AND {$priceCol} <= :max_price";
            $params[':max_price'] = (float)$filters['max_price'];
        }

        switch ($filters['sort'] ?? '') {
            case 'price_asc':
                $sql .= " ORDER BY p.price_sale ASC, p.id DESC";
                break;
            case 'price_desc':
                $sql .= " ORDER BY p.price_sale DESC, p.id DESC";
                break;
            case 'rent_asc':
                $sql .= " ORDER BY p.price_rent_1_month ASC, p.id DESC";
                break;
            default:
                $sql .= " ORDER BY p.id DESC";
                break;
        }

        $sql .= " LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // 6. Gợi ý sản phẩm liên quan cùng danh mục
    public function getRelatedProducts($categoryId, $excludeProductId, $limit = 4) {
        $sql = "SELECT p.*, c.name AS category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.category_id = :category_id AND p.id != :exclude_id 
                ORDER BY p.id DESC 
                LIMIT :limit";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':category_id', (int)$categoryId, PDO::PARAM_INT);
        $stmt->bindValue(':exclude_id', (int)$excludeProductId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // 7. Lấy danh sách sản phẩm theo mảng ID (Đã xem gần đây & So sánh thiết bị)
    public function getProductsByIds($ids = []) {
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids))));
        if (empty($ids)) {
            return [];
        }

        $placeholders = [];
        $params = [];
        foreach ($ids as $idx => $id) {
            $ph = ":id_{$idx}";
            $placeholders[] = $ph;
            $params[$ph] = $id;
        }

        $inClause = implode(', ', $placeholders);
        $sql = "SELECT p.*, c.name AS category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.id IN ({$inClause})";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        $indexed = [];
        foreach ($rows as $row) {
            $indexed[(int)$row['id']] = $row;
        }
        $ordered = [];
        foreach ($ids as $id) {
            if (isset($indexed[$id])) {
                $ordered[] = $indexed[$id];
            }
        }
        return $ordered;
    }

    // 8. Danh sách sản phẩm cho trang Admin
    public function getAllProductsAdmin($keyword = '', $categoryId = null) {
        return $this->searchAndFilter($keyword, $categoryId);
    }

    // Tạo slug URL chuẩn từ tên sản phẩm
    // Tạo slug URL chuẩn từ tên sản phẩm
    private function generateSlug($name, $excludeId = null) {
        $str = mb_strtolower(trim($name), 'UTF-8');
        $unicodeMap = [
            'á'=>'a','à'=>'a','ả'=>'a','ã'=>'a','ạ'=>'a',
            'ă'=>'a','ắ'=>'a','ằ'=>'a','ẳ'=>'a','ẵ'=>'a','ặ'=>'a',
            'â'=>'a','ấ'=>'a','ầ'=>'a','ẩ'=>'a','ẫ'=>'a','ậ'=>'a',
            'đ'=>'d',
            'é'=>'e','è'=>'e','ẻ'=>'e','ẽ'=>'e','ẹ'=>'e',
            'ê'=>'e','ế'=>'e','ề'=>'e','ể'=>'e','ễ'=>'e','ệ'=>'e',
            'í'=>'i','ì'=>'i','ỉ'=>'i','ĩ'=>'i','ị'=>'i',
            'ó'=>'o','ò'=>'o','ỏ'=>'o','õ'=>'o','ọ'=>'o',
            'ô'=>'o','ố'=>'o','ồ'=>'o','ổ'=>'o','ỗ'=>'o','ộ'=>'o',
            'ơ'=>'o','ớ'=>'o','ờ'=>'o','ở'=>'o','ỡ'=>'o','ợ'=>'o',
            'ú'=>'u','ù'=>'u','ủ'=>'u','ũ'=>'u','ụ'=>'u',
            'ư'=>'u','ứ'=>'u','ừ'=>'u','ử'=>'u','ữ'=>'u','ự'=>'u',
            'ý'=>'y','ỳ'=>'y','ỷ'=>'y','ỹ'=>'y','ỵ'=>'y',
        ];
        $str = strtr($str, $unicodeMap);

        $clean = '';
        foreach (str_split($str) as $ch) {
            if (($ch >= 'a' && $ch <= 'z') || ($ch >= '0' && $ch <= '9')) {
                $clean .= $ch;
            } else {
                $clean .= '-';
            }
        }
        while (strpos($clean, '--') !== false) {
            $clean = str_replace('--', '-', $clean);
        }
        $slug = trim($clean, '-') ?: 'san-pham-' . time();
        $baseSlug = $slug;
        $counter  = 1;
        while (true) {
            $sql    = "SELECT id FROM products WHERE slug = :slug" . ($excludeId ? " AND id != :id" : "");
            $stmt   = $this->db->prepare($sql);
            $params = [':slug' => $slug];
            if ($excludeId) {
                $params[':id'] = (int)$excludeId;
            }
            $stmt->execute($params);
            if (!$stmt->fetch()) {
                break;
            }
            $slug = $baseSlug . '-' . (++$counter);
        }
        return $slug;
    }

    // 9. Thêm sản phẩm mới (Admin)
    public function create($data) {
        $slug = $this->generateSlug($data['name']);
        $sql  = "INSERT INTO products (category_id, name, slug, image, specs, price_sale, price_rent_1_month, stock, status) 
                 VALUES (:category_id, :name, :slug, :image, :specs, :price_sale, :price_rent_1_month, :stock, :status)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':category_id'        => !empty($data['category_id']) ? (int)$data['category_id'] : null,
            ':name'               => trim($data['name']),
            ':slug'               => $slug,
            ':image'              => !empty($data['image']) ? trim($data['image']) : null,
            ':specs'              => trim($data['specs'] ?? ''),
            ':price_sale'         => (float)($data['price_sale'] ?? 0),
            ':price_rent_1_month' => (float)($data['price_rent_1_month'] ?? 0),
            ':stock'              => (int)($data['stock'] ?? 0),
            ':status'             => $data['status'] ?? 'available'
        ]);
    }

    // 10. Cập nhật sản phẩm (Admin)
    public function update($id, $data) {
        $sql = "UPDATE products 
                SET category_id = :category_id, 
                    name = :name, 
                    image = :image,
                    specs = :specs,
                    price_sale = :price_sale, 
                    price_rent_1_month = :price_rent_1_month, 
                    stock = :stock,
                    status = :status
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'                 => (int)$id,
            ':category_id'        => !empty($data['category_id']) ? (int)$data['category_id'] : null,
            ':name'               => trim($data['name']),
            ':image'              => !empty($data['image']) ? trim($data['image']) : null,
            ':specs'              => trim($data['specs'] ?? ''),
            ':price_sale'         => (float)($data['price_sale'] ?? 0),
            ':price_rent_1_month' => (float)($data['price_rent_1_month'] ?? 0),
            ':stock'              => (int)($data['stock'] ?? 0),
            ':status'             => $data['status'] ?? 'available'
        ]);
    }

    // 11. Xóa sản phẩm (Admin)
    public function delete($id) {
        $sql = "DELETE FROM products WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => (int)$id]);
    }

    // Lấy danh sách danh mục (Phục vụ AdminProductController)
    public function getAllCategories() {
        $stmt = $this->db->query("SELECT * FROM categories ORDER BY id ASC");
        return $stmt->fetchAll();
    }

    // Các hàm bí danh tương thích nếu AdminProductController gọi tên hàm cũ
    public function createProduct($data) {
        return $this->create($data);
    }

    public function updateProduct($id, $data) {
        return $this->update($id, $data);
    }

    public function deleteProduct($id) {
        return $this->delete($id);
    }

    // 12. Đếm tổng số sản phẩm theo điều kiện lọc (Admin)
    public function countAllAdmin($keyword = '', $categoryId = null) {
        $sql = "SELECT COUNT(*) FROM products p WHERE 1=1";
        $params = [];

        if ($keyword !== '') {
            $sql .= " AND (p.name LIKE :kw OR p.specs LIKE :kw)";
            $params[':kw'] = '%' . $keyword . '%';
        }
        if (!empty($categoryId)) {
            $sql .= " AND p.category_id = :cat_id";
            $params[':cat_id'] = (int)$categoryId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    // 13. Lấy danh sách sản phẩm có phân trang (Admin)
    public function getPaginatedAdmin($keyword = '', $categoryId = null, $limit = 20, $offset = 0) {
        $sql = "SELECT p.*, c.name AS category_name
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE 1=1";
        $params = [];

        if ($keyword !== '') {
            $sql .= " AND (p.name LIKE :kw OR p.specs LIKE :kw)";
            $params[':kw'] = '%' . $keyword . '%';
        }
        if (!empty($categoryId)) {
            $sql .= " AND p.category_id = :cat_id";
            $params[':cat_id'] = (int)$categoryId;
        }

        $sql .= " ORDER BY p.id DESC LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($sql);

        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}