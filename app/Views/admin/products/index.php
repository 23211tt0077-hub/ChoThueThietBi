<?php
/**
 * @var string $pageTitle
 * @var array $products
 * @var array $categories
 * @var string $currentKeyword
 * @var int|null $currentCategory
 * @var int $totalProducts
 * @var int $currentPage
 * @var int $totalPages
 */
$pCurrent = isset($currentPage) ? (int)$currentPage : 1;
$pTotal   = isset($totalPages) ? (int)$totalPages : 1;
$pCount   = isset($totalProducts) ? (int)$totalProducts : count($products ?? []);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="/DOANBe1/public/images/favicon.avif">
    <title><?= htmlspecialchars($pageTitle ?? 'Quản lý sản phẩm') ?></title>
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
        .btn-add { padding: 10px 18px; background: #27ae60; color: white; text-decoration: none; border-radius: 6px; font-weight: 600; font-size: 14px; box-shadow: 0 2px 5px rgba(39,174,96,0.3); }
        .btn-add:hover { background: #219150; }

        .alert-success { background: #d4edda; color: #155724; padding: 12px 16px; border-radius: 6px; border-left: 4px solid #28a745; margin-bottom: 20px; font-size: 14px; }

        .filter-card { background: white; padding: 16px 20px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .filter-form { display: flex; gap: 12px; flex-wrap: wrap; align-items: center; }
        .filter-form input, .filter-form select { padding: 9px 12px; border: 1px solid #dcdde1; border-radius: 5px; font-size: 14px; min-width: 220px; }
        .btn-filter { padding: 9px 18px; background: #2980b9; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: 600; }
        .btn-reset { padding: 9px 14px; background: #95a5a6; color: white; text-decoration: none; border-radius: 5px; font-size: 14px; }

        .table-card { background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 14px; border-bottom: 1px solid #f1f2f6; text-align: left; font-size: 14px; vertical-align: middle; }
        th { background: #2f3640; color: white; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; }
        tr:hover { background: #f8fbff; }

        .admin-thumb {
            width: 64px;
            height: 48px;
            border-radius: 6px;
            border: 1px solid #dcdde1;
            overflow: hidden;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .admin-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .admin-no-img {
            font-size: 10px;
            font-weight: 700;
            color: #7f8c8d;
            text-align: center;
            line-height: 1.2;
        }

        .cat-badge { display: inline-block; padding: 4px 10px; background: #eaf2f8; color: #2980b9; border-radius: 12px; font-size: 12px; font-weight: 600; }
        .price-sale { color: #2980b9; font-weight: 700; }
        .price-rent { color: #e67e22; font-weight: 700; }
        
        .stock-ok { color: #27ae60; font-weight: bold; }
        .stock-low { color: #e67e22; font-weight: bold; }
        .stock-out { color: #e74c3c; font-weight: bold; }

        .status-badge { padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: 600; }
        .status-show { background: #d4edda; color: #155724; }
        .status-hide { background: #f8d7da; color: #721c24; }

        .action-btns { display: flex; gap: 6px; }
        .btn-edit { padding: 6px 12px; background: #f39c12; color: white; text-decoration: none; border-radius: 4px; font-size: 12px; font-weight: 600; }
        .btn-edit:hover { background: #d68910; }
        .btn-del { padding: 6px 12px; background: #e74c3c; color: white; text-decoration: none; border-radius: 4px; font-size: 12px; font-weight: 600; }
        .btn-del:hover { background: #c0392b; }

        .pagination-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 18px;
            background: #ffffff;
            padding: 14px 18px;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        }
        .page-links { display: flex; gap: 6px; flex-wrap: wrap; }
        .page-btn {
            padding: 7px 12px;
            border: 1px solid #dcdde1;
            border-radius: 5px;
            text-decoration: none;
            color: #2c3e50;
            font-size: 13px;
            font-weight: 600;
            background: #ffffff;
        }
        .page-btn:hover { background: #f1f5f9; }
        .page-btn.active { background: #2980b9; border-color: #2980b9; color: #ffffff; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>ADMIN</h2>
        <a href="/DOANBe1/admindashboard">📊 Bảng điều khiển</a>
        <a href="/DOANBe1/adminproduct" class="active">📦 Quản lý sản phẩm</a>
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

    <div class="main-content">
        <div class="top-bar">
            <div>
                <h1><?= htmlspecialchars($pageTitle ?? 'Quản lý sản phẩm') ?></h1>
                <small style="color: #7f8c8d;">
                    Tổng cộng: <strong><?= $pCount ?></strong> thiết bị trong hệ thống
                    (Trang <strong><?= $pCurrent ?></strong>/<?= $pTotal ?>)
                </small>
            </div>
            <a href="/DOANBe1/adminproduct/create" class="btn-add">+ Thêm thiết bị mới</a>
        </div>

        <?php if (isset($_GET['msg'])): ?>
            <div class="alert-success">
                <?php
                    if ($_GET['msg'] === 'created') echo '✓ Thêm thiết bị mới thành công!';
                    elseif ($_GET['msg'] === 'updated') echo '✓ Cập nhật thông tin thiết bị thành công!';
                    elseif ($_GET['msg'] === 'deleted') echo '✓ Đã xóa thiết bị khỏi hệ thống!';
                ?>
            </div>
        <?php endif; ?>

        <div class="filter-card">
            <form action="/DOANBe1/adminproduct" method="GET" class="filter-form">
                <input type="text" name="keyword" placeholder="Tìm theo tên thiết bị, thông số..." value="<?= htmlspecialchars($currentKeyword ?? '') ?>">
                
                <select name="category_id">
                    <option value="">-- Tất cả danh mục --</option>
                    <?php if (!empty($categories)): ?>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= ($currentCategory == $cat['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>

                <button type="submit" class="btn-filter">Lọc dữ liệu</button>
                <a href="/DOANBe1/adminproduct" class="btn-reset">Đặt lại</a>
            </form>
        </div>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th style="width: 60px;">ID</th>
                        <th style="width: 85px;">Hình ảnh</th>
                        <th>Tên thiết bị</th>
                        <th>Danh mục</th>
                        <th>Giá bán</th>
                        <th>Giá thuê / tháng</th>
                        <th>Tồn kho</th>
                        <th>Trạng thái</th>
                        <th style="width: 140px;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($products)): ?>
                        <?php foreach ($products as $p): ?>
                            <?php
                                $stock    = (int)($p['stock'] ?? 0);
                                $rawImage = trim($p['image'] ?? '');
                                $hasImage = false;
                                $imgSrc   = '';
                                if ($rawImage !== '') {
                                    if (stripos($rawImage, 'http://') === 0 || stripos($rawImage, 'https://') === 0) {
                                        $hasImage = true;
                                        $imgSrc   = $rawImage;
                                    } elseif (is_file(__DIR__ . '/../../../../public/uploads/' . $rawImage)) {
                                        $hasImage = true;
                                        $imgSrc   = '/DOANBe1/public/uploads/' . rawurlencode($rawImage);
                                    }
                                }
                            ?>
                            <tr>
                                <td><strong>#<?= $p['id'] ?></strong></td>
                                <td>
                                    <div class="admin-thumb">
                                        <?php if ($hasImage): ?>
                                            <img src="<?= htmlspecialchars($imgSrc) ?>" alt="<?= htmlspecialchars($p['name']) ?>" onerror="showNoImg(this)">
                                        <?php else: ?>
                                            <span class="admin-no-img">No<br>Image</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <div style="font-weight: 600; color: #2c3e50;"><?= htmlspecialchars($p['name']) ?></div>
                                    <?php if (!empty($p['specs'])): ?>
                                        <small style="color: #7f8c8d; display: block; max-width: 260px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                            <?= htmlspecialchars($p['specs']) ?>
                                        </small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="cat-badge"><?= htmlspecialchars($p['category_name'] ?? 'Chưa phân loại') ?></span>
                                </td>
                                <td><span class="price-sale"><?= number_format($p['price_sale'] ?? 0) ?> đ</span></td>
                                <td><span class="price-rent"><?= number_format($p['price_rent_1_month'] ?? 0) ?> đ</span></td>
                                <td>
                                    <?php if ($stock > 5): ?>
                                        <span class="stock-ok"><?= $stock ?> cái</span>
                                    <?php elseif ($stock > 0): ?>
                                        <span class="stock-low"><?= $stock ?> cái (Sắp hết)</span>
                                    <?php else: ?>
                                        <span class="stock-out">Hết hàng (0)</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (($p['status'] ?? 'available') !== 'hidden'): ?>
                                        <span class="status-badge status-show">Đang hiển thị</span>
                                    <?php else: ?>
                                        <span class="status-badge status-hide">Đã ẩn</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="action-btns">
                                        <a href="/DOANBe1/adminproduct/edit/<?= $p['id'] ?>" class="btn-edit">Sửa</a>
                                        <a href="/DOANBe1/adminproduct/delete/<?= $p['id'] ?>" class="btn-del" onclick="return confirm('Bạn có chắc chắn muốn xóa thiết bị này?')">Xóa</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" style="text-align: center; padding: 30px; color: #7f8c8d;">
                                Chưa có thiết bị nào phù hợp với điều kiện tìm kiếm.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if ($pTotal > 1): ?>
            <?php
                $queryBase = [];
                if (!empty($currentKeyword)) {
                    $queryBase['keyword'] = $currentKeyword;
                }
                if (!empty($currentCategory)) {
                    $queryBase['category_id'] = $currentCategory;
                }
            ?>
            <div class="pagination-bar">
                <div style="font-size: 13.5px; color: #64748b;">
                    Hiển thị <strong><?= count($products ?? []) ?></strong> / <strong><?= $pCount ?></strong> thiết bị
                </div>
                <div class="page-links">
                    <?php if ($pCurrent > 1): ?>
                        <?php $prevUrl = '/DOANBe1/adminproduct?' . http_build_query(array_merge($queryBase, ['page' => $pCurrent - 1])); ?>
                        <a href="<?= htmlspecialchars($prevUrl) ?>" class="page-btn">« Trước</a>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $pTotal; $i++): ?>
                        <?php $pageUrl = '/DOANBe1/adminproduct?' . http_build_query(array_merge($queryBase, ['page' => $i])); ?>
                        <a href="<?= htmlspecialchars($pageUrl) ?>" class="page-btn <?= ($i === $pCurrent) ? 'active' : '' ?>">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>

                    <?php if ($pCurrent < $pTotal): ?>
                        <?php $nextUrl = '/DOANBe1/adminproduct?' . http_build_query(array_merge($queryBase, ['page' => $pCurrent + 1])); ?>
                        <a href="<?= htmlspecialchars($nextUrl) ?>" class="page-btn">Sau »</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function showNoImg(img) {
            img.parentElement.innerHTML = '<span class="admin-no-img">No<br>Image</span>';
        }
    </script>
</body>
</html>