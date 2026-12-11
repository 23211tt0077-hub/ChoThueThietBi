<?php
/**
 * @var string $pageTitle
 * @var array $renters
 * @var string $currentKeyword
 * @var string $currentFilter
 * @var int $currentPage
 * @var int $totalPages
 * @var int $totalRecords
 * @var int $limit
 */
$currentPage  = max(1, (int)($currentPage ?? 1));
$totalPages   = max(1, (int)($totalPages ?? 1));
$totalRecords = (int)($totalRecords ?? count($renters ?? []));
$limit        = (int)($limit ?? 20);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="/DOANBe1/public/images/favicon.avif">
    <title><?= htmlspecialchars($pageTitle ?? 'Tra cứu khách thuê thiết bị') ?></title>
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
        .btn-back { padding: 9px 16px; background: #34495e; color: white; text-decoration: none; border-radius: 5px; font-size: 13.5px; font-weight: 600; }

        .filter-card { background: white; padding: 16px 20px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .filter-form { display: flex; gap: 12px; flex-wrap: wrap; align-items: center; }
        .filter-form input, .filter-form select { padding: 9px 12px; border: 1px solid #dcdde1; border-radius: 5px; font-size: 14px; min-width: 240px; }
        .btn-filter { padding: 9px 18px; background: #e67e22; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: 600; }
        .btn-reset { padding: 9px 14px; background: #95a5a6; color: white; text-decoration: none; border-radius: 5px; font-size: 14px; }

        .table-card { background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 14px 16px; border-bottom: 1px solid #f1f2f6; text-align: left; font-size: 14px; vertical-align: middle; }
        th { background: #2f3640; color: white; font-weight: 600; font-size: 13px; text-transform: uppercase; }
        tr:hover { background: #f8fbff; }

        .badge { display: inline-block; padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: 600; }
        .bg-active { background: #cce5ff; color: #004085; }
        .bg-overdue { background: #f8d7da; color: #721c24; }
        .bg-pending { background: #fff3cd; color: #856404; }
        .bg-done { background: #d4edda; color: #155724; }
        .bg-cancel { background: #e2e3e5; color: #383d41; }
        .btn-detail { padding: 6px 12px; background: #2980b9; color: white; text-decoration: none; border-radius: 4px; font-size: 12px; font-weight: 600; }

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
        <a href="/DOANBe1/adminserial">🔢 Quản lý số Seri</a>
        <a href="/DOANBe1/adminuser">👥 Quản lý người dùng</a>
        <a href="/DOANBe1/auth/logout" style="color: #ff7675;">🚪 Đăng xuất</a>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <div>
                <h1><?= htmlspecialchars($pageTitle ?? 'Tra cứu khách thuê thiết bị') ?></h1>
                <small style="color: #7f8c8d;">Tìm thấy <strong><?= $totalRecords ?></strong> lượt thuê thiết bị</small>
            </div>
            <a href="/DOANBe1/adminorder" class="btn-back">← Danh sách tất cả đơn hàng</a>
        </div>

        <div class="filter-card">
            <form action="/DOANBe1/adminorder/renters" method="GET" class="filter-form">
                <input type="text" name="keyword" placeholder="Tên khách thuê, SĐT, email, tên thiết bị, mã đơn..." value="<?= htmlspecialchars($currentKeyword ?? '') ?>">
                
                <select name="rent_filter">
                    <option value="">-- Tất cả trạng thái thuê --</option>
                    <option value="active" <?= ($currentFilter === 'active') ? 'selected' : '' ?>>Đang giữ thiết bị thuê</option>
                    <option value="overdue" <?= ($currentFilter === 'overdue') ? 'selected' : '' ?>>Quá hạn trả thiết bị</option>
                    <option value="pending" <?= ($currentFilter === 'pending') ? 'selected' : '' ?>>Chờ duyệt / Chuẩn bị giao</option>
                    <option value="completed" <?= ($currentFilter === 'completed') ? 'selected' : '' ?>>Đã thu hồi hoàn tất</option>
                </select>

                <button type="submit" class="btn-filter">Tìm khách thuê</button>
                <a href="/DOANBe1/adminorder/renters" class="btn-reset">Đặt lại</a>
            </form>
        </div>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Hợp đồng</th>
                        <th>Thông tin khách thuê</th>
                        <th>Thiết bị thuê</th>
                        <th>Thời hạn thuê</th>
                        <th>Tình trạng</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($renters)): ?>
                        <?php foreach ($renters as $r): ?>
                            <?php
                                $isOverdue = ($r['order_status'] === 'shipping' && !empty($r['rental_end_date']) && strtotime($r['rental_end_date']) < strtotime(date('Y-m-d')));
                            ?>
                            <tr>
                                <td><strong>#<?= $r['order_id'] ?></strong></td>
                                <td>
                                    <?php
                                        $renterName  = trim($r['renter_name'] ?? '');
                                        $renterPhone = trim($r['renter_phone'] ?? '');
                                        $shipAddr    = $r['shipping_address'] ?? '';

                                        if ($renterName === '' && preg_match('/Người nhận:\s*([^|]+)/u', $shipAddr, $mName)) {
                                            $renterName = trim($mName[1]);
                                        }
                                        if ($renterName === '') {
                                            $renterName = 'Khách hàng #' . (int)($r['user_id'] ?? 0);
                                        }

                                        if ($renterPhone === '' && preg_match('/SĐT:\s*([^|]+)/u', $shipAddr, $mPhone)) {
                                            $renterPhone = trim($mPhone[1]);
                                        }
                                    ?>
                                    <div style="font-weight: 600; color: #2c3e50;">
                                        <a href="/DOANBe1/adminuser/detail/<?= (int)($r['user_id'] ?? 0) ?>" style="color: #2980b9; text-decoration: none;">
                                            <?= htmlspecialchars($renterName) ?>
                                        </a>
                                    </div>
                                    <small style="color: #7f8c8d; display: block;">
                                        SĐT: <?= htmlspecialchars($renterPhone !== '' ? $renterPhone : 'N/A') ?>
                                        <?= !empty($r['renter_email']) ? ' | ' . htmlspecialchars($r['renter_email']) : '' ?>
                                    </small>
                                    <small style="color: #57606f; display: block; max-width: 260px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        <?= htmlspecialchars($shipAddr) ?>
                                    </small>
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($r['product_name'] ?? '') ?></strong>
                                    <div style="font-size: 12.5px; color: #7f8c8d;">Số lượng: <strong><?= (int)($r['quantity'] ?? 1) ?></strong></div>
                                </td>
                                <td style="font-size: 13px;">
                                    <?php if (!empty($r['rental_start_date'])): ?>
                                        Từ: <strong><?= date('d/m/Y', strtotime($r['rental_start_date'])) ?></strong><br>
                                        Đến: <strong style="color: <?= $isOverdue ? '#c0392b' : '#2c3e50' ?>;"><?= date('d/m/Y', strtotime($r['rental_end_date'])) ?></strong>
                                    <?php else: ?>
                                        <em>Chưa xác định</em>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($isOverdue): ?>
                                        <span class="badge bg-overdue">⚠ Quá hạn trả</span>
                                    <?php elseif ($r['order_status'] === 'shipping'): ?>
                                        <span class="badge bg-active">Đang thuê</span>
                                    <?php elseif ($r['order_status'] === 'completed'): ?>
                                        <span class="badge bg-done">Đã trả thiết bị</span>
                                    <?php elseif ($r['order_status'] === 'cancelled'): ?>
                                        <span class="badge bg-cancel">Đã hủy</span>
                                    <?php else: ?>
                                        <span class="badge bg-pending">Chờ bàn giao</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="/DOANBe1/adminorder/detail/<?= $r['order_id'] ?>" class="btn-detail">Xem đơn</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" style="text-align: center; padding: 30px; color: #7f8c8d;">Không tìm thấy thông tin khách thuê nào phù hợp.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Thanh phân trang -->
        <?php if ($totalPages > 1): ?>
            <?php
                $buildPageUrl = function ($pageNum) use ($currentKeyword, $currentFilter) {
                    $params = ['page' => $pageNum];
                    if (!empty($currentKeyword)) {
                        $params['keyword'] = $currentKeyword;
                    }
                    if (!empty($currentFilter)) {
                        $params['rent_filter'] = $currentFilter;
                    }
                    return '/DOANBe1/adminorder/renters?' . http_build_query($params);
                };

                $startPage = max(1, $currentPage - 2);
                $endPage   = min($totalPages, $currentPage + 2);
            ?>
            <div class="pagination-wrap">
                <div class="pagination-info">
                    Trang <strong><?= $currentPage ?></strong> / <strong><?= $totalPages ?></strong> (Hiển thị tối đa <?= $limit ?> lượt thuê/trang)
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