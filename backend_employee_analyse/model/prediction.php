<?php
require_once "connecte/connecte.php";
class prediction{
  public function getByuser($user_id){
        $icon = connectdatabase();
         $stmt = $icon->prepare("select * from predictions where user_id = ?");
         $stmt->execute([$user_id]);
         return $stmt->fetch();
}

     public function create_prediction($user_id, $risk, $message){
           $icon = connectdatabase();
         $stmt = $icon->prepare("insert into predictions(user_id, risk, message) values(?, ?, ?)");
         return $stmt->execute([$user_id, $risk, $message]);
        
    }

}
?>