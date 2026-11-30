<?php
require_once "connecte/connecte.php";

class attendance{
         public function getALLattendance(){
        $icon = connectdatabase();
         $stmt = $icon->query("select * from attendance ");
         return $stmt->fetch(pdo::FETCH_ASSOC); 
          }
    public function create($user_id, $date, $status, $time){
           $icon = connectdatabase();
         $stmt = $icon->prepare("insert into attendance(user_id,date,status,time) values(?,?,?,?)");
         return $stmt->execute([$user_id, $date, $status,$time]);
        
    }
        public function getByuser($user_id){
        $icon = connectdatabase();
         $stmt = $icon->prepare("select * from attendance where user_id = ? order by date desc");
         $stmt->execute([$user_id]);
          return $stmt->fetchAll(PDO::FETCH_ASSOC); 
}
    public function existsToday($user_id,$date){
           $icon = connectdatabase();
     $stmt = $icon->prepare("select count(*) from attendance where user_id = ? and date = ?");
     $stmt->execute([$user_id,$date]);
     return $stmt->fetchColumn()>0;
    }
           public function countLate($user_id){ 
                $icon = connectdatabase();
         $stmt = $icon->prepare("select count(*) from attendance where user_id = ? and status = 'late'");
          $stmt->execute([$user_id]);
          return $stmt->fetchColumn();  

}
     public function countAbsente($user_id){ 
                $icon = connectdatabase();
         $stmt =$icon->prepare("select count(*) from attendance where user_id = ? and status = 'absente'");
         $stmt->execute([$user_id]); 
            return $stmt->fetchColumn();
     }
//      public function checkToday($user_id,$date){
//         $icon = connectdatabase();
//        $sql = "selct * from attendance where user_id = ? and date = ?";
//         $stmt = $this->$icon->prepare($sql);
//          $stmt->execute([$user_id,$date]);
//          return $stmt->fetch();

//      }
}
?>