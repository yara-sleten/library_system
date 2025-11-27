<!-- صفحة تعديل بيانات الفئات -->
<?php

require_once 'Category.php';

$Category_id = $_GET['id'] ;

$category = new Category();
if (isset($_POST['update'])) {
    $category->update($Category_id);
  
}


?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعديل الفىة</title>
   
</head>
<body>
    <h1>تعديل  </h1>
    
    <?php
    $category->tableUpdate($Category_id);
    ?>
    
    <br>
    <a href="index.php">العودة للقائمة</a>
</body>
</htm