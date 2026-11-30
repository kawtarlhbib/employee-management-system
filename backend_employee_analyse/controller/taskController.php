<?php

require_once "model/task.php";

class taskController{
    private $taskModel;
    public function __construct()
    {
        $this->taskModel = new task();
    }
    public function getTaskuser($user_id){
       $task = $this->taskModel->getuser($user_id);
             http_response_code(200);

        if (empty($task)) {
            echo json_encode(["status" => 200, "data" => "empty"]);
        } else {
            echo json_encode(["status" => 200, "data" => $task]);
        }
    
    }
        public function create_task_controller($data) {
        if (
            !$data ||
            !isset($data->user_id) ||
            !isset($data->title) ||
            !isset($data->deadline) 
         
        ) {
            echo json_encode(["error" => "Missing fields"]);
            return;
        }
        if($_SESSION['user']['role'] != 'responsable'){
            echo json_encode(["error" => "acces denied"]);
        }

        

        $this->taskModel->create_task(
            $data->user_id,
            $data->title,
            $data->deadline,
           
        );

        http_response_code(201);
        echo json_encode(["status" => 201, "message" => "task created"]);
    }
      public function update_task_controller($id, $status, $title) {
    $allowed = ['pending', 'in_progress', 'done'];
    if (!in_array($status, $allowed)) {
        echo json_encode(["error" => "invalid status"]);
        return;
    }
    $this->taskModel->update_task($id, $status, $title);
    echo json_encode(["status" => 200, "message" => "task updated"]);
}

  
}
?>