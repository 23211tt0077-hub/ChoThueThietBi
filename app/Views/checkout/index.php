<?php
/**
 * @var string $pageTitle
 * @var array $user
 * @var array $cartItems
 * @var float|int $subtotal
 * @var float|int $discountAmount
 * @var array|null $appliedVoucher
 * @var string $voucherNotice
 * @var float|int $totalPrice
 * @var bool $hasRent
 * @var array $oldInput
 */
require_once __DIR__ . '/../layouts/header.php';

$checkoutError = $_SESSION['checkout_error'] ?? '';
unset($_SESSION['checkout_error']);

$oldInput        = $oldInput ?? [];
$receiverNameVal = $oldInput['receiver_name'] ?? ($user['name'] ?? '');
$receiverPhoneVal= $oldInput['receiver_phone'] ?? ($user['phone'] ?? '');
$addressVal      = $oldInput['shipping_address'] ?? '';
$noteVal         = $oldInput['note'] ?? '';
$paymentVal      = $oldInput['payment_method'] ?? 'COD - Thanh toán khi nhận hàng';
?>

<style>
    .checkout-wrapper {
        display: grid;
        grid-template-columns: 1.4fr 1fr;
        gap: 25px;
        margin-top: 20px;
        align-items: start;
    }
    @media (max-width: 768px) {
        .checkout-wrapper { grid-template-columns: 1fr; }
    }
    .checkout-card {
        background: #fff;
        padding: 25px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }
    .checkout-card h3 {
        margin-bottom: 18px;
        padding-bottom: 10px;
        border-bottom: 2px solid #f1f2f6;
        color: #2c3e50;
    }
    .form-group { margin-bottom: 15px; }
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
        box-sizing: border-box;
    }
    .form-group input:focus, .form-group textarea:focus {
        outline: none;
        border-color: #3498db;
    }
    .payment-option {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 15px;
        border: 1px solid #dcdde1;
        border-radius: 6px;
        margin-bottom: 10px;
        cursor: pointer;
        transition: 0.2s;
    }
    .payment-option:hover {
        border-color: #3498db;
        background: #f8fbff;
    }
    .payment-option input[type="radio"] {
        width: auto;
        transform: scale(1.2);
    }
    .bank-box {
        display: none;
        background: #f1f8ff;
        border: 1px dashed #3498db;
        padding: 15px;
        border-radius: 6px;
        margin-bottom: 15px;
        font-size: 13px;
        color: #2c3e50;
        line-height: 1.7;
    }
    .summary-item {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 12px 0;
        border-bottom: 1px solid #eee;
        gap: 10px;
    }
    .summary-item-name {
        font-weight: 600;
        font-size: 14px;
        color: #2c3e50;
    }
    .summary-item-meta {
        font-size: 12px;
        color: #7f8c8d;
        margin-top: 3px;
    }
    .badge-mini {
        display: inline-block;
        padding: 2px 6px;
        border-radius: 3px;
        font-size: 11px;
        color: #fff;
        font-weight: bold;
    }
    .bg-buy { background: #3498db; }
    .bg-rent { background: #e67e22; }
    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-top: 12px;
        font-size: 14px;
        color: #57606f;
    }
    .summary-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 16px;
        padding-top: 15px;
        border-top: 2px solid #eee;
        font-size: 18px;
        font-weight: bold;
    }
    .btn-submit-order {
        width: 100%;
        padding: 14px;
        background: #27ae60;
        color: #fff;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        margin-top: 20px;
        transition: 0.2s;
    }
    .btn-submit-order:hover { background: #219150; }
    .alert-error {
        background: #fdecea;
        color: #c0392b;
        padding: 12px 15px;
        border-radius: 6px;
        border-left: 4px solid #c0392b;
        margin-top: 15px;
    }
    .rent-notice {
        background: #fef5e7;
        color: #b9770e;
        padding: 10px 12px;
        border-radius: 5px;
        font-size: 13px;
        margin-top: 12px;
        border-left: 3px solid #f39c12;
    }
</style>

<div style="display: flex; justify-content: space-between; align-items: center;">
    <h2><?= htmlspecialchars($pageTitle ?? 'Thanh toán đơn hàng') ?></h2>
    <a href="/DOANBe1/cart" style="color: #3498db; text-decoration: none; font-weight: 500;">← Quay lại giỏ hàng</a>
</div>

<?php if (!empty($checkoutError)): ?>
    <div class="alert-error"><?= htmlspecialchars($checkoutError) ?></div>
<?php endif; ?>

<?php if (!empty($voucherNotice)): ?>
    <div class="alert-error"><?= htmlspecialchars($voucherNotice) ?></div>
<?php endif; ?>

<form action="/DOANBe1/checkout/process" method="POST" class="checkout-wrapper">
    <!-- CỘT TRÁI: THÔNG TIN GIAO HÀNG & THANH TOÁN -->
    <div class="checkout-card">
        <h3>1. Thông tin giao hàng & Lắp đặt thiết bị</h3>

        <div class="form-group">
            <label>Họ và tên người nhận (*):</label>
            <input type="text" name="receiver_name" value="<?= htmlspecialchars($receiverNameVal) ?>" required>
        </div>

        <div class="form-group">
            <label>Số điện thoại liên hệ (*):</label>
            <input type="text" name="receiver_phone" value="<?= htmlspecialchars($receiverPhoneVal) ?>" required placeholder="Nhập số điện thoại nhận hàng / kỹ thuật liên hệ">
        </div>

        <div class="form-group">
            <label>Địa chỉ giao hàng / Lắp đặt sự kiện (*):</label>
            <textarea name="shipping_address" rows="3" required placeholder="Số nhà, tên đường, phường/xã, quận/huyện, tỉnh/thành phố..."><?= htmlspecialchars($addressVal) ?></textarea>
        </div>

        <div class="form-group">
            <label>Ghi chú đơn hàng (Tùy chọn):</label>
            <textarea name="note" rows="2" placeholder="Ví dụ: Giao giờ hành chính, cần kỹ thuật hỗ trợ lắp đặt âm thanh/máy chiếu..."><?= htmlspecialchars($noteVal) ?></textarea>
        </div>

        <h3 style="margin-top: 25px;">2. Phương thức thanh toán</h3>

        <label class="payment-option">
            <input type="radio" name="payment_method" value="COD - Thanh toán khi nhận hàng" <?= $paymentVal === 'COD - Thanh toán khi nhận hàng' ? 'checked' : '' ?> onchange="toggleBankInfo(false)">
            <div>
                <strong>Thanh toán tiền mặt khi nhận hàng / bàn giao thiết bị (COD)</strong>
                <div style="font-size: 12px; color: #7f8c8d;">Thanh toán trực tiếp cho nhân viên giao nhận của ChoThueThietBi.</div>
            </div>
        </label>

        <label class="payment-option">
            <input type="radio" name="payment_method" value="Chuyển khoản ngân hàng" <?= $paymentVal === 'Chuyển khoản ngân hàng' ? 'checked' : '' ?> onchange="toggleBankInfo(true)">
            <div>
                <strong>Chuyển khoản ngân hàng (Internet Banking / QR Code)</strong>
                <div style="font-size: 12px; color: #7f8c8d;">Xác nhận đơn hàng nhanh chóng qua chuyển khoản 24/7.</div>
            </div>
        </label>

        <div id="bankInfoBox" class="bank-box" style="display: <?= $paymentVal === 'Chuyển khoản ngân hàng' ? 'block' : 'none' ?>;">
            <strong>Thông tin chuyển khoản ChoThueThietBi Equipment:</strong><br>
            • Ngân hàng: <strong>Vietcombank (VCB) - CN TP.HCM</strong><br>
            • Số tài khoản: <strong>1029384756</strong><br>
            • Chủ tài khoản: <strong>CONG TY THIET BI CONG NGHE ChoThueThietBi</strong><br>
            • Số tiền: <strong style="color: #c0392b;"><?= number_format($totalPrice) ?> VNĐ</strong><br>
            • Nội dung CK: <strong>THANHTOAN <?= htmlspecialchars($receiverPhoneVal !== '' ? $receiverPhoneVal : 'DONHANG') ?></strong>
        </div>

        <label class="payment-option">
            <input type="radio" name="payment_method" value="Ví điện tử MoMo / VNPay" <?= $paymentVal === 'Ví điện tử MoMo / VNPay' ? 'checked' : '' ?> onchange="toggleBankInfo(false)">
            <div>
                <strong>Thanh toán qua Ví điện tử (MoMo / VNPay)</strong>
                <div style="font-size: 12px; color: #7f8c8d;">Hỗ trợ quét mã QR thanh toán không tiền mặt khi bàn giao.</div>
            </div>
        </label>
    </div>

    <!-- CỘT PHẢI: TÓM TẮT ĐƠN HÀNG -->
    <div class="checkout-card">
        <h3>Tóm tắt đơn hàng (<?= count($cartItems) ?> mục)</h3>

        <?php foreach ($cartItems as $item): ?>
            <?php
                $isRent   = ($item['type'] ?? 'buy') === 'rent';
                $months   = (int)($item['months'] ?? 1);
                $qty      = (int)($item['quantity'] ?? 1);
                $itemSub  = (float)($item['price'] ?? 0) * $qty;
            ?>
            <div class="summary-item">
                <div>
                    <div class="summary-item-name"><?= htmlspecialchars($item['name'] ?? '') ?></div>
                    <div class="summary-item-meta">
                        <?php if ($isRent): ?>
                            <span class="badge-mini bg-rent">Thuê <?= $months ?> tháng</span>
                        <?php else: ?>
                            <span class="badge-mini bg-buy">Mua hẳn</span>
                        <?php endif; ?>
                        &nbsp;× <strong><?= $qty ?></strong>
                    </div>
                </div>
                <div style="font-weight: bold; color: #2c3e50; white-space: nowrap;">
                    <?= number_format($itemSub) ?> đ
                </div>
            </div>
        <?php endforeach; ?>

        <?php if ($hasRent): ?>
            <div class="rent-notice">
                <strong>Lưu ý thuê thiết bị:</strong> Thời hạn thuê sẽ được tính từ ngày bàn giao thiết bị thực tế. Vui lòng chuẩn bị CCCD/CMND khi nhận thiết bị thuê.
            </div>
        <?php endif; ?>

        <div class="summary-row">
            <span>Tạm tính:</span>
            <strong><?= number_format($subtotal) ?> đ</strong>
        </div>

        <?php if (!empty($appliedVoucher) && $discountAmount > 0): ?>
            <div class="summary-row" style="color: #27ae60;">
                <span>Ưu đãi (<strong><?= htmlspecialchars($appliedVoucher['code']) ?></strong>):</span>
                <strong>-<?= number_format($discountAmount) ?> đ</strong>
            </div>
        <?php endif; ?>

        <div class="summary-row">
            <span>Phí vận chuyển & lắp đặt:</span>
            <span style="color: #27ae60; font-weight: bold;">Miễn phí</span>
        </div>

        <div class="summary-total">
            <span>Tổng thanh toán:</span>
            <span style="color: #c0392b; font-size: 22px;"><?= number_format($totalPrice) ?> VNĐ</span>
        </div>

        <button type="submit" class="btn-submit-order">Xác nhận đặt hàng</button>
    </div>
</form>

<script>
    function toggleBankInfo(show) {
        document.getElementById('bankInfoBox').style.display = show ? 'block' : 'none';
    }
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>