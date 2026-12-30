<?php
require_once __DIR__ . '/../../Models/bookmanagement.php';
// Edit book
class BookEditController
{
    public function __construct(private Book $model) {}

    public function edit(int $id): void
    {
        $book = $this->model->find($id);
        if (!$book) {
            exit('Không tìm thấy sách');
        }

        // Mở trang: đổ dữ liệu vào form
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $categories = $this->model->categories();
            require __DIR__ . '/../../Views/books/bookedit.php';
            return;
        }

        // Bấm Save Changes: kiểm tra rồi cập nhật
        foreach (['BookName', 'Author', 'CategoryID', 'TotalQuantity', 'ISBN'] as $f) {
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
            $image = 'images/' . uniqid('book_') . ".$ext";
            if (!move_uploaded_file($_FILES['img']['tmp_name'], __DIR__ . "/../../$image")) {
                exit('Không lưu được ảnh');
            }
        }

        $this->model->update([
            trim($_POST['BookName']),
            trim($_POST['Author']),
            $_POST['CategoryID'],
            $_POST['TotalQuantity'],
            trim($_POST['ISBN']),
            $image,
            trim($_POST['Publisher'] ?? '') ?: null,
            ($_POST['PublicationYear'] ?? '') ?: null,
            $id
        ]);

        header("Location: router.php?action=book-edit&id=$id&success=1");
        exit;
    }
}
