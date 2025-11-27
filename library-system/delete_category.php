<!-- صفحة حذف فئة -->
<?php
require_once 'Category.php';

$id = $_GET['id'] ;

$category = new Category();
// استدعاء دالة الحذف من كلاس category
    $category->delete($id);
    header('Location: index.php');
    exit;
  

?>