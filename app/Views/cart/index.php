<?php
/**
 * @var string $pageTitle
 * @var array $cartItems
 * @var float|int $totalPrice
 */
require_once __DIR__ . '/../layouts/header.php';

$cartNotice = $_SESSION['cart_notice'] ?? null;
unset($_SESSION['cart_notice']);
?>

<style>
    .cart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    .cart-notice {
        padding: 12px 16px;
        border-radius: 6px;
        margin-bottom: 18px;
        font-size: 13.5px;
        font-weight: 600;
    }
    .cart-notice.ok {
        background: #eafaf1;
        border-left: 4px solid #27ae60;
        color: #1e8449;
    }
    .cart-notice.warn {
        background: #fef9e7;
        border-left: 4px solid #f39c12;
        color: #7d6608;
    }
    .cart-notice.err {
        background: #fdecea;
        border-left: 4px solid #e74c3c;
        color: #922b21;
    }

    .cart-table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }
    .cart-table th, .cart-table td {
        padding: 14px 16px;
        border-bottom: 1px solid #eee;
        text-align: left;
        vertical-align: middle;
    }
    .cart-table th {
        background: #2c3e50;
        color: #fff;
        font-weight: 600;
        font-size: 14px;
    }

    .mode-select {
        padding: 6px 10px;
        border-radius: 5px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        border: 1.5px solid #cbd5e1;
        font-family: inherit;
        outline: none;
        transition: 0.15s;
    }
    .mode-select.mode-buy {
        background: #ebf5fb;
        color: #1f618d;
        border-color: #3498db;
    }
    .mode-select.mode-rent {
        background: #fef5e7;
        color: #af601a;
        border-color: #e67e22;
    }

    .qty-form {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .qty-input {
        width: 68px;
        padding: 6px 8px;
        border: 1px solid #cbd5e1;
        border-radius: 5px;
        text-align: center;
        font-size: 14px;
        font-weight: 600;
        color: #2c3e50;
        transition: border-color 0.15s, box-shadow 0.15s;
    }
    .qty-input:focus {
        outline: none;
        border-color: #3498db;
        box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.18);
    }

    .btn-remove {
        display: inline-block;
        padding: 6px 12px;
        background: #e74c3c;
        color: #fff;
        text-decoration: none;
        border-radius: 4px;
        font-size: 13px;
    }
    .btn-remove:hover { background: #c0392b; }

    .cart-summary {
        margin-top: 25px;
        background: #fff;
        padding: 25px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }
    .summary-actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }
    .btn-continue {
        padding: 11px 18px;
        background: #7f8c8d;
        color: #fff;
        text-decoration: none;
        border-radius: 5px;
        font-weight: bold;
        font-size: 14px;
    }
    .btn-clear {
        padding: 11px 18px;
        background: #fff;
        color: #e74c3c;
        border: 1px solid #e74c3c;
        text-decoration: none;
        border-radius: 5px;
        font-weight: bold;
        font-size: 14px;
    }
    .btn-clear:hover {
        background: #e74c3c;
        color: #fff;
    }
    .btn-checkout {
        padding: 12px 26px;
        background: #2980b9;
        color: #fff;
        text-decoration: none;
        border-radius: 5px;
        font-weight: bold;
        font-size: 15px;
        display: inline-block;
    }
    .btn-checkout:hover { background: #1f6391; }

    .empty-cart {
        background: #fff;
        padding: 50px 20px;
        text-align: center;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }
    .empty-cart p {
        font-size: 16px;
        color: #7f8c8d;
        margin-bottom: 20px;
    }
</style>

<div class="cart-header">
    <h2><?= htmlspecialchars($pageTitle ?? 'Giỏ hàng của bạn') ?></h2>
    <?php if (!empty($cartItems)): ?>
        <span style="color: #7f8c8d;">Hiện có <strong><?= count($cartItems) ?></strong> mục trong giỏ</span>
    <?php endif; ?>
</div>

<?php if (!empty($cartNotice)): ?>
    <div class="cart-notice <?= htmlspecialchars($cartNotice['type'] ?? 'ok') ?>">
        <?= htmlspecialchars($cartNotice['text'] ?? '') ?>
    </div>
<?php endif; ?>

<?php if (!empty($cartItems)): ?>
    <table class="cart-table">
        <thead>
            <tr>
                <th>Thiết bị / Sản phẩm</th>
                <th>Hình thức</th>
                <th>Đơn giá</th>
                <th>Thời hạn thuê</th>
                <th>Số lượng</th>
                <th>Thành tiền</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($cartItems as $key => $item): ?>
                <?php
                    $isRent    = ($item['type'] ?? 'buy') === 'rent';
                    $months    = (int)($item['months'] ?? 1);
                    $quantity  = (int)($item['quantity'] ?? 1);
                    $unitPrice = (float)($item['unit_price'] ?? $item['price'] ?? 0);
                    $subtotal  = (float)($item['price'] ?? 0) * $quantity;
                ?>
                <tr>
                    <td>
                        <a href="/DOANBe1/product/detail/<?= (int)$item['product_id'] ?>" style="text-decoration: none; color: #2c3e50; font-weight: bold;">
                            <?= htmlspecialchars($item['name'] ?? 'Thiết bị') ?>
                        </a>
                    </td>
                    <td>
                        <form action="/DOANBe1/cart/changeType" method="POST" style="margin: 0;">
                            <input type="hidden" name="key" value="<?= htmlspecialchars($key) ?>">
                            <select name="type"
                                    class="mode-select <?= $isRent ? 'mode-rent' : 'mode-buy' ?>"
                                    onchange="this.form.submit()"
                                    title="Chọn hình thức mua hẳn hoặc thuê thiết bị">
                                <option value="buy" <?= !$isRent ? 'selected' : '' ?>>Mua hẳn</option>
                                <option value="rent" <?= $isRent ? 'selected' : '' ?>>Thuê thiết bị</option>
                            </select>
                        </form>
                    </td>
                    <td>
                        <strong><?= number_format($unitPrice) ?> đ</strong>
                        <?= $isRent ? '<small style="color:#7f8c8d;">/tháng</small>' : '' ?>
                    </td>
                    <td>
                        <?php if ($isRent): ?>
                            <form action="/DOANBe1/cart/update" method="POST" class="qty-form">
                                <input type="hidden" name="key" value="<?= htmlspecialchars($key) ?>">
                                <input type="hidden" name="quantity" value="<?= $quantity ?>">
                                <input type="number"
                                       name="months"
                                       value="<?= $months ?>"
                                       min="1"
                                       max="36"
                                       class="qty-input auto-update-input"
                                       title="Nhập số tháng thuê (tự động cập nhật)">
                                <span style="font-size: 13px; color: #57606f;">tháng</span>
                            </form>
                        <?php else: ?>
                            <span style="color: #95a5a6; font-size: 13px;">Sở hữu vĩnh viễn</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <form action="/DOANBe1/cart/update" method="POST" class="qty-form">
                            <input type="hidden" name="key" value="<?= htmlspecialchars($key) ?>">
                            <input type="hidden" name="months" value="<?= $months ?>">
                            <input type="number"
                                   name="quantity"
                                   value="<?= $quantity ?>"
                                   min="1"
                                   max="99"
                                   class="qty-input auto-update-input"
                                   title="Nhập số lượng (tự động cập nhật)">
                        </form>
                    </td>
                    <td>
                        <strong style="color: #c0392b; font-size: 15px;"><?= number_format($subtotal) ?> đ</strong>
                    </td>
                    <td>
                        <a href="/DOANBe1/cart/remove/<?= urlencode($key) ?>" class="btn-remove" onclick="return confirm('Xóa thiết bị này khỏi giỏ hàng?')">Xóa</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="cart-summary">
        <div class="summary-actions">
            <a href="/DOANBe1/product" class="btn-continue">← Tiếp tục chọn thiết bị</a>
            <a href="/DOANBe1/cart/clear" class="btn-clear" onclick="return confirm('Bạn muốn xóa toàn bộ giỏ hàng?')">Xóa tất cả</a>
        </div>

        <div style="text-align: right; min-width: 340px;">
            <?php
                $appliedVoucher = $appliedVoucher ?? ($_SESSION['applied_voucher'] ?? null);
                $voucherMsg     = $_SESSION['voucher_msg'] ?? null;
                unset($_SESSION['voucher_msg']);
                $discountAmount = (float)($discountAmount ?? ($appliedVoucher['discount_amount'] ?? 0));
                $finalPrice     = (float)($finalPrice ?? max(0, ($totalPrice ?? 0) - $discountAmount));
            ?>

            <div style="background: #f8f9fa; padding: 14px; border-radius: 6px; margin-bottom: 16px; border: 1px dashed #bdc3c7; text-align: left;">
                <form action="/DOANBe1/cart/applyVoucher" method="POST" style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                    <strong>Mã ưu đãi:</strong>
                    <input type="text" name="voucher_code" value="<?= htmlspecialchars($appliedVoucher['code'] ?? '') ?>" placeholder="VD: ChoThueThietBi10" style="flex: 1; min-width: 140px; padding: 8px 10px; border: 1px solid #ccc; border-radius: 4px; text-transform: uppercase;">
                    <button type="submit" style="padding: 8px 14px; background: #27ae60; color: #fff; border: none; border-radius: 4px; font-weight: bold; cursor: pointer;">Áp dụng</button>
                    <?php if ($appliedVoucher): ?>
                        <a href="/DOANBe1/cart/removeVoucher" style="color: #c0392b; font-size: 13px; text-decoration: none; font-weight: bold;">✕ Gỡ mã</a>
                    <?php endif; ?>
                </form>
                <?php if ($voucherMsg): ?>
                    <div style="margin-top: 8px; font-size: 13px; font-weight: bold; color: <?= $voucherMsg['type'] === 'ok' ? '#27ae60' : '#c0392b' ?>;">
                        <?= htmlspecialchars($voucherMsg['text']) ?>
                    </div>
                <?php endif; ?>
            </div>

            <div style="font-size: 14px; color: #7f8c8d; margin-bottom: 6px;">
                Tạm tính: <strong style="color: #2c3e50;"><?= number_format($totalPrice ?? 0) ?> VNĐ</strong>
            </div>

            <?php if ($appliedVoucher && $discountAmount > 0): ?>
                <div style="font-size: 14px; color: #27ae60; font-weight: bold; margin-bottom: 6px;">
                    Giảm giá (<?= htmlspecialchars($appliedVoucher['code']) ?>): -<?= number_format($discountAmount) ?> VNĐ
                </div>
            <?php endif; ?>

            <div style="font-size: 14px; color: #7f8c8d; margin-bottom: 4px;">Tổng thanh toán:</div>
            <div style="font-size: 24px; font-weight: bold; color: #c0392b; margin-bottom: 15px;">
                <?= number_format($finalPrice) ?> VNĐ
            </div>

            <a href="/DOANBe1/checkout" class="btn-checkout">Tiến hành đặt hàng →</a>
        </div>
    </div>
<?php else: ?>
    <div class="empty-cart">
        <h3>Giỏ hàng của bạn đang trống</h3>
        <p>Hãy lựa chọn thiết bị công nghệ cần mua hoặc thuê cho sự kiện của bạn.</p>
        <a href="/DOANBe1/product" class="btn-checkout">Khám phá thiết bị ngay</a>
    </div>
<?php endif; ?>

<script>
    (function () {
        let debounceTimer = null;
        let isSubmitting  = false;

        function clampValue(input) {
            const min = parseInt(input.min, 10) || 1;
            const max = parseInt(input.max, 10) || 99;
            let val   = parseInt(input.value, 10);

            if (isNaN(val) || val < min) val = min;
            if (val > max) val = max;
            input.value = val;
            return val;
        }

        function submitCartRowUpdate(input) {
            if (isSubmitting) return;
            const form = input.closest('form');
            const row  = input.closest('tr');
            if (!form) return;

            clampValue(input);

            if (row) {
                const visibleMonths = row.querySelector('input[type="number"][name="months"]');
                const visibleQty    = row.querySelector('input[type="number"][name="quantity"]');
                const hiddenMonths  = form.querySelector('input[type="hidden"][name="months"]');
                const hiddenQty     = form.querySelector('input[type="hidden"][name="quantity"]');

                if (visibleMonths && hiddenMonths) {
                    hiddenMonths.value = clampValue(visibleMonths);
                }
                if (visibleQty && hiddenQty) {
                    hiddenQty.value = clampValue(visibleQty);
                }
            }

            isSubmitting = true;
            input.style.opacity = '0.6';
            form.submit();
        }

        document.querySelectorAll('.auto-update-input').forEach(function (input) {
            // Bấm nút tăng/giảm mũi tên hoặc rời khỏi ô nhập
            input.addEventListener('change', function () {
                clearTimeout(debounceTimer);
                submitCartRowUpdate(this);
            });

            // Gõ số trực tiếp -> chờ 650ms sau lần gõ cuối mới tự động gửi cập nhật
            input.addEventListener('input', function () {
                clearTimeout(debounceTimer);
                if (this.value.trim() === '') return;

                const self = this;
                debounceTimer = setTimeout(function () {
                    submitCartRowUpdate(self);
                }, 650);
            });

            // Nhấn Enter để cập nhật ngay
            input.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    clearTimeout(debounceTimer);
                    submitCartRowUpdate(this);
                }
            });
        });
    })();
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>