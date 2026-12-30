<?php
require_once __DIR__ . '/../../Models/bookmanagement.php';
class BookAddController
{
    public function __construct(private Book $model) {}

    public function add(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            require __DIR__ . '/../../Views/books/bookadd.php';
            return;
        }

        foreach (['BookName', 'Author', 'CategoryID', 'TotalQuantity', 'ISBN', 'Publisher', 'PublicationYear'] as $f) {
            if (trim($_POST[$f] ?? '') === '') {
                exit("Thiếu dữ liệu: $f");
            }
        }
        $image = null;
        if (!empty($_FILES['img']['name'])) {
            $ext = strtolower(pathinfo($_FILES['img']['name'], PATHINFO_EXTENSION));
            if ($_FILES['img']['error'] !== UPLOAD_ERR_OK
                || !in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])
                || !getimagesize($_FILES['img']['tmp_name'])) {
                exit('Ảnh không hợp lệ hoặc quá lớn');
            }
            $name = uniqid('book_') . ".$ext";
            if (!move_uploaded_file($_FILES['img']['tmp_name'], __DIR__ . "/../../images/$name")) {
                exit('Không lưu được ảnh');
            }
            $image = "images/$name";
        }
        $this->model->insert([
            trim($_POST['BookName']),
            trim($_POST['Author']), 
            $_POST['CategoryID'],
            $_POST['TotalQuantity'],
            trim($_POST['ISBN']),
            $image,
            trim($_POST['Publisher']),
            $_POST['PublicationYear'],
        ]);

        header('Location: router.php?action=book-add&success=1');
        exit;
    }
}