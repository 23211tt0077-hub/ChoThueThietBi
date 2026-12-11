<?php
/**
 * @var string $pageTitle
 * @var array $products
 * @var array $suggestedProducts
 */
require_once __DIR__ . '/../layouts/header.php';

// Hàm xử lý đường dẫn ảnh sản phẩm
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

// Tìm mức giá mua và giá thuê thấp nhất để làm nổi bật
$minSalePrice = null;
$minRentPrice = null;
if (count($products) >= 2) {
    foreach ($products as $p) {
        $sale = (float)($p['price_sale'] ?? 0);
        $rent = (float)($p['price_rent_1_month'] ?? 0);
        if ($sale > 0 && ($minSalePrice === null || $sale < $minSalePrice)) {
            $minSalePrice = $sale;
        }
        if ($rent > 0 && ($minRentPrice === null || $rent < $minRentPrice)) {
            $minRentPrice = $rent;
        }
    }
}
?>

<style>
    .compare-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 18px;
    }
    .compare-header h2 {
        margin: 0;
        color: #0f172a;
        font-size: 22px;
    }
    .header-actions {
        display: flex;
        gap: 10px;
        align-items: center;
    }
    .btn-add-more {
        padding: 9px 16px;
        background: #2563eb;
        color: #fff;
        text-decoration: none;
        border-radius: 6px;
        font-size: 13.5px;
        font-weight: 600;
    }
    .btn-add-more:hover { background: #1d4ed8; }
    .btn-clear-all {
        padding: 9px 14px;
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
        text-decoration: none;
        border-radius: 6px;
        font-size: 13.5px;
        font-weight: 600;
    }
    .btn-clear-all:hover { background: #fee2e2; }

    /* Bảng so sánh cuộn ngang mượt trên màn hình nhỏ */
    .compare-wrapper {
        width: 100%;
        overflow-x: auto;
        background: #ffffff;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
    }
    .compare-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 720px;
        table-layout: fixed;
    }
    .compare-table th,
    .compare-table td {
        padding: 16px 18px;
        border: 1px solid #e2e8f0;
        vertical-align: top;
        font-size: 14px;
    }
    .compare-table th.row-label {
        width: 190px;
        background: #f8fafc;
        text-align: left;
        color: #334155;
        font-weight: 700;
        vertical-align: middle;
    }
    .compare-table td {
        text-align: center;
        color: #1e293b;
    }

    /* Ô hình ảnh & tên sản phẩm */
    .cmp-thumb {
        width: 100%;
        max-width: 210px;
        height: 150px;
        margin: 0 auto 12px auto;
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .cmp-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .no-image-box {
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: #f1f5f9;
        color: #64748b;
        font-size: 13px;
        font-weight: 600;
        gap: 4px;
    }
    .cmp-title {
        display: block;
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
        text-decoration: none;
        line-height: 1.4;
        margin-bottom: 8px;
    }
    .cmp-title:hover { color: #2563eb; }

    .btn-rm {
        display: inline-block;
        padding: 5px 10px;
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
        text-decoration: none;
        border-radius: 5px;
        font-size: 12px;
        font-weight: 600;
    }
    .btn-rm:hover { background: #fee2e2; }

    /* Nhãn giá tốt nhất */
    .best-badge {
        display: inline-block;
        margin-top: 5px;
        padding: 2px 8px;
        border-radius: 12px;
        font-size: 11.5px;
        font-weight: 700;
    }
    .best-buy { background: #dcfce7; color: #166534; }
    .best-rent { background: #ffedd5; color: #9a3412; }

    .specs-cell {
        text-align: left !important;
        line-height: 1.6;
        color: #334155;
        font-size: 13.5px;
        background: #fcfcfd;
    }

    /* Nút hành động dưới cùng */
    .cmp-actions {
        display: flex;
        flex-direction: column;
        gap: 8px;
        max-width: 190px;
        margin: 0 auto;
    }
    .btn-cmp-buy {
        width: 100%;
        padding: 9px 12px;
        background: #2563eb;
        color: #fff;
        border: none;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }
    .btn-cmp-buy:hover { background: #1d4ed8; }
    .btn-cmp-rent {
        width: 100%;
        padding: 9px 12px;
        background: #ea580c;
        color: #fff;
        border: none;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }
    .btn-cmp-rent:hover { background: #c2410c; }
    .btn-cmp-detail {
        display: block;
        padding: 8px 12px;
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #cbd5e1;
        text-decoration: none;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
    }
    .btn-cmp-detail:hover { background: #e2e8f0; }

    /* Khu vực gợi ý thêm thiết bị so sánh */
    .suggest-section {
        margin-top: 35px;
    }
    .suggest-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 18px;
        margin-top: 14px;
    }
    .suggest-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 14px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
</style>

<div class="compare-header">
    <div>
        <h2><?= htmlspecialchars($pageTitle ?? 'So sánh thông số & giá thiết bị') ?></h2>
        <small style="color: #64748b;">Đang chọn <strong><?= count($products) ?>/4</strong> thiết bị để đối chiếu trực tiếp</small>
    </div>
    <div class="header-actions">
        <a href="/DOANBe1/product" class="btn-add-more">+ Chọn thêm từ danh sách</a>
        <?php if (!empty($products)): ?>
            <a href="/DOANBe1/compare/clear" class="btn-clear-all">✕ Xóa tất cả</a>
        <?php endif; ?>
    </div>
</div>

<?php if (!empty($products)): ?>
    <div class="compare-wrapper">
        <table class="compare-table">
            <!-- Hàng 1: Hình ảnh & Tên thiết bị -->
            <tr>
                <th class="row-label">Thiết bị</th>
                <?php foreach ($products as $p): ?>
                    <?php $img = $resolveProductImage($p['image'] ?? ''); ?>
                    <td>
                        <div class="cmp-thumb">
                            <?php if ($img['has']): ?>
                                <img src="<?= htmlspecialchars($img['src']) ?>"
                                     alt="<?= htmlspecialchars($p['name']) ?>"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <div class="no-image-box" style="display: none;">
                                    <span style="font-size: 22px;">🖼️</span>
                                    <span>No Image</span>
                                </div>
                            <?php else: ?>
                                <div class="no-image-box">
                                    <span style="font-size: 22px;">🖼️</span>
                                    <span>No Image</span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <a href="/DOANBe1/product/detail/<?= (int)$p['id'] ?>" class="cmp-title">
                            <?= htmlspecialchars($p['name']) ?>
                        </a>
                        <a href="/DOANBe1/compare/remove/<?= (int)$p['id'] ?>" class="btn-rm">✕ Bỏ khỏi bảng</a>
                    </td>
                <?php endforeach; ?>
            </tr>

            <!-- Hàng 2: Danh mục -->
            <tr>
                <th class="row-label">Danh mục</th>
                <?php foreach ($products as $p): ?>
                    <td>
                        <span style="background: #eff6ff; color: #2563eb; padding: 4px 10px; border-radius: 15px; font-size: 12.5px; font-weight: 600;">
                            <?= htmlspecialchars($p['category_name'] ?? 'Thiết bị') ?>
                        </span>
                    </td>
                <?php endforeach; ?>
            </tr>

            <!-- Hàng 3: Giá bán lẻ -->
            <tr>
                <th class="row-label">Giá mua hẳn</th>
                <?php foreach ($products as $p): ?>
                    <?php $sale = (float)($p['price_sale'] ?? 0); ?>
                    <td>
                        <div style="color: #0284c7; font-weight: 800; font-size: 16px;">
                            <?= number_format($sale) ?> đ
                        </div>
                        <?php if ($minSalePrice !== null && $sale === $minSalePrice): ?>
                            <span class="best-badge best-buy">✓ Giá mua tốt nhất</span>
                        <?php endif; ?>
                    </td>
                <?php endforeach; ?>
            </tr>

            <!-- Hàng 4: Giá thuê 1 tháng -->
            <tr>
                <th class="row-label">Giá thuê theo tháng</th>
                <?php foreach ($products as $p): ?>
                    <?php $rent = (float)($p['price_rent_1_month'] ?? 0); ?>
                    <td>
                        <div style="color: #ea580c; font-weight: 800; font-size: 16px;">
                            <?= number_format($rent) ?> đ/tháng
                        </div>
                        <?php if ($minRentPrice !== null && $rent === $minRentPrice): ?>
                            <span class="best-badge best-rent">✓ Thuê tiết kiệm nhất</span>
                        <?php endif; ?>
                    </td>
                <?php endforeach; ?>
            </tr>

            <!-- Hàng 5: Thông số kỹ thuật -->
            <tr>
                <th class="row-label">Thông số kỹ thuật</th>
                <?php foreach ($products as $p): ?>
                    <td class="specs-cell">
                        <?= nl2br(htmlspecialchars($p['specs'] ?? 'Chưa cập nhật thông số chi tiết.')) ?>
                    </td>
                <?php endforeach; ?>
            </tr>

            <!-- Hàng 6: Tình trạng kho -->
            <tr>
                <th class="row-label">Tình trạng kho</th>
                <?php foreach ($products as $p): ?>
                    <?php $stock = (int)($p['stock'] ?? 0); ?>
                    <td>
                        <?php if ($stock > 0): ?>
                            <span style="background: #dcfce7; color: #166534; padding: 4px 10px; border-radius: 12px; font-weight: 700; font-size: 12.5px;">
                                Sẵn hàng (<?= $stock ?>)
                            </span>
                        <?php else: ?>
                            <span style="background: #fee2e2; color: #991b1b; padding: 4px 10px; border-radius: 12px; font-weight: 700; font-size: 12.5px;">
                                Tạm hết hàng
                            </span>
                        <?php endif; ?>
                    </td>
                <?php endforeach; ?>
            </tr>

            <!-- Hàng 7: Đặt mua / Thuê ngay -->
            <tr>
                <th class="row-label">Thao tác nhanh</th>
                <?php foreach ($products as $p): ?>
                    <td>
                        <div class="cmp-actions">
                            <?php if ((float)($p['price_sale'] ?? 0) > 0): ?>
                                <form action="/DOANBe1/cart/add" method="POST" style="margin: 0;">
                                    <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
                                    <input type="hidden" name="type" value="buy">
                                    <button type="submit" class="btn-cmp-buy">🛒 Mua Ngay</button>
                                </form>
                            <?php endif; ?>

                            <?php if ((float)($p['price_rent_1_month'] ?? 0) > 0): ?>
                                <form action="/DOANBe1/cart/add" method="POST" style="margin: 0;">
                                    <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
                                    <input type="hidden" name="type" value="rent">
                                    <input type="hidden" name="months" value="1">
                                    <button type="submit" class="btn-cmp-rent">📅 Thuê 1 Tháng</button>
                                </form>
                            <?php endif; ?>

                            <a href="/DOANBe1/product/detail/<?= (int)$p['id'] ?>" class="btn-cmp-detail">Xem chi tiết</a>
                        </div>
                    </td>
                <?php endforeach; ?>
            </tr>
        </table>
    </div>
<?php else: ?>
    <div style="background: #ffffff; border: 1px dashed #cbd5e1; padding: 45px 20px; text-align: center; border-radius: 10px; color: #64748b;">
        <div style="font-size: 36px; margin-bottom: 10px;">⚖️</div>
        <h3 style="margin: 0 0 8px 0; color: #1e293b;">Danh sách so sánh đang trống</h3>
        <p style="margin: 0 0 18px 0; font-size: 14.5px;">Bạn có thể chọn tối đa 4 thiết bị để đối chiếu thông số kỹ thuật, giá mua và giá thuê.</p>
        <a href="/DOANBe1/product" class="btn-add-more">Khám phá danh sách thiết bị</a>
    </div>
<?php endif; ?>

<!-- Gợi ý thêm nhanh thiết bị vào bảng so sánh nếu chưa đủ 4 -->
<?php if (count($products) < 4 && !empty($suggestedProducts)): ?>
    <div class="suggest-section">
        <h3 style="color: #0f172a; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; margin: 0;">
            Thêm nhanh thiết bị vào bảng so sánh
        </h3>
        <div class="suggest-grid">
            <?php foreach ($suggestedProducts as $sug): ?>
                <?php $sugImg = $resolveProductImage($sug['image'] ?? ''); ?>
                <div class="suggest-card">
                    <div>
                        <div class="cmp-thumb" style="max-width: 100%; height: 135px;">
                            <?php if ($sugImg['has']): ?>
                                <img src="<?= htmlspecialchars($sugImg['src']) ?>"
                                     alt="<?= htmlspecialchars($sug['name']) ?>"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <div class="no-image-box" style="display: none;">
                                    <span style="font-size: 20px;">🖼️</span>
                                    <span style="font-size: 12px;">No Image</span>
                                </div>
                            <?php else: ?>
                                <div class="no-image-box">
                                    <span style="font-size: 20px;">🖼️</span>
                                    <span style="font-size: 12px;">No Image</span>
                                </div>
                            <?php endif; ?>
                        </div>
                        <small style="color: #64748b;"><?= htmlspecialchars($sug['category_name'] ?? 'Thiết bị') ?></small>
                        <h4 style="margin: 6px 0 8px 0; font-size: 14.5px; line-height: 1.4; color: #0f172a;">
                            <?= htmlspecialchars($sug['name']) ?>
                        </h4>
                        <div style="font-size: 13px; color: #0284c7; font-weight: 700;">Mua: <?= number_format((float)($sug['price_sale'] ?? 0)) ?> đ</div>
                        <div style="font-size: 13px; color: #ea580c; font-weight: 700; margin-bottom: 12px;">Thuê: <?= number_format((float)($sug['price_rent_1_month'] ?? 0)) ?> đ/tháng</div>
                    </div>
                    <a href="/DOANBe1/compare/add/<?= (int)$sug['id'] ?>"
                       style="display: block; text-align: center; padding: 8px; background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; text-decoration: none; border-radius: 6px; font-size: 13px; font-weight: 700;">
                        + Thêm vào so sánh
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>