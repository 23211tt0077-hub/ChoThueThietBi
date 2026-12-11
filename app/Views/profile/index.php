<?php
/**
 * @var string $pageTitle
 * @var array $user
 * @var int $orderCount
 * @var float|int $totalSpent
 */
require_once __DIR__ . '/../layouts/header.php';

$profileSuccess = $_SESSION['profile_success'] ?? '';
$profileError   = $_SESSION['profile_error'] ?? '';
$pwdSuccess     = $_SESSION['pwd_success'] ?? '';
$pwdError       = $_SESSION['pwd_error'] ?? '';

unset($_SESSION['profile_success'], $_SESSION['profile_error'], $_SESSION['pwd_success'], $_SESSION['pwd_error']);

$firstLetter = mb_strtoupper(mb_substr(trim($user['name'] ?? 'U'), 0, 1, 'UTF-8'), 'UTF-8');
?>

<style>
    .profile-layout {
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 25px;
        margin-top: 20px;
        align-items: start;
    }
    @media (max-width: 820px) {
        .profile-layout { grid-template-columns: 1fr; }
    }
    .profile-card {
        background: #fff;
        padding: 25px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        margin-bottom: 22px;
    }
    .profile-card h3 {
        margin-top: 0;
        margin-bottom: 18px;
        padding-bottom: 10px;
        border-bottom: 2px solid #f1f2f6;
        color: #2c3e50;
    }
    .avatar-large {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: linear-gradient(135deg, #2980b9, #3498db);
        color: #fff;
        font-size: 32px;
        font-weight: bold;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px auto;
    }
    .role-pill {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: bold;
        background: #eaf2f8;
        color: #2980b9;
        margin-top: 6px;
    }
    .stat-box {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-top: 1px solid #f1f2f6;
        font-size: 14px;
    }
    .form-group { margin-bottom: 16px; }
    .form-group label {
        display: block;
        margin-bottom: 6px;
        font-weight: 600;
        font-size: 14px;
        color: #34495e;
    }
    .form-group input, .form-group textarea {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #dcdde1;
        border-radius: 5px;
        font-size: 14px;
        font-family: inherit;
    }
    .form-group input:focus, .form-group textarea:focus {
        outline: none;
        border-color: #3498db;
    }
    .btn-save {
        padding: 11px 22px;
        background: #2980b9;
        color: #fff;
        border: none;
        border-radius: 5px;
        font-size: 14px;
        font-weight: bold;
        cursor: pointer;
    }
    .btn-save:hover { background: #1f6391; }
    .btn-pwd {
        padding: 11px 22px;
        background: #e67e22;
        color: #fff;
        border: none;
        border-radius: 5px;
        font-size: 14px;
        font-weight: bold;
        cursor: pointer;
    }
    .btn-pwd:hover { background: #d35400; }

    .alert-ok { background: #d4edda; color: #155724; padding: 12px 15px; border-radius: 6px; border-left: 4px solid #28a745; margin-bottom: 15px; font-size: 14px; }
    .alert-err { background: #fdecea; color: #c0392b; padding: 12px 15px; border-radius: 6px; border-left: 4px solid #c0392b; margin-bottom: 15px; font-size: 14px; }
</style>

<h2><?= htmlspecialchars($pageTitle ?? 'Thông tin tài khoản') ?></h2>

<div class="profile-layout">
    <!-- CỘT TRÁI: TÓM TẮT TÀI KHOẢN -->
    <div class="profile-card" style="text-align: center;">
        <div class="avatar-large"><?= htmlspecialchars($firstLetter) ?></div>
        <h3 style="border: none; margin-bottom: 4px; padding-bottom: 0;"><?= htmlspecialchars($user['name'] ?? '') ?></h3>
        <div style="color: #7f8c8d; font-size: 13.5px;"><?= htmlspecialchars($user['email'] ?? '') ?></div>
        
        <div>
            <span class="role-pill">
                <?php
                    $roleLabels = ['admin' => 'Quản trị viên', 'staff' => 'Nhân viên', 'customer' => 'Khách hàng thành viên'];
                    echo $roleLabels[$user['role'] ?? 'customer'] ?? 'Khách hàng';
                ?>
            </span>
        </div>

        <div style="margin-top: 20px; text-align: left;">
            <div class="stat-box">
                <span style="color: #7f8c8d;">Ngày tham gia:</span>
                <strong><?= !empty($user['created_at']) ? date('d/m/Y', strtotime($user['created_at'])) : 'N/A' ?></strong>
            </div>
            <div class="stat-box">
                <span style="color: #7f8c8d;">Tổng đơn đã đặt:</span>
                <strong><?= (int)($orderCount ?? 0) ?> đơn</strong>
            </div>
            <div class="stat-box">
                <span style="color: #7f8c8d;">Tổng chi tiêu:</span>
                <strong style="color: #c0392b;"><?= number_format($totalSpent ?? 0) ?> đ</strong>
            </div>
        </div>

        <div style="margin-top: 18px;">
            <a href="/DOANBe1/order/history" style="display: block; padding: 10px; background: #ecf0f1; color: #2c3e50; text-decoration: none; border-radius: 5px; font-weight: bold; font-size: 14px;">
                Xem lịch sử đơn hàng & thuê →
            </a>
        </div>
    </div>

    <!-- CỘT PHẢI: CẬP NHẬT THÔNG TIN & ĐỔI MẬT KHẨU -->
    <div>
        <!-- Form 1: Thông tin cá nhân -->
        <div class="profile-card">
            <h3>Cập nhật thông tin cá nhân</h3>

            <?php if (!empty($profileSuccess)): ?>
                <div class="alert-ok">✓ <?= htmlspecialchars($profileSuccess) ?></div>
            <?php endif; ?>
            <?php if (!empty($profileError)): ?>
                <div class="alert-err">⚠ <?= htmlspecialchars($profileError) ?></div>
            <?php endif; ?>

            <form action="/DOANBe1/profile/update" method="POST">
                <div class="form-group">
                    <label>Địa chỉ Email (Tài khoản đăng nhập):</label>
                    <input type="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" disabled style="background: #f8f9fa; color: #7f8c8d;">
                </div>

                <div class="form-group">
                    <label>Họ và tên (*):</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($user['name'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label>Số điện thoại liên hệ:</label>
                    <input type="text" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" placeholder="Ví dụ: 0901234567">
                </div>

                <div class="form-group">
                    <label>Địa chỉ nhận hàng / Lắp đặt mặc định:</label>
                    <textarea name="address" rows="3" placeholder="Nhập địa chỉ thường nhận thiết bị của bạn..."><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
                </div>

                <button type="submit" class="btn-save">Lưu thay đổi thông tin</button>
            </form>
        </div>

        <!-- Form 2: Đổi mật khẩu -->
        <div class="profile-card" id="password">
            <h3>Đổi mật khẩu bảo mật</h3>

            <?php if (!empty($pwdSuccess)): ?>
                <div class="alert-ok">✓ <?= htmlspecialchars($pwdSuccess) ?></div>
            <?php endif; ?>
            <?php if (!empty($pwdError)): ?>
                <div class="alert-err">⚠ <?= htmlspecialchars($pwdError) ?></div>
            <?php endif; ?>

            <form action="/DOANBe1/profile/changePassword" method="POST">
                <div class="form-group">
                    <label>Mật khẩu hiện tại (*):</label>
                    <input type="password" name="current_password" required placeholder="Nhập mật khẩu đang sử dụng">
                </div>

                <div class="form-group">
                    <label>Mật khẩu mới (tối thiểu 6 ký tự) (*):</label>
                    <input type="password" name="new_password" required minlength="6" placeholder="Nhập mật khẩu mới">
                </div>

                <div class="form-group">
                    <label>Xác nhận mật khẩu mới (*):</label>
                    <input type="password" name="confirm_password" required minlength="6" placeholder="Nhập lại mật khẩu mới">
                </div>

                <button type="submit" class="btn-pwd">Cập nhật mật khẩu mới</button>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>