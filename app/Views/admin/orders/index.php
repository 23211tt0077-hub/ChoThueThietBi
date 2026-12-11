<?php
/**
 * @var string $pageTitle
 * @var array $orders
 * @var string $currentKeyword
 * @var string $currentOrderType
 * @var string $currentStatus
 * @var int $currentPage
 * @var int $totalPages
 * @var int $totalRecords
 */
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="/DOANBe1/public/images/favicon.avif">
    <title><?= htmlspecialchars($pageTitle ?? 'Quản lý đơn hàng') ?></title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; margin: 0; background: #f4f6f9; color: #2c3e50; }
        
        .sidebar { width: 230px; background: #1e272e; height: 100vh; position: fixed; color: white; padding-top: 20px; }
        .sidebar h2 { text-align: center; font-size: 18px; color: #3498db; margin-bottom: 25px; letter-spacing: 1px; }
        .sidebar a { display: block; color: #d2dae2; padding: 13px 20px; text-decoration: none; border-bottom: 1px solid #2f3640; font-size: 14px; transition: 0.2s; }
        .sidebar a:hover, .sidebar a.active { background: #2f3640; color: #3498db; border-left: 4px solid #3498db; }

        .main-content { margin-left: 230px; padding: 30px; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 15px; }
        .top-bar h1 { margin: 0; font-size: 24px; color: #1e272e; }
        .btn-renter-lookup { padding: 10px 18px; background: #e67e22; color: white; text-decoration: none; border-radius: 6px; font-weight: 600; font-size: 14px; }
        .btn-renter-lookup:hover { background: #d35400; }

        .alert-success { background: #d4edda; color: #155724; padding: 12px 16px; border-radius: 6px; border-left: 4px solid #28a745; margin-bottom: 20px; font-size: 14px; }
        .alert-error { background: #fdecea; color: #c0392b; padding: 12px 16px; border-radius: 6px; border-left: 4px solid #c0392b; margin-bottom: 20px; font-size: 14px; }

        .filter-card { background: white; padding: 16px 20px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .filter-form { display: flex; gap: 12px; flex-wrap: wrap; align-items: center; }
        .filter-form input, .filter-form select { padding: 9px 12px; border: 1px solid #dcdde1; border-radius: 5px; font-size: 14px; min-width: 200px; }
        .btn-filter { padding: 9px 18px; background: #2980b9; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: 600; }
        .btn-reset { padding: 9px 14px; background: #95a5a6; color: white; text-decoration: none; border-radius: 5px; font-size: 14px; }

        .table-card { background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 14px 16px; border-bottom: 1px solid #f1f2f6; text-align: left; font-size: 14px; vertical-align: middle; }
        th { background: #2f3640; color: white; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; }
        tr:hover { background: #f8fbff; }

        .type-badge { display: inline-block; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 600; }
        .type-buy { background: #eaf2f8; color: #2980b9; }
        .type-rent { background: #fef5e7; color: #d35400; }

        .status-badge { display: inline-block; padding: 5px 10px; border-radius: 4px; font-size: 12px; font-weight: 600; }
        .bg-pending { background: #fff3cd; color: #856404; }
        .bg-approved { background: #d1ecf1; color: #0c5460; }
        .bg-shipping { background: #cce5ff; color: #004085; }
        .bg-completed { background: #d4edda; color: #155724; }
        .bg-cancelled { background: #f8d7da; color: #721c24; }

        .action-btns { display: flex; gap: 6px; }
        .btn-detail { display: inline-block; padding: 6px 12px; background: #2980b9; color: white; text-decoration: none; border-radius: 4px; font-size: 12px; font-weight: 600; }
        .btn-del { display: inline-block; padding: 6px 12px; background: #e74c3c; color: white; text-decoration: none; border-radius: 4px; font-size: 12px; font-weight: 600; }
        .btn-del:hover { background: #c0392b; }

        /* Phân trang */
        .pagination-wrap { display: flex; justify-content: space-between; align-items: center; margin-top: 20px; flex-wrap: wrap; gap: 10px; }
        .pagination-info { font-size: 13px; color: #7f8c8d; }
        .pagination { display: flex; gap: 6px; list-style: none; padding: 0; margin: 0; flex-wrap: wrap; }
        .pagination a, .pagination span { display: inline-block; padding: 7px 13px; border-radius: 5px; font-size: 13px; font-weight: 600; text-decoration: none; border: 1px solid #dcdde1; background: white; color: #2c3e50; transition: 0.2s; }
        .pagination a:hover { background: #eaf2f8; border-color: #2980b9; color: #2980b9; }
        .pagination .active { background: #2980b9; color: white; border-color: #2980b9; }
        .pagination .disabled { background: #f1f2f6; color: #b2bec3; pointer-events: none; }
        .pagination .dots { border: none; background: transparent; padding: 7px 6px; color: #7f8c8d; }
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
        <a href="/DOANBe1/adminorder" class="active">🧾 Quản lý đơn hàng</a>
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

    <div class="main-content">
        <div class="top-bar">
            <div>
                <h1><?= htmlspecialchars($pageTitle ?? 'Quản lý đơn hàng') ?></h1>
                <small style="color: #7f8c8d;">Tổng cộng: <strong><?= (int)($totalRecords ?? count($orders ?? [])) ?></strong> đơn hàng trong danh sách</small>
            </div>
            <a href="/DOANBe1/adminorder/renters" class="btn-renter-lookup">🔍 Tra cứu khách thuê thiết bị</a>
        </div>

        <?php if (isset($_GET['msg'])): ?>
            <?php if ($_GET['msg'] === 'deleted'): ?>
                <div class="alert-success">✓ Đã xóa đơn hàng khỏi hệ thống!</div>
            <?php elseif ($_GET['msg'] === 'delete_error'): ?>
                <div class="alert-error">⚠ Không thể xóa đơn hàng này do đang liên kết dữ liệu khác!</div>
            <?php endif; ?>
        <?php endif; ?>

        <div class="filter-card">
            <form action="/DOANBe1/adminorder" method="GET" class="filter-form">
                <input type="text" name="keyword" placeholder="Mã đơn (#ID), tên khách, SĐT..." value="<?= htmlspecialchars($currentKeyword ?? '') ?>">
                
                <select name="order_type">
                    <option value="">-- Tất cả loại hình --</option>
                    <option value="buy" <?= ($currentOrderType === 'buy') ? 'selected' : '' ?>>Mua sản phẩm</option>
                    <option value="rent" <?= ($currentOrderType === 'rent') ? 'selected' : '' ?>>Thuê thiết bị</option>
                </select>

                <select name="status">
                    <option value="">-- Tất cả trạng thái --</option>
                    <option value="pending" <?= ($currentStatus === 'pending') ? 'selected' : '' ?>>Chờ duyệt</option>
                    <option value="approved" <?= ($currentStatus === 'approved') ? 'selected' : '' ?>>Đã duyệt</option>
                    <option value="shipping" <?= ($currentStatus === 'shipping') ? 'selected' : '' ?>>Đang giao / Cho thuê</option>
                    <option value="completed" <?= ($currentStatus === 'completed') ? 'selected' : '' ?>>Hoàn thành</option>
                    <option value="cancelled" <?= ($currentStatus === 'cancelled') ? 'selected' : '' ?>>Đã hủy</option>
                </select>

                <button type="submit" class="btn-filter">Lọc đơn hàng</button>
                <a href="/DOANBe1/adminorder" class="btn-reset">Đặt lại</a>
            </form>
        </div>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th style="width: 75px;">Mã đơn</th>
                        <th>Khách hàng</th>
                        <th>Loại hình</th>
                        <th>Tổng tiền</th>
                        <th>Thanh toán</th>
                        <th>Trạng thái</th>
                        <th>Ngày đặt</th>
                        <th style="width: 155px;">Thao tác</th>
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
                                <td>
                                    <div style="font-weight: 600; color: #2c3e50;"><?= htmlspecialchars($o['customer_name'] ?? '') ?></div>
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
                                <td style="font-size: 13px; color: #57606f;"><?= htmlspecialchars($o['payment_method'] ?? '') ?></td>
                                <td><span class="status-badge <?= $st[1] ?>"><?= $st[0] ?></span></td>
                                <td style="font-size: 13px; color: #57606f;">
                                    <?= !empty($o['created_at']) ? date('d/m/Y H:i', strtotime($o['created_at'])) : '' ?>
                                </td>
                                <td>
                                    <div class="action-btns">
                                        <a href="/DOANBe1/adminorder/detail/<?= $o['id'] ?>" class="btn-detail">Chi tiết</a>
                                        <a href="/DOANBe1/adminorder/delete/<?= $o['id'] ?>" class="btn-del" onclick="return confirm('Bạn có chắc chắn muốn XÓA VĨNH VIỄN đơn hàng #<?= $o['id'] ?>?')">Xóa</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="8" style="text-align: center; padding: 30px; color: #7f8c8d;">Không tìm thấy đơn hàng nào phù hợp.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Thanh phân trang -->
        <?php if (($totalPages ?? 1) > 1): ?>
            <?php
                $buildPageUrl = function ($pageNum) use ($currentKeyword, $currentOrderType, $currentStatus) {
                    $params = ['page' => $pageNum];
                    if (!empty($currentKeyword)) {
                        $params['keyword'] = $currentKeyword;
                    }
                    if (!empty($currentOrderType)) {
                        $params['order_type'] = $currentOrderType;
                    }
                    if (!empty($currentStatus)) {
                        $params['status'] = $currentStatus;
                    }
                    return '/DOANBe1/adminorder?' . http_build_query($params);
                };

                $startPage = max(1, $currentPage - 2);
                $endPage   = min($totalPages, $currentPage + 2);
            ?>
            <div class="pagination-wrap">
                <div class="pagination-info">
                    Trang <strong><?= $currentPage ?></strong> / <strong><?= $totalPages ?></strong> (Hiển thị tối đa 20 đơn/trang)
                </div>

                <div class="pagination">
                    <?php if ($currentPage > 1): ?>
                        <a href="<?= $buildPageUrl($currentPage - 1) ?>">&laquo; Trước</a>
                    <?php else: ?>
                        <span class="disabled">&laquo; Trước</span>
                    <?php endif; ?>

                    <?php if ($startPage > 1): ?>
                        <a href="<?= $buildPageUrl(1) ?>">1</a>
                        <?php if ($startPage > 2): ?>
                            <span class="dots">...</span>
                        <?php endif; ?>
                    <?php endif; ?>

                    <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                        <?php if ($i == $currentPage): ?>
                            <span class="active"><?= $i ?></span>
                        <?php else: ?>
                            <a href="<?= $buildPageUrl($i) ?>"><?= $i ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>

                    <?php if ($endPage < $totalPages): ?>
                        <?php if ($endPage < $totalPages - 1): ?>
                            <span class="dots">...</span>
                        <?php endif; ?>
                        <a href="<?= $buildPageUrl($totalPages) ?>"><?= $totalPages ?></a>
                    <?php endif; ?>

                    <?php if ($currentPage < $totalPages): ?>
                        <a href="<?= $buildPageUrl($currentPage + 1) ?>">Sau &raquo;</a>
                    <?php else: ?>
                        <span class="disabled">Sau &raquo;</span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>