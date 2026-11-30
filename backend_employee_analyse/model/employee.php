
<?php 
require_once "connecte/connecte.php";
class employee{
   

    public function getALL(){
        $icon = connectdatabase();
         $stmt = $this->$icon->query("select * from employees ");
         return $stmt->fetch(pdo::FETCH_ASSOC);     
    }
   

     public function create($user_id,$position,$salary,$hire_date){
           $icon = connectdatabase();
         $stmt =$this-> $icon->prepare("insert into employees(user_id,position,salary,hire_date) values(?,?,?,?)");
         return $stmt->execute([$user_id,$position,$salary,$hire_date]);
        
    }
     public function update($id,$position,$salary){
          $icon = connectdatabase();
         $stmt = $this->$icon->prepare("update employees set position= ?,salary = ? where id = ?");
         return $stmt->execute([$id,$position,$salary]);
    }
     public function remove($id){
         $icon = connectdatabase();
         $stmt = $this->$icon->prepare("delete from employees where id = ?");
         return $stmt->execute([$id]);

    }
    }



?>