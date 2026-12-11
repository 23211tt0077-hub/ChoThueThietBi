<?php
/**
 * @var string $pageTitle
 * @var array $vouchers
 * @var array|null $editVoucher
 * @var array $subscribers
 * @var string $currentKeyword
 * @var int $currentPage
 * @var int $totalPages
 * @var int $totalRecords
 */
$msg = $_GET['msg'] ?? '';
$msgMap = [
    'created'         => ['ok',  '✓ Đã tạo mã giảm giá mới thành công!'],
    'updated'         => ['ok',  '✓ Đã cập nhật thông tin mã giảm giá!'],
    'deleted'         => ['ok',  '✓ Đã xóa mã giảm giá khỏi hệ thống!'],
    'duplicate'       => ['err', '✕ Mã Voucher này đã tồn tại, vui lòng nhập mã khác!'],
    'invalid'         => ['err', '✕ Vui lòng nhập đầy đủ mã Voucher, mức giảm và hạn sử dụng!'],
    'invalid_percent' => ['err', '✕ Mức giảm theo phần trăm (%) không được vượt quá 100%!']
];
$now = time();
$defaultExpired = !empty($editVoucher['expired_at'])
    ? date('Y-m-d\TH:i', strtotime($editVoucher['expired_at']))
    : date('Y-m-d\TH:i', strtotime('+30 days'));
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="/DOANBe1/public/images/favicon.avif">
    <title><?= htmlspecialchars($pageTitle ?? 'Quản lý Voucher') ?></title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; margin: 0; background: #f4f6f9; color: #2c3e50; }
        .sidebar { width: 230px; background: #1e272e; height: 100vh; position: fixed; color: white; padding-top: 20px; }
        .sidebar h2 { text-align: center; font-size: 18px; color: #3498db; margin-bottom: 25px; letter-spacing: 1px; }
        .sidebar a { display: block; color: #d2dae2; padding: 13px 20px; text-decoration: none; border-bottom: 1px solid #2f3640; font-size: 14px; }
        .sidebar a:hover, .sidebar a.active { background: #2f3640; color: #3498db; border-left: 4px solid #3498db; }

        .main-content { margin-left: 230px; padding: 30px; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); margin-bottom: 22px; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(175px, 1fr)); gap: 12px; align-items: end; }
        .form-grid label { display: block; font-size: 12.5px; font-weight: 600; margin-bottom: 4px; }
        .form-grid input, .form-grid select { width: 100%; padding: 8px 10px; border: 1px solid #dcdde1; border-radius: 5px; font-size: 13.5px; }
        .btn-green { padding: 9px 16px; background: #27ae60; color: white; border: none; border-radius: 5px; font-weight: 600; cursor: pointer; }
        .btn-green:hover { background: #219150; }

        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 14px; border-bottom: 1px solid #f1f2f6; text-align: left; font-size: 13.5px; }
        th { background: #2f3640; color: white; text-transform: uppercase; font-size: 12.5px; }
        tr:hover td { background: #f8fafc; }
        .code-pill { background: #eef7ff; color: #1f6391; padding: 4px 10px; border-radius: 4px; font-family: monospace; font-weight: bold; border: 1px dashed #2980b9; }
        .btn-sm { display: inline-block; padding: 5px 10px; color: white; text-decoration: none; border-radius: 4px; font-size: 12px; font-weight: 600; }
        .badge-ok  { background: #dcfce7; color: #15803d; padding: 3px 9px; border-radius: 999px; font-size: 12px; font-weight: 700; }
        .badge-err { background: #fee2e2; color: #b91c1c; padding: 3px 9px; border-radius: 999px; font-size: 12px; font-weight: 700; }
        .badge-warn{ background: #fef3c7; color: #b45309; padding: 3px 9px; border-radius: 999px; font-size: 12px; font-weight: 700; }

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
            <a href="/DOANBe1/adminvoucher" class="active">🎟 Voucher</a>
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
        <h1 style="margin-top: 0; font-size: 24px;">Quản lý Mã giảm giá (Voucher) &amp; Đăng ký bản tin</h1>

        <?php if (isset($msgMap[$msg])): ?>
            <?php [$mType, $mText] = $msgMap[$msg]; ?>
            <div style="padding: 12px 16px; border-radius: 6px; margin-bottom: 18px; font-weight: 600; font-size: 14px;
                        background: <?= $mType === 'ok' ? '#dcfce7' : '#fee2e2' ?>;
                        color: <?= $mType === 'ok' ? '#166534' : '#991b1b' ?>;
                        border: 1px solid <?= $mType === 'ok' ? '#86efac' : '#fecaca' ?>;">
                <?= htmlspecialchars($mText) ?>
            </div>
        <?php endif; ?>

        <!-- Form tạo / sửa Voucher -->
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
                <h3 style="margin: 0;">
                    <?= $editVoucher ? '✏️ Chỉnh sửa Voucher: ' . htmlspecialchars($editVoucher['code']) : '+ Tạo mã Voucher khuyến mãi mới' ?>
                </h3>
                <?php if ($editVoucher): ?>
                    <a href="/DOANBe1/adminvoucher" style="font-size: 13px; color: #e74c3c; text-decoration: none; font-weight: 600;">✕ Hủy chỉnh sửa</a>
                <?php endif; ?>
            </div>

            <form action="/DOANBe1/adminvoucher/save" method="POST" class="form-grid">
                <input type="hidden" name="id" value="<?= (int)($editVoucher['id'] ?? 0) ?>">

                <div>
                    <label>Mã Voucher (*):</label>
                    <input type="text" name="code" required placeholder="VD: SUMMER20" style="text-transform: uppercase; font-weight: 700;"
                           value="<?= htmlspecialchars($editVoucher['code'] ?? '') ?>">
                </div>
                <div>
                    <label>Loại giảm giá:</label>
                    <select name="discount_type">
                        <option value="fixed" <?= ($editVoucher['discount_type'] ?? 'fixed') === 'fixed' ? 'selected' : '' ?>>Giảm tiền cố định (VNĐ)</option>
                        <option value="percent" <?= ($editVoucher['discount_type'] ?? '') === 'percent' ? 'selected' : '' ?>>Giảm theo phần trăm (%)</option>
                    </select>
                </div>
                <div>
                    <label>Mức giảm (*):</label>
                    <input type="number" name="discount_value" required min="1" step="any" placeholder="VD: 10 hoặc 200000"
                           value="<?= isset($editVoucher['discount_value']) ? (float)$editVoucher['discount_value'] : '' ?>">
                </div>
                <div>
                    <label>Đơn tối thiểu (VNĐ):</label>
                    <input type="number" name="min_order_value" min="0" step="1000"
                           value="<?= isset($editVoucher['min_order_value']) ? (float)$editVoucher['min_order_value'] : 0 ?>">
                </div>
                <div>
                    <label>Số lượt còn lại:</label>
                    <input type="number" name="quantity" required min="0"
                           value="<?= isset($editVoucher['quantity']) ? (int)$editVoucher['quantity'] : 100 ?>">
                </div>
                <div>
                    <label>Hạn sử dụng (*):</label>
                    <input type="datetime-local" name="expired_at" required value="<?= htmlspecialchars($defaultExpired) ?>">
                </div>
                <div>
                    <button type="submit" class="btn-green" style="width: 100%; background: <?= $editVoucher ? '#2980b9' : '#27ae60' ?>;">
                        <?= $editVoucher ? '💾 Lưu cập nhật' : '＋ Tạo Voucher' ?>
                    </button>
                </div>
            </form>
        </div>

        <!-- Bảng Voucher -->
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 14px;">
                <h3 style="margin: 0;">Danh sách Voucher hiện hành (<?= (int)($totalRecords ?? count($vouchers ?? [])) ?>)</h3>
                <form action="/DOANBe1/adminvoucher" method="GET" style="display: flex; gap: 6px;">
                    <input type="text" name="keyword" placeholder="Tìm theo mã code..." value="<?= htmlspecialchars($currentKeyword ?? '') ?>"
                           style="padding: 7px 10px; border: 1px solid #dcdde1; border-radius: 5px; font-size: 13px;">
                    <button type="submit" class="btn-green" style="padding: 7px 14px; background: #2f3640;">Tìm</button>
                    <?php if (!empty($currentKeyword)): ?>
                        <a href="/DOANBe1/adminvoucher" class="btn-sm" style="background: #95a5a6; padding: 8px 10px;">Xóa lọc</a>
                    <?php endif; ?>
                </form>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Mã Code</th>
                        <th>Mức giảm</th>
                        <th>Đơn tối thiểu</th>
                        <th>Lượt còn lại</th>
                        <th>Hạn sử dụng</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($vouchers)): ?>
                        <?php foreach ($vouchers as $v): ?>
                            <?php
                                $isExpired = strtotime($v['expired_at']) < $now;
                                $isEmpty   = (int)$v['quantity'] <= 0;
                            ?>
                            <tr>
                                <td>#<?= (int)$v['id'] ?></td>
                                <td><span class="code-pill"><?= htmlspecialchars($v['code']) ?></span></td>
                                <td style="color: #c0392b;">
                                    <strong>
                                        <?= $v['discount_type'] === 'percent' ? ('-' . (float)$v['discount_value'] . '%') : ('-' . number_format($v['discount_value']) . ' đ') ?>
                                    </strong>
                                </td>
                                <td><?= number_format($v['min_order_value']) ?> đ</td>
                                <td><strong><?= (int)$v['quantity'] ?></strong> lượt</td>
                                <td><?= date('d/m/Y H:i', strtotime($v['expired_at'])) ?></td>
                                <td>
                                    <?php if ($isExpired): ?>
                                        <span class="badge-err">Hết hạn</span>
                                    <?php elseif ($isEmpty): ?>
                                        <span class="badge-warn">Hết lượt</span>
                                    <?php else: ?>
                                        <span class="badge-ok">Hoạt động</span>
                                    <?php endif; ?>
                                </td>
                                <td style="white-space: nowrap;">
                                    <a href="/DOANBe1/adminvoucher?edit=<?= (int)$v['id'] ?>" class="btn-sm" style="background: #2980b9;">Sửa</a>
                                    <a href="/DOANBe1/adminvoucher/delete/<?= (int)$v['id'] ?>" class="btn-sm" style="background: #e74c3c;"
                                       onclick="return confirm('Xóa mã Voucher <?= htmlspecialchars($v['code']) ?>?')">Xóa</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="8" style="text-align: center; color: #7f8c8d;">Không tìm thấy mã Voucher nào.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <!-- Thanh phân trang -->
            <?php if (($totalPages ?? 1) > 1): ?>
                <?php
                    $buildPageUrl = function ($pageNum) use ($currentKeyword) {
                        $params = ['page' => $pageNum];
                        if (!empty($currentKeyword)) {
                            $params['keyword'] = $currentKeyword;
                        }
                        return '/DOANBe1/adminvoucher?' . http_build_query($params);
                    };

                    $startPage = max(1, $currentPage - 2);
                    $endPage   = min($totalPages, $currentPage + 2);
                ?>
                <div class="pagination-wrap">
                    <div class="pagination-info">
                        Trang <strong><?= $currentPage ?></strong> / <strong><?= $totalPages ?></strong> (Hiển thị tối đa 10 voucher/trang)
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

        <!-- Danh sách Email đăng ký bản tin -->
        <div class="card">
            <h3 style="margin-top: 0;">Danh sách khách hàng đăng ký nhận bản tin Email (<?= count($subscribers ?? []) ?>)</h3>
            <table>
                <thead>
                    <tr>
                        <th style="width: 70px;">ID</th>
                        <th>Địa chỉ Email</th>
                        <th>Thời gian đăng ký</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($subscribers)): ?>
                        <?php foreach ($subscribers as $sub): ?>
                            <tr>
                                <td>#<?= $sub['id'] ?></td>
                                <td><strong><?= htmlspecialchars($sub['email']) ?></strong></td>
                                <td><?= date('d/m/Y H:i', strtotime($sub['created_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="3" style="text-align: center; color: #7f8c8d;">Chưa có khách hàng nào đăng ký bản tin.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>