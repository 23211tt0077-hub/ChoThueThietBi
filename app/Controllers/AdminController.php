<?php
require_once __DIR__ . '/../Helpers/Auth.php';

class AdminController extends Controller {
    
    public function __construct() {
        // Tự động kiểm tra quyền Admin/Staff cho toàn bộ route admin
        Auth::requireAdmin();
    }

    // Trang Dashboard Admin: /admin/dashboard
    public function dashboard() {
        $currentUser = Auth::user();
        $this->view('admin/dashboard', [
            'user' => $currentUser
        ]);
    }
}