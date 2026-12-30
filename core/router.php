<?php
require_once __DIR__ . '/../Config/database.php';
require_once __DIR__ . '/../App/Controller/book-back/bookadd-back.php';
require_once __DIR__ . '/../App/Controller/book-back/bookedit-back.php';

$action = $_GET['action'] ?? '';
$id = (int) ($_GET['id'] ?? 0);
//Book add
if ($action === 'book-add') {
    (new BookAddController(new Book($conn)))->add();
//book edit
} elseif ($action === 'book-edit') {
    (new BookEditController(new Book($conn)))->edit($id);
} else {
    echo 'Không tìm thấy trang';
}
