<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../Helpers/Auth.php';

class AdmindashboardController extends Controller {
    private $dashboardModel;

    public function __construct() {
        Auth::requireAdmin();
        $this->dashboardModel = $this->model('DashboardModel');
    }

    // Trang tổng quan Admin: GET /admindashboard
    public function index() {
        $stats            = $this->dashboardModel->getStats();
        $statusBreakdown  = $this->dashboardModel->getOrderStatusBreakdown();
        $lowStockProducts = $this->dashboardModel->getLowStockProducts(5);
        $recentOrders     = $this->dashboardModel->getRecentOrders(6);

        $this->view('admin/dashboard/index', [
            'pageTitle'        => 'Bảng điều khiển tổng quan',
            'currentUser'      => Auth::user(),
            'stats'            => $stats,
            'statusBreakdown'  => $statusBreakdown,
            'lowStockProducts' => $lowStockProducts,
            'recentOrders'     => $recentOrders
        ]);
    }
}