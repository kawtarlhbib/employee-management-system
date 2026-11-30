<?php
require_once "connecte/connecte.php";
class leave{
       public function create_leave($user_id, $type, $start, $end, $reason){
           $icon = connectdatabase();
         $stmt = $icon->prepare("insert into leaves(user_id, type, start_date, end_date, reason, status) values(?, ?, ?, ?, ?, 'pending')");
         return $stmt->execute([$user_id, $type, $start, $end, $reason]);
        
    }
     public function update_leave($id,$status){
          $icon = connectdatabase();
         $stmt = $icon->prepare("update leaves set status = ? where id = ?");
         return $stmt->execute([$status,$id]);
    }
     public function getAll() {
        $icon = connectdatabase();
        $stmt = $icon->query("SELECT l.*, u.name AS full_name FROM leaves l JOIN users u ON l.user_id = u.id ORDER BY l.created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getByemployee($user_id){
          $icon = connectdatabase();
         $stmt = $icon->prepare("select * from leaves where user_id = ?");
         $stmt->execute([$user_id]);
         return $stmt->fetchAll(PDO::FETCH_ASSOC);

}
public function getPendingLeaves()
{
    $icon = connectdatabase();

    $stmt = $icon->query("
        SELECT
            l.id,
            u.name,
            l.start_date,
            l.end_date
        FROM leaves l
        JOIN users u ON l.user_id = u.id
        WHERE l.status = 'pending'
        ORDER BY l.created_at DESC
    ");

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}}
?>