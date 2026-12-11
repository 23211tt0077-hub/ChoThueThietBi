<?php
class Controller {
    // Nạp Model
    public function model($model) {
        $modelFile = __DIR__ . '/../app/Models/' . $model . '.php';
        
        if (file_exists($modelFile)) {
            require_once $modelFile;
            if (class_exists($model)) {
                return new $model();
            } else {
                die("Lỗi: Lớp (Class) '{$model}' không tồn tại trong tệp {$modelFile}");
            }
        } else {
            die("Lỗi: Không tìm thấy tệp Model tại đường dẫn: {$modelFile}");
        }
    }

    // Render View và truyền dữ liệu
    public function view($view, $data = []) {
        extract($data);
        $viewFile = __DIR__ . '/../app/Views/' . $view . '.php';
        
        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            die("Lỗi: Giao diện Views/{$view}.php không tồn tại.");
        }
    }
}