<?php
/**
 * @var string $pageTitle
 * @var array $order
 * @var array $items
 */
$itemsSubtotal = 0;
                if (!empty($items)) {
                    foreach ($items as $it) {
                        $itemsSubtotal += ((float)$it['price'] * (int)$it['quantity']);
                    }
                }
                $finalPaid      = (float)($order['total_price'] ?? 0);
                $discountAmount = ($itemsSubtotal > $finalPaid) ? ($itemsSubtotal - $finalPaid) : 0;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="/DOANBe1/public/images/favicon.avif">
    <title><?= htmlspecialchars($pageTitle ?? 'Chi tiết đơn hàng') ?></title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; margin: 0; background: #f4f6f9; color: #2c3e50; }
        
        /* Sidebar Admin đồng bộ */
        .sidebar { width: 230px; background: #1e272e; height: 100vh; position: fixed; color: white; padding-top: 20px; }
        .sidebar h2 { text-align: center; font-size: 18px; color: #3498db; margin-bottom: 25px; letter-spacing: 1px; }
        .sidebar a { display: block; color: #d2dae2; padding: 13px 20px; text-decoration: none; border-bottom: 1px solid #2f3640; font-size: 14px; transition: 0.2s; }
        .sidebar a:hover, .sidebar a.active { background: #2f3640; color: #3498db; border-left: 4px solid #3498db; }

        .main-content { margin-left: 230px; padding: 30px; }

        .top-actions { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px; }
        .btn-back { color: #2980b9; text-decoration: none; font-weight: 600; font-size: 14px; }
        .btn-print { padding: 8px 16px; background: #34495e; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 13px; font-weight: 600; }
        .btn-print:hover { background: #2c3e50; }

        .alert-success { background: #d4edda; color: #155724; padding: 12px 16px; border-radius: 6px; border-left: 4px solid #28a745; margin-bottom: 20px; font-size: 14px; }

        .grid-2 { display: grid; grid-template-columns: 1.2fr 1fr; gap: 20px; margin-bottom: 25px; }
        @media (max-width: 900px) { .grid-2 { grid-template-columns: 1fr; } }

        .card { background: white; padding: 24px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .card h3 { margin-top: 0; margin-bottom: 16px; padding-bottom: 10px; border-bottom: 2px solid #f1f2f6; font-size: 17px; color: #1e272e; }
        .info-row { margin-bottom: 10px; font-size: 14px; line-height: 1.6; }
        .info-label { font-weight: 600; color: #57606f; display: inline-block; width: 150px; }

        .status-form select { width: 100%; padding: 10px 12px; border: 1px solid #dcdde1; border-radius: 5px; font-size: 14px; margin-bottom: 15px; }
        .btn-update { width: 100%; padding: 11px; background: #27ae60; color: white; border: none; border-radius: 5px; font-size: 14px; font-weight: 600; cursor: pointer; }
        .btn-update:hover { background: #219150; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 13px 15px; border-bottom: 1px solid #f1f2f6; text-align: left; font-size: 14px; }
        th { background: #2f3640; color: white; font-size: 13px; text-transform: uppercase; }

        .total-footer { display: flex; justify-content: flex-end; align-items: center; margin-top: 20px; padding-top: 15px; border-top: 2px solid #f1f2f6; gap: 15px; }

        @media print {
            .sidebar, .top-actions, .status-card, .alert-success { display: none !important; }
            .main-content { margin-left: 0; padding: 0; }
            .grid-2 { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>ADMIN</h2>
        <a href="/DOANBe1/admindashboard">📊 Bảng điều khiển</a>
        <a href="/DOANBe1/adminproduct">📦 Quản lý sản phẩm</a>
        <a href="/DOANBe1/admincategory">📂 Quản lý danh mục</a>
        <a href="/DOANBe1/adminorder" class="active">🧾 Quản lý đơn hàng</a>
        <a href="/DOANBe1/adminuser">👥 Quản lý người dùng</a>
        <a href="/DOANBe1/product" target="_blank">🌐 Xem trang web</a>
        <a href="/DOANBe1/auth/logout" style="color: #ff7675;">🚪 Đăng xuất</a>
    </div>

    <div class="main-content">
        <div class="top-actions">
            <a href="/DOANBe1/adminorder" class="btn-back">← Quay lại danh sách đơn hàng</a>
            <button type="button" class="btn-print" onclick="window.print()">🖨️ In phiếu đơn hàng</button>
        </div>

        <h1 style="margin-top: 0; margin-bottom: 20px; font-size: 24px;">
            Chi tiết đơn hàng #<?= $order['id'] ?? '' ?>
            <small style="font-size: 14px; color: #7f8c8d; font-weight: normal;">
                (Đặt lúc: <?= !empty($order['created_at']) ? date('d/m/Y H:i', strtotime($order['created_at'])) : '' ?>)
            </small>
        </h1>

        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'updated'): ?>
            <div class="alert-success">✓ Đã cập nhật trạng thái đơn hàng thành công!</div>
        <?php endif; ?>

        <div class="grid-2">
            <!-- Thông tin khách hàng & giao nhận -->
            <div class="card">
                <h3>Thông tin khách hàng & Bàn giao</h3>
                <div class="info-row"><span class="info-label">Tài khoản đặt:</span> <strong><?= htmlspecialchars($order['customer_name'] ?? '') ?></strong></div>
                <div class="info-row"><span class="info-label">Email liên hệ:</span> <?= htmlspecialchars($order['customer_email'] ?? '') ?></div>
                <div class="info-row"><span class="info-label">Loại giao dịch:</span> 
                    <strong><?= ($order['order_type'] ?? '') === 'rent' ? 'Hợp đồng cho thuê thiết bị' : 'Đơn mua bán thiết bị' ?></strong>
                </div>
                <div class="info-row"><span class="info-label">Thanh toán:</span> <?= htmlspecialchars($order['payment_method'] ?? '') ?></div>
                <div class="info-row"><span class="info-label">Chi tiết nhận hàng:</span><br>
                    <div style="background: #f8f9fa; padding: 10px 12px; border-radius: 5px; margin-top: 6px; border-left: 3px solid #3498db;">
                        <?= htmlspecialchars($order['shipping_address'] ?? '') ?>
                    </div>
                </div>
            </div>

            <!-- Cập nhật trạng thái xử lý -->
            <div class="card status-card">
                <h3>Xử lý trạng thái đơn hàng</h3>
                <form action="/DOANBe1/adminorder/updateStatus" method="POST" class="status-form">
                    <input type="hidden" name="order_id" value="<?= $order['id'] ?? 0 ?>">
                    
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">Trạng thái hiện tại:</label>
                    <select name="status">
                        <option value="pending" <?= ($order['status'] ?? '') === 'pending' ? 'selected' : '' ?>>1. Chờ duyệt đơn</option>
                        <option value="approved" <?= ($order['status'] ?? '') === 'approved' ? 'selected' : '' ?>>2. Đã duyệt & Chuẩn bị thiết bị</option>
                        <option value="shipping" <?= ($order['status'] ?? '') === 'shipping' ? 'selected' : '' ?>>3. Đang giao hàng / Đang cho thuê</option>
                        <option value="completed" <?= ($order['status'] ?? '') === 'completed' ? 'selected' : '' ?>>4. Hoàn thành (Đã thu hồi / Đã thanh toán)</option>
                        <option value="cancelled" <?= ($order['status'] ?? '') === 'cancelled' ? 'selected' : '' ?>>5. Hủy đơn hàng</option>
                    </select>

                    <button type="submit" class="btn-update">Lưu trạng thái mới</button>
                </form>
            </div>
        </div>

        <!-- Danh sách sản phẩm / thiết bị trong đơn -->
        <div class="card">
            <h3>Danh sách thiết bị trong đơn hàng</h3>
            <table>
                <thead>
                    <tr>
                        <th>Tên thiết bị / Sản phẩm</th>
                        <th style="width: 100px;">Số lượng</th>
                        <th>Đơn giá</th>
                        <th>Thời hạn thuê</th>
                        <th style="text-align: right;">Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($items)): ?>
                        <?php foreach ($items as $item): ?>
                            <?php $subtotal = ($item['price'] ?? 0) * ($item['quantity'] ?? 1); ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($item['product_name'] ?? '') ?></strong></td>
                                <td><?= (int)($item['quantity'] ?? 1) ?></td>
                                <td><?= number_format($item['price'] ?? 0) ?> đ</td>
                                <td>
                                    <?php if (!empty($item['rental_start_date'])): ?>
                                        <span style="color: #d35400; font-weight: 600;">
                                            <?= date('d/m/Y', strtotime($item['rental_start_date'])) ?> → <?= date('d/m/Y', strtotime($item['rental_end_date'])) ?>
                                        </span>
                                    <?php else: ?>
                                        <span style="color: #7f8c8d;">Mua sở hữu vĩnh viễn</span>
                                    <?php endif; ?>
                                </td>
                                <td style="text-align: right;"><strong><?= number_format($subtotal) ?> đ</strong></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" style="text-align: center; color: #7f8c8d;">Không có dữ liệu thiết bị.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <div class="total-footer" style="flex-direction: column; align-items: flex-end; gap: 6px;">
                <?php if ($discountAmount > 0): ?>
                    <div style="font-size: 14px; color: #57606f;">
                        Tạm tính: <strong><?= number_format($itemsSubtotal) ?> VNĐ</strong>
                    </div>
                    <div style="font-size: 14px; color: #27ae60; font-weight: 600;">
                        Giảm giá Voucher<?= !empty($order['voucher_code']) ? ' (' . htmlspecialchars($order['voucher_code']) . ')' : '' ?>:
                        -<?= number_format($discountAmount) ?> VNĐ
                    </div>
                <?php endif; ?>
                <div>
                    <span style="font-size: 16px; color: #57606f; margin-right: 10px;">Tổng giá trị đơn hàng:</span>
                    <span style="font-size: 24px; font-weight: bold; color: #c0392b;"><?= number_format($finalPaid) ?> VNĐ</span>
                </div>
            </div>
        </div>
    </div>
</body>
</html>