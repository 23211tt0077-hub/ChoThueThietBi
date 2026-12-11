<?php
require_once __DIR__ . '/../../config/Database.php';

class VoucherModel {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function countVouchersAdmin($keyword = '') {
        if ($keyword !== '') {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM vouchers WHERE code LIKE :kw");
            $stmt->execute([':kw' => '%' . $keyword . '%']);
            return (int)$stmt->fetchColumn();
        }
        $stmt = $this->db->query("SELECT COUNT(*) FROM vouchers");
        return (int)$stmt->fetchColumn();
    }

    public function getAllVouchersAdmin($keyword = '', $limit = null, $offset = 0) {
        $sql = "SELECT * FROM vouchers WHERE 1=1";
        $params = [];

        if ($keyword !== '') {
            $sql .= " AND code LIKE :kw";
            $params[':kw'] = '%' . $keyword . '%';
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
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAll() {
        return $this->getAllVouchersAdmin('');
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM vouchers WHERE id = :id");
        $stmt->execute([':id' => (int)$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function codeExists($code, $excludeId = 0) {
        $sql = "SELECT COUNT(*) FROM vouchers WHERE UPPER(code) = UPPER(:code)";
        $params = [':code' => trim($code)];
        if ($excludeId > 0) {
            $sql .= " AND id != :id";
            $params[':id'] = (int)$excludeId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function create($data) {
        $sql = "INSERT INTO vouchers (code, discount_type, discount_value, min_order_value, quantity, expired_at)
                VALUES (:code, :discount_type, :discount_value, :min_order_value, :quantity, :expired_at)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':code'            => strtoupper(trim($data['code'])),
            ':discount_type'   => $data['discount_type'] === 'percent' ? 'percent' : 'fixed',
            ':discount_value'  => (float)$data['discount_value'],
            ':min_order_value' => (float)$data['min_order_value'],
            ':quantity'        => (int)$data['quantity'],
            ':expired_at'      => $data['expired_at']
        ]);
    }

    public function update($id, $data) {
        $sql = "UPDATE vouchers SET
                    code = :code,
                    discount_type = :discount_type,
                    discount_value = :discount_value,
                    min_order_value = :min_order_value,
                    quantity = :quantity,
                    expired_at = :expired_at
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'              => (int)$id,
            ':code'            => strtoupper(trim($data['code'])),
            ':discount_type'   => $data['discount_type'] === 'percent' ? 'percent' : 'fixed',
            ':discount_value'  => (float)$data['discount_value'],
            ':min_order_value' => (float)$data['min_order_value'],
            ':quantity'        => (int)$data['quantity'],
            ':expired_at'      => $data['expired_at']
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM vouchers WHERE id = :id");
        return $stmt->execute([':id' => (int)$id]);
    }

    // Kiểm tra và tính số tiền giảm giá cho giỏ hàng / thanh toán
    public function validateAndCalculate($code, $orderTotal) {
        $code       = strtoupper(trim((string)$code));
        $orderTotal = (float)$orderTotal;

        if ($code === '') {
            return ['valid' => false, 'message' => 'Vui lòng nhập mã ưu đãi.'];
        }

        $stmt = $this->db->prepare("SELECT * FROM vouchers WHERE UPPER(code) = :code LIMIT 1");
        $stmt->execute([':code' => $code]);
        $voucher = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$voucher) {
            return ['valid' => false, 'message' => 'Mã giảm giá không tồn tại.'];
        }
        if ((int)$voucher['quantity'] <= 0) {
            return ['valid' => false, 'message' => 'Mã giảm giá đã hết lượt sử dụng.'];
        }
        if (strtotime($voucher['expired_at']) < time()) {
            return ['valid' => false, 'message' => 'Mã giảm giá đã hết hạn sử dụng.'];
        }
        if ($orderTotal < (float)$voucher['min_order_value']) {
            return [
                'valid'   => false,
                'message' => 'Đơn hàng tối thiểu ' . number_format($voucher['min_order_value']) . ' đ mới áp dụng được mã này.'
            ];
        }

        $discount = ($voucher['discount_type'] === 'percent')
            ? round($orderTotal * ((float)$voucher['discount_value'] / 100))
            : (float)$voucher['discount_value'];
        $discount = min($orderTotal, $discount);

        return [
            'valid'           => true,
            'id'              => (int)$voucher['id'],
            'code'            => $voucher['code'],
            'discount_type'   => $voucher['discount_type'],
            'discount_value'  => (float)$voucher['discount_value'],
            'discount_amount' => $discount,
            'message'         => 'Áp dụng thành công mã ' . $voucher['code'] . ' (-' . number_format($discount) . ' đ)!'
        ];
    }
}