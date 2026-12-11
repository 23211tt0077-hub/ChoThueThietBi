<?php
require_once __DIR__ . '/../../config/Database.php';

class SerialModel {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    // Đếm tổng số Seri phục vụ phân trang Admin
    public function countSerialsAdmin($keyword = '', $productId = null, $status = '') {
        $sql = "SELECT COUNT(*)
                FROM product_serials s
                JOIN products p ON s.product_id = p.id
                LEFT JOIN orders o ON s.order_id = o.id
                LEFT JOIN users u ON o.user_id = u.id
                WHERE 1=1";
        $params = [];

        if (!empty($keyword)) {
            $sql .= " AND (s.serial_number LIKE :kw1 OR p.name LIKE :kw2 OR s.order_id LIKE :kw3)";
            $params[':kw1'] = '%' . $keyword . '%';
            $params[':kw2'] = '%' . $keyword . '%';
            $params[':kw3'] = '%' . $keyword . '%';
        }

        if (!empty($productId)) {
            $sql .= " AND s.product_id = :product_id";
            $params[':product_id'] = (int)$productId;
        }

        if (!empty($status)) {
            $sql .= " AND s.status = :status";
            $params[':status'] = $status;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    // Tìm kiếm, lọc & phân trang danh sách số Seri
    public function getAllSerialsAdmin($keyword = '', $productId = null, $status = '', $limit = null, $offset = 0) {
        $sql = "SELECT s.*, p.name AS product_name, u.name AS holder_name, u.phone AS holder_phone
                FROM product_serials s
                JOIN products p ON s.product_id = p.id
                LEFT JOIN orders o ON s.order_id = o.id
                LEFT JOIN users u ON o.user_id = u.id
                WHERE 1=1";
        $params = [];

        if (!empty($keyword)) {
            $sql .= " AND (s.serial_number LIKE :kw1 OR p.name LIKE :kw2 OR s.order_id LIKE :kw3)";
            $params[':kw1'] = '%' . $keyword . '%';
            $params[':kw2'] = '%' . $keyword . '%';
            $params[':kw3'] = '%' . $keyword . '%';
        }

        if (!empty($productId)) {
            $sql .= " AND s.product_id = :product_id";
            $params[':product_id'] = (int)$productId;
        }

        if (!empty($status)) {
            $sql .= " AND s.status = :status";
            $params[':status'] = $status;
        }

        $sql .= " ORDER BY s.id DESC";

        if ($limit !== null) {
            $sql .= " LIMIT :limit OFFSET :offset";
        }

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $val) {
            if ($key === ':product_id') {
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

    public function getSerialById($id) {
        $sql = "SELECT * FROM product_serials WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => (int)$id]);
        return $stmt->fetch();
    }

    public function existsSerialNumber($serialNumber, $excludeId = null) {
        $sql = "SELECT id FROM product_serials WHERE serial_number = :sn";
        $params = [':sn' => $serialNumber];
        if ($excludeId !== null) {
            $sql .= " AND id != :exclude_id";
            $params[':exclude_id'] = (int)$excludeId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (bool)$stmt->fetch();
    }

    // Kiểm tra mã đơn hàng có tồn tại trong bảng orders hay không
    public function orderExists($orderId) {
        $sql = "SELECT id FROM orders WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => (int)$orderId]);
        return (bool)$stmt->fetch();
    }

    // Chuẩn hóa order_id: bỏ dấu '#', trả về null nếu trống hoặc <= 0
    private function normalizeOrderId($rawValue) {
        $digits = preg_replace('/[^0-9]/', '', (string)($rawValue ?? ''));
        return ($digits !== '' && (int)$digits > 0) ? (int)$digits : null;
    }

    public function create($data) {
        $orderId = $this->normalizeOrderId($data['order_id'] ?? null);

        if ($orderId !== null && !$this->orderExists($orderId)) {
            return false;
        }

        try {
            $sql = "INSERT INTO product_serials (product_id, serial_number, order_id, status, notes) 
                    VALUES (:product_id, :serial_number, :order_id, :status, :notes)";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':product_id'    => (int)$data['product_id'],
                ':serial_number' => strtoupper(trim($data['serial_number'])),
                ':order_id'      => $orderId,
                ':status'        => $data['status'] ?? 'in_stock',
                ':notes'         => trim($data['notes'] ?? '')
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function update($id, $data) {
        $orderId = $this->normalizeOrderId($data['order_id'] ?? null);

        if ($orderId !== null && !$this->orderExists($orderId)) {
            return false;
        }

        try {
            $sql = "UPDATE product_serials 
                    SET product_id = :product_id, 
                        serial_number = :serial_number, 
                        order_id = :order_id, 
                        status = :status, 
                        notes = :notes 
                    WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':id'            => (int)$id,
                ':product_id'    => (int)$data['product_id'],
                ':serial_number' => strtoupper(trim($data['serial_number'])),
                ':order_id'      => $orderId,
                ':status'        => $data['status'] ?? 'in_stock',
                ':notes'         => trim($data['notes'] ?? '')
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function delete($id) {
        $sql = "DELETE FROM product_serials WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => (int)$id]);
    }
}