<?php

include "model/leave.php";
class leaveController{
    private $leaveModel;
    public function __construct()
    {
       $this->leaveModel = new leave();
    }
     public function create_leave_controller($data) {
        if (
            !$data ||
            !isset($data->user_id) ||
            !isset($data->start) ||
            !isset($data->end) 
        
        ) {
            echo json_encode(["error" => "Missing fields"]);
            return;
        }

     

        $this->leaveModel->create_leave(
            $data->user_id,
            $data->type,
            $data->start,
            $data->end,
             $data->reason
          
        );

        http_response_code(201);
        echo json_encode(["status" => 201, "message" => " congé created"]);
    }
    
    public function update_leave($id,$status) {
           $allowed = ['pending','approved','rejected'];
     if(!in_array($status, $allowed)){
        echo json_encode(["error"=>"invalid status"]);
        return;
     }


        $this->leaveModel->update_leave($id,$status);

        echo json_encode([
            "status" => 200,
            "message" => " congé updated"
        ]);
        return;
    }
    public function getByemployee($user_id){
        $leave = $this->leaveModel->getByemployee($user_id);
       echo json_encode(["status" => 200, "data" => empty($leave) ? "empty" : $leave]);
    }
     public function getAll() {
        $leave = $this->leaveModel->getAll();

        http_response_code(200);

        if (empty($leave)) {
            echo json_encode(["status" => 200, "data" => "empty"]);
        } else {
            echo json_encode(["status" => 200, "data" => $leave]);
        }
    }
    public function getPendingLeaves()
{
    $leaves = $this->leaveModel->getPendingLeaves();

    echo json_encode([
        "status" => 200,
        "data" => $leaves
    ]);
}
}

?>