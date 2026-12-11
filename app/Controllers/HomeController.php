<?php
require_once __DIR__ . '/../../core/Controller.php';

class HomeController extends Controller {
    public function index() {
        $productModel = $this->model('ProductModel');
        $bannerModel  = $this->model('BannerModel');

        // Lấy tham số tìm kiếm & lọc trên trang chủ
        $filters = [
            'keyword'     => trim($_GET['keyword'] ?? ''),
            'category_id' => !empty($_GET['category_id']) ? (int)$_GET['category_id'] : null,
            'mode'        => trim($_GET['mode'] ?? '') // '' | 'buy' | 'rent'
        ];

        $perPage       = 12;
        $totalProducts = $productModel->countFilteredProducts($filters);
        $totalPages    = max(1, (int)ceil($totalProducts / $perPage));

        $currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        if ($currentPage < 1) {
            $currentPage = 1;
        } elseif ($currentPage > $totalPages) {
            $currentPage = $totalPages;
        }

        $offset           = ($currentPage - 1) * $perPage;
        $featuredProducts = $productModel->getFilteredProductsPaginated($filters, $perPage, $offset);
        $categories       = $productModel->getAllCategories();
        $banners          = $bannerModel->getActiveBanners();

        $this->view('home/index', [
            'pageTitle'        => 'ChoThueThietBi - Mua bán & Cho thuê thiết bị công nghệ',
            'featuredProducts' => $featuredProducts,
            'categories'       => $categories,
            'banners'          => $banners,
            'filters'          => $filters,
            'currentPage'      => $currentPage,
            'totalPages'       => $totalPages,
            'totalProducts'    => $totalProducts
        ]);
    }
}