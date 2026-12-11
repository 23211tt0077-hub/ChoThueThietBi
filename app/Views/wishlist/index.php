<?php
/**
 * @var string $pageTitle
 * @var array $items
 */
require_once __DIR__ . '/../layouts/header.php';
?>

<style>
    .wish-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }
    .wish-card {
        background: #fff;
        border: 1px solid #e1e4e8;
        border-radius: 8px;
        padding: 18px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .wish-actions {
        display: flex;
        gap: 8px;
        margin-top: 15px;
    }
    .btn-view {
        flex: 1;
        text-align: center;
        padding: 8px 12px;
        background: #2980b9;
        color: #fff;
        text-decoration: none;
        border-radius: 4px;
        font-size: 13px;
        font-weight: bold;
    }
    .btn-unwish {
        padding: 8px 12px;
        background: #fdecea;
        color: #c0392b;
        text-decoration: none;
        border-radius: 4px;
        font-size: 13px;
        font-weight: bold;
    }
</style>

<div style="display: flex; justify-content: space-between; align-items: center;">
    <h2><?= htmlspecialchars($pageTitle ?? 'Thiết bị yêu thích') ?></h2>
    <span style="color: #7f8c8d;">Đã lưu: <strong><?= count($items ?? []) ?></strong> thiết bị</span>
</div>

<?php if (!empty($items)): ?>
    <div class="wish-grid">
        <?php foreach ($items as $p): ?>
            <div class="wish-card">
                <div>
                    <small style="color: #7f8c8d;"><?= htmlspecialchars($p['category_name'] ?? 'Thiết bị') ?></small>
                    <h3 style="margin: 8px 0 12px 0; font-size: 16px; color: #2c3e50;">
                        <?= htmlspecialchars($p['name']) ?>
                    </h3>
                    <div style="font-size: 14px; margin-bottom: 5px;">
                        Giá mua: <strong style="color: #2980b9;"><?= number_format($p['price_sale'] ?? 0) ?> đ</strong>
                    </div>
                    <div style="font-size: 14px;">
                        Giá thuê: <strong style="color: #e67e22;"><?= number_format($p['price_rent_1_month'] ?? 0) ?> đ/tháng</strong>
                    </div>
                </div>

                <div class="wish-actions">
                    <a href="/DOANBe1/product/detail/<?= $p['id'] ?>" class="btn-view">Chọn mua / thuê</a>
                    <a href="/DOANBe1/wishlist/remove/<?= $p['id'] ?>" class="btn-unwish" onclick="return confirm('Bỏ thiết bị này khỏi danh sách yêu thích?')">Bỏ thích</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div style="background: #fff; padding: 45px 20px; text-align: center; border-radius: 8px; margin-top: 20px;">
        <p style="color: #7f8c8d; font-size: 15px; margin-bottom: 18px;">Bạn chưa lưu thiết bị yêu thích nào.</p>
        <a href="/DOANBe1/product" style="padding: 10px 20px; background: #3498db; color: #fff; text-decoration: none; border-radius: 5px; font-weight: bold;">Khám phá danh mục thiết bị</a>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>