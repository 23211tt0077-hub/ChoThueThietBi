<?php
session_start();

// Sử dụng __DIR__ để đảm bảo nạp đúng đường dẫn tuyệt đối
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/App.php';

// Khởi tạo ứng dụng
$app = new App();