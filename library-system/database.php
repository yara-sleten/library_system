<?php
// كلاس الاتصال مع قاعدة البيانات مع الاستعلامات المطلوبة


class Database{
private $host='localhost';
private $db_name='my_library';
private $user='root';
private $password='';
public   $pdo;


// دالة الاتصال مع قاعدة البيانات(باني لانشاء اتصال في كل استدعاء)
  public function __construct(){
    try{
    $this->pdo =new PDO(
        "mysql:host=". $this->host . ";dbname=" . $this->db_name,
        $this->user,
        $this->password
    );}
catch(BDOExeption $e){
    echo("fail") .$e->getmessage();
}}


// دالة استعلام عن جميع بيانات الجدول
public function selectAll($table){
    try{
    $q1='SELECT * FROM ' .$table ;
    $result= $this->pdo->prepare($q1);
    $result->execute();
    return $result->fetchAll(PDO::FETCH_ASSOC);
    return true;
    }
    catch(BDOExeption){
       echo ("fail") .$e->getmessage();
   }
}


// دالة اضافة قيم لاعمدة الجدول
public function insert($table,$data){
    try{
    $columns=implode(',' , array_keys($data));
    $placeholders=':'.implode(', :', array_keys($data));
    $q="INSERT INTO $table($columns) VALUES ($placeholders) " ;
    $resulte=$this->pdo->prepare($q);
    $resulte->execute($data);
    return true;
    }
    catch(BDOExeption $e){
        echo ("fail") .$e->getmessage();
    }
}


// دالة الحذف 
public function delete($condetion,$table,$params){
    try{
        $q=" DELETE FROM $table WHERE $condetion ";
        $resulte=$this->pdo->prepare($q);
        $resulte->execute($params);
        return true;
    }
    catch(BDOExeption $e){
        echo ("fail") .$e->getmessage();
    }
}


// دالة التعديل على بيانات الجدول
public function update($table,$data,$condetion ,$mycondetion){
    try{
        $setParts=[];
        foreach($data as $column => $value){
            $setParts[] =" $column = ? ";
        }
        $setClous=implode(',' , $setParts);
        $q=" UPDATE $table SET $setClous WHERE $condetion ";
        $parms=array_merge(array_values($data),$mycondetion);
        $resulte=$this->pdo->prepare($q);
        $resulte->execute($parms);
        return true;
    }
    catch(BDOExeption $e){
        echo ("fail") .$e->getmessage();
    }
}


}