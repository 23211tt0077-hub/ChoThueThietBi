<?php
/**
 * @var string $pageTitle
 * @var array $packages
 */
require_once __DIR__ . '/../layouts/header.php';
?>

<style>
    .service-hero {
        background: linear-gradient(135deg, #2c3e50, #3498db);
        color: white;
        padding: 35px;
        border-radius: 10px;
        text-align: center;
        margin-bottom: 24px;
    }
    .service-filter-bar {
        background: white;
        padding: 15px 20px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        margin-bottom: 24px;
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        align-items: center;
    }
    .service-filter-bar input,
    .service-filter-bar select {
        padding: 9px 13px;
        border: 1px solid #dcdde1;
        border-radius: 5px;
        font-size: 14px;
        font-family: inherit;
    }
    .service-filter-bar input {
        flex: 1;
        min-width: 240px;
    }
    .packages-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(330px, 1fr));
        gap: 25px;
    }
    .package-card {
        background: white;
        border-radius: 10px;
        padding: 28px 24px;
        box-shadow: 0 3px 12px rgba(0,0,0,0.07);
        border: 2px solid #eee;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
    }
    .package-card.popular {
        border-color: #e67e22;
        box-shadow: 0 6px 20px rgba(230,126,34,0.15);
    }
    .popular-ribbon {
        position: absolute;
        top: -13px;
        right: 20px;
        background: #e67e22;
        color: white;
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: bold;
    }
    .pkg-price {
        font-size: 26px;
        font-weight: bold;
        color: #c0392b;
        margin: 15px 0;
    }
    .pkg-list {
        list-style: none;
        padding: 15px 0 0 0;
        margin: 15px 0 25px 0;
        border-top: 1px solid #f1f2f6;
    }
    .pkg-list li {
        padding: 7px 0;
        font-size: 14px;
        color: #34495e;
        border-bottom: 1px dashed #f1f2f6;
    }
    .pkg-list li:last-child {
        border-bottom: none;
    }
    .btn-pkg {
        display: block;
        text-align: center;
        padding: 12px;
        background: #2980b9;
        color: white;
        text-decoration: none;
        border-radius: 6px;
        font-weight: bold;
        margin-top: 16px;
        transition: background 0.2s;
    }
    .btn-pkg:hover { background: #1f6391; }
    .package-card.popular .btn-pkg { background: #e67e22; }
    .package-card.popular .btn-pkg:hover { background: #cf6d17; }

    .empty-pkg-box {
        background: white;
        padding: 40px 20px;
        border-radius: 8px;
        text-align: center;
        color: #7f8c8d;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
</style>

<div class="service-hero">
    <h1 style="margin: 0 0 10px 0;">Gói Dịch Vụ Cho Thuê Thiết Bị Trọn Gói</h1>
    <p style="margin: 0; opacity: 0.9;">Giải pháp thiết bị sự kiện, hội nghị, văn phòng kèm kỹ thuật viên lắp đặt và vận hành tận nơi</p>
</div>

<?php if (!empty($packages)): ?>
    <div class="service-filter-bar">
        <input type="text" id="pkgSearchInput" placeholder="Tìm nhanh tên gói hoặc thiết bị đi kèm..." oninput="filterServicePackages()">
        <select id="pkgUnitFilter" onchange="filterServicePackages()">
            <option value="">-- Tất cả hình thức thuê --</option>
            <option value="ngày">Thuê theo ngày</option>
            <option value="sự kiện">Thuê theo sự kiện</option>
            <option value="tháng">Thuê theo tháng</option>
        </select>
    </div>

    <div class="packages-grid" id="packagesGrid">
        <?php foreach ($packages as $pkg): ?>
            <?php
                $isPop = (int)($pkg['is_popular'] ?? 0) === 1;
                $unit  = trim($pkg['duration_unit'] ?? 'ngày');
                $lines = array_filter(array_map('trim', explode("\n", $pkg['included_items'] ?? '')));
                $searchData = mb_strtolower(($pkg['name'] ?? '') . ' ' . ($pkg['description'] ?? '') . ' ' . ($pkg['included_items'] ?? ''), 'UTF-8');
            ?>
            <div class="package-card <?= $isPop ? 'popular' : '' ?>"
                 data-unit="<?= htmlspecialchars($unit) ?>"
                 data-search="<?= htmlspecialchars($searchData) ?>">
                <?php if ($isPop): ?>
                    <span class="popular-ribbon">★ ĐƯỢC CHỌN NHIỀU NHẤT</span>
                <?php endif; ?>

                <div>
                    <h3 style="margin: 0 0 8px 0; color: #2c3e50; font-size: 20px;"><?= htmlspecialchars($pkg['name']) ?></h3>
                    <?php if (!empty($pkg['description'])): ?>
                        <p style="color: #7f8c8d; font-size: 13.5px; margin: 0;"><?= htmlspecialchars($pkg['description']) ?></p>
                    <?php endif; ?>

                    <div class="pkg-price">
                        <?= number_format((float)($pkg['price'] ?? 0)) ?> đ
                        <span style="font-size: 14px; color: #7f8c8d; font-weight: normal;">/ <?= htmlspecialchars($unit) ?></span>
                    </div>

                    <?php if (!empty($lines)): ?>
                        <ul class="pkg-list">
                            <?php foreach ($lines as $line): ?>
                                <li>✓ <?= htmlspecialchars($line) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>

                <a href="/DOANBe1/service/detail/<?= (int)$pkg['id'] ?>" class="btn-pkg">Xem chi tiết & Đặt gói</a>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="empty-pkg-box" id="noPackageMatch" style="display: none;">
        Không tìm thấy gói dịch vụ nào phù hợp với từ khóa bạn vừa chọn.
    </div>

    <script>
        function filterServicePackages() {
            const keyword = document.getElementById('pkgSearchInput').value.trim().toLowerCase();
            const unit    = document.getElementById('pkgUnitFilter').value;
            const cards   = document.querySelectorAll('#packagesGrid .package-card');
            let visible   = 0;

            cards.forEach(card => {
                const matchKeyword = !keyword || (card.dataset.search || '').includes(keyword);
                const matchUnit    = !unit || card.dataset.unit === unit;

                if (matchKeyword && matchUnit) {
                    card.style.display = 'flex';
                    visible++;
                } else {
                    card.style.display = 'none';
                }
            });

            document.getElementById('noPackageMatch').style.display = visible === 0 ? 'block' : 'none';
        }
    </script>
<?php else: ?>
    <div class="empty-pkg-box">Hiện chưa có gói dịch vụ nào được mở.</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>