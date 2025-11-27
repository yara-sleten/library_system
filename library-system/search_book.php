<!-- صفحة البحث -->

<?php

require_once 'Book.php';
// الحصول عاى رقم الكتاب 
$keyword=$_GET['search_keyword'];

$book = new Book();
// استدعاء دالة البحث من كلاس book
$book->searchByTitle($keyword);
