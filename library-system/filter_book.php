<!-- صفحة فلترة الكتب -->
<?php

require_once 'Book.php';

// حصلنا على رقم المؤلف و رقم الفئة و السنة

$authorId=$_GET['authorId'];
$categoryId=$_GET['categoryId'];
$year=$_GET['year'];



// استدعاء دالة الفلترة من كلاس book
$book = new Book();
 $books=$book->filterBooks($authorId,$categoryId,$year);
// عرض نتائج الفلترة 
 foreach($books as $book) {
    echo "title: " . $book['title'] . "<br>";
    echo "author: " . $book['first_name'] . " " . $book['last_name'] . "<br>";
    echo "category: " . $book['category_name'] . "<br>";
    echo "year: " . $book['publish_year'] . "<br><br>";
}

