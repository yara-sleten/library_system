<?php
// تغديل بيانات المؤلف

require_once 'Author.php';

// جلب ال id عند الضغط على زر التعديل في جدول المؤلف
$author_id = $_GET['id'] ;
$author = new Author();
if (isset($_POST['update'])) {
    // استدعاء دالة التعديل من كلاس author
    $author->update($author_id);
  
}


?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعديل الكاتب</title>
   
</head>
<body>
    <h1>تعديل بيانات الكاتب</h1>
    
    <?php
    // استدعاء فورم التعديل من كلاس ال authpr
    $author->tableUpdate($author_id);
    ?>
    
    <br>
    <a href="index.php">back to home </a>
</body>
</html>