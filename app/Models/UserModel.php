<?php
require_once __DIR__ . '/../../config/Database.php';

class UserModel {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    // 1. Tìm người dùng theo Email
    public function findByEmail($email) {
        $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);
        return $stmt->fetch();
    }

    // 2. Tìm người dùng theo ID
    public function findById($id) {
        $sql = "SELECT * FROM users WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => (int)$id]);
        return $stmt->fetch();
    }

    public function getUserById($id) {
        return $this->findById($id);
    }

    // 3. Đăng ký tài khoản mới
    public function register($data) {
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (name, email, password, phone, role, status) 
                VALUES (:name, :email, :password, :phone, 'customer', 1)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':name'     => $data['name'],
            ':email'    => $data['email'],
            ':password' => $hashedPassword,
            ':phone'    => $data['phone'] ?? null
        ]);
    }

    // 4. Cập nhật thông tin hồ sơ cá nhân
    public function updateProfile($id, $name, $phone, $address) {
        $sql = "UPDATE users 
                SET name = :name, phone = :phone, address = :address 
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':name'    => $name,
            ':phone'   => $phone,
            ':address' => $address,
            ':id'      => (int)$id
        ]);
    }

    // 5. Đổi mật khẩu (kiểm tra mật khẩu hiện tại trước khi lưu)
    public function changePassword($id, $currentPassword, $newPassword) {
        $user = $this->findById($id);
        if (!$user || !password_verify($currentPassword, $user['password'])) {
            return 'wrong_current';
        }

        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET password = :password WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':password' => $hashedPassword,
            ':id'       => (int)$id
        ]) ? 'success' : 'error';
    }

    // 6. Lưu mã xác nhận 8 ký tự khôi phục mật khẩu
    public function saveResetCode($email, $code) {
        $expiry = date('Y-m-d H:i:s', strtotime('+15 minutes'));
        $sql = "UPDATE users SET reset_code = :code, reset_expiry = :expiry WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':code'   => $code,
            ':expiry' => $expiry,
            ':email'  => $email
        ]);
    }

    // 7. Kiểm tra mã xác nhận 8 ký tự
    public function verifyResetCode($email, $code) {
        $sql = "SELECT id FROM users 
                WHERE email = :email 
                  AND reset_code = :code 
                  AND reset_expiry >= NOW() 
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':email' => $email,
            ':code'  => $code
        ]);
        return $stmt->fetch();
    }

    // 8. Cập nhật mật khẩu mới sau khi xác thực mã
    public function updatePasswordByEmail($email, $newPassword) {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $sql = "UPDATE users 
                SET password = :password, reset_code = NULL, reset_expiry = NULL 
                WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':password' => $hashedPassword,
            ':email'    => $email
        ]);
    }

    // 9a. Đếm tổng số người dùng phục vụ phân trang Admin
    public function countUsersAdmin($keyword = '', $role = '', $status = '') {
        $sql = "SELECT COUNT(*) FROM users WHERE 1=1";
        $params = [];

        if (!empty($keyword)) {
            $sql .= " AND (name LIKE :kw1 OR email LIKE :kw2 OR phone LIKE :kw3)";
            $params[':kw1'] = '%' . $keyword . '%';
            $params[':kw2'] = '%' . $keyword . '%';
            $params[':kw3'] = '%' . $keyword . '%';
        }

        if (!empty($role)) {
            $sql .= " AND role = :role";
            $params[':role'] = $role;
        }

        if ($status !== '' && $status !== null) {
            $sql .= " AND status = :status";
            $params[':status'] = (int)$status;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    // 9. Lấy danh sách người dùng cho Admin (kèm tìm kiếm, lọc & phân trang)
    public function getAllUsersAdmin($keyword = '', $role = '', $status = '', $limit = null, $offset = 0) {
        $sql = "SELECT id, name, email, phone, address, role, status, created_at 
                FROM users 
                WHERE 1=1";
        $params = [];

        if (!empty($keyword)) {
            $sql .= " AND (name LIKE :kw1 OR email LIKE :kw2 OR phone LIKE :kw3)";
            $params[':kw1'] = '%' . $keyword . '%';
            $params[':kw2'] = '%' . $keyword . '%';
            $params[':kw3'] = '%' . $keyword . '%';
        }

        if (!empty($role)) {
            $sql .= " AND role = :role";
            $params[':role'] = $role;
        }

        if ($status !== '' && $status !== null) {
            $sql .= " AND status = :status";
            $params[':status'] = (int)$status;
        }

        $sql .= " ORDER BY FIELD(role, 'admin', 'staff', 'customer'), id DESC";

        if ($limit !== null) {
            $sql .= " LIMIT :limit OFFSET :offset";
        }

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $val) {
            if ($key === ':status') {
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

    public function getAllUsers() {
        return $this->getAllUsersAdmin();
    }

    // 10. Cập nhật vai trò người dùng
    public function updateRole($id, $role) {
        $allowedRoles = ['customer', 'staff', 'admin'];
        if (!in_array($role, $allowedRoles, true)) {
            return false;
        }
        $sql = "UPDATE users SET role = :role WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':role' => $role,
            ':id'   => (int)$id
        ]);
    }

    // 11. Khóa / Mở khóa tài khoản
    public function toggleStatus($id, $currentStatus) {
        $newStatus = ((int)$currentStatus === 1) ? 0 : 1;
        $sql = "UPDATE users SET status = :status WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':status' => $newStatus,
            ':id'     => (int)$id
        ]);
    }

    // 12. Xóa người dùng (trả về false nếu vướng ràng buộc khóa ngoại đơn hàng)
    public function deleteUser($id) {
        try {
            $sql = "DELETE FROM users WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':id' => (int)$id]);
        } catch (PDOException $e) {
            return false;
        }
    }

    // 13. Đếm số lượng Admin đang hoạt động
    public function countActiveAdmins() {
        $stmt = $this->db->query("SELECT COUNT(*) FROM users WHERE role = 'admin' AND status = 1");
        return (int)$stmt->fetchColumn();
    }
}