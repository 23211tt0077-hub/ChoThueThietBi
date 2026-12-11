<?php
require_once __DIR__ . '/../../config/Database.php';

class OrderModel {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    // 1. Tạo đơn hàng mới từ giỏ hàng (Checkout)
    public function createOrder($userId, $orderType, $shippingAddress, $paymentMethod, $cartItems, $totalPrice, $voucherId = 0) {
        try {
            $this->db->beginTransaction();

            // Kiểm tra tồn kho từng thiết bị trong giỏ (cộng dồn nếu cùng product_id ở nhiều dòng)
            $requiredByProduct = [];
            foreach ($cartItems as $item) {
                $pid = (int)($item['product_id'] ?? 0);
                $qty = max(1, (int)($item['quantity'] ?? 1));
                $requiredByProduct[$pid] = ($requiredByProduct[$pid] ?? 0) + $qty;
            }

            $stmtCheckStock = $this->db->prepare("SELECT id, name, stock FROM products WHERE id = :id FOR UPDATE");
            foreach ($requiredByProduct as $pid => $neededQty) {
                $stmtCheckStock->execute([':id' => $pid]);
                $prod = $stmtCheckStock->fetch(PDO::FETCH_ASSOC);

                if (!$prod) {
                    $this->db->rollBack();
                    return ['success' => false, 'message' => 'Một thiết bị trong giỏ hàng không còn tồn tại!'];
                }
                if ((int)$prod['stock'] < $neededQty) {
                    $this->db->rollBack();
                    return [
                        'success' => false,
                        'message' => "Thiết bị \"{$prod['name']}\" chỉ còn {$prod['stock']} sản phẩm trong kho (bạn đang đặt {$neededQty})."
                    ];
                }
            }

            // Trừ lượt sử dụng voucher nếu có áp dụng
            if ((int)$voucherId > 0) {
                $stmtVoucher = $this->db->prepare(
                    "UPDATE vouchers SET quantity = quantity - 1 WHERE id = :vid AND quantity > 0 AND expired_at >= NOW()"
                );
                $stmtVoucher->execute([':vid' => (int)$voucherId]);
                if ($stmtVoucher->rowCount() === 0) {
                    $this->db->rollBack();
                    return ['success' => false, 'message' => 'Mã giảm giá vừa hết lượt sử dụng hoặc đã hết hạn!'];
                }
            }

            // Tạo đơn hàng chính
            $sqlOrder = "INSERT INTO orders (user_id, order_type, total_price, shipping_address, payment_method, status) 
                         VALUES (:user_id, :order_type, :total_price, :shipping_address, :payment_method, 'pending')";
            $stmtOrder = $this->db->prepare($sqlOrder);
            $stmtOrder->execute([
                ':user_id'          => (int)$userId,
                ':order_type'       => $orderType,
                ':total_price'      => (float)$totalPrice,
                ':shipping_address' => $shippingAddress,
                ':payment_method'   => $paymentMethod
            ]);

            $orderId = (int)$this->db->lastInsertId();

            $sqlItem = "INSERT INTO order_items (order_id, product_id, quantity, price, rental_start_date, rental_end_date) 
                        VALUES (:order_id, :product_id, :quantity, :price, :start_date, :end_date)";
            $stmtItem = $this->db->prepare($sqlItem);

            $sqlStock  = "UPDATE products SET stock = stock - :qty WHERE id = :product_id";
            $stmtStock = $this->db->prepare($sqlStock);

            foreach ($cartItems as $item) {
                $isRent    = (($item['type'] ?? 'buy') === 'rent');
                $months    = max(1, (int)($item['months'] ?? 1));
                $quantity  = max(1, (int)($item['quantity'] ?? 1));
                $startDate = $isRent ? date('Y-m-d') : null;
                $endDate   = $isRent ? date('Y-m-d', strtotime("+{$months} months")) : null;

                $stmtItem->execute([
                    ':order_id'   => $orderId,
                    ':product_id' => (int)$item['product_id'],
                    ':quantity'   => $quantity,
                    ':price'      => (float)$item['price'],
                    ':start_date' => $startDate,
                    ':end_date'   => $endDate
                ]);

                if (!$isRent) {
                    $stmtStock->execute([
                        ':qty'        => $quantity,
                        ':product_id' => (int)$item['product_id']
                    ]);
                }
            }

            $this->db->commit();
            return ['success' => true, 'order_id' => $orderId];
        } catch (Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            return ['success' => false, 'message' => 'Lỗi hệ thống khi lưu đơn hàng. Vui lòng thử lại!'];
        }
    }

    // 2. Đếm tổng số đơn hàng cho Admin (phục vụ lọc & phân trang)
    public function countOrdersAdmin($keyword = '', $orderType = '', $status = '') {
        $sql = "SELECT COUNT(*) 
                FROM orders o 
                JOIN users u ON o.user_id = u.id 
                WHERE 1=1";
        $params = [];

        if (!empty($keyword)) {
            $sql .= " AND (o.id LIKE :kw1 OR u.name LIKE :kw2 OR u.phone LIKE :kw3)";
            $params[':kw1'] = '%' . $keyword . '%';
            $params[':kw2'] = '%' . $keyword . '%';
            $params[':kw3'] = '%' . $keyword . '%';
        }

        if (!empty($orderType)) {
            $sql .= " AND o.order_type = :order_type";
            $params[':order_type'] = $orderType;
        }

        if (!empty($status)) {
            $sql .= " AND o.status = :status";
            $params[':status'] = $status;
        }

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val, PDO::PARAM_STR);
        }

        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    // 3. Lấy toàn bộ đơn hàng cho Admin (kèm tìm kiếm, bộ lọc & phân trang)
    public function getAllOrdersAdmin($keyword = '', $orderType = '', $status = '', $limit = null, $offset = 0) {
        $sql = "SELECT o.*, u.name AS customer_name, u.email AS customer_email, u.phone AS customer_phone 
                FROM orders o 
                JOIN users u ON o.user_id = u.id 
                WHERE 1=1";
        $params = [];

        if (!empty($keyword)) {
            $sql .= " AND (o.id LIKE :kw1 OR u.name LIKE :kw2 OR u.phone LIKE :kw3)";
            $params[':kw1'] = '%' . $keyword . '%';
            $params[':kw2'] = '%' . $keyword . '%';
            $params[':kw3'] = '%' . $keyword . '%';
        }

        if (!empty($orderType)) {
            $sql .= " AND o.order_type = :order_type";
            $params[':order_type'] = $orderType;
        }

        if (!empty($status)) {
            $sql .= " AND o.status = :status";
            $params[':status'] = $status;
        }

        $sql .= " ORDER BY o.id DESC";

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
        return $stmt->fetchAll();
    }

    // 4. Đếm tổng số lượt khách thuê thiết bị cho Admin (phục vụ lọc & phân trang)
    public function countRentersAdmin($keyword = '', $rentFilter = '') {
        $sql = "SELECT COUNT(*)
                FROM order_items oi
                JOIN orders o ON oi.order_id = o.id
                JOIN users u ON o.user_id = u.id
                JOIN products p ON oi.product_id = p.id
                WHERE oi.rental_end_date IS NOT NULL";
        $params = [];

        if (!empty($keyword)) {
            $cleanId = preg_replace('/[^0-9]/', '', $keyword);
            $sql .= " AND (
                o.id = :order_id
                OR u.name LIKE :kw1
                OR u.phone LIKE :kw2
                OR u.email LIKE :kw3
                OR p.name LIKE :kw4
                OR o.shipping_address LIKE :kw5
            )";
            $params[':order_id'] = ($cleanId !== '' && is_numeric($cleanId)) ? (int)$cleanId : 0;
            $params[':kw1']      = '%' . $keyword . '%';
            $params[':kw2']      = '%' . $keyword . '%';
            $params[':kw3']      = '%' . $keyword . '%';
            $params[':kw4']      = '%' . $keyword . '%';
            $params[':kw5']      = '%' . $keyword . '%';
        }

        if ($rentFilter === 'active') {
            $sql .= " AND o.status = 'shipping'";
        } elseif ($rentFilter === 'overdue') {
            $sql .= " AND o.status = 'shipping' AND oi.rental_end_date < CURDATE()";
        } elseif ($rentFilter === 'pending') {
            $sql .= " AND o.status IN ('pending', 'approved')";
        } elseif ($rentFilter === 'completed') {
            $sql .= " AND o.status = 'completed'";
        }

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $val) {
            $type = ($key === ':order_id') ? PDO::PARAM_INT : PDO::PARAM_STR;
            $stmt->bindValue($key, $val, $type);
        }

        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    // 5. Tra cứu danh sách khách thuê thiết bị (Admin - có phân trang)
    public function getRentersAdmin($keyword = '', $rentFilter = '', $limit = null, $offset = 0) {
        $sql = "SELECT oi.*, 
                       o.id AS order_id, 
                       o.user_id,
                       o.status, 
                       o.status AS order_status, 
                       o.shipping_address,
                       o.created_at AS order_date,
                       u.name AS renter_name,
                       u.name AS customer_name, 
                       u.phone AS renter_phone,
                       u.phone AS customer_phone, 
                       u.email AS renter_email,
                       u.email AS customer_email,
                       p.name AS product_name
                FROM order_items oi
                JOIN orders o ON oi.order_id = o.id
                JOIN users u ON o.user_id = u.id
                JOIN products p ON oi.product_id = p.id
                WHERE oi.rental_end_date IS NOT NULL";
        $params = [];

        if (!empty($keyword)) {
            $cleanId = preg_replace('/[^0-9]/', '', $keyword);
            $sql .= " AND (
                o.id = :order_id
                OR u.name LIKE :kw1
                OR u.phone LIKE :kw2
                OR u.email LIKE :kw3
                OR p.name LIKE :kw4
                OR o.shipping_address LIKE :kw5
            )";
            $params[':order_id'] = ($cleanId !== '' && is_numeric($cleanId)) ? (int)$cleanId : 0;
            $params[':kw1']      = '%' . $keyword . '%';
            $params[':kw2']      = '%' . $keyword . '%';
            $params[':kw3']      = '%' . $keyword . '%';
            $params[':kw4']      = '%' . $keyword . '%';
            $params[':kw5']      = '%' . $keyword . '%';
        }

        if ($rentFilter === 'active') {
            $sql .= " AND o.status = 'shipping'";
        } elseif ($rentFilter === 'overdue') {
            $sql .= " AND o.status = 'shipping' AND oi.rental_end_date < CURDATE()";
        } elseif ($rentFilter === 'pending') {
            $sql .= " AND o.status IN ('pending', 'approved')";
        } elseif ($rentFilter === 'completed') {
            $sql .= " AND o.status = 'completed'";
        }

        $sql .= " ORDER BY o.id DESC";

        if ($limit !== null) {
            $sql .= " LIMIT :limit OFFSET :offset";
        }

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $val) {
            $type = ($key === ':order_id') ? PDO::PARAM_INT : PDO::PARAM_STR;
            $stmt->bindValue($key, $val, $type);
        }

        if ($limit !== null) {
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        }

        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getAllOrders() {
        return $this->getAllOrdersAdmin();
    }

    public function getOrderById($id) {
        $sql = "SELECT o.*,
                       u.name AS customer_name,
                       u.email AS customer_email,
                       u.phone AS customer_phone,
                       v.code AS voucher_code,
                       v.discount_type AS voucher_discount_type,
                       v.discount_value AS voucher_discount_value
                FROM orders o
                JOIN users u ON o.user_id = u.id
                LEFT JOIN vouchers v ON o.voucher_id = v.id
                WHERE o.id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => (int)$id]);
        return $stmt->fetch();
    }

    public function getOrderItems($orderId) {
        $sql = "SELECT oi.*, p.name AS product_name 
                FROM order_items oi 
                JOIN products p ON oi.product_id = p.id 
                WHERE oi.order_id = :order_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':order_id' => (int)$orderId]);
        return $stmt->fetchAll();
    }

    public function updateStatus($orderId, $status) {
        $allowed = ['pending', 'approved', 'shipping', 'completed', 'cancelled'];
        if (!in_array($status, $allowed, true)) {
            return false;
        }
        $sql = "UPDATE orders SET status = :status WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':status' => $status,
            ':id'     => (int)$orderId
        ]);
    }

    // 6. Xóa đơn hàng (xóa chi tiết đơn trước rồi xóa đơn chính)
    public function deleteOrder($id) {
        try {
            $this->db->beginTransaction();

            $stmtItems = $this->db->prepare("DELETE FROM order_items WHERE order_id = :id");
            $stmtItems->execute([':id' => (int)$id]);

            $stmtOrder = $this->db->prepare("DELETE FROM orders WHERE id = :id");
            $stmtOrder->execute([':id' => (int)$id]);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    public function getOrdersByUserId($userId) {
        $sql = "SELECT * FROM orders WHERE user_id = :user_id ORDER BY id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => (int)$userId]);
        return $stmt->fetchAll();
    }

    // 7. Cập nhật kết quả thanh toán giả lập (Ngân hàng / MoMo)
    public function updatePaymentResult($orderId, $status, $paymentMethodLabel) {
        $allowed = ['pending', 'approved', 'shipping', 'completed', 'cancelled'];
        if (!in_array($status, $allowed, true)) {
            return false;
        }
        $sql = "UPDATE orders 
                SET status = :status, payment_method = :payment_method 
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':status'         => $status,
            ':payment_method' => $paymentMethodLabel,
            ':id'             => (int)$orderId
        ]);
    }
}