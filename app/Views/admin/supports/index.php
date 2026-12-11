<?php
/**
 * @var string $pageTitle
 * @var array $tickets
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
    <title><?= htmlspecialchars($pageTitle ?? 'Quản lý hỗ trợ khách hàng') ?></title>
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

        .ticket-card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); margin-bottom: 16px; border-left: 4px solid #e67e22; }
        .ticket-card.replied { border-left-color: #27ae60; }
        .reply-form textarea { width: 100%; padding: 10px; border: 1px solid #dcdde1; border-radius: 5px; font-family: inherit; margin-top: 10px; }
        .btn-reply { padding: 8px 16px; background: #27ae60; color: white; border: none; border-radius: 4px; font-weight: 600; cursor: pointer; margin-top: 8px; }
        .btn-del { padding: 8px 12px; background: #e74c3c; color: white; text-decoration: none; border-radius: 4px; font-size: 12.5px; font-weight: 600; }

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
            <a href="/DOANBe1/adminsupport" class="active">💬 Hỗ trợ khách hàng</a>
            <a href="/DOANBe1/adminserial">🔢 Quản lý số Seri</a>
            <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
        <a href="/DOANBe1/adminuser">👥 Quản lý người dùng</a>
    <?php endif; ?>
            <a href="/DOANBe1/" target="_blank">🌐 Xem trang chủ</a>
            <a href="/DOANBe1/auth/logout" style="color: #ff7675;">🚪 Đăng xuất</a>
        </div>

    <div class="main-content">
        <h1 style="margin-top: 0; font-size: 24px;">Yêu cầu hỗ trợ khách hàng (<?= (int)($totalRecords ?? count($tickets ?? [])) ?>)</h1>

        <div class="filter-card">
            <form action="/DOANBe1/adminsupport" method="GET" class="filter-form">
                <input type="text" name="keyword" placeholder="Tên khách, email, chủ đề..." value="<?= htmlspecialchars($currentKeyword ?? '') ?>">
                <select name="status">
                    <option value="">-- Tất cả trạng thái --</option>
                    <option value="open" <?= ($currentStatus === 'open') ? 'selected' : '' ?>>Chờ phản hồi</option>
                    <option value="replied" <?= ($currentStatus === 'replied') ? 'selected' : '' ?>>Đã phản hồi</option>
                </select>
                <button type="submit" class="btn-filter">Lọc yêu cầu</button>
            </form>
        </div>

        <?php if (!empty($tickets)): ?>
            <?php foreach ($tickets as $tk): ?>
                <div class="ticket-card <?= $tk['status'] === 'replied' ? 'replied' : '' ?>">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 10px;">
                        <div>
                            <strong style="font-size: 16px;">#<?= $tk['id'] ?> — <?= htmlspecialchars($tk['subject']) ?></strong>
                            <div style="font-size: 13px; color: #7f8c8d; margin-top: 4px;">
                                Người gửi: <strong><?= htmlspecialchars($tk['customer_name']) ?></strong> | Email: <?= htmlspecialchars($tk['customer_email']) ?> | SĐT: <?= htmlspecialchars($tk['customer_phone'] ?? 'N/A') ?>
                            </div>
                        </div>
                        <a href="/DOANBe1/adminsupport/delete/<?= $tk['id'] ?>" class="btn-del" onclick="return confirm('Xóa yêu cầu này?')">Xóa</a>
                    </div>

                    <p style="background: #f8f9fa; padding: 12px; border-radius: 5px; margin: 12px 0; font-size: 14px;">
                        <?= nl2br(htmlspecialchars($tk['message'])) ?>
                    </p>

                    <form action="/DOANBe1/adminsupport/reply" method="POST" class="reply-form">
                        <input type="hidden" name="ticket_id" value="<?= $tk['id'] ?>">
                        <label style="font-size: 13px; font-weight: 600; color: #2980b9;">Nội dung phản hồi khách hàng:</label>
                        <textarea name="admin_reply" rows="2" required placeholder="Nhập nội dung tư vấn / giải đáp cho khách hàng..."><?= htmlspecialchars($tk['admin_reply'] ?? '') ?></textarea>
                        <button type="submit" class="btn-reply">Gửi phản hồi & Thông báo cho khách</button>
                    </form>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div style="background: white; padding: 30px; text-align: center; border-radius: 8px; color: #7f8c8d;">Không có yêu cầu hỗ trợ nào.</div>
        <?php endif; ?>

        <!-- Thanh phân trang -->
        <?php if (($totalPages ?? 1) > 1): ?>
            <?php
                $buildPageUrl = function ($pageNum) use ($currentKeyword, $currentStatus) {
                    $params = ['page' => $pageNum];
                    if (!empty($currentKeyword)) {
                        $params['keyword'] = $currentKeyword;
                    }
                    if (!empty($currentStatus)) {
                        $params['status'] = $currentStatus;
                    }
                    return '/DOANBe1/adminsupport?' . http_build_query($params);
                };

                $startPage = max(1, $currentPage - 2);
                $endPage   = min($totalPages, $currentPage + 2);
            ?>
            <div class="pagination-wrap">
                <div class="pagination-info">
                    Trang <strong><?= $currentPage ?></strong> / <strong><?= $totalPages ?></strong> (Hiển thị tối đa 10 yêu cầu/trang)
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