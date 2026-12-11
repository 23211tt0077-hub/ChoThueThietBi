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
    <title><?= htmlspecialchars($pageTitle ?? 'Thêm gói dịch vụ') ?></title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; margin: 0; background: #f4f6f9; color: #2c3e50; }
        .sidebar { width: 230px; background: #1e272e; height: 100vh; position: fixed; color: white; padding-top: 20px; }
        .sidebar h2 { text-align: center; font-size: 18px; color: #3498db; margin-bottom: 25px; }
        .sidebar a { display: block; color: #d2dae2; padding: 13px 20px; text-decoration: none; border-bottom: 1px solid #2f3640; font-size: 14px; }
        .sidebar a:hover, .sidebar a.active { background: #2f3640; color: #3498db; }
        .main-content { margin-left: 230px; padding: 30px; }
        .form-card { max-width: 720px; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { margin-bottom: 18px; }
        label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 14px; }
        input, select, textarea { width: 100%; padding: 10px 12px; border: 1px solid #dcdde1; border-radius: 5px; font-size: 14px; font-family: inherit; }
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
        <a href="/DOANBe1/adminbanner">🖼️ Quản lý Banner</a>
        <a href="/DOANBe1/adminservice" class="active">🛠️ Quản lý gói dịch vụ</a>
        <a href="/DOANBe1/adminorder">🧾 Quản lý đơn hàng</a>
        <a href="/DOANBe1/adminuser">👥 Quản lý người dùng</a>
        <a href="/DOANBe1/auth/logout" style="color: #ff7675;">🚪 Đăng xuất</a>
    </div>

    <div class="main-content">
        <a href="/DOANBe1/adminservice" class="btn-back">← Quay lại danh sách gói dịch vụ</a>
        
        <div class="form-card">
            <h2 style="margin-top: 0; border-bottom: 2px solid #f1f2f6; padding-bottom: 12px;">Thêm gói dịch vụ mới</h2>

            <?php if (!empty($error)): ?>
                <div class="alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form action="/DOANBe1/adminservice/create" method="POST">
                <div class="form-group">
                    <label>Tên gói dịch vụ (*):</label>
                    <input type="text" name="name" required placeholder="Ví dụ: Gói Âm Thanh Sân Khấu Ngoài Trời">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Giá trọn gói (VNĐ) (*):</label>
                        <input type="number" name="price" min="0" step="1000" required placeholder="Ví dụ: 5000000">
                    </div>

                    <div class="form-group">
                        <label>Đơn vị tính thời gian:</label>
                        <select name="duration_unit">
                            <option value="ngày">Theo ngày (/ ngày)</option>
                            <option value="sự kiện">Theo sự kiện (/ sự kiện)</option>
                            <option value="tháng">Theo tháng (/ tháng)</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Mô tả ngắn đối tượng sử dụng:</label>
                    <input type="text" name="description" placeholder="Ví dụ: Phù hợp sự kiện ngoài trời 200 - 500 khách...">
                </div>

                <div class="form-group">
                    <label>Danh sách thiết bị & nhân sự bao gồm (Mỗi mục 1 dòng):</label>
                    <textarea name="included_items" rows="5" placeholder="04 Loa Array công suất lớn&#10;02 Micro không dây UHF&#10;01 Kỹ thuật viên trực vận hành"></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Trạng thái:</label>
                        <select name="status">
                            <option value="1">Đang cung cấp</option>
                            <option value="0">Tạm ngưng</option>
                        </select>
                    </div>

                    <div class="form-group" style="display: flex; align-items: center; padding-top: 25px;">
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                            <input type="checkbox" name="is_popular" value="1" style="width: auto;">
                            Đánh dấu là Gói Nổi Bật / Khuyên Dùng
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn-submit">Lưu gói dịch vụ</button>
            </form>
        </div>
    </div>
</body>
</html>