<?php
/**
 * @var string $pageTitle
 * @var array|null $currentUser
 * @var array $stats
 * @var array $statusBreakdown
 * @var array $lowStockProducts
 * @var array $recentOrders
 */

$totalRev = (float)($stats['total_revenue'] ?? 0);
$buyRev   = (float)($stats['buy_revenue'] ?? 0);
$rentRev  = (float)($stats['rent_revenue'] ?? 0);

$buyPercent  = $totalRev > 0 ? round(($buyRev / $totalRev) * 100, 1) : 0;
$rentPercent = $totalRev > 0 ? round(100 - $buyPercent, 1) : 0;

$totalAllOrders = array_sum($statusBreakdown ?? []);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="/DOANBe1/public/images/favicon.avif">
    <title><?= htmlspecialchars($pageTitle ?? 'Bảng điều khiển') ?></title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; margin: 0; background: #f4f6f9; color: #2c3e50; }
        
        /* Sidebar Admin đồng bộ */
        .sidebar { width: 230px; background: #1e272e; height: 100vh; position: fixed; color: white; padding-top: 20px; }
        .sidebar h2 { text-align: center; font-size: 18px; color: #3498db; margin-bottom: 25px; letter-spacing: 1px; }
        .sidebar a { display: block; color: #d2dae2; padding: 13px 20px; text-decoration: none; border-bottom: 1px solid #2f3640; font-size: 14px; transition: 0.2s; }
        .sidebar a:hover, .sidebar a.active { background: #2f3640; color: #3498db; border-left: 4px solid #3498db; }

        .main-content { margin-left: 230px; padding: 30px; }

        /* Top Header */
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 15px; }
        .top-bar h1 { margin: 0; font-size: 24px; color: #1e272e; }
        .quick-actions { display: flex; gap: 10px; flex-wrap: wrap; }
        .btn-quick { padding: 9px 16px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: 600; color: white; transition: 0.2s; }
        .btn-green { background: #27ae60; }
        .btn-green:hover { background: #219150; }
        .btn-blue { background: #2980b9; }
        .btn-blue:hover { background: #1f6391; }

        /* 4 Thẻ KPI */
        .kpi-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 25px; }
        @media (max-width: 1100px) { .kpi-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 600px) { .kpi-grid { grid-template-columns: 1fr; } }

        .kpi-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border-top: 4px solid #3498db;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .kpi-card.kpi-revenue { border-top-color: #27ae60; }
        .kpi-card.kpi-pending { border-top-color: #f39c12; }
        .kpi-card.kpi-rental  { border-top-color: #e67e22; }
        .kpi-card.kpi-stock   { border-top-color: #8e44ad; }

        .kpi-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }
        .kpi-title { font-size: 13px; font-weight: 600; color: #7f8c8d; text-transform: uppercase; letter-spacing: 0.4px; }
        .kpi-icon { font-size: 20px; }
        .kpi-value { font-size: 24px; font-weight: 700; color: #1e272e; margin-bottom: 8px; }
        .kpi-footer { font-size: 12px; color: #7f8c8d; display: flex; justify-content: space-between; align-items: center; }
        .kpi-footer a { color: #2980b9; text-decoration: none; font-weight: 600; }

        /* Hàng giữa: Biểu đồ tỷ trọng & Cảnh báo kho */
        .middle-grid { display: grid; grid-template-columns: 1.15fr 1fr; gap: 20px; margin-bottom: 25px; }
        @media (max-width: 1000px) { .middle-grid { grid-template-columns: 1fr; } }

        .panel-card { background: white; padding: 22px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        .panel-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; padding-bottom: 10px; border-bottom: 2px solid #f1f2f6; }
        .panel-header h3 { margin: 0; font-size: 16px; color: #1e272e; }
        .panel-header a { font-size: 13px; color: #2980b9; text-decoration: none; font-weight: 600; }

        /* Thanh tỷ trọng Mua vs Thuê */
        .split-bar { display: flex; height: 14px; border-radius: 7px; overflow: hidden; background: #ecf0f1; margin: 12px 0; }
        .split-buy { background: #3498db; transition: width 0.4s; }
        .split-rent { background: #e67e22; transition: width 0.4s; }
        .split-legend { display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 20px; }
        .dot { display: inline-block; width: 10px; height: 10px; border-radius: 50%; margin-right: 6px; }

        /* Thanh trạng thái đơn hàng */
        .status-row { margin-bottom: 12px; }
        .status-row-top { display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 5px; font-weight: 600; }
        .progress-track { height: 8px; background: #f1f2f6; border-radius: 4px; overflow: hidden; }
        .progress-fill { height: 100%; border-radius: 4px; }

        /* Bảng dữ liệu */
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 14px; border-bottom: 1px solid #f1f2f6; text-align: left; font-size: 13.5px; vertical-align: middle; }
        th { background: #2f3640; color: white; font-weight: 600; font-size: 12.5px; text-transform: uppercase; letter-spacing: 0.4px; }
        tr:hover { background: #f8fbff; }

        .type-badge { display: inline-block; padding: 3px 9px; border-radius: 12px; font-size: 11.5px; font-weight: 600; }
        .type-buy { background: #eaf2f8; color: #2980b9; }
        .type-rent { background: #fef5e7; color: #d35400; }

        .status-badge { display: inline-block; padding: 4px 9px; border-radius: 4px; font-size: 11.5px; font-weight: 600; }
        .bg-pending { background: #fff3cd; color: #856404; }
        .bg-approved { background: #d1ecf1; color: #0c5460; }
        .bg-shipping { background: #cce5ff; color: #004085; }
        .bg-completed { background: #d4edda; color: #155724; }
        .bg-cancelled { background: #f8d7da; color: #721c24; }

        .stock-badge { padding: 3px 8px; border-radius: 4px; font-size: 12px; font-weight: 700; }
        .stock-zero { background: #f8d7da; color: #721c24; }
        .stock-low { background: #fff3cd; color: #856404; }

        .btn-sm { padding: 5px 11px; background: #2980b9; color: white; text-decoration: none; border-radius: 4px; font-size: 12px; font-weight: 600; }
        .btn-sm:hover { background: #1f6391; }
    </style>
</head>
<body>
<div class="sidebar">
            <h2>ADMIN</h2>
            <a href="/DOANBe1/admindashboard" class="active">📊 Bảng điều khiển</a>
            <a href="/DOANBe1/adminproduct">📦 Quản lý sản phẩm</a>
            <a href="/DOANBe1/admincategory">📂 Quản lý danh mục</a>
            <a href="/DOANBe1/adminbanner">🖼️ Quản lý Banner</a>
            <a href="/DOANBe1/adminservice">🛠️ Quản lý gói dịch vụ</a>
            <a href="/DOANBe1/adminorder">🧾 Quản lý đơn hàng</a>
            <a href="/DOANBe1/adminvoucher">🎟 Voucher</a>
            <a href="/DOANBe1/adminreview">⭐ Quản lý đánh giá</a>
            <a href="/DOANBe1/adminsupport">💬 Hỗ trợ khách hàng</a>
            <a href="/DOANBe1/adminserial">🔢 Quản lý số Seri</a>
            <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
        <a href="/DOANBe1/adminuser">👥 Quản lý người dùng</a>
        <?php endif; ?>
            <a href="/DOANBe1/" target="_blank">🌐 Xem trang chủ</a>
            <a href="/DOANBe1/auth/logout" style="color: #ff7675;">🚪 Đăng xuất</a>
    </div>
        <a href="/DOANBe1/" target="_blank">🌐 Xem trang chủ</a>
        <a href="/DOANBe1/auth/logout" style="color: #ff7675;">🚪 Đăng xuất</a>
    </div>

    <div class="main-content">
        <!-- Header chào mừng & thao tác nhanh -->
        <div class="top-bar">
            <div>
                <h1><?= htmlspecialchars($pageTitle ?? 'Bảng điều khiển tổng quan') ?></h1>
                <small style="color: #7f8c8d;">
                    Xin chào, <strong><?= htmlspecialchars($currentUser['name'] ?? 'Quản trị viên') ?></strong> — Hệ thống quản lý bán & cho thuê thiết bị ChoThueThietBi
                </small>
            </div>
            <div class="quick-actions">
                <a href="/DOANBe1/adminproduct/create" class="btn-quick btn-green">+ Thêm thiết bị</a>
                <a href="/DOANBe1/adminorder?status=pending" class="btn-quick btn-blue">Duyệt đơn chờ (<?= (int)($stats['pending_orders'] ?? 0) ?>)</a>
            </div>
        </div>

        <!-- 4 Thẻ KPI -->
        <div class="kpi-grid">
            <div class="kpi-card kpi-revenue">
                <div>
                    <div class="kpi-header">
                        <span class="kpi-title">Tổng doanh thu</span>
                        <span class="kpi-icon">💰</span>
                    </div>
                    <div class="kpi-value" style="color: #27ae60;"><?= number_format($totalRev) ?> đ</div>
                </div>
                <div class="kpi-footer">
                    <span>Từ <?= (int)($stats['valid_orders'] ?? 0) ?> đơn hợp lệ</span>
                    <a href="/DOANBe1/adminorder">Chi tiết →</a>
                </div>
            </div>

            <div class="kpi-card kpi-pending">
                <div>
                    <div class="kpi-header">
                        <span class="kpi-title">Đơn hàng chờ duyệt</span>
                        <span class="kpi-icon">⏳</span>
                    </div>
                    <div class="kpi-value" style="color: #d35400;"><?= (int)($stats['pending_orders'] ?? 0) ?> đơn</div>
                </div>
                <div class="kpi-footer">
                    <span>Cần xác nhận sớm</span>
                    <a href="/DOANBe1/adminorder?status=pending">Xử lý ngay →</a>
                </div>
            </div>

            <div class="kpi-card kpi-rental">
                <div>
                    <div class="kpi-header">
                        <span class="kpi-title">Hợp đồng đang thuê</span>
                        <span class="kpi-icon">📋</span>
                    </div>
                    <div class="kpi-value"><?= (int)($stats['active_rentals'] ?? 0) ?> thiết bị</div>
                </div>
                <div class="kpi-footer">
                    <span>Đang bàn giao khách</span>
                    <a href="/DOANBe1/adminorder?order_type=rent&status=shipping">Theo dõi →</a>
                </div>
            </div>

            <div class="kpi-card kpi-stock">
                <div>
                    <div class="kpi-header">
                        <span class="kpi-title">Thiết bị & Khách hàng</span>
                        <span class="kpi-icon">📦</span>
                    </div>
                    <div class="kpi-value"><?= (int)($stats['total_products'] ?? 0) ?> SP</div>
                </div>
                <div class="kpi-footer">
                    <span><?= (int)($stats['total_customers'] ?? 0) ?> khách hàng</span>
                    <a href="/DOANBe1/adminproduct">Kho hàng →</a>
                </div>
            </div>
        </div>

        <!-- Hàng giữa: Phân tích doanh thu/đơn hàng & Cảnh báo tồn kho -->
        <div class="middle-grid">
            <div class="panel-card">
                <div class="panel-header">
                    <h3>Cơ cấu doanh thu & Tiến độ đơn hàng</h3>
                </div>

                <!-- Tỷ trọng Mua vs Thuê -->
                <div style="font-size: 13px; font-weight: 600; color: #34495e;">Tỷ trọng doanh thu Mua hẳn / Cho thuê:</div>
                <div class="split-bar">
                    <div class="split-buy" style="width: <?= $buyPercent ?>%;" title="Mua hẳn: <?= $buyPercent ?>%"></div>
                    <div class="split-rent" style="width: <?= $rentPercent ?>%;" title="Cho thuê: <?= $rentPercent ?>%"></div>
                </div>
                <div class="split-legend">
                    <div><span class="dot" style="background: #3498db;"></span>Mua hẳn: <strong><?= number_format($buyRev) ?> đ</strong> (<?= $buyPercent ?>%)</div>
                    <div><span class="dot" style="background: #e67e22;"></span>Cho thuê: <strong><?= number_format($rentRev) ?> đ</strong> (<?= $rentPercent ?>%)</div>
                </div>

                <!-- Phân bổ trạng thái đơn -->
                <?php
                    $statusItems = [
                        ['label' => 'Chờ duyệt', 'count' => $statusBreakdown['pending'] ?? 0, 'color' => '#f39c12'],
                        ['label' => 'Đã duyệt', 'count' => $statusBreakdown['approved'] ?? 0, 'color' => '#17a2b8'],
                        ['label' => 'Đang giao / Cho thuê', 'count' => $statusBreakdown['shipping'] ?? 0, 'color' => '#3498db'],
                        ['label' => 'Hoàn thành', 'count' => $statusBreakdown['completed'] ?? 0, 'color' => '#27ae60'],
                        ['label' => 'Đã hủy', 'count' => $statusBreakdown['cancelled'] ?? 0, 'color' => '#e74c3c'],
                    ];
                ?>
                <?php foreach ($statusItems as $si): ?>
                    <?php $pct = $totalAllOrders > 0 ? round(($si['count'] / $totalAllOrders) * 100) : 0; ?>
                    <div class="status-row">
                        <div class="status-row-top">
                            <span><?= $si['label'] ?></span>
                            <span><?= $si['count'] ?> đơn (<?= $pct ?>%)</span>
                        </div>
                        <div class="progress-track">
                            <div class="progress-fill" style="width: <?= $pct ?>%; background: <?= $si['color'] ?>;"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Cảnh báo tồn kho thấp -->
            <div class="panel-card">
                <div class="panel-header">
                    <h3>⚠️ Thiết bị sắp hết hàng (≤ 5 cái)</h3>
                    <a href="/DOANBe1/adminproduct">Quản lý kho →</a>
                </div>

                <?php if (!empty($lowStockProducts)): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Thiết bị</th>
                                <th>Tồn kho</th>
                                <th style="width: 80px;">Cập nhật</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($lowStockProducts as $lp): ?>
                                <?php $st = (int)($lp['stock'] ?? 0); ?>
                                <tr>
                                    <td>
                                        <div style="font-weight: 600; color: #2c3e50;"><?= htmlspecialchars($lp['name']) ?></div>
                                        <small style="color: #7f8c8d;"><?= htmlspecialchars($lp['category_name'] ?? 'Chưa phân loại') ?></small>
                                    </td>
                                    <td>
                                        <?php if ($st === 0): ?>
                                            <span class="stock-badge stock-zero">Hết hàng (0)</span>
                                        <?php else: ?>
                                            <span class="stock-badge stock-low">Còn <?= $st ?> cái</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="/DOANBe1/adminproduct/edit/<?= $lp['id'] ?>" class="btn-sm">Nhập</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div style="text-align: center; padding: 45px 15px; color: #27ae60; font-weight: 600;">
                        ✓ Tất cả thiết bị trong kho đều đang có số lượng ổn định.
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Bảng đơn hàng mới nhất -->
        <div class="panel-card">
            <div class="panel-header">
                <h3>Đơn hàng & Hợp đồng thuê mới nhất</h3>
                <a href="/DOANBe1/adminorder">Xem tất cả đơn hàng →</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th style="width: 75px;">Mã đơn</th>
                        <th>Khách hàng</th>
                        <th>Loại hình</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th>Ngày đặt</th>
                        <th style="width: 100px;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($recentOrders)): ?>
                        <?php foreach ($recentOrders as $o): ?>
                            <?php
                                $statusMap = [
                                    'pending'   => ['Chờ duyệt', 'bg-pending'],
                                    'approved'  => ['Đã duyệt', 'bg-approved'],
                                    'shipping'  => ['Đang giao / Thuê', 'bg-shipping'],
                                    'completed' => ['Hoàn thành', 'bg-completed'],
                                    'cancelled' => ['Đã hủy', 'bg-cancelled']
                                ];
                                $st = $statusMap[$o['status'] ?? 'pending'] ?? [$o['status'], 'bg-pending'];
                            ?>
                            <tr>
                                <td><strong>#<?= $o['id'] ?></strong></td>
                                <td>
                                    <div style="font-weight: 600;"><?= htmlspecialchars($o['customer_name'] ?? '') ?></div>
                                    <small style="color: #7f8c8d;"><?= htmlspecialchars($o['customer_email'] ?? '') ?></small>
                                </td>
                                <td>
                                    <?php if (($o['order_type'] ?? '') === 'rent'): ?>
                                        <span class="type-badge type-rent">Thuê thiết bị</span>
                                    <?php else: ?>
                                        <span class="type-badge type-buy">Mua sản phẩm</span>
                                    <?php endif; ?>
                                </td>
                                <td><strong style="color: #c0392b;"><?= number_format($o['total_price'] ?? 0) ?> đ</strong></td>
                                <td><span class="status-badge <?= $st[1] ?>"><?= $st[0] ?></span></td>
                                <td style="font-size: 13px; color: #57606f;">
                                    <?= !empty($o['created_at']) ? date('d/m/Y H:i', strtotime($o['created_at'])) : '' ?>
                                </td>
                                <td>
                                    <a href="/DOANBe1/adminorder/detail/<?= $o['id'] ?>" class="btn-sm">Chi tiết</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 25px; color: #7f8c8d;">Chưa có đơn hàng nào trong hệ thống.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>