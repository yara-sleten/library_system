<?php
// كلاس المؤلف 

require_once 'database.php';

class Author {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    // دالة اضافة مؤلف جديد
    public function create() {
        if (isset($_POST['add'])) {
            $first_name =$_POST['first_name'];
            $last_name = $_POST['last_name'];
            $age = $_POST['age'];
            $date = $_POST['date'];
            
            // البارامتلرات التي سنرسلها الى دالة الاضافة في database
            $table = 'authors';
            $data = [
                'first_name' => $first_name,
                'last_name' => $last_name,
                'age' => $age,
                'join_date' => $date
            ];
            
            // استدعاء دالة الاضافة من كلاس Database
            $result = $this->db->insert($table, $data);
            if ($result==true) {
                header('Location: index.php');
                exit; 
                
            } else {
                echo "خطأ في الإضافة";
            }
        }
    }


    // دالة عرض المؤلفين
    public function getAll(){
        $table = 'authors';

        // استدعاء دالة العرض من database
        return $this->db->selectAll($table);
    }


    // دالة لانشاء جدول من اجل عرض القيم الناتجة عن دالة عرض المؤلفين ضمن جدول
    public function tableAuthor(){
        $authors=$this->getAll();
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
                <th>first name</th>
                <th>last name</th>
                <th>age</th>
                <th>join date</th>
                <th>actions</th>
            </tr>
        </thead>
        <tbody>';
        
        foreach($authors as $author){
            echo "
            <tr>
                <td>{$author['first_name']}</td>
                <td>{$author['last_name']}</td>
                <td>{$author['age']}</td>
                <td>{$author['join_date']}</td>
                <td>
                    <a class='update-btn' href='update_author.php?id={$author['id']}'>update</a>
                    <a class='delete-btn' href='delete_author.php?id={$author['id']}'>delete</a>
                </td>
            </tr>";
        }
        
        echo '</tbody></table>';
    }


    
     // دالة التعديل من اجل تعديل بيانات المؤلف
     public function update($id){
        if(isset($_POST['update'])){
        $first_name =$_POST['first_name'];
        $last_name = $_POST['last_name'];
        $age = $_POST['age'];
        $date = $_POST['date'];
       

        $table = 'authors';
        $condition='id=?';
        $data = [
            'first_name' => $first_name,
            'last_name' => $last_name,
            'age' => $age,
            'join_date' => $date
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



     //    دالة انشاء فورم يجلب البيانات المراد تعديلها
     public function tableUpdate($author_id){
        // استدعاء بيانات المؤلف المراد تعديل بياناته
     $q = "SELECT * FROM authors WHERE id = ?";
        $pd = $this->db->pdo->prepare($q);
        $pd->execute([$author_id]);
        $author = $pd->fetch(PDO::FETCH_ASSOC);

echo'
<form method="POST">
   <div>
    <input type="text" name="first_name"  value="'.  $author['first_name'] .'">
    <label for="first_name"> first name</label>
    </div>
    <div>
     <input type="text" name="last_name" value="'.  $author['last_name'] .'">
      <label for="last_name"> last name</label>
      </div>
    <div>
     <input type="text" name="age" value="'.  $author['age'] .'">
      <label for="age"> age</label>
      </div>
    <div>
     <input type="date" name="date" value="'.  $author['join_date'] .'">
      <label for="date"> date</label>
      </div>
     <button type="submit" name="update"> save</button>
</form>';

   }


     // انشاء دالة لحذف مؤلف
     public function delete($id){
        $table = 'authors';
        $condition='id=?';
        $params=[$id];

        // استدعاء دالة الحذف من database 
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






$author = new Author();
$author->create();







