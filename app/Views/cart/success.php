<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="/DOANBe1/public/images/favicon.avif">
    <title>Đặt hàng thành công</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; padding: 50px; }
        .card { max-width: 500px; margin: auto; padding: 30px; border: 1px solid #28a745; border-radius: 8px; }
        .btn { display: inline-block; margin-top: 20px; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="card">
        <h1 style="color: #28a745;">🎉 Đặt hàng thành công!</h1>
        <p>Cảm ơn bạn đã lựa chọn dịch vụ của.</p>
        <p>Mã đơn hàng của bạn là: <strong>#<?= htmlspecialchars($orderId ?? '') ?></strong></p>
        <p>Chúng tôi sẽ liên hệ để xác nhận đơn hàng và lịch giao thiết bị trong thời gian sớm nhất.</p>
        <a href="/DOANBe1/product" class="btn">Quay lại trang chủ</a>
    </div>
</body>
</html>