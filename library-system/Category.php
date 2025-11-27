<?php
// كلاس الفئات

require_once 'database.php';

class Category {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    

    // انشاء دالة لانشاء فئة
    public function create() {
        if (isset($_POST['add_cate'])) {
            $name =$_POST['name'];
            $description = $_POST['description'];
         
            // البارامترات المرسلة لدالة الادخال في كلاس database
            $table = 'categories';
            $data = [
                'name' => $name,
                'description' => $description,
               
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


    // انشاء دالة الاستعلام عن بيانات الجدول 
    public function getAll(){
        $table = 'categories';
        // استدعاء دالة الاستعلام من كلاس database  
        return $this->db->selectAll($table);
    }


    // انشاء دالة جدول عرض البيانات 
    public function tableCate(){
        // جلب البيانات من دالة getAll
        $categories=$this->getAll();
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
            <th> name</th>
            <th>description</th>
            <th>actions</th>
          
        </tr>
    </thead>';
    foreach($categories as $categorie){
        echo "
        <tr>
                <td>{$categorie['name']}</td>
                <td>{$categorie['description']}</td>
                <td>
                <a class='update-btn'  href='update_category.php?id={$categorie['id']}'>update</a>
                <a class='delete-btn' href='delete_category.php?id={$categorie['id']}'>delete</a>
                </td>
                

            </tr>
        ";
    }
    echo '</tbody></table>';
}


    //   انشاء دالة التعديل 
   public function update($id){
    if(isset($_POST['update'])){
        $name =$_POST['name'];
        $description = $_POST['description'];
    
        // البرامترات المرسلة الى دالة التعديل في كلاس ال database
        $table = 'categories';
        $condition='id=?';
        $data = [
            'name' => $name,
            'description' => $description,
         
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


//    انشاء فورم من اجل تعديل البيانات
   public function tableUpdate($category_id){
   

    $q = "SELECT * FROM categories WHERE id = ?";
        $result = $this->db->pdo->prepare($q);
        $result->execute([$category_id]);
        $category = $result->fetch(PDO::FETCH_ASSOC);

echo'
<form method="POST">
   <div>
    <input type="text" name="name"  value="'.  $category['name'] .'">
    <label for="name">  name</label>
    </div>
    <div>
     <input type="text" name="description" value="'.  $category['description'] .'">
      <label for="description"> description</label>
      </div>
    <div>
     <button type="submit" name="update"> save</button>
</form>';

   }


//    انشاء دالة الحذف لحذف فئة معينة
public function delete($id){
    // البارامترات المرسلة الى دالة الحذف في database
$table = 'categories';
$condition='id=?';
$params=[$id];
// استدعاء دالة الحذف
$result=$this->db->delete( $condition,$table,$params );
if($result){
    header('Location:index.php');
    exit;
}
else{
    echo"fail in delete";
}


}

}


// استخدام دالة انشاء فئة جديدة
$category = new Category();
$category->create();







