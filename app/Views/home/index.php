<?php
/**
 * @var string $pageTitle
 * @var array $featuredProducts
 * @var array $categories
 * @var array $banners
 * @var array $filters
 * @var int $currentPage
 * @var int $totalPages
 * @var int $totalProducts
 */
require_once __DIR__ . '/../layouts/header.php';

$hasActiveFilter = !empty($filters['keyword']) || !empty($filters['category_id']) || !empty($filters['mode']);

// Hàm tạo URL phân trang giữ nguyên từ khóa tìm kiếm & bộ lọc
$buildPageUrl = function ($pageNum) use ($filters) {
    $params = array_filter([
        'keyword'     => $filters['keyword'] ?? '',
        'category_id' => $filters['category_id'] ?? '',
        'mode'        => $filters['mode'] ?? '',
        'page'        => $pageNum,
    ], fn($v) => $v !== '' && $v !== null);

    return '?' . http_build_query($params) . '#san-pham';
};
?>

<style>
    /* Slider Banner động */
    .banner-slider {
        position: relative;
        width: 100%;
        height: 360px;
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 24px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        background: #2c3e50;
    }
    .banner-slide {
        display: none;
        width: 100%;
        height: 100%;
        position: relative;
    }
    .banner-slide.active { display: block; }
    .banner-slide img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        filter: brightness(0.55);
    }
    .banner-caption {
        position: absolute;
        top: 50%;
        left: 60px;
        transform: translateY(-50%);
        color: white;
        max-width: 620px;
    }
    .banner-caption h1 { font-size: 30px; margin: 0 0 12px 0; line-height: 1.3; }
    .banner-caption p { font-size: 16px; margin: 0 0 20px 0; color: #ecf0f1; }
    .btn-banner {
        display: inline-block;
        padding: 12px 24px;
        background: #e67e22;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        font-weight: bold;
    }
    .slider-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(0,0,0,0.45);
        color: white;
        border: none;
        padding: 12px 16px;
        cursor: pointer;
        font-size: 18px;
        border-radius: 4px;
    }
    .slider-prev { left: 15px; }
    .slider-next { right: 15px; }

    /* Thanh tìm kiếm trên trang chủ */
    .home-search-box {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 16px 20px;
        margin-bottom: 26px;
        box-shadow: 0 3px 10px rgba(15, 23, 42, 0.05);
    }
    .home-search-form {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: center;
    }
    .search-input-wrap {
        flex: 2 1 260px;
        position: relative;
        display: flex;
        align-items: center;
    }
    .search-input-wrap span {
        position: absolute;
        left: 12px;
        color: #64748b;
        font-size: 15px;
        pointer-events: none;
    }
    .home-search-input {
        width: 100%;
        padding: 10px 14px 10px 36px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 14px;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .home-search-input:focus,
    .home-search-select:focus {
        border-color: #3498db;
        box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.15);
    }
    .home-search-select {
        flex: 1 1 180px;
        padding: 10px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 14px;
        background: #fff;
        color: #1e293b;
        outline: none;
    }
    .btn-search-submit {
        padding: 10px 22px;
        background: #2563eb;
        color: #fff;
        border: none;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s;
    }
    .btn-search-submit:hover {
        background: #1d4ed8;
    }
    .btn-search-reset {
        padding: 10px 14px;
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 14px;
        text-decoration: none;
        font-weight: 500;
    }
    .btn-search-reset:hover {
        background: #e2e8f0;
    }

    /* Lưới sản phẩm nổi bật */
    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }
    .product-card {
        background: white;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 15px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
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
    .product-card h3 { font-size: 16px; margin: 8px 0; line-height: 1.4; }
    .price-sale { color: #2980b9; font-weight: bold; }
    .price-rent { color: #e67e22; font-weight: bold; }
    .btn {
        display: inline-block;
        padding: 8px 12px;
        margin-top: 10px;
        background: #3498db;
        color: white;
        text-decoration: none;
        border-radius: 4px;
        font-size: 14px;
        text-align: center;
    }

    /* Thanh phân trang */
    .pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin: 32px 0 15px;
    }
    .page-link {
        padding: 8px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        background: #ffffff;
        color: #1e293b;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.2s;
    }
    .page-link:hover {
        background: #eff6ff;
        border-color: #3498db;
        color: #2563eb;
    }
    .page-link.active {
        background: #3498db;
        border-color: #3498db;
        color: #ffffff;
        font-weight: 700;
        pointer-events: none;
    }
    .page-link.disabled {
        opacity: 0.45;
        pointer-events: none;
    }
</style>

<!-- Khu vực Banner động -->
<?php if (!empty($banners)): ?>
    <div class="banner-slider" id="heroSlider">
        <?php foreach ($banners as $idx => $b): ?>
            <div class="banner-slide <?= $idx === 0 ? 'active' : '' ?>">
                <img src="<?= htmlspecialchars($b['image_url']) ?>" alt="<?= htmlspecialchars($b['title']) ?>">
                <div class="banner-caption">
                    <h1><?= htmlspecialchars($b['title']) ?></h1>
                    <?php if (!empty($b['subtitle'])): ?>
                        <p><?= htmlspecialchars($b['subtitle']) ?></p>
                    <?php endif; ?>
                    <a href="<?= htmlspecialchars($b['link_url'] ?? '/DOANBe1/product') ?>" class="btn-banner">Khám phá ngay →</a>
                </div>
            </div>
        <?php endforeach; ?>

        <?php if (count($banners) > 1): ?>
            <button type="button" class="slider-btn slider-prev" onclick="changeSlide(-1)">❮</button>
            <button type="button" class="slider-btn slider-next" onclick="changeSlide(1)">❯</button>
        <?php endif; ?>
    </div>
<?php endif; ?>

<!-- Thanh tìm kiếm thiết bị ngay tại trang chủ -->
<div class="home-search-box" id="san-pham">
    <form method="GET" action="/DOANBe1/#san-pham" class="home-search-form">
        <div class="search-input-wrap">
            <span>🔍</span>
            <input type="text"
                   name="keyword"
                   class="home-search-input"
                   value="<?= htmlspecialchars($filters['keyword'] ?? '') ?>"
                   placeholder="Nhập tên thiết bị cần tìm (VD: Máy chiếu, Loa JBL, ZKTeco, Laptop...)">
        </div>

        <select name="category_id" class="home-search-select">
            <option value="">-- Tất cả danh mục --</option>
            <?php if (!empty($categories)): ?>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int)$cat['id'] ?>" <?= ((int)($filters['category_id'] ?? 0) === (int)$cat['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            <?php endif; ?>
        </select>

        <select name="mode" class="home-search-select" style="flex: 0 1 165px;">
            <option value="">Tất cả nhu cầu</option>
            <option value="buy" <?= (($filters['mode'] ?? '') === 'buy') ? 'selected' : '' ?>>Chỉ thiết bị bán</option>
            <option value="rent" <?= (($filters['mode'] ?? '') === 'rent') ? 'selected' : '' ?>>Chỉ thiết bị cho thuê</option>
        </select>

        <button type="submit" class="btn-search-submit">Tìm kiếm</button>

        <?php if ($hasActiveFilter): ?>
            <a href="/DOANBe1/#san-pham" class="btn-search-reset">✕ Xóa lọc</a>
        <?php endif; ?>
    </form>
</div>

<div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
    <h2 style="margin: 0;">
        <?= $hasActiveFilter ? 'Kết quả tìm kiếm thiết bị' : 'Thiết bị nổi bật' ?>
        <small style="font-size: 14px; font-weight: normal; color: #64748b;">
            (Trang <?= $currentPage ?>/<?= $totalPages ?> - Tìm thấy <?= $totalProducts ?> thiết bị)
        </small>
    </h2>
    <a href="/DOANBe1/service" style="color: #e67e22; font-weight: bold; text-decoration: none;">Xem các gói dịch vụ trọn gói →</a>
</div>

<div class="product-grid">
    <?php if (!empty($featuredProducts)): ?>
        <?php foreach ($featuredProducts as $p): ?>
            <?php
                $rawImage = trim($p['image'] ?? '');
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
            ?>
            <div class="product-card">
                <div>
                    <div class="product-thumb">
                        <?php if ($hasImage): ?>
                            <img src="<?= htmlspecialchars($imgSrc) ?>"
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

                    <small style="color: #7f8c8d;"><?= htmlspecialchars($p['category_name'] ?? 'Thiết bị') ?></small>
                    <h3><?= htmlspecialchars($p['name']) ?></h3>
                    <p style="margin: 6px 0;">Giá mua: <span class="price-sale"><?= number_format($p['price_sale']) ?> đ</span></p>
                    <p style="margin: 6px 0;">Giá thuê: <span class="price-rent"><?= number_format($p['price_rent_1_month']) ?> đ/tháng</span></p>
                </div>

                <a href="/DOANBe1/product/detail/<?= $p['id'] ?>" class="btn">Xem chi tiết</a>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div style="grid-column: 1 / -1; background: #fff; border: 1px dashed #cbd5e1; border-radius: 8px; padding: 30px; text-align: center; color: #64748b;">
            <p style="margin: 0 0 12px 0; font-size: 15px;">Không tìm thấy thiết bị nào phù hợp với từ khóa của bạn.</p>
            <a href="/DOANBe1/#san-pham" class="btn" style="margin-top: 0;">Xem lại toàn bộ thiết bị</a>
        </div>
    <?php endif; ?>
</div>

<!-- Thanh phân trang 10 sản phẩm / trang -->
<?php if ($totalPages > 1): ?>
    <nav class="pagination" aria-label="Phân trang sản phẩm">
        <?php if ($currentPage > 1): ?>
            <a class="page-link" href="<?= htmlspecialchars($buildPageUrl($currentPage - 1)) ?>">« Trước</a>
        <?php else: ?>
            <span class="page-link disabled">« Trước</span>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a class="page-link <?= $i === $currentPage ? 'active' : '' ?>" href="<?= htmlspecialchars($buildPageUrl($i)) ?>">
                <?= $i ?>
            </a>
        <?php endfor; ?>

        <?php if ($currentPage < $totalPages): ?>
            <a class="page-link" href="<?= htmlspecialchars($buildPageUrl($currentPage + 1)) ?>">Sau »</a>
        <?php else: ?>
            <span class="page-link disabled">Sau »</span>
        <?php endif; ?>
    </nav>
<?php endif; ?>

<script>
    let currentSlide = 0;
    const slides = document.querySelectorAll('.banner-slide');

    function changeSlide(step) {
        if (slides.length <= 1) return;
        slides[currentSlide].classList.remove('active');
        currentSlide = (currentSlide + step + slides.length) % slides.length;
        slides[currentSlide].classList.add('active');
    }

    if (slides.length > 1) {
        setInterval(() => changeSlide(1), 5000);
    }
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>