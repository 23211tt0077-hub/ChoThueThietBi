<?php
/**
 * @var string $pageTitle
 * @var array $reviews
 * @var string $currentKeyword
 * @var int|null $currentRating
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
    <title><?= htmlspecialchars($pageTitle ?? 'Quản lý đánh giá') ?></title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; margin: 0; background: #f4f6f9; color: #2c3e50; }
        .sidebar { width: 230px; background: #1e272e; height: 100vh; position: fixed; color: white; padding-top: 20px; }
        .sidebar h2 { text-align: center; font-size: 18px; color: #3498db; margin-bottom: 25px; letter-spacing: 1px; }
        .sidebar a { display: block; color: #d2dae2; padding: 13px 20px; text-decoration: none; border-bottom: 1px solid #2f3640; font-size: 14px; }
        .sidebar a:hover, .sidebar a.active { background: #2f3640; color: #3498db; border-left: 4px solid #3498db; }

        .main-content { margin-left: 230px; padding: 30px; }
        .filter-card { background: white; padding: 16px 20px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .filter-form { display: flex; gap: 12px; flex-wrap: wrap; align-items: center; }
        .filter-form input, .filter-form select { padding: 9px 12px; border: 1px solid #dcdde1; border-radius: 5px; font-size: 14px; min-width: 210px; }
        .btn-filter { padding: 9px 18px; background: #2980b9; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: 600; }
        .btn-reset { padding: 9px 14px; background: #95a5a6; color: white; text-decoration: none; border-radius: 5px; font-size: 14px; }

        .table-card { background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 14px 16px; border-bottom: 1px solid #f1f2f6; text-align: left; font-size: 14px; vertical-align: middle; }
        th { background: #2f3640; color: white; font-size: 13px; text-transform: uppercase; }
        .badge { padding: 4px 9px; border-radius: 4px; font-size: 12px; font-weight: 600; }
        .st-show { background: #d4edda; color: #155724; }
        .st-hide { background: #f8d7da; color: #721c24; }
        .btn-sm { padding: 6px 10px; color: white; text-decoration: none; border-radius: 4px; font-size: 12px; font-weight: 600; }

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
            <a href="/DOANBe1/adminreview" class="active">⭐ Quản lý đánh giá</a>
            <a href="/DOANBe1/adminsupport">💬 Hỗ trợ khách hàng</a>
            <a href="/DOANBe1/adminserial">🔢 Quản lý số Seri</a>
            <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
        <a href="/DOANBe1/adminuser">👥 Quản lý người dùng</a>
    <?php endif; ?>
            <a href="/DOANBe1/" target="_blank">🌐 Xem trang chủ</a>
            <a href="/DOANBe1/auth/logout" style="color: #ff7675;">🚪 Đăng xuất</a>
        </div>

    <div class="main-content">
        <h1 style="margin-top: 0; font-size: 24px;">Quản lý đánh giá sản phẩm (<?= (int)($totalRecords ?? count($reviews ?? [])) ?>)</h1>

        <div class="filter-card">
            <form action="/DOANBe1/adminreview" method="GET" class="filter-form">
                <input type="text" name="keyword" placeholder="Tên sản phẩm, khách hàng, nội dung..." value="<?= htmlspecialchars($currentKeyword ?? '') ?>">
                <select name="rating">
                    <option value="">-- Tất cả mức sao --</option>
                    <option value="5" <?= ($currentRating === 5) ? 'selected' : '' ?>>5 Sao</option>
                    <option value="4" <?= ($currentRating === 4) ? 'selected' : '' ?>>4 Sao</option>
                    <option value="3" <?= ($currentRating === 3) ? 'selected' : '' ?>>3 Sao</option>
                    <option value="2" <?= ($currentRating === 2) ? 'selected' : '' ?>>2 Sao</option>
                    <option value="1" <?= ($currentRating === 1) ? 'selected' : '' ?>>1 Sao</option>
                </select>
                <button type="submit" class="btn-filter">Lọc đánh giá</button>
                <a href="/DOANBe1/adminreview" class="btn-reset">Đặt lại</a>
            </form>
        </div>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Thiết bị</th>
                        <th>Khách hàng</th>
                        <th>Số sao</th>
                        <th>Nội dung nhận xét</th>
                        <th>Trạng thái</th>
                        <th style="width: 145px;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($reviews)): ?>
                        <?php foreach ($reviews as $rv): ?>
                            <tr>
                                <td>#<?= $rv['id'] ?></td>
                                <td><strong><?= htmlspecialchars($rv['product_name']) ?></strong></td>
                                <td>
                                    <?= htmlspecialchars($rv['user_name']) ?><br>
                                    <small style="color: #7f8c8d;"><?= htmlspecialchars($rv['user_email']) ?></small>
                                </td>
                                <td style="color: #f39c12; font-weight: bold;"><?= str_repeat('★', (int)$rv['rating']) ?></td>
                                <td style="max-width: 280px; font-size: 13.5px;"><?= htmlspecialchars($rv['comment'] ?? '') ?></td>
                                <td>
                                    <?php if ((int)$rv['status'] === 1): ?>
                                        <span class="badge st-show">Hiển thị</span>
                                    <?php else: ?>
                                        <span class="badge st-hide">Đang ẩn</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="/DOANBe1/adminreview/toggleStatus/<?= $rv['id'] ?>/<?= $rv['status'] ?>" class="btn-sm" style="background: #f39c12;">
                                        <?= (int)$rv['status'] === 1 ? 'Ẩn' : 'Hiện' ?>
                                    </a>
                                    <a href="/DOANBe1/adminreview/delete/<?= $rv['id'] ?>" class="btn-sm" style="background: #e74c3c;" onclick="return confirm('Xóa đánh giá này?')">Xóa</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="7" style="text-align: center; padding: 30px; color: #7f8c8d;">Chưa có đánh giá nào.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Thanh phân trang -->
        <?php if (($totalPages ?? 1) > 1): ?>
            <?php
                $buildPageUrl = function ($pageNum) use ($currentKeyword, $currentRating) {
                    $params = ['page' => $pageNum];
                    if (!empty($currentKeyword)) {
                        $params['keyword'] = $currentKeyword;
                    }
                    if (!empty($currentRating)) {
                        $params['rating'] = $currentRating;
                    }
                    return '/DOANBe1/adminreview?' . http_build_query($params);
                };

                $startPage = max(1, $currentPage - 2);
                $endPage   = min($totalPages, $currentPage + 2);
            ?>
            <div class="pagination-wrap">
                <div class="pagination-info">
                    Trang <strong><?= $currentPage ?></strong> / <strong><?= $totalPages ?></strong> (Hiển thị tối đa 10 đánh giá/trang)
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