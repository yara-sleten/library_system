<?php
// صفحة تعديل بيانات الكتاب
require_once 'Book.php';

$id = $_GET['id'] ;

// استدعاء دالة التعديل
$book = new Book();
if (isset($_POST['update'])) {
    $book->update($id);
  
}


?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8"> 
</head>
<body>
    <h1>تعديل  </h1>
    
    <!-- استدعاء جدول التعديل من كلاس book -->
    <?php
    $book->tableUpdate($id);
    ?>
    
    <br>
    <a href="index.php">العودة للقائمة</a>
</body>
</htm