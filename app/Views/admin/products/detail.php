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
?>

<style>
    .detail-box { background: #fff; padding: 28px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); margin-top: 15px; }
    .price-box { background: #fdf7f7; padding: 16px 20px; border-radius: 6px; margin: 18px 0; border: 1px solid #f5c6cb; }
    .action-row { display: flex; gap: 12px; flex-wrap: wrap; align-items: center; margin-top: 18px; }
    .btn-buy { padding: 11px 20px; background: #2980b9; color: #fff; border: none; border-radius: 5px; cursor: pointer; font-size: 14.5px; font-weight: bold; }
    .btn-buy:hover { background: #1f6391; }
    .btn-rent { padding: 11px 20px; background: #e67e22; color: #fff; border: none; border-radius: 5px; cursor: pointer; font-size: 14.5px; font-weight: bold; }
    .btn-rent:hover { background: #d35400; }
    .btn-wish { padding: 10px 16px; border-radius: 5px; text-decoration: none; font-weight: bold; font-size: 14px; border: 1px solid #e74c3c; }
    .btn-cmp { padding: 10px 16px; border-radius: 5px; text-decoration: none; font-weight: bold; font-size: 14px; background: #ecf0f1; color: #2c3e50; }

    .section-box { background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); margin-top: 28px; }
    .review-item { border-bottom: 1px solid #eee; padding: 14px 0; }
    .stars { color: #f39c12; font-size: 16px; font-weight: bold; }

    .mini-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 18px; margin-top: 15px; }
    .mini-card { background: #fff; border: 1px solid #e1e4e8; border-radius: 8px; padding: 15px; display: flex; flex-direction: column; justify-content: space-between; }
</style>

<a href="/DOANBe1/product" style="color: #2980b9; text-decoration: none; font-weight: bold;">← Quay lại danh sách thiết bị</a>

<?php if (!empty($product)): ?>
    <div class="detail-box">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 10px;">
            <div>
                <small style="color: #7f8c8d; font-weight: bold;"><?= htmlspecialchars($product['category_name'] ?? 'Chưa phân loại') ?></small>
                <h1 style="margin: 6px 0 8px 0; color: #2c3e50;"><?= htmlspecialchars($product['name']) ?></h1>
                <div style="font-size: 14px; color: #f39c12; font-weight: bold;">
                    ★ <?= $ratingSummary['avg_rating'] ?? 0 ?> / 5.0 
                    <span style="color: #7f8c8d; font-weight: normal;">(<?= (int)($ratingSummary['total_reviews'] ?? 0) ?> đánh giá)</span>
                    &nbsp;|&nbsp;
                    <span style="color: <?= ((int)($product['stock'] ?? 0) > 0) ? '#27ae60' : '#e74c3c' ?>;">
                        <?= ((int)($product['stock'] ?? 0) > 0) ? 'Còn ' . (int)$product['stock'] . ' thiết bị trong kho' : 'Tạm hết hàng' ?>
                    </span>
                </div>
            </div>

            <!-- Nút Yêu thích & So sánh -->
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <?php if (!empty($currentUser)): ?>
                    <a href="/DOANBe1/wishlist/toggle/<?= $product['id'] ?>" class="btn-wish"
                       style="background: <?= !empty($isFavorite) ? '#e74c3c' : '#fff' ?>; color: <?= !empty($isFavorite) ? '#fff' : '#e74c3c' ?>;">
                        <?= !empty($isFavorite) ? '♥ Đã yêu thích' : '♡ Yêu thích' ?>
                    </a>
                <?php else: ?>
                    <a href="/DOANBe1/auth/login" class="btn-wish" style="background: #fff; color: #e74c3c;">♡ Đăng nhập để lưu</a>
                <?php endif; ?>

                <a href="/DOANBe1/compare/add/<?= $product['id'] ?>" class="btn-cmp">⇄ So sánh thiết bị</a>
            </div>
        </div>

        <div class="price-box">
            <div style="font-size: 18px; margin-bottom: 8px;">
                Giá bán mua hẳn: <strong style="color: #2980b9;"><?= number_format($product['price_sale'] ?? 0) ?> VNĐ</strong>
            </div>
            <div style="font-size: 18px;">
                Giá thuê theo tháng: <strong style="color: #d9534f;"><?= number_format($product['price_rent_1_month'] ?? 0) ?> VNĐ/tháng</strong>
            </div>
        </div>

        <?php if (!empty($product['specs'])): ?>
            <p style="margin-bottom: 6px;"><strong>Thông số kỹ thuật & Mô tả:</strong></p>
            <p style="color: #34495e; line-height: 1.6; margin-top: 0;"><?= nl2br(htmlspecialchars($product['specs'])) ?></p>
        <?php endif; ?>

        <hr style="border: none; border-top: 1px solid #eee; margin: 20px 0;">

        <!-- Nút Thêm vào giỏ (Mua / Thuê) -->
        <div class="action-row">
            <form action="/DOANBe1/cart/add" method="POST">
                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                <input type="hidden" name="type" value="buy">
                <button type="submit" class="btn-buy">🛒 Thêm vào giỏ (Mua hẳn)</button>
            </form>

            <form action="/DOANBe1/cart/add" method="POST" style="display: flex; gap: 8px; align-items: center; background: #fef5e7; padding: 6px 12px; border-radius: 6px; border: 1px solid #fad7a0;">
                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                <input type="hidden" name="type" value="rent">
                <label style="font-size: 14px; font-weight: bold;">Thuê trong:</label>
                <input type="number" name="months" value="1" min="1" max="36" style="width: 60px; padding: 7px; border: 1px solid #ccc; border-radius: 4px;">
                <span style="font-size: 14px;">tháng</span>
                <button type="submit" class="btn-rent">📋 Đăng ký thuê</button>
            </form>
        </div>
    </div>

    <!-- Khu vực Đánh giá sản phẩm (1 - 5 sao) -->
    <div class="section-box" id="reviews">
        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #f1f2f6; padding-bottom: 12px; margin-bottom: 18px;">
            <h3 style="margin: 0;">Đánh giá & Nhận xét từ khách hàng</h3>
            <span class="stars">★ <?= $ratingSummary['avg_rating'] ?? 0 ?> / 5.0 (<?= (int)($ratingSummary['total_reviews'] ?? 0) ?> lượt)</span>
        </div>

        <?php if (isset($_GET['reviewed'])): ?>
            <div style="background: #d4edda; color: #155724; padding: 10px 14px; border-radius: 5px; margin-bottom: 15px;">
                ✓ Cảm ơn bạn đã gửi đánh giá cho thiết bị này!
            </div>
        <?php endif; ?>

        <?php if (!empty($currentUser)): ?>
            <form action="/DOANBe1/review/add" method="POST" style="background: #f8f9fa; padding: 16px; border-radius: 6px; margin-bottom: 20px;">
                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                <div style="margin-bottom: 10px;">
                    <label style="font-weight: bold; font-size: 14px;">Chất lượng thiết bị & dịch vụ (*):</label>
                    <select name="rating" style="padding: 7px 12px; border-radius: 4px; border: 1px solid #ccc; margin-left: 8px;">
                        <option value="5">★★★★★ (5 sao - Tuyệt vời)</option>
                        <option value="4">★★★★☆ (4 sao - Rất tốt)</option>
                        <option value="3">★★★☆☆ (3 sao - Bình thường)</option>
                        <option value="2">★★☆☆☆ (2 sao - Chưa hài lòng)</option>
                        <option value="1">★☆☆☆☆ (1 sao - Kém)</option>
                    </select>
                </div>
                <textarea name="comment" rows="3" required placeholder="Nhập cảm nhận thực tế của bạn về sản phẩm hoặc dịch vụ thuê..." style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; font-family: inherit;"></textarea>
                <button type="submit" style="margin-top: 10px; padding: 9px 18px; background: #27ae60; color: #fff; border: none; border-radius: 5px; font-weight: bold; cursor: pointer;">Gửi đánh giá</button>
            </form>
        <?php else: ?>
            <p style="color: #7f8c8d; font-size: 14px;">Vui lòng <a href="/DOANBe1/auth/login" style="color: #2980b9; font-weight: bold;">đăng nhập</a> để gửi đánh giá sao cho thiết bị này.</p>
        <?php endif; ?>

        <?php if (!empty($reviews)): ?>
            <?php foreach ($reviews as$rv): ?>
                <div class="review-item">
                    <div style="display: flex; justify-content: space-between;">
                        <strong><?= htmlspecialchars($rv['user_name']) ?></strong>
                        <span class="stars"><?= str_repeat('★', (int)$rv['rating']) . str_repeat('☆', 5 - (int)$rv['rating']) ?></span>
                    </div>
                    <p style="margin: 6px 0; color: #34495e; font-size: 14px;"><?= nl2br(htmlspecialchars($rv['comment'] ?? '')) ?></p>
                    <small style="color: #95a5a6;"><?= !empty($rv['created_at']) ? date('d/m/Y H:i', strtotime($rv['created_at'])) : '' ?></small>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="color: #7f8c8d; font-size: 14px;">Chưa có đánh giá nào cho thiết bị này.</p>
        <?php endif; ?>
    </div>

    <!-- Gợi ý sản phẩm liên quan cùng danh mục -->
    <?php if (!empty($relatedProducts)): ?>
        <div style="margin-top: 32px;">
            <h3 style="color: #2c3e50; border-bottom: 2px solid #e1e4e8; padding-bottom: 10px;">Thiết bị liên quan cùng danh mục</h3>
            <div class="mini-grid">
                <?php foreach ($relatedProducts as$rel): ?>
                    <div class="mini-card">
                        <div>
                            <h4 style="margin: 0 0 10px 0; font-size: 15px; color: #2c3e50;"><?= htmlspecialchars($rel['name']) ?></h4>
                            <div style="font-size: 13.5px; color: #2980b9; font-weight: bold;">Mua: <?= number_format($rel['price_sale'] ?? 0) ?> đ</div>
                            <div style="font-size: 13.5px; color: #e67e22; font-weight: bold; margin-bottom: 12px;">Thuê: <?= number_format($rel['price_rent_1_month'] ?? 0) ?> đ/tháng</div>
                        </div>
                        <div style="display: flex; gap: 6px;">
                            <a href="/DOANBe1/product/detail/<?= $rel['id'] ?>" style="flex: 1; text-align: center; padding: 7px; background: #2980b9; color: #fff; text-decoration: none; border-radius: 4px; font-size: 12.5px; font-weight: bold;">Xem chi tiết</a>
                            <a href="/DOANBe1/compare/add/<?= $rel['id'] ?>" style="padding: 7px 10px; background: #ecf0f1; color: #2c3e50; text-decoration: none; border-radius: 4px; font-size: 12.5px; font-weight: bold;">So sánh</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Thiết bị đã xem gần đây -->
    <?php if (!empty($recentProducts)): ?>
        <div style="margin-top: 32px;">
            <h3 style="color: #2c3e50; border-bottom: 2px solid #e1e4e8; padding-bottom: 10px;">🕒 Thiết bị bạn đã xem gần đây</h3>
            <div class="mini-grid">
                <?php foreach ($recentProducts as$rp): ?>
                    <div class="mini-card">
                        <div>
                            <small style="color: #7f8c8d;"><?= htmlspecialchars($rp['category_name'] ?? 'Thiết bị') ?></small>
                            <h4 style="margin: 6px 0 8px 0; font-size: 14.5px;"><?= htmlspecialchars($rp['name']) ?></h4>
                            <div style="font-size: 13px; color: #2980b9; font-weight: bold;">Mua: <?= number_format($rp['price_sale'] ?? 0) ?> đ</div>
                            <div style="font-size: 13px; color: #e67e22; font-weight: bold; margin-bottom: 10px;">Thuê: <?= number_format($rp['price_rent_1_month'] ?? 0) ?> đ/tháng</div>
                        </div>
                        <a href="/DOANBe1/product/detail/<?= $rp['id'] ?>" style="text-align: center; padding: 7px; background: #34495e; color: #fff; text-decoration: none; border-radius: 4px; font-size: 12.5px; font-weight: bold;">Xem lại</a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>