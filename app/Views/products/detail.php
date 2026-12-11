<?php
/**
 * @var string $pageTitle
 * @var array $product
 * @var array|null $currentUser
 * @var array $reviews
 * @var array $ratingSummary
 * @var bool $isFavorite
 * @var array $relatedProducts
 * @var array $recentProducts
 */
require_once __DIR__ . '/../layouts/header.php';

// Hàm xử lý đường dẫn ảnh sản phẩm (Hỗ trợ cả uploads cục bộ & URL ngoài)
$resolveProductImage = function ($rawImage) {
    $rawImage = trim((string)$rawImage);
    if ($rawImage === '') {
        return ['has' => false, 'src' => ''];
    }
    if (preg_match('/^https?:\/\//i', $rawImage)) {
        return ['has' => true, 'src' => $rawImage];
    }
    $localFile = __DIR__ . '/../../../public/uploads/' . $rawImage;
    if (file_exists($localFile)) {
        return ['has' => true, 'src' => '/DOANBe1/public/uploads/' . rawurlencode($rawImage)];
    }
    return ['has' => false, 'src' => ''];
};

$mainImg     = $resolveProductImage($product['image'] ?? '');
$stock       = (int)($product['stock'] ?? 0);
$avgRating   = number_format((float)($ratingSummary['avg_rating'] ?? 0), 1);
$totalRev    = (int)($ratingSummary['total_reviews'] ?? 0);
$salePrice   = (float)($product['price_sale'] ?? 0);
$rentPrice   = (float)($product['price_rent_1_month'] ?? 0);
$defaultType = ($salePrice > 0) ? 'buy' : 'rent';
?>

<style>
    .breadcrumb-bar {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 18px;
        font-size: 14px;
        color: #64748b;
    }
    .breadcrumb-bar a {
        color: #2563eb;
        text-decoration: none;
        font-weight: 500;
    }
    .breadcrumb-bar a:hover { text-decoration: underline; }

    /* Khối chi tiết chính 2 cột */
    .detail-card {
        display: grid;
        grid-template-columns: 420px 1fr;
        gap: 32px;
        background: #ffffff;
        padding: 28px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
        margin-bottom: 30px;
    }
    @media (max-width: 860px) {
        .detail-card { grid-template-columns: 1fr; padding: 20px; }
    }

    /* Cột ảnh bên trái */
    .detail-gallery {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .main-image-box {
        width: 100%;
        height: 340px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .main-image-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .no-image-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: #f1f5f9;
        color: #64748b;
        font-weight: 600;
        font-size: 14px;
        gap: 6px;
    }
    .no-image-placeholder .icon { font-size: 32px; opacity: 0.7; }

    .trust-badges {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        font-size: 12.5px;
        color: #475569;
    }
    .trust-badge-item {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: 8px 10px;
    }

    /* Cột thông tin bên phải */
    .category-pill {
        display: inline-block;
        background: #eff6ff;
        color: #2563eb;
        font-size: 12.5px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 20px;
        margin-bottom: 8px;
    }
    .product-title {
        font-size: 24px;
        color: #0f172a;
        margin: 0 0 10px 0;
        line-height: 1.35;
    }
    .meta-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 14px;
        font-size: 13.5px;
        color: #64748b;
        padding-bottom: 14px;
        border-bottom: 1px solid #e2e8f0;
    }
    .stock-badge {
        padding: 3px 10px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 12.5px;
    }
    .stock-in { background: #dcfce7; color: #166534; }
    .stock-out { background: #fee2e2; color: #991b1b; }

    /* Hộp giá bán & giá thuê */
    .pricing-panel {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
        margin: 18px 0;
    }
    @media (max-width: 540px) {
        .pricing-panel { grid-template-columns: 1fr; }
    }
    .price-card {
        padding: 14px 16px;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }
    .price-card.buy {
        background: #f0f9ff;
        border-color: #bae6fd;
    }
    .price-card.rent {
        background: #fff7ed;
        border-color: #fed7aa;
    }
    .price-card-label {
        font-size: 12.5px;
        color: #475569;
        font-weight: 600;
        margin-bottom: 4px;
    }
    .price-card-value {
        font-size: 20px;
        font-weight: 800;
    }
    .price-card.buy .price-card-value { color: #0284c7; }
    .price-card.rent .price-card-value { color: #ea580c; }

    /* Thông số kỹ thuật */
    .specs-panel {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 15px 18px;
        margin-bottom: 18px;
    }
    .specs-panel h4 {
        margin: 0 0 8px 0;
        font-size: 14.5px;
        color: #1e293b;
    }
    .specs-panel p {
        margin: 0;
        font-size: 14px;
        color: #334155;
        line-height: 1.65;
    }

    /* Khu vực chọn hình thức & 3 nút hành động */
    .cart-mode-selector {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        padding: 10px 14px;
        border-radius: 7px;
        margin-bottom: 12px;
        font-size: 13.5px;
    }
    .cart-mode-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 11px;
        background: #fff;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        color: #1e293b;
    }

    .purchase-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
        margin-bottom: 14px;
    }
    .btn-add-cart-main {
        padding: 12px 20px;
        background: #27ae60;
        color: #fff;
        border: none;
        border-radius: 7px;
        font-size: 14.5px;
        font-weight: 700;
        cursor: pointer;
        font-family: inherit;
        transition: background 0.2s;
    }
    .btn-add-cart-main:hover { background: #219150; }
    .btn-add-cart-main:disabled { opacity: 0.65; cursor: wait; }

    .btn-buy-now {
        padding: 12px 22px;
        background: #2563eb;
        color: #fff;
        border: none;
        border-radius: 7px;
        font-size: 14.5px;
        font-weight: 700;
        cursor: pointer;
        font-family: inherit;
        transition: background 0.2s;
    }
    .btn-buy-now:hover { background: #1d4ed8; }

    .rent-form-group {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #fff7ed;
        border: 1px solid #fdba74;
        padding: 5px 6px 5px 12px;
        border-radius: 7px;
    }
    .month-input {
        width: 54px;
        padding: 6px;
        border: 1px solid #cbd5e1;
        border-radius: 5px;
        text-align: center;
        font-weight: 700;
        font-size: 14px;
    }
    .btn-rent-now {
        padding: 8px 18px;
        background: #ea580c;
        color: #fff;
        border: none;
        border-radius: 6px;
        font-size: 14.5px;
        font-weight: 700;
        cursor: pointer;
        font-family: inherit;
        transition: background 0.2s;
    }
    .btn-rent-now:hover { background: #c2410c; }

    .secondary-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        padding-top: 12px;
        border-top: 1px dashed #e2e8f0;
    }
    .btn-outline-action {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 6px;
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid #cbd5e1;
        background: #fff;
        color: #334155;
        transition: all 0.2s;
    }
    .btn-outline-action:hover { background: #f1f5f9; }
    .btn-fav-active {
        background: #fef2f2;
        border-color: #ef4444;
        color: #dc2626;
    }

    /* Khối Đánh giá từ khách hàng */
    .section-box {
        background: #ffffff;
        padding: 24px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        margin-bottom: 35px;
    }
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 2px solid #f1f5f9;
        padding-bottom: 12px;
        margin-bottom: 16px;
    }
    .section-header h3 { margin: 0; font-size: 18px; color: #0f172a; }
    .feedback-item {
        padding: 14px 0;
        border-bottom: 1px solid #f1f5f9;
    }
    .feedback-item:last-child { border-bottom: none; }

    /* Lưới sản phẩm liên quan / đã xem */
    .mini-product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(245px, 1fr));
        gap: 18px;
        margin-top: 15px;
    }
    .mini-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 14px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .mini-thumb {
        width: 100%;
        height: 145px;
        border-radius: 6px;
        overflow: hidden;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        margin-bottom: 10px;
    }
    .mini-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .mini-actions-wrap {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-top: 8px;
    }
    .mini-btn-row {
        display: flex;
        gap: 6px;
    }
    .mini-btn-cart {
        width: 100%;
        padding: 8px;
        background: #27ae60;
        color: #fff;
        border: none;
        border-radius: 5px;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
        font-family: inherit;
    }
    .mini-btn-cart:hover { background: #219150; }
    .mini-btn-buy {
        flex: 1;
        padding: 7px 6px;
        background: #2563eb;
        color: #fff;
        border: none;
        border-radius: 5px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        font-family: inherit;
    }
    .mini-btn-buy:hover { background: #1d4ed8; }
    .mini-btn-rent {
        flex: 1;
        padding: 7px 6px;
        background: #ea580c;
        color: #fff;
        border: none;
        border-radius: 5px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        font-family: inherit;
    }
    .mini-btn-rent:hover { background: #c2410c; }
</style>

<!-- Đường dẫn điều hướng -->
<div class="breadcrumb-bar">
    <a href="/DOANBe1/">Trang chủ</a>
    <span>/</span>
    <a href="/DOANBe1/product">Thiết bị</a>
    <?php if (!empty($product['category_name'])): ?>
        <span>/</span>
        <a href="/DOANBe1/product?category_id=<?= (int)$product['category_id'] ?>">
            <?= htmlspecialchars($product['category_name']) ?>
        </a>
    <?php endif; ?>
    <span>/</span>
    <span style="color: #1e293b; font-weight: 600;"><?= htmlspecialchars($product['name'] ?? 'Chi tiết') ?></span>
</div>

<!-- Khối chi tiết thiết bị -->
<div class="detail-card">
    <!-- Cột trái: Hình ảnh + Cam kết dịch vụ -->
    <div class="detail-gallery">
        <div class="main-image-box">
            <?php if ($mainImg['has']): ?>
                <img src="<?= htmlspecialchars($mainImg['src']) ?>"
                     alt="<?= htmlspecialchars($product['name']) ?>"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <div class="no-image-placeholder" style="display: none;">
                    <span class="icon">🖼️</span>
                    <span>No Image</span>
                </div>
            <?php else: ?>
                <div class="no-image-placeholder">
                    <span class="icon">🖼️</span>
                    <span>No Image</span>
                </div>
            <?php endif; ?>
        </div>

        <div class="trust-badges">
            <div class="trust-badge-item">✔ Hàng chính hãng 100%</div>
            <div class="trust-badge-item">✔ Hỗ trợ lắp đặt tận nơi</div>
            <div class="trust-badge-item">✔ Đổi mới nếu lỗi kỹ thuật</div>
            <div class="trust-badge-item">✔ Hỗ trợ kỹ thuật 24/7</div>
        </div>
    </div>

    <!-- Cột phải: Thông tin giá, thông số, đặt mua / thuê -->
    <div>
        <span class="category-pill"><?= htmlspecialchars($product['category_name'] ?? 'Thiết bị ChoThueThietBi') ?></span>
        <h1 class="product-title"><?= htmlspecialchars($product['name'] ?? 'Thiết bị') ?></h1>

        <div class="meta-row">
            <span>
                <strong style="color: #f59e0b;">★ <?= $avgRating ?></strong>
                <a href="#reviews" style="color: #64748b; text-decoration: none;">(<?= $totalRev ?> đánh giá)</a>
            </span>
            <?php if (!empty($product['serial_number'])): ?>
                <span>Mã kho: <strong><?= htmlspecialchars($product['serial_number']) ?></strong></span>
            <?php endif; ?>
            <?php if ($stock > 0): ?>
                <span class="stock-badge stock-in">Còn hàng (<?= $stock ?> thiết bị)</span>
            <?php else: ?>
                <span class="stock-badge stock-out">Tạm hết hàng</span>
            <?php endif; ?>
        </div>

        <div class="pricing-panel">
            <div class="price-card buy">
                <div class="price-card-label">GIÁ MUA HẲN</div>
                <div class="price-card-value"><?= number_format($salePrice) ?> VNĐ</div>
            </div>
            <div class="price-card rent">
                <div class="price-card-label">GIÁ THUÊ THEO THÁNG</div>
                <div class="price-card-value"><?= number_format($rentPrice) ?> VNĐ<small style="font-size: 13px; font-weight: 500;">/tháng</small></div>
            </div>
        </div>

        <div class="specs-panel">
            <h4>Thông số kỹ thuật &amp; Mô tả chi tiết</h4>
            <p><?= nl2br(htmlspecialchars($product['specs'] ?? 'Chưa có thông số chi tiết cho thiết bị này.')) ?></p>
        </div>

        <!-- Chọn hình thức khi bấm "Thêm vào giỏ hàng" (nếu hỗ trợ cả Mua và Thuê) -->
        <?php if ($salePrice > 0 && $rentPrice > 0): ?>
            <div class="cart-mode-selector">
                <span style="font-weight: 700; color: #475569;">Hình thức thêm giỏ:</span>
                <label class="cart-mode-pill">
                    <input type="radio" name="detail_cart_mode" value="buy" checked>
                    Mua hẳn
                </label>
                <label class="cart-mode-pill">
                    <input type="radio" name="detail_cart_mode" value="rent">
                    Thuê theo số tháng đã chọn
                </label>
            </div>
        <?php else: ?>
            <input type="hidden" id="singleDetailCartMode" value="<?= $defaultType ?>">
        <?php endif; ?>

        <!-- 3 Nút: Thêm vào giỏ hàng (ở lại trang) - Mua ngay (/checkout) - Thuê ngay (/checkout) -->
        <div class="purchase-actions">
            <?php if ($salePrice > 0 || $rentPrice > 0): ?>
                <button type="button"
                        class="btn-add-cart-main"
                        onclick="addDetailToCart(this, <?= (int)$product['id'] ?>)">
                    🛒 Thêm vào giỏ hàng
                </button>
            <?php endif; ?>

            <?php if ($salePrice > 0): ?>
                <form action="/DOANBe1/cart/add" method="POST" style="margin: 0;">
                    <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                    <input type="hidden" name="type" value="buy">
                    <input type="hidden" name="quantity" value="1">
                    <input type="hidden" name="action" value="buy_now">
                    <button type="submit" class="btn-buy-now">Mua Ngay</button>
                </form>
            <?php endif; ?>

            <?php if ($rentPrice > 0): ?>
                <form action="/DOANBe1/cart/add" method="POST" class="rent-form-group" style="margin: 0;">
                    <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                    <input type="hidden" name="type" value="rent">
                    <input type="hidden" name="quantity" value="1">
                    <input type="hidden" name="action" value="buy_now">
                    <label for="rentMonths" style="font-size: 13.5px; font-weight: 600; color: #9a3412;">Thuê:</label>
                    <input type="number" id="rentMonths" name="months" value="1" min="1" max="36" class="month-input" title="Số tháng thuê">
                    <span style="font-size: 13.5px; color: #9a3412;">tháng</span>
                    <button type="submit" class="btn-rent-now">Thuê Ngay</button>
                </form>
            <?php endif; ?>
        </div>

        <!-- Yêu thích & So sánh -->
        <div class="secondary-actions">
            <?php if (!empty($currentUser)): ?>
                <a href="/DOANBe1/wishlist/toggle/<?= (int)$product['id'] ?>"
                   class="btn-outline-action <?= !empty($isFavorite) ? 'btn-fav-active' : '' ?>">
                    <?= !empty($isFavorite) ? '♥ Đã lưu vào yêu thích' : '♡ Thêm vào yêu thích' ?>
                </a>
            <?php else: ?>
                <a href="/DOANBe1/auth/login" class="btn-outline-action" style="color: #dc2626;">
                    ♡ Đăng nhập để lưu yêu thích
                </a>
            <?php endif; ?>

            <a href="/DOANBe1/compare/add/<?= (int)$product['id'] ?>" class="btn-outline-action">
                ⇄ So sánh thiết bị
            </a>
        </div>
    </div>
</div>

<!-- Khu vực Đánh giá từ khách hàng -->
<div class="section-box" id="reviews">
    <div class="section-header">
        <h3>Đánh giá từ khách hàng</h3>
        <span style="font-size: 16px; font-weight: 700; color: #f59e0b;">
            ★ <?= $avgRating ?> / 5.0 <small style="color: #64748b; font-weight: normal;">(<?= $totalRev ?> lượt đánh giá)</small>
        </span>
    </div>

    <?php if (!empty($currentUser)): ?>
        <form action="/DOANBe1/review/add" method="POST" style="background: #f8fafc; padding: 16px; border-radius: 8px; border: 1px solid #e2e8f0; margin-bottom: 18px;">
            <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
            <div style="margin-bottom: 10px; display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <label style="font-weight: 600; font-size: 14px;">Chọn mức độ hài lòng:</label>
                <select name="rating" style="padding: 7px 12px; border-radius: 5px; border: 1px solid #cbd5e1;">
                    <option value="5">★★★★★ (5 sao - Tuyệt vời)</option>
                    <option value="4">★★★★☆ (4 sao - Rất tốt)</option>
                    <option value="3">★★★☆☆ (3 sao - Bình thường)</option>
                    <option value="2">★★☆☆☆ (2 sao - Chưa hài lòng)</option>
                    <option value="1">★☆☆☆☆ (1 sao - Kém)</option>
                </select>
            </div>
            <textarea name="comment" rows="3" required placeholder="Chia sẻ trải nghiệm thực tế của bạn về chất lượng thiết bị này..." style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; font-family: inherit;"></textarea>
            <button type="submit" style="margin-top: 10px; padding: 9px 20px; background: #2563eb; color: #fff; border: none; border-radius: 5px; font-weight: 600; cursor: pointer;">Gửi đánh giá</button>
        </form>
    <?php else: ?>
        <p style="color: #64748b; font-size: 14px; background: #f8fafc; padding: 12px 15px; border-radius: 6px;">
            Vui lòng <a href="/DOANBe1/auth/login" style="color: #2563eb; font-weight: 600;">đăng nhập</a> để gửi đánh giá sao cho thiết bị này.
        </p>
    <?php endif; ?>

    <?php if (!empty($reviews)): ?>
        <?php foreach ($reviews as $rv): ?>
            <div class="feedback-item">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <strong style="color: #1e293b;"><?= htmlspecialchars($rv['user_name'] ?? 'Khách hàng') ?></strong>
                    <span style="color: #f59e0b; font-weight: bold;">
                        <?= str_repeat('★', (int)$rv['rating']) . str_repeat('☆', max(0, 5 - (int)$rv['rating'])) ?>
                    </span>
                </div>
                <p style="margin: 6px 0; color: #334155; font-size: 14px;"><?= nl2br(htmlspecialchars($rv['comment'] ?? '')) ?></p>
                <small style="color: #94a3b8;"><?= !empty($rv['created_at']) ? date('d/m/Y H:i', strtotime($rv['created_at'])) : '' ?></small>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p style="color: #94a3b8; font-size: 14px; margin: 10px 0 0;">Chưa có đánh giá nào cho thiết bị này.</p>
    <?php endif; ?>
</div>

<!-- Gợi ý sản phẩm liên quan cùng danh mục -->
<?php if (!empty($relatedProducts)): ?>
    <div style="margin-bottom: 35px;">
        <h3 style="color: #0f172a; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; margin: 0;">Thiết bị liên quan cùng danh mục</h3>
        <div class="mini-product-grid">
            <?php foreach ($relatedProducts as $rel): ?>
                <?php
                    $relImg       = $resolveProductImage($rel['image'] ?? '');
                    $relSalePrice = (float)($rel['price_sale'] ?? 0);
                    $relRentPrice = (float)($rel['price_rent_1_month'] ?? 0);
                    $relAddType   = ($relSalePrice > 0) ? 'buy' : 'rent';
                ?>
                <div class="mini-card">
                    <div>
                        <a href="/DOANBe1/product/detail/<?= (int)$rel['id'] ?>" style="text-decoration: none; display: block;">
                            <div class="mini-thumb">
                                <?php if ($relImg['has']): ?>
                                    <img src="<?= htmlspecialchars($relImg['src']) ?>"
                                         alt="<?= htmlspecialchars($rel['name']) ?>"
                                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <div class="no-image-placeholder" style="display: none;">
                                        <span class="icon" style="font-size: 22px;">🖼️</span>
                                        <span style="font-size: 12px;">No Image</span>
                                    </div>
                                <?php else: ?>
                                    <div class="no-image-placeholder">
                                        <span class="icon" style="font-size: 22px;">🖼️</span>
                                        <span style="font-size: 12px;">No Image</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </a>
                        <h4 style="margin: 0 0 8px 0; font-size: 15px; line-height: 1.4;">
                            <a href="/DOANBe1/product/detail/<?= (int)$rel['id'] ?>" style="color: inherit; text-decoration: none;">
                                <?= htmlspecialchars($rel['name']) ?>
                            </a>
                        </h4>
                        <div style="font-size: 13.5px; color: #0284c7; font-weight: 700;">Mua: <?= number_format($relSalePrice) ?> đ</div>
                        <div style="font-size: 13.5px; color: #ea580c; font-weight: 700; margin-bottom: 8px;">Thuê: <?= number_format($relRentPrice) ?> đ/tháng</div>
                    </div>

                    <div class="mini-actions-wrap">
                        <button type="button"
                                class="mini-btn-cart"
                                onclick="addMiniCardToCart(this, <?= (int)$rel['id'] ?>, '<?= $relAddType ?>')">
                            🛒 Thêm vào giỏ hàng
                        </button>

                        <div class="mini-btn-row">
                            <?php if ($relSalePrice > 0): ?>
                                <form action="/DOANBe1/cart/add" method="POST" style="flex: 1; display: flex; margin: 0;">
                                    <input type="hidden" name="product_id" value="<?= (int)$rel['id'] ?>">
                                    <input type="hidden" name="type" value="buy">
                                    <input type="hidden" name="quantity" value="1">
                                    <input type="hidden" name="action" value="buy_now">
                                    <button type="submit" class="mini-btn-buy">Mua ngay</button>
                                </form>
                            <?php endif; ?>
                            <?php if ($relRentPrice > 0): ?>
                                <form action="/DOANBe1/cart/add" method="POST" style="flex: 1; display: flex; margin: 0;">
                                    <input type="hidden" name="product_id" value="<?= (int)$rel['id'] ?>">
                                    <input type="hidden" name="type" value="rent">
                                    <input type="hidden" name="months" value="1">
                                    <input type="hidden" name="quantity" value="1">
                                    <input type="hidden" name="action" value="buy_now">
                                    <button type="submit" class="mini-btn-rent">Thuê ngay</button>
                                </form>
                            <?php endif; ?>
                        </div>

                        <div class="mini-btn-row">
                            <a href="/DOANBe1/product/detail/<?= (int)$rel['id'] ?>" style="flex: 1; text-align: center; padding: 7px; background: #f1f5f9; color: #334155; border: 1px solid #cbd5e1; text-decoration: none; border-radius: 5px; font-size: 12.5px; font-weight: 600;">Chi tiết</a>
                            <a href="/DOANBe1/compare/add/<?= (int)$rel['id'] ?>" style="padding: 7px 10px; background: #f1f5f9; color: #334155; border: 1px solid #cbd5e1; text-decoration: none; border-radius: 5px; font-size: 12.5px; font-weight: 600;">So sánh</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<!-- Thiết bị đã xem gần đây -->
<?php if (!empty($recentProducts)): ?>
    <div style="margin-bottom: 25px;">
        <h3 style="color: #0f172a; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; margin: 0;">Thiết bị bạn đã xem gần đây</h3>
        <div class="mini-product-grid">
            <?php foreach ($recentProducts as $rec): ?>
                <?php
                    $recImg       = $resolveProductImage($rec['image'] ?? '');
                    $recSalePrice = (float)($rec['price_sale'] ?? 0);
                    $recRentPrice = (float)($rec['price_rent_1_month'] ?? 0);
                    $recAddType   = ($recSalePrice > 0) ? 'buy' : 'rent';
                ?>
                <div class="mini-card">
                    <div>
                        <a href="/DOANBe1/product/detail/<?= (int)$rec['id'] ?>" style="text-decoration: none; display: block;">
                            <div class="mini-thumb">
                                <?php if ($recImg['has']): ?>
                                    <img src="<?= htmlspecialchars($recImg['src']) ?>"
                                         alt="<?= htmlspecialchars($rec['name']) ?>"
                                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <div class="no-image-placeholder" style="display: none;">
                                        <span class="icon" style="font-size: 22px;">🖼️</span>
                                        <span style="font-size: 12px;">No Image</span>
                                    </div>
                                <?php else: ?>
                                    <div class="no-image-placeholder">
                                        <span class="icon" style="font-size: 22px;">🖼️</span>
                                        <span style="font-size: 12px;">No Image</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </a>
                        <h4 style="margin: 0 0 8px 0; font-size: 15px; line-height: 1.4;">
                            <a href="/DOANBe1/product/detail/<?= (int)$rec['id'] ?>" style="color: inherit; text-decoration: none;">
                                <?= htmlspecialchars($rec['name']) ?>
                            </a>
                        </h4>
                        <div style="font-size: 13.5px; color: #0284c7; font-weight: 700;">Mua: <?= number_format($recSalePrice) ?> đ</div>
                        <div style="font-size: 13.5px; color: #ea580c; font-weight: 700; margin-bottom: 8px;">Thuê: <?= number_format($recRentPrice) ?> đ/tháng</div>
                    </div>

                    <div class="mini-actions-wrap">
                        <button type="button"
                                class="mini-btn-cart"
                                onclick="addMiniCardToCart(this, <?= (int)$rec['id'] ?>, '<?= $recAddType ?>')">
                            🛒 Thêm vào giỏ hàng
                        </button>

                        <div class="mini-btn-row">
                            <?php if ($recSalePrice > 0): ?>
                                <form action="/DOANBe1/cart/add" method="POST" style="flex: 1; display: flex; margin: 0;">
                                    <input type="hidden" name="product_id" value="<?= (int)$rec['id'] ?>">
                                    <input type="hidden" name="type" value="buy">
                                    <input type="hidden" name="quantity" value="1">
                                    <input type="hidden" name="action" value="buy_now">
                                    <button type="submit" class="mini-btn-buy">Mua ngay</button>
                                </form>
                            <?php endif; ?>
                            <?php if ($recRentPrice > 0): ?>
                                <form action="/DOANBe1/cart/add" method="POST" style="flex: 1; display: flex; margin: 0;">
                                    <input type="hidden" name="product_id" value="<?= (int)$rec['id'] ?>">
                                    <input type="hidden" name="type" value="rent">
                                    <input type="hidden" name="months" value="1">
                                    <input type="hidden" name="quantity" value="1">
                                    <input type="hidden" name="action" value="buy_now">
                                    <button type="submit" class="mini-btn-rent">Thuê ngay</button>
                                </form>
                            <?php endif; ?>
                        </div>

                        <a href="/DOANBe1/product/detail/<?= (int)$rec['id'] ?>" style="text-align: center; padding: 7px; background: #f1f5f9; color: #1e293b; border: 1px solid #cbd5e1; text-decoration: none; border-radius: 5px; font-size: 12.5px; font-weight: 600;">Xem lại</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<script>
    function sendAddCartRequest(btn, productId, type, months) {
        const originalText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = 'Đang thêm...';

        const formData = new URLSearchParams();
        formData.append('product_id', productId);
        formData.append('type', type);
        formData.append('quantity', '1');
        formData.append('months', months);
        formData.append('action', 'add_to_cart');

        fetch('/DOANBe1/cart/add', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: formData.toString()
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                if (typeof updateHeaderCartBadge === 'function') {
                    updateHeaderCartBadge(data.cartCount);
                }
                if (typeof showCartToast === 'function') {
                    showCartToast(data.message || 'Đã thêm sản phẩm vào giỏ hàng!');
                } else {
                    alert(data.message || 'Đã thêm sản phẩm vào giỏ hàng!');
                }
            } else {
                if (typeof showCartToast === 'function') {
                    showCartToast(data.message || 'Không thể thêm vào giỏ hàng!', true);
                } else {
                    alert(data.message || 'Không thể thêm vào giỏ hàng!');
                }
            }
        })
        .catch(() => {
            if (typeof showCartToast === 'function') {
                showCartToast('Lỗi kết nối khi thêm vào giỏ hàng!', true);
            }
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = originalText;
        });
    }

    function addDetailToCart(btn, productId) {
        const checkedRadio = document.querySelector('input[name="detail_cart_mode"]:checked');
        const singleInput  = document.getElementById('singleDetailCartMode');
        const mode         = checkedRadio ? checkedRadio.value : (singleInput ? singleInput.value : 'buy');

        const monthsInput  = document.getElementById('rentMonths');
        let months         = monthsInput ? parseInt(monthsInput.value, 10) : 1;
        if (isNaN(months) || months < 1) months = 1;
        if (months > 36) months = 36;

        sendAddCartRequest(btn, productId, mode, mode === 'rent' ? months : 1);
    }

    function addMiniCardToCart(btn, productId, type) {
        sendAddCartRequest(btn, productId, type, 1);
    }
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>