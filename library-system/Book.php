<?php
// كلاس الكتاب

require_once 'database.php';

class Book {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    

    // دالة انشاء كتاب جديد
    public function create() {
        if (isset($_POST['add_book'])) {
            $title =$_POST['title'];
            $author_id = $_POST['author_id'];
            $category_id =$_POST['category_id'];
            $publish_year = $_POST['publish_year'];
            $image_name =$_FILES['myFile']['name'];
            $tmpname =$_FILES['myFile']['tmp_name'];

        

            // مسار حفظ الصورة في مجلد uplouds
            $image="uploads/" .$image_name;

            
           move_uploaded_file($tmpname,$image);
         
        

            // البارامترات التي سترسل عند استعاء دالة الانشاء من كلاس database
            $table = 'books';
            $data = [
                'title' => $title,
                'author_id' => $author_id,
                'category_id' => $category_id,
                'publish_year' => $publish_year,
                'image' => $image,
            
               
            ];
            
            // استدعاء دالة الإدخال من كلاس Database
            $result = $this->db->insert($table, $data);
            
            if ($result==true) {
                header('Location: index.php');
                exit; 
                
            } else {
                echo "خطأ في الإضافة";
            }
        }
    }


    //  books انشاء دالة لاستدعاء البيانات في الجدول
    public function getAll(){
        $table = 'books';
        
        // استدعاء دالة الاستعلام عن جميع البيانات من database
        return $this->db->selectAll($table);
    }


  
    // دالة من اجل عرض بيانات الكتاب في جدول العرض
    public function tableBook(){
  
        //    نجيب إعدادات الترتيب من الرابط
    $sortBy = $_GET['sort_by'] ?? 'publish_year';
    $order = $_GET['order'] ?? 'DESC';
    
    
    $books = $this->getBooksSorted($sortBy, $order);  
        echo'
      
    <style>
            .book-table {
                width: 100%;
                border-collapse: collapse;
                margin: 20px 0;
                font-family: Arial, sans-serif;
            }
            .book-table th {
                background: #2c3e50;
                color: white;
                padding: 12px;
                text-align: right;
                border: 1px solid #34495e;
            }
            .book-table td {
                padding: 10px;
                border: 1px solid #ddd;
                text-align: right;
            }
            .book-table tr:nth-child(even) {
                background: #f8f9fa;
            }
            .book-table tr:hover {
                background: #e8f4f8;
            }
            .book-table a {
                display: inline-block;
                padding: 5px 10px;
                margin: 0 2px;
                text-decoration: none;
                border-radius: 3px;
                font-size: 14px;
            }
            .book-table .update-btn {
                background: #3498db;
                color: white;
            }
            .book-table .delete-btn {
                background: #e74c3c;
                color: white;
            }
            .book-table a:hover {
                opacity: 0.8;
            }
        </style>
     
        <table class="book-table">
        <thead>
        <tr>
            <th> title</th>
            <th>author_id</th>
            <th>category_id</th>
            <th>publish_year</th>
            <th>image</th>
            <th>actions</th>
           
         
         
        </tr>
    </thead>
';

    foreach($books as $book){
        $img_display='<img src="./' .$book['image'] . '">';
        echo "
        <tr>
                <td>{$book['title']}</td>
                <td>{$book['author_id']}</td>
                <td>{$book['category_id']}</td>
                <td>{$book['publish_year']}</td>
                <td>{$img_display}</td>
                <td>
                <a class='update-btn' href='update_book.php?id={$book['id']}'>update</a>
                <a class='delete-btn' href='delete_book.php?id={$book['id']}'>delete</a>
                </td> 

            </tr>
            
        ";
    }

    echo '</tbody></table>';
}


//    انشاء دالة التعديل على بيانات الكتاب
   public function update($id){
    if(isset($_POST['update'])){
        $title =$_POST['title'];
        $author_id = $_POST['author_id'];
        $category_id =$_POST['category_id'];
        $publish_year = $_POST['publish_year'];
    
        // جلب البيانات المراد تعديلها
        $q="SELECT * FROM books WHERE id=?";
        $pdo = $this->db->pdo->prepare($q);
        $pdo->execute([$id]);
        $books = $pdo->fetch(PDO::FETCH_ASSOC);
        $old_image=$books['image'];

        if(!empty($_FILES['myFile']['name'])){
            $image_name =$_FILES['myFile']['name'];
            $tmpname =$_FILES['myFile']['tmp_name'];
    
            $newimage="uploads/" .$image_name;
            // عند تبديل الصورة يحذف القديمة
           if(!empty($old_image) && file_exists($old_image)){
            unlink($old_image);
        }
       //    حفظ الصورة الجديدة
       if(move_uploaded_file($tmpname,$newimage)){
        $image=$newimage;
       }
    }
    else{
        $image=$old_image;
       }

        // البارامترات المرسلة الى دالة التعديل في database
        $table = 'books';
        $condition='id=?';
        $data = [
            'title' => $title,
            'author_id' => $author_id,
            'category_id' => $category_id,
            'publish_year' => $publish_year,
            'image' => $image 
        ];
        $conditionParams=[$id];
        // استدعاء دالة التعديل من database
        $result=$this->db->update( $table,$data,$condition,$conditionParams );

        if($result){
             header('Location: index.php');
             return $result;
                exit; 
        }
        else{
            echo'fail';
        }

    }

   }


//    دالة انشاء فورم من اجل التعديل
   public function tableUpdate($id){

// استعلام عن اجل ملىء فورم التعديل بالبيانات القديمة
    $q = "SELECT * FROM books WHERE id = ?";
        $pdo = $this->db->pdo->prepare($q);
        $pdo->execute([$id]);
        $books = $pdo->fetch(PDO::FETCH_ASSOC);
        $img_display='<img src="' .$books['image'] . '">';

echo'


<form method="POST" enctype="multipart/form-data" >
   <div>
    <input type="text" name="title"  value="'.  $books['title'] .'">
    <label for="title"> title</label>
    </div>
    <div>
     <input type="text" name="author_id" value="'.  $books['author_id'] .'">
      <label for="author_id"> author id</label>
      </div>
   <div>
    <input type="text" name="category_id"  value="'.  $books['category_id'] .'">
    <label for="category_id">  name</label>
    </div>
    <div>
     <input type="text" name="publish_year" value="'.  $books['publish_year'] .'">
      <label for="publish_year"> publish year</label>
      </div>

   <div>
    <input type="file" name="myFile" >
    <label for="myFile">  image</label>
    </div>

    <div>
     <button type="submit" name="update"> save</button>
     </div>
</form>';

   }


// انشاء دالة الحذف 
public function delete($id){
    $sql = "SELECT image FROM books WHERE id = ?";
    $stmt = $this->db->pdo->prepare($sql);
    $stmt->execute([$id]);
    $book = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // نحذف الصورة من مجلد uploads إذا كانت موجودة
    if($book && !empty($book['image']) && file_exists($book['image'])) {
        unlink($book['image']);
    }
$table = 'books';
$condition='id=?';
$params=[$id];
$result=$this->db->delete( $condition,$table,$params );

if($result){
    header('Location:index.php');
    exit;
}
else{
    echo"fail in delete";
}


}


// دالة البحث عن كتاب
public function searchByTitle($keyword){
$q = "SELECT * FROM books WHERE title LIKE ?";
$result = $this->db->pdo->prepare($q);
    $searchkey="%" . $keyword . "%";
    $result->execute([ $searchkey]);
    $books = $result->fetchAll(PDO::FETCH_ASSOC);

        echo'
        <style>
                .author-table {
                    width: 100%;
                    border-collapse: collapse;
                    margin: 20px 0;
                    font-family: Arial, sans-serif;
                }
                .author-table th {
                    background: #2c3e50;
                    color: white;
                    padding: 12px;
                    text-align: right;
                    border: 1px solid #34495e;
                }
                .author-table td {
                    padding: 10px;
                    border: 1px solid #ddd;
                    text-align: right;
                }
                .author-table tr:nth-child(even) {
                    background: #f8f9fa;
                }
                .author-table tr:hover {
                    background: #e8f4f8;
                }
                .author-table a {
                    display: inline-block;
                    padding: 5px 10px;
                    margin: 0 2px;
                    text-decoration: none;
                    border-radius: 3px;
                    font-size: 14px;
                }
                .author-table .update-btn {
                    background: #3498db;
                    color: white;
                }
                .author-table .delete-btn {
                    background: #e74c3c;
                    color: white;
                }
                .author-table a:hover {
                    opacity: 0.8;
                }
            </style>
         
            <table class="author-table">
            <thead>
            <tr>
                <th> title</th>
                <th>author_id</th>
                <th>category_id</th>
                <th>publish_year</th>
                <th>image</th>
                <th>actions</th> 
            </tr>
        </thead>';
        foreach($books as $book){
            $img_display='<img src="' .$book['image'] . '">';
            echo "
            <tr>
                    <td>{$book['title']}</td>
                    <td>{$book['author_id']}</td>
                    <td>{$book['category_id']}</td>
                    <td>{$book['publish_year']}</td>
                    <td>{$img_display}</td>
                    <td>
                    <a class='update-btn' href='update_book.php?id={$book['id']}'>update</a>
                    <a class='delete-btn' href='delete_book.php?id={$book['id']}'>delete</a>
                    </td>
                    
    
                </tr>
            ";
    
    
        }
}


// دالة الفلترة
public function filterBooks($authorId = null, $categoryId = null, $year = null){
   $q=' SELECT  b.id, b.title, b.publish_year, b.image, a.first_name, a.last_name,  c.name as category_name
FROM books b
LEFT JOIN authors a ON b.author_id = a.id
LEFT JOIN categories c ON b.category_id = c.id 
WHERE 1=1 ';

$params = [];
if (!empty($authorId)) {
  $q .= " AND b.author_id = :author_id";
  $params[':author_id'] = $authorId;
}
if (!empty($categoryId)) {
    $q .= " AND b.category_id = :category_id";
    $params[':category_id'] = $categoryId;
}
if (!empty($year)) {
      $q .= " AND b.publish_year = :publish_year";
      $params[':publish_year'] = $year;
}
$pd = $this->db->pdo->prepare($q);
foreach($params as $key => $value) {
    $pd->bindValue($key, $value);
}
$pd->execute();
return $pd->fetchAll(PDO::FETCH_ASSOC);



}


// دالة ترتيب الكتب
public function getBooksSorted($sortBy = 'publish_year', $order = 'DESC') {
    // التأكد من القيم المسموح بها
    $allowedSort = ['title', 'publish_year'];
    $allowedOrder = ['ASC', 'DESC'];
    
    $sortBy = in_array($sortBy, $allowedSort) ? $sortBy : 'publish_year';
    $order = in_array($order, $allowedOrder) ? $order : 'DESC';
    
    try {
        // بناء الاستعلام مع الترتيب - بنفس نمط selectAll
        $sql = "SELECT * FROM books ORDER BY $sortBy $order";
        $result = $this->db->pdo->prepare($sql);  
        $result->execute();
        return $result->fetchAll(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        echo "فشل في الترتيب: " . $e->getMessage();
        return [];
    }
}



//(الاحصائيات) انشاء دالة من اجل عدد الكتب
public  function getBooksCountByCategory() {

    
    $q = "
        SELECT 
            c.id,
            c.name AS category_name,
            c.description,
            COUNT(b.id) AS books_count
        FROM categories c
        LEFT JOIN books b ON c.id = b.category_id
        GROUP BY c.id, c.name, c.description
        ORDER BY books_count DESC
    ";
    
    try {
        $pd =  $this->db->pdo->prepare($q);
        $pd->execute();
        return $pd->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error getting books count by category: " . $e->getMessage());
        return [];
    }
}




}

// استحدام دالة انشاء كتاب 
$book = new Book();
$book->create();







