<?php
/**
 * @var string $pageTitle
 * @var array $serials
 * @var array $products
 * @var string $currentKeyword
 * @var int|null $currentProduct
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
    <title><?= htmlspecialchars($pageTitle ?? 'Quản lý số Seri') ?></title>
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

        .alert-success { background: #d4edda; color: #155724; padding: 12px 16px; border-radius: 6px; border-left: 4px solid #28a745; margin-bottom: 20px; font-size: 14px; }
        .alert-error { background: #fdecea; color: #c0392b; padding: 12px 16px; border-radius: 6px; border-left: 4px solid #c0392b; margin-bottom: 20px; font-size: 14px; }

        .box-card { background: white; padding: 18px 20px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .box-card h3 { margin: 0 0 14px 0; font-size: 15px; color: #34495e; }
        .inline-form { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
        .inline-form input, .inline-form select { padding: 9px 12px; border: 1px solid #dcdde1; border-radius: 5px; font-size: 14px; }
        
        .btn-green { padding: 9px 18px; background: #27ae60; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: 600; }
        .btn-blue { padding: 9px 18px; background: #2980b9; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: 600; }
        .btn-reset { padding: 9px 14px; background: #95a5a6; color: white; text-decoration: none; border-radius: 5px; font-size: 14px; }

        .table-card { background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 14px 16px; border-bottom: 1px solid #f1f2f6; text-align: left; font-size: 14px; vertical-align: middle; }
        th { background: #2f3640; color: white; font-weight: 600; font-size: 13px; text-transform: uppercase; }
        tr:hover { background: #f8fbff; }

        .sn-code { background: #eef5fc; color: #1f6391; padding: 5px 10px; border-radius: 4px; font-family: Consolas, monospace; font-weight: bold; font-size: 13.5px; border: 1px solid #cce5ff; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: 600; }
        .st-stock { background: #d4edda; color: #155724; }
        .st-rented { background: #fef5e7; color: #d35400; }
        .st-sold { background: #d1ecf1; color: #0c5460; }
        .st-maint { background: #f8d7da; color: #721c24; }

        .action-btns { display: flex; gap: 6px; }
        .btn-edit { padding: 6px 12px; background: #f39c12; color: white; text-decoration: none; border-radius: 4px; font-size: 12px; font-weight: 600; }
        .btn-del { padding: 6px 12px; background: #e74c3c; color: white; text-decoration: none; border-radius: 4px; font-size: 12px; font-weight: 600; }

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
            <a href="/DOANBe1/adminorder">🧾 Quản lý đơn hàng</a>
            <a href="/DOANBe1/adminvoucher">🎟 Voucher</a>
            <a href="/DOANBe1/adminreview">⭐ Quản lý đánh giá</a>
            <a href="/DOANBe1/adminsupport">💬 Hỗ trợ khách hàng</a>
            <a href="/DOANBe1/adminserial" class="active">🔢 Quản lý số Seri</a>
            <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
        <a href="/DOANBe1/adminuser">👥 Quản lý người dùng</a>
    <?php endif; ?>
            <a href="/DOANBe1/" target="_blank">🌐 Xem trang chủ</a>
            <a href="/DOANBe1/auth/logout" style="color: #ff7675;">🚪 Đăng xuất</a>
        </div>

    <div class="main-content">
        <div class="top-bar">
            <div>
                <h1><?= htmlspecialchars($pageTitle ?? 'Quản lý số Seri thiết bị') ?></h1>
                <small style="color: #7f8c8d;">Tổng cộng: <strong><?= (int)($totalRecords ?? count($serials ?? [])) ?></strong> mã Seri thiết bị vật lý được theo dõi</small>
            </div>
        </div>

        <?php if (isset($_GET['msg'])): ?>
            <?php if ($_GET['msg'] === 'created'): ?>
                <div class="alert-success">✓ Đã thêm mã số Seri thiết bị mới thành công!</div>
            <?php elseif ($_GET['msg'] === 'updated'): ?>
                <div class="alert-success">✓ Cập nhật thông tin số Seri thành công!</div>
            <?php elseif ($_GET['msg'] === 'deleted'): ?>
                <div class="alert-success">✓ Đã xóa mã số Seri khỏi hệ thống!</div>
            <?php elseif ($_GET['msg'] === 'duplicate'): ?>
                <div class="alert-error">⚠ Mã số Seri này đã tồn tại trong hệ thống, vui lòng kiểm tra lại!</div>
            <?php elseif ($_GET['msg'] === 'order_not_found'): ?>
                <div class="alert-error">⚠ Mã đơn hàng bạn nhập không tồn tại trong hệ thống (để trống nếu thiết bị đang lưu kho)!</div>
            <?php elseif ($_GET['msg'] === 'invalid'): ?>
                <div class="alert-error">⚠ Vui lòng chọn thiết bị và nhập mã số Seri hợp lệ!</div>
            <?php endif; ?>
        <?php endif; ?>

        <!-- Form thêm nhanh mã Seri -->
        <div class="box-card">
            <h3>+ Nhập kho mã số Seri thiết bị mới</h3>
            <form action="/DOANBe1/adminserial/create" method="POST" class="inline-form">
                <select name="product_id" required style="min-width: 240px;">
                    <option value="">-- Chọn dòng thiết bị (*) --</option>
                    <?php if (!empty($products)): ?>
                        <?php foreach ($products as $p): ?>
                            <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?></option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>

                <input type="text" name="serial_number" required placeholder="Nhập mã Seri (VD: SN-SONY-9981)" style="min-width: 220px; text-transform: uppercase;">

                <select name="status">
                    <option value="in_stock">Sẵn sàng trong kho</option>
                    <option value="rented">Đang cho thuê</option>
                    <option value="sold">Đã bán cho khách</option>
                    <option value="maintenance">Đang bảo trì</option>
                </select>

                <input type="number" name="order_id" placeholder="Mã đơn #ID (nếu có)" style="width: 150px;">
                <input type="text" name="notes" placeholder="Ghi chú tình trạng máy..." style="min-width: 200px;">

                <button type="submit" class="btn-green">Thêm Seri</button>
            </form>
        </div>

        <!-- Thanh tìm kiếm & lọc số Seri -->
        <div class="box-card">
            <h3>🔍 Tìm kiếm & Tra cứu số Seri</h3>
            <form action="/DOANBe1/adminserial" method="GET" class="inline-form">
                <input type="text" name="keyword" placeholder="Nhập chính xác hoặc 1 phần số Seri, tên khách..." value="<?= htmlspecialchars($currentKeyword ?? '') ?>" style="min-width: 270px;">

                <select name="product_id">
                    <option value="">-- Tất cả thiết bị --</option>
                    <?php if (!empty($products)): ?>
                        <?php foreach ($products as $p): ?>
                            <option value="<?= $p['id'] ?>" <?= ($currentProduct == $p['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>

                <select name="status">
                    <option value="">-- Tất cả trạng thái --</option>
                    <option value="in_stock" <?= ($currentStatus === 'in_stock') ? 'selected' : '' ?>>Sẵn sàng trong kho</option>
                    <option value="rented" <?= ($currentStatus === 'rented') ? 'selected' : '' ?>>Đang cho thuê</option>
                    <option value="sold" <?= ($currentStatus === 'sold') ? 'selected' : '' ?>>Đã bán</option>
                    <option value="maintenance" <?= ($currentStatus === 'maintenance') ? 'selected' : '' ?>>Đang bảo trì</option>
                </select>

                <button type="submit" class="btn-blue">Tìm số Seri</button>
                <a href="/DOANBe1/adminserial" class="btn-reset">Đặt lại</a>
            </form>
        </div>

        <!-- Bảng kết quả số Seri -->
        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Mã số Seri</th>
                        <th>Dòng thiết bị</th>
                        <th>Trạng thái</th>
                        <th>Đơn hàng / Khách đang giữ</th>
                        <th>Ghi chú kỹ thuật</th>
                        <th style="width: 140px;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($serials)): ?>
                        <?php foreach ($serials as $s): ?>
                            <tr>
                                <td><span class="sn-code"><?= htmlspecialchars($s['serial_number']) ?></span></td>
                                <td><strong><?= htmlspecialchars($s['product_name'] ?? '') ?></strong></td>
                                <td>
                                    <?php
                                        $stMap = [
                                            'in_stock'    => ['Trong kho', 'st-stock'],
                                            'rented'      => ['Đang cho thuê', 'st-rented'],
                                            'sold'        => ['Đã bán', 'st-sold'],
                                            'maintenance' => ['Đang bảo trì', 'st-maint'],
                                        ];
                                        $st = $stMap[$s['status'] ?? 'in_stock'] ?? ['Trong kho', 'st-stock'];
                                    ?>
                                    <span class="badge <?= $st[1] ?>"><?= $st[0] ?></span>
                                </td>
                                <td>
                                    <?php if (!empty($s['order_id'])): ?>
                                        <a href="/DOANBe1/adminorder/detail/<?= $s['order_id'] ?>" style="color: #2980b9; font-weight: bold; text-decoration: none;">
                                            Đơn #<?= $s['order_id'] ?>
                                        </a>
                                        <?php if (!empty($s['holder_name'])): ?>
                                            <br><small style="color: #57606f;"><?= htmlspecialchars($s['holder_name']) ?> (<?= htmlspecialchars($s['holder_phone'] ?? '') ?>)</small>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span style="color: #95a5a6; font-size: 13px;">Chưa gắn đơn hàng</span>
                                    <?php endif; ?>
                                </td>
                                <td style="font-size: 13px; color: #57606f;"><?= htmlspecialchars($s['notes'] ?? '') ?></td>
                                <td>
                                    <div class="action-btns">
                                        <a href="/DOANBe1/adminserial/edit/<?= $s['id'] ?>" class="btn-edit">Sửa</a>
                                        <a href="/DOANBe1/adminserial/delete/<?= $s['id'] ?>" class="btn-del" onclick="return confirm('Xóa mã số Seri này?')">Xóa</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" style="text-align: center; padding: 30px; color: #7f8c8d;">Không tìm thấy mã số Seri nào phù hợp.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Thanh phân trang -->
        <?php if (($totalPages ?? 1) > 1): ?>
            <?php
                $buildPageUrl = function ($pageNum) use ($currentKeyword, $currentProduct, $currentStatus) {
                    $params = ['page' => $pageNum];
                    if (!empty($currentKeyword)) {
                        $params['keyword'] = $currentKeyword;
                    }
                    if (!empty($currentProduct)) {
                        $params['product_id'] = $currentProduct;
                    }
                    if (!empty($currentStatus)) {
                        $params['status'] = $currentStatus;
                    }
                    return '/DOANBe1/adminserial?' . http_build_query($params);
                };

                $startPage = max(1, $currentPage - 2);
                $endPage   = min($totalPages, $currentPage + 2);
            ?>
            <div class="pagination-wrap">
                <div class="pagination-info">
                    Trang <strong><?= $currentPage ?></strong> / <strong><?= $totalPages ?></strong> (Hiển thị tối đa 10 số Seri/trang)
                </div>

                <div class="pagination">
                    <?php if ($currentPage > 1): ?>
                        <a href="<?= htmlspecialchars($buildPageUrl($currentPage - 1)) ?>">&laquo; Trước</a>
                    <?php else: ?>
                        <span class="disabled">&laquo; Trước</span>
                    <?php endif; ?>

                    <?php if ($startPage > 1): ?>
                        <a href="<?= htmlspecialchars($buildPageUrl(1)) ?>">1</a>
                        <?php if ($startPage > 2): ?>
                            <span class="dots">...</span>
                        <?php endif; ?>
                    <?php endif; ?>

                    <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                        <?php if ($i == $currentPage): ?>
                            <span class="active"><?= $i ?></span>
                        <?php else: ?>
                            <a href="<?= htmlspecialchars($buildPageUrl($i)) ?>"><?= $i ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>

                    <?php if ($endPage < $totalPages): ?>
                        <?php if ($endPage < $totalPages - 1): ?>
                            <span class="dots">...</span>
                        <?php endif; ?>
                        <a href="<?= htmlspecialchars($buildPageUrl($totalPages)) ?>"><?= $totalPages ?></a>
                    <?php endif; ?>

                    <?php if ($currentPage < $totalPages): ?>
                        <a href="<?= htmlspecialchars($buildPageUrl($currentPage + 1)) ?>">Sau &raquo;</a>
                    <?php else: ?>
                        <span class="disabled">Sau &raquo;</span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>