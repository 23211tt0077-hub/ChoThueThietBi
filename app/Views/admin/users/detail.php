<?php
/**
 * @var string $pageTitle
 * @var array $user
 * @var array $orders
 * @var float|int $totalSpent
 * @var array|null $currentUser
 */
$isSelf      = ($currentUser && (int)$currentUser['id'] === (int)($user['id'] ?? 0));
$firstLetter = mb_strtoupper(mb_substr(trim($user['name'] ?? 'U'), 0, 1, 'UTF-8'), 'UTF-8');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="/DOANBe1/public/images/favicon.avif">
    <title><?= htmlspecialchars($pageTitle ?? 'Chi tiết người dùng') ?></title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; margin: 0; background: #f4f6f9; color: #2c3e50; }
        .sidebar { width: 230px; background: #1e272e; height: 100vh; position: fixed; color: white; padding-top: 20px; }
        .sidebar h2 { text-align: center; font-size: 18px; color: #3498db; margin-bottom: 25px; }
        .sidebar a { display: block; color: #d2dae2; padding: 13px 20px; text-decoration: none; border-bottom: 1px solid #2f3640; font-size: 14px; }
        .sidebar a:hover, .sidebar a.active { background: #2f3640; color: #3498db; }

        .main-content { margin-left: 230px; padding: 30px; }
        .btn-back { display: inline-block; margin-bottom: 18px; color: #2980b9; text-decoration: none; font-weight: 600; font-size: 14px; }

        .detail-grid { display: grid; grid-template-columns: 340px 1fr; gap: 25px; align-items: start; }
        @media (max-width: 950px) { .detail-grid { grid-template-columns: 1fr; } }

        .card { background: white; padding: 24px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); margin-bottom: 20px; }
        .card h3 { margin-top: 0; margin-bottom: 16px; padding-bottom: 10px; border-bottom: 2px solid #f1f2f6; font-size: 17px; }

        .avatar-xl {
            width: 76px; height: 76px; border-radius: 50%; background: #2980b9; color: white;
            font-size: 30px; font-weight: bold; display: flex; align-items: center; justify-content: center; margin: 0 auto 14px auto;
        }
        .info-item { padding: 10px 0; border-bottom: 1px solid #f1f2f6; font-size: 14px; }
        .info-item strong { display: inline-block; width: 125px; color: #57606f; }

        .kpi-mini-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px; }
        .kpi-mini { background: white; padding: 18px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); border-left: 4px solid #3498db; }
        .kpi-mini.green { border-left-color: #27ae60; }

        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 14px; border-bottom: 1px solid #f1f2f6; text-align: left; font-size: 13.5px; }
        th { background: #2f3640; color: white; font-size: 12.5px; text-transform: uppercase; }
        .status-badge { display: inline-block; padding: 4px 9px; border-radius: 4px; font-size: 11.5px; font-weight: 600; }
        .bg-pending { background: #fff3cd; color: #856404; }
        .bg-approved { background: #d1ecf1; color: #0c5460; }
        .bg-shipping { background: #cce5ff; color: #004085; }
        .bg-completed { background: #d4edda; color: #155724; }
        .bg-cancelled { background: #f8d7da; color: #721c24; }
        .btn-view { padding: 5px 11px; background: #2980b9; color: white; text-decoration: none; border-radius: 4px; font-size: 12px; font-weight: 600; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>ADMIN</h2>
        <a href="/DOANBe1/admindashboard">📊 Bảng điều khiển</a>
        <a href="/DOANBe1/adminproduct">📦 Quản lý sản phẩm</a>
        <a href="/DOANBe1/admincategory">📂 Quản lý danh mục</a>
        <a href="/DOANBe1/adminbanner">🖼️ Quản lý Banner</a>
        <a href="/DOANBe1/adminservice">🛠️ Quản lý gói dịch vụ</a>
        <a href="/DOANBe1/adminorder">🧾 Quản lý đơn hàng</a>
        <a href="/DOANBe1/adminuser" class="active">👥 Quản lý người dùng</a>
        <a href="/DOANBe1/auth/logout" style="color: #ff7675;">🚪 Đăng xuất</a>
    </div>

    <div class="main-content">
        <a href="/DOANBe1/adminuser" class="btn-back">← Quay lại danh sách người dùng</a>

        <div class="detail-grid">
            <!-- Hồ sơ chi tiết -->
            <div class="card">
                <div class="avatar-xl"><?= htmlspecialchars($firstLetter) ?></div>
                <h3 style="text-align: center; border: none; margin-bottom: 5px;"><?= htmlspecialchars($user['name'] ?? '') ?></h3>
                <div style="text-align: center; color: #7f8c8d; font-size: 13px; margin-bottom: 18px;">ID Thành viên: #<?= $user['id'] ?></div>

                <div class="info-item"><strong>Email:</strong> <?= htmlspecialchars($user['email'] ?? '') ?></div>
                <div class="info-item"><strong>Điện thoại:</strong> <?= !empty($user['phone']) ? htmlspecialchars($user['phone']) : 'Chưa cập nhật' ?></div>
                <div class="info-item"><strong>Vai trò:</strong> 
                    <?php
                        $roleLabels = ['admin' => 'Quản trị viên (Admin)', 'staff' => 'Nhân viên (Staff)', 'customer' => 'Khách hàng'];
                        echo $roleLabels[$user['role'] ?? 'customer'] ?? 'Khách hàng';
                    ?>
                </div>
                <div class="info-item"><strong>Trạng thái:</strong> 
                    <?= (int)($user['status'] ?? 1) === 1 ? '<span style="color:#27ae60;font-weight:bold;">Đang hoạt động</span>' : '<span style="color:#e74c3c;font-weight:bold;">Đã khóa</span>' ?>
                </div>
                <div class="info-item"><strong>Ngày tạo:</strong> <?= !empty($user['created_at']) ? date('d/m/Y H:i', strtotime($user['created_at'])) : '' ?></div>
                <div class="info-item" style="border: none;">
                    <strong>Địa chỉ:</strong><br>
                    <div style="background: #f8f9fa; padding: 10px; border-radius: 5px; margin-top: 6px; color: #34495e;">
                        <?= !empty($user['address']) ? htmlspecialchars($user['address']) : 'Người dùng chưa cập nhật địa chỉ mặc định.' ?>
                    </div>
                </div>
            </div>

            <!-- Thống kê & Lịch sử đơn hàng/thuê -->
            <div>
                <div class="kpi-mini-grid">
                    <div class="kpi-mini">
                        <div style="font-size: 12.5px; color: #7f8c8d; font-weight: 600; text-transform: uppercase;">Tổng số đơn hàng / thuê</div>
                        <div style="font-size: 24px; font-weight: bold; margin-top: 6px;"><?= count($orders ?? []) ?> đơn</div>
                    </div>
                    <div class="kpi-mini green">
                        <div style="font-size: 12.5px; color: #7f8c8d; font-weight: 600; text-transform: uppercase;">Tổng giá trị giao dịch</div>
                        <div style="font-size: 24px; font-weight: bold; color: #27ae60; margin-top: 6px;"><?= number_format($totalSpent ?? 0) ?> đ</div>
                    </div>
                </div>

                <div class="card">
                    <h3>Lịch sử mua sắm & thuê thiết bị của tài khoản</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Mã đơn</th>
                                <th>Loại hình</th>
                                <th>Tổng tiền</th>
                                <th>Trạng thái</th>
                                <th>Ngày đặt</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($orders)): ?>
                                <?php foreach ($orders as $o): ?>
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
                                        <td><?= ($o['order_type'] ?? '') === 'rent' ? 'Thuê thiết bị' : 'Mua sản phẩm' ?></td>
                                        <td><strong style="color: #c0392b;"><?= number_format($o['total_price'] ?? 0) ?> đ</strong></td>
                                        <td><span class="status-badge <?= $st[1] ?>"><?= $st[0] ?></span></td>
                                        <td><?= !empty($o['created_at']) ? date('d/m/Y H:i', strtotime($o['created_at'])) : '' ?></td>
                                        <td><a href="/DOANBe1/adminorder/detail/<?= $o['id'] ?>" class="btn-view">Xem đơn</a></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="6" style="text-align: center; padding: 25px; color: #7f8c8d;">Tài khoản này chưa có đơn hàng nào.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>