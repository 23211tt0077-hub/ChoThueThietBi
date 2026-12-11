<?php
/**
 * @var string $pageTitle
 * @var array $products
 * @var array $categories
 * @var array $filters
 * @var int $currentPage
 * @var int $totalPages
 * @var int $totalItems
 * @var array $recentProducts
 * @var int $compareCount
 */
require_once __DIR__ . '/../layouts/header.php';

$buildPageUrl = function($pageNum) use ($filters) {
    $query = array_filter([
        'keyword'     => $filters['keyword'] ?? '',
        'category_id' => $filters['category_id'] ?? '',
        'mode'        => $filters['mode'] ?? '',
        'min_price'   => $filters['min_price'] ?? '',
        'max_price'   => $filters['max_price'] ?? '',
        'sort'        => $filters['sort'] ?? '',
        'page'        => $pageNum
    ], fn($v) => $v !== '' && $v !== null);
    return '/DOANBe1/product?' . http_build_query($query);
};

// Xử lý kiểm tra và lấy đường dẫn ảnh đồng bộ với trang Home
$getProductImage = function($item) {
    $rawImage = trim($item['image'] ?? '');
    $hasImage = false;
    $imgSrc   = '';

    if ($rawImage !== '') {
        if (preg_match('/^https?:\/\//i', $rawImage)) {
            $hasImage = true;
            $imgSrc   = $rawImage;
        } else {
            $localFile = __DIR__ . '/../../../public/uploads/' . $rawImage;
            if (file_exists($localFile)) {
                $hasImage = true;
                $imgSrc   = '/DOANBe1/public/uploads/' . rawurlencode($rawImage);
            }
        }
    }

    return ['hasImage' => $hasImage, 'imgSrc' => $imgSrc];
};
?>

<style>
    .adv-filter-box { background: #fff; padding: 18px 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); margin-bottom: 22px; }
    .adv-filter-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(175px, 1fr)); gap: 12px; align-items: end; }
    .adv-filter-grid label { display: block; font-size: 12.5px; font-weight: bold; color: #57606f; margin-bottom: 5px; }
    .adv-filter-grid input, .adv-filter-grid select { width: 100%; padding: 9px 10px; border: 1px solid #dcdde1; border-radius: 5px; font-size: 13.5px; box-sizing: border-box; }
    .btn-search { padding: 10px 16px; background: #2980b9; color: #fff; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; width: 100%; }

    .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(265px, 1fr)); gap: 20px; }
    .product-card { background: #fff; border: 1px solid #e1e4e8; border-radius: 8px; padding: 18px; box-shadow: 0 2px 6px rgba(0,0,0,0.05); display: flex; flex-direction: column; justify-content: space-between; }

    .product-thumb {
        width: 100%;
        height: 170px;
        border-radius: 6px;
        overflow: hidden;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .product-thumb img {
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
        letter-spacing: 0.5px;
        text-align: center;
        gap: 4px;
    }
    .no-image-box span.icon {
        font-size: 24px;
        opacity: 0.7;
    }

    .card-actions-wrap { margin-top: 14px; display: flex; flex-direction: column; gap: 7px; }
    .card-btns-row { display: flex; gap: 7px; }
    .btn-add-cart {
        width: 100%;
        padding: 9px 10px;
        background: #27ae60;
        color: #fff;
        border: none;
        border-radius: 5px;
        font-size: 13px;
        font-weight: bold;
        cursor: pointer;
        font-family: inherit;
        transition: background 0.18s;
    }
    .btn-add-cart:hover { background: #219150; }
    .btn-add-cart:disabled { opacity: 0.65; cursor: wait; }

    .btn-buy-now {
        flex: 1;
        padding: 8px 8px;
        background: #2980b9;
        color: #fff;
        border: none;
        border-radius: 5px;
        font-size: 12.5px;
        font-weight: bold;
        cursor: pointer;
        font-family: inherit;
        text-align: center;
    }
    .btn-buy-now:hover { background: #1f6391; }

    .btn-rent-now {
        flex: 1;
        padding: 8px 8px;
        background: #e67e22;
        color: #fff;
        border: none;
        border-radius: 5px;
        font-size: 12.5px;
        font-weight: bold;
        cursor: pointer;
        font-family: inherit;
        text-align: center;
    }
    .btn-rent-now:hover { background: #d35400; }

    .btn-detail-sub {
        flex: 1;
        text-align: center;
        padding: 7px 8px;
        background: #f1f5f9;
        color: #334155;
        text-decoration: none;
        border-radius: 5px;
        font-size: 12.5px;
        font-weight: 600;
    }
    .btn-detail-sub:hover { background: #e2e8f0; }

    .btn-compare {
        padding: 7px 10px;
        background: #ecf0f1;
        color: #2c3e50;
        text-decoration: none;
        border-radius: 5px;
        font-size: 12.5px;
        font-weight: 600;
        white-space: nowrap;
    }
    .btn-compare:hover { background: #dfe6e9; }

    .pagination { display: flex; justify-content: center; gap: 8px; margin-top: 28px; flex-wrap: wrap; }
    .page-link { padding: 8px 14px; background: #fff; border: 1px solid #dcdde1; color: #2c3e50; text-decoration: none; border-radius: 5px; font-weight: bold; font-size: 13.5px; }
    .page-link.active { background: #2980b9; color: #fff; border-color: #2980b9; }
</style>

<div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
    <div>
        <h2 style="margin-bottom: 4px;"><?= htmlspecialchars($pageTitle ?? 'Danh sách thiết bị') ?></h2>
        <small style="color: #7f8c8d;">Hiển thị <strong><?= count($products ?? []) ?></strong> / <strong><?= (int)($totalItems ?? 0) ?></strong> thiết bị phù hợp</small>
    </div>

    <div style="display: flex; gap: 12px; align-items: center;">
        <a href="/DOANBe1/compare" style="padding: 9px 15px; background: #8e44ad; color: #fff; text-decoration: none; border-radius: 5px; font-size: 13.5px; font-weight: bold;">
            ⇄ Bảng so sánh (<?= (int)($compareCount ?? 0) ?>)
        </a>
    </div>
</div>

<!-- Bộ lọc nâng cao -->
<div class="adv-filter-box" style="margin-top: 15px;">
    <form action="/DOANBe1/product" method="GET" class="adv-filter-grid">
        <div>
            <label>Từ khóa thiết bị</label>
            <input type="text" name="keyword" placeholder="Tên máy ảnh, đèn, mic..." value="<?= htmlspecialchars($filters['keyword'] ?? '') ?>">
        </div>

        <div>
            <label>Danh mục</label>
            <select name="category_id">
                <option value="">-- Tất cả danh mục --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= (($filters['category_id'] ?? '') == $cat['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label>Hình thức giao dịch</label>
            <select name="mode">
                <option value="">Tất cả (Mua & Thuê)</option>
                <option value="buy" <?= (($filters['mode'] ?? '') === 'buy') ? 'selected' : '' ?>>Chỉ thiết bị bán</option>
                <option value="rent" <?= (($filters['mode'] ?? '') === 'rent') ? 'selected' : '' ?>>Chỉ thiết bị cho thuê</option>
            </select>
        </div>

        <div>
            <label>Giá từ (VNĐ)</label>
            <input type="number" name="min_price" placeholder="VD: 500000" value="<?= htmlspecialchars($filters['min_price'] ?? '') ?>">
        </div>

        <div>
            <label>Đến giá (VNĐ)</label>
            <input type="number" name="max_price" placeholder="VD: 20000000" value="<?= htmlspecialchars($filters['max_price'] ?? '') ?>">
        </div>

        <div>
            <label>Sắp xếp theo</label>
            <select name="sort">
                <option value="">Mới nhất</option>
                <option value="price_asc" <?= (($filters['sort'] ?? '') === 'price_asc') ? 'selected' : '' ?>>Giá bán: Thấp → Cao</option>
                <option value="price_desc" <?= (($filters['sort'] ?? '') === 'price_desc') ? 'selected' : '' ?>>Giá bán: Cao → Thấp</option>
                <option value="rent_asc" <?= (($filters['sort'] ?? '') === 'rent_asc') ? 'selected' : '' ?>>Giá thuê: Thấp → Cao</option>
            </select>
        </div>

        <div style="display: flex; gap: 6px;">
            <button type="submit" class="btn-search">Lọc</button>
            <a href="/DOANBe1/product" style="padding: 10px 12px; background: #95a5a6; color: #fff; text-decoration: none; border-radius: 5px; font-size: 13px; font-weight: bold;">Xóa</a>
        </div>
    </form>
</div>

<!-- Danh sách thiết bị -->
<div class="product-grid">
    <?php if (!empty($products)): ?>
        <?php foreach ($products as $p): ?>
            <?php
                $imgInfo   = $getProductImage($p);
                $salePrice = (float)($p['price_sale'] ?? 0);
                $rentPrice = (float)($p['price_rent_1_month'] ?? 0);
                $defaultAddType = ($salePrice > 0) ? 'buy' : 'rent';
            ?>
            <div class="product-card">
                <div>
                    <a href="/DOANBe1/product/detail/<?= (int)$p['id'] ?>" style="text-decoration: none; display: block;">
                        <div class="product-thumb">
                            <?php if ($imgInfo['hasImage']): ?>
                                <img src="<?= htmlspecialchars($imgInfo['imgSrc']) ?>"
                                     alt="<?= htmlspecialchars($p['name']) ?>"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <div class="no-image-box" style="display: none;">
                                    <span class="icon">🖼️</span>
                                    <span>No Image</span>
                                </div>
                            <?php else: ?>
                                <div class="no-image-box">
                                    <span class="icon">🖼️</span>
                                    <span>No Image</span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </a>

                    <small style="color: #7f8c8d;"><?= htmlspecialchars($p['category_name'] ?? 'Thiết bị') ?></small>
                    <h3 style="margin: 8px 0 12px 0; font-size: 16px; color: #2c3e50;">
                        <a href="/DOANBe1/product/detail/<?= (int)$p['id'] ?>" style="color: inherit; text-decoration: none;">
                            <?= htmlspecialchars($p['name']) ?>
                        </a>
                    </h3>
                    <div style="font-size: 14px; margin-bottom: 5px;">
                        Giá mua: <strong style="color: #2980b9;"><?= number_format($salePrice) ?> đ</strong>
                    </div>
                    <div style="font-size: 14px;">
                        Giá thuê: <strong style="color: #e67e22;"><?= number_format($rentPrice) ?> đ/tháng</strong>
                    </div>
                </div>

                <div class="card-actions-wrap">
                    <!-- 1. Thêm vào giỏ hàng: giữ nguyên trang hiện tại & hiện thông báo -->
                    <button type="button"
                            class="btn-add-cart"
                            onclick="addProductToCart(this, <?= (int)$p['id'] ?>, '<?= $defaultAddType ?>')">
                        🛒 Thêm vào giỏ hàng
                    </button>

                    <!-- 2. Mua ngay / Thuê ngay: chuyển thẳng đến /checkout -->
                    <div class="card-btns-row">
                        <?php if ($salePrice > 0): ?>
                            <form action="/DOANBe1/cart/add" method="POST" style="flex: 1; display: flex;">
                                <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
                                <input type="hidden" name="type" value="buy">
                                <input type="hidden" name="quantity" value="1">
                                <input type="hidden" name="action" value="buy_now">
                                <button type="submit" class="btn-buy-now">Mua ngay</button>
                            </form>
                        <?php endif; ?>

                        <?php if ($rentPrice > 0): ?>
                            <form action="/DOANBe1/cart/add" method="POST" style="flex: 1; display: flex;">
                                <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
                                <input type="hidden" name="type" value="rent">
                                <input type="hidden" name="months" value="1">
                                <input type="hidden" name="quantity" value="1">
                                <input type="hidden" name="action" value="buy_now">
                                <button type="submit" class="btn-rent-now">Thuê ngay</button>
                            </form>
                        <?php endif; ?>
                    </div>

                    <!-- 3. Chi tiết & So sánh -->
                    <div class="card-btns-row">
                        <a href="/DOANBe1/product/detail/<?= (int)$p['id'] ?>" class="btn-detail-sub">Xem chi tiết</a>
                        <a href="/DOANBe1/compare/add/<?= (int)$p['id'] ?>" class="btn-compare" title="Thêm vào bảng so sánh">+ So sánh</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div style="grid-column: 1 / -1; background: #fff; padding: 35px; text-align: center; border-radius: 8px; color: #7f8c8d;">
            Không tìm thấy thiết bị nào phù hợp với điều kiện lọc hiện tại.
        </div>
    <?php endif; ?>
</div>

<!-- Thanh phân trang -->
<?php if (($totalPages ?? 1) > 1): ?>
    <div class="pagination">
        <?php if ($currentPage > 1): ?>
            <a href="<?= htmlspecialchars($buildPageUrl($currentPage - 1)) ?>" class="page-link">« Trước</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a href="<?= htmlspecialchars($buildPageUrl($i)) ?>" class="page-link <?= ($i === $currentPage) ? 'active' : '' ?>">
                <?= $i ?>
            </a>
        <?php endfor; ?>

        <?php if ($currentPage < $totalPages): ?>
            <a href="<?= htmlspecialchars($buildPageUrl($currentPage + 1)) ?>" class="page-link">Sau »</a>
        <?php endif; ?>
    </div>
<?php endif; ?>

<!-- Khu vực Sản phẩm đã xem gần đây -->
<?php if (!empty($recentProducts)): ?>
    <div style="margin-top: 40px; border-top: 2px solid #e1e4e8; padding-top: 22px;">
        <h3 style="margin-top: 0; color: #2c3e50;">🕒 Thiết bị bạn đã xem gần đây</h3>
        <div class="product-grid">
            <?php foreach ($recentProducts as $rp): ?>
                <?php
                    $rpImgInfo   = $getProductImage($rp);
                    $rpSalePrice = (float)($rp['price_sale'] ?? 0);
                    $rpRentPrice = (float)($rp['price_rent_1_month'] ?? 0);
                    $rpAddType   = ($rpSalePrice > 0) ? 'buy' : 'rent';
                ?>
                <div class="product-card" style="padding: 14px;">
                    <div>
                        <a href="/DOANBe1/product/detail/<?= (int)$rp['id'] ?>" style="text-decoration: none; display: block;">
                            <div class="product-thumb" style="height: 150px;">
                                <?php if ($rpImgInfo['hasImage']): ?>
                                    <img src="<?= htmlspecialchars($rpImgInfo['imgSrc']) ?>"
                                         alt="<?= htmlspecialchars($rp['name']) ?>"
                                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <div class="no-image-box" style="display: none;">
                                        <span class="icon">🖼️</span>
                                        <span>No Image</span>
                                    </div>
                                <?php else: ?>
                                    <div class="no-image-box">
                                        <span class="icon">🖼️</span>
                                        <span>No Image</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </a>

                        <small style="color: #7f8c8d;"><?= htmlspecialchars($rp['category_name'] ?? 'Thiết bị') ?></small>
                        <h4 style="margin: 6px 0 8px 0; font-size: 14.5px;"><?= htmlspecialchars($rp['name']) ?></h4>
                        <div style="font-size: 13px; color: #2980b9; font-weight: bold;">Mua: <?= number_format($rpSalePrice) ?> đ</div>
                        <div style="font-size: 13px; color: #e67e22; font-weight: bold;">Thuê: <?= number_format($rpRentPrice) ?> đ/tháng</div>
                    </div>

                    <div class="card-actions-wrap" style="margin-top: 10px;">
                        <button type="button"
                                class="btn-add-cart"
                                onclick="addProductToCart(this, <?= (int)$rp['id'] ?>, '<?= $rpAddType ?>')">
                            🛒 Thêm vào giỏ hàng
                        </button>
                        <div class="card-btns-row">
                            <?php if ($rpSalePrice > 0): ?>
                                <form action="/DOANBe1/cart/add" method="POST" style="flex: 1; display: flex;">
                                    <input type="hidden" name="product_id" value="<?= (int)$rp['id'] ?>">
                                    <input type="hidden" name="type" value="buy">
                                    <input type="hidden" name="quantity" value="1">
                                    <input type="hidden" name="action" value="buy_now">
                                    <button type="submit" class="btn-buy-now">Mua ngay</button>
                                </form>
                            <?php endif; ?>
                            <?php if ($rpRentPrice > 0): ?>
                                <form action="/DOANBe1/cart/add" method="POST" style="flex: 1; display: flex;">
                                    <input type="hidden" name="product_id" value="<?= (int)$rp['id'] ?>">
                                    <input type="hidden" name="type" value="rent">
                                    <input type="hidden" name="months" value="1">
                                    <input type="hidden" name="quantity" value="1">
                                    <input type="hidden" name="action" value="buy_now">
                                    <button type="submit" class="btn-rent-now">Thuê ngay</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<script>
    function addProductToCart(btn, productId, type) {
        const originalText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = 'Đang thêm...';

        const formData = new URLSearchParams();
        formData.append('product_id', productId);
        formData.append('type', type);
        formData.append('quantity', '1');
        formData.append('months', '1');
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
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>