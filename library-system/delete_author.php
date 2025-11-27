<!-- صفحة حذف مؤلف -->
<?php
require_once 'Author.php';
//من زر الحذف في جدول المؤلف id استقبال ال    
$author_id = $_GET['id'] ;
// انشاء كائن من كلاس author
$author = new Author();
// استدعاء دالة الحذف في كلاس author
    $author->delete($author_id);
    header('Location: index.php');
    exit;
  

?>