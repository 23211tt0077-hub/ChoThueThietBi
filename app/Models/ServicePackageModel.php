<?php
require_once __DIR__ . '/../../config/Database.php';

class ServicePackageModel {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    // Lấy danh sách gói dịch vụ đang mở cho Khách hàng
    public function getActivePackages($keyword = '', $durationUnit = '') {
        $sql    = "SELECT * FROM service_packages WHERE status = 1";
        $params = [];

        if ($keyword !== '') {
            $sql .= " AND (name LIKE :kw1 OR description LIKE :kw2 OR included_items LIKE :kw3)";
            $kw = '%' . $keyword . '%';
            $params[':kw1'] = $kw;
            $params[':kw2'] = $kw;
            $params[':kw3'] = $kw;
        }

        if ($durationUnit !== '') {
            $sql .= " AND duration_unit = :duration_unit";
            $params[':duration_unit'] = $durationUnit;
        }

        $sql .= " ORDER BY is_popular DESC, id ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // Đếm tổng số gói dịch vụ phục vụ phân trang Admin
    public function countPackagesAdmin($keyword = '', $status = '') {
        $sql    = "SELECT COUNT(*) FROM service_packages WHERE 1=1";
        $params = [];

        if ($keyword !== '') {
            $sql .= " AND (name LIKE :kw1 OR description LIKE :kw2 OR included_items LIKE :kw3)";
            $kw = '%' . $keyword . '%';
            $params[':kw1'] = $kw;
            $params[':kw2'] = $kw;
            $params[':kw3'] = $kw;
        }

        if ($status !== '' && in_array((string)$status, ['0', '1'], true)) {
            $sql .= " AND status = :status";
            $params[':status'] = (int)$status;
        }

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val, is_int($val) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    // Lấy danh sách gói dịch vụ cho Admin có tìm kiếm, lọc và phân trang
    public function getAllPackagesAdmin($keyword = '', $status = '', $limit = 5, $offset = 0) {
        $sql    = "SELECT * FROM service_packages WHERE 1=1";
        $params = [];

        if ($keyword !== '') {
            $sql .= " AND (name LIKE :kw1 OR description LIKE :kw2 OR included_items LIKE :kw3)";
            $kw = '%' . $keyword . '%';
            $params[':kw1'] = $kw;
            $params[':kw2'] = $kw;
            $params[':kw3'] = $kw;
        }

        if ($status !== '' && in_array((string)$status, ['0', '1'], true)) {
            $sql .= " AND status = :status";
            $params[':status'] = (int)$status;
        }

        $sql .= " ORDER BY is_popular DESC, id DESC LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val, is_int($val) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', max(1, (int)$limit), PDO::PARAM_INT);
        $stmt->bindValue(':offset', max(0, (int)$offset), PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getPackageById($id) {
        $id = (int)$id;
        if ($id <= 0) {
            return false;
        }
        $sql  = "SELECT * FROM service_packages WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function create($data) {
        $sql = "INSERT INTO service_packages (name, price, duration_unit, description, included_items, is_popular, status) 
                VALUES (:name, :price, :duration_unit, :description, :included_items, :is_popular, :status)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':name'           => $data['name'],
            ':price'          => (float)$data['price'],
            ':duration_unit'  => $data['duration_unit'],
            ':description'    => $data['description'],
            ':included_items' => $data['included_items'],
            ':is_popular'     => (int)$data['is_popular'],
            ':status'         => (int)$data['status']
        ]);
    }

    public function update($id, $data) {
        $sql = "UPDATE service_packages 
                SET name = :name, 
                    price = :price, 
                    duration_unit = :duration_unit, 
                    description = :description, 
                    included_items = :included_items, 
                    is_popular = :is_popular, 
                    status = :status 
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'             => (int)$id,
            ':name'           => $data['name'],
            ':price'          => (float)$data['price'],
            ':duration_unit'  => $data['duration_unit'],
            ':description'    => $data['description'],
            ':included_items' => $data['included_items'],
            ':is_popular'     => (int)$data['is_popular'],
            ':status'         => (int)$data['status']
        ]);
    }

    // Đổi nhanh trạng thái cung cấp / tạm ngưng
    public function toggleStatus($id) {
        $id = (int)$id;
        if ($id <= 0) {
            return false;
        }
        $sql  = "UPDATE service_packages SET status = IF(status = 1, 0, 1) WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function delete($id) {
        $id = (int)$id;
        if ($id <= 0) {
            return false;
        }
        $sql  = "DELETE FROM service_packages WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}