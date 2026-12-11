<?php
$activeMenu = $activeMenu ?? '';
$userRole   = $_SESSION['user']['role'] ?? '';
?>
<style>
    .sidebar {
        width: 230px;
        background: #1e272e;
        height: 100vh;
        position: fixed;
        top: 0;
        left: 0;
        color: white;
        padding-top: 20px;
        overflow-y: auto;
        z-index: 100;
    }
    .sidebar h2 {
        text-align: center;
        font-size: 18px;
        color: #3498db;
        margin-bottom: 25px;
        letter-spacing: 1px;
    }
    .sidebar a {
        display: block;
        color: #d2dae2;
        padding: 13px 20px;
        text-decoration: none;
        border-bottom: 1px solid #2f3640;
        font-size: 14px;
        transition: 0.2s;
    }
    .sidebar a:hover,
    .sidebar a.active {
        background: #2f3640;
        color: #3498db;
        border-left: 4px solid #3498db;
    }
</style>

<div class="sidebar">
    <h2>ChoThueThietBi ADMIN</h2>
    <a href="/DOANBe1/admindashboard" class="<?= $activeMenu === 'dashboard' ? 'active' : '' ?>">📊 Bảng điều khiển</a>
    <a href="/DOANBe1/adminproduct" class="<?= $activeMenu === 'product' ? 'active' : '' ?>">📦 Quản lý sản phẩm</a>
    <a href="/DOANBe1/admincategory" class="<?= $activeMenu === 'category' ? 'active' : '' ?>">📂 Quản lý danh mục</a>
    <a href="/DOANBe1/adminbanner" class="<?= $activeMenu === 'banner' ? 'active' : '' ?>">🖼️ Quản lý Banner</a>
    <a href="/DOANBe1/adminservice" class="<?= $activeMenu === 'service' ? 'active' : '' ?>">🛠️ Quản lý gói dịch vụ</a>
    <a href="/DOANBe1/adminorder" class="<?= $activeMenu === 'order' ? 'active' : '' ?>">🧾 Quản lý đơn hàng</a>
    <a href="/DOANBe1/adminvoucher" class="<?= $activeMenu === 'voucher' ? 'active' : '' ?>">🎟 Voucher</a>
    <a href="/DOANBe1/adminreview" class="<?= $activeMenu === 'review' ? 'active' : '' ?>">⭐ Quản lý đánh giá</a>
    <a href="/DOANBe1/adminsupport" class="<?= $activeMenu === 'support' ? 'active' : '' ?>">💬 Hỗ trợ khách hàng</a>
    <a href="/DOANBe1/adminserial" class="<?= $activeMenu === 'serial' ? 'active' : '' ?>">🔢 Quản lý số Seri</a>
    <?php if ($userRole === 'admin'): ?>
        <a href="/DOANBe1/adminuser" class="<?= $activeMenu === 'user' ? 'active' : '' ?>">👥 Quản lý người dùng</a>
    <?php endif; ?>
    <a href="/DOANBe1/" target="_blank">🌐 Xem trang chủ</a>
    <a href="/DOANBe1/auth/logout" style="color: #ff7675;">🚪 Đăng xuất</a>
</div>