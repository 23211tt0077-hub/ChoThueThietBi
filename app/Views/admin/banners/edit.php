<?php
/**
 * @var string $pageTitle
 * @var array $banner
 * @var string $error
 */
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="/DOANBe1/public/images/favicon.avif">
    <title><?= htmlspecialchars($pageTitle ?? 'Cập nhật Banner') ?></title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; margin: 0; background: #f4f6f9; color: #2c3e50; }
        .sidebar { width: 230px; background: #1e272e; height: 100vh; position: fixed; color: white; padding-top: 20px; }
        .sidebar h2 { text-align: center; font-size: 18px; color: #3498db; margin-bottom: 25px; }
        .sidebar a { display: block; color: #d2dae2; padding: 13px 20px; text-decoration: none; border-bottom: 1px solid #2f3640; font-size: 14px; }
        .sidebar a:hover, .sidebar a.active { background: #2f3640; color: #3498db; }
        .main-content { margin-left: 230px; padding: 30px; }
        .form-card { max-width: 680px; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { margin-bottom: 18px; }
        label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 14px; }
        input, select { width: 100%; padding: 10px 12px; border: 1px solid #dcdde1; border-radius: 5px; font-size: 14px; }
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
        <a href="/DOANBe1/adminbanner" class="active">🖼️ Quản lý Banner</a>
        <a href="/DOANBe1/adminservice">🛠️ Quản lý gói dịch vụ</a>
        <a href="/DOANBe1/adminorder">🧾 Quản lý đơn hàng</a>
        <a href="/DOANBe1/adminuser">👥 Quản lý người dùng</a>
        <a href="/DOANBe1/auth/logout" style="color: #ff7675;">🚪 Đăng xuất</a>
    </div>

    <div class="main-content">
        <a href="/DOANBe1/adminbanner" class="btn-back">← Quay lại danh sách Banner</a>
        
        <div class="form-card">
            <h2 style="margin-top: 0; border-bottom: 2px solid #f1f2f6; padding-bottom: 12px;">Cập nhật Banner #<?= $banner['id'] ?? '' ?></h2>

            <?php if (!empty($error)): ?>
                <div class="alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form action="/DOANBe1/adminbanner/edit/<?= $banner['id'] ?? '' ?>" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Ảnh hiện tại:</label>
                    <img src="<?= htmlspecialchars($banner['image_url'] ?? '') ?>" alt="Preview" style="width: 100%; max-height: 180px; object-fit: cover; border-radius: 6px; border: 1px solid #ddd;">
                </div>

                <div class="form-group">
                    <label>Tiêu đề chính Banner (*):</label>
                    <input type="text" name="title" value="<?= htmlspecialchars($banner['title'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label>Mô tả phụ:</label>
                    <input type="text" name="subtitle" value="<?= htmlspecialchars($banner['subtitle'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Thay đổi ảnh mới từ máy tính (bỏ trống nếu giữ ảnh cũ):</label>
                    <input type="file" name="image_file" accept="image/*">
                </div>

                <div class="form-group">
                    <label>Hoặc chỉnh sửa đường dẫn URL ảnh:</label>
                    <input type="text" name="image_url" value="<?= htmlspecialchars($banner['image_url'] ?? '') ?>">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Đường dẫn liên kết:</label>
                        <input type="text" name="link_url" value="<?= htmlspecialchars($banner['link_url'] ?? '/DOANBe1/product') ?>">
                    </div>

                    <div class="form-group">
                        <label>Thứ tự hiển thị:</label>
                        <input type="number" name="sort_order" value="<?= (int)($banner['sort_order'] ?? 0) ?>" min="0">
                    </div>
                </div>

                <div class="form-group">
                    <label>Trạng thái:</label>
                    <select name="status">
                        <option value="1" <?= (int)($banner['status'] ?? 1) === 1 ? 'selected' : '' ?>>Hiển thị trên trang chủ</option>
                        <option value="0" <?= (int)($banner['status'] ?? 1) === 0 ? 'selected' : '' ?>>Ẩn tạm thời</option>
                    </select>
                </div>

                <button type="submit" class="btn-submit">Cập nhật Banner</button>
            </form>
        </div>
    </div>
</body>
</html>