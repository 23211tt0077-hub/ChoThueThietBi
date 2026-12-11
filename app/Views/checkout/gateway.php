<?php
/**
 * @var string $pageTitle
 * @var array $order
 * @var array $user
 * @var bool $isMomo
 * @var array|null $simResult
 * @var array $oldInput
 * @var array $sandboxCards
 * @var array $sandboxWallets
 */
require_once __DIR__ . '/../layouts/header.php';

$orderId     = (int)($order['id'] ?? 0);
$totalAmount = (float)($order['total_price'] ?? 0);
$transferMsg = 'THANHTOAN DH' . $orderId;
$oldInput    = $oldInput ?? [];

$qrUrl = $isMomo
    ? 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' . urlencode("2|99|0909123456|CHOTHUETHIETBI|support@chothuethietbi.vn|0|0|{$totalAmount}|{$transferMsg}|transfer_myqr")
    : 'https://img.vietqr.io/image/VCB-1029384756-compact2.png?amount=' . (int)$totalAmount . '&addInfo=' . urlencode($transferMsg) . '&accountName=' . urlencode('CONG TY THIET BI CONG NGHE ChoThueThietBi');
?>

<style>
    .gw-grid { display: grid; grid-template-columns: 1.05fr 1.25fr; gap: 24px; margin-top: 20px; align-items: start; }
    @media (max-width: 860px) { .gw-grid { grid-template-columns: 1fr; } }
    .gw-card { background: #fff; padding: 24px; border-radius: 10px; box-shadow: 0 3px 12px rgba(0,0,0,0.07); }
    .gw-header-bank { background: linear-gradient(135deg, #005a3c, #0b875b); color: #fff; padding: 16px 20px; border-radius: 8px; margin-bottom: 16px; }
    .gw-header-momo { background: linear-gradient(135deg, #a50064, #d82d8b); color: #fff; padding: 16px 20px; border-radius: 8px; margin-bottom: 16px; }
    .qr-box { text-align: center; background: #f8f9fa; border: 1px dashed #cbd5e1; border-radius: 8px; padding: 14px; margin-bottom: 16px; }
    .qr-box img { max-width: 185px; border-radius: 6px; background: #fff; padding: 6px; box-shadow: 0 2px 6px rgba(0,0,0,0.08); }
    .info-table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
    .info-table td { padding: 8px 4px; border-bottom: 1px solid #f1f2f6; }
    .info-table td:last-child { text-align: right; font-weight: 600; color: #2c3e50; }
    .sandbox-list { margin-top: 18px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px; }
    .sandbox-list h4 { margin: 0 0 8px 0; font-size: 13px; color: #334155; }
    .sb-table { width: 100%; border-collapse: collapse; font-size: 12px; }
    .sb-table th, .sb-table td { padding: 6px 5px; border-bottom: 1px solid #e2e8f0; text-align: left; }
    .sb-table th { color: #64748b; font-weight: 700; }
    .form-row-2 { display: grid; grid-template-columns: 1.4fr 1fr; gap: 12px; }
    .form-group { margin-bottom: 14px; }
    .form-group label { display: block; margin-bottom: 5px; font-weight: 600; font-size: 13.5px; color: #2c3e50; }
    .form-group input, .form-group select { width: 100%; padding: 10px 12px; border: 1px solid #dcdde1; border-radius: 6px; font-size: 14px; font-family: inherit; box-sizing: border-box; }
    .form-group input:focus, .form-group select:focus { outline: none; border-color: #3498db; }
    .btn-confirm-pay { width: 100%; padding: 13px; border: none; border-radius: 6px; font-size: 15px; font-weight: 700; color: #fff; cursor: pointer; margin-top: 4px; }
    .btn-bank { background: #0b875b; }
    .btn-bank:hover { background: #076b48; }
    .btn-momo { background: #b8006e; }
    .btn-momo:hover { background: #8f0055; }
    .sub-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 12px; }
    .btn-sub { padding: 10px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; border: 1px solid #dcdde1; background: #f8f9fa; color: #2c3e50; }
    .btn-sub-danger { border-color: #f5c6cb; background: #fdf2f2; color: #c0392b; }
    .alert-sim-warn { background: #fef9e7; border-left: 4px solid #f39c12; color: #7d6608; padding: 14px 16px; border-radius: 6px; margin-top: 15px; font-size: 13.5px; }
    .alert-sim-err { background: #fdecea; border-left: 4px solid #c0392b; color: #922b21; padding: 14px 16px; border-radius: 6px; margin-top: 15px; font-size: 13.5px; }
</style>

<div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
    <h2><?= htmlspecialchars($pageTitle) ?></h2>
    <a href="/DOANBe1/order/detail/<?= $orderId ?>" style="color: #3498db; text-decoration: none; font-weight: 600;">Xem chi tiết đơn hàng →</a>
</div>

<?php if (!empty($simResult)): ?>
    <div class="<?= $simResult['type'] === 'err' ? 'alert-sim-err' : 'alert-sim-warn' ?>">
        <strong><?= htmlspecialchars($simResult['title']) ?></strong><br>
        <span><?= htmlspecialchars($simResult['detail']) ?></span><br>
        <small>Mã tham chiếu giao dịch: <strong><?= htmlspecialchars($simResult['tx_id']) ?></strong></small>
    </div>
<?php endif; ?>

<div class="gw-grid">
    <!-- CỘT TRÁI: THÔNG TIN NHẬN THANH TOÁN & DANH SÁCH THẺ/VÍ HỢP LỆ -->
    <div class="gw-card">
        <div class="<?= $isMomo ? 'gw-header-momo' : 'gw-header-bank' ?>">
            <div style="font-size: 12.5px; opacity: 0.9;">ĐƠN HÀNG #<?= $orderId ?> • PHIÊN GIAO DỊCH: <strong id="countdownText">15:00</strong></div>
            <div style="font-size: 20px; font-weight: 700; margin-top: 4px;">
                <?= $isMomo ? 'Thông tin nhận Ví MoMo' : 'Thông tin nhận Ngân hàng' ?>
            </div>
        </div>

        <div class="qr-box">
            <img src="<?= htmlspecialchars($qrUrl) ?>" alt="Mã QR thanh toán">
            <div style="font-size: 12px; color: #7f8c8d; margin-top: 6px;">
                Quét mã QR hoặc nhập chính xác thông tin thẻ/tài khoản bên phải
            </div>
        </div>

        <table class="info-table">
            <?php if ($isMomo): ?>
                <tr><td>Ví nhận tiền:</td><td>ChoThueThietBi Equipment</td></tr>
                <tr><td>SĐT ví nhận:</td><td>0909 123 456</td></tr>
            <?php else: ?>
                <tr><td>Ngân hàng thụ hưởng:</td><td>Vietcombank (VCB)</td></tr>
                <tr><td>Số tài khoản nhận:</td><td>1029384756</td></tr>
                <tr><td>Chủ tài khoản:</td><td>CONG TY ChoThueThietBi</td></tr>
            <?php endif; ?>
            <tr><td>Số tiền thanh toán:</td><td style="color: #c0392b; font-size: 16px;"><?= number_format($totalAmount) ?> VNĐ</td></tr>
            <tr><td>Nội dung chuyển tiền:</td><td style="color: #2980b9;"><?= htmlspecialchars($transferMsg) ?></td></tr>
        </table>

        
    </div>

    <!-- CỘT PHẢI: FORM BẮT NGƯỜI DÙNG NHẬP THÔNG TIN THẺ / VÍ -->
    <div class="gw-card">
        <h3 style="margin-top: 0; border-bottom: 2px solid #f1f2f6; padding-bottom: 10px;">
            <?= $isMomo ? 'Nhập thông tin Ví MoMo thanh toán' : 'Nhập thông tin Thẻ / Tài khoản thanh toán' ?>
        </h3>

        <?php if ($isMomo): ?>
            <form action="/DOANBe1/checkout/simulatePayment" method="POST">
                <input type="hidden" name="order_id" value="<?= $orderId ?>">

                <div class="form-group">
                    <label>Số điện thoại đăng ký Ví MoMo (*):</label>
                    <input type="text" name="momo_phone" maxlength="10" required
                           value="<?= htmlspecialchars($oldInput['momo_phone'] ?? '') ?>"
                           placeholder="Nhập 10 chữ số (VD: 0909123456)">
                </div>

                <div class="form-group">
                    <label>Họ và tên chủ Ví MoMo (*):</label>
                    <input type="text" name="momo_holder" required style="text-transform: uppercase;"
                           value="<?= htmlspecialchars($oldInput['momo_holder'] ?? '') ?>"
                           placeholder="Nhập họ tên chủ ví (VD: NGUYEN VAN AN)">
                </div>

                <div class="form-group">
                    <label>Mã xác thực OTP (*):</label>
                    <input type="text" name="momo_otp" maxlength="6" required
                           value="<?= htmlspecialchars($oldInput['momo_otp'] ?? '') ?>"
                           placeholder="Nhập mã OTP 6 chữ số">
                </div>

                <div class="form-group">
                    <label>Nội dung thanh toán:</label>
                    <input type="text" name="momo_note"
                           value="<?= htmlspecialchars($oldInput['momo_note'] ?? $transferMsg) ?>">
                </div>

                <button type="submit" name="action" value="submit" class="btn-confirm-pay btn-momo">
                    Xác nhận thanh toán <?= number_format($totalAmount) ?> VNĐ qua MoMo
                </button>

                <div class="sub-actions">
                    <button type="submit" name="action" value="cancel_tx" class="btn-sub btn-sub-danger" formnovalidate>
                        ✕ Hủy giao dịch MoMo
                    </button>
                    <button type="submit" name="action" value="switch_cod" class="btn-sub" formnovalidate>
                        🚚 Đổi sang thanh toán COD
                    </button>
                </div>
            </form>
        <?php else: ?>
            <form action="/DOANBe1/checkout/simulatePayment" method="POST">
                <input type="hidden" name="order_id" value="<?= $orderId ?>">

                <div class="form-group">
                    <label>Ngân hàng phát hành thẻ / tài khoản (*):</label>
                    <?php $selBank = $oldInput['sender_bank'] ?? 'Vietcombank'; ?>
                    <select name="sender_bank" required>
                        <option value="Vietcombank" <?= $selBank === 'Vietcombank' ? 'selected' : '' ?>>Vietcombank (VCB)</option>
                        <option value="Techcombank" <?= $selBank === 'Techcombank' ? 'selected' : '' ?>>Techcombank (TCB)</option>
                        <option value="MB Bank" <?= $selBank === 'MB Bank' ? 'selected' : '' ?>>MB Bank (Quân Đội)</option>
                        <option value="BIDV" <?= $selBank === 'BIDV' ? 'selected' : '' ?>>BIDV</option>
                        <option value="ACB" <?= $selBank === 'ACB' ? 'selected' : '' ?>>ACB (Á Châu)</option>
                        <option value="TPBank" <?= $selBank === 'TPBank' ? 'selected' : '' ?>>TPBank</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Số thẻ / Số tài khoản ngân hàng (*):</label>
                    <input type="text" name="card_number" maxlength="19" required
                           value="<?= htmlspecialchars($oldInput['card_number'] ?? '') ?>"
                           placeholder="Nhập chính xác số thẻ (VD: 9704366812345678)">
                </div>

                <div class="form-row-2">
                    <div class="form-group">
                        <label>Họ và tên chủ thẻ (*):</label>
                        <input type="text" name="card_holder" required style="text-transform: uppercase;"
                               value="<?= htmlspecialchars($oldInput['card_holder'] ?? '') ?>"
                               placeholder="VD: NGUYEN VAN AN">
                    </div>

                    <div class="form-group">
                        <label>Ngày phát hành thẻ (MM/YY) (*):</label>
                        <input type="text" id="issueDateInput" name="issue_date" maxlength="5" required
                               value="<?= htmlspecialchars($oldInput['issue_date'] ?? '') ?>"
                               placeholder="MM/YY (VD: 05/23)">
                    </div>
                </div>

                <div class="form-group">
                    <label>Số tiền thanh toán (VNĐ) (*):</label>
                    <input type="number" name="transfer_amount" min="1000" step="1000" required
                           value="<?= htmlspecialchars((string)($oldInput['transfer_amount'] ?? (int)$totalAmount)) ?>"
                           placeholder="Nhập số tiền chuyển">
                </div>

                <div class="form-group">
                    <label>Nội dung chuyển khoản (*):</label>
                    <input type="text" name="transfer_memo" required
                           value="<?= htmlspecialchars($oldInput['transfer_memo'] ?? $transferMsg) ?>"
                           placeholder="Nhập nội dung chuyển khoản">
                </div>

                <button type="submit" name="action" value="submit" class="btn-confirm-pay btn-bank">
                    Xác nhận thanh toán <?= number_format($totalAmount) ?> VNĐ
                </button>

                <div class="sub-actions">
                    <button type="submit" name="action" value="cancel_tx" class="btn-sub btn-sub-danger" formnovalidate>
                        ✕ Hủy giao dịch
                    </button>
                    <button type="submit" name="action" value="switch_cod" class="btn-sub" formnovalidate>
                        🚚 Đổi sang thanh toán COD
                    </button>
                </div>
            </form>
        <?php endif; ?>
    </div>
</div>

<script>
    // Tự động định dạng MM/YY khi nhập ngày phát hành thẻ
    const issueInput = document.getElementById('issueDateInput');
    if (issueInput) {
        issueInput.addEventListener('input', function () {
            let digits = this.value.replace(/\D/g, '').slice(0, 4);
            if (digits.length >= 3) {
                this.value = digits.slice(0, 2) + '/' + digits.slice(2);
            } else {
                this.value = digits;
            }
        });
    }

    let secondsLeft = 15 * 60;
    const timerEl = document.getElementById('countdownText');
    setInterval(() => {
        if (secondsLeft <= 0) return;
        secondsLeft--;
        const m = String(Math.floor(secondsLeft / 60)).padStart(2, '0');
        const s = String(secondsLeft % 60).padStart(2, '0');
        timerEl.textContent = m + ':' + s;
    }, 1000);
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>