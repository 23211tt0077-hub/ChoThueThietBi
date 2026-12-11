<?php
/**
 * @var string $pageTitle
 * @var array $categories
 * @var string $error
 */
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="/DOANBe1/public/images/favicon.avif">
    <title><?= htmlspecialchars($pageTitle ?? 'Thêm thiết bị mới') ?></title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; margin: 0; background: #f4f6f9; color: #2c3e50; }
        .sidebar { width: 230px; background: #1e272e; height: 100vh; position: fixed; color: white; padding-top: 20px; overflow-y: auto; }
        .sidebar h2 { text-align: center; font-size: 18px; color: #3498db; margin-bottom: 25px; letter-spacing: 1px; }
        .sidebar a { display: block; color: #d2dae2; padding: 12px 20px; text-decoration: none; border-bottom: 1px solid #2f3640; font-size: 14px; }
        .sidebar a:hover, .sidebar a.active { background: #2f3640; color: #3498db; border-left: 4px solid #3498db; }
        
        .main-content { margin-left: 230px; padding: 30px; }
        .form-card { max-width: 760px; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { margin-bottom: 18px; }
        label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 14px; }
        input, select, textarea { width: 100%; padding: 10px 12px; border: 1px solid #dcdde1; border-radius: 5px; font-size: 14px; font-family: inherit; }
        input:focus, select:focus, textarea:focus { outline: none; border-color: #3498db; }

        .image-upload-box {
            display: flex;
            gap: 18px;
            align-items: center;
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
            padding: 15px;
            border-radius: 8px;
        }
        .preview-frame {
            width: 130px;
            height: 100px;
            border-radius: 6px;
            border: 1px solid #dcdde1;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
            color: #7f8c8d;
            font-size: 12px;
            font-weight: 600;
        }
        .preview-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: none;
        }
        
        .btn-submit { padding: 12px 24px; background: #27ae60; color: white; border: none; border-radius: 5px; font-size: 15px; font-weight: 600; cursor: pointer; }
        .btn-submit:hover { background: #219150; }
        .btn-back { display: inline-block; margin-bottom: 18px; color: #2980b9; text-decoration: none; font-weight: 600; }
        .alert-error { background: #fdecea; color: #c0392b; padding: 12px; border-radius: 5px; margin-bottom: 15px; border-left: 4px solid #c0392b; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>ADMIN</h2>
        <a href="/DOANBe1/admindashboard">📊 Bảng điều khiển</a>
        <a href="/DOANBe1/adminproduct" class="active">📦 Quản lý sản phẩm</a>
        <a href="/DOANBe1/admincategory">📂 Quản lý danh mục</a>
        <a href="/DOANBe1/adminbanner">🖼️ Quản lý Banner</a>
        <a href="/DOANBe1/adminservice">🛠️ Quản lý gói dịch vụ</a>
        <a href="/DOANBe1/adminorder">🧾 Quản lý đơn hàng</a>
        <a href="/DOANBe1/adminserial">🔢 Quản lý số Seri</a>
        <a href="/DOANBe1/adminreview">⭐ Quản lý đánh giá</a>
        <a href="/DOANBe1/adminsupport">💬 Hỗ trợ khách hàng</a>
        <a href="/DOANBe1/adminvoucher">🎟️ Voucher & Bản tin</a>
        <a href="/DOANBe1/adminuser">👥 Quản lý người dùng</a>
        <a href="/DOANBe1/product" target="_blank">🌐 Xem trang web</a>
        <a href="/DOANBe1/auth/logout" style="color: #ff7675;">🚪 Đăng xuất</a>
    </div>

    <div class="main-content">
        <a href="/DOANBe1/adminproduct" class="btn-back">← Quay lại danh sách thiết bị</a>
        
        <div class="form-card">
            <h2 style="margin-top: 0; border-bottom: 2px solid #f1f2f6; padding-bottom: 12px;">Thêm thiết bị mới</h2>

            <?php if (!empty($error)): ?>
                <div class="alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form action="/DOANBe1/adminproduct/create" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Tên thiết bị / Sản phẩm (*):</label>
                    <input type="text" name="name" required placeholder="Ví dụ: Máy chiếu Sony VPL-DX241">
                </div>

                <!-- Khu vực tải hình ảnh sản phẩm -->
                <div class="form-group">
                    <label>Hình ảnh thiết bị:</label>
                    <div class="image-upload-box">
                        <div class="preview-frame">
                            <img id="imgPreview" alt="Xem trước ảnh">
                            <span id="noImgText">No Image</span>
                        </div>
                        <div style="flex: 1;">
                            <input type="file" name="image_file" id="imageFileInput" accept="image/*" style="background: #fff; padding: 7px;">
                            <small style="display: block; color: #64748b; margin: 6px 0 8px;">Chấp nhận JPG, PNG, WEBP, GIF, SVG (tối đa 5MB).</small>
                            <input type="url" name="image_url" id="imageUrlInput" placeholder="Hoặc dán đường dẫn URL ảnh trực tiếp (https://...)">
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Danh mục:</label>
                        <select name="category_id">
                            <option value="">-- Chọn danh mục --</option>
                            <?php if (!empty($categories)): ?>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Số lượng tồn kho (*):</label>
                        <input type="number" name="stock" value="10" min="0" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Giá bán hẳn (VNĐ) (*):</label>
                        <input type="number" name="price_sale" min="0" step="1000" required placeholder="Ví dụ: 12500000">
                    </div>

                    <div class="form-group">
                        <label>Giá cho thuê 1 tháng (VNĐ) (*):</label>
                        <input type="number" name="price_rent_1_month" min="0" step="1000" required placeholder="Ví dụ: 1500000">
                    </div>
                </div>

                <div class="form-group">
                    <label>Trạng thái hiển thị:</label>
                    <select name="status">
                        <option value="available">Hiển thị trên cửa hàng</option>
                        <option value="hidden">Ẩn tạm thời</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Thông số kỹ thuật & Mô tả chi tiết:</label>
                    <textarea name="specs" rows="5" placeholder="Nhập độ phân giải, công suất, phụ kiện đi kèm, điều kiện bảo hành..."></textarea>
                </div>

                <button type="submit" class="btn-submit">Lưu thiết bị</button>
            </form>
        </div>
    </div>

    <script>
        const fileInput = document.getElementById('imageFileInput');
        const urlInput  = document.getElementById('imageUrlInput');
        const preview   = document.getElementById('imgPreview');
        const noImgText = document.getElementById('noImgText');

        fileInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    noImgText.style.display = 'none';
                };
                reader.readAsDataURL(this.files[0]);
            }
        });

        urlInput.addEventListener('input', function () {
            if (!fileInput.files.length) {
                const val = this.value.trim();
                if (val) {
                    preview.src = val;
                    preview.style.display = 'block';
                    noImgText.style.display = 'none';
                } else {
                    preview.style.display = 'none';
                    noImgText.style.display = 'block';
                }
            }
        });
    </script>
</body>
</html>