<!-- صفحة حذف كتاب -->
<?php
require_once 'Book.php';

$id = $_GET['id'] ;

$book = new Book();
// استدعاء دالة الحذف من كلاس book
    $book->delete($id);
    header('Location: index.php');
    exit;
  

?>