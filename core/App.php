<?php
// Nạp lớp Controller cha ngay đầu tệp
require_once __DIR__ . '/Controller.php';

class App {
    protected $controller = 'HomeController';
    protected $method = 'index';
    protected $params = [];

    public function __construct() {
        $url = $this->parseUrl();

        // 1. Kiểm tra Controller từ URL
        if (isset($url[0]) && file_exists(__DIR__ . '/../app/Controllers/' . ucfirst($url[0]) . 'Controller.php')) {
            $this->controller = ucfirst($url[0]) . 'Controller';
            unset($url[0]);
        }

        // 2. Nạp tệp Controller con
        $controllerFile = __DIR__ . '/../app/Controllers/' . $this->controller . '.php';
        if (file_exists($controllerFile)) {
            require_once $controllerFile;
        } else {
            die("Lỗi: Không tìm thấy tệp Controller tại: {$controllerFile}");
        }

        // 3. Khởi tạo Controller
        if (class_exists($this->controller)) {
            $this->controller = new $this->controller;
        } else {
            die("Lỗi: Lớp (Class) '{$this->controller}' không tồn tại.");
        }

        // 4. Kiểm tra Method
        if (isset($url[1])) {
            if (method_exists($this->controller, $url[1])) {
                $this->method = $url[1];
                unset($url[1]);
            }
        }

        // 5. Gán tham số
        $this->params = $url ? array_values($url) : [];

        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    private function parseUrl() {
        if (isset($_GET['url'])) {
            return explode('/', filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL));
        }
        return [];
    }
}