<?php
require_once __DIR__ . '/../../config/Database.php';

class DashboardModel {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    // 1. Lấy các chỉ số thống kê tổng quan
    public function getStats() {
        // Doanh thu tổng, doanh thu bán & doanh thu cho thuê (không tính đơn hủy)
        $sqlRev = "SELECT 
                    COALESCE(SUM(total_price), 0) AS total_revenue,
                    COALESCE(SUM(CASE WHEN order_type = 'buy' THEN total_price ELSE 0 END), 0) AS buy_revenue,
                    COALESCE(SUM(CASE WHEN order_type = 'rent' THEN total_price ELSE 0 END), 0) AS rent_revenue,
                    COUNT(*) AS valid_orders
                   FROM orders WHERE status != 'cancelled'";
        $rev = $this->db->query($sqlRev)->fetch();

        // Số thiết bị / hợp đồng đang cho thuê
        $sqlRentals = "SELECT COUNT(*) AS active_rentals 
                       FROM order_items oi
                       JOIN orders o ON oi.order_id = o.id
                       WHERE o.order_type = 'rent' AND o.status = 'shipping'";
        $rentals = $this->db->query($sqlRentals)->fetch();

        // Đơn hàng chờ duyệt
        $sqlPending = "SELECT COUNT(*) AS pending_orders FROM orders WHERE status = 'pending'";
        $pending = $this->db->query($sqlPending)->fetch();

        // Tổng số thiết bị & số thiết bị sắp hết hàng (stock <= 5)
        $sqlProducts = "SELECT 
                            COUNT(*) AS total_products,
                            COALESCE(SUM(CASE WHEN stock <= 5 THEN 1 ELSE 0 END), 0) AS low_stock_count
                        FROM products";
        $products = $this->db->query($sqlProducts)->fetch();

        // Tổng số khách hàng
        $sqlUsers = "SELECT COUNT(*) AS total_customers FROM users WHERE role = 'customer'";
        $users = $this->db->query($sqlUsers)->fetch();

        return [
            'total_revenue'   => (float)($rev['total_revenue'] ?? 0),
            'buy_revenue'     => (float)($rev['buy_revenue'] ?? 0),
            'rent_revenue'    => (float)($rev['rent_revenue'] ?? 0),
            'valid_orders'    => (int)($rev['valid_orders'] ?? 0),
            'active_rentals'  => (int)($rentals['active_rentals'] ?? 0),
            'pending_orders'  => (int)($pending['pending_orders'] ?? 0),
            'total_products'  => (int)($products['total_products'] ?? 0),
            'low_stock_count' => (int)($products['low_stock_count'] ?? 0),
            'total_customers' => (int)($users['total_customers'] ?? 0),
        ];
    }

    // 2. Thống kê số lượng đơn theo từng trạng thái
    public function getOrderStatusBreakdown() {
        $sql = "SELECT status, COUNT(*) AS total FROM orders GROUP BY status";
        $rows = $this->db->query($sql)->fetchAll();

        $counts = [
            'pending'   => 0,
            'approved'  => 0,
            'shipping'  => 0,
            'completed' => 0,
            'cancelled' => 0
        ];

        foreach ($rows as $r) {
            if (isset($counts[$r['status']])) {
                $counts[$r['status']] = (int)$r['total'];
            }
        }
        return $counts;
    }

    // 3. Lấy danh sách thiết bị sắp hết hàng (tồn kho <= 5)
    public function getLowStockProducts($limit = 5) {
        $sql = "SELECT p.id, p.name, p.stock, c.name AS category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.stock <= 5 
                ORDER BY p.stock ASC, p.id DESC 
                LIMIT :limit";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // 4. Lấy danh sách đơn hàng mới nhất
    public function getRecentOrders($limit = 6) {
        $sql = "SELECT o.*, u.name AS customer_name, u.email AS customer_email 
                FROM orders o 
                JOIN users u ON o.user_id = u.id 
                ORDER BY o.id DESC 
                LIMIT :limit";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}