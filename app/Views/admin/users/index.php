<?php
/**
 * @var string $pageTitle
 * @var array $users
 * @var array|null $currentUser
 * @var string $currentKeyword
 * @var string $currentRole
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
    <title><?= htmlspecialchars($pageTitle ?? 'Quản lý người dùng') ?></title>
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

        .filter-card { background: white; padding: 16px 20px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .filter-form { display: flex; gap: 12px; flex-wrap: wrap; align-items: center; }
        .filter-form input, .filter-form select { padding: 9px 12px; border: 1px solid #dcdde1; border-radius: 5px; font-size: 14px; min-width: 210px; }
        .btn-filter { padding: 9px 18px; background: #2980b9; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: 600; }
        .btn-reset { padding: 9px 14px; background: #95a5a6; color: white; text-decoration: none; border-radius: 5px; font-size: 14px; }

        .table-card { background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 14px 16px; border-bottom: 1px solid #f1f2f6; text-align: left; font-size: 14px; vertical-align: middle; }
        th { background: #2f3640; color: white; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; }
        tr:hover { background: #f8fbff; }

        .user-cell { display: flex; align-items: center; gap: 12px; }
        .avatar-circle {
            width: 38px; height: 38px; border-radius: 50%; background: #3498db; color: white;
            font-weight: bold; font-size: 15px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .avatar-admin { background: #8e44ad; }
        .avatar-staff { background: #2980b9; }
        .avatar-customer { background: #16a085; }

        .role-form { display: flex; gap: 6px; align-items: center; }
        .role-select { padding: 6px 10px; border-radius: 4px; border: 1px solid #dcdde1; font-size: 13px; background: #fff; }
        .btn-save-role { padding: 6px 12px; background: #2980b9; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 12px; font-weight: 600; }

        .status-badge { display: inline-block; padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: 600; }
        .status-active { background: #d4edda; color: #155724; }
        .status-locked { background: #f8d7da; color: #721c24; }

        .action-group { display: flex; gap: 5px; flex-wrap: wrap; }
        .btn-action { display: inline-block; padding: 6px 10px; border-radius: 4px; color: white; text-decoration: none; font-size: 12px; font-weight: 600; }
        .btn-detail { background: #3498db; }
        .btn-lock { background: #f39c12; }
        .btn-unlock { background: #27ae60; }
        .btn-delete { background: #e74c3c; }
        .self-tag { display: inline-block; padding: 2px 7px; background: #eaf2f8; color: #2980b9; border-radius: 4px; font-size: 11px; font-weight: bold; margin-left: 5px; }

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
            <a href="/DOANBe1/adminserial">🔢 Quản lý số Seri</a>
            <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
        <a href="/DOANBe1/adminuser" class="active">👥 Quản lý người dùng</a>
    <?php endif; ?>
            <a href="/DOANBe1/" target="_blank">🌐 Xem trang chủ</a>
            <a href="/DOANBe1/auth/logout" style="color: #ff7675;">🚪 Đăng xuất</a>
        </div>

    <div class="main-content">
        <div class="top-bar">
            <div>
                <h1><?= htmlspecialchars($pageTitle ?? 'Quản lý người dùng') ?></h1>
                <small style="color: #7f8c8d;">Tổng cộng: <strong><?= (int)($totalRecords ?? count($users ?? [])) ?></strong> tài khoản trong hệ thống</small>
            </div>
        </div>

        <?php if (isset($_GET['msg'])): ?>
            <?php if ($_GET['msg'] === 'role_updated'): ?>
                <div class="alert-success">✓ Đã cập nhật phân quyền người dùng thành công!</div>
            <?php elseif ($_GET['msg'] === 'status_updated'): ?>
                <div class="alert-success">✓ Đã thay đổi trạng thái hoạt động của tài khoản!</div>
            <?php elseif ($_GET['msg'] === 'deleted'): ?>
                <div class="alert-success">✓ Đã xóa tài khoản người dùng khỏi hệ thống!</div>
            <?php elseif ($_GET['msg'] === 'self_error'): ?>
                <div class="alert-error">⚠ Không thể tự xóa, tự khóa hoặc tự hạ quyền tài khoản Admin đang đăng nhập!</div>
            <?php elseif ($_GET['msg'] === 'delete_fk_error'): ?>
                <div class="alert-error">⚠ Không thể xóa tài khoản đã phát sinh đơn hàng/hợp đồng thuê. Vui lòng sử dụng chức năng <strong>Khóa TK</strong>!</div>
            <?php endif; ?>
        <?php endif; ?>

        <!-- Thanh tìm kiếm & lọc -->
        <div class="filter-card">
            <form action="/DOANBe1/adminuser" method="GET" class="filter-form">
                <input type="text" name="keyword" placeholder="Tìm theo tên, email, số điện thoại..." value="<?= htmlspecialchars($currentKeyword ?? '') ?>">
                
                <select name="role">
                    <option value="">-- Tất cả vai trò --</option>
                    <option value="admin" <?= ($currentRole === 'admin') ? 'selected' : '' ?>>Quản trị viên (Admin)</option>
                    <option value="staff" <?= ($currentRole === 'staff') ? 'selected' : '' ?>>Nhân viên (Staff)</option>
                    <option value="customer" <?= ($currentRole === 'customer') ? 'selected' : '' ?>>Khách hàng (Customer)</option>
                </select>

                <select name="status">
                    <option value="">-- Tất cả trạng thái --</option>
                    <option value="1" <?= ($currentStatus === '1') ? 'selected' : '' ?>>Đang hoạt động</option>
                    <option value="0" <?= ($currentStatus === '0') ? 'selected' : '' ?>>Đã khóa</option>
                </select>

                <button type="submit" class="btn-filter">Lọc tài khoản</button>
                <a href="/DOANBe1/adminuser" class="btn-reset">Đặt lại</a>
            </form>
        </div>

        <!-- Bảng danh sách người dùng -->
        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th style="width: 60px;">ID</th>
                        <th>Thành viên</th>
                        <th>Số điện thoại</th>
                        <th>Phân quyền</th>
                        <th>Trạng thái</th>
                        <th>Ngày tham gia</th>
                        <th style="width: 215px;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $u): ?>
                            <?php
                                $isSelf      = ($currentUser && (int)$currentUser['id'] === (int)$u['id']);
                                $firstLetter = mb_strtoupper(mb_substr(trim($u['name'] ?? 'U'), 0, 1, 'UTF-8'), 'UTF-8');
                                $avatarClass = 'avatar-customer';
                                if (($u['role'] ?? '') === 'admin') $avatarClass = 'avatar-admin';
                                elseif (($u['role'] ?? '') === 'staff') $avatarClass = 'avatar-staff';
                            ?>
                            <tr>
                                <td><strong>#<?= $u['id'] ?></strong></td>
                                <td>
                                    <div class="user-cell">
                                        <div class="avatar-circle <?= $avatarClass ?>"><?= htmlspecialchars($firstLetter) ?></div>
                                        <div>
                                            <div style="font-weight: 600; color: #2c3e50;">
                                                <?= htmlspecialchars($u['name'] ?? '') ?>
                                                <?php if ($isSelf): ?>
                                                    <span class="self-tag">Bạn</span>
                                                <?php endif; ?>
                                            </div>
                                            <small style="color: #7f8c8d;"><?= htmlspecialchars($u['email'] ?? '') ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td style="color: #57606f;">
                                    <?= !empty($u['phone']) ? htmlspecialchars($u['phone']) : '<em style="color:#bdc3c7;">Chưa có</em>' ?>
                                </td>
                                <td>
                                    <form action="/DOANBe1/adminuser/updateRole" method="POST" class="role-form">
                                        <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                        <select name="role" class="role-select" <?= $isSelf ? 'disabled' : '' ?>>
                                            <option value="customer" <?= ($u['role'] ?? '') === 'customer' ? 'selected' : '' ?>>Khách hàng</option>
                                            <option value="staff" <?= ($u['role'] ?? '') === 'staff' ? 'selected' : '' ?>>Nhân viên</option>
                                            <option value="admin" <?= ($u['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Quản trị viên</option>
                                        </select>
                                        <?php if (!$isSelf): ?>
                                            <button type="submit" class="btn-save-role">Lưu</button>
                                        <?php endif; ?>
                                    </form>
                                </td>
                                <td>
                                    <?php if ((int)($u['status'] ?? 1) === 1): ?>
                                        <span class="status-badge status-active">Hoạt động</span>
                                    <?php else: ?>
                                        <span class="status-badge status-locked">Đã khóa</span>
                                    <?php endif; ?>
                                </td>
                                <td style="font-size: 13px; color: #57606f;">
                                    <?= !empty($u['created_at']) ? date('d/m/Y', strtotime($u['created_at'])) : '' ?>
                                </td>
                                <td>
                                    <div class="action-group">
                                        <a href="/DOANBe1/adminuser/detail/<?= $u['id'] ?>" class="btn-action btn-detail">Chi tiết</a>
                                        
                                        <?php if (!$isSelf): ?>
                                            <a href="/DOANBe1/adminuser/toggleStatus/<?= $u['id'] ?>/<?= (int)($u['status'] ?? 1) ?>" 
                                               class="btn-action <?= (int)($u['status'] ?? 1) === 1 ? 'btn-lock' : 'btn-unlock' ?>"
                                               onclick="return confirm('Thay đổi trạng thái tài khoản này?')">
                                                <?= (int)($u['status'] ?? 1) === 1 ? 'Khóa' : 'Mở' ?>
                                            </a>

                                            <a href="/DOANBe1/adminuser/delete/<?= $u['id'] ?>" 
                                               class="btn-action btn-delete"
                                               onclick="return confirm('Bạn có chắc chắn muốn XÓA VĨNH VIỄN người dùng này?')">
                                                Xóa
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 30px; color: #7f8c8d;">
                                Không tìm thấy tài khoản nào phù hợp.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Thanh phân trang -->
        <?php if (($totalPages ?? 1) > 1): ?>
            <?php
                $buildPageUrl = function ($pageNum) use ($currentKeyword, $currentRole, $currentStatus) {
                    $params = ['page' => $pageNum];
                    if (!empty($currentKeyword)) {
                        $params['keyword'] = $currentKeyword;
                    }
                    if (!empty($currentRole)) {
                        $params['role'] = $currentRole;
                    }
                    if ($currentStatus !== '' && $currentStatus !== null) {
                        $params['status'] = $currentStatus;
                    }
                    return '/DOANBe1/adminuser?' . http_build_query($params);
                };

                $startPage = max(1, $currentPage - 2);
                $endPage   = min($totalPages, $currentPage + 2);
            ?>
            <div class="pagination-wrap">
                <div class="pagination-info">
                    Trang <strong><?= $currentPage ?></strong> / <strong><?= $totalPages ?></strong> (Hiển thị tối đa 10 tài khoản/trang)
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