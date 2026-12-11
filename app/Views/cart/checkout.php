<?php
/**
 * @var string $pageTitle
 * @var array $cart
 * @var float $totalAmount
 * @var array $user
 */
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="/DOANBe1/public/images/favicon.avif">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .checkout-container { display: flex; gap: 30px; }
        .form-section { flex: 1; border: 1px solid #ddd; padding: 20px; border-radius: 8px; }
        .summary-section { flex: 1; border: 1px solid #ddd; padding: 20px; border-radius: 8px; background: #fafafa; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, textarea, select { width: 100%; padding: 8px; box-sizing: border-box; }
        .btn-submit { width: 100%; padding: 12px; background: #28a745; color: white; border: none; font-size: 16px; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <h1><?= htmlspecialchars($pageTitle) ?></h1>

    <div class="checkout-container">
        <div class="form-section">
            <h3>Thông tin giao hàng & Nhận thiết bị</h3>
            <form action="/DOANBe1/checkout/process" method="POST">
                <div class="form-group">
                    <label>Họ và tên người nhận:</label>
                    <input type="text" value="<?= htmlspecialchars($user['name'] ?? '') ?>" readonly>
                </div>
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" readonly>
                </div>
                <div class="form-group">
                    <label>Địa chỉ nhận hàng / Lắp đặt thiết bị:</label>
                    <textarea name="address" rows="3" required placeholder="Nhập địa chỉ chi tiết..."></textarea>
                </div>
                <div class="form-group">
                    <label>Phương thức thanh toán:</label>
                    <select name="payment_method">
                        <option value="COD">Thanh toán khi nhận hàng (COD)</option>
                        <option value="BANK_TRANSFER">Chuyển khoản ngân hàng</option>
                    </select>
                </div>
                <button type="submit" class="btn-submit">Xác nhận đặt đơn</button>
            </form>
        </div>

        <div class="summary-section">
            <h3>Tóm tắt đơn hàng</h3>
            <ul>
                <?php foreach ($cart as $item): ?>
                    <li>
                        <strong><?= htmlspecialchars($item['name']) ?></strong>
                        (<?= $item['type'] === 'rent' ? 'Thuê ' . $item['months'] . ' tháng' : 'Mua' ?>) x <?= $item['quantity'] ?>
                        <br>
                        <span style="color: #666;"><?= number_format($item['subtotal']) ?> đ</span>
                    </li>
                    <hr>
                <?php endforeach; ?>
            </ul>
            <h2 style="color: #d9534f;">Tổng tiền: <?= number_format($totalAmount) ?> VNĐ</h2>
        </div>
    </div>
</body>
</html>