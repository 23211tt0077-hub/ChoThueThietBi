<?php
/**
 * @var string $pageTitle
 * @var array $order
 */
require_once __DIR__ . '/../layouts/header.php';

$itemsSubtotal = 0;
        if (!empty($items)) {
            foreach ($items as $it) {
                $itemsSubtotal += ((float)$it['price'] * (int)$it['quantity']);
            }
        }
        $finalPaid      = (float)($order['total_price'] ?? 0);
        $discountAmount = ($itemsSubtotal > $finalPaid) ? ($itemsSubtotal - $finalPaid) : 0;
?>

<style>
    .success-box {
        max-width: 600px;
        margin: 40px auto;
        background: #fff;
        padding: 40px 30px;
        border-radius: 10px;
        text-align: center;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }
    .success-icon {
        width: 70px;
        height: 70px;
        background: #27ae60;
        color: #fff;
        font-size: 36px;
        line-height: 70px;
        border-radius: 50%;
        margin: 0 auto 20px auto;
    }
    .order-meta {
        background: #f8f9fa;
        padding: 18px;
        border-radius: 8px;
        text-align: left;
        margin: 20px 0;
        font-size: 14px;
        line-height: 1.8;
    }
    .action-links {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-top: 25px;
        flex-wrap: wrap;
    }
    .btn-primary {
        padding: 11px 22px;
        background: #3498db;
        color: #fff;
        text-decoration: none;
        border-radius: 5px;
        font-weight: bold;
    }
    .btn-secondary {
        padding: 11px 22px;
        background: #ecf0f1;
        color: #2c3e50;
        text-decoration: none;
        border-radius: 5px;
        font-weight: bold;
    }
</style>


<div class="success-box">
    <div class="success-icon">✓</div>
    <h2 style="color: #27ae60; margin-bottom: 8px;">Đặt hàng thành công!</h2>
    <p style="color: #7f8c8d;">Cảm ơn bạn đã tin tưởng sử dụng dịch vụ của <strong>ChoThueThietBi Equipment</strong>. Nhân viên của chúng tôi sẽ sớm liên hệ xác nhận đơn hàng.</p>

    <div class="order-meta">
        <div><strong>Mã đơn hàng:</strong> #<?= $order['id'] ?></div>
        <div><strong>Hình thức:</strong> <?= ($order['order_type'] ?? '') === 'rent' ? 'Thuê thiết bị' : 'Mua sản phẩm' ?></div>
        <div><strong>Tổng thanh toán:</strong> <span style="color: #c0392b; font-weight: bold;"><?= number_format($order['total_price'] ?? 0) ?> VNĐ</span></div>
        <div><strong>Phương thức thanh toán:</strong> <?= htmlspecialchars($order['payment_method'] ?? '') ?></div>
        <div><strong>Thông tin giao / lắp đặt:</strong> <?= htmlspecialchars($order['shipping_address'] ?? '') ?></div>
    </div>

    <div class="action-links">
        <a href="/DOANBe1/order/detail/<?= $order['id'] ?>" class="btn-primary">Xem chi tiết đơn hàng</a>
        <a href="/DOANBe1/product" class="btn-secondary">Tiếp tục xem thiết bị</a>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>