<?php
/**
 * @var string $pageTitle
 * @var array $category
 * @var string $error
 */
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="/DOANBe1/public/images/favicon.avif">
    <title><?= htmlspecialchars($pageTitle ?? 'Cập nhật danh mục') ?></title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; margin: 0; background: #f4f6f9; color: #2c3e50; }
        .sidebar { width: 230px; background: #1e272e; height: 100vh; position: fixed; color: white; padding-top: 20px; }
        .sidebar h2 { text-align: center; font-size: 18px; color: #3498db; margin-bottom: 25px; }
        .sidebar a { display: block; color: #d2dae2; padding: 13px 20px; text-decoration: none; border-bottom: 1px solid #2f3640; font-size: 14px; }
        .sidebar a:hover, .sidebar a.active { background: #2f3640; color: #3498db; }
        
        .main-content { margin-left: 230px; padding: 30px; }
        .form-card { max-width: 600px; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); }
        .form-group { margin-bottom: 18px; }
        label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 14px; }
        input, select { width: 100%; padding: 10px 12px; border: 1px solid #dcdde1; border-radius: 5px; font-size: 14px; font-family: inherit; }
        input:focus, select:focus { outline: none; border-color: #3498db; }
        
        .btn-submit { padding: 12px 24px; background: #2980b9; color: white; border: none; border-radius: 5px; font-size: 15px; font-weight: 600; cursor: pointer; }
        .btn-submit:hover { background: #1f6391; }
        .btn-back { display: inline-block; margin-bottom: 18px; color: #2980b9; text-decoration: none; font-weight: 600; }
        .alert-error { background: #fdecea; color: #c0392b; padding: 12px; border-radius: 5px; margin-bottom: 15px; border-left: 4px solid #c0392b; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>ADMIN</h2>
        <a href="/DOANBe1/admindashboard">📊 Bảng điều khiển</a>
        <a href="/DOANBe1/adminproduct">📦 Quản lý sản phẩm</a>
        <a href="/DOANBe1/admincategory" class="active">📂 Quản lý danh mục</a>
        <a href="/DOANBe1/adminorder">🧾 Quản lý đơn hàng</a>
        <a href="/DOANBe1/adminuser">👥 Quản lý người dùng</a>
        <a href="/DOANBe1/product" target="_blank">🌐 Xem trang web</a>
        <a href="/DOANBe1/auth/logout" style="color: #ff7675;">🚪 Đăng xuất</a>
    </div>

    <div class="main-content">
        <a href="/DOANBe1/admincategory" class="btn-back">← Quay lại danh sách danh mục</a>
        
        <div class="form-card">
            <h2 style="margin-top: 0; border-bottom: 2px solid #f1f2f6; padding-bottom: 12px;">
                Cập nhật danh mục #<?= $category['id'] ?? '' ?>
            </h2>

            <?php if (!empty($error)): ?>
                <div class="alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form action="/DOANBe1/admincategory/edit/<?= $category['id'] ?? '' ?>" method="POST">
                <div class="form-group">
                    <label>Tên danh mục (*):</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($category['name'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label>Slug hiện tại:</label>
                    <input type="text" value="<?= htmlspecialchars($category['slug'] ?? '') ?>" disabled style="background: #f8f9fa; color: #7f8c8d;">
                </div>

                <div class="form-group">
                    <label>Trạng thái hiển thị:</label>
                    <select name="status">
                        <option value="1" <?= (isset($category['status']) && $category['status'] == 1) ? 'selected' : '' ?>>Hiển thị trên cửa hàng</option>
                        <option value="0" <?= (isset($category['status']) && $category['status'] == 0) ? 'selected' : '' ?>>Ẩn tạm thời</option>
                    </select>
                </div>

                <button type="submit" class="btn-submit">Cập nhật danh mục</button>
            </form>
        </div>
    </div>
</body>
</html>