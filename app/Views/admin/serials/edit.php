<?php
/**
 * @var string $pageTitle
 * @var array $serial
 * @var array $products
 * @var string $error
 */
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="/DOANBe1/public/images/favicon.avif">
    <title><?= htmlspecialchars($pageTitle ?? 'Cập nhật số Seri') ?></title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; margin: 0; background: #f4f6f9; color: #2c3e50; }
        .sidebar { width: 230px; background: #1e272e; height: 100vh; position: fixed; color: white; padding-top: 20px; }
        .sidebar h2 { text-align: center; font-size: 18px; color: #3498db; margin-bottom: 25px; }
        .sidebar a { display: block; color: #d2dae2; padding: 13px 20px; text-decoration: none; border-bottom: 1px solid #2f3640; font-size: 14px; }
        .sidebar a:hover, .sidebar a.active { background: #2f3640; color: #3498db; }

        .main-content { margin-left: 230px; padding: 30px; }
        .form-card { max-width: 650px; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { margin-bottom: 18px; }
        label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 14px; }
        input, select, textarea { width: 100%; padding: 10px 12px; border: 1px solid #dcdde1; border-radius: 5px; font-size: 14px; font-family: inherit; }
        .btn-submit { padding: 12px 24px; background: #2980b9; color: white; border: none; border-radius: 5px; font-size: 15px; font-weight: 600; cursor: pointer; }
        .btn-back { display: inline-block; margin-bottom: 18px; color: #2980b9; text-decoration: none; font-weight: 600; }
        .alert-error { background: #fdecea; color: #c0392b; padding: 12px; border-radius: 5px; margin-bottom: 15px; border-left: 4px solid #c0392b; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>ADMIN</h2>
        <a href="/DOANBe1/admindashboard">📊 Bảng điều khiển</a>
        <a href="/DOANBe1/adminproduct">📦 Quản lý sản phẩm</a>
        <a href="/DOANBe1/admincategory">📂 Quản lý danh mục</a>
        <a href="/DOANBe1/adminbanner">🖼️ Quản lý Banner</a>
        <a href="/DOANBe1/adminservice">🛠️ Quản lý gói dịch vụ</a>
        <a href="/DOANBe1/adminorder">🧾 Quản lý đơn hàng</a>
        <a href="/DOANBe1/adminserial" class="active">🔢 Quản lý số Seri</a>
        <a href="/DOANBe1/adminuser">👥 Quản lý người dùng</a>
        <a href="/DOANBe1/auth/logout" style="color: #ff7675;">🚪 Đăng xuất</a>
    </div>

    <div class="main-content">
        <a href="/DOANBe1/adminserial" class="btn-back">← Quay lại danh sách số Seri</a>

        <div class="form-card">
            <h2 style="margin-top: 0; border-bottom: 2px solid #f1f2f6; padding-bottom: 12px;">
                Cập nhật số Seri #<?= $serial['id'] ?? '' ?>
            </h2>

            <?php if (!empty($error)): ?>
                <div class="alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form action="/DOANBe1/adminserial/edit/<?= $serial['id'] ?? '' ?>" method="POST">
                <div class="form-group">
                    <label>Dòng thiết bị (*):</label>
                    <select name="product_id" required>
                        <?php if (!empty($products)): ?>
                            <?php foreach ($products as $p): ?>
                                <option value="<?= $p['id'] ?>" <?= ((int)($serial['product_id'] ?? 0) === (int)$p['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($p['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Mã số Seri (*):</label>
                    <input type="text" name="serial_number" value="<?= htmlspecialchars($serial['serial_number'] ?? '') ?>" required style="text-transform: uppercase;">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Trạng thái thiết bị:</label>
                        <select name="status">
                            <option value="in_stock" <?= ($serial['status'] ?? '') === 'in_stock' ? 'selected' : '' ?>>Sẵn sàng trong kho</option>
                            <option value="rented" <?= ($serial['status'] ?? '') === 'rented' ? 'selected' : '' ?>>Đang cho thuê</option>
                            <option value="sold" <?= ($serial['status'] ?? '') === 'sold' ? 'selected' : '' ?>>Đã bán cho khách</option>
                            <option value="maintenance" <?= ($serial['status'] ?? '') === 'maintenance' ? 'selected' : '' ?>>Đang bảo trì</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Gắn với Mã đơn hàng #ID (Nếu đang thuê/bán):</label>
                        <input type="number" name="order_id" value="<?= htmlspecialchars($serial['order_id'] ?? '') ?>" placeholder="Bỏ trống nếu nằm trong kho">
                    </div>
                </div>

                <div class="form-group">
                    <label>Ghi chú kỹ thuật / Tình trạng ngoại quan:</label>
                    <textarea name="notes" rows="3"><?= htmlspecialchars($serial['notes'] ?? '') ?></textarea>
                </div>

                <button type="submit" class="btn-submit">Lưu cập nhật Seri</button>
            </form>
        </div>
    </div>
</body>
</html>