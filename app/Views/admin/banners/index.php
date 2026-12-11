<?php
/**
 * @var string $pageTitle
 * @var array $banners
 * @var string $currentKeyword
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
    <title><?= htmlspecialchars($pageTitle ?? 'Quản lý Banner') ?></title>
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
        .btn-add { padding: 10px 18px; background: #27ae60; color: white; text-decoration: none; border-radius: 6px; font-weight: 600; font-size: 14px; }
        .btn-add:hover { background: #219150; }

        .alert-success { background: #d4edda; color: #155724; padding: 12px 16px; border-radius: 6px; border-left: 4px solid #28a745; margin-bottom: 20px; font-size: 14px; }

        .filter-card { background: white; padding: 16px 20px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .filter-form { display: flex; gap: 12px; flex-wrap: wrap; align-items: center; }
        .filter-form input { padding: 9px 12px; border: 1px solid #dcdde1; border-radius: 5px; font-size: 14px; min-width: 260px; }
        .btn-filter { padding: 9px 18px; background: #2980b9; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: 600; }
        .btn-reset { padding: 9px 14px; background: #95a5a6; color: white; text-decoration: none; border-radius: 5px; font-size: 14px; }

        .table-card { background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 14px 16px; border-bottom: 1px solid #f1f2f6; text-align: left; font-size: 14px; vertical-align: middle; }
        th { background: #2f3640; color: white; font-weight: 600; font-size: 13px; text-transform: uppercase; }
        tr:hover { background: #f8fbff; }

        .banner-thumb { width: 160px; height: 75px; object-fit: cover; border-radius: 6px; border: 1px solid #dcdde1; }
        .status-badge { padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: 600; }
        .status-show { background: #d4edda; color: #155724; }
        .status-hide { background: #f8d7da; color: #721c24; }

        .action-btns { display: flex; gap: 6px; }
        .btn-edit { padding: 6px 12px; background: #f39c12; color: white; text-decoration: none; border-radius: 4px; font-size: 12px; font-weight: 600; }
        .btn-del { padding: 6px 12px; background: #e74c3c; color: white; text-decoration: none; border-radius: 4px; font-size: 12px; font-weight: 600; }

        /* Phân trang */
        .pagination-wrap { display: flex; justify-content: space-between; align-items: center; margin-top: 20px; flex-wrap: wrap; gap: 10px; }
        .pagination-info { font-size: 13px; color: #7f8c8d; }
        .pagination { display: flex; gap: 6px; list-style: none; padding: 0; margin: 0; }
        .pagination a, .pagination span { display: inline-block; padding: 7px 13px; border-radius: 5px; font-size: 13px; font-weight: 600; text-decoration: none; border: 1px solid #dcdde1; background: white; color: #2c3e50; transition: 0.2s; }
        .pagination a:hover { background: #eaf2f8; border-color: #2980b9; color: #2980b9; }
        .pagination .active { background: #2980b9; color: white; border-color: #2980b9; }
        .pagination .disabled { background: #f1f2f6; color: #b2bec3; pointer-events: none; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>ADMIN</h2>
        <a href="/DOANBe1/admindashboard">📊 Bảng điều khiển</a>
        <a href="/DOANBe1/adminproduct">📦 Quản lý sản phẩm</a>
        <a href="/DOANBe1/admincategory">📂 Quản lý danh mục</a>
        <a href="/DOANBe1/adminbanner" class="active">🖼️ Quản lý Banner</a>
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
                <h1><?= htmlspecialchars($pageTitle ?? 'Quản lý Banner') ?></h1>
                <small style="color: #7f8c8d;">Tổng cộng: <strong><?= (int)($totalRecords ?? count($banners ?? [])) ?></strong> banner quảng cáo</small>
            </div>
            <a href="/DOANBe1/adminbanner/create" class="btn-add">+ Thêm Banner mới</a>
        </div>

        <?php if (isset($_GET['msg'])): ?>
            <div class="alert-success">
                <?php
                    if ($_GET['msg'] === 'created') echo '✓ Thêm Banner mới thành công!';
                    elseif ($_GET['msg'] === 'updated') echo '✓ Cập nhật Banner thành công!';
                    elseif ($_GET['msg'] === 'deleted') echo '✓ Đã xóa Banner khỏi hệ thống!';
                ?>
            </div>
        <?php endif; ?>

        <div class="filter-card">
            <form action="/DOANBe1/adminbanner" method="GET" class="filter-form">
                <input type="text" name="keyword" placeholder="Tìm theo tiêu đề banner..." value="<?= htmlspecialchars($currentKeyword ?? '') ?>">
                <button type="submit" class="btn-filter">Tìm kiếm</button>
                <a href="/DOANBe1/adminbanner" class="btn-reset">Đặt lại</a>
            </form>
        </div>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th style="width: 60px;">ID</th>
                        <th style="width: 185px;">Hình ảnh</th>
                        <th>Nội dung Banner</th>
                        <th>Liên kết nút bấm</th>
                        <th style="width: 85px;">Thứ tự</th>
                        <th>Trạng thái</th>
                        <th style="width: 140px;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($banners)): ?>
                        <?php foreach ($banners as $b): ?>
                            <tr>
                                <td><strong>#<?= $b['id'] ?></strong></td>
                                <td>
                                    <img src="<?= htmlspecialchars($b['image_url']) ?>" alt="Banner" class="banner-thumb">
                                </td>
                                <td>
                                    <div style="font-weight: 600; color: #2c3e50;"><?= htmlspecialchars($b['title']) ?></div>
                                    <small style="color: #7f8c8d;"><?= htmlspecialchars($b['subtitle'] ?? '') ?></small>
                                </td>
                                <td><code style="background: #f1f2f6; padding: 3px 6px; border-radius: 4px;"><?= htmlspecialchars($b['link_url'] ?? '') ?></code></td>
                                <td><strong><?= (int)($b['sort_order'] ?? 0) ?></strong></td>
                                <td>
                                    <?php if ((int)($b['status'] ?? 1) === 1): ?>
                                        <span class="status-badge status-show">Hiển thị</span>
                                    <?php else: ?>
                                        <span class="status-badge status-hide">Đang ẩn</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="action-btns">
                                        <a href="/DOANBe1/adminbanner/edit/<?= $b['id'] ?>" class="btn-edit">Sửa</a>
                                        <a href="/DOANBe1/adminbanner/delete/<?= $b['id'] ?>" class="btn-del" onclick="return confirm('Xóa banner này?')">Xóa</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="7" style="text-align: center; padding: 30px; color: #7f8c8d;">Chưa có banner nào.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Thanh phân trang -->
        <?php if (($totalPages ?? 1) > 1): ?>
            <?php
                $buildPageUrl = function ($pageNum) use ($currentKeyword, $currentStatus) {
                    $params = ['page' => $pageNum];
                    if (!empty($currentKeyword)) {
                        $params['keyword'] = $currentKeyword;
                    }
                    if ($currentStatus !== '' && $currentStatus !== null) {
                        $params['status'] = $currentStatus;
                    }
                    return '/DOANBe1/adminbanner?' . http_build_query($params);
                };
            ?>
            <div class="pagination-wrap">
                <div class="pagination-info">
                    Trang <strong><?= $currentPage ?></strong> / <strong><?= $totalPages ?></strong>
                </div>

                <div class="pagination">
                    <?php if ($currentPage > 1): ?>
                        <a href="<?= $buildPageUrl($currentPage - 1) ?>">&laquo; Trước</a>
                    <?php else: ?>
                        <span class="disabled">&laquo; Trước</span>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <?php if ($i == $currentPage): ?>
                            <span class="active"><?= $i ?></span>
                        <?php else: ?>
                            <a href="<?= $buildPageUrl($i) ?>"><?= $i ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>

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