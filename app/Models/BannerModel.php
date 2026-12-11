<?php
require_once __DIR__ . '/../../config/Database.php';

class BannerModel {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    // Lấy danh sách banner đang hiển thị cho Trang chủ
    public function getActiveBanners() {
        $sql = "SELECT * FROM banners WHERE status = 1 ORDER BY sort_order ASC, id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Đếm tổng số banner phục vụ phân trang Admin
    public function countBannersAdmin($keyword = '', $status = '') {
        $sql = "SELECT COUNT(*) FROM banners WHERE 1=1";
        $params = [];

        if (!empty($keyword)) {
            $sql .= " AND title LIKE :keyword";
            $params[':keyword'] = '%' . $keyword . '%';
        }

        if ($status !== '' && $status !== null) {
            $sql .= " AND status = :status";
            $params[':status'] = (int)$status;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    // Lấy danh sách banner cho Admin có tìm kiếm và phân trang
    public function getAllBannersAdmin($keyword = '', $status = '', $limit = 5, $offset = 0) {
        $sql = "SELECT * FROM banners WHERE 1=1";
        $params = [];

        if (!empty($keyword)) {
            $sql .= " AND title LIKE :keyword";
            $params[':keyword'] = '%' . $keyword . '%';
        }

        if ($status !== '' && $status !== null) {
            $sql .= " AND status = :status";
            $params[':status'] = (int)$status;
        }

        $sql .= " ORDER BY id DESC LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val, is_int($val) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->fetchAll();
    }
    public function getBannerById($id) {
        $sql = "SELECT * FROM banners WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => (int)$id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $sql = "INSERT INTO banners (title, subtitle, image_url, link_url, sort_order, status) 
                VALUES (:title, :subtitle, :image_url, :link_url, :sort_order, :status)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':title'      => $data['title'],
            ':subtitle'   => $data['subtitle'],
            ':image_url'  => $data['image_url'],
            ':link_url'   => $data['link_url'],
            ':sort_order' => (int)$data['sort_order'],
            ':status'     => (int)$data['status']
        ]);
    }

    public function update($id, $data) {
        $sql = "UPDATE banners 
                SET title = :title, 
                    subtitle = :subtitle, 
                    image_url = :image_url, 
                    link_url = :link_url, 
                    sort_order = :sort_order, 
                    status = :status 
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'         => (int)$id,
            ':title'      => $data['title'],
            ':subtitle'   => $data['subtitle'],
            ':image_url'  => $data['image_url'],
            ':link_url'   => $data['link_url'],
            ':sort_order' => (int)$data['sort_order'],
            ':status'     => (int)$data['status']
        ]);
    }

    public function delete($id) {
        $sql = "DELETE FROM banners WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => (int)$id]);
    }
}