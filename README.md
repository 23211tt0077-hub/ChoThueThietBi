# ChoThueThietBi - Hệ Thống Bán & Cho Thuê Thiết Bị Công Nghệ

Ứng dụng web xây dựng theo mô hình **PHP MVC thuần**, hỗ trợ khách hàng vừa **mua sở hữu** vừa **thuê thiết bị công nghệ theo tháng** trên cùng một hệ thống, tích hợp giỏ hàng linh hoạt, mã ưu đãi, đánh giá sản phẩm và hệ thống thông báo trực quan.

---

## Công nghệ sử dụng

- **Backend:** PHP 8.x (Kiến trúc MVC tự xây dựng, PDO Prepared Statements)
- **Database:** MySQL / MariaDB
- **Frontend:** HTML5, CSS3, Vanilla JavaScript (Fetch API / AJAX)
- **Web Server:** Apache (XAMPP / Laragon hỗ trợ `mod_rewrite` qua `.htaccess`)

---

## Tính năng chính

### 1. Duyệt & Tìm kiếm thiết bị (`/product`)
- Hiển thị danh sách thiết bị kèm đồng thời **giá mua hẳn** và **giá thuê theo tháng**.
- Lọc thiết bị theo danh mục, kiểm tra tình trạng tồn kho và mã kho (`serial_number`).
- Trang chi tiết thiết bị (`/product/detail/{id}`): Hiển thị hình ảnh, thông số kỹ thuật, gợi ý thiết bị liên quan cùng danh mục và danh sách thiết bị đã xem gần đây.

### 2. Giỏ hàng đa hình thức (`/cart`)
- Hỗ trợ thêm vào giỏ hàng nhanh qua **AJAX** (giữ nguyên trang hiện tại, cập nhật badge giỏ hàng trên thanh điều hướng) hoặc **Mua ngay / Thuê ngay** chuyển thẳng đến trang thanh toán (`/checkout`).
- Cho phép chuyển đổi trực tiếp hình thức **Mua hẳn ↔ Thuê thiết bị** ngay trong giỏ hàng (`/cart/changeType`).
- Tự động tính lại đơn giá, thành tiền và đồng bộ điều kiện mã giảm giá ngay khi thay đổi **số lượng** hoặc **thời hạn thuê (1–36 tháng)**.

### 3. Mã ưu đãi & Đặt hàng (`/checkout`)
- Áp dụng, kiểm tra điều kiện và gỡ mã giảm giá trực tiếp tại giỏ hàng (`/cart/applyVoucher`).
- Xử lý đơn hàng kết hợp cả thiết bị mua và thiết bị thuê.

### 4. Tiện ích tương tác người dùng
- **Xác thực tài khoản (`/auth`):** Đăng ký, đăng nhập và phân quyền truy cập phiên làm việc.
- **Thông báo (`/notification`):** Danh sách thông báo phân trang (5 thông báo/trang), phân loại trạng thái mới/đã đọc, đánh dấu đã đọc tất cả và xóa tất cả.
- **Danh sách yêu thích (`/wishlist`):** Lưu và quản lý các thiết bị quan tâm.
- **So sánh thiết bị (`/compare`):** Đối chiếu thông số và mức giá giữa nhiều thiết bị.
- **Đánh giá & Xếp hạng (`/review`):** Chấm điểm từ 1–5 sao và gửi nhận xét thực tế cho từng thiết bị.

---

## Cấu trúc thư mục

```text
DOANBe1/
├── app/
│   ├── Controllers/        # Xử lý điều hướng & logic nghiệp vụ (Product, Cart, Notification, Auth...)
│   ├── Helpers/            # Các lớp hỗ trợ (Auth, Session...)
│   ├── Models/             # Truy vấn dữ liệu PDO với MySQL
│   └── Views/              # Giao diện người dùng (layouts, product, cart, notification...)
├── config/
│   └── Database.php        # Cấu hình kết nối cơ sở dữ liệu MySQL
├── core/
│   └── Controller.php      # Lớp Controller cơ sở nạp Model & View
├── public/
│   └── uploads/            # Thư mục lưu trữ hình ảnh thiết bị tải lên
├── .htaccess               # Cấu hình định tuyến URL thân thiện
└── index.php               # Điểm khởi chạy ứng dụng (Front Controller)
```

---

## Hướng dẫn cài đặt & Chạy dự án

### Bước 1: Tải mã nguồn
Đặt thư mục dự án `DOANBe1` vào thư mục gốc của web server:
- **XAMPP:** `C:\xampp\htdocs\DOANBe1`
- **Laragon:** `C:\laragon\www\DOANBe1`

### Bước 2: Khởi tạo Cơ sở dữ liệu
1. Mở **phpMyAdmin** (`http://localhost/phpmyadmin`).
2. Tạo cơ sở dữ liệu mới (ví dụ: `chothuethietbi_db` hoặc tên database của dự án) với bảng mã `utf8mb4_unicode_ci`.
3. Import file `.sql` của dự án vào cơ sở dữ liệu vừa tạo.

### Bước 3: Cấu hình kết nối Database
Mở file `config/Database.php` và cập nhật thông tin kết nối phù hợp với môi trường local của bạn:

```php
private static $host = 'localhost';
private static $db_name = 'ten_database_cua_ban';
private static $username = 'root';
private static $password = '';
```

### Bước 4: Truy cập ứng dụng
Khởi động **Apache** và **MySQL**, sau đó mở trình duyệt tại địa chỉ:

```text
http://localhost/DOANBe1
```

---

## Ghi chú triển khai

- Đảm bảo module `rewrite_module` (`mod_rewrite`) của Apache đã được bật để các đường dẫn dạng `/DOANBe1/product`, `/DOANBe1/cart`, `/DOANBe1/notification` hoạt động chính xác.
- Cấp quyền ghi cho thư mục `public/uploads/` để chức năng tải ảnh sản phẩm hoạt động ổn định.
