<?php
/**
 * @var string $pageTitle
 * @var array|null $user
 * @var array $myTickets
 * @var string $successMsg
 * @var string $errorMsg
 */
require_once __DIR__ . '/../layouts/header.php';
?>

<style>
    .support-grid {
        display: grid;
        grid-template-columns: 1.1fr 1.2fr;
        gap: 25px;
        margin-top: 20px;
        align-items: start;
    }
    @media (max-width: 850px) { .support-grid { grid-template-columns: 1fr; } }
    .sup-card { background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
    .sup-card h3 { margin-top: 0; border-bottom: 2px solid #f1f2f6; padding-bottom: 10px; color: #2c3e50; }
    .form-group { margin-bottom: 15px; }
    .form-group label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 14px; }
    .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #dcdde1; border-radius: 5px; font-size: 14px; font-family: inherit; box-sizing: border-box; }
    .btn-send { width: 100%; padding: 12px; background: #27ae60; color: #fff; border: none; border-radius: 5px; font-weight: bold; font-size: 15px; cursor: pointer; }
    .ticket-item { border: 1px solid #eee; border-radius: 6px; padding: 14px; margin-bottom: 12px; background: #fafafa; }
    .reply-box { background: #eef7ff; border-left: 3px solid #2980b9; padding: 10px 12px; margin-top: 10px; border-radius: 4px; font-size: 13.5px; }
    .alert-ok { background: #d4edda; color: #155724; padding: 12px; border-radius: 5px; margin-bottom: 15px; border-left: 4px solid #28a745; }
    .alert-err { background: #fdecea; color: #c0392b; padding: 12px; border-radius: 5px; margin-bottom: 15px; border-left: 4px solid #c0392b; }
</style>

<h2><?= htmlspecialchars($pageTitle ?? 'Trung tâm hỗ trợ khách hàng') ?></h2>

<?php if (!empty($successMsg)): ?>
    <div class="alert-ok">✓ <?= htmlspecialchars($successMsg) ?></div>
<?php endif; ?>
<?php if (!empty($errorMsg)): ?>
    <div class="alert-err">⚠ <?= htmlspecialchars($errorMsg) ?></div>
<?php endif; ?>

<div class="support-grid">
    <!-- Form gửi yêu cầu -->
    <div class="sup-card">
        <h3>Gửi yêu cầu hỗ trợ / Tư vấn thuê thiết bị</h3>
        <form action="/DOANBe1/support" method="POST">
            <div class="form-group">
                <label>Họ và tên (*):</label>
                <input type="text" name="customer_name" value="<?= htmlspecialchars($user['name'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Email liên hệ (*):</label>
                <input type="email" name="customer_email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Số điện thoại:</label>
                <input type="text" name="customer_phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Chủ đề hỗ trợ (*):</label>
                <select name="subject" required>
                    <option value="Tư vấn chọn thiết bị thuê sự kiện">Tư vấn chọn thiết bị thuê sự kiện</option>
                    <option value="Hỗ trợ kỹ thuật / Lắp đặt vận hành">Hỗ trợ kỹ thuật / Lắp đặt vận hành</option>
                    <option value="Gia hạn hợp đồng / Đổi trả thiết bị">Gia hạn hợp đồng / Đổi trả thiết bị</option>
                    <option value="Báo giá dự án & Hóa đơn VAT">Báo giá dự án & Hóa đơn VAT</option>
                    <option value="Khiếu nại & Góp ý dịch vụ">Khiếu nại & Góp ý dịch vụ</option>
                </select>
            </div>
            <div class="form-group">
                <label>Nội dung chi tiết (*):</label>
                <textarea name="message" rows="4" required placeholder="Mô tả vấn đề hoặc danh sách thiết bị bạn cần tư vấn..."></textarea>
            </div>
            <button type="submit" class="btn-send">Gửi yêu cầu hỗ trợ</button>
        </form>
    </div>

    <!-- Lịch sử yêu cầu của bạn -->
    <div class="sup-card">
        <h3>Lịch sử yêu cầu hỗ trợ của bạn</h3>
        <?php if (!$user): ?>
            <p style="color: #7f8c8d; font-size: 14px;">
                <a href="/DOANBe1/auth/login" style="color: #2980b9; font-weight: bold;">Đăng nhập</a> để lưu và theo dõi trực tiếp phản hồi từ kỹ thuật viên tại đây.
            </p>
        <?php elseif (!empty($myTickets)): ?>
            <?php foreach ($myTickets as $tk): ?>
                <div class="ticket-item">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 6px;">
                        <strong>#<?= $tk['id'] ?> — <?= htmlspecialchars($tk['subject']) ?></strong>
                        <span style="font-size: 12px; font-weight: bold; color: <?= $tk['status'] === 'replied' ? '#27ae60' : '#e67e22' ?>;">
                            <?= $tk['status'] === 'replied' ? 'Đã phản hồi' : 'Đang chờ xử lý' ?>
                        </span>
                    </div>
                    <p style="margin: 6px 0; font-size: 13.5px; color: #34495e;"><?= nl2br(htmlspecialchars($tk['message'])) ?></p>
                    <small style="color: #95a5a6;">Gửi lúc: <?= date('d/m/Y H:i', strtotime($tk['created_at'])) ?></small>

                    <?php if (!empty($tk['admin_reply'])): ?>
                        <div class="reply-box">
                            <strong>Phản hồi từ ChoThueThietBi Support:</strong><br>
                            <?= nl2br(htmlspecialchars($tk['admin_reply'])) ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="color: #7f8c8d; font-size: 14px;">Bạn chưa gửi yêu cầu hỗ trợ nào.</p>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>