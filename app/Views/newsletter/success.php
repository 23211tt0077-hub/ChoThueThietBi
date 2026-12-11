<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div style="max-width: 620px; margin: 60px auto; padding: 0 16px;">
    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 40px 32px; text-align: center; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.06);">
        
        <?php if (($status ?? '') === 'invalid'): ?>
            <div style="width: 64px; height: 64px; margin: 0 auto 20px; border-radius: 50%; background: #fef2f2; color: #dc2626; display: flex; align-items: center; justify-content: center; font-size: 28px; font-weight: bold;">
                !
            </div>
            <h1 style="font-size: 23px; color: #0f172a; margin: 0 0 12px 0;">Địa chỉ Email không hợp lệ</h1>
            <p style="color: #475569; font-size: 15px; line-height: 1.6; margin: 0 0 28px 0;">
                Email <strong><?= htmlspecialchars($email ?? '') ?></strong> chưa đúng định dạng. Vui lòng nhập lại địa chỉ email chính xác ở khung đăng ký bên dưới.
            </p>

        <?php elseif (($status ?? '') === 'error'): ?>
            <div style="width: 64px; height: 64px; margin: 0 auto 20px; border-radius: 50%; background: #fef2f2; color: #dc2626; display: flex; align-items: center; justify-content: center; font-size: 28px; font-weight: bold;">
                ×
            </div>
            <h1 style="font-size: 23px; color: #0f172a; margin: 0 0 12px 0;">Không thể hoàn tất đăng ký</h1>
            <p style="color: #475569; font-size: 15px; line-height: 1.6; margin: 0 0 28px 0;">
                Hệ thống đang gặp gián đoạn khi lưu thông tin. Vui lòng thử lại sau ít phút.
            </p>

        <?php elseif (($status ?? '') === 'exists'): ?>
            <div style="width: 64px; height: 64px; margin: 0 auto 20px; border-radius: 50%; background: #fefce8; color: #ca8a04; display: flex; align-items: center; justify-content: center; font-size: 28px; font-weight: bold;">
                i
            </div>
            <h1 style="font-size: 23px; color: #0f172a; margin: 0 0 12px 0;">Email đã được đăng ký trước đó</h1>
            <p style="color: #475569; font-size: 15px; line-height: 1.6; margin: 0 0 28px 0;">
                Địa chỉ <strong><?= htmlspecialchars($email ?? '') ?></strong> đã có trong danh sách nhận bản tin của <strong>ChoThueThietBi</strong>. Bạn vẫn sẽ nhận đầy đủ các chương trình khuyến mãi mới nhất.
            </p>

        <?php else: ?>
            <div style="width: 64px; height: 64px; margin: 0 auto 20px; border-radius: 50%; background: #ecfdf5; color: #16a34a; display: flex; align-items: center; justify-content: center; font-size: 28px; font-weight: bold;">
                ✓
            </div>
            <h1 style="font-size: 23px; color: #0f172a; margin: 0 0 12px 0;">Đăng ký nhận bản tin thành công!</h1>
            <p style="color: #475569; font-size: 15px; line-height: 1.6; margin: 0 0 20px 0;">
                Cảm ơn bạn đã đăng ký<?php if (!empty($email)): ?> với email <strong><?= htmlspecialchars($email) ?></strong><?php endif; ?>. Thông báo về các gói thuê sự kiện giảm giá và thiết bị mới nhập kho sẽ được gửi trực tiếp đến hộp thư của bạn.
            </p>
            <div style="background: #fff7ed; border: 1px dashed #fb923c; border-radius: 8px; padding: 12px 16px; margin-bottom: 28px; color: #9a3412; font-size: 14px;">
                Lưu ý: Hãy kiểm tra thêm mục <strong>Quảng cáo (Promotions)</strong> hoặc <strong>Spam</strong> nếu chưa thấy thư trong hộp thư đến.
            </div>
        <?php endif; ?>

        <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
            <a href="/DOANBe1/" style="background: #e67e22; color: #ffffff; text-decoration: none; padding: 11px 22px; border-radius: 6px; font-weight: 600; font-size: 15px;">
                Về trang chủ
            </a>
            <a href="/DOANBe1/product" style="background: #f1f5f9; color: #0f172a; text-decoration: none; padding: 11px 22px; border-radius: 6px; font-weight: 600; font-size: 15px;">
                Xem danh sách thiết bị
            </a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>