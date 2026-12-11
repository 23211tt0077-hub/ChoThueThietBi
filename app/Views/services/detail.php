<?php
/**
 * @var string $pageTitle
 * @var array $package
 * @var string $successMsg
 */
require_once __DIR__ . '/../layouts/header.php';
$lines = array_filter(array_map('trim', explode("\n", $package['included_items'] ?? '')));
?>

<style>
    .pkg-detail-grid { display: grid; grid-template-columns: 1.3fr 1fr; gap: 25px; margin-top: 20px; }
    @media (max-width: 768px) { .pkg-detail-grid { grid-template-columns: 1fr; } }
    .box-card { background: white; padding: 28px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); }
    .form-group { margin-bottom: 15px; }
    .form-group label { display: block; margin-bottom: 6px; font-weight: bold; font-size: 14px; }
    .form-group input, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
    .btn-book { width: 100%; padding: 13px; background: #27ae60; color: white; border: none; border-radius: 5px; font-size: 15px; font-weight: bold; cursor: pointer; }
    .alert-ok { background: #d4edda; color: #155724; padding: 15px; border-radius: 6px; border-left: 4px solid #28a745; margin-bottom: 20px; }
</style>

<a href="/DOANBe1/service" style="color: #3498db; text-decoration: none; font-weight: bold;">← Quay lại danh sách gói dịch vụ</a>

<?php if (!empty($successMsg)): ?>
    <div class="alert-ok" style="margin-top: 15px;"><?= htmlspecialchars($successMsg) ?></div>
<?php endif; ?>

<div class="pkg-detail-grid">
    <div class="box-card">
        <h2 style="margin-top: 0; color: #2c3e50;"><?= htmlspecialchars($package['name']) ?></h2>
        <div style="font-size: 24px; font-weight: bold; color: #c0392b; margin: 12px 0;">
            <?= number_format($package['price'] ?? 0) ?> VNĐ / <?= htmlspecialchars($package['duration_unit'] ?? 'ngày') ?>
        </div>
        <p style="color: #57606f;"><?= htmlspecialchars($package['description'] ?? '') ?></p>

        <h4 style="border-top: 1px solid #eee; padding-top: 15px;">Danh mục thiết bị & hỗ trợ bao gồm:</h4>
        <ul style="line-height: 2; color: #2c3e50;">
            <?php foreach ($lines as $line): ?>
                <li><?= htmlspecialchars($line) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>

    <div class="box-card">
        <h3 style="margin-top: 0;">Đăng ký thuê gói dịch vụ</h3>
        <form action="/DOANBe1/service/detail/<?= $package['id'] ?>" method="POST">
            <div class="form-group">
                <label>Họ và tên người liên hệ (*):</label>
                <input type="text" name="customer_name" value="<?= htmlspecialchars($currentUser['name'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Số điện thoại (*):</label>
                <input type="text" name="customer_phone" value="<?= htmlspecialchars($currentUser['phone'] ?? '') ?>" required placeholder="Nhập số điện thoại để kỹ thuật liên hệ">
            </div>
            <div class="form-group">
                <label>Thời gian & Địa điểm tổ chức:</label>
                <textarea name="event_note" rows="3" placeholder="Ví dụ: Ngày 20/11 tại Quận 1, TP.HCM..."></textarea>
            </div>
            <button type="submit" class="btn-book">Gửi yêu cầu đặt gói</button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>