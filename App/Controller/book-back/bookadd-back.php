<?php
require_once __DIR__ . '/../../Models/bookmanagement.php';
class BookAddController
{
    public function __construct(private Book $model) {}

    public function add(): void
    {
        // Để mysqli ném exception trên mọi phiên bản PHP
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $error = $this->save();
            if ($error === '') {
                header('Location: router.php?action=book-add&success=1');
                exit;
            }
        }

        try {
            $categories = $this->model->categories();
        } catch (mysqli_sql_exception $e) {
            error_log('Load categories: ' . $e->getMessage());
            $categories = [];
            $error = 'Không tải được danh sách thể loại. Kiểm tra database.';
        }
        require __DIR__ . '/../../Views/books/bookadd.php';
    }

    // Trả về '' nếu lưu thành công, ngược lại trả về thông báo lỗi
    private function save(): string
    {
        if (empty($_POST)) {
            return 'Dữ liệu gửi lên quá lớn. Hãy chọn ảnh nhỏ hơn.';
        }
        foreach (['BookName', 'Author', 'CategoryID', 'TotalQuantity', 'ISBN'] as $f) {
            if (trim($_POST[$f] ?? '') === '') {
                return "Thiếu dữ liệu: $f";
            }
        }

        $image = null;
        $path = null;
        $uploadError = $_FILES['img']['error'] ?? UPLOAD_ERR_NO_FILE;
        if ($uploadError !== UPLOAD_ERR_NO_FILE) {
            $ext = strtolower(pathinfo($_FILES['img']['name'], PATHINFO_EXTENSION));
            if ($uploadError !== UPLOAD_ERR_OK
                || !in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)
                || !getimagesize($_FILES['img']['tmp_name'])) {
                return 'Ảnh không hợp lệ hoặc quá lớn';
            }
            $dir = __DIR__ . '/../../images';
            if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
                return 'Không tạo được thư mục ảnh';
            }
            $name = uniqid('book_') . ".$ext";
            $path = "$dir/$name";
            if (!move_uploaded_file($_FILES['img']['tmp_name'], $path)) {
                return 'Không lưu được ảnh';
            }
            $image = "images/$name";
        }

        try {
            $this->model->insert([
                trim($_POST['BookName']),
                trim($_POST['Author']),
                $_POST['CategoryID'],
                $_POST['TotalQuantity'],
                trim($_POST['ISBN']),
                $image,
                trim($_POST['Publisher'] ?? '') ?: null,
                ($_POST['PublicationYear'] ?? '') ?: null,
            ]);
        } catch (mysqli_sql_exception $e) {
            error_log('Add book: ' . $e->getMessage());
            if ($path !== null) {
                unlink($path); // không để lại ảnh thừa
            }
            return 'Không lưu được sách. Chi tiết nằm trong log lỗi của PHP.';
        }
        return '';
    }
}
