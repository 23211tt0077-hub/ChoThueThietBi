<?php
/**
 * @var string $pageTitle
 * @var string $error
 */
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="/DOANBe1/public/images/favicon.avif">
    <title><?= htmlspecialchars($pageTitle ?? 'Thêm Banner mới') ?></title>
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
        .btn-submit { padding: 12px 24px; background: #27ae60; color: white; border: none; border-radius: 5px; font-size: 15px; font-weight: 600; cursor: pointer; }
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
            <h2 style="margin-top: 0; border-bottom: 2px solid #f1f2f6; padding-bottom: 12px;">Thêm Banner mới</h2>

            <?php if (!empty($error)): ?>
                <div class="alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form action="/DOANBe1/adminbanner/create" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Tiêu đề chính Banner (*):</label>
                    <input type="text" name="title" required placeholder="Ví dụ: Khuyến mãi thuê thiết bị sự kiện giảm 20%">
                </div>

                <div class="form-group">
                    <label>Mô tả phụ:</label>
                    <input type="text" name="subtitle" placeholder="Ví dụ: Áp dụng cho đơn hàng đặt trước từ 3 ngày...">
                </div>

                <div class="form-group">
                    <label>Tải ảnh Banner từ máy tính (JPG, PNG, WEBP):</label>
                    <input type="file" name="image_file" accept="image/*">
                </div>

                <div class="form-group">
                    <label>Hoặc dán đường dẫn URL hình ảnh:</label>
                    <input type="text" name="image_url" placeholder="https://example.com/banner.jpg">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Đường dẫn khi bấm vào Banner:</label>
                        <input type="text" name="link_url" value="/DOANBe1/product">
                    </div>

                    <div class="form-group">
                        <label>Thứ tự hiển thị:</label>
                        <input type="number" name="sort_order" value="1" min="0">
                    </div>
                </div>

                <div class="form-group">
                    <label>Trạng thái:</label>
                    <select name="status">
                        <option value="1">Hiển thị trên trang chủ</option>
                        <option value="0">Ẩn tạm thời</option>
                    </select>
                </div>

                <button type="submit" class="btn-submit">Lưu Banner</button>
            </form>
        </div>
    </div>
</body>
</html>