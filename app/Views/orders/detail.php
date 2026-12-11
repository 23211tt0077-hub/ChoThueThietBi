<?php
require_once __DIR__ . '/../layouts/header.php';
/**
 * @var array $order
 * @var array $items
 */
$itemsSubtotal = 0;
        foreach ($items as $it) {
            $itemsSubtotal += ((float)$it['price'] * (int)$it['quantity']);
        }
        $finalPaid      = (float)($order['total_price'] ?? 0);
        $discountAmount = ($itemsSubtotal > $finalPaid) ? ($itemsSubtotal - $finalPaid) : 0;
?>

<a href="/DOANBe1/order/history" style="text-decoration: none; color: #3498db;">← Quay lại lịch sử đơn hàng</a>
<h2 style="margin-top: 15px;">Chi tiết đơn hàng #<?= $order['id'] ?></h2>

<style>
    .card { background: white; padding: 20px; border-radius: 8px; margin-top: 15px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
    table { width: 100%; border-collapse: collapse; margin-top: 15px; }
    th, td { padding: 10px; border: 1px solid #eee; text-align: left; }
    th { background: #f8f9fa; }
</style>

<div class="card">
    <p><strong>Địa chỉ giao / Lắp đặt:</strong> <?= htmlspecialchars($order['shipping_address']) ?></p>
    <p><strong>Phương thức thanh toán:</strong> <?= htmlspecialchars($order['payment_method']) ?></p>
    <p><strong>Trạng thái:</strong> 
        <strong style="color: #e67e22;"><?= strtoupper($order['status']) ?></strong>
    </p>

    <h3 style="margin-top: 20px;">Danh sách sản phẩm / Thiết bị thuê</h3>
    <table>
        <thead>
            <tr>
                <th>Tên sản phẩm</th>
                <th>Số lượng</th>
                <th>Đơn giá</th>
                <th>Thời gian thuê</th>
                <th>Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($item['product_name']) ?></strong></td>
                    <td><?= $item['quantity'] ?></td>
                    <td><?= number_format($item['price']) ?> đ</td>
                    <td>
                        <?php if (!empty($item['rental_start_date'])): ?>
                            <span style="color: #e67e22;">
                                <?= date('d/m/Y', strtotime($item['rental_start_date'])) ?> 
                                đến 
                                <?= date('d/m/Y', strtotime($item['rental_end_date'])) ?>
                            </span>
                        <?php else: ?>
                            <em>Mua hẳn</em>
                        <?php endif; ?>
                    </td>
                    <td><strong><?= number_format($item['price'] * $item['quantity']) ?> đ</strong></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h3 style="text-align: right; color: #c0392b; margin-top: 20px;">Tổng tiền: <?= number_format($order['total_price']) ?> VNĐ</h3>
</div>

    <div style="text-align: right; margin-top: 20px; line-height: 1.8;">
        <?php if ($discountAmount > 0): ?>
            <div style="color: #555;">Tạm tính: <strong><?= number_format($itemsSubtotal) ?> VNĐ</strong></div>
            <div style="color: #27ae60; font-weight: bold;">
                Giảm giá Voucher<?= !empty($order['voucher_code']) ? ' (' . htmlspecialchars($order['voucher_code']) . ')' : '' ?>:
                -<?= number_format($discountAmount) ?> VNĐ
            </div>
        <?php endif; ?>
        <h3 style="color: #c0392b; margin: 6px 0 0 0;">Tổng thanh toán: <?= number_format($finalPaid) ?> VNĐ</h3>
    </div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>